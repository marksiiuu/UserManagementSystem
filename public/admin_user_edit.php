<?php
require_once '../components/pdo.php';
require_once '../components/auth.php';
require_once '../components/layout.php';
requireAdmin();

$pdo = getDB();
$id  = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: admin_users.php?err=' . urlencode('Invalid user ID.'));
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: admin_users.php?err=' . urlencode('User not found.'));
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'username'       => trim($_POST['username']       ?? ''),
        'email'          => trim($_POST['email']           ?? ''),
        'firstname'      => trim($_POST['firstname']       ?? ''),
        'lastname'       => trim($_POST['lastname']        ?? ''),
        'gender'         => trim($_POST['gender']          ?? 'other'),
        'nationality'    => trim($_POST['nationality']     ?? ''),
        'contact_number' => trim($_POST['contact_number']  ?? ''),
        'role'           => trim($_POST['role']            ?? 'user'),
    ];

    if ($data['username'] === '')  $errors[] = 'Username is required.';
    if ($data['email'] === '')     $errors[] = 'Email is required.';
    elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format.';
    if ($data['firstname'] === '') $errors[] = 'First name is required.';
    if ($data['lastname'] === '')  $errors[] = 'Last name is required.';
    if (!in_array($data['role'],   ['admin','user']))          $data['role']   = 'user';
    if (!in_array($data['gender'], ['male','female','other'])) $data['gender'] = 'other';

    if (!$errors) {
        $chk = $pdo->prepare('SELECT id FROM users WHERE (username=:u OR email=:e) AND id != :id LIMIT 1');
        $chk->execute([':u'=>$data['username'],':e'=>$data['email'],':id'=>$id]);
        if ($chk->fetch()) $errors[] = 'Username or email already used by another account.';
    }

    // Optional password reset
    $new_pass = trim($_POST['new_password'] ?? '');
    if ($new_pass !== '' && strlen($new_pass) < 8) {
        $errors[] = 'New password must be at least 8 characters.';
    }

    if (!$errors) {
        $upd = $pdo->prepare('UPDATE users SET username=:u,email=:e,role=:r,firstname=:fn,lastname=:ln,gender=:g,nationality=:n,contact_number=:c WHERE id=:id');
        $upd->execute([':u'=>$data['username'],':e'=>$data['email'],':r'=>$data['role'],':fn'=>$data['firstname'],':ln'=>$data['lastname'],':g'=>$data['gender'],':n'=>$data['nationality'],':c'=>$data['contact_number'],':id'=>$id]);

        if ($new_pass !== '') {
            $hash = password_hash($new_pass, PASSWORD_BCRYPT);
            $pdo->prepare('UPDATE users SET password_hash=:p WHERE id=:id')->execute([':p'=>$hash,':id'=>$id]);
        }

        header('Location: admin_users.php?msg=' . urlencode('User ' . $data['username'] . ' updated successfully.'));
        exit;
    }

    // Re-populate with submitted data on error
    $user = array_merge($user, $data);
}

htmlHead('Edit User');
?>
<div class="d-flex flex-column" style="min-height:100vh">
  <?php topBar(); ?>
  <div class="d-flex flex-grow-1">
    <?php adminSidebar(''); ?>
    <div class="main-content p-4 flex-grow-1">

      <div class="mb-4">
        <a href="admin_users.php" class="text-decoration-none text-muted small">
          <i class="bi bi-arrow-left me-1"></i>Back to Users
        </a>
        <h5 class="fw-bold mt-2 mb-0"><i class="bi bi-pencil me-2 text-primary"></i>Edit User: <?= h($user['username']) ?></h5>
      </div>

      <?php if ($errors): ?>
        <div class="alert alert-danger py-2 small">
          <i class="bi bi-exclamation-triangle me-1"></i><strong>Please fix the following:</strong>
          <ul class="mb-0 mt-1 ps-3">
            <?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <div class="card">
        <div class="card-header py-3 d-flex align-items-center gap-2">
          <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width:36px;height:36px;font-size:.85rem;font-weight:600">
            <?= strtoupper(substr($user['firstname'],0,1) . substr($user['lastname'],0,1)) ?>
          </div>
          <span>ID #<?= $user['id'] ?> — <?= h($user['firstname'] . ' ' . $user['lastname']) ?></span>
        </div>
        <div class="card-body">
          <form method="POST">
            <h6 class="text-muted small fw-semibold text-uppercase mb-3">Account Info</h6>
            <div class="row g-3 mb-4">
              <div class="col-md-4">
                <label class="form-label small fw-medium">Username <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="username" value="<?= h($user['username']) ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-medium">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control" name="email" value="<?= h($user['email']) ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-medium">Role <span class="text-danger">*</span></label>
                <select class="form-select" name="role">
                  <option value="user"  <?= $user['role']==='user' ?'selected':'' ?>>User</option>
                  <option value="admin" <?= $user['role']==='admin'?'selected':'' ?>>Admin</option>
                </select>
              </div>
            </div>

            <hr class="my-4">
            <h6 class="text-muted small fw-semibold text-uppercase mb-3">Personal Info</h6>
            <div class="row g-3 mb-4">
              <div class="col-md-3">
                <label class="form-label small fw-medium">First Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="firstname" value="<?= h($user['firstname']) ?>">
              </div>
              <div class="col-md-3">
                <label class="form-label small fw-medium">Last Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="lastname" value="<?= h($user['lastname']) ?>">
              </div>
              <div class="col-md-2">
                <label class="form-label small fw-medium">Gender</label>
                <select class="form-select" name="gender">
                  <option value="other"  <?= $user['gender']==='other' ?'selected':'' ?>>Other</option>
                  <option value="male"   <?= $user['gender']==='male'  ?'selected':'' ?>>Male</option>
                  <option value="female" <?= $user['gender']==='female'?'selected':'' ?>>Female</option>
                </select>
              </div>
              <div class="col-md-2">
                <label class="form-label small fw-medium">Nationality</label>
                <input type="text" class="form-control" name="nationality" value="<?= h($user['nationality'] ?? '') ?>">
              </div>
              <div class="col-md-2">
                <label class="form-label small fw-medium">Contact</label>
                <input type="text" class="form-control" name="contact_number" value="<?= h($user['contact_number'] ?? '') ?>">
              </div>
            </div>

            <hr class="my-4">
            <h6 class="text-muted small fw-semibold text-uppercase mb-1">Reset Password <span class="badge bg-secondary fw-normal">Optional</span></h6>
            <p class="text-muted small mb-3">Leave blank to keep the current password.</p>
            <div class="col-md-4">
              <label class="form-label small fw-medium">New Password</label>
              <input type="password" class="form-control" name="new_password" placeholder="Min. 8 characters">
            </div>

            <div class="d-flex gap-2 mt-4">
              <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Changes</button>
              <a href="admin_users.php" class="btn btn-outline-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>
<?php htmlFoot(); ?>
