<?php
$pageTitle = $pageTitle ?? 'Home';
$u = current_user();
$cur = basename($_SERVER['PHP_SELF']);
function nav_link($file, $label, $dir = '') {
    global $cur;
    $a = $cur === $file ? ' class="active"' : '';
    echo '<a href="' . url(($dir ? $dir . '/' : '') . $file) . '"' . $a . '>' . $label . '</a>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | <?= APP_NAME ?></title>
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= url() ?>">🏋️ <?= APP_NAME ?></a>
  <button class="menu-toggle" id="menuToggle" aria-label="Menu">☰</button>
  <nav id="mainNav">
  <?php if (!$u): ?>
    <?php nav_link('index.php', 'Home'); nav_link('login.php', 'Login'); nav_link('register.php', 'Join Now'); ?>
  <?php elseif ($u['role'] === 'admin'): ?>
    <?php nav_link('dashboard.php','Dashboard','admin'); nav_link('members.php','Members','admin');
          nav_link('trainers.php','Trainers','admin'); nav_link('plans.php','Plans','admin');
          nav_link('subscriptions.php','Subscriptions','admin'); nav_link('payments.php','Payments','admin');
          nav_link('attendance.php','Attendance','admin'); nav_link('classes.php','Classes','admin');
          nav_link('equipment.php','Equipment','admin'); nav_link('reports.php','Reports','admin'); nav_link('announcements.php','Notices','admin'); ?>
  <?php elseif ($u['role'] === 'trainer'): ?>
    <?php nav_link('dashboard.php','Dashboard','trainer'); nav_link('members.php','My Members','trainer'); ?>
  <?php else: ?>
    <?php nav_link('dashboard.php','Dashboard','member'); nav_link('classes.php','Classes','member');
          nav_link('history.php','My History','member'); nav_link('profile.php','Profile','member'); ?>
  <?php endif; ?>
  <?php if ($u): ?>
    <span class="user-chip"><?= e($u['name']) ?> (<?= e($u['role']) ?>)</span>
    <a class="btn-logout" href="<?= url('logout.php') ?>">Logout</a>
  <?php endif; ?>
  </nav>
</header>
<main class="container">
<?php show_flash(); ?>
