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

// Check authentication - director and admin can add comments
if (!isLoggedIn() || !hasRole(['director', 'admin'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'غير مصرح بالوصول']);
    exit();
}

try {
    $current_user = getCurrentUser();
    
    // Validate input data
    $entry_id = $_POST['entry_id'] ?? '';
    $comment = trim($_POST['comment'] ?? '');
    
    if (empty($entry_id) || !is_numeric($entry_id)) {
        echo json_encode(['success' => false, 'message' => 'معرف الإدخال غير صحيح']);
        exit();
    }
    
    if (empty($comment)) {
        echo json_encode(['success' => false, 'message' => 'يجب إدخال نص التعليق']);
        exit();
    }
    
    // Verify the entry exists
    $entry = getManpowerEntryDetails($entry_id);
    if (!$entry) {
        echo json_encode(['success' => false, 'message' => 'الإدخال غير موجود']);
        exit();
    }
    
    // Add the comment
    $success = addDirectorComment($entry_id, $current_user['id'], $comment);
    
    if ($success) {
        // Log the activity
        logActivity($current_user['id'], 'إضافة تعليق', 'entry_comments', $entry_id, null, [
            'entry_id' => $entry_id,
            'comment' => $comment
        ]);
        
        echo json_encode([
            'success' => true,
            'message' => 'تم إضافة التعليق بنجاح'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'فشل في إضافة التعليق'
        ]);
    }
    
} catch (Exception $e) {
    error_log("Add director comment error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'حدث خطأ في النظام. يرجى المحاولة مرة أخرى.'
    ]);
}
?>
