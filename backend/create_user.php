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
    // Get and validate input
    $username = sanitizeInput($_POST['username'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $full_name = sanitizeInput($_POST['full_name'] ?? '');
    $role = $_POST['role'] ?? '';
    $assigned_project_id = $_POST['assigned_project_id'] ?: null;
    $manager_id = $_POST['manager_id'] ?: null;
    
    // Validate input
    $errors = [];
    if (empty($username)) {
        $errors[] = 'اسم المستخدم مطلوب';
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'البريد الإلكتروني غير صحيح';
    }
    if (empty($password) || strlen($password) < 6) {
        $errors[] = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل';
    }
    if (empty($full_name)) {
        $errors[] = 'الاسم الكامل مطلوب';
    }
    if (empty($role)) {
        $errors[] = 'الدور مطلوب';
    }
    if (($role === 'supervisor' || $role === 'manager') && empty($assigned_project_id)) {
        $errors[] = 'يجب اختيار مشروع للمشرف أو المدير';
    }
    if (($role === 'supervisor' || $role === 'manager') && empty($manager_id)) {
        $errors[] = 'يجب اختيار مدير للمشرف أو المدير';
    }
    
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => implode(', ', $errors),
            'errors' => $errors
        ]);
        exit();
    }
    
    // Create user
    $result = createUser($username, $email, $password, $full_name, $role, $assigned_project_id, $manager_id);
    
    if ($result['success']) {
        echo json_encode([
            'success' => true,
            'message' => $result['message'],
            'user_id' => $result['user_id'] ?? null
        ]);
    } else {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => $result['message']
        ]);
    }
    
} catch (Exception $e) {
    error_log("Create user API error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'خطأ في إنشاء المستخدم'
    ]);
}
?> 