<?php
/*
 * Declarative description of the catalogue screens (frames, lenses, contact lenses,
 * brands, suppliers, categories) and of patients. One generic list / form / CSV / PDF
 * engine works from these specs; table and column names only ever come from here.
 */

function entity_specs()
{
    static $specs = null;
    if ($specs !== null) return $specs;
    $brands = 'SELECT id, nom FROM marque ORDER BY nom';
    $suppliers = 'SELECT id, nom FROM fournisseur ORDER BY nom';
    $specs = array(
        'montures' => array(
            'table' => 'monture', 'title' => 'Montures', 'singular' => 'monture', 'fem' => true, 'icon' => 'glasses',
            'intro' => 'Collection en vitrine : prix, marge et niveau de stock de chaque monture.',
            'list_sql' => 'SELECT m.*, b.nom AS marque, c.nom AS categorie, f.nom AS fournisseur,
                           (SELECT COUNT(*) FROM commande o WHERE o.idmonture = m.id AND o.statut NOT IN (\'devis\',\'annule\') AND o.date_commande >= DATE_SUB(CURDATE(), INTERVAL 90 DAY)) AS ventes
                           FROM monture m LEFT JOIN marque b ON b.id = m.idmarque LEFT JOIN categorie c ON c.id = m.idcategorie
                           LEFT JOIN fournisseur f ON f.id = m.idfournisseur ORDER BY b.nom, m.modele',
            'columns' => array(
                array('reference', 'Réf.', 'code'), array('modele', 'Modèle', 'title', 'marque'), array('categorie', 'Catégorie', 'chip'),
                array('genre', 'Genre', 'text'), array('couleur', 'Coloris', 'text'), array('prix', 'Prix', 'money'),
                array('marge', 'Marge', 'margin'), array('ventes', 'Ventes 90 j', 'int'), array('stock', 'Stock', 'stock')),
            'fields' => array(
                'reference' => array('label' => 'Référence', 'required' => true, 'unique' => true, 'max' => 30),
                'modele' => array('label' => 'Modèle', 'required' => true, 'max' => 100),
                'idmarque' => array('label' => 'Marque', 'type' => 'ref', 'ref' => $brands, 'required' => true),
                'idcategorie' => array('label' => 'Catégorie', 'type' => 'ref', 'ref' => 'SELECT id, nom FROM categorie ORDER BY nom', 'required' => true),
                'genre' => array('label' => 'Genre', 'type' => 'enum', 'options' => array('Mixte', 'Homme', 'Femme', 'Enfant')),
                'materiau' => array('label' => 'Matériau', 'max' => 40),
                'couleur' => array('label' => 'Coloris', 'max' => 40),
                'taille' => array('label' => 'Taille (calibre-pont)', 'max' => 20, 'hint' => 'ex. 52-18'),
                'idfournisseur' => array('label' => 'Fournisseur', 'type' => 'ref', 'ref' => $suppliers),
                'prix_achat' => array('label' => 'Prix d’achat (DH)', 'type' => 'money', 'required' => true),
                'prix' => array('label' => 'Prix de vente (DH)', 'type' => 'money', 'required' => true),
                'stock' => array('label' => 'Stock initial', 'type' => 'stock'),
                'seuil' => array('label' => 'Seuil d’alerte', 'type' => 'int', 'required' => true, 'default' => 2),
            ),
            'stock_article' => 'monture',
            'guards' => array(array('SELECT COUNT(*) FROM commande WHERE idmonture = ?', 'Cette monture figure dans des commandes : elle ne peut pas être supprimée.')),
        ),
        'verres' => array(
            'table' => 'verre', 'title' => 'Verres', 'singular' => 'verre', 'icon' => 'lens',
            'intro' => 'Verres correcteurs commandés au laboratoire selon l’ordonnance — prix à l’unité.',
            'list_sql' => 'SELECT v.*, b.nom AS marque, f.nom AS fournisseur,
                           (SELECT COUNT(*) FROM commande o WHERE (o.idverre_od = v.id OR o.idverre_og = v.id) AND o.statut NOT IN (\'devis\',\'annule\') AND o.date_commande >= DATE_SUB(CURDATE(), INTERVAL 90 DAY)) AS ventes
                           FROM verre v LEFT JOIN marque b ON b.id = v.idmarque LEFT JOIN fournisseur f ON f.id = v.idfournisseur ORDER BY b.nom, v.type, v.indice',
            'columns' => array(
                array('code', 'Code', 'code'), array('nom', 'Verre', 'title', 'marque'), array('type', 'Type', 'chip'),
                array('indice', 'Indice', 'indice'), array('traitement', 'Traitement', 'text'), array('fournisseur', 'Laboratoire', 'text'),
                array('ventes', 'Commandes 90 j', 'int'), array('prix', 'Prix unitaire', 'money')),
            'fields' => array(
                'code' => array('label' => 'Code', 'required' => true, 'unique' => true, 'max' => 20),
                'nom' => array('label' => 'Désignation', 'required' => true, 'max' => 100),
                'idmarque' => array('label' => 'Marque', 'type' => 'ref', 'ref' => $brands, 'required' => true),
                'type' => array('label' => 'Type', 'type' => 'enum', 'options' => array('Unifocal', 'Progressif', 'Mi-distance', 'Solaire')),
                'indice' => array('label' => 'Indice', 'type' => 'enum', 'options' => array('1.50', '1.56', '1.60', '1.67', '1.74')),
                'traitement' => array('label' => 'Traitement', 'max' => 80),
                'idfournisseur' => array('label' => 'Laboratoire', 'type' => 'ref', 'ref' => $suppliers),
                'prix' => array('label' => 'Prix unitaire (DH)', 'type' => 'money', 'required' => true),
            ),
            'guards' => array(array('SELECT COUNT(*) FROM commande WHERE idverre_od = ? OR idverre_og = ?', 'Ce verre figure dans des commandes : il ne peut pas être supprimé.', 2)),
        ),
        'lentilles' => array(
            'table' => 'lentille', 'title' => 'Lentilles', 'singular' => 'lentille', 'fem' => true, 'icon' => 'drop',
            'intro' => 'Lentilles de contact vendues à la boîte, avec suivi du stock.',
            'list_sql' => 'SELECT l.*, b.nom AS marque FROM lentille l LEFT JOIN marque b ON b.id = l.idmarque ORDER BY b.nom, l.nom',
            'columns' => array(
                array('reference', 'Réf.', 'code'), array('nom', 'Lentille', 'title', 'marque'), array('renouvellement', 'Renouvellement', 'chip'),
                array('correction', 'Correction', 'text'), array('conditionnement', 'Boîte', 'box'), array('prix', 'Prix / boîte', 'money'),
                array('stock', 'Stock (boîtes)', 'stock')),
            'fields' => array(
                'reference' => array('label' => 'Référence', 'required' => true, 'unique' => true, 'max' => 30),
                'nom' => array('label' => 'Désignation', 'required' => true, 'max' => 100),
                'idmarque' => array('label' => 'Marque', 'type' => 'ref', 'ref' => $brands, 'required' => true),
                'renouvellement' => array('label' => 'Renouvellement', 'type' => 'enum', 'options' => array('Journalière', 'Bimensuelle', 'Mensuelle', 'Annuelle')),
                'correction' => array('label' => 'Correction', 'type' => 'enum', 'options' => array('Sphérique', 'Torique', 'Multifocale')),
                'conditionnement' => array('label' => 'Lentilles par boîte', 'type' => 'int', 'required' => true, 'default' => 6),
                'idfournisseur' => array('label' => 'Fournisseur', 'type' => 'ref', 'ref' => $suppliers),
                'prix' => array('label' => 'Prix par boîte (DH)', 'type' => 'money', 'required' => true),
                'stock' => array('label' => 'Stock initial (boîtes)', 'type' => 'stock'),
                'seuil' => array('label' => 'Seuil d’alerte', 'type' => 'int', 'required' => true, 'default' => 5),
            ),
            'stock_article' => 'lentille',
            'guards' => array(array('SELECT COUNT(*) FROM commande WHERE idlentille = ?', 'Ces lentilles figurent dans des commandes : elles ne peuvent pas être supprimées.')),
        ),
        'marques' => array(
            'table' => 'marque', 'title' => 'Marques', 'singular' => 'marque', 'fem' => true, 'icon' => 'tag',
            'intro' => 'Marques distribuées et taille de leur offre au catalogue.',
            'list_sql' => 'SELECT b.*, (SELECT COUNT(*) FROM monture m WHERE m.idmarque = b.id) + (SELECT COUNT(*) FROM verre v WHERE v.idmarque = b.id) + (SELECT COUNT(*) FROM lentille l WHERE l.idmarque = b.id) AS articles FROM marque b ORDER BY b.nom',
            'columns' => array(array('nom', 'Marque', 'title'), array('pays', 'Pays', 'text'), array('gamme', 'Gamme', 'chip'),
                               array('description', 'Description', 'muted'), array('articles', 'Articles', 'int')),
            'fields' => array(
                'nom' => array('label' => 'Nom', 'required' => true, 'unique' => true, 'max' => 100),
                'pays' => array('label' => 'Pays', 'max' => 60),
                'gamme' => array('label' => 'Gamme', 'type' => 'enum', 'options' => array('Accessible', 'Milieu de gamme', 'Premium', 'Luxe')),
                'description' => array('label' => 'Description', 'max' => 255, 'wide' => true),
            ),
            'guards' => array(array('SELECT (SELECT COUNT(*) FROM monture WHERE idmarque = ?) + (SELECT COUNT(*) FROM verre WHERE idmarque = ?) + (SELECT COUNT(*) FROM lentille WHERE idmarque = ?)', 'Des articles du catalogue utilisent cette marque : elle ne peut pas être supprimée.', 3)),
        ),
        'fournisseurs' => array(
            'table' => 'fournisseur', 'title' => 'Fournisseurs', 'singular' => 'fournisseur', 'icon' => 'truck',
            'intro' => 'Laboratoires et distributeurs, avec leur délai de livraison habituel.',
            'list_sql' => 'SELECT f.*, (SELECT COUNT(*) FROM monture m WHERE m.idfournisseur = f.id) + (SELECT COUNT(*) FROM verre v WHERE v.idfournisseur = f.id) + (SELECT COUNT(*) FROM lentille l WHERE l.idfournisseur = f.id) AS articles FROM fournisseur f ORDER BY f.nom',
            'columns' => array(array('nom', 'Fournisseur', 'title', 'ville'), array('responsable', 'Contact', 'text'), array('telephone', 'Téléphone', 'phone'),
                               array('email', 'Email', 'email'), array('delai_jours', 'Délai', 'days'), array('articles', 'Articles', 'int')),
            'fields' => array(
                'nom' => array('label' => 'Raison sociale', 'required' => true, 'unique' => true, 'max' => 100),
                'responsable' => array('label' => 'Contact', 'max' => 100),
                'telephone' => array('label' => 'Téléphone', 'type' => 'phone'),
                'email' => array('label' => 'Email', 'type' => 'email'),
                'ville' => array('label' => 'Ville', 'max' => 60),
                'adresse' => array('label' => 'Adresse', 'max' => 200),
                'delai_jours' => array('label' => 'Délai de livraison (jours)', 'type' => 'int', 'required' => true, 'default' => 5),
            ),
            'guards' => array(array('SELECT (SELECT COUNT(*) FROM monture WHERE idfournisseur = ?) + (SELECT COUNT(*) FROM verre WHERE idfournisseur = ?) + (SELECT COUNT(*) FROM lentille WHERE idfournisseur = ?)', 'Des articles du catalogue sont rattachés à ce fournisseur : il ne peut pas être supprimé.', 3)),
        ),
        'categories' => array(
            'table' => 'categorie', 'title' => 'Catégories', 'singular' => 'catégorie', 'fem' => true, 'icon' => 'folder',
            'intro' => 'Familles de montures utilisées pour ranger la collection.',
            'list_sql' => 'SELECT c.*, (SELECT COUNT(*) FROM monture m WHERE m.idcategorie = c.id) AS articles, (SELECT COALESCE(SUM(m.stock),0) FROM monture m WHERE m.idcategorie = c.id) AS pieces FROM categorie c ORDER BY c.nom',
            'columns' => array(array('nom', 'Catégorie', 'title'), array('description', 'Description', 'muted'), array('articles', 'Modèles', 'int'), array('pieces', 'Pièces en stock', 'int')),
            'fields' => array(
                'nom' => array('label' => 'Nom', 'required' => true, 'unique' => true, 'max' => 60),
                'description' => array('label' => 'Description', 'max' => 255, 'wide' => true),
            ),
            'guards' => array(array('SELECT COUNT(*) FROM monture WHERE idcategorie = ?', 'Des montures sont rangées dans cette catégorie : elle ne peut pas être supprimée.')),
        ),
        'patients' => array(
            'table' => 'patient', 'title' => 'Patients', 'singular' => 'patient', 'icon' => 'users',
            'fields' => array(
                'prenom' => array('label' => 'Prénom', 'required' => true, 'max' => 60),
                'nom' => array('label' => 'Nom', 'required' => true, 'max' => 60),
                'sexe' => array('label' => 'Sexe', 'type' => 'enum', 'options' => array('F' => 'Femme', 'M' => 'Homme')),
                'date_naissance' => array('label' => 'Date de naissance', 'type' => 'date'),
                'telephone' => array('label' => 'Téléphone', 'type' => 'phone', 'required' => true),
                'email' => array('label' => 'Email', 'type' => 'email'),
                'ville' => array('label' => 'Ville', 'max' => 60),
                'adresse' => array('label' => 'Adresse', 'max' => 200),
                'mutuelle' => array('label' => 'Mutuelle / assurance', 'type' => 'enum', 'empty' => 'Aucune',
                                    'options' => array('CNSS', 'CNOPS', 'AXA Assurance', 'Saham Assurance', 'Wafa Assurance', 'RMA', 'Autre')),
                'numero_adherent' => array('label' => 'N° d’adhérent', 'max' => 40),
                'notes' => array('label' => 'Notes', 'type' => 'textarea', 'wide' => true),
            ),
            'guards' => array(array('SELECT COUNT(*) FROM commande WHERE idpatient = ?', 'Ce patient a des commandes : sa fiche ne peut pas être supprimée.'),
                              array('SELECT COUNT(*) FROM ordonnance WHERE idpatient = ?', 'Ce patient a des ordonnances : supprimez-les d’abord.')),
        ),
    );
    return $specs;
}

function entity_spec($key)
{
    $all = entity_specs();
    if (!isset($all[$key])) throw new ValidationException('Écran inconnu.');
    $s = $all[$key];
    $s['key'] = $key;
    return $s;
}

function entity_noun($spec, $definite = false)
{
    $vowel = preg_match('/^[aeiouyéèh]/iu', $spec['singular']);
    if ($definite) return ($vowel ? 'l’' : (!empty($spec['fem']) ? 'la ' : 'le ')) . $spec['singular'];
    return (!empty($spec['fem']) ? 'une ' : 'un ') . $spec['singular'];
}

function entity_ref_options($sql)
{
    $out = array();
    foreach (db_all($sql) as $r) $out[$r['id']] = $r['nom'];
    return $out;
}

/** Validates and saves a create / edit form. Returns the row id. */
function entity_save($spec, $input, $id = null)
{
    $table = $spec['table'];
    $values = array();
    $stockInit = 0;
    foreach ($spec['fields'] as $col => $f) {
        $type = isset($f['type']) ? $f['type'] : 'text';
        $raw = isset($input[$col]) ? trim($input[$col]) : '';
        $label = $f['label'];
        if ($type == 'stock') {
            if (!$id) {
                if ($raw !== '' && !preg_match('/^\d+$/', $raw)) throw new ValidationException('« ' . $label . ' » doit être un nombre entier positif.');
                $stockInit = (int)$raw;
            }
            continue;
        }
        if ($raw === '') {
            if (!empty($f['required'])) throw new ValidationException('Le champ « ' . $label . ' » est obligatoire.');
            $values[$col] = null;
            continue;
        }
        if (!empty($f['max']) && mb_strlen($raw, 'UTF-8') > $f['max']) {
            throw new ValidationException('« ' . $label . ' » : ' . $f['max'] . ' caractères maximum.');
        }
        switch ($type) {
            case 'int':
                if (!preg_match('/^\d+$/', $raw)) throw new ValidationException('« ' . $label . ' » doit être un nombre entier positif.');
                $values[$col] = (int)$raw;
                break;
            case 'money':
                $v = num_or_null($raw);
                if ($v < 0) throw new ValidationException('« ' . $label . ' » ne peut pas être négatif.');
                $values[$col] = round($v, 2);
                break;
            case 'email':
                if (!preg_match('/^[^@\s]+@[^@\s]+\.[a-z]{2,}$/i', $raw)) throw new ValidationException('Adresse email invalide.');
                $values[$col] = $raw;
                break;
            case 'phone':
                $digits = preg_replace('/[^\d+]/', '', $raw);
                if (strlen($digits) < 9 || strlen($digits) > 15) throw new ValidationException('Numéro de téléphone invalide.');
                $values[$col] = $raw;
                break;
            case 'date':
                $t = strtotime($raw);
                if (!$t || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) throw new ValidationException('« ' . $label . ' » : date invalide.');
                if ($t > time()) throw new ValidationException('« ' . $label . ' » ne peut pas être dans le futur.');
                $values[$col] = $raw;
                break;
            case 'enum':
                $opts = $f['options'];
                $keys = array_keys($opts) === range(0, count($opts) - 1) ? array_values($opts) : array_keys($opts);
                if (!in_array($raw, $keys)) throw new ValidationException('« ' . $label . ' » : valeur non autorisée.');
                $values[$col] = $raw;
                break;
            case 'ref':
                $opts = entity_ref_options($f['ref']);
                if (!isset($opts[$raw])) throw new ValidationException('« ' . $label . ' » : choix invalide.');
                $values[$col] = (int)$raw;
                break;
            default:
                $values[$col] = $raw;
        }
        if (!empty($f['unique'])) {
            $dup = db_value('SELECT COUNT(*) FROM ' . $table . ' WHERE ' . $col . ' = ? AND id <> ?', array($values[$col], (int)$id));
            if ($dup) throw new ValidationException('« ' . $values[$col] . ' » existe déjà.');
        }
    }
    if (isset($values['prix'], $values['prix_achat']) && $values['prix'] < $values['prix_achat']) {
        throw new ValidationException('Le prix de vente est inférieur au prix d’achat.');
    }
    $cols = array_keys($values);
    if ($id) {
        $sets = array();
        foreach ($cols as $c) $sets[] = $c . ' = ?';
        $params = array_values($values);
        $params[] = (int)$id;
        db_exec('UPDATE ' . $table . ' SET ' . implode(', ', $sets) . ' WHERE id = ?', $params);
        return (int)$id;
    }
    if ($table == 'patient') {
        $cols[] = 'cree_le';
        $values['cree_le'] = date('Y-m-d');
    }
    db_begin();
    try {
        $new = db_insert('INSERT INTO ' . $table . ' (' . implode(', ', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')', array_values($values));
        if ($stockInit > 0) stock_move($spec['stock_article'], $new, $stockInit, 'Stock initial');
        db_commit();
        return $new;
    } catch (Exception $e) {
        db_rollback();
        throw $e;
    }
}

function entity_delete($spec, $id)
{
    foreach ($spec['guards'] as $g) {
        $n = isset($g[2]) ? $g[2] : 1;
        if (db_value($g[0], array_fill(0, $n, (int)$id)) > 0) throw new ValidationException($g[1]);
    }
    db_exec('DELETE FROM ' . $spec['table'] . ' WHERE id = ?', array((int)$id));
}

/** Plain-text value of a list cell (CSV, PDF, search). */
function entity_cell_text($col, $row)
{
    $key = $col[0];
    $type = $col[2];
    switch ($type) {
        case 'money': return number_format((float)$row[$key], 2, ',', ' ');
        case 'margin': return $row['prix'] > 0 ? round(($row['prix'] - $row['prix_achat']) / $row['prix'] * 100) . ' %' : '';
        case 'indice': return number_format((float)$row[$key], 2, ',', '');
        case 'days': return $row[$key] . ' j';
        case 'box': return $row[$key] . ' lentilles';
        default: return isset($row[$key]) ? (string)$row[$key] : '';
    }
}

/** HTML of a list cell. */
function entity_cell_html($col, $row)
{
    $key = $col[0];
    $v = isset($row[$key]) ? $row[$key] : null;
    switch ($col[2]) {
        case 'code': return '<span class="mono">' . h($v) . '</span>';
        case 'title':
            $sub = isset($col[3]) && !empty($row[$col[3]]) ? '<small>' . h($row[$col[3]]) . '</small>' : '';
            return '<div class="cell-title"><strong>' . h($v) . '</strong>' . $sub . '</div>';
        case 'chip': return $v === null ? '<span class="muted">—</span>' : '<span class="chip">' . h($v) . '</span>';
        case 'money': return '<span class="num">' . money($v) . '</span>';
        case 'int': return '<span class="num">' . (int)$v . '</span>';
        case 'margin':
            if ($row['prix'] <= 0) return '—';
            $pct = round(($row['prix'] - $row['prix_achat']) / $row['prix'] * 100);
            return '<span class="num">' . $pct . ' %</span>';
        case 'indice': return '<span class="num">' . number_format((float)$v, 2, ',', '') . '</span>';
        case 'days': return (int)$v . ' j';
        case 'box': return (int)$v . ' len.';
        case 'muted': return '<span class="muted">' . h($v) . '</span>';
        case 'phone': return $v ? '<a class="link" href="tel:' . h(preg_replace('/\s/', '', $v)) . '">' . h($v) . '</a>' : '—';
        case 'email': return $v ? '<a class="link" href="mailto:' . h($v) . '">' . h($v) . '</a>' : '—';
        case 'stock': return stock_badge($v, $row['seuil']);
        default: return $v === null || $v === '' ? '<span class="muted">—</span>' : h($v);
    }
}

function stock_badge($stock, $seuil)
{
    $stock = (int)$stock;
    if ($stock <= 0) return '<span class="badge tone-red"><i></i>Rupture</span>';
    if ($stock <= (int)$seuil) return '<span class="badge tone-amber"><i></i>' . $stock . ' · faible</span>';
    return '<span class="badge tone-green"><i></i>' . $stock . ' en stock</span>';
}
