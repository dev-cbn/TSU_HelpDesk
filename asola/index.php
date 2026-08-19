<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

// If already logged in, redirect straight to the right dashboard.
if (is_logged_in()) {
    header('Location: ' . (current_user_role() === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php'));
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please enter both email and password.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] === 'disabled') {
                $error = 'Your account has been disabled. Please contact the ICT Directorate.';
            } else {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role']      = $user['role'];
                header('Location: ' . ($user['role'] === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php'));
                exit;
            }
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

$pageTitle = 'Login';
$assetPath = '';
require __DIR__ . '/includes/header.php';
?>

<div class="hero mb-4 text-center">
  <h1 class="fw-bold"><i class="bi bi-headset"></i> TSU Campus Help Desk</h1>
  <p class="lead mb-0">One platform to report, track and resolve your campus issues &mdash; IT, hostel, academics, finance and more.</p>
</div>

<div class="card auth-card p-4">
  <h4 class="mb-3 text-center">Login to your account</h4>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= h($error) ?></div>
  <?php endif; ?>
  <?php if ($msg = flash('success')): ?>
    <div class="alert alert-success"><?= h($msg) ?></div>
  <?php endif; ?>

  <form method="post" novalidate>
    <div class="mb-3">
      <label class="form-label">Email address</label>
      <input type="email" name="email" class="form-control" required autofocus>
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-tsu w-100">Login</button>
  </form>

  <p class="text-center mt-3 mb-0">
    Don't have an account? <a href="register.php">Register here</a>
  </p>
  <p class="text-center text-muted mt-2" style="font-size:0.85rem;">
    Admin demo login: admin@tsu.edu.ng / Admin@123
  </p>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
