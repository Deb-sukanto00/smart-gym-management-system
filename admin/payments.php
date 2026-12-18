<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_once __DIR__ . '/../includes/functions_gym.php'; require_role('admin');
$from = $_GET['from'] ?? date('Y-m-01'); $to = $_GET['to'] ?? date('Y-m-d');
$rows = fetch_all('SELECT p.*, u.full_name, m.method_name, pl.plan_name FROM payments p JOIN subscriptions s USING(subscription_id) JOIN membership_plans pl USING(plan_id) JOIN members mb ON mb.member_id=s.member_id JOIN users u ON u.user_id=mb.user_id JOIN payment_methods m USING(method_id) WHERE DATE(p.paid_at) BETWEEN ? AND ? ORDER BY p.paid_at DESC', [$from,$to]);
$total = array_sum(array_column($rows,'amount'));
$pageTitle='Payments'; require '../includes/header.php'; ?>
<h1>Payments</h1>
<form class="search" method="get">From <input type="date" name="from" value="<?= e($from) ?>"> To <input type="date" name="to" value="<?= e($to) ?>"><button class="btn">Filter</button> <button type="button" class="btn ghost" onclick="window.print()">Print</button></form>
<div class="card table-wrap"><table><tr><th>#</th><th>Member</th><th>Plan</th><th>Method</th><th>Ref</th><th>Amount</th><th>Date</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= $r['payment_id'] ?></td><td><?= e($r['full_name']) ?></td><td><?= e($r['plan_name']) ?></td><td><?= e($r['method_name']) ?></td><td><?= e($r['transaction_ref'] ?? '-') ?></td><td><?= money($r['amount']) ?></td><td><?= fdate($r['paid_at'],'d M Y H:i') ?></td><td><a href="<?= url('invoice.php?id='.$r['payment_id']) ?>">Invoice</a></td></tr><?php endforeach; ?>
<tr><th colspan="5">Total</th><th colspan="3"><?= money($total) ?></th></tr></table></div>
<?php require '../includes/footer.php'; ?>
