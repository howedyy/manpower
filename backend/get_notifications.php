<?php
/**
 * Get notifications for the current user
 * Returns JSON response with notification count and details
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Check authentication
requireAuth();

header('Content-Type: application/json');

try {
    $pdo = getDBConnection();
    $user_role = $_SESSION['role'];
    $user_id = $_SESSION['user_id'];
    
    $notifications = [];
    $count = 0;
    
    // Different notification types based on user role
    switch ($user_role) {
        case 'admin':
        case 'sub_admin':
            // Admin notifications: system alerts, user activities, pending approvals
            $stmt = $pdo->prepare("
                SELECT 
                    COUNT(*) as pending_entries,
                    (SELECT COUNT(*) FROM users WHERE is_active = FALSE) as inactive_users,
                    (SELECT COUNT(*) FROM manpower_entries WHERE approval_status = 'needs_revision') as revision_needed
            ");
            $stmt->execute();
            $admin_data = $stmt->fetch();
            
            $count = $admin_data['pending_entries'] + $admin_data['inactive_users'] + $admin_data['revision_needed'];
            
            if ($admin_data['pending_entries'] > 0) {
                $notifications[] = [
                    'type' => 'pending_entries',
                    'message' => "يوجد {$admin_data['pending_entries']} إدخالات معلقة",
                    'icon' => 'clock-o',
                    'url' => 'frontend/manager_pending.php'
                ];
            }
            
            if ($admin_data['inactive_users'] > 0) {
                $notifications[] = [
                    'type' => 'inactive_users',
                    'message' => "يوجد {$admin_data['inactive_users']} مستخدمين غير نشطين",
                    'icon' => 'user-times',
                    'url' => 'frontend/admin_edit_user.php'
                ];
            }
            
            if ($admin_data['revision_needed'] > 0) {
                $notifications[] = [
                    'type' => 'revision_needed',
                    'message' => "يوجد {$admin_data['revision_needed']} إدخالات تحتاج مراجعة",
                    'icon' => 'edit',
                    'url' => 'frontend/manager_all_entries.php'
                ];
            }
            break;
            
        case 'director':
            // Director notifications: approved entries, performance alerts
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as new_approved
                FROM manpower_entries me
                JOIN users supervisor ON me.supervisor_id = supervisor.id
                LEFT JOIN users manager ON supervisor.manager_id = manager.id
                WHERE me.approval_status = 'approved' 
                AND DATE(me.approved_at) = CURDATE()
                AND (manager.manager_id = ? OR manager.manager_id IS NULL)
            ");
            $stmt->execute([$user_id]);
            $director_data = $stmt->fetch();
            
            $count = $director_data['new_approved'];
            
            if ($director_data['new_approved'] > 0) {
                $notifications[] = [
                    'type' => 'new_approved',
                    'message' => "تم اعتماد {$director_data['new_approved']} إدخالات جديدة اليوم",
                    'icon' => 'check-circle',
                    'url' => 'frontend/director_dashboard.php'
                ];
            }
            break;
            
        case 'manager':
            // Manager notifications: pending entries from their supervisors
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as pending_for_me
                FROM manpower_entries me
                JOIN users supervisor ON me.supervisor_id = supervisor.id
                WHERE me.approval_status = 'pending' 
                AND supervisor.manager_id = ?
            ");
            $stmt->execute([$user_id]);
            $manager_data = $stmt->fetch();
            
            $count = $manager_data['pending_for_me'];
            
            if ($manager_data['pending_for_me'] > 0) {
                $notifications[] = [
                    'type' => 'pending_for_review',
                    'message' => "يوجد {$manager_data['pending_for_me']} إدخالات تنتظر مراجعتك",
                    'icon' => 'clock-o',
                    'url' => 'frontend/manager_pending.php'
                ];
            }
            break;
            
        case 'section_head':
            // Section head notifications: team performance, scheduling alerts
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as team_entries
                FROM manpower_entries me
                WHERE DATE(me.entry_date) = CURDATE()
                AND me.approval_status != 'rejected'
            ");
            $stmt->execute();
            $section_data = $stmt->fetch();
            
            // For demo purposes, show notification if there are entries today
            $count = $section_data['team_entries'] > 0 ? 1 : 0;
            
            if ($section_data['team_entries'] > 0) {
                $notifications[] = [
                    'type' => 'daily_summary',
                    'message' => "تم إدخال {$section_data['team_entries']} إدخالات اليوم",
                    'icon' => 'info-circle',
                    'url' => 'frontend/section_head_dashboard.php'
                ];
            }
            break;
            
        case 'supervisor':
            // Supervisor notifications: entry status updates, reminders
            $stmt = $pdo->prepare("
                SELECT 
                    COUNT(CASE WHEN approval_status = 'approved' THEN 1 END) as approved_today,
                    COUNT(CASE WHEN approval_status = 'rejected' THEN 1 END) as rejected_today,
                    COUNT(CASE WHEN approval_status = 'needs_revision' THEN 1 END) as revision_needed
                FROM manpower_entries 
                WHERE supervisor_id = ? 
                AND DATE(updated_at) = CURDATE()
            ");
            $stmt->execute([$user_id]);
            $supervisor_data = $stmt->fetch();
            
            $count = $supervisor_data['approved_today'] + $supervisor_data['rejected_today'] + $supervisor_data['revision_needed'];
            
            if ($supervisor_data['approved_today'] > 0) {
                $notifications[] = [
                    'type' => 'entries_approved',
                    'message' => "تم اعتماد {$supervisor_data['approved_today']} من إدخالاتك",
                    'icon' => 'check-circle',
                    'url' => 'frontend/supervisor_dashboard.php'
                ];
            }
            
            if ($supervisor_data['rejected_today'] > 0) {
                $notifications[] = [
                    'type' => 'entries_rejected',
                    'message' => "تم رفض {$supervisor_data['rejected_today']} من إدخالاتك",
                    'icon' => 'times-circle',
                    'url' => 'frontend/supervisor_dashboard.php'
                ];
            }
            
            if ($supervisor_data['revision_needed'] > 0) {
                $notifications[] = [
                    'type' => 'revision_required',
                    'message' => "يوجد {$supervisor_data['revision_needed']} إدخالات تحتاج تعديل",
                    'icon' => 'edit',
                    'url' => 'frontend/supervisor_dashboard.php'
                ];
            }
            break;
            
        default:
            $count = 0;
            break;
    }
    
    // Return JSON response
    echo json_encode([
        'success' => true,
        'count' => $count,
        'notifications' => $notifications,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    
} catch (Exception $e) {
    error_log("Get notifications error: " . $e->getMessage());
    
    echo json_encode([
        'success' => false,
        'count' => 0,
        'notifications' => [],
        'error' => 'Failed to fetch notifications'
    ]);
}
?>
