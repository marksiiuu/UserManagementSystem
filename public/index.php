<?php
require_once '../components/auth.php';
if (!empty($_SESSION['user_id'])) {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin_users.php' : 'profile.php'));
} else {
    header('Location: login.php');
}
exit;
