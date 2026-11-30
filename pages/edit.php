<?php
$spec = entity_spec(get('e'));
$id = int_or_null(get('id'));
$error = null;
$isPatient = $spec['key'] == 'patients';
$back = $isPatient ? ($id ? url('patient', array('id' => $id)) : url('patients')) : url('list', array('e' => $spec['key']));

if ($id) {
    $v = db_row('SELECT * FROM ' . $spec['table'] . ' WHERE id = ?', array($id));
    if (!$v) { flash('error', 'Élément introuvable.'); header('Location: ' . $back); exit; }
} else {
    $v = array();
    foreach ($spec['fields'] as $col => $f) $v[$col] = isset($f['default']) ? $f['default'] : '';
}
if (is_post()) {
    $data = array();
    foreach ($spec['fields'] as $col => $f) $data[$col] = post($col, '');
    try {
        csrf_check();
        $saved = entity_save($spec, $data, $id);
        $e = !empty($spec['fem']) ? 'e' : '';
        flash('ok', ucfirst(entity_noun($spec, true)) . ($id ? ' a été mis' . $e . ' à jour.' : ' a été ajouté' . $e . '.'));
        if ($isPatient) redirect('patient', array('id' => $saved));
        redirect('list', array('e' => $spec['key']));
    } catch (ValidationException $e) {
        $error = $e->getMessage();
        $v = array_merge($v, $data);
    }
}

$title = $id ? 'Modifier ' . entity_noun($spec, true) : 'Ajouter ' . entity_noun($spec);
layout_start(ucfirst($title), $isPatient ? 'patients' : 'list:' . $spec['key'], $id && !$isPatient ? h($spec['title']) : '',
             '<a class="btn" href="' . h($back) . '">' . icon('arrow-left', 17) . 'Retour</a>');
?>
<?php if ($error): ?><div class="toast toast-error static"><?php echo icon('alert', 18); ?><span><?php echo h($error); ?></span></div><?php endif; ?>
<form method="post" class="card form-card" novalidate>
  <?php echo csrf_field(); ?>
  <div class="form-grid">
  <?php foreach ($spec['fields'] as $col => $f):
      $type = isset($f['type']) ? $f['type'] : 'text';
      $val = isset($v[$col]) ? $v[$col] : '';
      $req = !empty($f['required']);
      if ($type == 'stock' && $id): ?>
        <label>Stock actuel<input type="text" value="<?php echo (int)$val; ?>" disabled>
          <small class="hint">Le stock se modifie par un <a class="link" href="<?php echo h(url('stock', array('article' => $spec['stock_article'], 'id' => $id))); ?>">mouvement de stock</a>.</small></label>
        <?php continue; endif; ?>
    <label class="<?php echo !empty($f['wide']) || $type == 'textarea' ? 'wide' : ''; ?>"><?php echo h($f['label']); ?><?php echo $req ? ' <span class="req">*</span>' : ''; ?>
      <?php if ($type == 'enum' || $type == 'ref'):
          $opts = $type == 'ref' ? entity_ref_options($f['ref']) : $f['options'];
          $assoc = $type == 'ref' || array_keys($opts) !== range(0, count($opts) - 1); ?>
        <select name="<?php echo h($col); ?>"<?php echo $req ? ' required' : ''; ?>>
          <?php if (!$req || $type == 'ref'): ?><option value=""><?php echo h(isset($f['empty']) ? $f['empty'] : '— Choisir —'); ?></option><?php endif; ?>
          <?php foreach ($opts as $k => $label): $key = $assoc ? $k : $label; ?>
            <option value="<?php echo h($key); ?>"<?php echo (string)$key === (string)$val || ($type == 'enum' && $col == 'indice' && (float)$key == (float)$val && $val !== '') ? ' selected' : ''; ?>><?php echo h($label); ?></option>
          <?php endforeach; ?>
        </select>
      <?php elseif ($type == 'textarea'): ?>
        <textarea name="<?php echo h($col); ?>" rows="3"><?php echo h($val); ?></textarea>
      <?php else:
          $itype = array('email' => 'email', 'phone' => 'tel', 'date' => 'date', 'int' => 'number', 'stock' => 'number');
          $it = isset($itype[$type]) ? $itype[$type] : 'text'; ?>
        <input type="<?php echo $it; ?>" name="<?php echo h($col); ?>" value="<?php echo h($type == 'money' && $val !== '' ? number_format((float)$val, 2, '.', '') : $val); ?>"<?php echo $type == 'money' ? ' inputmode="decimal"' : ''; ?><?php echo $it == 'number' ? ' min="0"' : ''; ?><?php echo !empty($f['max']) ? ' maxlength="' . (int)$f['max'] . '"' : ''; ?><?php echo $req ? ' required' : ''; ?><?php echo isset($f['hint']) ? ' placeholder="' . h($f['hint']) . '"' : ''; ?>>
      <?php endif; ?>
    </label>
  <?php endforeach; ?>
  </div>
  <div class="form-actions">
    <a class="btn" href="<?php echo h($back); ?>">Annuler</a>
    <button class="btn btn-primary" type="submit"><?php echo icon('check', 17); ?>Enregistrer</button>
  </div>
</form>
<?php layout_end();
