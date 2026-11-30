<?php
/* CSV export (semicolon separated, UTF-8 with BOM so Excel opens accents correctly). */
$e = get('e');
$rows = array();
if ($e == 'commandes') {
    $st = order_statuses();
    $where = array('1=1'); $params = array();
    if (get('status') && isset($st[get('status')])) { $where[] = 'c.statut = ?'; $params[] = get('status'); }
    if (get('period') == 'month') { $where[] = 'c.date_commande >= ?'; $params[] = date('Y-m-01'); }
    if (get('period') == '90') $where[] = 'c.date_commande >= DATE_SUB(CURDATE(), INTERVAL 90 DAY)';
    $rows[] = array('Numéro', 'Date', 'Patient', 'Téléphone', 'Statut', 'Total brut', 'Remise', 'Part mutuelle', 'Payé', 'Reste dû');
    foreach (db_all('SELECT c.*, p.prenom, p.nom, p.telephone, (SELECT COALESCE(SUM(montant),0) FROM paiement x WHERE x.idcommande = c.id) AS paye
                     FROM commande c JOIN patient p ON p.id = c.idpatient WHERE ' . implode(' AND ', $where) . ' ORDER BY c.date_commande DESC', $params) as $o) {
        $t = order_totals($o);
        $rows[] = array($o['numero'], fr_date($o['date_commande']), $o['prenom'] . ' ' . $o['nom'], $o['telephone'], $st[$o['statut']]['label'],
                        money($t['gross'], false), money($t['remise'], false), money($t['mutuelle'], false), money($t['paid'], false),
                        money(in_array($o['statut'], array('devis', 'annule')) ? 0 : $t['due'], false));
    }
    $name = 'commandes';
} elseif ($e == 'patients') {
    $rows[] = array('Nom', 'Prénom', 'Sexe', 'Date de naissance', 'Téléphone', 'Email', 'Ville', 'Adresse', 'Mutuelle', 'N° adhérent', 'Patient depuis');
    foreach (db_all('SELECT * FROM patient ORDER BY nom, prenom') as $p) {
        $rows[] = array($p['nom'], $p['prenom'], $p['sexe'], fr_date($p['date_naissance']), $p['telephone'], $p['email'], $p['ville'], $p['adresse'], $p['mutuelle'], $p['numero_adherent'], fr_date($p['cree_le']));
    }
    $name = 'patients';
} else {
    $spec = entity_spec($e);
    $head = array();
    foreach ($spec['columns'] as $c) $head[] = $c[1];
    $rows[] = $head;
    foreach (db_all($spec['list_sql']) as $r) {
        $line = array();
        foreach ($spec['columns'] as $c) $line[] = entity_cell_text($c, $r);
        $rows[] = $line;
    }
    $name = $spec['key'];
}
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="opticloud-' . $name . '-' . date('Y-m-d') . '.csv"');
$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");
foreach ($rows as $r) fputcsv($out, $r, ';');
fclose($out);
exit;
