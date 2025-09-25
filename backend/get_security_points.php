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
    $project_id = $_GET['project_id'] ?? null;
    
    if (!$project_id) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'معرف المشروع مطلوب'
        ]);
        exit();
    }
    
    $security_points = getSecurityPointsByProjectId($project_id);
    
    echo json_encode([
        'success' => true,
        'data' => $security_points,
        'count' => count($security_points)
    ]);
    
} catch (Exception $e) {
    error_log("Get security points API error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'خطأ في جلب نقاط الأمان'
    ]);
}
?> 