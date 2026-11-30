<?php
$d = dashboard_data();
$st = order_statuses();

function kpi($label, $value, $icon, $tone, $trend = null, $foot = '')
{
    $t = '';
    if ($trend !== null) {
        $up = $trend >= 0;
        $t = '<span class="trend ' . ($up ? 'up' : 'down') . '">' . icon($up ? 'trend-up' : 'trend-down', 14) . ($up ? '+' : '') . $trend . ' %</span>';
    }
    return '<div class="card kpi"><div class="kpi-top"><span class="kpi-icon tone-' . $tone . '">' . icon($icon, 19) . '</span>' . $t . '</div>'
        . '<div class="kpi-value">' . $value . '</div><div class="kpi-label">' . h($label) . '</div>'
        . ($foot ? '<div class="kpi-foot">' . $foot . '</div>' : '') . '</div>';
}

function revenue_chart($months)
{
    $max = max(1, max($months));
    $nice = pow(10, floor(log10($max)));
    $top = ceil($max / $nice) * $nice;
    if ($top / $nice <= 2) $top = ceil($max / ($nice / 2)) * ($nice / 2);
    $w = 720; $h = 250; $left = 52; $bottom = 28; $plotH = $h - $bottom - 14;
    $n = count($months); $slot = ($w - $left) / $n; $bw = min(34, $slot * 0.56);
    $svg = '<svg class="chart" viewBox="0 0 ' . $w . ' ' . $h . '" role="img" aria-label="Chiffre d’affaires des 12 derniers mois">';
    for ($i = 0; $i <= 4; $i++) {
        $y = 14 + $plotH - $plotH * $i / 4;
        $svg .= '<line x1="' . $left . '" x2="' . $w . '" y1="' . $y . '" y2="' . $y . '" class="grid"/>';
        $svg .= '<text x="' . ($left - 10) . '" y="' . ($y + 4) . '" class="axis" text-anchor="end">' . ($top * $i / 4 >= 1000 ? round($top * $i / 4 / 1000) . 'k' : 0) . '</text>';
    }
    $i = 0;
    foreach ($months as $m => $v) {
        $x = $left + $slot * $i + ($slot - $bw) / 2;
        $bh = $v > 0 ? max(3, $plotH * $v / $top) : 0;
        $y = 14 + $plotH - $bh;
        $cur = $i == $n - 1;
        $svg .= '<g class="bar' . ($cur ? ' current' : '') . '"><title>' . h(fr_month(substr($m, 5)) . ' ' . substr($m, 0, 4) . ' : ' . money0($v)) . '</title>';
        $svg .= '<rect x="' . round($x, 1) . '" y="' . round($y, 1) . '" width="' . round($bw, 1) . '" height="' . round($bh, 1) . '" rx="5"/>';
        if ($cur || $v == max($months)) {
            $svg .= '<text x="' . round($x + $bw / 2, 1) . '" y="' . round($y - 7, 1) . '" class="val" text-anchor="middle">' . round($v / 1000, 1) . 'k</text>';
        }
        $svg .= '</g><text x="' . round($x + $bw / 2, 1) . '" y="' . ($h - 8) . '" class="axis" text-anchor="middle">' . h(fr_month(substr($m, 5))) . '</text>';
        $i++;
    }
    return $svg . '</svg>';
}

$actions = '<a class="btn" href="' . h(url('atelier')) . '">' . icon('workshop', 17) . 'Atelier</a>';
layout_start('Tableau de bord', 'dashboard', 'Vue d’ensemble du magasin · ' . h(fr_month(date('n'))) . ' ' . date('Y'), $actions);
$pipeTotal = array_sum($d['pipeline']);
?>
<section class="grid kpis">
  <?php
  echo kpi('Chiffre d’affaires du mois', money0($d['revenue']), 'wallet', 'blue', trend($d['revenue'], $d['revenue_prev']), 'vs même période le mois dernier');
  echo kpi('Commandes ce mois', $d['orders'], 'bag', 'violet', trend($d['orders'], $d['orders_prev']), 'Panier moyen <strong>' . money0($d['basket']) . '</strong>');
  echo kpi('Encaissé ce mois', money0($d['cashed']), 'check', 'green', null, $d['new_patients'] . ' nouveaux patients ce mois');
  echo kpi('Reste à encaisser', money0($d['due']), 'clock', 'amber', null, 'sur les commandes en cours');
  ?>
</section>

<section class="grid two-one">
  <div class="card">
    <div class="card-head"><div><h2>Chiffre d’affaires</h2><p>12 derniers mois · commandes confirmées, remises déduites</p></div>
      <span class="legend"><i class="dot blue"></i>Mois en cours</span></div>
    <?php echo revenue_chart($d['months']); ?>
  </div>
  <div class="card">
    <div class="card-head"><div><h2>Commandes en cours</h2><p><?php echo $pipeTotal; ?> dossiers ouverts</p></div>
      <a class="link-more" href="<?php echo h(url('atelier')); ?>">Atelier<?php echo icon('chevron-right', 15); ?></a></div>
    <div class="pipeline">
      <?php foreach (array('devis', 'commande', 'atelier', 'pret') as $s):
          $n = isset($d['pipeline'][$s]) ? $d['pipeline'][$s] : 0; ?>
        <a class="pipe-row" href="<?php echo h(url('orders', array('status' => $s))); ?>">
          <span class="pipe-icon tone-<?php echo $st[$s]['tone']; ?>"><?php echo icon($st[$s]['icon'], 16); ?></span>
          <span class="pipe-label"><?php echo h($st[$s]['label']); ?></span>
          <span class="pipe-bar"><i class="tone-<?php echo $st[$s]['tone']; ?>" style="width:<?php echo $pipeTotal ? round($n / $pipeTotal * 100) : 0; ?>%"></i></span>
          <strong><?php echo $n; ?></strong>
        </a>
      <?php endforeach; ?>
    </div>
    <?php if ($d['late']): ?>
      <div class="note warn"><?php echo icon('alert', 16); ?><?php echo $d['late']; ?> commande<?php echo $d['late'] > 1 ? 's' : ''; ?> en retard sur la date prévue</div>
    <?php else: ?>
      <div class="note ok"><?php echo icon('check', 16); ?>Aucune commande en retard</div>
    <?php endif; ?>
  </div>
</section>

<section class="grid three">
  <div class="card">
    <div class="card-head"><div><h2>Prêtes à remettre</h2><p>Équipements terminés à faire retirer</p></div></div>
    <?php if (!$d['ready']): echo empty_state('check', 'Rien en attente', 'Tous les équipements terminés ont été remis.');
    else: ?>
      <ul class="list">
      <?php foreach ($d['ready'] as $r): ?>
        <li><a href="<?php echo h(url('order', array('id' => $r['id']))); ?>">
          <?php echo avatar($r['prenom'], $r['nom']); ?>
          <span class="grow"><strong><?php echo h($r['prenom'] . ' ' . $r['nom']); ?></strong><small><?php echo h($r['numero']); ?> · <?php echo h($r['telephone']); ?></small></span>
          <?php if ($r['du'] > 0.009): ?><span class="badge tone-amber"><?php echo money0($r['du']); ?> dus</span><?php else: ?><span class="badge tone-green"><i></i>Soldé</span><?php endif; ?>
        </a></li>
      <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
  <div class="card">
    <div class="card-head"><div><h2>Alertes stock</h2><p><?php echo $d['alerts_count']; ?> article<?php echo $d['alerts_count'] > 1 ? 's' : ''; ?> sous le seuil</p></div>
      <a class="link-more" href="<?php echo h(url('stock')); ?>">Stock<?php echo icon('chevron-right', 15); ?></a></div>
    <?php if (!$d['alerts']): echo empty_state('box', 'Stock sain', 'Aucun article sous son seuil d’alerte.');
    else: ?>
      <ul class="list">
      <?php foreach ($d['alerts'] as $a): ?>
        <li><a href="<?php echo h(url('stock', array('article' => $a['article'], 'id' => $a['id']))); ?>">
          <span class="list-icon"><?php echo icon($a['article'] == 'monture' ? 'glasses' : 'drop', 17); ?></span>
          <span class="grow"><strong><?php echo h($a['nom']); ?></strong><small><?php echo h($a['reference']); ?> · seuil <?php echo (int)$a['seuil']; ?></small></span>
          <?php echo stock_badge($a['stock'], $a['seuil']); ?>
        </a></li>
      <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
  <div class="card">
    <div class="card-head"><div><h2>Ventes sur 90 jours</h2><p>Répartition et marques les plus vendues</p></div></div>
    <?php $mixTotal = max(1, array_sum($d['mix'])); ?>
    <div class="mix">
      <i class="tone-blue" style="width:<?php echo round($d['mix']['montures'] / $mixTotal * 100, 1); ?>%"></i><i class="tone-violet" style="width:<?php echo round($d['mix']['verres'] / $mixTotal * 100, 1); ?>%"></i><i class="tone-teal" style="width:<?php echo round($d['mix']['lentilles'] / $mixTotal * 100, 1); ?>%"></i>
    </div>
    <div class="mix-legend">
      <span><i class="dot blue"></i>Montures <strong><?php echo round($d['mix']['montures'] / $mixTotal * 100); ?> %</strong></span>
      <span><i class="dot violet"></i>Verres <strong><?php echo round($d['mix']['verres'] / $mixTotal * 100); ?> %</strong></span>
      <span><i class="dot teal"></i>Lentilles <strong><?php echo round($d['mix']['lentilles'] / $mixTotal * 100); ?> %</strong></span>
    </div>
    <ol class="rank">
      <?php $topV = $d['top_brands'] ? $d['top_brands'][0]['v'] : 1;
      foreach ($d['top_brands'] as $i => $b): ?>
        <li><span class="rank-n"><?php echo $i + 1; ?></span><span class="grow"><strong><?php echo h($b['nom']); ?></strong>
          <span class="rank-bar"><i style="width:<?php echo round($b['v'] / $topV * 100); ?>%"></i></span></span>
          <span class="rank-v"><?php echo money0($b['v']); ?><small><?php echo (int)$b['n']; ?> montures</small></span></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="grid two-one">
  <div class="card flush">
    <div class="card-head pad"><div><h2>Dernières commandes</h2></div><a class="link-more" href="<?php echo h(url('orders')); ?>">Toutes les commandes<?php echo icon('chevron-right', 15); ?></a></div>
    <table class="table">
      <thead><tr><th>N°</th><th>Patient</th><th>Date</th><th>Statut</th><th class="r">Montant</th></tr></thead>
      <tbody>
      <?php foreach ($d['recent'] as $r): ?>
        <tr class="rowlink" data-href="<?php echo h(url('order', array('id' => $r['id']))); ?>">
          <td><span class="mono"><?php echo h($r['numero']); ?></span></td>
          <td><div class="who"><?php echo avatar($r['prenom'], $r['nom']); ?><strong><?php echo h($r['prenom'] . ' ' . $r['nom']); ?></strong></div></td>
          <td><?php echo fr_date($r['date_commande']); ?></td>
          <td><?php echo status_badge($r['statut']); ?></td>
          <td class="r num"><?php echo money($r['total']); ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="card">
    <div class="card-head"><div><h2>Contrôles à prévoir</h2><p>Ordonnance de plus de 9 mois · contrôle annuel à proposer</p></div></div>
    <?php if (!$d['recall']): echo empty_state('rx', 'À jour', 'Aucun patient à relancer pour le moment.');
    else: ?>
      <ul class="list">
      <?php foreach ($d['recall'] as $r): ?>
        <li><a href="<?php echo h(url('patient', array('id' => $r['id']))); ?>">
          <span class="list-icon"><?php echo icon('rx', 17); ?></span>
          <span class="grow"><strong><?php echo h($r['prenom'] . ' ' . $r['nom']); ?></strong><small><?php echo h($r['telephone']); ?></small></span>
          <span class="muted small"><?php echo fr_date($r['last_rx']); ?></span>
        </a></li>
      <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</section>
<?php layout_end();
