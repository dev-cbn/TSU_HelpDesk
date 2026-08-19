<?php
/**
 * Expects (optional) $pageTitle and $assetPath to be set before include.
 * $assetPath = '' if header.php included from root, '../' if from student/ or admin/
 */
$pageTitle  = $pageTitle  ?? 'TSU Help Desk';
$assetPath  = $assetPath  ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h($pageTitle) ?> | TSU Help Desk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="<?= $assetPath ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark tsu-navbar">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= $assetPath ?>index.php">
      <i class="bi bi-mortarboard-fill"></i> TSU Help Desk
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto">
        <?php if (is_logged_in()): ?>
          <?php if (current_user_role() === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= $assetPath ?>admin/dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= $assetPath ?>admin/manage_tickets.php">All Tickets</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= $assetPath ?>admin/categories.php">Categories</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= $assetPath ?>admin/reports.php">Reports</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="<?= $assetPath ?>student/dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= $assetPath ?>student/submit_ticket.php">Submit Ticket</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= $assetPath ?>student/faq.php">FAQs</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="nav-link" href="<?= $assetPath ?>logout.php">Logout (<?= h($_SESSION['full_name'] ?? '') ?>)</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= $assetPath ?>index.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $assetPath ?>register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container py-4">
