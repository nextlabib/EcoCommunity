<?php
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf'] ?? '';
        if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
            http_response_code(419); exit('Invalid request token. Refresh and try again.');
        }
    }
}
function require_login(): void {
    if (empty($_SESSION['user'])) { header('Location: ../login.php'); exit; }
}
function require_role(string ...$roles): void {
    require_login();
    if (!in_array($_SESSION['user']['role'], $roles, true)) { http_response_code(403); exit('Access denied.'); }
}
function current_user(): array { return $_SESSION['user'] ?? []; }
function flash(string $message, string $type='success'): void { $_SESSION['flash'] = [$message,$type]; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        [$m,$t] = $_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="alert '.e($t).'">'.e($m).'</div>';
    }
}
function redirect_dashboard(): void {
    $role = current_user()['role'] ?? '';
    $path = $role === 'admin' ? 'admin/dashboard.php' : ($role === 'collector' ? 'collector/dashboard.php' : 'resident/dashboard.php');
    header('Location: '.$path); exit;
}
function layout_start(string $title): void {
    $u = current_user();
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.e($title).' · EcoCommunity</title><link rel="stylesheet" href="'.(str_contains($_SERVER['SCRIPT_NAME'],'/admin/')||str_contains($_SERVER['SCRIPT_NAME'],'/resident/')||str_contains($_SERVER['SCRIPT_NAME'],'/collector/')?'../':'').'assets/css/style.css"></head><body><header class="topbar"><a class="brand" href="'.(empty($u)?'index.php':'#').'">♻ EcoCommunity</a><nav>';
    if ($u) echo '<span>'.e($u['full_name']).' · '.e(ucfirst($u['role'])).'</span> <a href="'.(str_contains($_SERVER['SCRIPT_NAME'],'/admin/')||str_contains($_SERVER['SCRIPT_NAME'],'/resident/')||str_contains($_SERVER['SCRIPT_NAME'],'/collector/')?'../':'').'logout.php">Logout</a>';
    else echo '<a href="login.php">Login</a> <a href="register.php">Register</a>';
    echo '</nav></header><main class="container"><div class="pagehead"><div><p class="eyebrow">COMMUNITY WASTE MANAGEMENT</p><h1>'.e($title).'</h1></div></div>';
    show_flash();
}
function layout_end(): void { echo '</main><footer>EcoCommunity · Community-Based Waste Management & Recycling Reward System</footer><script src="'.(str_contains($_SERVER['SCRIPT_NAME'],'/admin/')||str_contains($_SERVER['SCRIPT_NAME'],'/resident/')||str_contains($_SERVER['SCRIPT_NAME'],'/collector/')?'../':'').'assets/js/app.js"></script></body></html>'; }
function post_string(string $key): string { return trim((string)($_POST[$key] ?? '')); }
