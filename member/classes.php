<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_once __DIR__ . '/../includes/functions_gym.php'; require_role('member');
$mid = current_user()['member_id'];
if ($_SERVER['REQUEST_METHOD']==='POST') { csrf_check();
  if (post('cancel')) { q("UPDATE class_bookings SET status='cancelled' WHERE booking_id=? AND member_id=?", [post('cancel'),$mid]); flash('success','Booking cancelled.'); }
  else {
    $c = fetch_one('SELECT * FROM classes WHERE class_id=?', [post('class_id')]);
    if (!active_subscription($mid)) flash('error','You need an active subscription to book.');
    elseif (!$c) flash('error','Class not found.');
    else {
      $map = ['Sat'=>'saturday','Sun'=>'sunday','Mon'=>'monday','Tue'=>'tuesday','Wed'=>'wednesday','Thu'=>'thursday','Fri'=>'friday'];
      $date = date('Y-m-d', strtotime('next '.$map[$c['day_of_week']]));
      try { q('INSERT INTO class_bookings (class_id,member_id,class_date) VALUES (?,?,?) ON DUPLICATE KEY UPDATE status="booked"', [$c['class_id'],$mid,$date]); flash('success','Booked for '.fdate($date).'!'); }
      catch (PDOException $e) { flash('error', str_contains($e->getMessage(),'full') ? 'Class is full.' : 'Could not book.'); }
    }
  }
  redirect('member/classes.php');
}
$rows = fetch_all('SELECT c.*, u.full_name trainer, r.room_name FROM classes c LEFT JOIN trainers t USING(trainer_id) LEFT JOIN users u ON u.user_id=t.user_id LEFT JOIN rooms r USING(room_id) ORDER BY FIELD(day_of_week,"Sat","Sun","Mon","Tue","Wed","Thu","Fri"), start_time');
$my = fetch_all("SELECT b.*, c.class_name FROM class_bookings b JOIN classes c USING(class_id) WHERE b.member_id=? AND b.status='booked' AND b.class_date>=CURDATE()", [$mid]);
$pageTitle='Classes'; require '../includes/header.php'; ?>
<h1>Class Schedule</h1>
<div class="card table-wrap"><table><tr><th>Class</th><th>Day</th><th>Time</th><th>Trainer</th><th>Room</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['class_name']) ?></td><td><?= $r['day_of_week'] ?></td><td><?= substr($r['start_time'],0,5) ?>–<?= substr($r['end_time'],0,5) ?></td><td><?= e($r['trainer'] ?? '-') ?></td><td><?= e($r['room_name'] ?? '-') ?></td>
<td><form method="post"><?= csrf_field() ?><input type="hidden" name="class_id" value="<?= $r['class_id'] ?>"><button class="btn small">Book next</button></form></td></tr><?php endforeach; ?></table></div>
<h2>My bookings</h2><div class="card table-wrap"><table><tr><th>Class</th><th>Date</th><th></th></tr>
<?php foreach ($my as $b): ?><tr><td><?= e($b['class_name']) ?></td><td><?= fdate($b['class_date']) ?></td><td><form method="post"><?= csrf_field() ?><button name="cancel" value="<?= $b['booking_id'] ?>" class="link danger">Cancel</button></form></td></tr><?php endforeach; ?></table></div>
<?php require '../includes/footer.php'; ?>
