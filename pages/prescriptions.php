<?php
$rows = db_all('SELECT o.*, p.prenom, p.nom, p.sexe, (SELECT COUNT(*) FROM commande c WHERE c.idordonnance = o.id) AS commandes
                FROM ordonnance o JOIN patient p ON p.id = o.idpatient ORDER BY o.date_ordonnance DESC, o.id DESC');
$valid = 0; foreach ($rows as $r) { $s = rx_state($r['date_ordonnance']); if ($s[0] == 'valid') $valid++; }
layout_start('Ordonnances', 'prescriptions', count($rows) . ' ordonnances · ' . $valid . ' de moins d’un an',
             '<a class="btn btn-primary" href="' . h(url('patients')) . '">' . icon('plus', 17) . 'Nouvelle ordonnance</a>');
?>
<div class="toolbar">
  <label class="filter wide"><?php echo icon('search', 16); ?><input type="search" placeholder="Filtrer par patient, prescripteur, correction…" data-filter="#rx-table"></label>
</div>
<div class="card flush">
  <table class="table sortable" id="rx-table">
    <thead><tr><th data-type="date">Date</th><th>Patient</th><th>Prescripteur</th><th>OD</th><th>OG</th><th>Addition</th><th>Correction</th><th>Validité</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): $s = rx_state($r['date_ordonnance']); ?>
      <tr class="rowlink" data-href="<?php echo h(url('patient', array('id' => $r['idpatient']))); ?>">
        <td data-sort="<?php echo h($r['date_ordonnance']); ?>"><?php echo fr_date($r['date_ordonnance']); ?></td>
        <td><div class="who"><?php echo avatar($r['prenom'], $r['nom'], $r['sexe']); ?><strong><?php echo h($r['prenom'] . ' ' . $r['nom']); ?></strong></div></td>
        <td><?php echo h($r['prescripteur']); ?></td>
        <td class="mono"><?php echo diopter($r['od_sphere']); ?><?php echo $r['od_cylindre'] ? ' (' . diopter($r['od_cylindre']) . ' à ' . (int)$r['od_axe'] . '°)' : ''; ?></td>
        <td class="mono"><?php echo diopter($r['og_sphere']); ?><?php echo $r['og_cylindre'] ? ' (' . diopter($r['og_cylindre']) . ' à ' . (int)$r['og_axe'] . '°)' : ''; ?></td>
        <td class="mono"><?php echo $r['od_addition'] ? diopter($r['od_addition']) : '—'; ?></td>
        <td><span class="chip"><?php echo h(rx_summary($r)); ?></span></td>
        <td><span class="badge tone-<?php echo $s[2]; ?>"><i></i><?php echo h($s[1]); ?></span></td>
        <td class="r"><a class="icon-btn" title="Imprimer" target="_blank" href="<?php echo h(url('pdf', array('type' => 'rx', 'id' => $r['id']))); ?>"><?php echo icon('printer', 15); ?></a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php layout_end();
