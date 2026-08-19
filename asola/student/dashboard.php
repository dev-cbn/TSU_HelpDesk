<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_student();

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare(
    'SELECT t.*, c.name AS category_name
     FROM tickets t
     JOIN categories c ON c.id = t.category_id
     WHERE t.user_id = ?
     ORDER BY t.created_at DESC'
);
$stmt->execute([$userId]);
$tickets = $stmt->fetchAll();

$counts = ['open' => 0, 'in_progress' => 0, 'resolved' => 0, 'closed' => 0];
foreach ($tickets as $t) { $counts[$t['status']]++; }

$pageTitle = 'My Dashboard';
$assetPath = '../';
require __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h3>Welcome, <?= h($_SESSION['full_name']) ?></h3>
  <a href="submit_ticket.php" class="btn btn-tsu"><i class="bi bi-plus-circle"></i> Submit New Ticket</a>
</div>

<div class="row mb-4 g-3">
  <div class="col-md-3 col-6">
    <div class="card p-3 text-center"><h4><?= $counts['open'] ?></h4><small class="text-muted">Open</small></div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card p-3 text-center"><h4><?= $counts['in_progress'] ?></h4><small class="text-muted">In Progress</small></div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card p-3 text-center"><h4><?= $counts['resolved'] ?></h4><small class="text-muted">Resolved</small></div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card p-3 text-center"><h4><?= $counts['closed'] ?></h4><small class="text-muted">Closed</small></div>
  </div>
</div>

<div class="card p-3">
  <h5 class="mb-3">My Tickets</h5>
  <?php if (empty($tickets)): ?>
    <p class="text-muted">You haven't submitted any tickets yet.</p>
  <?php else: ?>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>Ticket #</th><th>Subject</th><th>Category</th><th>Priority</th><th>Status</th><th>Submitted</th><th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($tickets as $t): ?>
        <tr>
          <td><?= h($t['ticket_code']) ?></td>
          <td><?= h($t['subject']) ?></td>
          <td><?= h($t['category_name']) ?></td>
          <td class="text-capitalize"><?= h($t['priority']) ?></td>
          <td><span class="status-badge status-badge-<?= h($t['status']) ?>"><?= h(str_replace('_',' ',$t['status'])) ?></span></td>
          <td><?= date('d M Y, H:i', strtotime($t['created_at'])) ?></td>
          <td><a href="view_ticket.php?id=<?= (int)$t['id'] ?>" class="btn btn-sm btn-outline-secondary">View</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
