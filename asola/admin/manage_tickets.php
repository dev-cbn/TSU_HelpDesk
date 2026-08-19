<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();

$where  = [];
$params = [];

if (!empty($_GET['status'])) {
    $where[] = 't.status = ?';
    $params[] = $_GET['status'];
}
if (!empty($_GET['category_id'])) {
    $where[] = 't.category_id = ?';
    $params[] = $_GET['category_id'];
}
if (!empty($_GET['q'])) {
    $where[] = '(t.subject LIKE ? OR t.ticket_code LIKE ? OR u.full_name LIKE ?)';
    $like = '%' . $_GET['q'] . '%';
    $params[] = $like; $params[] = $like; $params[] = $like;
}

$sql = "SELECT t.*, u.full_name, c.name AS category_name
        FROM tickets t
        JOIN users u ON u.id = t.user_id
        JOIN categories c ON c.id = t.category_id";
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY t.created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tickets = $stmt->fetchAll();

$pageTitle = 'Manage Tickets';
$assetPath = '../';
require __DIR__ . '/../includes/header.php';
?>

<h4 class="mb-3">All Tickets</h4>

<form method="get" class="row g-2 mb-3">
  <div class="col-md-3">
    <input type="text" name="q" class="form-control" placeholder="Search subject, ticket #, name" value="<?= h($_GET['q'] ?? '') ?>">
  </div>
  <div class="col-md-3">
    <select name="status" class="form-select">
      <option value="">All Statuses</option>
      <?php foreach (['open','in_progress','resolved','closed'] as $s): ?>
        <option value="<?= $s ?>" <?= ($_GET['status'] ?? '') === $s ? 'selected' : '' ?>><?= ucfirst(str_replace('_',' ',$s)) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3">
    <select name="category_id" class="form-select">
      <option value="">All Categories</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= (($_GET['category_id'] ?? '') == $c['id']) ? 'selected' : '' ?>><?= h($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3">
    <button type="submit" class="btn btn-tsu w-100">Filter</button>
  </div>
</form>

<div class="card p-3">
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr><th>Ticket #</th><th>User</th><th>Category</th><th>Priority</th><th>Status</th><th>Submitted</th><th></th></tr>
      </thead>
      <tbody>
        <?php foreach ($tickets as $t): ?>
        <tr>
          <td><?= h($t['ticket_code']) ?></td>
          <td><?= h($t['full_name']) ?></td>
          <td><?= h($t['category_name']) ?></td>
          <td class="text-capitalize"><?= h($t['priority']) ?></td>
          <td><span class="status-badge status-badge-<?= h($t['status']) ?>"><?= h(str_replace('_',' ',$t['status'])) ?></span></td>
          <td><?= date('d M Y, H:i', strtotime($t['created_at'])) ?></td>
          <td><a href="view_ticket.php?id=<?= (int)$t['id'] ?>" class="btn btn-sm btn-outline-secondary">Manage</a></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($tickets)): ?>
          <tr><td colspan="7" class="text-center text-muted">No tickets match your filter.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
