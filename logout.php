<?php
require_once 'includes/auth.php';

// Log the logout activity if user is logged in
if (isLoggedIn()) {
    logActivity($_SESSION['user_id'], 'تسجيل الخروج', 'users', $_SESSION['user_id']);
}

// Destroy session and redirect
session_destroy();
header('Location: login.php?message=logged_out');
exit();
?>