<?php
$id = (int)get('id');
if (is_post()) {
    csrf_check();
    $do = post('do');
    if ($do == 'status') {
        order_set_status($id, post('to'));
        $st = order_statuses();
        flash('ok', 'Statut mis à jour : ' . $st[post('to')]['label'] . '.');
    } elseif ($do == 'pay') {
        order_add_payment($id, post('montant'), post('mode'));
        flash('ok', 'Paiement de ' . money(num_or_null(post('montant'))) . ' enregistré.');
    } elseif ($do == 'unpay') {
        order_delete_payment($id, (int)post('payment'));
        flash('ok', 'Paiement supprimé.');
    } elseif ($do == 'delete') {
        order_delete($id);
        flash('ok', 'Devis supprimé.');
        redirect('orders');
    }
    redirect('order', array('id' => $id));
}

$o = order_get($id);
if (!$o) { flash('error', 'Commande introuvable.'); redirect('orders'); }
$t = order_totals($o);
$st = order_statuses();
$payments = db_all('SELECT * FROM paiement WHERE idcommande = ? ORDER BY date_paiement, id', array($id));
$rx = $o['idordonnance'] ? db_row('SELECT * FROM ordonnance WHERE id = ?', array($o['idordonnance'])) : null;
$next = order_next_step($o['statut']);

$actions = '<a class="btn" href="' . h(url('pdf', array('type' => 'order', 'id' => $id))) . '" target="_blank">' . icon('printer', 17) . ($o['statut'] == 'devis' ? 'Imprimer le devis' : 'Imprimer la facture') . '</a>';
if ($o['statut'] == 'devis') {
    $actions .= '<a class="btn" href="' . h(url('order_form', array('id' => $id))) . '">' . icon('edit', 17) . 'Modifier</a>';
}
if ($next && ($next[0] != 'livre' || $t['due'] <= 0.009)) {
    $actions .= post_button('order', array('id' => $id), array('do' => 'status', 'to' => $next[0]), icon('arrow-right', 17) . h($next[1]), 'btn btn-primary');
}
layout_start($o['numero'], 'orders', status_badge($o['statut']) . ' <span class="sep">·</span> Créée le ' . fr_date($o['date_commande']) .
    ($o['date_prevue'] && $o['statut'] != 'livre' ? ' <span class="sep">·</span> Prévue le ' . fr_date($o['date_prevue']) : '') .
    ($o['date_livraison'] ? ' <span class="sep">·</span> Remise le ' . fr_date($o['date_livraison']) : ''), $actions);

// Progress through the workflow
$steps = array('devis', 'commande', 'atelier', 'pret', 'livre');
$pos = array_search($o['statut'], $steps);
?>
<?php if ($o['statut'] != 'annule'): ?>
<div class="steps card">
  <?php foreach ($steps as $i => $s): $state = $i < $pos ? 'done' : ($i == $pos ? 'now' : ''); ?>
    <div class="step <?php echo $state; ?>"><span class="step-dot"><?php echo $i < $pos ? icon('check', 14) : $i + 1; ?></span><span><?php echo h($st[$s]['label']); ?></span></div>
    <?php if ($i < count($steps) - 1): ?><span class="step-line <?php echo $i < $pos ? 'done' : ''; ?>"></span><?php endif; ?>
  <?php endforeach; ?>
</div>
<?php else: ?>
<div class="note warn big"><?php echo icon('x', 18); ?>Commande annulée — le stock a été réintégré.</div>
<?php endif; ?>

<div class="grid two-one">
  <div class="stack">
    <div class="card flush">
      <div class="card-head pad"><div><h2>Équipement</h2></div></div>
      <table class="table">
        <thead><tr><th>Article</th><th class="r">Qté</th><th class="r">Prix unitaire</th><th class="r">Total</th></tr></thead>
        <tbody>
        <?php foreach (order_lines($o) as $l): ?>
          <tr><td><div class="cell-title"><strong><?php echo h($l[0]); ?></strong><small><?php echo h($l[1]); ?></small></div></td>
              <td class="r num"><?php echo (int)$l[2]; ?></td><td class="r num"><?php echo money($l[3]); ?></td><td class="r num"><?php echo money($l[2] * $l[3]); ?></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <div class="totals">
        <div><span>Total brut</span><span><?php echo money($t['gross']); ?></span></div>
        <?php if ($t['remise'] > 0): ?><div><span>Remise</span><span>− <?php echo money($t['remise']); ?></span></div><?php endif; ?>
        <div class="strong"><span>Total TTC</span><span><?php echo money($t['net']); ?></span></div>
        <?php if ($t['mutuelle'] > 0): ?><div><span>Part mutuelle (<?php echo h($o['mutuelle'] ? $o['mutuelle'] : 'tiers payant'); ?>)</span><span>− <?php echo money($t['mutuelle']); ?></span></div><?php endif; ?>
        <div><span>À la charge du patient</span><span><?php echo money($t['patient']); ?></span></div>
        <div><span>Déjà payé</span><span><?php echo money($t['paid']); ?></span></div>
        <div class="due-row<?php echo $t['due'] <= 0.009 ? ' ok' : ''; ?>"><span>Reste à payer</span><span><?php echo $t['due'] <= 0.009 ? 'Soldé' : money($t['due']); ?></span></div>
      </div>
    </div>

    <?php if ($rx): ?>
    <div class="card">
      <div class="card-head"><div><h2>Ordonnance du <?php echo fr_date($rx['date_ordonnance']); ?></h2><p><?php echo h($rx['prescripteur']); ?> · <?php echo h(rx_summary($rx)); ?></p></div>
        <a class="link-more" href="<?php echo h(url('pdf', array('type' => 'rx', 'id' => $rx['id']))); ?>" target="_blank"><?php echo icon('printer', 15); ?>Imprimer</a></div>
      <?php include dirname(__FILE__) . '/_rx_table.php'; ?>
    </div>
    <?php endif; ?>

    <?php if ($o['notes']): ?><div class="card"><div class="card-head"><div><h2>Notes</h2></div></div><p class="prose"><?php echo nl2br(h($o['notes'])); ?></p></div><?php endif; ?>
  </div>

  <div class="stack">
    <div class="card">
      <div class="card-head"><div><h2>Patient</h2></div><a class="link-more" href="<?php echo h(url('patient', array('id' => $o['idpatient']))); ?>">Fiche<?php echo icon('chevron-right', 15); ?></a></div>
      <div class="who lg"><?php echo avatar($o['prenom'], $o['nom']); ?><div><strong><?php echo h($o['prenom'] . ' ' . $o['nom']); ?></strong><small><?php echo h($o['ville']); ?></small></div></div>
      <ul class="facts">
        <li><?php echo icon('phone', 15); ?><a class="link" href="tel:<?php echo h($o['telephone']); ?>"><?php echo h($o['telephone']); ?></a></li>
        <?php if ($o['email']): ?><li><?php echo icon('mail', 15); ?><?php echo h($o['email']); ?></li><?php endif; ?>
        <li><?php echo icon('shield', 15); ?><?php echo h($o['mutuelle'] ? $o['mutuelle'] . ($o['numero_adherent'] ? ' · ' . $o['numero_adherent'] : '') : 'Sans mutuelle'); ?></li>
      </ul>
    </div>

    <div class="card" id="paiement">
      <div class="card-head"><div><h2>Paiements</h2><p><?php echo count($payments); ?> règlement<?php echo count($payments) > 1 ? 's' : ''; ?></p></div></div>
      <?php if ($payments): ?>
      <ul class="list payments">
        <?php foreach ($payments as $p): ?>
          <li><span class="list-icon tone-green"><?php echo icon('wallet', 16); ?></span>
            <span class="grow"><strong><?php echo money($p['montant']); ?></strong><small><?php echo h($p['mode']); ?> · <?php echo fr_date($p['date_paiement']); ?></small></span>
            <?php if ($o['statut'] != 'livre') echo post_button('order', array('id' => $id), array('do' => 'unpay', 'payment' => $p['id']), icon('trash', 15), 'icon-btn', 'Supprimer ce paiement ?'); ?>
          </li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
      <?php if ($o['statut'] != 'annule' && $o['statut'] != 'devis' && $t['due'] > 0.009): ?>
        <form method="post" class="pay-form">
          <?php echo csrf_field(); ?><input type="hidden" name="do" value="pay">
          <label>Montant<input type="text" name="montant" inputmode="decimal" value="<?php echo h(number_format($t['due'], 2, ',', '')); ?>" required></label>
          <label>Mode<select name="mode"><option>Espèces</option><option>Carte</option><option>Chèque</option><option>Virement</option></select></label>
          <button class="btn btn-primary" type="submit"><?php echo icon('check', 16); ?>Encaisser</button>
        </form>
      <?php elseif ($o['statut'] == 'devis'): ?>
        <p class="muted small">Les paiements sont possibles une fois le devis validé.</p>
      <?php endif; ?>
    </div>

    <?php if (!in_array($o['statut'], array('livre', 'annule'))): ?>
    <div class="card subtle">
      <div class="card-head"><div><h2>Autres actions</h2></div></div>
      <div class="btn-col">
        <?php if ($o['statut'] == 'pret') echo post_button('order', array('id' => $id), array('do' => 'status', 'to' => 'atelier'), icon('workshop', 16) . 'Renvoyer à l’atelier', 'btn');
        echo post_button('order', array('id' => $id), array('do' => 'status', 'to' => 'annule'), icon('x', 16) . 'Annuler la commande', 'btn btn-danger-ghost', 'Annuler cette commande ? Le stock sera réintégré.');
        if ($o['statut'] == 'devis') echo post_button('order', array('id' => $id), array('do' => 'delete'), icon('trash', 16) . 'Supprimer le devis', 'btn btn-danger-ghost', 'Supprimer définitivement ce devis ?'); ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php layout_end();
