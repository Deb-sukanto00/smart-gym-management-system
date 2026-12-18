<?php
require_once __DIR__ . '/includes/bootstrap.php';
$plans = fetch_all('SELECT * FROM membership_plans WHERE is_active=1 ORDER BY price');
$trainers = fetch_all('SELECT u.full_name, s.name spec FROM trainers t JOIN users u USING(user_id) LEFT JOIN specializations s USING(specialization_id) LIMIT 4');
$pageTitle = 'Home';
require 'includes/header.php';
?>
<section class="hero">
  <h1>Stronger every day.</h1>
  <p>Modern equipment, expert trainers, flexible plans.</p>
  <?php if (!is_logged_in()): ?><a class="btn" href="<?= url('register.php') ?>">Join today</a><?php else: ?><a class="btn" href="<?= url(is_admin() ? 'admin/dashboard.php' : 'member/dashboard.php') ?>">Go to dashboard</a><?php endif; ?>
</section>
<h2>Membership Plans</h2>
<div class="cards">
<?php foreach ($plans as $p): ?>
  <div class="card plan"><h3><?= e($p['plan_name']) ?></h3><div class="price"><?= money($p['price']) ?></div>
  <p><?= e($p['description']) ?></p><small><?= (int)$p['duration_days'] ?> days</small></div>
<?php endforeach; ?>
</div>
<?php if ($trainers): ?><h2>Our Trainers</h2><div class="cards">
<?php foreach ($trainers as $t): ?><div class="card"><h3><?= e($t['full_name']) ?></h3><p class="muted"><?= e($t['spec'] ?? 'General') ?></p></div><?php endforeach; ?>
</div><?php endif; ?>
<?php require 'includes/footer.php'; ?>
