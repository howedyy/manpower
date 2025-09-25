<?php
if (!isLoggedIn() || !hasRole(['admin'])) {
    header('Location: ../login.php');
    exit();
}

$current_user = getCurrentUser();
?>

<nav class="navbar navbar-default navbar-fixed-top">
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#admin-navbar" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="admin_dashboard.php">
                <i class="fa fa-shield"></i>
                نظام تتبع القوى العاملة - إدارة النظام
            </a>
        </div>

        <div class="collapse navbar-collapse" id="admin-navbar">
            <ul class="nav navbar-nav">
                <li class="active">
                    <a href="admin_dashboard.php">
                        <i class="fa fa-cogs"></i> لوحة التحكم الرئيسية
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" onclick="toggleDropdown(this); return false;" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-users"></i> إدارة المستخدمين <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="admin_users.php"><i class="fa fa-list"></i> جميع المستخدمين</a></li>
                        <li><a href="admin_add_user.php"><i class="fa fa-plus"></i> إضافة مستخدم</a></li>
                        <li><a href="admin_user_roles.php"><i class="fa fa-key"></i> إدارة الأدوار</a></li>
                        <li role="separator" class="divider"></li>
                        <li><a href="admin_user_activity.php"><i class="fa fa-history"></i> سجل النشاط</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-building"></i> إدارة المشاريع <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="admin_projects.php"><i class="fa fa-list"></i> جميع المشاريع</a></li>
                        <li><a href="admin_add_project.php"><i class="fa fa-plus"></i> إضافة مشروع</a></li>
                        <li><a href="admin_project_requirements.php"><i class="fa fa-users"></i> متطلبات المشاريع</a></li>
                        <li role="separator" class="divider"></li>
                        <li><a href="admin_project_assignments.php"><i class="fa fa-link"></i> تعيين المشرفين</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-clock-o"></i> إدارة الورديات <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="admin_shifts.php"><i class="fa fa-list"></i> جميع الورديات</a></li>
                        <li><a href="admin_add_shift.php"><i class="fa fa-plus"></i> إضافة وردية</a></li>
                        <li><a href="admin_shift_schedules.php"><i class="fa fa-calendar"></i> جدولة الورديات</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-file-text"></i> إدارة البيانات <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="admin_all_entries.php"><i class="fa fa-list"></i> جميع الإدخالات</a></li>
                        <li><a href="admin_pending_entries.php"><i class="fa fa-clock-o"></i> الإدخالات المعلقة</a></li>
                        <li><a href="admin_bulk_actions.php"><i class="fa fa-tasks"></i> العمليات المجمعة</a></li>
                        <li role="separator" class="divider"></li>
                        <li><a href="admin_data_validation.php"><i class="fa fa-check-circle"></i> التحقق من البيانات</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-bar-chart"></i> التقارير والإحصائيات <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="admin_comprehensive_reports.php"><i class="fa fa-file-excel-o"></i> التقارير الشاملة</a></li>
                        <li><a href="admin_custom_reports.php"><i class="fa fa-filter"></i> تقارير مخصصة</a></li>
                        <li><a href="admin_analytics.php"><i class="fa fa-line-chart"></i> التحليلات المتقدمة</a></li>
                        <li role="separator" class="divider"></li>
                        <li><a href="admin_export_data.php"><i class="fa fa-download"></i> تصدير البيانات</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-cogs"></i> إعدادات النظام <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="admin_system_settings.php"><i class="fa fa-sliders"></i> الإعدادات العامة</a></li>
                        <li><a href="admin_security_settings.php"><i class="fa fa-shield"></i> إعدادات الأمان</a></li>
                        <li><a href="admin_backup_restore.php"><i class="fa fa-database"></i> النسخ الاحتياطي</a></li>
                        <li role="separator" class="divider"></li>
                        <li><a href="admin_system_logs.php"><i class="fa fa-file-text-o"></i> سجلات النظام</a></li>
                        <li><a href="admin_maintenance.php"><i class="fa fa-wrench"></i> الصيانة</a></li>
                    </ul>
                </li>
            </ul>

            <ul class="nav navbar-nav navbar-left">
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-user-circle"></i>
                        <?php echo htmlspecialchars($current_user['full_name']); ?>
                        <span class="badge badge-danger" id="notificationBadge" style="display: none;"></span>
                        <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a href="#" onclick="showProfileModal()">
                                <i class="fa fa-user"></i> الملف الشخصي
                            </a>
                        </li>
                        <li>
                            <a href="#" onclick="showNotifications()">
                                <i class="fa fa-bell"></i> الإشعارات
                                <span class="badge" id="notificationCount" style="display: none;"></span>
                            </a>
                        </li>
                        <li role="separator" class="divider"></li>
                        <li>
                            <a href="../logout.php">
                                <i class="fa fa-sign-out"></i> تسجيل الخروج
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Profile Modal -->
<div class="modal fade" id="profileModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">الملف الشخصي - مدير النظام</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <strong>الاسم الكامل:</strong>
                        <p><?php echo htmlspecialchars($current_user['full_name']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <strong>اسم المستخدم:</strong>
                        <p><?php echo htmlspecialchars($current_user['username']); ?></p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <strong>البريد الإلكتروني:</strong>
                        <p><?php echo htmlspecialchars($current_user['email']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <strong>الدور:</strong>
                        <p><?php echo getRoleNameArabic($current_user['role']); ?></p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <strong>تاريخ إنشاء الحساب:</strong>
                        <p><?php echo formatDate($current_user['created_at'], 'd/m/Y'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <strong>آخر تسجيل دخول:</strong>
                        <p><?php echo $current_user['last_login'] ? formatDate($current_user['last_login'], 'd/m/Y H:i') : 'غير متوفر'; ?></p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <strong>الصلاحيات:</strong>
                        <ul>
                            <li>إدارة كاملة للنظام</li>
                            <li>إنشاء وتعديل وحذف جميع البيانات</li>
                            <li>إدارة المستخدمين والأدوار</li>
                            <li>إعدادات النظام والأمان</li>
                            <li>النسخ الاحتياطي واستعادة البيانات</li>
                            <li>الوصول لجميع التقارير والإحصائيات</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-primary" onclick="editProfile()">تعديل الملف</button>
            </div>
        </div>
    </div>
</div>

<script>
function showProfileModal() {
    $('#profileModal').modal('show');
}

function showNotifications() {
    // Implementation for notifications
    alert('عرض الإشعارات - قريباً');
}

function editProfile() {
    // Implementation for profile editing
    alert('تعديل الملف الشخصي - قريباً');
}

// Check for notifications periodically
$(document).ready(function() {
    // Auto-refresh notifications every 30 seconds
    setInterval(checkNotifications, 30000);
    
    // Initial check
    checkNotifications();
});

function checkNotifications() {
    // AJAX call to check for new notifications
    // This would be implemented to check for:
    // - New pending entries
    // - System alerts
    // - User activities requiring attention
    // - System maintenance notifications
}

// Global dropdown toggle function
function toggleDropdown(element) {
    console.log('Header dropdown toggle called');
    if (typeof $ !== 'undefined') {
        var dropdown = $(element).closest('.dropdown');
        var dropdownElement = dropdown[0];
        
        // Close all other dropdowns (without using .not() method)
        $('.dropdown').each(function() {
            if (this !== dropdownElement) {
                $(this).removeClass('open');
            }
        });
        
        // Toggle current
        dropdown.toggleClass('open');
        
        console.log('Header dropdown toggled, now:', dropdown.hasClass('open') ? 'open' : 'closed');
    } else {
        console.log('jQuery not available in header');
    }
}
</script>

<style>
/* Ensure body has proper padding for fixed navbar */
body {
    padding-top: 70px;
}

/* Enhanced navbar styling */
.navbar-fixed-top {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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

.navbar-toggle .icon-bar {
    background-color: white;
}

.dropdown-menu {
    border: none;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    border-radius: 8px;
    padding: 8px 0;
    margin-top: 5px;
}

.dropdown-menu > li > a {
    padding: 10px 20px;
    transition: all 0.3s ease;
    color: #333;
}

.dropdown-menu > li > a:hover,
.dropdown-menu > li > a:focus {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.dropdown-menu .divider {
    margin: 5px 0;
    background-color: #f0f0f0;
}

/* Caret styling */
.caret {
    border-top-color: white;
}

.open .caret {
    border-bottom-color: white;
    border-top-color: transparent;
}

/* Badge styling */
.badge {
    background-color: #e74c3c;
    color: white;
    font-size: 10px;
    padding: 2px 6px;
    border-radius: 10px;
    position: absolute;
    top: 8px;
    right: 8px;
}

/* Mobile responsive */
@media (max-width: 767px) {
    body {
        padding-top: 60px;
    }
    
    .navbar-collapse {
        background: rgba(255,255,255,0.95);
        border-radius: 0 0 8px 8px;
        margin-top: 1px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .navbar-collapse .navbar-nav > li > a {
        color: #333 !important;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .navbar-collapse .navbar-nav > li > a:hover {
        background-color: #f8f9fa !important;
        color: #667eea !important;
    }
}
</style>
