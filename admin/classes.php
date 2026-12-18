<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_once __DIR__ . '/../includes/functions_gym.php'; require_role('admin');
$trainers = fetch_all('SELECT t.trainer_id, u.full_name FROM trainers t JOIN users u USING(user_id)');
$rooms = fetch_all('SELECT * FROM rooms');
$edit = isset($_GET['edit']) ? fetch_one('SELECT * FROM classes WHERE class_id=?', [(int)$_GET['edit']]) : null;
if ($_SERVER['REQUEST_METHOD']==='POST') { csrf_check();
  if (post('delete')) { q('DELETE FROM classes WHERE class_id=?', [post('delete')]); flash('success','Class deleted.'); }
  else {
    $d = [post('name'),post('trainer')?:null,post('room')?:null,post('day'),post('start'),post('end'),post('cap')];
    if (post('class_id')) { q('UPDATE classes SET class_name=?,trainer_id=?,room_id=?,day_of_week=?,start_time=?,end_time=?,capacity=? WHERE class_id=?', [...$d,post('class_id')]); }
    else q('INSERT INTO classes (class_name,trainer_id,room_id,day_of_week,start_time,end_time,capacity) VALUES (?,?,?,?,?,?,?)', $d);
    flash('success','Class saved.');
  }
  redirect('admin/classes.php');
}
$rows = fetch_all('SELECT c.*, u.full_name trainer, r.room_name FROM classes c LEFT JOIN trainers t USING(trainer_id) LEFT JOIN users u ON u.user_id=t.user_id LEFT JOIN rooms r USING(room_id) ORDER BY FIELD(day_of_week,"Sat","Sun","Mon","Tue","Wed","Thu","Fri"), start_time');
$pageTitle='Classes'; require '../includes/header.php'; ?>
<h1>Classes</h1>
<form method="post" class="card form grid-2"><?= csrf_field() ?><h3 class="full"><?= $edit?'Edit':'Add' ?> class</h3>
<?php if ($edit): ?><input type="hidden" name="class_id" value="<?= $edit['class_id'] ?>"><?php endif; ?>
<label>Name <input name="name" value="<?= e($edit['class_name'] ?? '') ?>" required></label>
<label>Trainer <select name="trainer"><option value="">--</option><?php foreach($trainers as $t): ?><option value="<?= $t['trainer_id'] ?>" <?= selected($edit['trainer_id'] ?? '', $t['trainer_id']) ?>><?= e($t['full_name']) ?></option><?php endforeach; ?></select></label>
<label>Room <select name="room"><option value="">--</option><?php foreach($rooms as $r): ?><option value="<?= $r['room_id'] ?>" <?= selected($edit['room_id'] ?? '', $r['room_id']) ?>><?= e($r['room_name']) ?></option><?php endforeach; ?></select></label>
<label>Day <select name="day"><?php foreach(['Sat','Sun','Mon','Tue','Wed','Thu','Fri'] as $d): ?><option <?= selected($edit['day_of_week'] ?? '', $d) ?>><?= $d ?></option><?php endforeach; ?></select></label>
<label>Start <input type="time" name="start" value="<?= e($edit['start_time'] ?? '07:00') ?>" required></label>
<label>End <input type="time" name="end" value="<?= e($edit['end_time'] ?? '08:00') ?>" required></label>
<label>Capacity <input type="number" min="1" name="cap" value="<?= e($edit['capacity'] ?? 20) ?>"></label>
<div class="full"><button class="btn">Save</button></div></form>
<div class="card table-wrap"><table><tr><th>Class</th><th>Day</th><th>Time</th><th>Trainer</th><th>Room</th><th>Cap.</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['class_name']) ?></td><td><?= $r['day_of_week'] ?></td><td><?= substr($r['start_time'],0,5) ?>–<?= substr($r['end_time'],0,5) ?></td><td><?= e($r['trainer'] ?? '-') ?></td><td><?= e($r['room_name'] ?? '-') ?></td><td><?= $r['capacity'] ?></td>
<td class="actions"><a href="?edit=<?= $r['class_id'] ?>">Edit</a><form method="post" style="display:inline" data-confirm="Delete class?"><?= csrf_field() ?><button name="delete" value="<?= $r['class_id'] ?>" class="link danger">Delete</button></form></td></tr><?php endforeach; ?></table></div>
<?php require '../includes/footer.php'; ?>
