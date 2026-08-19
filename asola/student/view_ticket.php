<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_student();

$ticketId = (int)($_GET['id'] ?? 0);
$userId   = $_SESSION['user_id'];

$stmt = $pdo->prepare(
    'SELECT t.*, c.name AS category_name
     FROM tickets t JOIN categories c ON c.id = t.category_id
     WHERE t.id = ? AND t.user_id = ?'
);
$stmt->execute([$ticketId, $userId]);
$ticket = $stmt->fetch();

if (!$ticket) {
    die('Ticket not found or you do not have permission to view it.');
}

// Handle new reply from the student
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['message'])) {
    $stmt = $pdo->prepare('INSERT INTO ticket_replies (ticket_id, user_id, message) VALUES (?, ?, ?)');
    $stmt->execute([$ticketId, $userId, trim($_POST['message'])]);

    // Reopen ticket if it was resolved/closed and student is still following up
    if (in_array($ticket['status'], ['resolved', 'closed'], true)) {
        $pdo->prepare("UPDATE tickets SET status = 'open' WHERE id = ?")->execute([$ticketId]);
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

$pageTitle = 'Ticket ' . $ticket['ticket_code'];
$assetPath = '../';
require __DIR__ . '/../includes/header.php';
?>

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
  <?php if (empty($replies)): ?>
    <p class="text-muted">No replies yet.</p>
  <?php endif; ?>
  <?php foreach ($replies as $r): ?>
    <div class="mb-3 p-3 rounded <?= $r['role'] === 'admin' ? 'bg-light border-start border-4 border-success' : 'bg-white border' ?>">
      <strong><?= h($r['full_name']) ?></strong>
      <span class="badge <?= $r['role'] === 'admin' ? 'bg-success' : 'bg-secondary' ?>"><?= h($r['role']) ?></span>
      <small class="text-muted float-end"><?= date('d M Y, H:i', strtotime($r['created_at'])) ?></small>
      <p class="mb-0 mt-2"><?= nl2br(h($r['message'])) ?></p>
    </div>
  <?php endforeach; ?>

  <?php if ($ticket['status'] !== 'closed'): ?>
  <form method="post" class="mt-3">
    <div class="mb-2">
      <textarea name="message" class="form-control" rows="3" placeholder="Type a follow-up message..." required></textarea>
    </div>
    <button type="submit" class="btn btn-tsu">Send Reply</button>
  </form>
  <?php else: ?>
    <p class="text-muted mt-3"><i class="bi bi-lock-fill"></i> This ticket is closed. Submit a new ticket if you need further help.</p>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
