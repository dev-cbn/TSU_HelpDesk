<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$totalTickets = $pdo->query('SELECT COUNT(*) c FROM tickets')->fetch()['c'];
$statusCounts = $pdo->query(
    "SELECT status, COUNT(*) c FROM tickets GROUP BY status"
)->fetchAll(PDO::FETCH_KEY_PAIR);
$statusCounts += ['open' => 0, 'in_progress' => 0, 'resolved' => 0, 'closed' => 0];

$byCategory = $pdo->query(
    "SELECT c.name, COUNT(t.id) c FROM categories c
     LEFT JOIN tickets t ON t.category_id = c.id
     GROUP BY c.id ORDER BY c DESC"
)->fetchAll();

$recentTickets = $pdo->query(
    "SELECT t.*, u.full_name, c.name AS category_name
     FROM tickets t
     JOIN users u ON u.id = t.user_id
     JOIN categories c ON c.id = t.category_id
     ORDER BY t.created_at DESC LIMIT 8"
)->fetchAll();

$totalUsers = $pdo->query("SELECT COUNT(*) c FROM users WHERE role != 'admin'")->fetch()['c'];

$pageTitle = 'Admin Dashboard';
$assetPath = '../';
require __DIR__ . '/../includes/header.php';
?>

<h3 class="mb-4">Admin Dashboard</h3>

<div class="row g-3 mb-4">
  <div class="col-md-3 col-6">
    <div class="card p-3 text-center"><h4><?= $totalTickets ?></h4><small class="text-muted">Total Tickets</small></div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card p-3 text-center"><h4><?= $statusCounts['open'] ?></h4><small class="text-muted">Open</small></div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card p-3 text-center"><h4><?= $statusCounts['resolved'] ?></h4><small class="text-muted">Resolved</small></div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card p-3 text-center"><h4><?= $totalUsers ?></h4><small class="text-muted">Registered Users</small></div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-6">
    <div class="card p-3">
      <h6>Tickets by Status</h6>
      <ul class="list-group list-group-flush">
        <li class="list-group-item d-flex justify-content-between">Open <span class="badge bg-danger"><?= $statusCounts['open'] ?></span></li>
        <li class="list-group-item d-flex justify-content-between">In Progress <span class="badge bg-warning text-dark"><?= $statusCounts['in_progress'] ?></span></li>
        <li class="list-group-item d-flex justify-content-between">Resolved <span class="badge bg-success"><?= $statusCounts['resolved'] ?></span></li>
        <li class="list-group-item d-flex justify-content-between">Closed <span class="badge bg-secondary"><?= $statusCounts['closed'] ?></span></li>
      </ul>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card p-3">
      <h6>Tickets by Category</h6>
      <ul class="list-group list-group-flush">
        <?php foreach ($byCategory as $c): ?>
          <li class="list-group-item d-flex justify-content-between"><?= h($c['name']) ?> <span class="badge bg-secondary"><?= $c['c'] ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>

<div class="card p-3">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h6 class="mb-0">Recent Tickets</h6>
    <a href="manage_tickets.php" class="btn btn-sm btn-outline-secondary">View All</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead><tr><th>Ticket #</th><th>User</th><th>Category</th><th>Status</th><th>Submitted</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($recentTickets as $t): ?>
        <tr>
          <td><?= h($t['ticket_code']) ?></td>
          <td><?= h($t['full_name']) ?></td>
          <td><?= h($t['category_name']) ?></td>
          <td><span class="status-badge status-badge-<?= h($t['status']) ?>"><?= h(str_replace('_',' ',$t['status'])) ?></span></td>
          <td><?= date('d M Y, H:i', strtotime($t['created_at'])) ?></td>
          <td><a href="view_ticket.php?id=<?= (int)$t['id'] ?>" class="btn btn-sm btn-outline-secondary">View</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
