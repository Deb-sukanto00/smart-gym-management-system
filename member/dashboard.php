<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_once __DIR__ . '/../includes/functions_gym.php'; require_role('member');
expire_old_subscriptions();
$mid = current_user()['member_id'];
$sub = active_subscription($mid);
$days = $sub ? (int)((strtotime($sub['end_date']) - strtotime(date('Y-m-d'))) / 86400) : 0;
$visits = fetch_val("SELECT COUNT(*) FROM attendance WHERE member_id=? AND DATE_FORMAT(check_in,'%Y-%m')=DATE_FORMAT(NOW(),'%Y-%m')", [$mid]);
$trainer = fetch_one('SELECT u.full_name, u.phone FROM members m JOIN trainers t USING(trainer_id) JOIN users u ON u.user_id=t.user_id WHERE m.member_id=?', [$mid]);
$bookings = fetch_all("SELECT b.*, c.class_name, c.start_time FROM class_bookings b JOIN classes c USING(class_id) WHERE b.member_id=? AND b.status='booked' AND b.class_date>=CURDATE() ORDER BY b.class_date LIMIT 5", [$mid]);
$news = fetch_all('SELECT * FROM announcements ORDER BY created_at DESC LIMIT 3');
$bm = fetch_one('SELECT * FROM body_measurements WHERE member_id=? ORDER BY recorded_on DESC, measurement_id DESC LIMIT 1', [$mid]);
$pageTitle='My Dashboard'; require '../includes/header.php'; ?>
<h1>Hello, <?= e(current_user()['name']) ?> 👋</h1>
<div class="cards stats">
 <div class="card stat"><span>Membership</span><strong><?= $sub ? e($sub['plan_name']) : 'None' ?></strong><small><?= $sub ? "$days days left (until ".fdate($sub['end_date']).')' : 'Ask the front desk to subscribe' ?></small></div>
 <div class="card stat"><span>Visits this month</span><strong><?= $visits ?></strong></div>
 <div class="card stat"><span>My trainer</span><strong><?= e($trainer['full_name'] ?? 'Not assigned') ?></strong><small><?= e($trainer['phone'] ?? '') ?></small></div>
 <div class="card stat"><span>BMI</span><strong><?= $bm ? round($bm['weight_kg'] / pow($bm['height_cm']/100, 2), 1) : '-' ?></strong><small><?= $bm ? e($bm['weight_kg']).' kg' : 'Add in profile' ?></small></div>
</div>
<div class="grid-2">
 <div class="card"><h3>Upcoming classes</h3><?php foreach ($bookings as $b): ?><p><?= e($b['class_name']) ?> — <?= fdate($b['class_date']) ?> <?= substr($b['start_time'],0,5) ?></p><?php endforeach; if (!$bookings) echo '<p class="muted">No bookings. <a href="classes.php">Book a class</a></p>'; ?></div>
 <div class="card"><h3>Announcements</h3><?php foreach ($news as $n): ?><p><strong><?= e($n['title']) ?></strong><br><?= e($n['message']) ?></p><?php endforeach; if (!$news) echo '<p class="muted">Nothing new.</p>'; ?></div>
</div>
<?php require '../includes/footer.php'; ?>
