<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_once __DIR__ . '/../includes/functions_gym.php'; require_role('admin');
$spec = fetch_all('SELECT * FROM specializations ORDER BY name');
$edit = isset($_GET['edit']) ? fetch_one('SELECT t.*, u.full_name,u.email,u.phone FROM trainers t JOIN users u USING(user_id) WHERE trainer_id=?', [(int)$_GET['edit']]) : null;
if ($_SERVER['REQUEST_METHOD']==='POST') { csrf_check();
  try {
    if (post('delete')) { q('DELETE u FROM users u JOIN trainers t USING(user_id) WHERE t.trainer_id=?', [post('delete')]); flash('success','Trainer deleted.'); }
    elseif (post('trainer_id')) {
      $t = fetch_one('SELECT user_id FROM trainers WHERE trainer_id=?', [post('trainer_id')]);
      q('UPDATE users SET full_name=?,email=?,phone=? WHERE user_id=?', [post('name'),post('email'),post('phone'),$t['user_id']]);
      q('UPDATE trainers SET specialization_id=?,salary=?,bio=? WHERE trainer_id=?', [post('spec')?:null,post('salary'),post('bio'),post('trainer_id')]);
      flash('success','Trainer updated.');
    } else {
      $pdo=db(); $pdo->beginTransaction();
      q('INSERT INTO users (role_id,full_name,email,phone,password_hash) VALUES ((SELECT role_id FROM roles WHERE role_name='trainer'),?,?,?,?)', [post('name'),post('email'),post('phone'),password_hash($_POST['password'] ?: 'trainer123',PASSWORD_DEFAULT)]);
      q('INSERT INTO trainers (user_id,specialization_id,hire_date,salary,bio) VALUES (?,?,CURDATE(),?,?)', [$pdo->lastInsertId(),post('spec')?:null,post('salary'),post('bio')]);
      $pdo->commit(); flash('success','Trainer added.');
    }
  } catch (PDOException $e) { if (db()->inTransaction()) db()->rollBack(); flash('error','Could not save (duplicate email?).'); }
  redirect('admin/trainers.php');
}
$rows = fetch_all('SELECT t.*, u.full_name,u.email,u.phone,s.name spec, (SELECT COUNT(*) FROM members m WHERE m.trainer_id=t.trainer_id) clients FROM trainers t JOIN users u USING(user_id) LEFT JOIN specializations s USING(specialization_id) ORDER BY t.trainer_id DESC');
$pageTitle='Trainers'; require '../includes/header.php'; ?>
<h1>Trainers</h1>
<form method="post" class="card form grid-2"><?= csrf_field() ?><h3 class="full"><?= $edit?'Edit':'Add' ?> trainer</h3>
<?php if ($edit): ?><input type="hidden" name="trainer_id" value="<?= $edit['trainer_id'] ?>"><?php endif; ?>
<label>Name <input name="name" value="<?= e($edit['full_name'] ?? '') ?>" required></label>
<label>Email <input type="email" name="email" value="<?= e($edit['email'] ?? '') ?>" required></label>
<label>Phone <input name="phone" value="<?= e($edit['phone'] ?? '') ?>"></label>
<label>Specialization <select name="spec"><option value="">--</option><?php foreach($spec as $s): ?><option value="<?= $s['specialization_id'] ?>" <?= selected($edit['specialization_id'] ?? '', $s['specialization_id']) ?>><?= e($s['name']) ?></option><?php endforeach; ?></select></label>
<label>Salary <input type="number" step="0.01" name="salary" value="<?= e($edit['salary'] ?? 0) ?>"></label>
<?php if (!$edit): ?><label>Password (default trainer123) <input type="password" name="password"></label><?php endif; ?>
<label class="full">Bio <input name="bio" value="<?= e($edit['bio'] ?? '') ?>"></label>
<div class="full"><button class="btn">Save</button> <?php if ($edit): ?><a class="btn ghost" href="trainers.php">Cancel</a><?php endif; ?></div></form>
<div class="card table-wrap"><table><tr><th>Name</th><th>Email</th><th>Phone</th><th>Specialization</th><th>Salary</th><th>Clients</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['full_name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['phone']) ?></td><td><?= e($r['spec'] ?? '-') ?></td><td><?= money($r['salary']) ?></td><td><?= $r['clients'] ?></td>
<td class="actions"><a href="?edit=<?= $r['trainer_id'] ?>">Edit</a><form method="post" style="display:inline" data-confirm="Delete trainer?"><?= csrf_field() ?><button name="delete" value="<?= $r['trainer_id'] ?>" class="link danger">Delete</button></form></td></tr><?php endforeach; ?></table></div>
<?php require '../includes/footer.php'; ?>
