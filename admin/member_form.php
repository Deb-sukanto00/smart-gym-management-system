<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_once __DIR__ . '/../includes/functions_gym.php'; require_role('admin');
$id = (int)($_GET['id'] ?? 0);
$m = $id ? fetch_one('SELECT m.*, u.full_name, u.email, u.phone FROM members m JOIN users u USING(user_id) WHERE member_id=?', [$id]) : null;
if ($id && !$m) redirect('admin/members.php');
$trainers = fetch_all('SELECT t.trainer_id, u.full_name FROM trainers t JOIN users u USING(user_id) ORDER BY u.full_name');
if ($_SERVER['REQUEST_METHOD']==='POST') { csrf_check();
  try {
    if ($m) {
      q('UPDATE users SET full_name=?, email=?, phone=? WHERE user_id=?', [post('name'),post('email'),post('phone'),$m['user_id']]);
      q('UPDATE members SET trainer_id=?, gender=?, date_of_birth=?, address=?, emergency_contact=? WHERE member_id=?', [post('trainer_id')?:null,post('gender'),post('dob')?:null,post('address'),post('emergency'),$id]);
      if ($_POST['password']) q('UPDATE users SET password_hash=? WHERE user_id=?', [password_hash($_POST['password'],PASSWORD_DEFAULT),$m['user_id']]);
      flash('success','Member updated.');
    } else {
      if (strlen($_POST['password'])<6) throw new Exception('Password must be 6+ characters.');
      create_member(['name'=>post('name'),'email'=>post('email'),'phone'=>post('phone'),'password'=>$_POST['password'],'gender'=>post('gender'),'dob'=>post('dob'),'address'=>post('address'),'emergency'=>post('emergency'),'trainer_id'=>post('trainer_id')]);
      flash('success','Member created.');
    }
    redirect('admin/members.php');
  } catch (PDOException $ex) { flash('error', $ex->getCode()==23000 ? 'Email already exists.' : 'Database error.'); }
    catch (Exception $ex) { flash('error', $ex->getMessage()); }
}
$v = fn($k) => e($_POST[$k] ?? ($m[$k] ?? ''));
$pageTitle = $m ? 'Edit Member':'Add Member'; require '../includes/header.php'; ?>
<h1><?= e($pageTitle) ?></h1>
<form method="post" class="card form grid-2"><?= csrf_field() ?>
<label>Full name <input name="name" value="<?= $v('full_name') ?: e($_POST['name'] ?? '') ?>" required></label>
<label>Email <input type="email" name="email" value="<?= $v('email') ?>" required></label>
<label>Phone <input name="phone" value="<?= $v('phone') ?>"></label>
<label>Gender <select name="gender"><?php foreach(['male','female','other'] as $g): ?><option <?= selected($m['gender'] ?? 'male', $g) ?>><?= $g ?></option><?php endforeach; ?></select></label>
<label>Date of birth <input type="date" name="dob" value="<?= $v('date_of_birth') ?>"></label>
<label>Emergency contact <input name="emergency" value="<?= $v('emergency_contact') ?>"></label>
<label>Trainer <select name="trainer_id"><option value="">-- none --</option><?php foreach($trainers as $t): ?><option value="<?= $t['trainer_id'] ?>" <?= selected($m['trainer_id'] ?? '', $t['trainer_id']) ?>><?= e($t['full_name']) ?></option><?php endforeach; ?></select></label>
<label>Password <?= $m ? '(leave blank to keep)' : '' ?> <input type="password" name="password" <?= $m ? '' : 'required' ?>></label>
<label class="full">Address <input name="address" value="<?= $v('address') ?>"></label>
<div class="full"><button class="btn">Save</button> <a class="btn ghost" href="members.php">Cancel</a></div></form>
<?php require '../includes/footer.php'; ?>
