<?php
$patient = (int)get('patient');
$id = int_or_null(get('id'));
$p = db_row('SELECT * FROM patient WHERE id = ?', array($patient));
if (!$p) { flash('error', 'Choisissez d’abord un patient.'); redirect('patients'); }
$error = null;
if ($id) {
    $v = db_row('SELECT * FROM ordonnance WHERE id = ? AND idpatient = ?', array($id, $patient));
    if (!$v) { flash('error', 'Ordonnance introuvable.'); redirect('patient', array('id' => $patient)); }
} else {
    $v = array_fill_keys(array_merge(array_keys(rx_fields()), array('prescripteur', 'remarques')), '');
    $v['date_ordonnance'] = date('Y-m-d');
}
if (is_post()) {
    $data = array();
    foreach (array_keys($v) as $k) $data[$k] = post($k, '');
    try {
        csrf_check();
        rx_save($patient, $data, $id);
        flash('ok', $id ? 'Ordonnance mise à jour.' : 'Ordonnance enregistrée.');
        if (!$id && post('then_order')) redirect('order_form', array('patient' => $patient));
        redirect('patient', array('id' => $patient));
    } catch (ValidationException $e) {
        $error = $e->getMessage();
        $v = array_merge($v, $data);
    }
}
$doctors = db_all('SELECT DISTINCT prescripteur FROM ordonnance WHERE prescripteur IS NOT NULL ORDER BY prescripteur');

function rx_input($name, $v, $f, $placeholder = '')
{
    $val = $v[$name];
    if ($val !== '' && $val !== null && $f[3] < 1) $val = number_format((float)$val, 2, '.', '');
    if ($val !== '' && $val !== null && $f[3] == 0.5) $val = rtrim(rtrim(number_format((float)$val, 1, '.', ''), '0'), '.');
    return '<input type="number" name="' . $name . '" value="' . h($val) . '" min="' . $f[1] . '" max="' . $f[2] . '" step="' . $f[3] . '" placeholder="' . h($placeholder) . '">';
}
$F = rx_fields();
layout_start(($id ? 'Modifier l’ordonnance' : 'Nouvelle ordonnance'), 'prescriptions', 'Patient : <a class="link" href="' . h(url('patient', array('id' => $patient))) . '">' . h($p['prenom'] . ' ' . $p['nom']) . '</a>',
             '<a class="btn" href="' . h(url('patient', array('id' => $patient))) . '">' . icon('arrow-left', 17) . 'Retour à la fiche</a>');
?>
<?php if ($error): ?><div class="toast toast-error static"><?php echo icon('alert', 18); ?><span><?php echo h($error); ?></span></div><?php endif; ?>
<form method="post" class="card form-card">
  <?php echo csrf_field(); ?>
  <div class="form-grid">
    <label>Date de l’ordonnance<input type="date" name="date_ordonnance" value="<?php echo h($v['date_ordonnance']); ?>" max="<?php echo date('Y-m-d'); ?>" required></label>
    <label>Prescripteur<input type="text" name="prescripteur" list="doctors" value="<?php echo h($v['prescripteur']); ?>" placeholder="Dr. …"></label>
    <datalist id="doctors"><?php foreach ($doctors as $d) echo '<option value="' . h($d['prescripteur']) . '">'; ?></datalist>
  </div>
  <table class="rx-table rx-edit">
    <thead><tr><th></th><th>Sphère</th><th>Cylindre</th><th>Axe (°)</th><th>Addition</th></tr></thead>
    <tbody>
      <?php foreach (array('od' => 'Œil droit', 'og' => 'Œil gauche') as $eye => $label): ?>
      <tr><th><span class="eye"><?php echo strtoupper($eye); ?></span><?php echo $label; ?></th>
        <td><?php echo rx_input($eye . '_sphere', $v, $F[$eye . '_sphere'], '0.00'); ?></td>
        <td><?php echo rx_input($eye . '_cylindre', $v, $F[$eye . '_cylindre'], '0.00'); ?></td>
        <td><?php echo rx_input($eye . '_axe', $v, $F[$eye . '_axe'], '0–180'); ?></td>
        <td><?php echo rx_input($eye . '_addition', $v, $F[$eye . '_addition'], '—'); ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p class="hint">Valeurs par pas de 0,25 dioptrie. L’axe n’est demandé que si un cylindre est saisi.</p>
  <div class="form-grid">
    <label>Écart pupillaire VL (mm)<?php echo rx_input('ecart_vl', $v, $F['ecart_vl'], '63'); ?></label>
    <label>Écart pupillaire VP (mm)<?php echo rx_input('ecart_vp', $v, $F['ecart_vp'], '60'); ?></label>
    <label class="wide">Remarques<textarea name="remarques" rows="2"><?php echo h($v['remarques']); ?></textarea></label>
  </div>
  <div class="form-actions">
    <a class="btn" href="<?php echo h(url('patient', array('id' => $patient))); ?>">Annuler</a>
    <?php if (!$id): ?><button class="btn" type="submit" name="then_order" value="1"><?php echo icon('bag', 17); ?>Enregistrer et créer une commande</button><?php endif; ?>
    <button class="btn btn-primary" type="submit"><?php echo icon('check', 17); ?>Enregistrer</button>
  </div>
</form>
<?php layout_end();
