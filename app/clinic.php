<?php
/* Prescriptions and dashboard statistics. */

function rx_fields()
{
    // column => array(label, min, max, step)
    return array(
        'od_sphere' => array('Sphère OD', -20, 20, 0.25), 'od_cylindre' => array('Cylindre OD', -8, 8, 0.25),
        'od_axe' => array('Axe OD', 0, 180, 1), 'od_addition' => array('Addition OD', 0.5, 4, 0.25),
        'og_sphere' => array('Sphère OG', -20, 20, 0.25), 'og_cylindre' => array('Cylindre OG', -8, 8, 0.25),
        'og_axe' => array('Axe OG', 0, 180, 1), 'og_addition' => array('Addition OG', 0.5, 4, 0.25),
        'ecart_vl' => array('Écart pupillaire VL', 40, 80, 0.5), 'ecart_vp' => array('Écart pupillaire VP', 40, 80, 0.5),
    );
}

function rx_save($patient, $data, $id = null)
{
    if (!db_value('SELECT id FROM patient WHERE id = ?', array((int)$patient))) throw new ValidationException('Patient introuvable.');
    $date = isset($data['date_ordonnance']) ? $data['date_ordonnance'] : '';
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || strtotime($date) > time()) {
        throw new ValidationException('Date d’ordonnance invalide.');
    }
    $vals = array();
    foreach (rx_fields() as $col => $f) {
        $v = num_or_null(isset($data[$col]) ? $data[$col] : '');
        if ($v !== null) {
            if ($v < $f[1] || $v > $f[2]) throw new ValidationException('« ' . $f[0] . ' » doit être compris entre ' . $f[1] . ' et ' . $f[2] . '.');
            $steps = $v / $f[3];
            if (abs($steps - round($steps)) > 0.001) throw new ValidationException('« ' . $f[0] . ' » : par pas de ' . str_replace('.', ',', $f[3]) . '.');
        }
        $vals[$col] = $v;
    }
    foreach (array('od', 'og') as $eye) {
        if ($vals[$eye . '_cylindre'] && $vals[$eye . '_axe'] === null) throw new ValidationException('Indiquez l’axe du cylindre ' . strtoupper($eye) . '.');
        if (!$vals[$eye . '_cylindre']) $vals[$eye . '_axe'] = null;
    }
    if ($vals['od_sphere'] === null && $vals['og_sphere'] === null) throw new ValidationException('Saisissez au moins une sphère (OD ou OG).');
    $params = array((int)$patient, $date, trim($data['prescripteur']) !== '' ? trim($data['prescripteur']) : null);
    foreach ($vals as $v) $params[] = $v;
    $params[] = trim($data['remarques']) !== '' ? trim($data['remarques']) : null;
    $cols = 'idpatient, date_ordonnance, prescripteur, ' . implode(', ', array_keys($vals)) . ', remarques';
    if ($id) {
        $sets = array();
        foreach (explode(', ', $cols) as $c) $sets[] = $c . ' = ?';
        $params[] = (int)$id;
        db_exec('UPDATE ordonnance SET ' . implode(', ', $sets) . ' WHERE id = ?', $params);
        return (int)$id;
    }
    return db_insert('INSERT INTO ordonnance (' . $cols . ') VALUES (' . implode(',', array_fill(0, count($params), '?')) . ')', $params);
}

function rx_delete($id)
{
    if (db_value('SELECT COUNT(*) FROM commande WHERE idordonnance = ?', array((int)$id))) {
        throw new ValidationException('Cette ordonnance est liée à une commande : elle ne peut pas être supprimée.');
    }
    db_exec('DELETE FROM ordonnance WHERE id = ?', array((int)$id));
}

/** Short description of the correction, e.g. "Myopie · Astigmatisme · Presbytie". */
function rx_summary($r)
{
    $tags = array();
    $sph = array_filter(array($r['od_sphere'], $r['og_sphere']), 'strlen');
    $min = $sph ? min($sph) : 0;
    $max = $sph ? max($sph) : 0;
    if ($min < 0) $tags[] = 'Myopie';
    if ($max > 0) $tags[] = 'Hypermétropie';
    if ((float)$r['od_cylindre'] != 0 || (float)$r['og_cylindre'] != 0) $tags[] = 'Astigmatisme';
    if ((float)$r['od_addition'] > 0 || (float)$r['og_addition'] > 0) $tags[] = 'Presbytie';
    return $tags ? implode(' · ', $tags) : 'Emmétropie';
}

/** "valide" for less than a year, "renouveler" up to 3 years, "expiree" after. */
function rx_state($date)
{
    $d = days_between($date);
    if ($d <= 365) return array('valid', 'Valide', 'green');
    if ($d <= 3 * 365) return array('renew', 'À renouveler', 'amber');
    return array('old', 'Ancienne', 'slate');
}

/* ---------------------------------------------------------------- statistics */

/** Revenue (net of discounts, incl. third-party share) of confirmed orders between two dates. */
function stat_revenue($from, $to)
{
    return (float)db_value('SELECT COALESCE(SUM(' . order_total_sql() . ' - c.remise), 0) FROM commande c
                            WHERE c.statut NOT IN (\'devis\',\'annule\') AND c.date_commande BETWEEN ? AND ?', array($from, $to));
}

function stat_orders_count($from, $to)
{
    return (int)db_value('SELECT COUNT(*) FROM commande c WHERE c.statut NOT IN (\'devis\',\'annule\') AND c.date_commande BETWEEN ? AND ?', array($from, $to));
}

function dashboard_data()
{
    $today = date('Y-m-d');
    $monthStart = date('Y-m-01');
    $prevStart = date('Y-m-01', strtotime($monthStart . ' -1 month'));
    $prevSame = date('Y-m-d', min(strtotime($prevStart . ' +' . (date('j') - 1) . ' days'), strtotime($monthStart . ' -1 day')));
    $d = array();
    $d['revenue'] = stat_revenue($monthStart, $today);
    $d['revenue_prev'] = stat_revenue($prevStart, $prevSame);
    $d['orders'] = stat_orders_count($monthStart, $today);
    $d['orders_prev'] = stat_orders_count($prevStart, $prevSame);
    $d['basket'] = $d['orders'] ? $d['revenue'] / $d['orders'] : 0;
    $d['cashed'] = (float)db_value('SELECT COALESCE(SUM(montant),0) FROM paiement WHERE date_paiement BETWEEN ? AND ?', array($monthStart, $today));
    $d['due'] = (float)db_value('SELECT COALESCE(SUM(' . order_total_sql() . ' - c.remise - c.part_mutuelle - (SELECT COALESCE(SUM(montant),0) FROM paiement p WHERE p.idcommande = c.id)), 0)
                                 FROM commande c WHERE c.statut IN (\'commande\',\'atelier\',\'pret\')');
    $d['pipeline'] = array();
    foreach (db_all('SELECT statut, COUNT(*) n FROM commande WHERE statut IN (\'devis\',\'commande\',\'atelier\',\'pret\') GROUP BY statut') as $r) {
        $d['pipeline'][$r['statut']] = (int)$r['n'];
    }
    $d['late'] = (int)db_value('SELECT COUNT(*) FROM commande WHERE statut IN (\'commande\',\'atelier\') AND date_prevue < CURDATE()');
    $d['new_patients'] = (int)db_value('SELECT COUNT(*) FROM patient WHERE cree_le >= ?', array($monthStart));

    // Revenue for the last 12 months
    $months = array();
    for ($i = 11; $i >= 0; $i--) {
        $start = date('Y-m-01', strtotime($monthStart . ' -' . $i . ' month'));
        $months[substr($start, 0, 7)] = 0;
    }
    $rows = db_all('SELECT DATE_FORMAT(c.date_commande, \'%Y-%m\') m, SUM(' . order_total_sql() . ' - c.remise) v FROM commande c
                    WHERE c.statut NOT IN (\'devis\',\'annule\') AND c.date_commande >= ? GROUP BY m', array(date('Y-m-01', strtotime($monthStart . ' -11 month'))));
    foreach ($rows as $r) if (isset($months[$r['m']])) $months[$r['m']] = (float)$r['v'];
    $d['months'] = $months;

    // Sales mix over 90 days
    $d['mix'] = db_row('SELECT COALESCE(SUM(c.prix_monture),0) montures, COALESCE(SUM(c.prix_verre_od + c.prix_verre_og),0) verres,
                        COALESCE(SUM(c.prix_lentille * c.qte_lentille),0) lentilles FROM commande c
                        WHERE c.statut NOT IN (\'devis\',\'annule\') AND c.date_commande >= DATE_SUB(CURDATE(), INTERVAL 90 DAY)');
    $d['top_brands'] = db_all('SELECT b.nom, COUNT(*) n, SUM(c.prix_monture) v FROM commande c JOIN monture m ON m.id = c.idmonture JOIN marque b ON b.id = m.idmarque
                               WHERE c.statut NOT IN (\'devis\',\'annule\') AND c.date_commande >= DATE_SUB(CURDATE(), INTERVAL 90 DAY)
                               GROUP BY b.id ORDER BY v DESC LIMIT 5');
    $d['alerts'] = db_all('(SELECT \'monture\' AS article, m.id, CONCAT(b.nom, \' \', m.modele) AS nom, m.reference, m.stock, m.seuil FROM monture m LEFT JOIN marque b ON b.id = m.idmarque WHERE m.stock <= m.seuil)
                           UNION ALL (SELECT \'lentille\', l.id, l.nom, l.reference, l.stock, l.seuil FROM lentille l WHERE l.stock <= l.seuil) ORDER BY stock, nom LIMIT 6');
    $d['alerts_count'] = (int)db_value('SELECT (SELECT COUNT(*) FROM monture WHERE stock <= seuil) + (SELECT COUNT(*) FROM lentille WHERE stock <= seuil)');
    $d['ready'] = db_all('SELECT c.id, c.numero, c.date_prevue, p.prenom, p.nom, p.telephone,
                          ' . order_total_sql() . ' - c.remise - c.part_mutuelle - (SELECT COALESCE(SUM(montant),0) FROM paiement x WHERE x.idcommande = c.id) AS du
                          FROM commande c JOIN patient p ON p.id = c.idpatient WHERE c.statut = \'pret\' ORDER BY c.date_prevue LIMIT 5');
    $d['recent'] = db_all('SELECT c.id, c.numero, c.statut, c.date_commande, p.prenom, p.nom, ' . order_total_sql() . ' - c.remise AS total
                           FROM commande c JOIN patient p ON p.id = c.idpatient ORDER BY c.date_commande DESC, c.id DESC LIMIT 6');
    $d['recall'] = db_all('SELECT p.id, p.prenom, p.nom, p.telephone, MAX(o.date_ordonnance) last_rx FROM patient p JOIN ordonnance o ON o.idpatient = p.id
                           GROUP BY p.id HAVING last_rx < DATE_SUB(CURDATE(), INTERVAL 9 MONTH) ORDER BY last_rx LIMIT 5');
    return $d;
}

/** Percent change, or null when there is nothing to compare with. */
function trend($now, $before)
{
    if ($before <= 0) return null;
    return round(($now - $before) / $before * 100);
}
