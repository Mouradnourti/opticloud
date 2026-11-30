<?php
$rows = db_all('SELECT p.*, (SELECT COUNT(*) FROM commande c WHERE c.idpatient = p.id AND c.statut <> \'annule\') AS commandes,
                (SELECT COALESCE(SUM(' . order_total_sql() . ' - c.remise),0) FROM commande c WHERE c.idpatient = p.id AND c.statut NOT IN (\'devis\',\'annule\')) AS ca,
                (SELECT MAX(date_commande) FROM commande c WHERE c.idpatient = p.id) AS derniere,
                (SELECT MAX(date_ordonnance) FROM ordonnance o WHERE o.idpatient = p.id) AS last_rx
                FROM patient p ORDER BY p.nom, p.prenom');
$withMut = 0; foreach ($rows as $r) if ($r['mutuelle']) $withMut++;
$actions = '<a class="btn" href="' . h(url('export', array('e' => 'patients'))) . '">' . icon('download', 17) . 'Exporter CSV</a>'
         . '<a class="btn btn-primary" href="' . h(url('edit', array('e' => 'patients'))) . '">' . icon('plus', 17) . 'Nouveau patient</a>';
layout_start('Patients', 'patients', count($rows) . ' patients · ' . $withMut . ' avec mutuelle', $actions);
?>
<div class="toolbar">
  <label class="filter wide"><?php echo icon('search', 16); ?><input type="search" placeholder="Filtrer par nom, téléphone, ville, mutuelle…" data-filter="#patients-table" autofocus></label>
</div>
<div class="card flush">
  <table class="table sortable" id="patients-table">
    <thead><tr><th>Patient</th><th>Téléphone</th><th>Ville</th><th>Mutuelle</th><th data-type="date">Dernière ordonnance</th><th class="r" data-type="num">Commandes</th><th class="r" data-type="num">Chiffre d’affaires</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr class="rowlink" data-href="<?php echo h(url('patient', array('id' => $r['id']))); ?>">
        <td><div class="who"><?php echo avatar($r['prenom'], $r['nom'], $r['sexe']); ?><div><strong><?php echo h($r['nom'] . ' ' . $r['prenom']); ?></strong><small><?php echo $r['date_naissance'] ? age($r['date_naissance']) . ' ans' : '—'; ?><?php echo $r['email'] ? ' · ' . h($r['email']) : ''; ?></small></div></div></td>
        <td><?php echo h($r['telephone']); ?></td>
        <td><?php echo h($r['ville']); ?></td>
        <td><?php echo $r['mutuelle'] ? '<span class="chip">' . h($r['mutuelle']) . '</span>' : '<span class="muted">—</span>'; ?></td>
        <td data-sort="<?php echo h($r['last_rx']); ?>"><?php if ($r['last_rx']) { $s = rx_state($r['last_rx']); echo fr_date($r['last_rx']) . ($s[0] != 'valid' ? ' <span class="badge tone-' . $s[2] . '"><i></i>' . $s[1] . '</span>' : ''); } else echo '<span class="muted">—</span>'; ?></td>
        <td class="r num"><?php echo (int)$r['commandes']; ?></td>
        <td class="r num" data-sort="<?php echo h($r['ca']); ?>"><?php echo money0($r['ca']); ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php layout_end();
