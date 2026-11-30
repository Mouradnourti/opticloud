<?php
$id = int_or_null(get('id'));
$error = null;
$fields = array('idpatient', 'idordonnance', 'date_commande', 'idmonture', 'idverre_od', 'idverre_og', 'idlentille', 'qte_lentille', 'remise', 'part_mutuelle', 'date_prevue', 'notes');

if ($id) {
    $o = db_row('SELECT * FROM commande WHERE id = ?', array($id));
    if (!$o) { flash('error', 'Commande introuvable.'); redirect('orders'); }
    if ($o['statut'] != 'devis') { flash('error', 'Seuls les devis peuvent être modifiés.'); redirect('order', array('id' => $id)); }
    $v = $o;
} else {
    $v = array_fill_keys($fields, '');
    $v['idpatient'] = get('patient', '');
    $v['date_commande'] = date('Y-m-d');
    $v['date_prevue'] = date('Y-m-d', strtotime('+6 days'));
    $v['qte_lentille'] = 2;
    if ($v['idpatient']) $v['idordonnance'] = db_value('SELECT id FROM ordonnance WHERE idpatient = ? ORDER BY date_ordonnance DESC, id DESC LIMIT 1', array((int)$v['idpatient']));
}

if (is_post()) {
    $data = array();
    foreach ($fields as $f) $data[$f] = post($f, '');
    try {
        csrf_check();
        $saved = order_save($data, $id);
        $num = db_value('SELECT numero FROM commande WHERE id = ?', array($saved));
        if (!$id && post('validate')) {
            order_set_status($saved, 'commande');
            flash('ok', 'Commande ' . $num . ' créée et validée — stock mis à jour.');
        } else {
            flash('ok', ($id ? 'Devis ' . $num . ' mis à jour.' : 'Devis ' . $num . ' créé.'));
        }
        redirect('order', array('id' => $saved));
    } catch (ValidationException $e) {
        $error = $e->getMessage();
        $v = array_merge($v, $data);
    }
}

$patients = db_all('SELECT id, prenom, nom, telephone, mutuelle FROM patient ORDER BY nom, prenom');
$rxs = db_all('SELECT * FROM ordonnance ORDER BY date_ordonnance DESC, id DESC');
$rxByPatient = array();
foreach ($rxs as $r) {
    $rxByPatient[$r['idpatient']][] = array('id' => $r['id'], 'label' => fr_date($r['date_ordonnance']) . ' · ' . rx_summary($r),
        'add' => (float)$r['od_addition'] > 0, 'od' => diopter($r['od_sphere']) . ($r['od_cylindre'] ? ' (' . diopter($r['od_cylindre']) . ' à ' . $r['od_axe'] . '°)' : ''),
        'og' => diopter($r['og_sphere']) . ($r['og_cylindre'] ? ' (' . diopter($r['og_cylindre']) . ' à ' . $r['og_axe'] . '°)' : ''));
}
$frames = db_all('SELECT m.id, m.reference, m.modele, m.prix, m.stock, b.nom AS marque, c.nom AS cat FROM monture m LEFT JOIN marque b ON b.id = m.idmarque LEFT JOIN categorie c ON c.id = m.idcategorie ORDER BY b.nom, m.modele');
$lenses = db_all('SELECT v.id, v.nom, v.type, v.indice, v.traitement, v.prix FROM verre v ORDER BY v.type, v.prix');
$contacts = db_all('SELECT l.id, l.nom, l.prix, l.stock, l.conditionnement, l.renouvellement FROM lentille l ORDER BY l.nom');

function opt($value, $label, $current, $attrs = '')
{
    return '<option value="' . h($value) . '"' . ((string)$value === (string)$current ? ' selected' : '') . $attrs . '>' . h($label) . '</option>';
}

layout_start($id ? 'Modifier le devis ' . $o['numero'] : 'Nouvelle commande', 'orders', 'Les prix sont repris du catalogue. Le stock n’est déduit qu’à la validation de la commande.',
             '<a class="btn" href="' . h($id ? url('order', array('id' => $id)) : url('orders')) . '">' . icon('arrow-left', 17) . 'Retour</a>');
?>
<?php if ($error): ?><div class="toast toast-error static"><?php echo icon('alert', 18); ?><span><?php echo h($error); ?></span></div><?php endif; ?>
<form method="post" class="grid two-one" id="order-form" data-rx='<?php echo h(json_encode($rxByPatient)); ?>'>
  <?php echo csrf_field(); ?>
  <div class="stack">
    <div class="card">
      <div class="card-head"><div><h2><span class="num-step">1</span>Patient et ordonnance</h2></div>
        <a class="link-more" href="<?php echo h(url('edit', array('e' => 'patients'))); ?>"><?php echo icon('plus', 15); ?>Nouveau patient</a></div>
      <div class="form-grid">
        <label class="wide">Patient
          <select name="idpatient" required data-patient>
            <option value="">— Choisir un patient —</option>
            <?php foreach ($patients as $p) echo opt($p['id'], $p['nom'] . ' ' . $p['prenom'] . ' · ' . $p['telephone'], $v['idpatient'], ' data-mutuelle="' . h($p['mutuelle']) . '"'); ?>
          </select>
        </label>
        <label class="wide">Ordonnance
          <select name="idordonnance" data-rx-select data-current="<?php echo h($v['idordonnance']); ?>"><option value="">Sans ordonnance</option></select>
          <small class="hint" data-rx-hint></small>
        </label>
        <label>Date<input type="date" name="date_commande" value="<?php echo h($v['date_commande']); ?>" required></label>
        <label>Livraison prévue<input type="date" name="date_prevue" value="<?php echo h($v['date_prevue']); ?>"></label>
      </div>
    </div>

    <div class="card">
      <div class="card-head"><div><h2><span class="num-step">2</span>Lunettes</h2><p>Monture et verres — laissez vide pour une commande de lentilles seules.</p></div></div>
      <div class="form-grid">
        <label class="wide">Monture
          <select name="idmonture" data-price-field>
            <option value="" data-price="0">— Aucune monture —</option>
            <?php foreach ($frames as $f) {
                $out = $f['stock'] <= 0;
                echo opt($f['id'], $f['marque'] . ' ' . $f['modele'] . ' · ' . $f['reference'] . ' — ' . money0($f['prix']) . ($out ? ' · rupture' : ' · ' . $f['stock'] . ' en stock'), $v['idmonture'],
                         ' data-price="' . h($f['prix']) . '"' . ($out ? ' data-out="1"' : ''));
            } ?>
          </select>
        </label>
        <label>Verre œil droit (OD)
          <select name="idverre_od" data-price-field data-lens="od">
            <option value="" data-price="0">— Aucun —</option>
            <?php foreach ($lenses as $l) echo opt($l['id'], $l['nom'] . ' — ' . money0($l['prix']), $v['idverre_od'], ' data-price="' . h($l['prix']) . '" data-type="' . h($l['type']) . '"'); ?>
          </select>
        </label>
        <label>Verre œil gauche (OG)
          <select name="idverre_og" data-price-field data-lens="og">
            <option value="" data-price="0">— Aucun —</option>
            <?php foreach ($lenses as $l) echo opt($l['id'], $l['nom'] . ' — ' . money0($l['prix']), $v['idverre_og'], ' data-price="' . h($l['prix']) . '" data-type="' . h($l['type']) . '"'); ?>
          </select>
        </label>
        <label class="check wide"><input type="checkbox" data-same-lens checked> Même verre pour les deux yeux</label>
      </div>
    </div>

    <div class="card">
      <div class="card-head"><div><h2><span class="num-step">3</span>Lentilles de contact</h2></div></div>
      <div class="form-grid">
        <label class="wide">Lentilles
          <select name="idlentille" data-price-field data-qty="qte_lentille">
            <option value="" data-price="0">— Aucune —</option>
            <?php foreach ($contacts as $c) echo opt($c['id'], $c['nom'] . ' · ' . $c['renouvellement'] . ', boîte de ' . $c['conditionnement'] . ' — ' . money0($c['prix']) . ' · ' . $c['stock'] . ' en stock', $v['idlentille'], ' data-price="' . h($c['prix']) . '"'); ?>
          </select>
        </label>
        <label>Nombre de boîtes<input type="number" name="qte_lentille" min="1" max="24" value="<?php echo h($v['qte_lentille'] ? $v['qte_lentille'] : 2); ?>"></label>
      </div>
    </div>

    <div class="card">
      <div class="card-head"><div><h2><span class="num-step">4</span>Remise et notes</h2></div></div>
      <div class="form-grid">
        <label>Remise (DH)<input type="text" inputmode="decimal" name="remise" value="<?php echo h($v['remise'] > 0 ? $v['remise'] : ''); ?>" placeholder="0" data-amount></label>
        <label>Part mutuelle (DH)<input type="text" inputmode="decimal" name="part_mutuelle" value="<?php echo h($v['part_mutuelle'] > 0 ? $v['part_mutuelle'] : ''); ?>" placeholder="0" data-amount>
          <small class="hint" data-mutuelle-hint></small></label>
        <label class="wide">Notes<textarea name="notes" rows="3" placeholder="Ajustage, délai, consignes…"><?php echo h($v['notes']); ?></textarea></label>
      </div>
    </div>
  </div>

  <aside class="stack sticky">
    <div class="card summary">
      <div class="card-head"><div><h2>Récapitulatif</h2></div></div>
      <div class="totals">
        <div><span>Monture</span><span data-sum="idmonture">0,00 DH</span></div>
        <div><span>Verres</span><span data-sum="verres">0,00 DH</span></div>
        <div><span>Lentilles</span><span data-sum="idlentille">0,00 DH</span></div>
        <div><span>Remise</span><span data-sum="remise">0,00 DH</span></div>
        <div class="strong"><span>Total TTC</span><span data-sum="net">0,00 DH</span></div>
        <div><span>Part mutuelle</span><span data-sum="mutuelle">0,00 DH</span></div>
        <div class="due-row"><span>À la charge du patient</span><span data-sum="patient">0,00 DH</span></div>
      </div>
      <p class="warn-text" data-out-warning hidden><?php echo icon('alert', 15); ?>Cette monture est en rupture : la commande ne pourra pas être validée.</p>
      <div class="btn-col">
        <?php if (!$id): ?><button class="btn btn-primary" type="submit" name="validate" value="1"><?php echo icon('check', 17); ?>Créer et valider la commande</button><?php endif; ?>
        <button class="btn<?php echo $id ? ' btn-primary' : ''; ?>" type="submit"><?php echo icon('file', 17); ?><?php echo $id ? 'Enregistrer le devis' : 'Enregistrer comme devis'; ?></button>
      </div>
    </div>
  </aside>
</form>
<?php layout_end();
