<?php
require_once '../components/pdo.php';
require_once '../components/auth.php';
require_once '../components/layout.php';
requireAdmin();

$pdo    = getDB();
$search = trim($_GET['search'] ?? '');
$role   = $_GET['role'] ?? '';
$where  = [];
$params = [];

if ($search !== '') {
    $where[]      = '(username LIKE :s OR email LIKE :s)';
    $params[':s'] = '%' . $search . '%';
}
if ($role === 'admin' || $role === 'user') {
    $where[]      = 'role = :r';
    $params[':r'] = $role;
}

$sql  = 'SELECT * FROM users';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY id ASC';

$stmt  = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

$msg = $_GET['msg'] ?? '';
$err = $_GET['err'] ?? '';

htmlHead('Users Management');
?>
<div class="d-flex flex-column" style="min-height:100vh">
  <?php topBar(); ?>
  <div class="d-flex flex-grow-1">
    <?php adminSidebar('admin_users'); ?>
    <div class="main-content p-4 flex-grow-1">

      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h5 class="fw-bold mb-0"><i class="bi bi-people me-2 text-primary"></i>Users Management</h5>
          <p class="text-muted small mb-0">Manage all system users</p>
        </div>
        <a href="admin_user_create.php" class="btn btn-primary">
          <i class="bi bi-person-plus me-1"></i>Add User
        </a>
      </div>

      <?php if ($msg): ?>
        <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
          <i class="bi bi-check-circle me-1"></i><?= h($msg) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>
      <?php if ($err): ?>
        <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
          <i class="bi bi-exclamation-circle me-1"></i><?= h($err) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <!-- Search / Filter -->
      <div class="card mb-4">
        <div class="card-body py-3">
          <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
              <label class="form-label small fw-medium mb-1">Search</label>
              <div class="input-group input-group-sm">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control" name="search"
                  value="<?= h($search) ?>" placeholder="Username or email…">
              </div>
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-medium mb-1">Role</label>
              <select class="form-select form-select-sm" name="role">
                <option value="">All Roles</option>
                <option value="admin" <?= $role==='admin'?'selected':'' ?>>Admin</option>
                <option value="user"  <?= $role==='user' ?'selected':'' ?>>User</option>
              </select>
            </div>
            <div class="col-auto">
              <button type="submit" class="btn btn-sm btn-primary">Search</button>
              <a href="admin_users.php" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
            </div>
          </form>
        </div>
      </div>

      <!-- Table -->
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
          <span><i class="bi bi-table me-2"></i>All Users</span>
          <span class="badge bg-secondary"><?= count($users) ?> total</span>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th class="ps-3">#</th>
                  <th>Username</th>
                  <th>Email</th>
                  <th>Role</th>
                  <th>Name</th>
                  <th>Gender</th>
                  <th>Contact</th>
                  <th>Created</th>
                  <th class="text-center">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                  <td class="ps-3 text-muted small"><?= $u['id'] ?></td>
                  <td><code class="text-primary small"><?= h($u['username']) ?></code></td>
                  <td class="small"><?= h($u['email']) ?></td>
                  <td>
                    <span class="badge badge-<?= $u['role'] ?> text-white">
                      <?= $u['role'] === 'admin' ? '<i class="bi bi-shield-fill me-1"></i>' : '<i class="bi bi-person me-1"></i>' ?>
                      <?= $u['role'] ?>
                    </span>
                  </td>
                  <td><?= h($u['firstname'] . ' ' . $u['lastname']) ?></td>
                  <td class="text-muted small"><?= h(ucfirst($u['gender'] ?? '—')) ?></td>
                  <td class="small"><?= h($u['contact_number'] ?? '—') ?></td>
                  <td class="text-muted small"><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                  <td class="text-center">
                    <a href="admin_user_edit.php?id=<?= $u['id'] ?>"
                       class="btn btn-sm btn-outline-primary" title="Edit">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <?php if ($u['id'] !== (int)$_SESSION['user_id']): ?>
                      <a href="admin_user_delete.php?id=<?= $u['id'] ?>"
                         class="btn btn-sm btn-outline-danger ms-1"
                         title="Delete"
                         onclick="return confirm('Delete user <?= h($u['username']) ?>? This cannot be undone.')">
                        <i class="bi bi-trash"></i>
                      </a>
                    <?php else: ?>
                      <button class="btn btn-sm btn-outline-secondary ms-1" disabled title="Cannot delete yourself">
                        <i class="bi bi-trash"></i>
                      </button>
                    <?php endif; ?>
                  </td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$users): ?>
                  <tr>
                    <td colspan="9" class="text-center text-muted py-5">
                      <i class="bi bi-inbox fs-4 d-block mb-2"></i>No users found.
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<?php htmlFoot(); ?>
