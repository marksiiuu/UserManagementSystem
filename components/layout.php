<?php
/**
 * Shared layout helpers using Bootstrap 5
 */

function htmlHead(string $title = 'UserCore'): void {
    echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{$title} — Viernes UMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
  body { background-color: #f4f6f9; }
  .sidebar { min-height: calc(100vh - 56px); width: 230px; flex-shrink: 0; background: #212529; }
  .sidebar .nav-link { color: #adb5bd; border-radius: 6px; margin: 2px 8px; }
  .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #2c3136; color: #fff; }
  .sidebar .nav-link i { width: 20px; }
  .sidebar-brand { font-size: .75rem; letter-spacing: .08em; text-transform: uppercase; color: #6c757d; padding: .5rem 1rem; margin-top: .5rem; }
  .main-content { flex: 1; overflow-y: auto; }
  .topbar { background: #fff; border-bottom: 1px solid #dee2e6; }
  .badge-admin { background-color: #6610f2 !important; }
  .badge-user  { background-color: #0d6efd !important; }
  .table-hover tbody tr:hover { background-color: #f0f4ff; }
  .card { border: none; box-shadow: 0 1px 4px rgba(0,0,0,.07); }
  .card-header { background: #fff; border-bottom: 1px solid #f0f0f0; font-weight: 600; }
</style>
</head>
<body>
HTML;
}

function topBar(): void {
    $role  = htmlspecialchars($_SESSION['role'] ?? '');
    $uname = htmlspecialchars($_SESSION['username'] ?? ($_SESSION['firstname'] ?? 'User'));
    echo <<<HTML
<nav class="topbar navbar px-3 py-2">
  <span class="navbar-brand fw-bold text-primary mb-0 h6">
    <i class="bi bi-people-fill me-2"></i>Nepomuceno UMS
  </span>
  <div class="d-flex align-items-center gap-3 ms-auto">
    <span class="text-muted small"><i class="bi bi-person-circle me-1"></i><strong>{$role}:</strong> {$uname}</span>
    <a href="logout.php" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
  </div>
</nav>
HTML;
}

function adminSidebar(string $active = ''): void {
    $links = [
        'admin_users'       => ['bi-speedometer2',  'Dashboard',  'admin_users.php'],
        'admin_user_create' => ['bi-person-plus',   'Add User',   'admin_user_create.php'],
        'profile'           => ['bi-person-circle', 'My Profile', 'profile.php'],
    ];
    echo '<div class="sidebar d-flex flex-column pt-2">';
    echo '<div class="sidebar-brand">Admin Panel</div>';
    echo '<nav class="nav flex-column mt-1">';
    foreach ($links as $key => [$icon, $label, $href]) {
        $cls = ($active === $key) ? ' active' : '';
        echo "<a href=\"{$href}\" class=\"nav-link{$cls}\"><i class=\"bi {$icon} me-2\"></i>{$label}</a>";
    }
    echo '</nav></div>';
}

function userSidebar(string $active = ''): void {
    $links = [
        'profile'         => ['bi-person-circle',   'My Profile',      'profile.php'],
        'change_password' => ['bi-shield-lock',      'Change Password', 'change_password.php'],
    ];
    echo '<div class="sidebar d-flex flex-column pt-2">';
    echo '<div class="sidebar-brand">My Account</div>';
    echo '<nav class="nav flex-column mt-1">';
    foreach ($links as $key => [$icon, $label, $href]) {
        $cls = ($active === $key) ? ' active' : '';
        echo "<a href=\"{$href}\" class=\"nav-link{$cls}\"><i class=\"bi {$icon} me-2\"></i>{$label}</a>";
    }
    echo '</nav></div>';
}

function htmlFoot(): void {
    echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>';
}

function h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
