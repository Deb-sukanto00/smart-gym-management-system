<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_once __DIR__ . '/../includes/functions_gym.php'; require_role('admin');
$edit = isset($_GET['edit']) ? fetch_one('SELECT * FROM membership_plans WHERE plan_id=?', [(int)$_GET['edit']]) : null;
if ($_SERVER['REQUEST_METHOD']==='POST') { csrf_check();
  try {
    if (post('toggle')) q('UPDATE membership_plans SET is_active=1-is_active WHERE plan_id=?', [post('toggle')]);
    elseif (post('plan_id')) { q('UPDATE membership_plans SET plan_name=?,duration_days=?,price=?,description=? WHERE plan_id=?', [post('name'),post('days'),post('price'),post('desc'),post('plan_id')]); flash('success','Plan updated.'); }
    else { q('INSERT INTO membership_plans (plan_name,duration_days,price,description) VALUES (?,?,?,?)', [post('name'),post('days'),post('price'),post('desc')]); flash('success','Plan added.'); }
  } catch (PDOException $e) { flash('error','Plan name must be unique.'); }
  redirect('admin/plans.php');
}
$rows = fetch_all('SELECT p.*, (SELECT COUNT(*) FROM subscriptions s WHERE s.plan_id=p.plan_id) sold FROM membership_plans p ORDER BY price');
$pageTitle='Plans'; require '../includes/header.php'; ?>
<h1>Membership Plans</h1>
<form method="post" class="card form grid-2"><?= csrf_field() ?><h3 class="full"><?= $edit?'Edit':'Add' ?> plan</h3>
<?php if ($edit): ?><input type="hidden" name="plan_id" value="<?= $edit['plan_id'] ?>"><?php endif; ?>
<label>Name <input name="name" value="<?= e($edit['plan_name'] ?? '') ?>" required></label>
<label>Duration (days) <input type="number" min="1" name="days" value="<?= e($edit['duration_days'] ?? 30) ?>" required></label>
<label>Price <input type="number" step="0.01" min="0" name="price" value="<?= e($edit['price'] ?? '') ?>" required></label>
<label>Description <input name="desc" value="<?= e($edit['description'] ?? '') ?>"></label>
<div class="full"><button class="btn">Save</button></div></form>
<div class="card table-wrap"><table><tr><th>Plan</th><th>Days</th><th>Price</th><th>Sold</th><th>Status</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['plan_name']) ?></td><td><?= $r['duration_days'] ?></td><td><?= money($r['price']) ?></td><td><?= $r['sold'] ?></td><td><?= badge($r['is_active']?'active':'inactive') ?></td>
<td class="actions"><a href="?edit=<?= $r['plan_id'] ?>">Edit</a><form method="post" style="display:inline"><?= csrf_field() ?><button name="toggle" value="<?= $r['plan_id'] ?>" class="link">Toggle</button></form></td></tr><?php endforeach; ?></table></div>
<?php require '../includes/footer.php'; ?>
