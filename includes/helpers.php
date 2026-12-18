<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function url(string $path = ''): string { return BASE_URL . '/' . ltrim($path, '/'); }
function redirect(string $path): void { header('Location: ' . url($path)); exit; }
function money($n): string { return CURRENCY . number_format((float)$n, 2); }
function fdate($d, $f = 'd M Y'): string { return $d ? date($f, strtotime($d)) : '-'; }

// Flash messages
function flash(string $type, string $msg): void { $_SESSION['flash'][] = [$type, $msg]; }
function show_flash(): void {
    foreach ($_SESSION['flash'] ?? [] as [$t, $m]) echo '<div class="alert alert-' . e($t) . '">' . e($m) . '</div>';
    unset($_SESSION['flash']);
}

// CSRF
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
        !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); die('Invalid CSRF token. Go back and try again.');
    }
}
function post(string $k, $d = '') { return isset($_POST[$k]) ? trim($_POST[$k]) : $d; }
function old(string $k, $d = '') { return e($_POST[$k] ?? $d); }
function selected($a, $b): string { return (string)$a === (string)$b ? 'selected' : ''; }
function badge(string $s): string {
    $c = ['active'=>'green','working'=>'green','booked'=>'blue','attended'=>'green',
          'expired'=>'orange','maintenance'=>'orange','inactive'=>'gray','cancelled'=>'red','broken'=>'red'][$s] ?? 'gray';
    return '<span class="badge b-' . $c . '">' . e(ucfirst($s)) . '</span>';
}
