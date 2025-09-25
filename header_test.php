<?php
/**
 * Test Header with Working Dropdowns
 * Simplified version to ensure dropdowns work properly
 */

// Include authentication and functions
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

// Check authentication
requireAuth();

// Get current user information
$current_user = getCurrentUser();
$user_role = $_SESSION['role'] ?? '';

// Determine base path
$is_in_frontend = strpos($_SERVER['REQUEST_URI'], '/frontend/') !== false;
$base_path = $is_in_frontend ? '../' : '';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام تتبع القوى العاملة - <?php echo getRoleNameArabic($user_role); ?></title>
    
    <!-- Bootstrap 3.4.1 CDN -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
    <style>
        body {
            padding-top: 40px;
            font-family: 'Arial', sans-serif;
            direction: rtl;
            text-align: right;
        }
        
        .navbar-fixed-top {
            <?php
            switch($user_role) {
                case 'admin': echo 'background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);'; break;
                case 'director': echo 'background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);'; break;
                case 'manager': echo 'background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);'; break;
                case 'section_head': echo 'background: linear-gradient(135deg, #16a085 0%, #27ae60 100%);'; break;
                case 'sub_admin': echo 'background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);'; break;
                default: echo 'background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);'; break;
            }
            ?>
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-default .navbar-brand,
        .navbar-default .navbar-nav > li > a {
            color: white !important;
            font-weight: 500;
        }
        
        .navbar-default .navbar-brand:hover,
        .navbar-default .navbar-nav > li > a:hover,
        .navbar-default .navbar-nav > li > a:focus {
            color: #f8f9fa !important;
            background-color: rgba(255,255,255,0.1) !important;
        }
        
        .navbar-default .navbar-nav > .open > a,
        .navbar-default .navbar-nav > .open > a:hover,
        .navbar-default .navbar-nav > .open > a:focus {
            color: #f8f9fa !important;
            background-color: rgba(255,255,255,0.1) !important;
        }
        
        .dropdown-menu > li > a:hover,
        .dropdown-menu > li > a:focus {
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
        
        
        .navbar-toggle .icon-bar {
            background-color: white;
        }
        
        /* Enhanced Navigation Alignment */
        .navbar-nav > li > a {
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
            padding: 8px 12px;
            font-size: 13px;
        }
        
        .navbar-nav > li > a i {
            font-size: 14px;
            width: 16px;
            text-align: center;
            flex-shrink: 0;
        }
        
        /* Remove bullets/dots */
        .navbar-nav,
        .dropdown-menu {
            list-style: none !important;
            list-style-type: none !important;
            margin: 0;
            padding: 0;
        }
        
        .navbar-nav li,
        .dropdown-menu li {
            list-style: none !important;
            list-style-type: none !important;
        }
        
        .navbar-nav li:before,
        .dropdown-menu li:before {
            display: none !important;
            content: none !important;
        }
        
        /* Ultra-slim navbar */
        .navbar {
            min-height: 35px;
        }
        
        .navbar-brand {
            padding: 8px 15px;
            font-size: 16px;
        }
        
        .navbar-nav > li > a:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            border-radius: 4px;
        }
        
        .dropdown-menu > li > a {
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
            border-radius: 4px;
            margin: 2px 8px;
        }
        
        .dropdown-menu > li > a i {
            font-size: 14px;
            width: 18px;
            text-align: center;
            flex-shrink: 0;
            opacity: 0.7;
        }
        
        .dropdown-menu > li > a:hover i {
            opacity: 1;
            transform: scale(1.1);
        }
        
        .dropdown-menu > li > a:hover {
            transform: translateX(-2px);
            box-shadow: 0 3px 12px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-default navbar-fixed-top">
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#main-navbar" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="#">
                <i class="fa fa-shield"></i>
                نظام تتبع القوى العاملة
            </a>
        </div>

        <div class="collapse navbar-collapse" id="main-navbar">
            <ul class="nav navbar-nav">

                <!-- ADMIN MENUS -->
                <?php if (hasRole(['admin'])): ?>
                
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-dashboard"></i> لوحات التحكم 
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>admin_dashboard.php"><i class="fa fa-cogs"></i><span>لوحة التحكم الرئيسية</span></a></li>
                        <li><a href="#"><i class="fa fa-bug"></i><span>لوحة التحكم التشخيصية</span></a></li>
                        <li role="separator" class="divider"></li>
                        <li><a href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>director_dashboard.php"><i class="fa fa-line-chart"></i><span>عرض لوحة المدير العام</span></a></li>
                        <li><a href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>manager_dashboard.php"><i class="fa fa-users"></i><span>عرض لوحة المدير</span></a></li>
                    </ul>
                </li>
                
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-users"></i> إدارة المستخدمين 
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>add_user.php"><i class="fa fa-user-plus"></i><span>إضافة مستخدم جديد</span></a></li>
                        <li><a href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>admin_edit_user.php"><i class="fa fa-user-edit"></i><span>تعديل المستخدمين</span></a></li>
                        <li><a href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>manage_hierarchy.php"><i class="fa fa-sitemap"></i><span>إدارة التسلسل الإداري</span></a></li>
                        <li role="separator" class="divider"></li>
                        <li><a href="#"><i class="fa fa-history"></i><span>سجل نشاط المستخدمين</span></a></li>
                    </ul>
                </li>
                
                <!-- DIRECTOR MENUS -->
                <?php elseif (hasRole(['director'])): ?>
                
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-line-chart"></i> اللوحات التنفيذية 
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>director_dashboard.php"><i class="fa fa-dashboard"></i><span>لوحة التحكم التنفيذية</span></a></li>
                        <li><a href="#"><i class="fa fa-tachometer"></i><span>مؤشرات الأداء الرئيسية</span></a></li>
                        <li><a href="#"><i class="fa fa-area-chart"></i><span>لوحة التحليلات المتقدمة</span></a></li>
                    </ul>
                </li>
                
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-file-text"></i> التقارير التنفيذية 
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>director_reports.php"><i class="fa fa-file-text-o"></i><span>التقارير التفصيلية</span></a></li>
                        <li><a href="#"><i class="fa fa-file-pdf-o"></i><span>الملخص التنفيذي</span></a></li>
                        <li><a href="#"><i class="fa fa-trophy"></i><span>تقرير الأداء الشامل</span></a></li>
                    </ul>
                </li>
                
                <!-- MANAGER MENUS -->
                <?php elseif (hasRole(['manager'])): ?>
                
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-dashboard"></i> لوحات الإدارة 
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>manager_dashboard.php"><i class="fa fa-tachometer"></i><span>لوحة التحكم الإدارية</span></a></li>
                        <li><a href="#"><i class="fa fa-users"></i><span>لوحة إدارة الفريق</span></a></li>
                        <li><a href="#"><i class="fa fa-tasks"></i><span>لوحة المهام</span></a></li>
                    </ul>
                </li>
                
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-file-text"></i> إدارة الإدخالات 
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>manager_pending.php"><i class="fa fa-clock-o"></i><span>المعلقة للمراجعة</span></a></li>
                        <li><a href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>manager_approved.php"><i class="fa fa-check-circle"></i><span>المعتمدة</span></a></li>
                        <li><a href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>manager_all_entries.php"><i class="fa fa-list"></i><span>جميع الإدخالات</span></a></li>
                    </ul>
                </li>
                
                <!-- SUPERVISOR MENUS -->
                <?php elseif (hasRole(['supervisor'])): ?>
                
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-dashboard"></i> لوحة المشرف 
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>supervisor_dashboard.php"><i class="fa fa-tachometer"></i><span>الصفحة الرئيسية</span></a></li>
                        <li><a href="#"><i class="fa fa-today"></i><span>مهام اليوم</span></a></li>
                        <li><a href="#"><i class="fa fa-bell"></i><span>الإشعارات</span></a></li>
                    </ul>
                </li>
                
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-edit"></i> العمليات اليومية 
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo $is_in_frontend ? '' : 'frontend/'; ?>supervisor_dashboard.php#new-entry"><i class="fa fa-plus"></i><span>إدخال بيانات جديد</span></a></li>
                        <li><a href="#"><i class="fa fa-today"></i><span>إدخالات اليوم</span></a></li>
                        <li><a href="#"><i class="fa fa-clock-o"></i><span>تسجيل الحضور</span></a></li>
                    </ul>
                </li>
                
                <?php endif; ?>
                
            </ul>

            <ul class="nav navbar-nav navbar-left">
                <li>
                    <a href="#" title="الإشعارات">
                        <i class="fa fa-bell"></i>
                        <span class="badge" style="display: none;">0</span>
                    </a>
                </li>
                
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-user-circle"></i>
                        <?php echo htmlspecialchars($current_user['full_name']); ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="#"><i class="fa fa-user"></i><span>الملف الشخصي</span></a></li>
                        <li role="separator" class="divider"></li>
                        <li><a href="<?php echo $base_path; ?>logout.php"><i class="fa fa-sign-out"></i><span>تسجيل الخروج</span></a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container" style="margin-top: 20px;">
    <div class="alert alert-info">
        <h4><i class="fa fa-info-circle"></i> اختبار القوائم المنسدلة</h4>
        <p>هذه صفحة اختبار للتأكد من عمل القوائم المنسدلة بشكل صحيح.</p>
        <p><strong>دورك الحالي:</strong> <?php echo getRoleNameArabic($user_role); ?></p>
        <p>جرب النقر على القوائم في الأعلى لاختبار وظائف القوائم المنسدلة.</p>
    </div>
</div>

<!-- jQuery and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<script>
$(document).ready(function() {
    console.log('Test page loaded successfully');
    console.log('Current user role:', '<?php echo $user_role; ?>');
    
    // Test dropdown functionality
    $('.dropdown-toggle').on('click', function(e) {
        console.log('Dropdown clicked');
    });
});
</script>

</body>
</html>
