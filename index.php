<?php
/*
 * Opti Cloud 2.0 — front controller.
 * Every screen is pages/<name>.php, reached through index.php?p=<name>.
 */
error_reporting(E_ALL);
ini_set('display_errors', '0');
date_default_timezone_set('Africa/Casablanca');
session_start();

$base = dirname(__FILE__);
require $base . '/config.php';
require $base . '/app/db.php';
require $base . '/app/helpers.php';
require $base . '/app/icons.php';
require $base . '/app/orders.php';
require $base . '/app/clinic.php';
require $base . '/app/entities.php';
require $base . '/app/layout.php';

$pages = array('dashboard', 'atelier', 'orders', 'order', 'order_form', 'patients', 'patient', 'prescriptions', 'rx_form',
               'list', 'edit', 'stock', 'search', 'export', 'pdf');
$page = get('p', 'dashboard');
if (!in_array($page, $pages)) $page = 'dashboard';

try {
    db();
} catch (DbException $e) {
    header('HTTP/1.1 503 Service Unavailable');
    include $base . '/pages/setup.php';
    exit;
}

try {
    include $base . '/pages/' . $page . '.php';
} catch (ValidationException $e) {
    // A business rule refused a POST: show why and return to the page it came from.
    flash('error', $e->getMessage());
    $back = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : url('dashboard');
    header('Location: ' . $back);
    exit;
} catch (Exception $e) {
    header('HTTP/1.1 500 Internal Server Error');
    echo '<!DOCTYPE html><meta charset="utf-8"><link rel="stylesheet" href="assets/app.css"><div class="fatal"><h1>Une erreur est survenue</h1><p>' . h($e->getMessage()) . '</p><a class="btn" href="index.php">Retour au tableau de bord</a></div>';
}
