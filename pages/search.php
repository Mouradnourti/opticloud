<?php
$q = get('q', '');
$like = '%' . $q . '%';
$patients = $orders = $frames = $contacts = array();
if (mb_strlen($q, 'UTF-8') >= 2) {
    $patients = db_all('SELECT id, prenom, nom, sexe, telephone, ville FROM patient WHERE CONCAT(prenom, \' \', nom) LIKE ? OR CONCAT(nom, \' \', prenom) LIKE ? OR telephone LIKE ? OR email LIKE ? ORDER BY nom LIMIT 10', array($like, $like, $like, $like));
    $orders = db_all('SELECT c.id, c.numero, c.statut, c.date_commande, p.prenom, p.nom FROM commande c JOIN patient p ON p.id = c.idpatient WHERE c.numero LIKE ? OR CONCAT(p.prenom, \' \', p.nom) LIKE ? ORDER BY c.date_commande DESC LIMIT 10', array($like, $like));
    $frames = db_all('SELECT m.id, m.reference, m.modele, m.stock, m.seuil, m.prix, b.nom AS marque FROM monture m LEFT JOIN marque b ON b.id = m.idmarque WHERE m.reference LIKE ? OR m.modele LIKE ? OR b.nom LIKE ? LIMIT 10', array($like, $like, $like));
    $contacts = db_all('SELECT id, reference, nom, stock, seuil, prix FROM lentille WHERE reference LIKE ? OR nom LIKE ? LIMIT 10', array($like, $like));
}
$total = count($patients) + count($orders) + count($frames) + count($contacts);
if (count($patients) == 1 && $total == 1) redirect('patient', array('id' => $patients[0]['id']));
if (count($orders) == 1 && $total == 1) redirect('order', array('id' => $orders[0]['id']));
layout_start('Recherche', '', $q === '' ? 'Saisissez au moins deux caractères.' : $total . ' résultat' . ($total > 1 ? 's' : '') . ' pour « ' . h($q) . ' »');
if ($q !== '' && !$total) echo '<div class="card">' . empty_state('search', 'Aucun résultat', 'Essayez un nom, un numéro de téléphone, un numéro de commande (OC-…) ou une référence.') . '</div>';
?>
<div class="grid two">
<?php if ($patients): ?><div class="card"><div class="card-head"><div><h2>Patients</h2></div></div><ul class="list">
  <?php foreach ($patients as $p): ?><li><a href="<?php echo h(url('patient', array('id' => $p['id']))); ?>"><?php echo avatar($p['prenom'], $p['nom'], $p['sexe']); ?><span class="grow"><strong><?php echo h($p['prenom'] . ' ' . $p['nom']); ?></strong><small><?php echo h($p['telephone'] . ' · ' . $p['ville']); ?></small></span><?php echo icon('chevron-right', 16); ?></a></li><?php endforeach; ?>
</ul></div><?php endif; ?>
<?php if ($orders): ?><div class="card"><div class="card-head"><div><h2>Commandes</h2></div></div><ul class="list">
  <?php foreach ($orders as $o): ?><li><a href="<?php echo h(url('order', array('id' => $o['id']))); ?>"><span class="list-icon"><?php echo icon('bag', 16); ?></span><span class="grow"><strong><?php echo h($o['numero']); ?></strong><small><?php echo h($o['prenom'] . ' ' . $o['nom'] . ' · ' . fr_date($o['date_commande'])); ?></small></span><?php echo status_badge($o['statut']); ?></a></li><?php endforeach; ?>
</ul></div><?php endif; ?>
<?php if ($frames): ?><div class="card"><div class="card-head"><div><h2>Montures</h2></div></div><ul class="list">
  <?php foreach ($frames as $f): ?><li><a href="<?php echo h(url('edit', array('e' => 'montures', 'id' => $f['id']))); ?>"><span class="list-icon"><?php echo icon('glasses', 16); ?></span><span class="grow"><strong><?php echo h($f['marque'] . ' ' . $f['modele']); ?></strong><small><?php echo h($f['reference'] . ' · ' . money0($f['prix'])); ?></small></span><?php echo stock_badge($f['stock'], $f['seuil']); ?></a></li><?php endforeach; ?>
</ul></div><?php endif; ?>
<?php if ($contacts): ?><div class="card"><div class="card-head"><div><h2>Lentilles</h2></div></div><ul class="list">
  <?php foreach ($contacts as $c): ?><li><a href="<?php echo h(url('edit', array('e' => 'lentilles', 'id' => $c['id']))); ?>"><span class="list-icon"><?php echo icon('drop', 16); ?></span><span class="grow"><strong><?php echo h($c['nom']); ?></strong><small><?php echo h($c['reference'] . ' · ' . money0($c['prix'])); ?></small></span><?php echo stock_badge($c['stock'], $c['seuil']); ?></a></li><?php endforeach; ?>
</ul></div><?php endif; ?>
</div>
<?php layout_end();
