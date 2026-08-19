<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$ticketId = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    'SELECT t.*, u.full_name, u.email, u.phone, u.department, u.id_number, c.name AS category_name
     FROM tickets t
     JOIN users u ON u.id = t.user_id
     JOIN categories c ON c.id = t.category_id
     WHERE t.id = ?'
);
$stmt->execute([$ticketId]);
$ticket = $stmt->fetch();

if (!$ticket) {
    die('Ticket not found.');
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $newStatus = $_POST['status'];
    if (in_array($newStatus, ['open','in_progress','resolved','closed'], true)) {
        $resolvedAt = in_array($newStatus, ['resolved','closed'], true) ? date('Y-m-d H:i:s') : null;
        $stmt = $pdo->prepare('UPDATE tickets SET status = ?, resolved_at = ? WHERE id = ?');
        $stmt->execute([$newStatus, $resolvedAt, $ticketId]);
        header('Location: view_ticket.php?id=' . $ticketId);
        exit;
    }
}

// Handle admin reply
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['message'])) {
    $stmt = $pdo->prepare('INSERT INTO ticket_replies (ticket_id, user_id, message) VALUES (?, ?, ?)');
    $stmt->execute([$ticketId, $_SESSION['user_id'], trim($_POST['message'])]);

    // Auto move to in_progress if it was still open
    if ($ticket['status'] === 'open') {
        $pdo->prepare("UPDATE tickets SET status = 'in_progress', assigned_to = ? WHERE id = ?")
            ->execute([$_SESSION['user_id'], $ticketId]);
    }
    header('Location: view_ticket.php?id=' . $ticketId);
    exit;
}

$replies = $pdo->prepare(
    'SELECT r.*, u.full_name, u.role FROM ticket_replies r
     JOIN users u ON u.id = r.user_id
     WHERE r.ticket_id = ? ORDER BY r.created_at ASC'
);
$replies->execute([$ticketId]);
$replies = $replies->fetchAll();

$pageTitle = 'Manage Ticket ' . $ticket['ticket_code'];
$assetPath = '../';
require __DIR__ . '/../includes/header.php';
?>

<div class="row g-3">
  <div class="col-md-8">
    <div class="card p-4 mb-3">
      <div class="d-flex justify-content-between align-items-start flex-wrap">
        <div>
          <h4><?= h($ticket['subject']) ?></h4>
          <p class="text-muted mb-1">Ticket #: <?= h($ticket['ticket_code']) ?> &nbsp;|&nbsp; Category: <?= h($ticket['category_name']) ?></p>
          <p class="text-muted">Submitted: <?= date('d M Y, H:i', strtotime($ticket['created_at'])) ?></p>
        </div>
        <span class="status-badge status-badge-<?= h($ticket['status']) ?> fs-6"><?= h(str_replace('_',' ',$ticket['status'])) ?></span>
      </div>
      <hr>
      <p><?= nl2br(h($ticket['description'])) ?></p>
      <?php if ($ticket['attachment']): ?>
        <a href="../uploads/<?= h($ticket['attachment']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
          <i class="bi bi-paperclip"></i> View Attachment
        </a>
      <?php endif; ?>
    </div>

    <div class="card p-4">
      <h5 class="mb-3">Conversation</h5>
      <?php foreach ($replies as $r): ?>
        <div class="mb-3 p-3 rounded <?= $r['role'] === 'admin' ? 'bg-light border-start border-4 border-success' : 'bg-white border' ?>">
          <strong><?= h($r['full_name']) ?></strong>
          <span class="badge <?= $r['role'] === 'admin' ? 'bg-success' : 'bg-secondary' ?>"><?= h($r['role']) ?></span>
          <small class="text-muted float-end"><?= date('d M Y, H:i', strtotime($r['created_at'])) ?></small>
          <p class="mb-0 mt-2"><?= nl2br(h($r['message'])) ?></p>
        </div>
      <?php endforeach; ?>

      <form method="post" class="mt-3">
        <div class="mb-2">
          <textarea name="message" class="form-control" rows="3" placeholder="Respond to the student/staff..." required></textarea>
        </div>
        <button type="submit" class="btn btn-tsu">Send Response</button>
      </form>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card p-3 mb-3">
      <h6>Submitted By</h6>
      <p class="mb-1"><strong><?= h($ticket['full_name']) ?></strong></p>
      <p class="mb-1 text-muted"><?= h($ticket['email']) ?></p>
      <p class="mb-1 text-muted">ID: <?= h($ticket['id_number'] ?? 'N/A') ?></p>
      <p class="mb-1 text-muted">Phone: <?= h($ticket['phone'] ?? 'N/A') ?></p>
      <p class="mb-0 text-muted">Dept: <?= h($ticket['department'] ?? 'N/A') ?></p>
    </div>

    <div class="card p-3">
      <h6>Update Status</h6>
      <form method="post">
        <select name="status" class="form-select mb-2">
          <?php foreach (['open','in_progress','resolved','closed'] as $s): ?>
            <option value="<?= $s ?>" <?= $ticket['status'] === $s ? 'selected' : '' ?>><?= ucfirst(str_replace('_',' ',$s)) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" name="update_status" value="1" class="btn btn-tsu w-100">Update Status</button>
      </form>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
