<?php
require_once '../components/pdo.php';
require_once '../components/auth.php';
require_once '../components/layout.php';
requireAdmin();

$pdo    = getDB();
$errors = [];
$data   = ['username'=>'','email'=>'','firstname'=>'','lastname'=>'','gender'=>'other','nationality'=>'','contact_number'=>'','role'=>'user'];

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
    $password         = $_POST['password']         ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if ($data['username'] === '')  $errors[] = 'Username is required.';
    if ($data['email'] === '')     $errors[] = 'Email is required.';
    elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format.';
    if ($data['firstname'] === '') $errors[] = 'First name is required.';
    if ($data['lastname'] === '')  $errors[] = 'Last name is required.';
    if ($password === '')          $errors[] = 'Password is required.';
    elseif (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    elseif ($password !== $password_confirm) $errors[] = 'Passwords do not match.';

    if (!in_array($data['role'],   ['admin','user']))          $data['role']   = 'user';
    if (!in_array($data['gender'], ['male','female','other'])) $data['gender'] = 'other';

    if (!$errors) {
        $chk = $pdo->prepare('SELECT id FROM users WHERE username=:u OR email=:e LIMIT 1');
        $chk->execute([':u'=>$data['username'], ':e'=>$data['email']]);
        if ($chk->fetch()) $errors[] = 'Username or email already exists.';
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $ins  = $pdo->prepare('INSERT INTO users (username,email,password_hash,role,firstname,lastname,gender,nationality,contact_number) VALUES (:u,:e,:p,:r,:fn,:ln,:g,:n,:c)');
        $ins->execute([':u'=>$data['username'],':e'=>$data['email'],':p'=>$hash,':r'=>$data['role'],':fn'=>$data['firstname'],':ln'=>$data['lastname'],':g'=>$data['gender'],':n'=>$data['nationality'],':c'=>$data['contact_number']]);
        header('Location: admin_users.php?msg=' . urlencode('User ' . $data['username'] . ' created successfully.'));
        exit;
    }
}

htmlHead('Add User');
?>
<div class="d-flex flex-column" style="min-height:100vh">
  <?php topBar(); ?>
  <div class="d-flex flex-grow-1">
    <?php adminSidebar('admin_user_create'); ?>
    <div class="main-content p-4 flex-grow-1">

      <div class="mb-4">
        <a href="admin_users.php" class="text-decoration-none text-muted small">
          <i class="bi bi-arrow-left me-1"></i>Back to Users
        </a>
        <h5 class="fw-bold mt-2 mb-0"><i class="bi bi-person-plus me-2 text-primary"></i>Add New User</h5>
      </div>

      <?php if ($errors): ?>
        <div class="alert alert-danger py-2 small">
          <i class="bi bi-exclamation-triangle me-1"></i>
          <strong>Please fix the following:</strong>
          <ul class="mb-0 mt-1 ps-3">
            <?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <div class="card">
        <div class="card-header py-3">New User Details</div>
        <div class="card-body">
          <form method="POST">
            <h6 class="text-muted small fw-semibold text-uppercase mb-3">Account Info</h6>
            <div class="row g-3 mb-4">
              <div class="col-md-4">
                <label class="form-label small fw-medium">Username <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="username" value="<?= h($data['username']) ?>" placeholder="e.g. jdoe">
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-medium">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control" name="email" value="<?= h($data['email']) ?>" placeholder="user@example.com">
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-medium">Role <span class="text-danger">*</span></label>
                <select class="form-select" name="role">
                  <option value="user"  <?= $data['role']==='user' ?'selected':'' ?>>User</option>
                  <option value="admin" <?= $data['role']==='admin'?'selected':'' ?>>Admin</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-medium">Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control" name="password" placeholder="Min. 8 characters">
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-medium">Confirm Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control" name="password_confirm" placeholder="Repeat password">
              </div>
            </div>

            <hr class="my-4">
            <h6 class="text-muted small fw-semibold text-uppercase mb-3">Personal Info</h6>
            <div class="row g-3">
              <div class="col-md-3">
                <label class="form-label small fw-medium">First Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="firstname" value="<?= h($data['firstname']) ?>">
              </div>
              <div class="col-md-3">
                <label class="form-label small fw-medium">Last Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="lastname" value="<?= h($data['lastname']) ?>">
              </div>
              <div class="col-md-2">
                <label class="form-label small fw-medium">Gender</label>
                <select class="form-select" name="gender">
                  <option value="other"  <?= $data['gender']==='other' ?'selected':'' ?>>Other</option>
                  <option value="male"   <?= $data['gender']==='male'  ?'selected':'' ?>>Male</option>
                  <option value="female" <?= $data['gender']==='female'?'selected':'' ?>>Female</option>
                </select>
              </div>
              <div class="col-md-2">
                <label class="form-label small fw-medium">Nationality</label>
                <input type="text" class="form-control" name="nationality" value="<?= h($data['nationality']) ?>" placeholder="e.g. Filipino">
              </div>
              <div class="col-md-2">
                <label class="form-label small fw-medium">Contact Number</label>
                <input type="text" class="form-control" name="contact_number" value="<?= h($data['contact_number']) ?>" placeholder="09xx…">
              </div>
            </div>

            <div class="d-flex gap-2 mt-4">
              <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Create User</button>
              <a href="admin_users.php" class="btn btn-outline-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>
<?php htmlFoot(); ?>
