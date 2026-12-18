<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_once __DIR__ . '/../includes/functions_gym.php'; require_role('member');
$mid = current_user()['member_id'];
$pay = fetch_all('SELECT p.*, pl.plan_name, m.method_name, s.start_date, s.end_date FROM payments p JOIN subscriptions s USING(subscription_id) JOIN membership_plans pl USING(plan_id) JOIN payment_methods m USING(method_id) WHERE s.member_id=? ORDER BY p.paid_at DESC', [$mid]);
$att = fetch_all('SELECT * FROM attendance WHERE member_id=? ORDER BY check_in DESC LIMIT 30', [$mid]);
$pageTitle='My History'; require '../includes/header.php'; ?>
<h1>Payment history</h1><div class="card table-wrap"><table><tr><th>Date</th><th>Plan</th><th>Period</th><th>Method</th><th>Amount</th><th></th></tr>
<?php foreach ($pay as $r): ?><tr><td><?= fdate($r['paid_at']) ?></td><td><?= e($r['plan_name']) ?></td><td><?= fdate($r['start_date']) ?> → <?= fdate($r['end_date']) ?></td><td><?= e($r['method_name']) ?></td><td><?= money($r['amount']) ?></td><td><a href="<?= url('invoice.php?id='.$r['payment_id']) ?>">Invoice</a></td></tr><?php endforeach; ?></table></div>
<h1>Recent attendance</h1><div class="card table-wrap"><table><tr><th>Date</th><th>In</th><th>Out</th></tr>
<?php foreach ($att as $r): ?><tr><td><?= fdate($r['check_in']) ?></td><td><?= fdate($r['check_in'],'H:i') ?></td><td><?= $r['check_out'] ? fdate($r['check_out'],'H:i') : '-' ?></td></tr><?php endforeach; ?></table></div>
<?php require '../includes/footer.php'; ?>
