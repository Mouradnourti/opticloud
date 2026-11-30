<?php
/* Page shell: sidebar navigation, top bar and flash messages. */

function nav_items()
{
    return array(
        'Pilotage' => array(
            array('dashboard', 'Tableau de bord', 'dashboard'),
            array('atelier', 'Atelier', 'workshop', 'ready'),
        ),
        'Patients' => array(
            array('orders', 'Commandes', 'bag'),
            array('patients', 'Patients', 'users'),
            array('prescriptions', 'Ordonnances', 'rx'),
        ),
        'Catalogue' => array(
            array('list:montures', 'Montures', 'glasses'),
            array('list:verres', 'Verres', 'lens'),
            array('list:lentilles', 'Lentilles', 'drop'),
            array('list:marques', 'Marques', 'tag'),
            array('list:fournisseurs', 'Fournisseurs', 'truck'),
            array('list:categories', 'Catégories', 'folder'),
        ),
        'Stock' => array(
            array('stock', 'Stock & mouvements', 'box', 'alerts'),
        ),
    );
}

function nav_href($key)
{
    if (strpos($key, 'list:') === 0) return url('list', array('e' => substr($key, 5)));
    return url($key);
}

function layout_start($title, $active, $subtitle = '', $actions = '')
{
    $counts = array('ready' => 0, 'alerts' => 0);
    try {
        $counts['ready'] = (int)db_value("SELECT COUNT(*) FROM commande WHERE statut = 'pret'");
        $counts['alerts'] = (int)db_value('SELECT (SELECT COUNT(*) FROM monture WHERE stock <= seuil) + (SELECT COUNT(*) FROM lentille WHERE stock <= seuil)');
    } catch (Exception $e) {
    }
    ?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo h($title); ?> · Opti Cloud</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="assets/app.css?v=2.3">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%232563eb' stroke-width='2.2' stroke-linecap='round'%3E%3Ccircle cx='7' cy='14' r='4'/%3E%3Ccircle cx='17' cy='14' r='4'/%3E%3Cpath d='M11 14c.7-.6 1.3-.6 2 0'/%3E%3C/svg%3E">
</head>
<body>
<div class="app">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="<?php echo h(url('dashboard')); ?>">
      <span class="brand-mark"><?php echo icon('logo', 22); ?></span>
      <span><strong>Opti Cloud</strong><small>Gestion d’optique</small></span>
    </a>
    <nav>
    <?php foreach (nav_items() as $group => $items): ?>
      <div class="nav-group"><?php echo h($group); ?></div>
      <?php foreach ($items as $it):
          $isActive = $active == $it[0];
          $badge = isset($it[3]) ? $counts[$it[3]] : 0; ?>
        <a class="nav-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo h(nav_href($it[0])); ?>">
          <?php echo icon($it[2]); ?><span><?php echo h($it[1]); ?></span>
          <?php if ($badge): ?><em class="nav-count<?php echo $it[3] == 'alerts' ? ' warn' : ''; ?>"><?php echo $badge; ?></em><?php endif; ?>
        </a>
      <?php endforeach; ?>
    <?php endforeach; ?>
    </nav>
    <div class="sidebar-foot">
      <span class="avatar sm">OC</span>
      <div><strong><?php echo h(shop('name')); ?></strong><small><?php echo h(shop('address')); ?></small></div>
    </div>
  </aside>
  <div class="main">
    <header class="topbar">
      <button class="icon-btn menu-btn" type="button" data-toggle-sidebar aria-label="Menu"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
      <form class="global-search" action="index.php" method="get" role="search">
        <input type="hidden" name="p" value="search">
        <?php echo icon('search', 17); ?>
        <input type="search" name="q" placeholder="Rechercher un patient, une commande, un article…" value="<?php echo h(get('p') == 'search' ? get('q') : ''); ?>" data-hotkey>
        <kbd>/</kbd>
      </form>
      <div class="topbar-right">
        <span class="today"><?php echo icon('calendar', 16); ?><?php echo h(fr_long_date()); ?></span>
        <a class="btn btn-primary" href="<?php echo h(url('order_form')); ?>"><?php echo icon('plus', 17); ?>Nouvelle commande</a>
      </div>
    </header>
    <main class="content">
      <?php foreach (take_flashes() as $f): ?>
        <div class="toast toast-<?php echo h($f[0]); ?>" role="status"><?php echo icon($f[0] == 'ok' ? 'check' : 'alert', 18); ?><span><?php echo h($f[1]); ?></span><button type="button" class="toast-x" aria-label="Fermer">×</button></div>
      <?php endforeach; ?>
      <div class="page-head">
        <div>
          <h1><?php echo h($title); ?></h1>
          <?php if ($subtitle): ?><p><?php echo $subtitle; ?></p><?php endif; ?>
        </div>
        <?php if ($actions): ?><div class="page-actions"><?php echo $actions; ?></div><?php endif; ?>
      </div>
<?php
}

function layout_end()
{
    ?>
    </main>
  </div>
</div>
<script src="assets/app.js?v=2.3"></script>
</body>
</html>
<?php
}

function empty_state($icon, $title, $text, $action = '')
{
    return '<div class="empty"><span class="empty-icon">' . icon($icon, 26) . '</span><strong>' . h($title) . '</strong><p>' . h($text) . '</p>' . $action . '</div>';
}

function avatar($first, $last, $sexe = 'M', $cls = '')
{
    return '<span class="avatar ' . ($sexe == 'F' ? 'av-f' : 'av-m') . ' ' . $cls . '">' . h(initials($first, $last)) . '</span>';
}
