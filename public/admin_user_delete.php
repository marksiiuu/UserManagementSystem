<?php
require_once '../components/pdo.php';
require_once '../components/auth.php';
requireAdmin();

$pdo = getDB();
$id  = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: admin_users.php?err=' . urlencode('Invalid user ID.'));
    exit;
}

// Prevent self-deletion
if ($id === (int)$_SESSION['user_id']) {
    header('Location: admin_users.php?err=' . urlencode('You cannot delete your own account.'));
    exit;
}

$stmt = $pdo->prepare('SELECT username FROM users WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: admin_users.php?err=' . urlencode('User not found.'));
    exit;
}

$pdo->prepare('DELETE FROM users WHERE id = :id')->execute([':id' => $id]);
header('Location: admin_users.php?msg=' . urlencode('User ' . $user['username'] . ' deleted successfully.'));
exit;
