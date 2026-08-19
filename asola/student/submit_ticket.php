<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_student();

$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoryId  = (int)($_POST['category_id'] ?? 0);
    $subject     = trim($_POST['subject'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priority    = $_POST['priority'] ?? 'medium';

    if ($categoryId <= 0 || $subject === '' || $description === '') {
        $error = 'Please fill in category, subject and description.';
    } elseif (!in_array($priority, ['low','medium','high'], true)) {
        $error = 'Invalid priority selected.';
    } else {
        $attachmentName = null;

        // Optional file upload
        if (!empty($_FILES['attachment']['name'])) {
            $allowed = ['jpg','jpeg','png','pdf','docx'];
            $ext = strtolower(pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed, true)) {
                $error = 'Attachment must be jpg, jpeg, png, pdf or docx.';
            } elseif ($_FILES['attachment']['size'] > 5 * 1024 * 1024) {
                $error = 'Attachment must be under 5MB.';
            } else {
                $uploadDir = __DIR__ . '/../uploads/';
                if (!is_dir($uploadDir)) { mkdir($uploadDir, 0755, true); }
                $attachmentName = uniqid('att_') . '.' . $ext;
                move_uploaded_file($_FILES['attachment']['tmp_name'], $uploadDir . $attachmentName);
            }
        }

        if (!$error) {
            $code = generate_ticket_code($pdo);
            $stmt = $pdo->prepare(
                'INSERT INTO tickets (ticket_code, user_id, category_id, subject, description, attachment, priority)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $code, $_SESSION['user_id'], $categoryId, $subject, $description, $attachmentName, $priority
            ]);
            flash('success', "Ticket {$code} submitted successfully. We'll get back to you soon.");
            header('Location: dashboard.php');
            exit;
        }
    }
}

$pageTitle = 'Submit Ticket';
$assetPath = '../';
require __DIR__ . '/../includes/header.php';
?>

<div class="card p-4" style="max-width:700px;margin:auto;">
  <h4 class="mb-3">Submit a New Ticket</h4>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= h($error) ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" novalidate>
    <div class="mb-3">
      <label class="form-label">Category</label>
      <select name="category_id" class="form-select" required>
        <option value="">-- Select a category --</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int)$c['id'] ?>"><?= h($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Priority</label>
      <select name="priority" class="form-select">
        <option value="low">Low</option>
        <option value="medium" selected>Medium</option>
        <option value="high">High</option>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Subject</label>
      <input type="text" name="subject" class="form-control" required maxlength="150" value="<?= h($_POST['subject'] ?? '') ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" rows="5" class="form-control" required><?= h($_POST['description'] ?? '') ?></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Attachment (optional &mdash; jpg, png, pdf, docx, max 5MB)</label>
      <input type="file" name="attachment" class="form-control">
    </div>
    <button type="submit" class="btn btn-tsu">Submit Ticket</button>
    <a href="dashboard.php" class="btn btn-outline-secondary">Cancel</a>
  </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
