<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/functions_gym.php';
if (is_logged_in()) redirect_by_role();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $err = [];
    if (strlen(post('name')) < 3) $err[] = 'Name must be at least 3 characters.';
    if (!filter_var(post('email'), FILTER_VALIDATE_EMAIL)) $err[] = 'Invalid email.';
    if (strlen($_POST['password'] ?? '') < 6) $err[] = 'Password must be at least 6 characters.';
    if (($_POST['password'] ?? '') !== ($_POST['password2'] ?? '')) $err[] = 'Passwords do not match.';
    if (!$err && fetch_val('SELECT COUNT(*) FROM users WHERE email=?', [post('email')])) $err[] = 'Email already registered.';
    if (!$err) {
        create_member(['name'=>post('name'),'email'=>post('email'),'phone'=>post('phone'),'password'=>$_POST['password'],
                       'gender'=>post('gender','male'),'dob'=>post('dob'),'address'=>post('address'),'emergency'=>post('emergency'),'trainer_id'=>null]);
        flash('success', 'Registration successful! Please login.');
        redirect('login.php');
    }
    foreach ($err as $x) flash('error', $x);
}
$pageTitle = 'Register';
require 'includes/header.php';
?>
<div class="auth-box card wide">
  <h2>Join <?= APP_NAME ?></h2>
  <form method="post" class="form grid-2">
    <?= csrf_field() ?>
    <label>Full name <input name="name" value="<?= old('name') ?>" required></label>
    <label>Email <input type="email" name="email" value="<?= old('email') ?>" required></label>
    <label>Phone <input name="phone" value="<?= old('phone') ?>"></label>
    <label>Gender <select name="gender"><option>male</option><option>female</option><option>other</option></select></label>
    <label>Date of birth <input type="date" name="dob" value="<?= old('dob') ?>"></label>
    <label>Emergency contact <input name="emergency" value="<?= old('emergency') ?>"></label>
    <label class="full">Address <input name="address" value="<?= old('address') ?>"></label>
    <label>Password <input type="password" name="password" required></label>
    <label>Confirm password <input type="password" name="password2" required></label>
    <button class="btn full" type="submit">Create account</button>
  </form>
</div>
<?php require 'includes/footer.php'; ?>
