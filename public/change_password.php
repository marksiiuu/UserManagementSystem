<?php
require_once '../components/pdo.php';
require_once '../components/auth.php';
require_once '../components/layout.php';
requireLogin();

$pdo     = getDB();
$uid     = currentUserId();
$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current  = $_POST['current_password']  ?? '';
    $new      = $_POST['new_password']      ?? '';
    $confirm  = $_POST['confirm_password']  ?? '';

    if ($current === '')  $errors[] = 'Current password is required.';
    if ($new === '')      $errors[] = 'New password is required.';
    elseif (strlen($new) < 8) $errors[] = 'New password must be at least 8 characters.';
    elseif ($new !== $confirm) $errors[] = 'New passwords do not match.';

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $uid]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($current, $row['password_hash'])) {
            $errors[] = 'Current password is incorrect.';
        } elseif ($current === $new) {
            $errors[] = 'New password must be different from the current password.';
        }
    }

    if (!$errors) {
        $hash = password_hash($new, PASSWORD_BCRYPT);
        $pdo->prepare('UPDATE users SET password_hash = :p WHERE id = :id')
            ->execute([':p' => $hash, ':id' => $uid]);
        $success = 'Password changed successfully.';
    }
}

$isAdmin = isAdmin();
htmlHead('Change Password');
?>
<div class="d-flex flex-column" style="min-height:100vh">
  <?php topBar(); ?>
  <div class="d-flex flex-grow-1">
    <?php $isAdmin ? adminSidebar('') : userSidebar('change_password'); ?>
    <div class="main-content p-4 flex-grow-1">

      <div class="mb-4">
        <a href="profile.php" class="text-decoration-none text-muted small">
          <i class="bi bi-arrow-left me-1"></i>Back to Profile
        </a>
        <h5 class="fw-bold mt-2 mb-0"><i class="bi bi-shield-lock me-2 text-primary"></i>Change Password</h5>
        <p class="text-muted small mb-0">Update your account password</p>
      </div>

      <div class="row">
        <div class="col-md-5">
          <div class="card">
            <div class="card-header py-3">Update Password</div>
            <div class="card-body">

              <?php if ($success): ?>
                <div class="alert alert-success py-2 small alert-dismissible fade show">
                  <i class="bi bi-check-circle me-1"></i><?= h($success) ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
              <?php endif; ?>
              <?php if ($errors): ?>
                <div class="alert alert-danger py-2 small">
                  <ul class="mb-0 ps-3"><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul>
                </div>
              <?php endif; ?>

              <form method="POST">
                <div class="mb-3">
                  <label class="form-label small fw-medium">Current Password <span class="text-danger">*</span></label>
                  <input type="password" class="form-control" name="current_password" placeholder="Enter your current password">
                </div>
                <div class="mb-3">
                  <label class="form-label small fw-medium">New Password <span class="text-danger">*</span></label>
                  <input type="password" class="form-control" name="new_password" placeholder="Min. 8 characters">
                </div>
                <div class="mb-4">
                  <label class="form-label small fw-medium">Confirm New Password <span class="text-danger">*</span></label>
                  <input type="password" class="form-control" name="confirm_password" placeholder="Repeat new password">
                </div>
                <button type="submit" class="btn btn-primary w-100">
                  <i class="bi bi-shield-check me-1"></i>Update Password
                </button>
              </form>

            </div>
          </div>

          <div class="card mt-3">
            <div class="card-body py-3">
              <p class="small fw-semibold mb-2"><i class="bi bi-lightbulb text-warning me-1"></i>Password Tips</p>
              <ul class="small text-muted mb-0 ps-3">
                <li>At least 8 characters long</li>
                <li>Mix of letters, numbers and symbols</li>
                <li>Avoid using your name or username</li>
              </ul>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>
<?php htmlFoot(); ?>
