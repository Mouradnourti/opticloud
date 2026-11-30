<?php
$article = get('article', '');
$aid = int_or_null(get('id'));
if (is_post()) {
    csrf_check();
    $sign = post('sens') == 'out' ? -1 : 1;
    $qty = (int)post('quantite');
    if ($qty <= 0) throw new ValidationException('Saisissez une quantité positive.');
    $pick = explode(':', post('pick', '') . ':');
    if ($pick[0] == '' || !(int)$pick[1]) throw new ValidationException('Choisissez un article.');
    stock_adjust($pick[0], (int)$pick[1], $sign * $qty, post('motif'));
    flash('ok', 'Mouvement enregistré : ' . ($sign > 0 ? '+' : '−') . $qty . '.');
    redirect('stock', array('article' => $pick[0], 'id' => (int)$pick[1]));
}

$items = db_all('(SELECT \'monture\' AS article, m.id, CONCAT(b.nom, \' \', m.modele) AS nom, m.reference, m.stock, m.seuil, m.prix_achat AS cout
                  FROM monture m LEFT JOIN marque b ON b.id = m.idmarque)
                 UNION ALL (SELECT \'lentille\', l.id, l.nom, l.reference, l.stock, l.seuil, l.prix FROM lentille l) ORDER BY nom');
$alerts = array(); $value = 0; $pieces = 0;
foreach ($items as $i) { if ($i['stock'] <= $i['seuil']) $alerts[] = $i; $value += $i['stock'] * $i['cout']; $pieces += $i['stock']; }
function stock_by_level($a, $b) { return $a['stock'] - $b['stock']; }
usort($alerts, 'stock_by_level');

$where = ''; $params = array();
if ($article && $aid) { $where = 'WHERE s.article = ? AND s.idarticle = ?'; $params = array($article, $aid); }
$moves = db_all('SELECT s.*, CASE s.article WHEN \'monture\' THEN (SELECT CONCAT(reference, \' · \', modele) FROM monture WHERE id = s.idarticle)
                 ELSE (SELECT CONCAT(reference, \' · \', nom) FROM lentille WHERE id = s.idarticle) END AS label, c.numero
                 FROM mouvement_stock s LEFT JOIN commande c ON c.id = s.idcommande ' . $where . ' ORDER BY s.date_mouvement DESC, s.id DESC LIMIT 60', $params);
$in30 = (int)db_value('SELECT COALESCE(SUM(quantite),0) FROM mouvement_stock WHERE quantite > 0 AND date_mouvement >= DATE_SUB(NOW(), INTERVAL 30 DAY)');
$out30 = -(int)db_value('SELECT COALESCE(SUM(quantite),0) FROM mouvement_stock WHERE quantite < 0 AND date_mouvement >= DATE_SUB(NOW(), INTERVAL 30 DAY)');
$selected = null;
foreach ($items as $i) if ($i['article'] == $article && $i['id'] == $aid) $selected = $i;

layout_start('Stock & mouvements', 'stock', 'Montures et lentilles en magasin · chaque entrée et sortie est tracée');
?>
<section class="grid kpis">
  <div class="card kpi"><div class="kpi-top"><span class="kpi-icon tone-blue"><?php echo icon('box', 19); ?></span></div><div class="kpi-value"><?php echo $pieces; ?></div><div class="kpi-label">Articles en stock</div><div class="kpi-foot"><?php echo count($items); ?> références</div></div>
  <div class="card kpi"><div class="kpi-top"><span class="kpi-icon tone-violet"><?php echo icon('wallet', 19); ?></span></div><div class="kpi-value"><?php echo money0($value); ?></div><div class="kpi-label">Valeur du stock</div><div class="kpi-foot">au prix d’achat</div></div>
  <div class="card kpi"><div class="kpi-top"><span class="kpi-icon tone-amber"><?php echo icon('alert', 19); ?></span></div><div class="kpi-value"><?php echo count($alerts); ?></div><div class="kpi-label">Sous le seuil d’alerte</div><div class="kpi-foot">dont <?php $r = 0; foreach ($alerts as $a) if ($a['stock'] <= 0) $r++; echo $r; ?> en rupture</div></div>
  <div class="card kpi"><div class="kpi-top"><span class="kpi-icon tone-green"><?php echo icon('refresh', 19); ?></span></div><div class="kpi-value">+<?php echo $in30; ?> / −<?php echo $out30; ?></div><div class="kpi-label">Entrées / sorties sur 30 jours</div><div class="kpi-foot">montures et boîtes de lentilles</div></div>
</section>

<div class="grid one-two">
  <div class="stack">
    <div class="card" id="mouvement">
      <div class="card-head"><div><h2>Nouveau mouvement</h2><p>Réception fournisseur, casse, inventaire…</p></div></div>
      <form method="post" class="form-grid one">
        <?php echo csrf_field(); ?>
        <label>Article
          <select name="pick" required>
            <option value="">— Choisir un article —</option>
            <?php foreach (array('monture' => 'Montures', 'lentille' => 'Lentilles') as $k => $g): ?>
              <optgroup label="<?php echo $g; ?>">
              <?php foreach ($items as $i) if ($i['article'] == $k): ?>
                <option value="<?php echo $k . ':' . $i['id']; ?>"<?php echo $selected && $selected['article'] == $k && $selected['id'] == $i['id'] ? ' selected' : ''; ?>><?php echo h($i['nom'] . ' · ' . $i['reference'] . ' (' . $i['stock'] . ')'); ?></option>
              <?php endif; ?>
              </optgroup>
            <?php endforeach; ?>
          </select>
        </label>
        <div class="seg">
          <label><input type="radio" name="sens" value="in" checked><span><?php echo icon('down', 15); ?>Entrée</span></label>
          <label><input type="radio" name="sens" value="out"><span><?php echo icon('up', 15); ?>Sortie</span></label>
        </div>
        <label>Quantité<input type="number" name="quantite" min="1" value="1" required></label>
        <label>Motif<input type="text" name="motif" list="motifs" required placeholder="Réception fournisseur">
          <datalist id="motifs"><option value="Réception fournisseur"><option value="Inventaire"><option value="Casse"><option value="Retour fournisseur"><option value="Démonstration"></datalist></label>
        <button class="btn btn-primary" type="submit"><?php echo icon('check', 17); ?>Enregistrer le mouvement</button>
      </form>
    </div>
    <div class="card">
      <div class="card-head"><div><h2>À réapprovisionner</h2><p><?php echo count($alerts); ?> article<?php echo count($alerts) > 1 ? 's' : ''; ?></p></div></div>
      <?php if (!$alerts): echo empty_state('check', 'Stock sain', 'Aucun article sous son seuil.');
      else: ?><ul class="list">
        <?php foreach ($alerts as $a): ?>
          <li><a href="<?php echo h(url('stock', array('article' => $a['article'], 'id' => $a['id']))); ?>#mouvement">
            <span class="list-icon"><?php echo icon($a['article'] == 'monture' ? 'glasses' : 'drop', 16); ?></span>
            <span class="grow"><strong><?php echo h($a['nom']); ?></strong><small><?php echo h($a['reference']); ?> · seuil <?php echo (int)$a['seuil']; ?></small></span>
            <?php echo stock_badge($a['stock'], $a['seuil']); ?></a></li>
        <?php endforeach; ?></ul>
      <?php endif; ?>
    </div>
  </div>

  <div class="card flush">
    <div class="card-head pad"><div><h2><?php echo $selected ? 'Mouvements · ' . h($selected['nom']) : 'Journal des mouvements'; ?></h2>
      <p><?php echo $selected ? 'Stock actuel : ' . stock_badge($selected['stock'], $selected['seuil']) : '60 derniers mouvements'; ?></p></div>
      <?php if ($selected): ?><a class="link-more" href="<?php echo h(url('stock')); ?>">Tout le journal<?php echo icon('chevron-right', 15); ?></a><?php endif; ?></div>
    <?php if (!$moves): echo empty_state('box', 'Aucun mouvement', 'Les entrées et sorties de stock apparaîtront ici.');
    else: ?>
    <table class="table">
      <thead><tr><th>Date</th><th>Article</th><th>Motif</th><th class="r">Quantité</th></tr></thead>
      <tbody>
      <?php foreach ($moves as $m): ?>
        <tr>
          <td><?php echo fr_date($m['date_mouvement']); ?><small class="block muted"><?php echo date('H:i', strtotime($m['date_mouvement'])); ?></small></td>
          <td><span class="item-line"><?php echo icon($m['article'] == 'monture' ? 'glasses' : 'drop', 15); ?><?php echo h($m['label']); ?></span></td>
          <td><?php echo $m['idcommande'] ? '<a class="link" href="' . h(url('order', array('id' => $m['idcommande']))) . '">' . h($m['motif']) . '</a>' : h($m['motif']); ?></td>
          <td class="r"><span class="qty <?php echo $m['quantite'] > 0 ? 'in' : 'out'; ?>"><?php echo $m['quantite'] > 0 ? '+' . $m['quantite'] : '−' . abs($m['quantite']); ?></span></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>
<?php layout_end();
