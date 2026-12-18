<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_once __DIR__ . '/../includes/functions_gym.php'; require_role('admin');
if ($_SERVER['REQUEST_METHOD']==='POST') { csrf_check();
  if (post('delete')) q('DELETE FROM announcements WHERE announcement_id=?', [post('delete')]);
  else { q('INSERT INTO announcements (title,message,created_by) VALUES (?,?,?)', [post('title'),post('message'),current_user()['id']]); flash('success','Posted.'); }
  redirect('admin/announcements.php');
}
$rows = fetch_all('SELECT * FROM announcements ORDER BY created_at DESC');
$pageTitle='Announcements'; require '../includes/header.php'; ?>
<h1>Announcements</h1>
<form method="post" class="card form"><?= csrf_field() ?><label>Title <input name="title" required></label><label>Message <textarea name="message" rows="3" required></textarea></label><button class="btn">Post</button></form>
<?php foreach ($rows as $r): ?><div class="card"><h3><?= e($r['title']) ?></h3><p><?= nl2br(e($r['message'])) ?></p><small class="muted"><?= fdate($r['created_at'],'d M Y H:i') ?></small>
<form method="post" style="display:inline" data-confirm="Delete?"><?= csrf_field() ?><button name="delete" value="<?= $r['announcement_id'] ?>" class="link danger">Delete</button></form></div><?php endforeach; ?>
<?php require '../includes/footer.php'; ?>
