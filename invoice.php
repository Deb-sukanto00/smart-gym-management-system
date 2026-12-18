<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$p = fetch_one('SELECT p.*, s.start_date, s.end_date, s.member_id, pl.plan_name, pl.duration_days, pm.method_name,
                       u.full_name, u.email, u.phone, rb.full_name AS received_by_name
                FROM payments p
                JOIN subscriptions s USING(subscription_id)
                JOIN membership_plans pl USING(plan_id)
                JOIN payment_methods pm USING(method_id)
                JOIN members m ON m.member_id = s.member_id
                JOIN users u ON u.user_id = m.user_id
                LEFT JOIN users rb ON rb.user_id = p.received_by
                WHERE p.payment_id = ?', [$id]);
if (!$p) { http_response_code(404); die('Invoice not found.'); }
// admin sees all; a member sees only their own
if (!is_admin() && (int)$p['member_id'] !== (int)(current_user()['member_id'] ?? 0)) { http_response_code(403); die('Access denied.'); }
$pageTitle = 'Invoice #' . $p['payment_id'];
require 'includes/header.php';
?>
<div class="card invoice">
  <div class="page-head"><h1>INVOICE</h1><div><strong><?= APP_NAME ?></strong><br><small class="muted">Invoice #INV-<?= str_pad($p['payment_id'], 5, '0', STR_PAD_LEFT) ?><br>Date: <?= fdate($p['paid_at'], 'd M Y H:i') ?></small></div></div>
  <hr>
  <p><strong>Billed to:</strong><br><?= e($p['full_name']) ?><br><?= e($p['email']) ?><br><?= e($p['phone']) ?></p>
  <table>
    <tr><th>Description</th><th>Period</th><th>Method</th><th>Amount</th></tr>
    <tr><td><?= e($p['plan_name']) ?> membership (<?= (int)$p['duration_days'] ?> days)</td>
        <td><?= fdate($p['start_date']) ?> – <?= fdate($p['end_date']) ?></td>
        <td><?= e($p['method_name']) ?><?= $p['transaction_ref'] ? '<br><small class="muted">Ref: ' . e($p['transaction_ref']) . '</small>' : '' ?></td>
        <td><?= money($p['amount']) ?></td></tr>
    <tr><th colspan="3" style="text-align:right">Total paid</th><th><?= money($p['amount']) ?></th></tr>
  </table>
  <p class="muted">Received by: <?= e($p['received_by_name'] ?? 'Online') ?> &nbsp;|&nbsp; Thank you for training with us!</p>
  <button class="btn" onclick="window.print()">Print / Save as PDF</button>
  <a class="btn ghost" href="javascript:history.back()">Back</a>
</div>
<?php require 'includes/footer.php'; ?>
