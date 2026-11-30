<?php
if (is_post()) {
    csrf_check();
    $id = (int)post('id');
    $to = post('to');
    order_set_status($id, $to);
    $st = order_statuses();
    $num = db_value('SELECT numero FROM commande WHERE id = ?', array($id));
    flash('ok', $num . ' : ' . $st[$to]['label'] . '.');
    redirect('atelier');
}

$rows = db_all('SELECT c.*, p.prenom, p.nom, p.sexe, p.telephone, m.modele AS m_modele, b.nom AS m_marque, vd.nom AS vd_nom, vd.type AS vd_type, l.nom AS l_nom,
                ' . order_total_sql() . ' - c.remise - c.part_mutuelle - (SELECT COALESCE(SUM(montant),0) FROM paiement x WHERE x.idcommande = c.id) AS du
                FROM commande c JOIN patient p ON p.id = c.idpatient
                LEFT JOIN monture m ON m.id = c.idmonture LEFT JOIN marque b ON b.id = m.idmarque
                LEFT JOIN verre vd ON vd.id = c.idverre_od LEFT JOIN lentille l ON l.id = c.idlentille
                WHERE c.statut IN (\'devis\',\'commande\',\'atelier\',\'pret\') ORDER BY c.date_prevue, c.id');
$cols = array('commande' => array(), 'atelier' => array(), 'pret' => array());
$quotes = array();
foreach ($rows as $r) {
    if ($r['statut'] == 'devis') $quotes[] = $r; else $cols[$r['statut']][] = $r;
}
$st = order_statuses();
$hints = array('commande' => 'Verres commandés au laboratoire', 'atelier' => 'Montage et contrôle en cours', 'pret' => 'À remettre au patient');

layout_start('Atelier', 'atelier', 'Suivi des équipements, de la commande à la remise · un clic pour passer à l’étape suivante',
             '<a class="btn" href="' . h(url('orders')) . '">' . icon('bag', 17) . 'Toutes les commandes</a>');
?>
<div class="board">
<?php foreach ($cols as $s => $list): ?>
  <section class="board-col">
    <header class="board-head tone-line-<?php echo $st[$s]['tone']; ?>">
      <span class="pipe-icon tone-<?php echo $st[$s]['tone']; ?>"><?php echo icon($st[$s]['icon'], 16); ?></span>
      <div><h2><?php echo h($st[$s]['label']); ?></h2><p><?php echo h($hints[$s]); ?></p></div>
      <span class="count"><?php echo count($list); ?></span>
    </header>
    <?php if (!$list): ?><div class="board-empty">Aucun dossier</div><?php endif; ?>
    <?php foreach ($list as $o):
        $late = $o['date_prevue'] && $o['date_prevue'] < date('Y-m-d') && $s != 'pret';
        $next = order_next_step($s);
        $what = $o['idmonture'] ? $o['m_marque'] . ' ' . $o['m_modele'] : 'Lentilles ' . $o['l_nom'];
        $lens = $o['idverre_od'] ? $o['vd_nom'] : ''; ?>
      <article class="job<?php echo $late ? ' late' : ''; ?>">
        <a class="job-main" href="<?php echo h(url('order', array('id' => $o['id']))); ?>">
          <div class="job-top"><span class="mono"><?php echo h($o['numero']); ?></span>
            <?php if ($late): ?><span class="badge tone-red"><i></i>En retard</span>
            <?php elseif ($o['date_prevue']): ?><span class="job-date"><?php echo icon('clock', 14); ?><?php echo fr_date($o['date_prevue']); ?></span><?php endif; ?>
          </div>
          <div class="who"><?php echo avatar($o['prenom'], $o['nom'], $o['sexe']); ?><div><strong><?php echo h($o['prenom'] . ' ' . $o['nom']); ?></strong><small><?php echo h($o['telephone']); ?></small></div></div>
          <ul class="job-items">
            <li><?php echo icon($o['idmonture'] ? 'glasses' : 'drop', 15); ?><?php echo h($what); ?></li>
            <?php if ($lens): ?><li><?php echo icon('lens', 15); ?><?php echo h($lens); ?></li><?php endif; ?>
          </ul>
        </a>
        <footer class="job-foot">
          <?php if ($o['du'] > 0.009): ?><span class="due"><?php echo money0($o['du']); ?> à encaisser</span><?php else: ?><span class="paid"><?php echo icon('check', 14); ?>Soldé</span><?php endif; ?>
          <?php if ($next && ($next[0] != 'livre' || $o['du'] <= 0.009)):
              echo post_button('atelier', array(), array('id' => $o['id'], 'to' => $next[0]), h($next[1]) . icon('arrow-right', 15), 'btn btn-sm btn-primary');
          elseif ($next): ?>
            <a class="btn btn-sm" href="<?php echo h(url('order', array('id' => $o['id']))); ?>#paiement">Encaisser<?php echo icon('arrow-right', 15); ?></a>
          <?php endif; ?>
        </footer>
      </article>
    <?php endforeach; ?>
  </section>
<?php endforeach; ?>
</div>

<div class="card flush" style="margin-top:22px">
  <div class="card-head pad"><div><h2>Devis en attente</h2><p><?php echo count($quotes); ?> devis non encore validés par le patient</p></div></div>
  <?php if (!$quotes): echo empty_state('file', 'Aucun devis', 'Les devis en attente de validation apparaîtront ici.');
  else: ?>
  <table class="table">
    <thead><tr><th>N°</th><th>Patient</th><th>Équipement</th><th>Date</th><th class="r">Montant</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($quotes as $o): ?>
      <tr>
        <td><a class="mono link" href="<?php echo h(url('order', array('id' => $o['id']))); ?>"><?php echo h($o['numero']); ?></a></td>
        <td><div class="who"><?php echo avatar($o['prenom'], $o['nom'], $o['sexe']); ?><strong><?php echo h($o['prenom'] . ' ' . $o['nom']); ?></strong></div></td>
        <td><?php echo h($o['idmonture'] ? $o['m_marque'] . ' ' . $o['m_modele'] : 'Lentilles ' . $o['l_nom']); ?></td>
        <td><?php echo fr_date($o['date_commande']); ?></td>
        <td class="r num"><?php echo money($o['prix_monture'] + $o['prix_verre_od'] + $o['prix_verre_og'] + $o['prix_lentille'] * $o['qte_lentille'] - $o['remise']); ?></td>
        <td class="r"><?php echo post_button('atelier', array(), array('id' => $o['id'], 'to' => 'commande'), 'Valider' . icon('arrow-right', 15), 'btn btn-sm'); ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>
<?php layout_end();
