<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_once __DIR__ . '/../includes/functions_gym.php'; require_role('admin');
expire_old_subscriptions();
if ($_SERVER['REQUEST_METHOD']==='POST') { csrf_check();
  if (post('cancel')) { q("UPDATE subscriptions SET status='cancelled' WHERE subscription_id=?", [post('cancel')]); flash('success','Subscription cancelled.'); }
  else { try { subscribe_member((int)post('member_id'),(int)post('plan_id'),(int)post('method_id'),post('ref'),current_user()['id']); flash('success','Subscription created and payment recorded.'); }
         catch (Throwable $e) { flash('error','Failed: '.$e->getMessage()); } }
  redirect('admin/subscriptions.php');
}
$members = fetch_all('SELECT m.member_id, u.full_name FROM members m JOIN users u USING(user_id) ORDER BY u.full_name');
$plans = fetch_all('SELECT * FROM membership_plans WHERE is_active=1 ORDER BY price');
$methods = fetch_all('SELECT * FROM payment_methods');
$rows = fetch_all('SELECT s.*, u.full_name, p.plan_name, p.price FROM subscriptions s JOIN members m USING(member_id) JOIN users u ON u.user_id=m.user_id JOIN membership_plans p USING(plan_id) ORDER BY s.subscription_id DESC LIMIT 100');
$pageTitle='Subscriptions'; require '../includes/header.php'; ?>
<h1>Subscriptions</h1>
<form method="post" class="card form grid-2"><?= csrf_field() ?><h3 class="full">New subscription / renewal (records payment)</h3>
<label>Member <select name="member_id" required><?php foreach($members as $m): ?><option value="<?= $m['member_id'] ?>"><?= e($m['full_name']) ?></option><?php endforeach; ?></select></label>
<label>Plan <select name="plan_id"><?php foreach($plans as $p): ?><option value="<?= $p['plan_id'] ?>"><?= e($p['plan_name']) ?> — <?= money($p['price']) ?></option><?php endforeach; ?></select></label>
<label>Payment method <select name="method_id"><?php foreach($methods as $m): ?><option value="<?= $m['method_id'] ?>"><?= e($m['method_name']) ?></option><?php endforeach; ?></select></label>
<label>Transaction ref <input name="ref" placeholder="optional"></label>
<div class="full"><button class="btn">Subscribe & Pay</button></div></form>
<div class="card table-wrap"><table><tr><th>#</th><th>Member</th><th>Plan</th><th>Start</th><th>End</th><th>Status</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= $r['subscription_id'] ?></td><td><?= e($r['full_name']) ?></td><td><?= e($r['plan_name']) ?></td><td><?= fdate($r['start_date']) ?></td><td><?= fdate($r['end_date']) ?></td><td><?= badge($r['status']) ?></td>
<td><?php if ($r['status']==='active'): ?><form method="post" data-confirm="Cancel subscription?"><?= csrf_field() ?><button name="cancel" value="<?= $r['subscription_id'] ?>" class="link danger">Cancel</button></form><?php endif; ?></td></tr><?php endforeach; ?></table></div>
<?php require '../includes/footer.php'; ?>
