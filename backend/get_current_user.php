<?php
header('Content-Type: application/json');
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Only accept GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'طريقة الطلب غير مسموحة']);
    exit();
}

// Check authentication
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'غير مصرح بالوصول']);
    exit();
}

try {
    $current_user = getCurrentUser();
    
    // Remove sensitive information
    unset($current_user['password_hash']);
    
    echo json_encode([
        'success' => true,
        'data' => $current_user
    ]);
    
} catch (Exception $e) {
    error_log("Get current user API error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'خطأ في جلب بيانات المستخدم'
    ]);
}
?> 