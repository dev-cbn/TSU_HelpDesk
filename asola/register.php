<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header('Location: ' . (current_user_role() === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php'));
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $id_number = trim($_POST['id_number'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $department= trim($_POST['department'] ?? '');
    $role      = $_POST['role'] ?? 'student';
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    if ($full_name === '' || $email === '' || $password === '') {
        $error = 'Full name, email and password are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (!in_array($role, ['student', 'staff'], true)) {
        $error = 'Invalid role selected.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (full_name, email, password, id_number, phone, department, role)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$full_name, $email, $hash, $id_number, $phone, $department, $role]);
            flash('success', 'Registration successful! You can now log in.');
            header('Location: index.php');
            exit;
        }
    }
}

$pageTitle = 'Register';
$assetPath = '';
require __DIR__ . '/includes/header.php';
?>

<div class="card auth-card p-4">
  <h4 class="mb-3 text-center">Create your account</h4>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= h($error) ?></div>
  <?php endif; ?>

  <form method="post" novalidate>
    <div class="mb-3">
      <label class="form-label">Full Name</label>
      <input type="text" name="full_name" class="form-control" value="<?= h($_POST['full_name'] ?? '') ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email address</label>
      <input type="email" name="email" class="form-control" value="<?= h($_POST['email'] ?? '') ?>" required>
    </div>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">I am a</label>
        <select name="role" class="form-select">
          <option value="student">Student</option>
          <option value="staff">Staff</option>
        </select>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Matric No. / Staff ID</label>
        <input type="text" name="id_number" class="form-control" value="<?= h($_POST['id_number'] ?? '') ?>">
      </div>
    </div>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">Phone Number</label>
        <input type="text" name="phone" class="form-control" value="<?= h($_POST['phone'] ?? '') ?>">
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Department</label>
        <input type="text" name="department" class="form-control" value="<?= h($_POST['department'] ?? '') ?>">
      </div>
    </div>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="confirm_password" class="form-control" required>
      </div>
    </div>
    <button type="submit" class="btn btn-tsu w-100">Register</button>
  </form>

  <p class="text-center mt-3 mb-0">
    Already have an account? <a href="index.php">Login here</a>
  </p>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
