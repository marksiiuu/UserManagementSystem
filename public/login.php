<?php
require_once '../components/pdo.php';
require_once '../components/auth.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin_users.php' : 'profile.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        $pdo  = getDB();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :v OR email = :e LIMIT 1');
        $stmt->execute([':v' => $login, ':e' => $login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['role']      = $user['role'];
            $_SESSION['firstname'] = $user['firstname'];
            $_SESSION['lastname']  = $user['lastname'];
            $_SESSION['username']  = $user['username'];
            header('Location: ' . ($user['role'] === 'admin' ? 'admin_users.php' : 'profile.php'));
            exit;
        } else {
            $error = 'Invalid username/email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — Viernes UMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
  body { background-color: #f4f6f9; }
  .login-card { border: none; box-shadow: 0 4px 20px rgba(0,0,0,.1); border-radius: 12px; }
  .brand-icon { width: 56px; height: 56px; background: #0d6efd; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; }
</style>
</head>
<body>
<div class="container d-flex align-items-center justify-content-center min-vh-100">
  <div style="width:100%;max-width:400px">
    <div class="text-center mb-4">
      <div class="brand-icon"><i class="bi bi-people-fill text-white fs-4"></i></div>
      <h5 class="fw-bold mb-0">Viernes UMS</h5>
      <p class="text-muted small">User Management System</p>
    </div>

    <div class="card login-card p-4">
      <h6 class="fw-semibold mb-3">Sign In to your account</h6>

      <?php if ($error): ?>
        <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label small fw-medium">Username or Email</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" class="form-control" name="login"
              value="<?= htmlspecialchars($_POST['login'] ?? '') ?>"
              placeholder="Enter username or email" autofocus autocomplete="username">
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label small fw-medium">Password</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control" name="password"
              placeholder="Enter password" autocomplete="current-password">
          </div>
        </div>
        <button type="submit" class="btn btn-primary w-100">
          <i class="bi bi-box-arrow-in-right me-1"></i>Sign In
        </button>
      </form>
    </div>

    <div class="card mt-3 p-3">
      <p class="small text-muted mb-2 fw-semibold"><i class="bi bi-info-circle me-1"></i>Test Credentials</p>
      <table class="table table-sm table-borderless mb-0 small">
        <tr><td class="text-muted">Admin:</td><td><code>mcruz_admin</code></td><td><code>password</code></td></tr>
        <tr><td class="text-muted">User:</td><td><code>aramos</code></td><td><code>password</code></td></tr>
      </table>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
