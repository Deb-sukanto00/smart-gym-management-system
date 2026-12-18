<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_once __DIR__ . '/../includes/functions_gym.php'; require_role('admin');
expire_old_subscriptions();
if ($_SERVER['REQUEST_METHOD']==='POST') { csrf_check();
  if (post('out')) { q('UPDATE attendance SET check_out=NOW() WHERE attendance_id=? AND check_out IS NULL', [post('out')]); flash('success','Checked out.'); }
  else {
    $mid = (int)post('member_id');
    if (!active_subscription($mid)) flash('error','No active subscription — check-in denied.');
    elseif (fetch_val('SELECT COUNT(*) FROM attendance WHERE member_id=? AND check_out IS NULL AND DATE(check_in)=CURDATE()', [$mid])) flash('error','Already checked in.');
    else { q('INSERT INTO attendance (member_id) VALUES (?)', [$mid]); flash('success','Checked in.'); }
  }
  redirect('admin/attendance.php');
}
$members = fetch_all('SELECT m.member_id, u.full_name FROM members m JOIN users u USING(user_id) WHERE u.status="active" ORDER BY u.full_name');
$rows = fetch_all('SELECT a.*, u.full_name FROM attendance a JOIN members m USING(member_id) JOIN users u ON u.user_id=m.user_id WHERE DATE(a.check_in)=CURDATE() ORDER BY a.check_in DESC');
$pageTitle='Attendance'; require '../includes/header.php'; ?>
<h1>Attendance — Today</h1>
<form method="post" class="card form inline"><?= csrf_field() ?><select name="member_id"><?php foreach($members as $m): ?><option value="<?= $m['member_id'] ?>"><?= e($m['full_name']) ?> (#<?= $m['member_id'] ?>)</option><?php endforeach; ?></select><button class="btn">Check in</button></form>
<div class="card table-wrap"><table><tr><th>Member</th><th>In</th><th>Out</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['full_name']) ?></td><td><?= fdate($r['check_in'],'H:i') ?></td><td><?= $r['check_out'] ? fdate($r['check_out'],'H:i') : '-' ?></td>
<td><?php if (!$r['check_out']): ?><form method="post"><?= csrf_field() ?><button name="out" value="<?= $r['attendance_id'] ?>" class="link">Check out</button></form><?php endif; ?></td></tr><?php endforeach; ?></table></div>
<?php require '../includes/footer.php'; ?>
