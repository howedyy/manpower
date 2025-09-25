<?php
if (!isLoggedIn() || !hasRole(['manager', 'admin'])) {
    header('Location: ../login.php');
    exit();
}

$current_user = getCurrentUser();
?>

<nav class="navbar navbar-default navbar-fixed-top">
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#manager-navbar" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="manager_dashboard.php">
                <i class="fa fa-shield"></i>
                نظام تتبع القوى العاملة
            </a>
        </div>

        <div class="collapse navbar-collapse" id="manager-navbar">
            <ul class="nav navbar-nav">
                <li class="active">
                    <a href="manager_dashboard.php">
                        <i class="fa fa-dashboard"></i> لوحة التحكم
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" onclick="toggleDropdown(this); return false;" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-file-text"></i> الإدخالات <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="manager_pending.php"><i class="fa fa-clock-o"></i> المعلقة للمراجعة</a></li>
                        <li><a href="manager_approved.php"><i class="fa fa-check-circle"></i> المعتمدة</a></li>
                        <li><a href="manager_all_entries.php"><i class="fa fa-list"></i> جميع الإدخالات</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" onclick="toggleDropdown(this); return false;" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-bar-chart"></i> التقارير <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="manager_reports.php"><i class="fa fa-line-chart"></i> تقرير يومي</a></li>
                        <li><a href="manager_weekly_report.php"><i class="fa fa-calendar"></i> تقرير أسبوعي</a></li>
                        <li><a href="manager_monthly_report.php"><i class="fa fa-calendar-o"></i> تقرير شهري</a></li>
                        <li role="separator" class="divider"></li>
                        <li><a href="manager_shortage_report.php"><i class="fa fa-warning"></i> تقرير النقص</a></li>
                    </ul>
                </li>
                <li>
                    <a href="manager_projects.php">
                        <i class="fa fa-building"></i> المشاريع
                    </a>
                </li>
                <li>
                    <a href="file_upload.php">
                        <i class="fa fa-cloud-upload"></i> رفع الملفات
                    </a>
                </li>
            </ul>

            <ul class="nav navbar-nav navbar-left">
                <li>
                    <a href="#" onclick="showNotifications(); return false;" title="الإشعارات">
                        <i class="fa fa-bell"></i>
                        <span class="badge" style="background-color: #e74c3c; position: absolute; top: 8px; margin-left: -8px; font-size: 10px;">0</span>
                    </a>
                </li>
                <li>
                    <a href="#" onclick="showHelp(); return false;" title="المساعدة">
                        <i class="fa fa-question-circle"></i>
                    </a>
                </li>
                <li>
                    <a href="#" onclick="confirmLogout(); return false;" title="تسجيل الخروج" style="color: #ffcccb !important;">
                        <i class="fa fa-sign-out"></i> خروج
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" onclick="toggleDropdown(this); return false;" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-user"></i>
                        <?php echo htmlspecialchars($current_user['full_name']); ?>
                        <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a href="#" onclick="showProfileModal()">
                                <i class="fa fa-user"></i> الملف الشخصي
                            </a>
                        </li>
                        <li role="separator" class="divider"></li>
                        <li>
                            <a href="../logout.php" onclick="return confirm('هل أنت متأكد من تسجيل الخروج؟');">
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
                <h4 class="modal-title">الملف الشخصي</h4>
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
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>

<script>
// Profile modal function
function showProfileModal() {
    console.log('Opening profile modal');
    $('#profileModal').modal('show');
}

// Logout confirmation
function confirmLogout() {
    if (confirm('هل أنت متأكد من تسجيل الخروج؟')) {
        window.location.href = '../logout.php';
    }
    return false;
}

// Direct logout function (backup)
function directLogout() {
    window.location.href = '../logout.php';
}

// Global dropdown toggle function
function toggleDropdown(element) {
    console.log('Manager header dropdown toggle called');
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
        
        console.log('Manager header dropdown toggled, now:', dropdown.hasClass('open') ? 'open' : 'closed');
    } else {
        console.log('jQuery not available in manager header');
    }
}

// Notification function (placeholder)
function showNotifications() {
    alert('سيتم تطوير نظام الإشعارات قريباً');
}

// Help function
function showHelp() {
    const helpText = `
مرحباً بك في نظام تتبع القوى العاملة - لوحة المدير

الوظائف المتاحة:
• مراجعة وموافقة بيانات القوى العاملة
• إدارة عدة مشاريع
• تصدير التقارير التفصيلية
• عرض الملف الشخصي
• تسجيل الخروج الآمن

للمساعدة الفنية، تواصل مع مدير النظام.
    `;
    alert(helpText);
}
</script>

<style>
/* Enhanced Header Styles */
.navbar-default {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.navbar-default .navbar-brand {
    color: white !important;
    font-weight: 600;
}

.navbar-default .navbar-nav > li > a {
    color: rgba(255,255,255,0.9) !important;
    transition: all 0.3s ease;
}

.navbar-default .navbar-nav > li > a:hover,
.navbar-default .navbar-nav > li > a:focus {
    color: white !important;
    background-color: rgba(255,255,255,0.1) !important;
}

.navbar-default .navbar-nav > .active > a,
.navbar-default .navbar-nav > .active > a:hover,
.navbar-default .navbar-nav > .active > a:focus {
    color: white !important;
    background-color: rgba(255,255,255,0.2) !important;
}

.navbar-default .navbar-nav > .open > a,
.navbar-default .navbar-nav > .open > a:hover,
.navbar-default .navbar-nav > .open > a:focus {
    color: white !important;
    background-color: rgba(255,255,255,0.2) !important;
}

.navbar-default .navbar-toggle {
    border-color: rgba(255,255,255,0.3);
}

.navbar-default .navbar-toggle:hover,
.navbar-default .navbar-toggle:focus {
    background-color: rgba(255,255,255,0.1);
}

.navbar-default .navbar-toggle .icon-bar {
    background-color: white;
}

/* Dropdown Styles */
.dropdown-menu {
    border: none;
    box-shadow: 0 6px 12px rgba(0,0,0,0.175);
    border-radius: 6px;
    padding: 5px 0;
    margin-top: 5px;
    z-index: 1050 !important;
    min-width: 180px;
}

.dropdown.open .dropdown-menu {
    display: block !important;
}

.dropdown-menu > li > a {
    padding: 10px 20px;
    transition: all 0.3s ease;
}

.dropdown-menu > li > a:hover,
.dropdown-menu > li > a:focus {
    background-color: #667eea;
    color: white;
}

.dropdown-menu .divider {
    margin: 5px 0;
}

/* Profile Modal Enhancements */
.modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.modal-header .close {
    color: white;
    opacity: 0.8;
}

.modal-header .close:hover {
    opacity: 1;
}

/* Logout Button Highlight */
.navbar-nav > li > a[title="تسجيل الخروج"] {
    background-color: rgba(231, 76, 60, 0.2) !important;
    border-radius: 4px;
    margin: 8px 4px;
    transition: all 0.3s ease;
}

.navbar-nav > li > a[title="تسجيل الخروج"]:hover {
    background-color: rgba(231, 76, 60, 0.4) !important;
    transform: translateY(-1px);
}

/* Responsive fixes */
@media (max-width: 768px) {
    .navbar-collapse {
        background: rgba(102, 126, 234, 0.95);
        border-radius: 0 0 6px 6px;
        margin-top: 1px;
    }
    
    .navbar-nav > li > a {
        padding: 15px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .navbar-nav > li > a[title="تسجيل الخروج"] {
        background-color: rgba(231, 76, 60, 0.3) !important;
        margin: 4px 8px;
    }
}
</style>
