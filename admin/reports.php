<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_once __DIR__ . '/../includes/functions_gym.php'; require_role('admin');
$rev = array_reverse(fetch_all('SELECT * FROM v_monthly_revenue ORDER BY month DESC LIMIT 6'));
$plans = fetch_all('SELECT p.plan_name, COUNT(s.subscription_id) AS sold FROM membership_plans p LEFT JOIN subscriptions s USING(plan_id) GROUP BY p.plan_id, p.plan_name ORDER BY sold DESC');
$att = fetch_all('SELECT DATE(check_in) d, COUNT(*) c FROM attendance WHERE check_in >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY DATE(check_in) ORDER BY d');
$growth = fetch_all("SELECT DATE_FORMAT(join_date,'%Y-%m') m, COUNT(*) c FROM members GROUP BY m ORDER BY m DESC LIMIT 6");
$growth = array_reverse($growth);
$methods = fetch_all('SELECT pm.method_name, COUNT(*) n, SUM(p.amount) total FROM payments p JOIN payment_methods pm USING(method_id) GROUP BY pm.method_id, pm.method_name ORDER BY total DESC');
$topTrainers = fetch_all('SELECT u.full_name, COUNT(m.member_id) clients FROM trainers t JOIN users u USING(user_id) LEFT JOIN members m ON m.trainer_id=t.trainer_id GROUP BY t.trainer_id, u.full_name ORDER BY clients DESC');
$pageTitle = 'Reports'; require '../includes/header.php'; ?>
<div class="page-head"><h1>Reports &amp; Charts</h1><button class="btn ghost" onclick="window.print()">Print</button></div>
<div class="grid-2">
  <div class="card"><h3>Monthly revenue (<?= CURRENCY ?>)</h3><div id="cRevenue"></div></div>
  <div class="card"><h3>Attendance — last 7 days</h3><div id="cAttendance"></div></div>
  <div class="card"><h3>Plans sold</h3><div id="cPlans"></div></div>
  <div class="card"><h3>New members per month</h3><div id="cGrowth"></div></div>
</div>
<div class="grid-2">
  <div class="card"><h3>Revenue by payment method</h3><table><tr><th>Method</th><th>Payments</th><th>Total</th></tr>
  <?php foreach ($methods as $m): ?><tr><td><?= e($m['method_name']) ?></td><td><?= $m['n'] ?></td><td><?= money($m['total']) ?></td></tr><?php endforeach; ?></table></div>
  <div class="card"><h3>Clients per trainer</h3><table><tr><th>Trainer</th><th>Clients</th></tr>
  <?php foreach ($topTrainers as $t): ?><tr><td><?= e($t['full_name']) ?></td><td><?= $t['clients'] ?></td></tr><?php endforeach; ?></table></div>
</div>
<script src="<?= url('assets/js/charts.js') ?>"></script>
<script>
drawBar('cRevenue',   <?= json_encode(array_column($rev,'month')) ?>, <?= json_encode(array_map('floatval', array_column($rev,'revenue'))) ?>, '');
drawBar('cAttendance',<?= json_encode(array_map(fn($r)=>date('d M',strtotime($r['d'])), $att)) ?>, <?= json_encode(array_map('intval', array_column($att,'c'))) ?>, '');
drawBar('cPlans',     <?= json_encode(array_column($plans,'plan_name')) ?>, <?= json_encode(array_map('intval', array_column($plans,'sold'))) ?>, '');
drawBar('cGrowth',    <?= json_encode(array_column($growth,'m')) ?>, <?= json_encode(array_map('intval', array_column($growth,'c'))) ?>, '');
</script>
<?php require '../includes/footer.php'; ?>
