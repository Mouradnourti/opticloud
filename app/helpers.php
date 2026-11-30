<?php
/* Formatting, request, session and security helpers. */

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function money($n, $unit = true)
{
    $s = number_format((float)$n, 2, ',', ' ');
    return $unit ? $s . ' DH' : $s;
}

function money0($n) { return number_format((float)$n, 0, ',', ' ') . ' DH'; }

function fr_date($d)
{
    if (!$d || substr($d, 0, 4) == '0000') return '—';
    return date('d/m/Y', strtotime($d));
}

function fr_month($m)
{
    $names = array('janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.');
    return $names[(int)$m - 1];
}

function fr_long_date($ts = null)
{
    if ($ts === null) $ts = time();
    $days = array('dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi');
    $months = array('janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre');
    return ucfirst($days[date('w', $ts)]) . ' ' . date('j', $ts) . ' ' . $months[date('n', $ts) - 1] . ' ' . date('Y', $ts);
}

function age($dob)
{
    if (!$dob) return null;
    $t = strtotime($dob);
    $age = date('Y') - date('Y', $t);
    if (date('md') < date('md', $t)) $age--;
    return $age;
}

function days_between($from, $to = null)
{
    $a = strtotime(substr($from, 0, 10));
    $b = $to ? strtotime(substr($to, 0, 10)) : strtotime(date('Y-m-d'));
    return (int)round(($b - $a) / 86400);
}

/** Dioptre with sign: +1,25 / -2,50 / 0,00. */
function diopter($v)
{
    if ($v === null || $v === '') return '—';
    $v = (float)$v;
    return ($v > 0 ? '+' : ($v < 0 ? '−' : '')) . number_format(abs($v), 2, ',', '');
}

function initials($a, $b = '')
{
    $s = mb_substr(trim($a), 0, 1, 'UTF-8') . mb_substr(trim($b), 0, 1, 'UTF-8');
    return mb_strtoupper($s, 'UTF-8');
}

/* ---------------------------------------------------------------- request */

function url($page, $params = array())
{
    $q = array_merge(array('p' => $page), $params);
    return 'index.php?' . http_build_query($q);
}

function redirect($page, $params = array())
{
    header('Location: ' . url($page, $params));
    exit;
}

function get($k, $default = null)  { return isset($_GET[$k]) ? trim($_GET[$k]) : $default; }
function post($k, $default = null) { return isset($_POST[$k]) ? (is_array($_POST[$k]) ? $_POST[$k] : trim($_POST[$k])) : $default; }
function is_post() { return $_SERVER['REQUEST_METHOD'] == 'POST'; }

function int_or_null($v) { return ($v === null || $v === '') ? null : (int)$v; }

/** Parses "1 250,50" or "1250.5" into a float, or null when empty. */
function num_or_null($v)
{
    if ($v === null) return null;
    $v = str_replace(array(' ', "\xc2\xa0", ','), array('', '', '.'), trim($v));
    if ($v === '') return null;
    if (!is_numeric($v)) throw new ValidationException('Valeur numérique invalide : « ' . $v . ' ».');
    return (float)$v;
}

class ValidationException extends Exception {}

/* ---------------------------------------------------------------- session */

function flash($type, $msg) { $_SESSION['flash'][] = array($type, $msg); }

function take_flashes()
{
    $f = isset($_SESSION['flash']) ? $_SESSION['flash'] : array();
    unset($_SESSION['flash']);
    return $f;
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = md5(uniqid(mt_rand(), true));
    return $_SESSION['csrf'];
}

function csrf_field() { return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">'; }

function csrf_check()
{
    if (!isset($_POST['csrf']) || $_POST['csrf'] !== csrf_token()) {
        throw new ValidationException('Session expirée : rechargez la page et réessayez.');
    }
}

/** A small POST form rendered as a single button (status changes, deletions…). */
function post_button($page, $params, $fields, $label, $class = 'btn', $confirm = null)
{
    $html = '<form method="post" action="' . h(url($page, $params)) . '" class="inline"' .
        ($confirm ? ' data-confirm="' . h($confirm) . '"' : '') . '>' . csrf_field();
    foreach ($fields as $k => $v) $html .= '<input type="hidden" name="' . h($k) . '" value="' . h($v) . '">';
    return $html . '<button type="submit" class="' . h($class) . '">' . $label . '</button></form>';
}

/** Converts UTF-8 text for FPDF's core fonts (Windows-1252). */
function pdf_text($s)
{
    $s = str_replace(array('−', '—', '–', '’', '…', '·'), array('-', '-', '-', "'", '...', '-'), (string)$s);
    return iconv('UTF-8', 'windows-1252//TRANSLIT', $s);
}

function shop($k)
{
    global $CONFIG;
    return isset($CONFIG['shop'][$k]) ? $CONFIG['shop'][$k] : '';
}
