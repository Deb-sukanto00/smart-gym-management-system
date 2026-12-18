<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_once __DIR__ . '/../includes/functions_gym.php'; require_role('admin');
if ($_SERVER['REQUEST_METHOD']==='POST') { csrf_check();
  if (post('delete')) { q('DELETE u FROM users u JOIN members m USING(user_id) WHERE m.member_id=?', [post('delete')]); flash('success','Member deleted.'); }
  if (post('toggle')) { q("UPDATE users u JOIN members m USING(user_id) SET u.status=IF(u.status='active','inactive','active') WHERE m.member_id=?", [post('toggle')]); }
  redirect('admin/members.php');
}
$search = trim($_GET['q'] ?? '');
$rows = fetch_all('SELECT v.*, t.full_name trainer FROM v_member_overview v JOIN members m USING(member_id) LEFT JOIN trainers tr ON tr.trainer_id=m.trainer_id LEFT JOIN users t ON t.user_id=tr.user_id WHERE v.full_name LIKE ? OR v.email LIKE ? OR v.phone LIKE ? ORDER BY v.member_id DESC', ["%$search%","%$search%","%$search%"]);
$pageTitle='Members'; require '../includes/header.php'; ?>
<div class="page-head"><h1>Members</h1><a class="btn" href="member_form.php">+ Add member</a></div>
<form class="search" method="get"><input name="q" placeholder="Search name / email / phone" value="<?= e($search) ?>"><button class="btn">Search</button></form>
<div class="card table-wrap"><table><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Trainer</th><th>Active until</th><th>Status</th><th>Actions</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= $r['member_id'] ?></td><td><?= e($r['full_name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['phone']) ?></td><td><?= e($r['trainer'] ?? '-') ?></td>
<td><?= fdate($r['active_until']) ?></td><td><?= badge($r['status']) ?></td>
<td class="actions"><a href="member_form.php?id=<?= $r['member_id'] ?>">Edit</a>
<form method="post" style="display:inline"><?= csrf_field() ?><button name="toggle" value="<?= $r['member_id'] ?>" class="link">Toggle</button></form>
<form method="post" style="display:inline" data-confirm="Delete this member and all related data?"><?= csrf_field() ?><button name="delete" value="<?= $r['member_id'] ?>" class="link danger">Delete</button></form></td></tr><?php endforeach; ?></table></div>
<?php require '../includes/footer.php'; ?>
