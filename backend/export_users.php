<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Check authentication and authorization
if (!isLoggedIn() || !hasRole(['admin'])) {
    header('Location: ../unauthorized.php');
    exit();
}

try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("
        SELECT u.id, u.username, u.email, u.full_name, u.role, 
               u.is_active, u.created_at, u.last_login, p.project_name
        FROM users u 
        LEFT JOIN projects p ON u.assigned_project_id = p.id 
        ORDER BY u.created_at DESC
    ");
    $stmt->execute();
    $users = $stmt->fetchAll();
    
    // Set headers for CSV download
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="users_export_' . date('Y-m-d_H-i-s') . '.csv"');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    // Create output stream
    $output = fopen('php://output', 'w');
    
    // Add BOM for UTF-8
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // CSV headers in Arabic
    fputcsv($output, [
        'الرقم التسلسلي',
        'اسم المستخدم',
        'البريد الإلكتروني', 
        'الاسم الكامل',
        'الدور',
        'المشروع المخصص',
        'الحالة',
        'تاريخ الإنشاء',
        'آخر تسجيل دخول'
    ]);
    
    // Add data rows
    foreach ($users as $user) {
        $role_names = [
            'admin' => 'مدير النظام',
            'director' => 'مدير عام', 
            'manager' => 'مدير',
            'supervisor' => 'مشرف'
        ];
        
        fputcsv($output, [
            $user['id'],
            $user['username'],
            $user['email'],
            $user['full_name'],
            $role_names[$user['role']] ?? $user['role'],
            $user['project_name'] ?? 'غير محدد',
            $user['is_active'] ? 'نشط' : 'غير نشط',
            formatDate($user['created_at'], 'd/m/Y H:i'),
            $user['last_login'] ? formatDate($user['last_login'], 'd/m/Y H:i') : 'لم يسجل دخول'
        ]);
    }
    
    fclose($output);
    
    // Log the export activity
    logActivity($_SESSION['user_id'], 'تصدير بيانات المستخدمين', 'users', null);
    
} catch (Exception $e) {
    error_log("Export users error: " . $e->getMessage());
    header('Location: ../frontend/admin_dashboard.php?error=export_failed');
    exit();
}
?>
