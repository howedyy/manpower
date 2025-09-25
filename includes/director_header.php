<?php
if (!isLoggedIn() || !hasRole(['director', 'admin'])) {
    header('Location: ../login.php');
    exit();
}

$current_user = getCurrentUser();
?>

<nav class="navbar navbar-default navbar-fixed-top">
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#director-navbar" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="director_dashboard.php">
                <i class="fa fa-shield"></i>
                نظام تتبع القوى العاملة
            </a>
        </div>

        <div class="collapse navbar-collapse" id="director-navbar">
            <ul class="nav navbar-nav">
                <li class="active">
                    <a href="director_dashboard.php">
                        <i class="fa fa-line-chart"></i> لوحة التحكم التنفيذية
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" onclick="toggleDropdown(this); return false;" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-bar-chart"></i> التقارير التنفيذية <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="director_reports.php"><i class="fa fa-file-text-o"></i> التقارير التفصيلية</a></li>
                        <li role="separator" class="divider"></li>
                        <li><a href="director_performance_report.php"><i class="fa fa-trophy"></i> تقرير الأداء</a></li>
                        <li><a href="director_efficiency_report.php"><i class="fa fa-line-chart"></i> تقرير الكفاءة</a></li>
                        <li><a href="director_trend_analysis.php"><i class="fa fa-area-chart"></i> تحليل الاتجاهات</a></li>
                        <li role="separator" class="divider"></li>
                        <li><a href="director_comparative_report.php"><i class="fa fa-balance-scale"></i> التقرير المقارن</a></li>
                        <li><a href="director_executive_summary.php"><i class="fa fa-file-pdf-o"></i> الملخص التنفيذي</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" onclick="toggleDropdown(this); return false;" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-building"></i> المشاريع <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="director_projects_overview.php"><i class="fa fa-eye"></i> نظرة عامة</a></li>
                        <li><a href="director_project_performance.php"><i class="fa fa-bar-chart"></i> أداء المشاريع</a></li>
                        <li><a href="director_resource_allocation.php"><i class="fa fa-users"></i> توزيع الموارد</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" onclick="toggleDropdown(this); return false;" role="button" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-calendar"></i> التحليلات <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="director_analytics_dashboard.php"><i class="fa fa-dashboard"></i> لوحة التحليلات</a></li>
                        <li><a href="director_predictive_analysis.php"><i class="fa fa-crystal-ball"></i> التحليل التنبؤي</a></li>
                        <li><a href="director_kpi_dashboard.php"><i class="fa fa-tachometer"></i> مؤشرات الأداء</a></li>
                    </ul>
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
                        <i class="fa fa-user-circle"></i>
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
                <h4 class="modal-title">الملف الشخصي - المدير العام</h4>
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
                            <li>عرض جميع البيانات المعتمدة</li>
                            <li>الوصول للتقارير التنفيذية</li>
                            <li>تحليل أداء المشاريع</li>
                            <li>مراقبة مؤشرات الأداء</li>
                        </ul>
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

// Manual dropdown toggle (backup)
function toggleUserDropdown() {
    var dropdown = document.querySelector('.dropdown');
    if (dropdown) {
        dropdown.classList.toggle('open');
    }
}

// Notification function (placeholder)
function showNotifications() {
    alert('سيتم تطوير نظام الإشعارات قريباً');
}

// Help function
function showHelp() {
    const helpText = `
مرحباً بك في نظام تتبع القوى العاملة - لوحة المدير العام

الوظائف المتاحة:
• عرض جميع البيانات المعتمدة
• الوصول للتقارير التنفيذية المتقدمة
• تحليل أداء جميع المشاريع
• مراقبة مؤشرات الأداء الرئيسية
• التحليل التنبؤي والاتجاهات

للمساعدة الفنية، تواصل مع مدير النظام.
    `;
    alert(helpText);
}

// Global dropdown toggle function
function toggleDropdown(element) {
    console.log('Director header dropdown toggle called');
    
    // Fallback for when jQuery is not available yet
    if (typeof $ !== 'undefined' && $) {
        var dropdown = $(element).closest('.dropdown');
        var dropdownElement = dropdown[0];
        
        // Close all other dropdowns
        $('.dropdown').each(function() {
            if (this !== dropdownElement) {
                $(this).removeClass('open');
            }
        });
        
        // Toggle current
        dropdown.toggleClass('open');
        
        console.log('Director header dropdown toggled, now:', dropdown.hasClass('open') ? 'open' : 'closed');
    } else {
        // Pure JavaScript fallback
        console.log('Using JavaScript fallback for dropdown');
        var dropdown = element.closest('.dropdown');
        
        // Close all other dropdowns
        var allDropdowns = document.querySelectorAll('.dropdown');
        allDropdowns.forEach(function(dd) {
            if (dd !== dropdown) {
                dd.classList.remove('open');
            }
        });
        
        // Toggle current
        if (dropdown) {
            dropdown.classList.toggle('open');
            console.log('Dropdown toggled with JS fallback, now:', dropdown.classList.contains('open') ? 'open' : 'closed');
        }
    }
}

// Ensure jQuery is available when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    // Wait for jQuery to be available
    var checkJQuery = function() {
        if (typeof $ !== 'undefined') {
            console.log('jQuery is now available in director header');
            // Re-initialize any jQuery dependent functionality here if needed
        } else {
            setTimeout(checkJQuery, 100);
        }
    };
    checkJQuery();
});
</script>

<style>
/* Enhanced Header Styles */
.navbar-default {
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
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
    background-color: #2c3e50;
    color: white;
}

.dropdown-menu .divider {
    margin: 5px 0;
}

/* Profile Modal Enhancements */
.modal-header {
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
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

/* Executive Dashboard Styling */
.navbar-brand {
    font-size: 18px;
    letter-spacing: 1px;
}

/* Responsive fixes */
@media (max-width: 768px) {
    .navbar-collapse {
        background: rgba(44, 62, 80, 0.95);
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
