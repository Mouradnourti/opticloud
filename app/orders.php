<?php
/*
 * Orders ("dossiers"): pricing, workflow, payments and stock.
 * Workflow: devis → commande → atelier → pret → livre (or annule).
 * Stock leaves the shop when a quote becomes an order, and comes back if a
 * stocked order is cancelled. Every change runs inside a transaction.
 */

function order_statuses()
{
    return array(
        'devis'    => array('label' => 'Devis',            'tone' => 'slate',  'icon' => 'file'),
        'commande' => array('label' => 'Commandé',         'tone' => 'blue',   'icon' => 'bag'),
        'atelier'  => array('label' => 'En atelier',       'tone' => 'violet', 'icon' => 'workshop'),
        'pret'     => array('label' => 'Prêt à remettre',  'tone' => 'amber',  'icon' => 'bell'),
        'livre'    => array('label' => 'Livré',            'tone' => 'green',  'icon' => 'check'),
        'annule'   => array('label' => 'Annulé',           'tone' => 'red',    'icon' => 'x'),
    );
}

function status_badge($s)
{
    $all = order_statuses();
    $m = isset($all[$s]) ? $all[$s] : array('label' => $s, 'tone' => 'slate');
    return '<span class="badge tone-' . $m['tone'] . '"><i></i>' . h($m['label']) . '</span>';
}

/** Next step of the workflow and the label of the button that performs it. */
function order_next_step($s)
{
    $next = array(
        'devis'    => array('commande', 'Valider la commande'),
        'commande' => array('atelier', 'Envoyer à l’atelier'),
        'atelier'  => array('pret', 'Marquer prêt'),
        'pret'     => array('livre', 'Remettre au patient'),
    );
    return isset($next[$s]) ? $next[$s] : null;
}

/** SQL expression for the gross total of an order aliased "c". */
function order_total_sql()
{
    return '(c.prix_monture + c.prix_verre_od + c.prix_verre_og + c.prix_lentille * c.qte_lentille)';
}

function order_totals($o)
{
    $gross = (float)$o['prix_monture'] + (float)$o['prix_verre_od'] + (float)$o['prix_verre_og'] + (float)$o['prix_lentille'] * (int)$o['qte_lentille'];
    $net = $gross - (float)$o['remise'];
    $patient = $net - (float)$o['part_mutuelle'];
    $paid = isset($o['paye']) ? (float)$o['paye'] : (float)db_value('SELECT COALESCE(SUM(montant),0) FROM paiement WHERE idcommande = ?', array((int)$o['id']));
    return array('gross' => $gross, 'remise' => (float)$o['remise'], 'net' => $net, 'mutuelle' => (float)$o['part_mutuelle'],
                 'patient' => $patient, 'paid' => $paid, 'due' => round($patient - $paid, 2));
}

function order_get($id)
{
    return db_row(
        'SELECT c.*, p.nom, p.prenom, p.telephone, p.email, p.mutuelle, p.numero_adherent, p.ville, p.adresse,
                m.reference AS m_ref, m.modele AS m_modele, m.couleur AS m_couleur, mb.nom AS m_marque,
                vd.nom AS vd_nom, vd.indice AS vd_indice, vd.traitement AS vd_trait,
                vg.nom AS vg_nom, vg.indice AS vg_indice, vg.traitement AS vg_trait,
                l.nom AS l_nom, l.conditionnement AS l_cond,
                (SELECT COALESCE(SUM(montant),0) FROM paiement WHERE idcommande = c.id) AS paye
         FROM commande c
         JOIN patient p ON p.id = c.idpatient
         LEFT JOIN monture m ON m.id = c.idmonture
         LEFT JOIN marque mb ON mb.id = m.idmarque
         LEFT JOIN verre vd ON vd.id = c.idverre_od
         LEFT JOIN verre vg ON vg.id = c.idverre_og
         LEFT JOIN lentille l ON l.id = c.idlentille
         WHERE c.id = ?', array((int)$id));
}

/** Order lines for display and printing: array of (label, detail, qty, unit, total). */
function order_lines($o)
{
    $lines = array();
    if ($o['idmonture']) {
        $lines[] = array('Monture ' . $o['m_marque'] . ' ' . $o['m_modele'], 'Réf. ' . $o['m_ref'] . ($o['m_couleur'] ? ' · ' . $o['m_couleur'] : ''), 1, $o['prix_monture']);
    }
    if ($o['idverre_od']) {
        $lines[] = array('Verre OD — ' . $o['vd_nom'], 'Indice ' . number_format($o['vd_indice'], 2, ',', '') . ($o['vd_trait'] ? ' · ' . $o['vd_trait'] : ''), 1, $o['prix_verre_od']);
    }
    if ($o['idverre_og']) {
        $lines[] = array('Verre OG — ' . $o['vg_nom'], 'Indice ' . number_format($o['vg_indice'], 2, ',', '') . ($o['vg_trait'] ? ' · ' . $o['vg_trait'] : ''), 1, $o['prix_verre_og']);
    }
    if ($o['idlentille']) {
        $lines[] = array('Lentilles ' . $o['l_nom'], 'Boîte de ' . $o['l_cond'], (int)$o['qte_lentille'], $o['prix_lentille']);
    }
    return $lines;
}

function order_next_number($date)
{
    $year = substr($date, 0, 4);
    $last = db_value("SELECT MAX(CAST(SUBSTRING(numero, 9) AS UNSIGNED)) FROM commande WHERE numero LIKE ?", array('OC-' . $year . '-%'));
    return sprintf('OC-%s-%04d', $year, (int)$last + 1);
}

/**
 * Creates or updates an order from form data. Prices are taken from the catalogue.
 * Only quotes can be edited, so stock never has to be recalculated on edit.
 * Returns the order id.
 */
function order_save($data, $id = null)
{
    $patient = int_or_null($data['idpatient']);
    if (!$patient || !db_value('SELECT id FROM patient WHERE id = ?', array($patient))) {
        throw new ValidationException('Choisissez un patient.');
    }
    $monture = int_or_null($data['idmonture']);
    $vod = int_or_null($data['idverre_od']);
    $vog = int_or_null($data['idverre_og']);
    $lent = int_or_null($data['idlentille']);
    $qte = $lent ? max(1, (int)$data['qte_lentille']) : 0;
    if (!$monture && !$vod && !$vog && !$lent) {
        throw new ValidationException('Ajoutez au moins une monture, un verre ou des lentilles.');
    }
    $rx = int_or_null($data['idordonnance']);
    if ($rx && !db_value('SELECT id FROM ordonnance WHERE id = ? AND idpatient = ?', array($rx, $patient))) {
        throw new ValidationException('Cette ordonnance n’appartient pas au patient choisi.');
    }

    $pm = $monture ? db_value('SELECT prix FROM monture WHERE id = ?', array($monture)) : 0;
    $pod = $vod ? db_value('SELECT prix FROM verre WHERE id = ?', array($vod)) : 0;
    $pog = $vog ? db_value('SELECT prix FROM verre WHERE id = ?', array($vog)) : 0;
    $pl = $lent ? db_value('SELECT prix FROM lentille WHERE id = ?', array($lent)) : 0;
    if ($pm === null || $pod === null || $pog === null || $pl === null) {
        throw new ValidationException('Un article choisi n’existe plus dans le catalogue.');
    }
    $gross = $pm + $pod + $pog + $pl * $qte;
    $remise = (float)num_or_null($data['remise']);
    $mutuelle = (float)num_or_null($data['part_mutuelle']);
    if ($remise < 0 || $mutuelle < 0) throw new ValidationException('La remise et la part mutuelle ne peuvent pas être négatives.');
    if ($remise + $mutuelle > $gross) throw new ValidationException('La remise et la part mutuelle dépassent le total de la commande.');

    $date = $data['date_commande'] ? $data['date_commande'] : date('Y-m-d');
    if (!strtotime($date)) throw new ValidationException('Date de commande invalide.');
    $prevue = $data['date_prevue'] ? $data['date_prevue'] : null;

    $values = array($patient, $rx, $date, $monture, (float)$pm, $vod, (float)$pod, $vog, (float)$pog, $lent, $qte, (float)$pl,
                    $remise, $mutuelle, $prevue, $data['notes'] !== '' ? $data['notes'] : null);
    if ($id) {
        $cur = db_row('SELECT statut FROM commande WHERE id = ?', array((int)$id));
        if (!$cur) throw new ValidationException('Commande introuvable.');
        if ($cur['statut'] != 'devis') throw new ValidationException('Seuls les devis peuvent être modifiés.');
        $values[] = (int)$id;
        db_exec('UPDATE commande SET idpatient=?, idordonnance=?, date_commande=?, idmonture=?, prix_monture=?, idverre_od=?, prix_verre_od=?,
                 idverre_og=?, prix_verre_og=?, idlentille=?, qte_lentille=?, prix_lentille=?, remise=?, part_mutuelle=?, date_prevue=?, notes=?
                 WHERE id=?', $values);
        return (int)$id;
    }
    db_begin();
    try {
        array_unshift($values, order_next_number($date));
        $new = db_insert('INSERT INTO commande (numero, idpatient, idordonnance, date_commande, idmonture, prix_monture, idverre_od, prix_verre_od,
                          idverre_og, prix_verre_og, idlentille, qte_lentille, prix_lentille, remise, part_mutuelle, date_prevue, notes, statut)
                          VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,\'devis\')', $values);
        db_commit();
        return $new;
    } catch (Exception $e) {
        db_rollback();
        throw $e;
    }
}

/** Moves an order to a new status, applying the stock and payment rules. */
function order_set_status($id, $to)
{
    $all = order_statuses();
    if (!isset($all[$to])) throw new ValidationException('Statut inconnu.');
    db_begin();
    try {
        $o = db_row('SELECT * FROM commande WHERE id = ? FOR UPDATE', array((int)$id));
        if (!$o) throw new ValidationException('Commande introuvable.');
        $from = $o['statut'];
        $allowed = array(
            'devis' => array('commande', 'annule'),
            'commande' => array('atelier', 'annule'),
            'atelier' => array('pret', 'annule'),
            'pret' => array('livre', 'atelier'),
            'livre' => array(),
            'annule' => array(),
        );
        if (!in_array($to, $allowed[$from])) {
            throw new ValidationException('Passage de « ' . $all[$from]['label'] . ' » à « ' . $all[$to]['label'] . ' » impossible.');
        }
        if ($to == 'livre') {
            $t = order_totals($o);
            if ($t['due'] > 0.009) {
                throw new ValidationException('Encaissez le solde de ' . money($t['due']) . ' avant de remettre l’équipement.');
            }
        }
        if (!$o['stock_sorti'] && $to != 'annule') {
            stock_take_for_order($o);
            db_exec('UPDATE commande SET stock_sorti = 1 WHERE id = ?', array((int)$id));
        }
        if ($to == 'annule' && $o['stock_sorti']) {
            stock_return_for_order($o);
            db_exec('UPDATE commande SET stock_sorti = 0 WHERE id = ?', array((int)$id));
        }
        db_exec('UPDATE commande SET statut = ?, date_livraison = ? WHERE id = ?',
                array($to, $to == 'livre' ? date('Y-m-d') : null, (int)$id));
        db_commit();
    } catch (Exception $e) {
        db_rollback();
        throw $e;
    }
}

function order_add_payment($id, $amount, $mode, $date = null)
{
    $modes = array('Espèces', 'Carte', 'Chèque', 'Virement');
    if (!in_array($mode, $modes)) throw new ValidationException('Mode de paiement inconnu.');
    $amount = (float)num_or_null($amount);
    if ($amount <= 0) throw new ValidationException('Saisissez un montant positif.');
    db_begin();
    try {
        $o = db_row('SELECT * FROM commande WHERE id = ? FOR UPDATE', array((int)$id));
        if (!$o) throw new ValidationException('Commande introuvable.');
        if ($o['statut'] == 'annule') throw new ValidationException('Commande annulée : aucun paiement possible.');
        $t = order_totals($o);
        if ($amount - $t['due'] > 0.009) throw new ValidationException('Le montant dépasse le reste à payer (' . money($t['due']) . ').');
        db_insert('INSERT INTO paiement (idcommande, date_paiement, montant, mode) VALUES (?,?,?,?)',
                  array((int)$id, $date ? $date : date('Y-m-d'), round($amount, 2), $mode));
        db_commit();
    } catch (Exception $e) {
        db_rollback();
        throw $e;
    }
}

function order_delete_payment($order, $payment)
{
    $o = db_row('SELECT statut FROM commande WHERE id = ?', array((int)$order));
    if (!$o) throw new ValidationException('Commande introuvable.');
    if ($o['statut'] == 'livre') throw new ValidationException('Commande déjà remise : ses paiements ne peuvent plus être supprimés.');
    db_exec('DELETE FROM paiement WHERE id = ? AND idcommande = ?', array((int)$payment, (int)$order));
}

function order_delete($id)
{
    $o = db_row('SELECT statut FROM commande WHERE id = ?', array((int)$id));
    if (!$o) throw new ValidationException('Commande introuvable.');
    if ($o['statut'] != 'devis') throw new ValidationException('Seuls les devis peuvent être supprimés. Annulez la commande à la place.');
    db_exec('DELETE FROM commande WHERE id = ?', array((int)$id));
}

/* ---------------------------------------------------------------- stock */

/** Moves stock for an article inside the current transaction; refuses to go below zero. */
function stock_move($article, $id, $qty, $motif, $order = null)
{
    $table = $article == 'monture' ? 'monture' : 'lentille';
    $label = $article == 'monture' ? "CONCAT(reference, ' ', modele)" : 'nom';
    $row = db_row('SELECT stock, ' . $label . ' AS label FROM ' . $table . ' WHERE id = ? FOR UPDATE', array((int)$id));
    if (!$row) throw new ValidationException('Article introuvable.');
    if ($row['stock'] + $qty < 0) {
        throw new ValidationException('Stock insuffisant pour « ' . $row['label'] . ' » : ' . (int)$row['stock'] . ' disponible(s).');
    }
    db_exec('UPDATE ' . $table . ' SET stock = stock + ? WHERE id = ?', array((int)$qty, (int)$id));
    db_insert('INSERT INTO mouvement_stock (date_mouvement, article, idarticle, quantite, motif, idcommande) VALUES (?,?,?,?,?,?)',
              array(date('Y-m-d H:i:s'), $article, (int)$id, (int)$qty, $motif, $order));
}

function stock_take_for_order($o)
{
    if ($o['idmonture']) stock_move('monture', $o['idmonture'], -1, 'Vente ' . $o['numero'], (int)$o['id']);
    if ($o['idlentille']) stock_move('lentille', $o['idlentille'], -(int)$o['qte_lentille'], 'Vente ' . $o['numero'], (int)$o['id']);
}

function stock_return_for_order($o)
{
    if ($o['idmonture']) stock_move('monture', $o['idmonture'], 1, 'Annulation ' . $o['numero'], (int)$o['id']);
    if ($o['idlentille']) stock_move('lentille', $o['idlentille'], (int)$o['qte_lentille'], 'Annulation ' . $o['numero'], (int)$o['id']);
}

function stock_adjust($article, $id, $qty, $motif)
{
    if (!in_array($article, array('monture', 'lentille'))) throw new ValidationException('Article inconnu.');
    $qty = (int)$qty;
    if ($qty == 0) throw new ValidationException('Saisissez une quantité différente de zéro.');
    if (trim($motif) == '') throw new ValidationException('Indiquez le motif du mouvement.');
    db_begin();
    try {
        stock_move($article, $id, $qty, $motif);
        db_commit();
    } catch (Exception $e) {
        db_rollback();
        throw $e;
    }
}
