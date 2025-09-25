<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Check if user is logged in
requireAuth();

// Get current user information
$current_user = getCurrentUser();
$user_role = $current_user['role'] ?? 'supervisor';

// Determine if we're in frontend directory
$is_in_frontend = (basename(dirname($_SERVER['PHP_SELF'])) === 'frontend');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة القوى العاملة</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            direction: rtl;
            text-align: right;
        }
        
        .navbar-brand {
            font-weight: 600;
            font-size: 18px;
        }
        
        /* Role-based navbar colors */
        .navbar-custom {
            <?php
            switch($user_role) {
                case 'admin':
                    echo 'background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);';
                    break;
                case 'director':
                    echo 'background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);';
                    break;
                case 'manager':
                    echo 'background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);';
                    break;
                case 'section_head':
                    echo 'background: linear-gradient(135deg, #16a085 0%, #27ae60 100%);';
                    break;
                case 'sub_admin':
                    echo 'background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);';
                    break;
                default: // supervisor
                    echo 'background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);';
                    break;
            }
            ?>
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .navbar-custom .navbar-nav .nav-link {
            color: white !important;
            font-weight: 500;
        }
        
        .navbar-custom .navbar-nav .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            border-radius: 4px;
        }
        
        .navbar-custom .navbar-brand {
            color: white !important;
        }
        
        .navbar-custom .navbar-toggler {
            border-color: rgba(255,255,255,0.3);
        }
        
        .navbar-custom .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='30' height='30' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='m4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            border-radius: 8px;
        }
        
        .dropdown-item:hover {
            background-color: <?php
                switch($user_role) {
                    case 'admin': echo '#e74c3c'; break;
                    case 'director': echo '#2c3e50'; break;
                    case 'section_head': echo '#16a085'; break;
                    case 'sub_admin': echo '#f39c12'; break;
                    default: echo '#667eea'; break;
                }
            ?>;
            color: white;
        }
        
        /* Fix dropdown positioning and display */
        .dropdown-menu {
            display: none;
        }
        
        .dropdown.show .dropdown-menu,
        .dropdown-menu.show {
                display: block !important;
        }
        
        /* All dropdowns on right side should align to right */
        .navbar-nav .dropdown-menu,
        .navbar-nav .dropdown-menu-right {
            right: 0;
            left: auto;
        }
        
        /* Fix dropdown pointer events */
        .dropdown-toggle {
            cursor: pointer !important;
        }
        
        .dropdown-toggle::after {
            content: "";
            margin-left: 0.5rem;
        }
        
        /* Ensure dropdowns work properly */
        .dropdown-menu {
            display: none;
            z-index: 9999;
        }
        
        .dropdown-menu.show {
            display: block !important;
        }
        
        /* Fix for navbar dropdowns */
        .navbar .dropdown:hover .dropdown-toggle {
            color: rgba(255,255,255,0.9);
        }
    </style>
</head>
<body>

<!-- Bootstrap Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
    <div class="container-fluid">
        <!-- Mobile toggle button -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Brand on LEFT side -->
        <a class="navbar-brand mr-auto" href="#">
            <i class="fas fa-users"></i> نظام القوى العاملة
        </a>
        
        <!-- Navbar content -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- All navigation items on RIGHT side -->
            <ul class="navbar-nav">
                <!-- User Profile Dropdown - FIRST -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($current_user['full_name']); ?>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#profileModal">
                            <i class="fas fa-user"></i> الملف الشخصي
                        </a>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-cog"></i> الإعدادات
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="../logout.php">
                            <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                        </a>
                    </div>
                </li>
                
                <!-- Role-based dropdown - SECOND -->
                <?php if (hasRole(['admin'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-cog"></i> الإدارة العامة
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>admin_dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> لوحة التحكم
                        </a>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-users"></i> إدارة المستخدمين
                        </a>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-chart-bar"></i> التقارير
                        </a>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-cogs"></i> الإعدادات
                        </a>
                    </div>
                </li>
                
                <?php elseif (hasRole(['director'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-building"></i> المديرية
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>director_dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> لوحة التحكم
                        </a>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-users"></i> الإدارات
                        </a>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-chart-line"></i> الإحصائيات
                        </a>
                    </div>
                </li>
                
                <?php elseif (hasRole(['supervisor'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-clipboard-list"></i> المشرف
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>supervisor_dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> لوحة التحكم
                        </a>
                        <a class="dropdown-item" href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>supervisor_records.php">
                            <i class="fas fa-list"></i> السجلات
                        </a>
                    </div>
                </li>
                
                <?php elseif (hasRole(['manager'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-briefcase"></i> المدير
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>manager_dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> لوحة التحكم
                        </a>
                        <a class="dropdown-item" href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>manager_pending.php">
                            <i class="fas fa-clock"></i> المعلقة
                        </a>
                        <a class="dropdown-item" href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>manager_approved.php">
                            <i class="fas fa-check"></i> المعتمدة
                        </a>
                    </div>
                </li>
                
                <?php elseif (hasRole(['section_head'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-user-tie"></i> رئيس القسم
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>section_head_dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> لوحة التحكم
                        </a>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-users"></i> الفرق
                        </a>
                    </div>
                </li>
                
                <?php elseif (hasRole(['sub_admin'])): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-user-cog"></i> المساعد الإداري
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>sub_admin_dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> لوحة التحكم
                        </a>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-database"></i> البيانات
                        </a>
                    </div>
                        </li>
                        <?php endif; ?>
                
                <!-- Notifications - LAST -->
                <li class="nav-item dropdown">
                    <a class="nav-link" href="#" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-bell"></i>
                        <span class="badge badge-danger" id="notification-count" style="display: none;"></span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" style="width: 300px;">
                        <h6 class="dropdown-header">الإشعارات</h6>
                        <div id="notifications-list">
                            <a class="dropdown-item text-center text-muted" href="#">
                                لا توجد إشعارات جديدة
                            </a>
                        </div>
                    </div>
        </li>
    </ul>
        </div>
    </div>
</nav>

<!-- Add margin to body to account for fixed navbar -->
<style>
    body {
        margin-top: 70px !important;
        background-color: #f8f9fa !important;
    }
    
    .main-content {
        padding-top: 20px !important;
        min-height: 100vh;
    }
    

</style>

<!-- Profile Modal -->
<div class="modal fade" id="profileModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">الملف الشخصي</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-user-circle fa-5x text-primary"></i>
                    </div>
                <table class="table table-borderless">
                    <tr>
                        <td><strong>الاسم:</strong></td>
                        <td><?php echo htmlspecialchars($current_user['full_name']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>اسم المستخدم:</strong></td>
                        <td><?php echo htmlspecialchars($current_user['username']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>الصلاحية:</strong></td>
                        <td><?php echo getRoleNameArabic($current_user['role']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>تاريخ الإنشاء:</strong></td>
                        <td><?php echo date('Y-m-d', strtotime($current_user['created_at'])); ?></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Bootstrap navigation initialization
$(document).ready(function() {
    console.log('🚀 Bootstrap Navigation Initialized');
    
    // Let Bootstrap handle dropdowns naturally
    console.log('Found dropdown toggles:', $('.dropdown-toggle').length);
    
    // Debug: Log when dropdowns open/close (optional)
    $('.dropdown').on('show.bs.dropdown', function() {
        console.log('Dropdown opening:', $(this).find('.dropdown-toggle').text().trim());
    });
    
    $('.dropdown').on('hide.bs.dropdown', function() {
        console.log('Dropdown closing:', $(this).find('.dropdown-toggle').text().trim());
    });
    
    // Check for notifications periodically
    if (typeof checkNotifications === 'function') {
    checkNotifications();
        setInterval(checkNotifications, 60000);
    }
    
    console.log('✅ Bootstrap dropdowns ready');
});

// Notification function (to be implemented)
function checkNotifications() {
    // This can be implemented later for real notifications
    console.log('Checking notifications...');
}
</script>
