<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_category'])) {
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        if ($name === '') {
            $error = 'Category name is required.';
        } else {
            try {
                $stmt = $pdo->prepare('INSERT INTO categories (name, description) VALUES (?, ?)');
                $stmt->execute([$name, $desc]);
            } catch (PDOException $e) {
                $error = 'A category with that name already exists.';
            }
        }
    } elseif (isset($_POST['delete_category'])) {
        $id = (int)$_POST['delete_category'];
        // Prevent deleting a category that still has tickets
        $count = $pdo->prepare('SELECT COUNT(*) c FROM tickets WHERE category_id = ?');
        $count->execute([$id]);
        if ($count->fetch()['c'] > 0) {
            $error = 'Cannot delete a category that already has tickets assigned to it.';
        } else {
            $pdo->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
        }
    }
}

$categories = $pdo->query(
    'SELECT c.*, COUNT(t.id) AS ticket_count FROM categories c
     LEFT JOIN tickets t ON t.category_id = c.id
     GROUP BY c.id ORDER BY c.name'
)->fetchAll();

$pageTitle = 'Manage Categories';
$assetPath = '../';
require __DIR__ . '/../includes/header.php';
?>

<h4 class="mb-3">Ticket Categories</h4>

<?php if ($error): ?>
  <div class="alert alert-danger"><?= h($error) ?></div>
<?php endif; ?>

<div class="row g-3">
  <div class="col-md-5">
    <div class="card p-3">
      <h6>Add Category</h6>
      <form method="post">
        <div class="mb-2">
          <input type="text" name="name" class="form-control" placeholder="Category name" required>
        </div>
        <div class="mb-2">
          <input type="text" name="description" class="form-control" placeholder="Short description">
        </div>
        <button type="submit" name="add_category" value="1" class="btn btn-tsu w-100">Add</button>
      </form>
    </div>
  </div>
  <div class="col-md-7">
    <div class="card p-3">
      <table class="table">
        <thead><tr><th>Name</th><th>Description</th><th>Tickets</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($categories as $c): ?>
          <tr>
            <td><?= h($c['name']) ?></td>
            <td><?= h($c['description']) ?></td>
            <td><?= (int)$c['ticket_count'] ?></td>
            <td>
              <form method="post" onsubmit="return confirm('Delete this category?');">
                <button type="submit" name="delete_category" value="<?= (int)$c['id'] ?>" class="btn btn-sm btn-outline-danger">Delete</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
