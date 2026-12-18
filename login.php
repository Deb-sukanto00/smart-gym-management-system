<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (is_logged_in()) redirect_by_role();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (attempt_login(post('email'), $_POST['password'] ?? '')) { redirect_by_role(); }
    flash('error', 'Invalid email or password (or account inactive).');
}
$pageTitle = 'Login';
require 'includes/header.php';
?>
<div class="auth-box card">
  <h2>Welcome back</h2>
  <form method="post" class="form">
    <?= csrf_field() ?>
    <label>Email <input type="email" name="email" value="<?= old('email') ?>" required autofocus></label>
    <label>Password <input type="password" name="password" required></label>
    <button class="btn" type="submit">Login</button>
  </form>
  <p class="muted">New here? <a href="<?= url('register.php') ?>">Create an account</a></p>
</div>
<?php require 'includes/footer.php'; ?>
