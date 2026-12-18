<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_once __DIR__ . '/../includes/functions_gym.php'; require_role('member');
$uid = current_user()['id']; $mid = current_user()['member_id'];
if ($_SERVER['REQUEST_METHOD']==='POST') { csrf_check();
  if (post('form')==='profile') {
    q('UPDATE users SET full_name=?, phone=? WHERE user_id=?', [post('name'),post('phone'),$uid]);
    q('UPDATE members SET address=?, emergency_contact=?, date_of_birth=? WHERE member_id=?', [post('address'),post('emergency'),post('dob')?:null,$mid]);
    $_SESSION['user']['name'] = post('name'); flash('success','Profile updated.');
  } elseif (post('form')==='password') {
    $u = fetch_one('SELECT password_hash FROM users WHERE user_id=?', [$uid]);
    if (!password_verify($_POST['old'], $u['password_hash'])) flash('error','Old password is wrong.');
    elseif (strlen($_POST['new'])<6 || $_POST['new']!==$_POST['new2']) flash('error','New passwords must match and be 6+ chars.');
    else { q('UPDATE users SET password_hash=? WHERE user_id=?', [password_hash($_POST['new'],PASSWORD_DEFAULT),$uid]); flash('success','Password changed.'); }
  } elseif (post('form')==='measure') {
    q('INSERT INTO body_measurements (member_id,weight_kg,height_cm,recorded_on) VALUES (?,?,?,CURDATE())', [$mid,post('weight'),post('height')]); flash('success','Measurement saved.');
  }
  redirect('member/profile.php');
}
$p = fetch_one('SELECT u.full_name,u.email,u.phone,m.* FROM members m JOIN users u USING(user_id) WHERE m.member_id=?', [$mid]);
$bm = fetch_all('SELECT * FROM body_measurements WHERE member_id=? ORDER BY recorded_on DESC, measurement_id DESC LIMIT 10', [$mid]);
$pageTitle='Profile'; require '../includes/header.php'; ?>
<h1>My Profile</h1>
<div class="grid-2">
<form method="post" class="card form"><?= csrf_field() ?><input type="hidden" name="form" value="profile"><h3>Details</h3>
<label>Name <input name="name" value="<?= e($p['full_name']) ?>" required></label><label>Email <input value="<?= e($p['email']) ?>" disabled></label>
<label>Phone <input name="phone" value="<?= e($p['phone']) ?>"></label><label>Date of birth <input type="date" name="dob" value="<?= e($p['date_of_birth']) ?>"></label>
<label>Address <input name="address" value="<?= e($p['address']) ?>"></label><label>Emergency contact <input name="emergency" value="<?= e($p['emergency_contact']) ?>"></label><button class="btn">Save</button></form>
<div>
<form method="post" class="card form"><?= csrf_field() ?><input type="hidden" name="form" value="password"><h3>Change password</h3>
<label>Old <input type="password" name="old" required></label><label>New <input type="password" name="new" required></label><label>Confirm <input type="password" name="new2" required></label><button class="btn">Change</button></form>
<form method="post" class="card form"><?= csrf_field() ?><input type="hidden" name="form" value="measure"><h3>Log body measurement</h3>
<label>Weight (kg) <input type="number" step="0.1" name="weight" required></label><label>Height (cm) <input type="number" step="0.1" name="height" required></label><button class="btn">Save</button>
<?php foreach ($bm as $b): ?><small class="muted"><?= fdate($b['recorded_on']) ?>: <?= e($b['weight_kg']) ?>kg, BMI <?= round($b['weight_kg']/pow($b['height_cm']/100,2),1) ?></small><br><?php endforeach; ?></form>
</div></div>
<?php require '../includes/footer.php'; ?>
