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
    $role = $_GET['role'] ?? null;
    $project_id = $_GET['project_id'] ?? null;
    
    if ($role) {
        // Get users by specific role
        $users = getUsersByRole($role);
    } else {
        // Get all users with hierarchy view
        try {
            $pdo = getDBConnection();
            $stmt = $pdo->prepare("SELECT * FROM v_user_hierarchy ORDER BY role_display_name, full_name");
            $stmt->execute();
            $users = $stmt->fetchAll();
        } catch (Exception $e) {
            // Fallback to basic user query
            $pdo = getDBConnection();
            $stmt = $pdo->prepare("
                SELECT u.*, p.project_name as assigned_project_name,
                       m.full_name as manager_name
                FROM users u 
                LEFT JOIN projects p ON u.assigned_project_id = p.id
                LEFT JOIN users m ON u.manager_id = m.id
                WHERE u.is_active = 1
                ORDER BY u.role, u.full_name
            ");
            $stmt->execute();
            $users = $stmt->fetchAll();
        }
    }
    
    // Filter by project if specified
    if ($project_id && $users) {
        $users = array_filter($users, function($user) use ($project_id) {
            return $user['assigned_project_id'] == $project_id;
        });
        $users = array_values($users); // Reset array keys
    }
    
    echo json_encode([
        'success' => true,
        'data' => $users,
        'count' => count($users)
    ]);
    
} catch (Exception $e) {
    error_log("Get users API error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'خطأ في جلب المستخدمين'
    ]);
}
?> 