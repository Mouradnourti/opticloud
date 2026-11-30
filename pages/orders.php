<?php
$st = order_statuses();
$status = get('status', '');
if ($status !== '' && !isset($st[$status])) $status = '';
$period = get('period', '');

$where = array('1=1');
$params = array();
if ($status !== '') { $where[] = 'c.statut = ?'; $params[] = $status; }
if ($period == 'month') { $where[] = 'c.date_commande >= ?'; $params[] = date('Y-m-01'); }
if ($period == '90') { $where[] = 'c.date_commande >= DATE_SUB(CURDATE(), INTERVAL 90 DAY)'; }
$rows = db_all('SELECT c.id, c.numero, c.statut, c.date_commande, c.date_prevue, c.idmonture, c.idlentille, p.prenom, p.nom, p.sexe, p.telephone,
                m.modele AS m_modele, b.nom AS m_marque, l.nom AS l_nom,
                ' . order_total_sql() . ' - c.remise AS total,
                ' . order_total_sql() . ' - c.remise - c.part_mutuelle - (SELECT COALESCE(SUM(montant),0) FROM paiement x WHERE x.idcommande = c.id) AS du
                FROM commande c JOIN patient p ON p.id = c.idpatient LEFT JOIN monture m ON m.id = c.idmonture LEFT JOIN marque b ON b.id = m.idmarque
                LEFT JOIN lentille l ON l.id = c.idlentille WHERE ' . implode(' AND ', $where) . ' ORDER BY c.date_commande DESC, c.id DESC', $params);
$counts = array('' => 0);
foreach (db_all('SELECT statut, COUNT(*) n FROM commande GROUP BY statut') as $r) { $counts[$r['statut']] = $r['n']; $counts[''] += $r['n']; }
$sum = 0; $due = 0;
foreach ($rows as $r) { if ($r['statut'] != 'annule' && $r['statut'] != 'devis') { $sum += $r['total']; if ($r['du'] > 0) $due += $r['du']; } }

$actions = '<a class="btn" href="' . h(url('export', array('e' => 'commandes', 'status' => $status, 'period' => $period))) . '">' . icon('download', 17) . 'Exporter CSV</a>'
         . '<a class="btn btn-primary" href="' . h(url('order_form')) . '">' . icon('plus', 17) . 'Nouvelle commande</a>';
layout_start('Commandes', 'orders', 'Devis, commandes et remises · ' . count($rows) . ' dossier' . (count($rows) > 1 ? 's' : '') . ' · ' . money0($sum) . ' confirmés' . ($due > 0 ? ' · ' . money0($due) . ' à encaisser' : ''), $actions);
?>
<div class="toolbar">
  <div class="tabs">
    <a class="tab<?php echo $status === '' ? ' active' : ''; ?>" href="<?php echo h(url('orders', array('period' => $period))); ?>">Toutes <em><?php echo (int)$counts['']; ?></em></a>
    <?php foreach ($st as $k => $m): ?>
      <a class="tab<?php echo $status === $k ? ' active' : ''; ?>" href="<?php echo h(url('orders', array('status' => $k, 'period' => $period))); ?>"><?php echo h($m['label']); ?> <em><?php echo isset($counts[$k]) ? (int)$counts[$k] : 0; ?></em></a>
    <?php endforeach; ?>
  </div>
  <div class="toolbar-right">
    <select class="select-sm" data-nav>
      <?php foreach (array('' => 'Toute la période', 'month' => 'Ce mois-ci', '90' => '90 derniers jours') as $k => $label): ?>
        <option value="<?php echo h(url('orders', array('status' => $status, 'period' => $k))); ?>"<?php echo $period === $k ? ' selected' : ''; ?>><?php echo h($label); ?></option>
      <?php endforeach; ?>
    </select>
    <label class="filter"><?php echo icon('search', 16); ?><input type="search" placeholder="Filtrer la liste…" data-filter="#orders-table"></label>
  </div>
</div>
<div class="card flush">
  <?php if (!$rows): echo empty_state('bag', 'Aucune commande', 'Aucun dossier ne correspond à ce filtre.', '<a class="btn btn-primary" href="' . h(url('order_form')) . '">' . icon('plus', 17) . 'Nouvelle commande</a>');
  else: ?>
  <table class="table sortable" id="orders-table">
    <thead><tr><th>N°</th><th>Patient</th><th>Équipement</th><th data-type="date">Date</th><th data-type="date">Prévue le</th><th>Statut</th><th class="r" data-type="num">Montant</th><th class="r" data-type="num">Reste dû</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r):
        $late = in_array($r['statut'], array('commande', 'atelier')) && $r['date_prevue'] && $r['date_prevue'] < date('Y-m-d'); ?>
      <tr class="rowlink" data-href="<?php echo h(url('order', array('id' => $r['id']))); ?>">
        <td><span class="mono"><?php echo h($r['numero']); ?></span></td>
        <td><div class="who"><?php echo avatar($r['prenom'], $r['nom'], $r['sexe']); ?><div><strong><?php echo h($r['prenom'] . ' ' . $r['nom']); ?></strong><small><?php echo h($r['telephone']); ?></small></div></div></td>
        <td><span class="item-line"><?php echo icon($r['idmonture'] ? 'glasses' : 'drop', 15); ?><?php echo h($r['idmonture'] ? $r['m_marque'] . ' ' . $r['m_modele'] : $r['l_nom']); ?></span></td>
        <td data-sort="<?php echo h($r['date_commande']); ?>"><?php echo fr_date($r['date_commande']); ?></td>
        <td data-sort="<?php echo h($r['date_prevue']); ?>"<?php echo $late ? ' class="late-text"' : ''; ?>><?php echo fr_date($r['date_prevue']); ?></td>
        <td><?php echo status_badge($r['statut']); ?></td>
        <td class="r num" data-sort="<?php echo h($r['total']); ?>"><?php echo money($r['total']); ?></td>
        <td class="r num" data-sort="<?php echo h($r['statut'] == 'annule' ? 0 : $r['du']); ?>"><?php echo $r['statut'] == 'annule' || $r['statut'] == 'devis' ? '<span class="muted">—</span>' : ($r['du'] > 0.009 ? '<strong class="due-text">' . money($r['du']) . '</strong>' : '<span class="paid-text">Soldé</span>'); ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>
<?php layout_end();
