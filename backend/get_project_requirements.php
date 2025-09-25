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
    $shift_id = $_GET['shift_id'] ?? null;

    if (!$project_id) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'معرف المشروع مطلوب'
        ]);
        exit();
    }

    if (!$shift_id) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'معرف الوردية مطلوب'
        ]);
        exit();
    }

    $pdo = getDBConnection();
    
    // Get project requirements for specific project and shift
    $stmt = $pdo->prepare("
        SELECT pr.*, p.project_name, s.shift_name
        FROM project_requirements pr
        JOIN projects p ON pr.project_id = p.id
        JOIN shifts s ON pr.shift_id = s.id
        WHERE pr.project_id = ? AND pr.shift_id = ?
        AND (pr.end_date IS NULL OR pr.end_date >= CURDATE())
        ORDER BY pr.effective_date DESC
        LIMIT 1
    ");
    
    $stmt->execute([$project_id, $shift_id]);
    $requirements = $stmt->fetch();

    if (!$requirements) {
        // Return default requirements if none found
        echo json_encode([
            'success' => true,
            'data' => [
                'project_id' => $project_id,
                'shift_id' => $shift_id,
                'required_personnel' => 10,
                'minimum_personnel' => 5,
                'project_name' => null,
                'shift_name' => null,
                'is_default' => true
            ]
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'data' => [
                'id' => $requirements['id'],
                'project_id' => $requirements['project_id'],
                'shift_id' => $requirements['shift_id'],
                'required_personnel' => $requirements['required_personnel'],
                'minimum_personnel' => $requirements['minimum_personnel'],
                'effective_date' => $requirements['effective_date'],
                'end_date' => $requirements['end_date'],
                'project_name' => $requirements['project_name'],
                'shift_name' => $requirements['shift_name'],
                'is_default' => false
            ]
        ]);
    }

} catch (Exception $e) {
    error_log("Get project requirements API error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'خطأ في جلب متطلبات المشروع'
    ]);
}
?> 