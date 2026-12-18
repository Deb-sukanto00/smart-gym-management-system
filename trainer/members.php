<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_once __DIR__ . '/../includes/functions_gym.php'; require_role('trainer');
$tid = (int)fetch_val('SELECT trainer_id FROM trainers WHERE user_id=?', [current_user()['id']]);
$rows = fetch_all("SELECT m.member_id, u.full_name, u.phone, m.gender, m.join_date,
    (SELECT MAX(end_date) FROM subscriptions s WHERE s.member_id=m.member_id AND s.status='active') active_until,
    (SELECT MAX(check_in) FROM attendance a WHERE a.member_id=m.member_id) last_visit,
    (SELECT COUNT(*) FROM attendance a WHERE a.member_id=m.member_id AND a.check_in>=DATE_SUB(CURDATE(), INTERVAL 30 DAY)) visits30
  FROM members m JOIN users u USING(user_id) WHERE m.trainer_id=? ORDER BY u.full_name", [$tid]);
$sel = (int)($_GET['id'] ?? 0);
$bm = [];
if ($sel && fetch_val('SELECT COUNT(*) FROM members WHERE member_id=? AND trainer_id=?', [$sel, $tid])) {   // can only view own clients
  $bm = fetch_all('SELECT * FROM body_measurements WHERE member_id=? ORDER BY recorded_on DESC, measurement_id DESC', [$sel]);
} else { $sel = 0; }
$pageTitle = 'My Members'; require '../includes/header.php'; ?>
<h1>My Members</h1>
<div class="card table-wrap"><table><tr><th>Name</th><th>Phone</th><th>Joined</th><th>Plan until</th><th>Last visit</th><th>Visits (30d)</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['full_name']) ?></td><td><?= e($r['phone']) ?></td><td><?= fdate($r['join_date']) ?></td>
<td><?= $r['active_until'] ? fdate($r['active_until']) : badge('expired') ?></td><td><?= fdate($r['last_visit']) ?></td><td><?= $r['visits30'] ?></td>
<td><a href="?id=<?= $r['member_id'] ?>">Progress</a></td></tr><?php endforeach; if (!$rows) echo '<tr><td colspan="7" class="muted">No members assigned yet.</td></tr>'; ?></table></div>
<?php if ($sel): ?><div class="card"><h3>Body measurement progress</h3><table><tr><th>Date</th><th>Weight (kg)</th><th>Height (cm)</th><th>BMI</th></tr>
<?php foreach ($bm as $b): ?><tr><td><?= fdate($b['recorded_on']) ?></td><td><?= e($b['weight_kg']) ?></td><td><?= e($b['height_cm']) ?></td><td><?= round($b['weight_kg']/pow($b['height_cm']/100,2),1) ?></td></tr><?php endforeach; if (!$bm) echo '<tr><td colspan="4" class="muted">No measurements yet.</td></tr>'; ?></table></div><?php endif; ?>
<?php require '../includes/footer.php'; ?>
