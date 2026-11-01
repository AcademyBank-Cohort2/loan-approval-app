<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> · Academy Bank Loans</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <div class="brand">Academy Bank <span>Personal Loans</span></div>
  <?php if ($user): ?>
  <nav>
    <a href="dashboard.php">Applications</a>
    <?php if (in_array($user['role'], ['officer', 'approver'], true)): ?><a href="new.php">New application</a><?php endif; ?>
    <a href="search.php">Search</a>
    <a href="report.php">Daily report</a>
    <?php if ($user['role'] === 'admin'): ?><a href="audit.php">Audit log</a><?php endif; ?>
  </nav>
  <div class="who"><?= e($user['full_name']) ?> · <?= e(ucfirst($user['role'])) ?> · <?= e($user['branch']) ?> · <a href="logout.php">Log out</a></div>
  <?php endif; ?>
</header>
<main>
<div class="training-banner">Training system · fictional data only · never enter real customer information</div>
<?php if ($message = flash()): ?><div class="flash"><?= e($message) ?></div><?php endif; ?>
<h1><?= e($title) ?></h1>
