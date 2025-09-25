<?php
header('Content-Type: application/json');

// Determine correct path to includes directory
$includes_path = realpath(dirname(__DIR__) . '/includes');
if (!$includes_path) {
    // Fallback to relative path
    $includes_path = dirname(__DIR__) . '/includes';
}

require_once $includes_path . '/auth.php';
require_once $includes_path . '/functions.php';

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
    $pdo = getDBConnection();
    
    // Simple query to get all projects
    $stmt = $pdo->query("SELECT * FROM projects ORDER BY project_name");
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Add counts safely
    foreach ($projects as &$project) {
        $project['security_points_count'] = 0;
        $project['requirements_count'] = 0;
        
        // Try to count security points safely
        try {
            $spStmt = $pdo->prepare("SELECT COUNT(*) as count FROM security_points WHERE project_id = ?");
            $spStmt->execute([$project['id']]);
            $result = $spStmt->fetch();
            $project['security_points_count'] = $result ? $result['count'] : 0;
        } catch (Exception $e) {
            // Ignore if security_points table doesn't exist
        }
        
        // Try to count project requirements safely
        try {
            $prStmt = $pdo->prepare("SELECT COUNT(*) as count FROM project_requirements WHERE project_id = ?");
            $prStmt->execute([$project['id']]);
            $result = $prStmt->fetch();
            $project['requirements_count'] = $result ? $result['count'] : 0;
        } catch (Exception $e) {
            // Ignore if project_requirements table doesn't exist
        }
    }
    
    // Process each project to add additional information
    foreach ($projects as &$project) {
        // Format dates if they exist
        if (isset($project['start_date']) && $project['start_date']) {
            $project['start_date_formatted'] = date('d/m/Y', strtotime($project['start_date']));
        }
        
        if (isset($project['end_date']) && $project['end_date']) {
            $project['end_date_formatted'] = date('d/m/Y', strtotime($project['end_date']));
        }
        
        // Set project status
        $today = date('Y-m-d');
        if (isset($project['end_date']) && $project['end_date'] && $project['end_date'] < $today) {
            $project['status'] = 'completed';
            $project['status_display'] = 'مكتمل';
        } elseif (isset($project['start_date']) && $project['start_date'] && $project['start_date'] > $today) {
            $project['status'] = 'upcoming';
            $project['status_display'] = 'قادم';
        } else {
            $project['status'] = 'active';
            $project['status_display'] = 'نشط';
        }
    }
    
    echo json_encode([
        'success' => true,
        'data' => $projects,
        'count' => count($projects)
    ]);
    
} catch (Exception $e) {
    error_log("Get projects API error: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'خطأ في جلب المشاريع',
        'error' => $e->getMessage(),
        'debug' => [
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]
    ], JSON_UNESCAPED_UNICODE);
}
?> 