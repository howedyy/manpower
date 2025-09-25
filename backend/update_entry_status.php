<?php
header('Content-Type: application/json');
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'طريقة الطلب غير مسموحة']);
    exit();
}

// Check authentication
if (!isLoggedIn() || !hasRole(['manager', 'admin'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'غير مصرح بالوصول']);
    exit();
}

// Verify CSRF token
if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'خطأ في التحقق من الأمان']);
    exit();
}

try {
    $entry_id = $_POST['entry_id'] ?? '';
    $status = $_POST['status'] ?? '';
    $comments = $_POST['comments'] ?? '';
    
    if (empty($entry_id) || empty($status)) {
        echo json_encode(['success' => false, 'message' => 'بيانات غير مكتملة']);
        exit();
    }
    
    $valid_statuses = ['approved', 'rejected', 'needs_revision'];
    if (!in_array($status, $valid_statuses)) {
        echo json_encode(['success' => false, 'message' => 'حالة غير صالحة']);
        exit();
    }
    
    $result = updateEntryStatus($entry_id, $status, $comments);
    echo json_encode($result);
    
} catch (Exception $e) {
    error_log("AJAX Update entry status error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'حدث خطأ في النظام. يرجى المحاولة مرة أخرى.'
    ]);
}
?>
