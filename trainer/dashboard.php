<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_once __DIR__ . '/../includes/functions_gym.php'; require_role('trainer');
expire_old_subscriptions();
$tid = (int)fetch_val('SELECT trainer_id FROM trainers WHERE user_id=?', [current_user()['id']]);
$total  = fetch_val('SELECT COUNT(*) FROM members WHERE trainer_id=?', [$tid]);
$active = fetch_val("SELECT COUNT(DISTINCT m.member_id) FROM members m JOIN subscriptions s USING(member_id) WHERE m.trainer_id=? AND s.status='active'", [$tid]);
$visits = fetch_val("SELECT COUNT(*) FROM attendance a JOIN members m USING(member_id) WHERE m.trainer_id=? AND DATE(a.check_in)=CURDATE()", [$tid]);
$classes = fetch_all('SELECT c.*, r.room_name, (SELECT COUNT(*) FROM class_bookings b WHERE b.class_id=c.class_id AND b.status="booked" AND b.class_date>=CURDATE()) booked FROM classes c LEFT JOIN rooms r USING(room_id) WHERE c.trainer_id=? ORDER BY FIELD(day_of_week,"Sat","Sun","Mon","Tue","Wed","Thu","Fri"), start_time', [$tid]);
$expiring = fetch_all("SELECT u.full_name, u.phone, s.end_date FROM members m JOIN users u ON u.user_id=m.user_id JOIN subscriptions s ON s.member_id=m.member_id WHERE m.trainer_id=? AND s.status='active' AND s.end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)", [$tid]);
$news = fetch_all('SELECT * FROM announcements ORDER BY created_at DESC LIMIT 3');
$pageTitle = 'Trainer Dashboard'; require '../includes/header.php'; ?>
<h1>Welcome, <?= e(current_user()['name']) ?></h1>
<div class="cards stats">
  <div class="card stat"><span>My members</span><strong><?= $total ?></strong></div>
  <div class="card stat"><span>With active plan</span><strong><?= $active ?></strong></div>
  <div class="card stat"><span>Visited today</span><strong><?= $visits ?></strong></div>
  <div class="card stat"><span>My classes</span><strong><?= count($classes) ?></strong></div>
</div>
<div class="grid-2">
  <div class="card"><h3>My classes</h3><table><tr><th>Class</th><th>Day</th><th>Time</th><th>Room</th><th>Booked</th></tr>
  <?php foreach ($classes as $c): ?><tr><td><?= e($c['class_name']) ?></td><td><?= $c['day_of_week'] ?></td><td><?= substr($c['start_time'],0,5) ?></td><td><?= e($c['room_name'] ?? '-') ?></td><td><?= $c['booked'] ?>/<?= $c['capacity'] ?></td></tr><?php endforeach; if (!$classes) echo '<tr><td colspan="5" class="muted">No classes assigned.</td></tr>'; ?></table></div>
  <div>
    <div class="card"><h3>Members expiring in 7 days</h3><?php foreach ($expiring as $x): ?><p><?= e($x['full_name']) ?> — <?= e($x['phone']) ?> (ends <?= fdate($x['end_date']) ?>)</p><?php endforeach; if (!$expiring) echo '<p class="muted">None.</p>'; ?></div>
    <div class="card"><h3>Announcements</h3><?php foreach ($news as $n): ?><p><strong><?= e($n['title']) ?></strong><br><?= e($n['message']) ?></p><?php endforeach; ?></div>
  </div>
</div>
<?php require '../includes/footer.php'; ?>
