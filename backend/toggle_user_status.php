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

// Check authentication and authorization
if (!isLoggedIn() || !hasRole(['admin'])) {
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
    $user_id = $_POST['user_id'] ?? '';
    
    if (empty($user_id) || !is_numeric($user_id)) {
        echo json_encode(['success' => false, 'message' => 'معرف المستخدم غير صحيح']);
        exit();
    }
    
    $pdo = getDBConnection();
    
    // Get current user status
    $stmt = $pdo->prepare("SELECT id, username, is_active FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'المستخدم غير موجود']);
        exit();
    }
    
    // Prevent admin from deactivating themselves
    if ($user_id == $_SESSION['user_id']) {
        echo json_encode(['success' => false, 'message' => 'لا يمكنك تعطيل حسابك الخاص']);
        exit();
    }
    
    // Toggle user status
    $new_status = $user['is_active'] ? 0 : 1;
    $status_text = $new_status ? 'تفعيل' : 'تعطيل';
    
    $updateStmt = $pdo->prepare("UPDATE users SET is_active = ?, updated_at = NOW() WHERE id = ?");
    $result = $updateStmt->execute([$new_status, $user_id]);
    
    if ($result) {
        // Log the activity
        logActivity($_SESSION['user_id'], $status_text . ' المستخدم', 'users', $user_id, 
            ['is_active' => $user['is_active']], 
            ['is_active' => $new_status]
        );
        
        $action_message = $new_status ? 'تم تفعيل المستخدم بنجاح' : 'تم تعطيل المستخدم بنجاح';
        echo json_encode([
            'success' => true, 
            'message' => $action_message,
            'new_status' => $new_status
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل في تحديث حالة المستخدم']);
    }
    
} catch (Exception $e) {
    error_log("Toggle user status error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'حدث خطأ في النظام. يرجى المحاولة مرة أخرى.'
    ]);
}
?>
