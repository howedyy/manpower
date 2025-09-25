<?php
// Use absolute paths for better reliability
$base_path = dirname(dirname(__FILE__));
require_once $base_path . '/includes/auth.php';
require_once $base_path . '/includes/functions.php';

// Require at least supervisor role or higher
requireRole(['supervisor', 'section_head', 'manager', 'director', 'admin']);

$entry_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$entry_id) {
    die('معرف الإدخال مطلوب');
}

try {
    $pdo = getDBConnection();
    
    // Get entry details with related information
    $stmt = $pdo->prepare("
        SELECT me.*, 
               p.project_name, p.project_code, p.location as project_location,
               s.shift_name, s.start_time, s.end_time,
               u.full_name as supervisor_name, u.username as supervisor_username
        FROM manpower_entries me
        LEFT JOIN projects p ON me.project_id = p.id
        LEFT JOIN shifts s ON me.shift_id = s.id
        LEFT JOIN users u ON me.supervisor_id = u.id
        WHERE me.id = ?
    ");
    
    $stmt->execute([$entry_id]);
    $entry = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$entry) {
        die('الإدخال غير موجود');
    }
    
    // Check if user has permission to view this entry
    $current_user = getCurrentUser();
    if (!hasRole(['manager', 'director', 'admin']) && $entry['supervisor_id'] != $current_user['id']) {
        die('غير مصرح لك بعرض هذا الإدخال');
    }
    
    // Get personnel details from the personnel_details table
    $stmt = $pdo->prepare("
        SELECT pd.*, sp.point_name as security_point_name
        FROM personnel_details pd 
        LEFT JOIN security_points sp ON pd.security_point_id = sp.id
        WHERE pd.manpower_entry_id = ?
        ORDER BY pd.id
    ");
    $stmt->execute([$entry_id]);
    $personnel_details = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Fallback to JSON field if no details in personnel_details table
    if (empty($personnel_details)) {
        $personnel_names = json_decode($entry['personnel_names'] ?? '[]', true);
        if (!is_array($personnel_names)) {
            $personnel_names = [];
        }
    }
    
    // Format dates
    $entry['entry_date_formatted'] = date('d/m/Y', strtotime($entry['entry_date']));
    $entry['created_at_formatted'] = date('d/m/Y H:i', strtotime($entry['created_at']));
    
    // Status display
    switch ($entry['approval_status']) {
        case 'pending':
            $status_display = 'في الانتظار';
            $status_class = 'warning';
            break;
        case 'approved':
            $status_display = 'موافق عليه';
            $status_class = 'success';
            break;
        case 'rejected':
            $status_display = 'مرفوض';
            $status_class = 'danger';
            break;
        case 'needs_revision':
            $status_display = 'يحتاج مراجعة';
            $status_class = 'info';
            break;
        default:
            $status_display = 'غير محدد';
            $status_class = 'secondary';
    }
    
} catch (Exception $e) {
    die('خطأ في جلب بيانات الإدخال: ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عرض الإدخال #<?php echo $entry_id; ?> - نظام تتبع القوى العاملة</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/css/arabic-style.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .entry-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .info-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .info-label { font-weight: bold; color: #666; }
        .info-value { margin-bottom: 10px; }
        .personnel-item { background: #f8f9fa; padding: 10px; border-radius: 5px; margin-bottom: 10px; border-right: 4px solid #667eea; }
        .status-badge { padding: 8px 15px; border-radius: 20px; font-weight: bold; }
        .no-print { margin-top: 20px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <?php 
    $is_in_frontend = true;
    include '../header.php'; 
    ?>
    
    <div class="container main-content">
        <div class="entry-header">
            <h2><i class="fa fa-file-text-o"></i> تفاصيل الإدخال #<?php echo $entry_id; ?></h2>
            <p class="mb-0">
                <i class="fa fa-calendar"></i> <?php echo $entry['entry_date_formatted']; ?>
                <span class="ml-3"><i class="fa fa-clock-o"></i> <?php echo $entry['created_at_formatted']; ?></span>
            </p>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="info-card">
                    <h4><i class="fa fa-building"></i> معلومات المشروع</h4>
                    <div class="info-value">
                        <span class="info-label">المشروع:</span>
                        <?php echo htmlspecialchars($entry['project_name'] ?? 'غير محدد'); ?>
                        (<?php echo htmlspecialchars($entry['project_code'] ?? ''); ?>)
                    </div>
                    <div class="info-value">
                        <span class="info-label">الموقع:</span>
                        <?php echo htmlspecialchars($entry['project_location'] ?? 'غير محدد'); ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="info-card">
                    <h4><i class="fa fa-clock-o"></i> معلومات الوردية</h4>
                    <div class="info-value">
                        <span class="info-label">الوردية:</span>
                        <?php echo htmlspecialchars($entry['shift_name'] ?? 'غير محدد'); ?>
                    </div>
                    <div class="info-value">
                        <span class="info-label">التوقيت:</span>
                        <?php echo htmlspecialchars($entry['start_time'] ?? ''); ?> - <?php echo htmlspecialchars($entry['end_time'] ?? ''); ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="info-card">
                    <h4><i class="fa fa-user"></i> معلومات المشرف</h4>
                    <div class="info-value">
                        <span class="info-label">اسم المشرف:</span>
                        <?php echo htmlspecialchars($entry['supervisor_name'] ?? 'غير محدد'); ?>
                    </div>
                    <div class="info-value">
                        <span class="info-label">اسم المستخدم:</span>
                        <?php echo htmlspecialchars($entry['supervisor_username'] ?? 'غير محدد'); ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="info-card">
                    <h4><i class="fa fa-info-circle"></i> حالة الإدخال</h4>
                    <div class="info-value">
                        <span class="status-badge bg-<?php echo $status_class; ?> text-white">
                            <?php echo $status_display; ?>
                        </span>
                    </div>
                    <div class="info-value">
                        <span class="info-label">عدد الأفراد:</span>
                        <strong><?php echo !empty($personnel_details) ? count($personnel_details) : count($personnel_names ?? []); ?></strong> فرد
                    </div>
                </div>
            </div>
        </div>
        
        <div class="info-card">
            <h4><i class="fa fa-users"></i> قائمة أفراد الأمن</h4>
            <?php if (!empty($personnel_details)): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>#</th>
                                <th>اسم فرد الأمن</th>
                                <th>النقطة الأمنية</th>
                                <th>نوع التعيين</th>
                                <th>رقم الموظف</th>
                                <th>المنصب</th>
                                <th>الحضور</th>
                                <th>ملاحظات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($personnel_details as $index => $person): ?>
                                <tr>
                                    <td><strong><?php echo $index + 1; ?></strong></td>
                                    <td>
                                        <i class="fa fa-user"></i>
                                        <?php echo htmlspecialchars($person['personnel_name'] ?? 'غير محدد'); ?>
                                    </td>
                                    <td>
                                        <i class="fa fa-map-marker"></i>
                                        <?php echo htmlspecialchars($person['security_point_name'] ?? 'غير محدد'); ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $assignment_type = $person['assignment_type'] ?? '';
                                        if ($assignment_type === 'company_management') {
                                            echo '<span class="badge badge-primary"><i class="fa fa-building"></i> شركة إدارة</span>';
                                        } elseif ($assignment_type === 'external_assignment') {
                                            echo '<span class="badge badge-secondary"><i class="fa fa-external-link"></i> تعيين خارجي</span>';
                                        } else {
                                            echo '<span class="badge badge-light">غير محدد</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($person['employee_id'])): ?>
                                            <span class="badge badge-info"><?php echo htmlspecialchars($person['employee_id']); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($person['position'])): ?>
                                            <span class="badge badge-success"><?php echo htmlspecialchars($person['position']); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $attendance = $person['attendance_status'] ?? '';
                                        if ($attendance === 'present') {
                                            echo '<span class="badge badge-success"><i class="fa fa-check"></i> حاضر</span>';
                                        } elseif ($attendance === 'absent') {
                                            echo '<span class="badge badge-danger"><i class="fa fa-times"></i> غائب</span>';
                                        } elseif ($attendance === 'late') {
                                            echo '<span class="badge badge-warning"><i class="fa fa-clock-o"></i> متأخر</span>';
                                        } else {
                                            echo '<span class="badge badge-light">غير محدد</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($person['notes'])): ?>
                                            <small class="text-muted">
                                                <i class="fa fa-sticky-note-o"></i>
                                                <?php echo htmlspecialchars($person['notes']); ?>
                                            </small>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php elseif (!empty($personnel_names)): ?>
                <!-- Fallback to JSON data if personnel_details is empty -->
                <div class="row">
                    <?php foreach ($personnel_names as $index => $person): ?>
                        <div class="col-md-6">
                            <div class="personnel-item">
                                <strong><?php echo $index + 1; ?>.</strong>
                                <?php echo htmlspecialchars($person['name'] ?? 'غير محدد'); ?>
                                <?php if (!empty($person['notes'])): ?>
                                    <br><small class="text-muted">
                                        <i class="fa fa-sticky-note-o"></i>
                                        <?php echo htmlspecialchars($person['notes']); ?>
                                    </small>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">لا توجد أسماء أفراد مُسجلة</div>
            <?php endif; ?>
        </div>
        
        <?php if (!empty($entry['supervisor_notes'])): ?>
        <div class="info-card">
            <h4><i class="fa fa-sticky-note"></i> ملاحظات المشرف</h4>
            <div class="alert alert-info">
                <?php echo nl2br(htmlspecialchars($entry['supervisor_notes'])); ?>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="no-print text-center">
            <button class="btn btn-primary" onclick="window.print()">
                <i class="fa fa-print"></i> طباعة
            </button>
            <button class="btn btn-secondary" onclick="window.close()">
                <i class="fa fa-times"></i> إغلاق
            </button>
        </div>
    </div>

    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>

    <!-- Additional dropdown initialization for navbar -->
    <script>
    // Ensure navbar dropdowns work properly
    $(document).ready(function() {
        console.log('View page: Initializing navbar dropdowns...');
        
        // Initialize Bootstrap dropdowns with a delay to ensure DOM is ready
        setTimeout(function() {
            if (typeof $.fn.dropdown !== 'undefined') {
                $('.dropdown-toggle').dropdown();
                console.log('View page: Bootstrap dropdowns initialized');
            } else {
                console.error('View page: Bootstrap dropdown function not available');
            }
            
            // Manual dropdown functionality using same method as supervisor_dashboard.php
            $('.navbar .dropdown-toggle').off('click.viewpage').on('click.viewpage', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                var $dropdown = $(this).parent();
                var $menu = $dropdown.find('.dropdown-menu');
                var isOpen = $menu.is(':visible');
                
                // Close all other dropdowns instantly
                $('.navbar .dropdown-menu').hide();
                $('.navbar .dropdown').removeClass('open');
                
                // Toggle current dropdown instantly (no animation)
                if (!isOpen) {
                    $menu.show();
                    $dropdown.addClass('open');
                }
                
                console.log('View page - Dropdown clicked:', isOpen ? 'closed' : 'open');
            });
            
            // Close dropdowns when clicking outside
            $(document).off('click.viewpage').on('click.viewpage', function(e) {
                if (!$(e.target).closest('.navbar .dropdown').length) {
                    $('.navbar .dropdown-menu').hide();
                    $('.navbar .dropdown').removeClass('open');
                }
            });
            
            // Prevent dropdown menu from closing when clicking inside
            $('.navbar .dropdown-menu').off('click.viewpage').on('click.viewpage', function(e) {
                e.stopPropagation();
            });
            
        }, 500); // 500ms delay to ensure everything is loaded
        
        console.log('View page: Navbar dropdown initialization complete');
    });
    </script>

</body>
</html> 