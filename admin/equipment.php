<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_once __DIR__ . '/../includes/functions_gym.php'; require_role('admin');
$cats = fetch_all('SELECT * FROM equipment_categories ORDER BY category_name');
if ($_SERVER['REQUEST_METHOD']==='POST') { csrf_check();
  if (post('delete')) q('DELETE FROM equipment WHERE equipment_id=?', [post('delete')]);
  elseif (post('status_id')) q('UPDATE equipment SET status=? WHERE equipment_id=?', [post('status'),post('status_id')]);
  elseif (post('maint_id')) { q('INSERT INTO maintenance_logs (equipment_id,maintenance_date,cost,notes) VALUES (?,CURDATE(),?,?)', [post('maint_id'),post('cost')?:0,post('notes')]); q("UPDATE equipment SET status='working' WHERE equipment_id=?", [post('maint_id')]); flash('success','Maintenance logged.'); }
  elseif (post('newcat')) { try { q('INSERT INTO equipment_categories (category_name) VALUES (?)', [post('newcat')]); } catch (PDOException $e) {} }
  else { q('INSERT INTO equipment (category_id,name,quantity,purchase_date,purchase_cost) VALUES (?,?,?,?,?)', [post('cat'),post('name'),post('qty'),post('date')?:null,post('cost')?:0]); flash('success','Equipment added.'); }
  redirect('admin/equipment.php');
}
$rows = fetch_all('SELECT e.*, c.category_name, (SELECT COALESCE(SUM(cost),0) FROM maintenance_logs m WHERE m.equipment_id=e.equipment_id) maint_cost FROM equipment e JOIN equipment_categories c USING(category_id) ORDER BY e.equipment_id DESC');
$pageTitle='Equipment'; require '../includes/header.php'; ?>
<h1>Equipment</h1>
<form method="post" class="card form grid-2"><?= csrf_field() ?><h3 class="full">Add equipment</h3>
<label>Name <input name="name" required></label>
<label>Category <select name="cat"><?php foreach($cats as $c): ?><option value="<?= $c['category_id'] ?>"><?= e($c['category_name']) ?></option><?php endforeach; ?></select></label>
<label>Quantity <input type="number" min="1" name="qty" value="1"></label>
<label>Purchase date <input type="date" name="date"></label>
<label>Cost <input type="number" step="0.01" name="cost"></label>
<div class="full"><button class="btn">Add</button></div></form>
<form method="post" class="card form inline"><?= csrf_field() ?><input name="newcat" placeholder="New category name"><button class="btn ghost">Add category</button></form>
<div class="card table-wrap"><table><tr><th>Name</th><th>Category</th><th>Qty</th><th>Cost</th><th>Maint. cost</th><th>Status</th><th>Actions</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= e($r['category_name']) ?></td><td><?= $r['quantity'] ?></td><td><?= money($r['purchase_cost']) ?></td><td><?= money($r['maint_cost']) ?></td><td><?= badge($r['status']) ?></td>
<td class="actions"><form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="status_id" value="<?= $r['equipment_id'] ?>"><select name="status" onchange="this.form.submit()"><?php foreach(['working','maintenance','broken'] as $s): ?><option <?= selected($r['status'],$s) ?>><?= $s ?></option><?php endforeach; ?></select></form>
<form method="post" style="display:inline" data-prompt="Maintenance cost?"><?= csrf_field() ?><input type="hidden" name="maint_id" value="<?= $r['equipment_id'] ?>"><input type="hidden" name="cost"><input type="hidden" name="notes" value="Serviced"><button class="link">Log service</button></form>
<form method="post" style="display:inline" data-confirm="Delete?"><?= csrf_field() ?><button name="delete" value="<?= $r['equipment_id'] ?>" class="link danger">Delete</button></form></td></tr><?php endforeach; ?></table></div>
<?php require '../includes/footer.php'; ?>
