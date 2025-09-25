<?php
// Prevent any output before JSON
ob_start();

header('Content-Type: application/json; charset=utf-8');
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'طريقة الطلب غير مسموحة']);
    exit();
}

// Check authentication
if (!isLoggedIn() || !hasRole(['supervisor', 'section_head'])) {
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
    $personnel_names = [];
    $personnel_details = [];
    
    // Process personnel names
    if (!empty($_POST['personnel_names'])) {
        foreach ($_POST['personnel_names'] as $name) {
            if (!empty(trim($name))) {
                $personnel_names[] = trim($name);
            }
        }
    }
    
    // Process personnel details
    if (!empty($_POST['personnel_details'])) {
        foreach ($_POST['personnel_details'] as $detail) {
            if (!empty(trim($detail['name'] ?? ''))) {
                $personnel_details[] = [
                    'name' => trim($detail['name']),
                    'employee_id' => trim($detail['employee_id'] ?? ''),
                    'position' => trim($detail['position'] ?? ''),
                    'attendance_status' => $detail['attendance_status'] ?? 'present',
                    'notes' => trim($detail['notes'] ?? '')
                ];
            }
        }
    }
    
    $entry_data = [
        'project_id' => $_POST['project_id'] ?? '',
        'shift_id' => $_POST['shift_id'] ?? '',
        'entry_date' => $_POST['entry_date'] ?? '',
        'total_personnel' => count($personnel_names),
        'personnel_names' => $personnel_names,
        'personnel_details' => $personnel_details,
        'supervisor_notes' => trim($_POST['supervisor_notes'] ?? '')
    ];
    
    $validation_errors = validateManpowerEntry($entry_data);
    
    if (!empty($validation_errors)) {
        echo json_encode([
            'success' => false, 
            'message' => implode('<br>', $validation_errors)
        ]);
        exit();
    }
    
    $result = submitManpowerEntry($entry_data);
    
    // Ensure clean JSON output
    if (ob_get_level()) {
        ob_clean();
    }
    
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    
    // Force output to be sent immediately
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } else {
        ob_end_flush();
        flush();
    }
    exit();
    
} catch (Exception $e) {
    error_log("AJAX Submit manpower error: " . $e->getMessage());
    
    // Clean any previous output
    if (ob_get_level()) {
        ob_clean();
    }
    
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => false,
        'message' => 'حدث خطأ في النظام. يرجى المحاولة مرة أخرى.'
    ], JSON_UNESCAPED_UNICODE);
    
    // Force output
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } else {
        ob_end_flush();
        flush();
    }
    exit();
}
?>
