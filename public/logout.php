<?php
require_once '../components/auth.php';
session_destroy();
header('Location: login.php');
exit;
