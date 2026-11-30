<?php
$spec = entity_spec(get('e'));
if ($spec['key'] == 'patients') redirect('patients');
if (is_post()) {
    csrf_check();
    entity_delete($spec, (int)post('id'));
    flash('ok', ucfirst(entity_noun($spec, true)) . ' a été supprimé' . (!empty($spec['fem']) ? 'e' : '') . '.');
    redirect('list', array('e' => $spec['key']));
}
$rows = db_all($spec['list_sql']);
$sub = h($spec['intro']) . ' <span class="sep">·</span> ' . count($rows) . ' élément' . (count($rows) > 1 ? 's' : '');
if (!empty($spec['stock_article'])) {
    $low = 0; $value = 0;
    foreach ($rows as $r) { if ($r['stock'] <= $r['seuil']) $low++; $value += $r['stock'] * (isset($r['prix_achat']) ? $r['prix_achat'] : $r['prix']); }
    $sub .= ' <span class="sep">·</span> ' . ($low ? '<span class="due-text">' . $low . ' sous le seuil</span>' : 'stock sain') . ' <span class="sep">·</span> stock valorisé ' . money0($value);
}
$actions = '<a class="btn" href="' . h(url('pdf', array('type' => 'list', 'e' => $spec['key']))) . '" target="_blank">' . icon('printer', 17) . 'PDF</a>'
         . '<a class="btn" href="' . h(url('export', array('e' => $spec['key']))) . '">' . icon('download', 17) . 'CSV</a>'
         . '<a class="btn btn-primary" href="' . h(url('edit', array('e' => $spec['key']))) . '">' . icon('plus', 17) . 'Ajouter ' . h(entity_noun($spec)) . '</a>';
layout_start($spec['title'], 'list:' . $spec['key'], $sub, $actions);
?>
<div class="toolbar">
  <label class="filter wide"><?php echo icon('search', 16); ?><input type="search" placeholder="Filtrer les <?php echo h(mb_strtolower($spec['title'], 'UTF-8')); ?>…" data-filter="#entity-table"></label>
</div>
<div class="card flush">
  <?php if (!$rows): echo empty_state($spec['icon'], 'Aucun élément', 'Commencez par ajouter ' . entity_noun($spec) . '.');
  else: ?>
  <table class="table sortable" id="entity-table">
    <thead><tr>
      <?php foreach ($spec['columns'] as $c): $num = in_array($c[2], array('money', 'int', 'margin', 'stock', 'indice')); ?>
        <th<?php echo $num ? ' class="r" data-type="num"' : ''; ?>><?php echo h($c[1]); ?></th>
      <?php endforeach; ?>
      <th class="r actions-col"></th>
    </tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <?php foreach ($spec['columns'] as $c): $num = in_array($c[2], array('money', 'int', 'margin', 'stock', 'indice')); ?>
          <td<?php echo $num ? ' class="r" data-sort="' . h($c[2] == 'margin' ? entity_cell_text($c, $r) : $r[$c[0]]) . '"' : ''; ?>><?php echo entity_cell_html($c, $r); ?></td>
        <?php endforeach; ?>
        <td class="r actions-col"><div class="row-actions">
          <?php if (!empty($spec['stock_article'])): ?><a class="icon-btn" title="Mouvement de stock" href="<?php echo h(url('stock', array('article' => $spec['stock_article'], 'id' => $r['id']))); ?>"><?php echo icon('box', 15); ?></a><?php endif; ?>
          <a class="icon-btn" title="Modifier" href="<?php echo h(url('edit', array('e' => $spec['key'], 'id' => $r['id']))); ?>"><?php echo icon('edit', 15); ?></a>
          <?php echo post_button('list', array('e' => $spec['key']), array('id' => $r['id']), icon('trash', 15), 'icon-btn', 'Supprimer ' . entity_noun($spec, true) . ' ?'); ?>
        </div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>
<?php layout_end();
