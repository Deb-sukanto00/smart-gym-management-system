<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_once __DIR__ . '/../includes/functions_gym.php'; require_role('admin');
expire_old_subscriptions();
$s = [
 'Members' => fetch_val('SELECT COUNT(*) FROM members'),
 'Active subscriptions' => fetch_val("SELECT COUNT(*) FROM subscriptions WHERE status='active'"),
 'Trainers' => fetch_val('SELECT COUNT(*) FROM trainers'),
 "Today's check-ins" => fetch_val('SELECT COUNT(*) FROM attendance WHERE DATE(check_in)=CURDATE()'),
 'Revenue (this month)' => money(fetch_val("SELECT COALESCE(SUM(amount),0) FROM payments WHERE DATE_FORMAT(paid_at,'%Y-%m')=DATE_FORMAT(NOW(),'%Y-%m')")),
 'Broken equipment' => fetch_val("SELECT COUNT(*) FROM equipment WHERE status<>'working'"),
];
$recent = fetch_all('SELECT p.*, u.full_name, m.method_name FROM payments p JOIN subscriptions s USING(subscription_id) JOIN members mb ON mb.member_id=s.member_id JOIN users u ON u.user_id=mb.user_id JOIN payment_methods m USING(method_id) ORDER BY paid_at DESC LIMIT 6');
$expiring = fetch_all("SELECT u.full_name, u.phone, s.end_date FROM subscriptions s JOIN members m USING(member_id) JOIN users u ON u.user_id=m.user_id WHERE s.status='active' AND s.end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) ORDER BY s.end_date");
$rev = fetch_all('SELECT * FROM v_monthly_revenue ORDER BY month DESC LIMIT 6');
$pageTitle = 'Admin Dashboard'; require '../includes/header.php'; ?>
<h1>Admin Dashboard</h1>
<div class="cards stats"><?php foreach ($s as $k=>$v): ?><div class="card stat"><span><?= e($k) ?></span><strong><?= e($v) ?></strong></div><?php endforeach; ?></div>
<div class="grid-2">
 <div class="card"><h3>Recent payments</h3><table><tr><th>Member</th><th>Amount</th><th>Method</th><th>Date</th></tr>
 <?php foreach ($recent as $r): ?><tr><td><?= e($r['full_name']) ?></td><td><?= money($r['amount']) ?></td><td><?= e($r['method_name']) ?></td><td><?= fdate($r['paid_at']) ?></td></tr><?php endforeach; ?></table></div>
 <div class="card"><h3>Expiring in 7 days</h3><table><tr><th>Member</th><th>Phone</th><th>Ends</th></tr>
 <?php foreach ($expiring as $r): ?><tr><td><?= e($r['full_name']) ?></td><td><?= e($r['phone']) ?></td><td><?= fdate($r['end_date']) ?></td></tr><?php endforeach; if(!$expiring) echo '<tr><td colspan=3 class=muted>None</td></tr>'; ?></table></div>
</div>
<div class="card"><h3>Monthly revenue</h3><table><tr><th>Month</th><th>Payments</th><th>Revenue</th></tr>
<?php foreach ($rev as $r): ?><tr><td><?= e($r['month']) ?></td><td><?= e($r['payments']) ?></td><td><?= money($r['revenue']) ?></td></tr><?php endforeach; ?></table></div>
<?php require '../includes/footer.php'; ?>
