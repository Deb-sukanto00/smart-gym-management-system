<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

function is_logged_in(): bool { return !empty($_SESSION['user']); }
function current_user() { return $_SESSION['user'] ?? null; }
function is_admin(): bool { return (current_user()['role'] ?? '') === 'admin'; }

function log_activity(string $action, ?int $uid = null): void {
    $uid = $uid ?? (current_user()['id'] ?? null);
    q('INSERT INTO activity_logs (user_id, action, ip_address) VALUES (?,?,?)',
      [$uid, $action, $_SERVER['REMOTE_ADDR'] ?? null]);
}

function attempt_login(string $email, string $password): bool {
    $u = fetch_one('SELECT u.*, r.role_name FROM users u JOIN roles r USING(role_id) WHERE email=?', [$email]);
    if (!$u || $u['status'] !== 'active' || !password_verify($password, $u['password_hash'])) return false;
    session_regenerate_id(true);
    $member = fetch_one('SELECT member_id FROM members WHERE user_id=?', [$u['user_id']]);
    $_SESSION['user'] = ['id' => (int)$u['user_id'], 'name' => $u['full_name'], 'email' => $u['email'],
                         'role' => $u['role_name'], 'member_id' => $member['member_id'] ?? null];
    q('UPDATE users SET last_login=NOW() WHERE user_id=?', [$u['user_id']]);
    log_activity('Logged in', (int)$u['user_id']);
    return true;
}

function logout_user(): void {
    if (is_logged_in()) log_activity('Logged out');
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function require_login(): void {
    if (!is_logged_in()) { flash('error', 'Please log in first.'); redirect('login.php'); }
}
function require_role(string $role): void {
    require_login();
    if (current_user()['role'] !== $role) { http_response_code(403); die('403 - Access denied.'); }
    // a 'member' account must have a row in the members table
    if ($role === 'member' && empty(current_user()['member_id'])) {
        logout_user();
        session_start();
        flash('error', 'This account has no member profile. Please contact the admin.');
        redirect('login.php');
    }
}
function redirect_by_role(): void {
    $r = current_user()['role'] ?? '';
    redirect($r === 'admin' ? 'admin/dashboard.php' : ($r === 'trainer' ? 'trainer/dashboard.php' : 'member/dashboard.php'));
}
