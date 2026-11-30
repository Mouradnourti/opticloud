<?php
$id = (int)get('id');
if (is_post()) {
    csrf_check();
    if (post('do') == 'delete_rx') {
        rx_delete((int)post('rx'));
        flash('ok', 'Ordonnance supprimée.');
    } elseif (post('do') == 'delete') {
        entity_delete(entity_spec('patients'), $id);
        flash('ok', 'Fiche patient supprimée.');
        redirect('patients');
    }
    redirect('patient', array('id' => $id));
}
$p = db_row('SELECT * FROM patient WHERE id = ?', array($id));
if (!$p) { flash('error', 'Patient introuvable.'); redirect('patients'); }
$rxs = db_all('SELECT * FROM ordonnance WHERE idpatient = ? ORDER BY date_ordonnance DESC, id DESC', array($id));
$orders = db_all('SELECT c.*, m.modele AS m_modele, b.nom AS m_marque, l.nom AS l_nom, ' . order_total_sql() . ' - c.remise AS total,
                  ' . order_total_sql() . ' - c.remise - c.part_mutuelle - (SELECT COALESCE(SUM(montant),0) FROM paiement x WHERE x.idcommande = c.id) AS du
                  FROM commande c LEFT JOIN monture m ON m.id = c.idmonture LEFT JOIN marque b ON b.id = m.idmarque LEFT JOIN lentille l ON l.id = c.idlentille
                  WHERE c.idpatient = ? ORDER BY c.date_commande DESC, c.id DESC', array($id));
$ca = 0; $due = 0;
foreach ($orders as $o) if (!in_array($o['statut'], array('devis', 'annule'))) { $ca += $o['total']; $due += max(0, $o['du']); }

$actions = '<a class="btn" href="' . h(url('edit', array('e' => 'patients', 'id' => $id))) . '">' . icon('edit', 17) . 'Modifier</a>'
         . '<a class="btn" href="' . h(url('rx_form', array('patient' => $id))) . '">' . icon('rx', 17) . 'Nouvelle ordonnance</a>'
         . '<a class="btn btn-primary" href="' . h(url('order_form', array('patient' => $id))) . '">' . icon('plus', 17) . 'Nouvelle commande</a>';
layout_start($p['prenom'] . ' ' . $p['nom'], 'patients', 'Patient depuis le ' . fr_date($p['cree_le']) . ($p['date_naissance'] ? ' <span class="sep">·</span> ' . age($p['date_naissance']) . ' ans' : ''), $actions);
?>
<div class="grid one-two">
  <div class="stack">
    <div class="card profile">
      <?php echo avatar($p['prenom'], $p['nom'], $p['sexe'], 'xl'); ?>
      <h2><?php echo h($p['prenom'] . ' ' . $p['nom']); ?></h2>
      <p class="muted"><?php echo $p['sexe'] == 'F' ? 'Femme' : 'Homme'; ?><?php echo $p['date_naissance'] ? ' · ' . ($p['sexe'] == 'F' ? 'née' : 'né') . ' le ' . fr_date($p['date_naissance']) : ''; ?></p>
      <div class="profile-stats">
        <div><strong><?php echo count($orders); ?></strong><small>Commandes</small></div>
        <div><strong><?php echo money0($ca); ?></strong><small>Chiffre d’affaires</small></div>
        <div><strong class="<?php echo $due > 0 ? 'due-text' : ''; ?>"><?php echo money0($due); ?></strong><small>Reste dû</small></div>
      </div>
      <ul class="facts">
        <li><?php echo icon('phone', 15); ?><a class="link" href="tel:<?php echo h($p['telephone']); ?>"><?php echo h($p['telephone']); ?></a></li>
        <li><?php echo icon('mail', 15); ?><?php echo $p['email'] ? h($p['email']) : '<span class="muted">Pas d’email</span>'; ?></li>
        <li><?php echo icon('folder', 15); ?><?php echo h(trim($p['adresse'] . ', ' . $p['ville'], ', ')); ?></li>
        <li><?php echo icon('shield', 15); ?><?php echo $p['mutuelle'] ? h($p['mutuelle']) . ($p['numero_adherent'] ? ' · <span class="mono">' . h($p['numero_adherent']) . '</span>' : '') : 'Sans mutuelle'; ?></li>
      </ul>
      <?php if ($p['notes']): ?><div class="note info"><?php echo icon('bell', 16); ?><?php echo h($p['notes']); ?></div><?php endif; ?>
    </div>
  </div>

  <div class="stack">
    <div class="card">
      <div class="card-head"><div><h2>Ordonnances</h2><p><?php echo count($rxs); ?> ordonnance<?php echo count($rxs) > 1 ? 's' : ''; ?><?php if ($rxs) { $s = rx_state($rxs[0]['date_ordonnance']); echo ' · dernière : <span class="badge tone-' . $s[2] . '"><i></i>' . $s[1] . '</span>'; } ?></p></div>
        <a class="link-more" href="<?php echo h(url('rx_form', array('patient' => $id))); ?>"><?php echo icon('plus', 15); ?>Ajouter</a></div>
      <?php if (!$rxs): echo empty_state('rx', 'Aucune ordonnance', 'Saisissez l’ordonnance du patient pour préparer sa commande.');
      else: foreach ($rxs as $i => $rx): ?>
        <details class="rx-card"<?php echo $i == 0 ? ' open' : ''; ?>>
          <summary><span class="list-icon"><?php echo icon('rx', 16); ?></span>
            <span class="grow"><strong><?php echo fr_date($rx['date_ordonnance']); ?> · <?php echo h(rx_summary($rx)); ?></strong><small><?php echo h($rx['prescripteur']); ?></small></span>
            <span class="rx-actions">
              <a class="icon-btn" title="Imprimer" target="_blank" href="<?php echo h(url('pdf', array('type' => 'rx', 'id' => $rx['id']))); ?>"><?php echo icon('printer', 15); ?></a>
              <a class="icon-btn" title="Modifier" href="<?php echo h(url('rx_form', array('patient' => $id, 'id' => $rx['id']))); ?>"><?php echo icon('edit', 15); ?></a>
              <?php echo post_button('patient', array('id' => $id), array('do' => 'delete_rx', 'rx' => $rx['id']), icon('trash', 15), 'icon-btn', 'Supprimer cette ordonnance ?'); ?>
            </span>
          </summary>
          <?php include dirname(__FILE__) . '/_rx_table.php'; ?>
        </details>
      <?php endforeach; endif; ?>
    </div>

    <div class="card flush">
      <div class="card-head pad"><div><h2>Historique des commandes</h2></div></div>
      <?php if (!$orders): echo empty_state('bag', 'Aucune commande', 'Les commandes de ce patient apparaîtront ici.');
      else: ?>
      <table class="table">
        <thead><tr><th>N°</th><th>Équipement</th><th>Date</th><th>Statut</th><th class="r">Montant</th><th class="r">Reste dû</th></tr></thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
          <tr class="rowlink" data-href="<?php echo h(url('order', array('id' => $o['id']))); ?>">
            <td><span class="mono"><?php echo h($o['numero']); ?></span></td>
            <td><span class="item-line"><?php echo icon($o['idmonture'] ? 'glasses' : 'drop', 15); ?><?php echo h($o['idmonture'] ? $o['m_marque'] . ' ' . $o['m_modele'] : $o['l_nom']); ?></span></td>
            <td><?php echo fr_date($o['date_commande']); ?></td>
            <td><?php echo status_badge($o['statut']); ?></td>
            <td class="r num"><?php echo money($o['total']); ?></td>
            <td class="r num"><?php echo in_array($o['statut'], array('devis', 'annule')) ? '<span class="muted">—</span>' : ($o['du'] > 0.009 ? '<strong class="due-text">' . money($o['du']) . '</strong>' : '<span class="paid-text">Soldé</span>'); ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
    <?php if (!$orders && !$rxs) echo '<div>' . post_button('patient', array('id' => $id), array('do' => 'delete'), icon('trash', 16) . 'Supprimer la fiche', 'btn btn-danger-ghost', 'Supprimer définitivement cette fiche patient ?') . '</div>'; ?>
  </div>
</div>
<?php layout_end();
