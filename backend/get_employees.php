<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// التحقق من الجلسة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    // التحقق من وجود المعاملات المطلوبة
    if (!isset($_GET['project_id']) || !isset($_GET['shift_id'])) {
        throw new Exception('معاملات مطلوبة: project_id و shift_id');
    }
    
    $project_id = (int)$_GET['project_id'];
    $shift_id = (int)$_GET['shift_id'];
    
    // التحقق من صحة المعاملات
    if ($project_id <= 0 || $shift_id <= 0) {
        throw new Exception('معاملات غير صحيحة');
    }
    
    // الحصول على اتصال قاعدة البيانات
    $pdo = getDBConnection();
    
    // استعلام لجلب الموظفين حسب المشروع والشيفت
    $query = "SELECT id, name, code_number, position, notes 
              FROM employees 
              WHERE project_id = ? AND shift_id = ? 
              ORDER BY name ASC";
              
    $stmt = $pdo->prepare($query);
    $stmt->execute([$project_id, $shift_id]);
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // إرجاع البيانات
    echo json_encode([
        'success' => true,
        'data' => $employees,
        'count' => count($employees),
        'message' => count($employees) > 0 ? 'تم العثور على ' . count($employees) . ' موظف' : 'لا توجد موظفين لهذا المشروع والشيفت'
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'data' => []
    ]);
} 