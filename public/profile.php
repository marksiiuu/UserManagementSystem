<?php
require_once '../components/pdo.php';
require_once '../components/auth.php';
require_once '../components/layout.php';
requireLogin();

$pdo    = getDB();
$uid    = currentUserId();
$errors = [];
$success = '';

// Always fetch the current user — NEVER allow ID from URL (prevents tampering)
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $uid]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname      = trim($_POST['firstname']      ?? '');
    $lastname       = trim($_POST['lastname']       ?? '');
    $gender         = trim($_POST['gender']         ?? 'other');
    $nationality    = trim($_POST['nationality']    ?? '');
    $contact_number = trim($_POST['contact_number'] ?? '');

    if ($firstname === '') $errors[] = 'First name is required.';
    if ($lastname  === '') $errors[] = 'Last name is required.';
    if (!in_array($gender, ['male','female','other'])) $gender = 'other';

    if (!$errors) {
        $upd = $pdo->prepare('UPDATE users SET firstname=:fn, lastname=:ln, gender=:g, nationality=:n, contact_number=:c WHERE id=:id');
        $upd->execute([':fn'=>$firstname,':ln'=>$lastname,':g'=>$gender,':n'=>$nationality,':c'=>$contact_number,':id'=>$uid]);

        // Update session name
        $_SESSION['firstname'] = $firstname;
        $_SESSION['lastname']  = $lastname;

        // Refresh user data
        $stmt->execute([':id' => $uid]);
        $user = $stmt->fetch();
        $success = 'Profile updated successfully.';
    }
}

$isAdmin = isAdmin();
htmlHead('My Profile');
?>
<div class="d-flex flex-column" style="min-height:100vh">
  <?php topBar(); ?>
  <div class="d-flex flex-grow-1">
    <?php $isAdmin ? adminSidebar('profile') : userSidebar('profile'); ?>
    <div class="main-content p-4 flex-grow-1">

      <div class="mb-4">
        <h5 class="fw-bold mb-0"><i class="bi bi-person-circle me-2 text-primary"></i>My Profile</h5>
        <p class="text-muted small mb-0">View and update your account details</p>
      </div>

      <!-- Profile Card -->
      <div class="card mb-4">
        <div class="card-body d-flex align-items-center gap-3">
          <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center flex-shrink-0"
               style="width:56px;height:56px;font-size:1.2rem;font-weight:700">
            <?= strtoupper(substr($user['firstname'],0,1) . substr($user['lastname'],0,1)) ?>
          </div>
          <div>
            <h6 class="fw-bold mb-0"><?= h($user['firstname'] . ' ' . $user['lastname']) ?></h6>
            <p class="text-muted small mb-1">@<?= h($user['username']) ?> · <?= h($user['email']) ?></p>
            <span class="badge badge-<?= $user['role'] ?> text-white">
              <?= $user['role'] === 'admin' ? '<i class="bi bi-shield-fill me-1"></i>' : '<i class="bi bi-person me-1"></i>' ?>
              <?= $user['role'] ?> (read-only)
            </span>
          </div>
        </div>
      </div>

      <!-- Edit Form -->
      <div class="card mb-4">
        <div class="card-header py-3"><i class="bi bi-pencil me-2"></i>Edit My Details</div>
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
            <div class="row g-3">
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
                <input type="text" class="form-control" name="nationality" value="<?= h($user['nationality'] ?? '') ?>" placeholder="e.g. Filipino">
              </div>
              <div class="col-md-2">
                <label class="form-label small fw-medium">Contact Number</label>
                <input type="text" class="form-control" name="contact_number" value="<?= h($user['contact_number'] ?? '') ?>" placeholder="09xx…">
              </div>
            </div>
            <div class="mt-3">
              <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Changes</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Read-only fields note -->
      <div class="alert alert-info py-2 small d-flex align-items-center gap-2">
        <i class="bi bi-info-circle-fill"></i>
        Username, email, and role are managed by an administrator and cannot be changed here.
      </div>

    </div>
  </div>
</div>
<?php htmlFoot(); ?>
