<?php
/**
 * Demonstration page for the Unified Header System
 * This page shows how the header adapts to different user roles
 */

// Include the unified header
include 'header.php';
?>

<div class="container" style="margin-top: 20px;">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <i class="fa fa-info-circle"></i>
                        نظام العناوين الموحد - صفحة العرض التوضيحي
                    </h3>
                </div>
                <div class="panel-body">
                    <h4>مرحباً <?php echo htmlspecialchars($current_user['full_name']); ?>!</h4>
                    <p>أنت مسجل دخولك بصفة: <strong><?php echo getRoleNameArabic($user_role); ?></strong></p>
                    
                    <hr>
                    
                    <h5><i class="fa fa-star"></i> مميزات النظام الموحد:</h5>
                    <ul>
                        <li><strong>عرض ديناميكي للقوائم:</strong> تظهر الميزات المتاحة حسب نوع المستخدم</li>
                        <li><strong>ألوان مميزة لكل دور:</strong> كل نوع مستخدم له لون مختلف للتمييز</li>
                        <li><strong>نظام إشعارات ذكي:</strong> إشعارات مخصصة لكل دور</li>
                        <li><strong>ملف شخصي موحد:</strong> عرض المعلومات والصلاحيات</li>
                        <li><strong>استجابة للشاشات المختلفة:</strong> يعمل بكفاءة على الهاتف والحاسوب</li>
                    </ul>
                    
                    <hr>
                    
                    <h5><i class="fa fa-list"></i> القوائم المنظمة حسب دورك:</h5>
                    
                    <?php if (hasRole(['admin'])): ?>
                    <div class="panel panel-danger">
                        <div class="panel-heading">
                            <h6><i class="fa fa-user-shield"></i> <strong>القوائم المتاحة لمدير النظام</strong></h6>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <h6><i class="fa fa-dashboard"></i> لوحات التحكم:</h6>
                                    <ul class="list-unstyled">
                                        <li>• لوحة التحكم الرئيسية</li>
                                        <li>• لوحة التحكم التشخيصية</li>
                                        <li>• عرض لوحة المدير العام</li>
                                        <li>• عرض لوحة المدير</li>
                                    </ul>
                                    
                                    <h6><i class="fa fa-users"></i> إدارة المستخدمين:</h6>
                                    <ul class="list-unstyled">
                                        <li>• إضافة مستخدم جديد</li>
                                        <li>• تعديل المستخدمين</li>
                                        <li>• إدارة التسلسل الإداري</li>
                                        <li>• إدارة المستخدمين المعطلين</li>
                                        <li>• سجل نشاط المستخدمين</li>
                                    </ul>
                                </div>
                                <div class="col-md-4">
                                    <h6><i class="fa fa-building"></i> إدارة المشاريع:</h6>
                                    <ul class="list-unstyled">
                                        <li>• عرض جميع المشاريع</li>
                                        <li>• إضافة مشروع جديد</li>
                                        <li>• تعديل المشاريع</li>
                                        <li>• متطلبات القوى العاملة</li>
                                        <li>• تعيين المشرفين للمشاريع</li>
                                        <li>• إدارة الورديات</li>
                                    </ul>
                                    
                                    <h6><i class="fa fa-database"></i> إدارة البيانات:</h6>
                                    <ul class="list-unstyled">
                                        <li>• جميع إدخالات البيانات</li>
                                        <li>• الإدخالات المعلقة</li>
                                        <li>• الإدخالات المعتمدة</li>
                                        <li>• تعديل الإدخالات</li>
                                    </ul>
                                </div>
                                <div class="col-md-4">
                                    <h6><i class="fa fa-bar-chart"></i> التقارير والإحصائيات:</h6>
                                    <ul class="list-unstyled">
                                        <li>• التقارير الشاملة</li>
                                        <li>• تقارير الأداء</li>
                                        <li>• الإحصائيات المتقدمة</li>
                                        <li>• التقارير اليومية/الشهرية</li>
                                        <li>• تصدير التقارير</li>
                                    </ul>
                                    
                                    <h6><i class="fa fa-cogs"></i> إعدادات النظام:</h6>
                                    <ul class="list-unstyled">
                                        <li>• الإعدادات العامة</li>
                                        <li>• إعدادات الأمان</li>
                                        <li>• النسخ الاحتياطي</li>
                                        <li>• سجلات النظام</li>
                                        <li>• أدوات الصيانة</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php elseif (hasRole(['director'])): ?>
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <h6><i class="fa fa-star"></i> <strong>القوائم المتاحة للمدير العام</strong></h6>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6><i class="fa fa-line-chart"></i> اللوحات التنفيذية:</h6>
                                    <ul class="list-unstyled">
                                        <li>• لوحة التحكم التنفيذية</li>
                                        <li>• مؤشرات الأداء الرئيسية</li>
                                        <li>• لوحة التحليلات المتقدمة</li>
                                        <li>• نظرة شاملة على المشاريع</li>
                                    </ul>
                                    
                                    <h6><i class="fa fa-file-text"></i> التقارير التنفيذية:</h6>
                                    <ul class="list-unstyled">
                                        <li>• التقارير التفصيلية</li>
                                        <li>• الملخص التنفيذي</li>
                                        <li>• تقرير الأداء الشامل</li>
                                        <li>• تقرير الكفاءة</li>
                                        <li>• التقرير المقارن</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6><i class="fa fa-analytics"></i> التحليلات الاستراتيجية:</h6>
                                    <ul class="list-unstyled">
                                        <li>• التحليل التنبؤي</li>
                                        <li>• تحليل الاتجاهات</li>
                                        <li>• تحليل الأداء</li>
                                        <li>• تحليل الكفاءة</li>
                                        <li>• مؤشرات النجاح</li>
                                    </ul>
                                    
                                    <h6><i class="fa fa-building"></i> إدارة المشاريع التنفيذية:</h6>
                                    <ul class="list-unstyled">
                                        <li>• نظرة عامة على المشاريع</li>
                                        <li>• أداء المشاريع</li>
                                        <li>• توزيع الموارد</li>
                                        <li>• المعالم الهامة</li>
                                        <li>• التنبيهات والمخاطر</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php elseif (hasRole(['manager'])): ?>
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <h6><i class="fa fa-users"></i> <strong>القوائم المتاحة للمدير</strong></h6>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <h6><i class="fa fa-dashboard"></i> لوحات الإدارة:</h6>
                                    <ul class="list-unstyled">
                                        <li>• لوحة التحكم الإدارية</li>
                                        <li>• لوحة إدارة الفريق</li>
                                        <li>• لوحة المهام</li>
                                    </ul>
                                    
                                    <h6><i class="fa fa-file-text"></i> إدارة الإدخالات:</h6>
                                    <ul class="list-unstyled">
                                        <li>• المعلقة للمراجعة</li>
                                        <li>• المعتمدة</li>
                                        <li>• جميع الإدخالات</li>
                                        <li>• تعديل الإدخالات</li>
                                        <li>• الموافقة/الرفض الجماعي</li>
                                    </ul>
                                </div>
                                <div class="col-md-4">
                                    <h6><i class="fa fa-users"></i> إدارة الفريق:</h6>
                                    <ul class="list-unstyled">
                                        <li>• مراقبة أداء المشرفين</li>
                                        <li>• جداول العمل</li>
                                        <li>• توزيع المهام</li>
                                        <li>• التواصل مع الفريق</li>
                                        <li>• تقييم الأداء</li>
                                    </ul>
                                    
                                    <h6><i class="fa fa-building"></i> إدارة المشاريع:</h6>
                                    <ul class="list-unstyled">
                                        <li>• مشاريعي</li>
                                        <li>• القوى العاملة المطلوبة</li>
                                        <li>• الورديات والمناوبات</li>
                                    </ul>
                                </div>
                                <div class="col-md-4">
                                    <h6><i class="fa fa-bar-chart"></i> التقارير الإدارية:</h6>
                                    <ul class="list-unstyled">
                                        <li>• التقرير اليومي</li>
                                        <li>• التقرير الأسبوعي</li>
                                        <li>• التقرير الشهري</li>
                                        <li>• تقرير النقص</li>
                                        <li>• تقرير الانحرافات</li>
                                    </ul>
                                    
                                    <h6><i class="fa fa-tools"></i> الأدوات الإدارية:</h6>
                                    <ul class="list-unstyled">
                                        <li>• رفع الملفات</li>
                                        <li>• حاسبة القوى العاملة</li>
                                        <li>• إدارة الإشعارات</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php elseif (hasRole(['section_head'])): ?>
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            <h6><i class="fa fa-sitemap"></i> <strong>القوائم المتاحة لرئيس القسم</strong></h6>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6><i class="fa fa-dashboard"></i> لوحة القسم:</h6>
                                    <ul class="list-unstyled">
                                        <li>• لوحة التحكم</li>
                                        <li>• نظرة شاملة على القسم</li>
                                        <li>• مهام القسم</li>
                                    </ul>
                                    
                                    <h6><i class="fa fa-building"></i> إدارة القسم:</h6>
                                    <ul class="list-unstyled">
                                        <li>• مراقبة المشاريع</li>
                                        <li>• إدارة فرق العمل</li>
                                        <li>• جدولة الورديات</li>
                                        <li>• خطة العمل اليومية</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6><i class="fa fa-users"></i> إدارة الفرق:</h6>
                                    <ul class="list-unstyled">
                                        <li>• المشرفين التابعين</li>
                                        <li>• توزيع المهام</li>
                                        <li>• التواصل مع الفرق</li>
                                        <li>• تقييم الأداء</li>
                                        <li>• إنجازات الفريق</li>
                                    </ul>
                                    
                                    <h6><i class="fa fa-bar-chart"></i> تقارير القسم:</h6>
                                    <ul class="list-unstyled">
                                        <li>• التقرير اليومي</li>
                                        <li>• التقرير الأسبوعي</li>
                                        <li>• تقرير أداء الفرق</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php elseif (hasRole(['sub_admin'])): ?>
                    <div class="panel panel-warning">
                        <div class="panel-heading">
                            <h6><i class="fa fa-user-cog"></i> <strong>القوائم المتاحة لمساعد الإدارة</strong></h6>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6><i class="fa fa-dashboard"></i> لوحة مساعد الإدارة:</h6>
                                    <ul class="list-unstyled">
                                        <li>• لوحة التحكم</li>
                                        <li>• المهام المخصصة</li>
                                        <li>• الإشعارات الهامة</li>
                                    </ul>
                                    
                                    <h6><i class="fa fa-database"></i> مساعدة إدارة البيانات:</h6>
                                    <ul class="list-unstyled">
                                        <li>• جميع الإدخالات</li>
                                        <li>• الإدخالات المعلقة</li>
                                        <li>• الإدخالات المعتمدة</li>
                                        <li>• مساعدة في المراجعة</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6><i class="fa fa-users"></i> دعم المستخدمين:</h6>
                                    <ul class="list-unstyled">
                                        <li>• الرد على الاستفسارات</li>
                                        <li>• المساعدة التقنية</li>
                                        <li>• إدارة الدليل</li>
                                        <li>• سجل الاتصالات</li>
                                    </ul>
                                    
                                    <h6><i class="fa fa-bar-chart"></i> التقارير المساعدة:</h6>
                                    <ul class="list-unstyled">
                                        <li>• التقارير الأساسية</li>
                                        <li>• تقارير الأنشطة</li>
                                        <li>• التقارير اليومية</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php elseif (hasRole(['supervisor'])): ?>
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h6><i class="fa fa-user"></i> <strong>القوائم المتاحة للمشرف</strong></h6>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6><i class="fa fa-dashboard"></i> لوحة المشرف:</h6>
                                    <ul class="list-unstyled">
                                        <li>• الصفحة الرئيسية</li>
                                        <li>• مهام اليوم</li>
                                        <li>• الإشعارات</li>
                                    </ul>
                                    
                                    <h6><i class="fa fa-edit"></i> العمليات اليومية:</h6>
                                    <ul class="list-unstyled">
                                        <li>• إدخال بيانات جديد</li>
                                        <li>• إدخالات اليوم</li>
                                        <li>• تسجيل الحضور</li>
                                        <li>• عدد الأفراد</li>
                                        <li>• نقاط الأمان</li>
                                    </ul>
                                    
                                    <h6><i class="fa fa-history"></i> سجلاتي:</h6>
                                    <ul class="list-unstyled">
                                        <li>• جميع إدخالاتي</li>
                                        <li>• الإدخالات المعتمدة</li>
                                        <li>• الإدخالات المعلقة</li>
                                        <li>• الإدخالات المرفوضة</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6><i class="fa fa-file-text"></i> التقارير الشخصية:</h6>
                                    <ul class="list-unstyled">
                                        <li>• تقريري اليومي</li>
                                        <li>• تقريري الأسبوعي</li>
                                        <li>• إحصائيات أدائي</li>
                                        <li>• إنجازاتي</li>
                                    </ul>
                                    
                                    <h6><i class="fa fa-tools"></i> أدواتي الشخصية:</h6>
                                    <ul class="list-unstyled">
                                        <li>• رفع الصور</li>
                                        <li>• رفع المستندات</li>
                                        <li>• حاسبة القوى العاملة</li>
                                        <li>• منبه الوردية</li>
                                        <li>• أرقام هامة</li>
                                        <li>• طلب المساعدة</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <hr>
                    
                    <h5><i class="fa fa-palette"></i> نظام الألوان حسب الدور:</h5>
                    <div class="row">
                        <div class="col-md-2">
                            <div class="panel panel-default">
                                <div class="panel-heading" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); color: white;">
                                    <strong>مدير النظام</strong>
                                </div>
                                <div class="panel-body text-center">
                                    <small>أحمر</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-2">
                            <div class="panel panel-default">
                                <div class="panel-heading" style="background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%); color: white;">
                                    <strong>مدير عام</strong>
                                </div>
                                <div class="panel-body text-center">
                                    <small>رمادي داكن</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-2">
                            <div class="panel panel-default">
                                <div class="panel-heading" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                                    <strong>مدير</strong>
                                </div>
                                <div class="panel-body text-center">
                                    <small>بنفسجي</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-2">
                            <div class="panel panel-default">
                                <div class="panel-heading" style="background: linear-gradient(135deg, #16a085 0%, #27ae60 100%); color: white;">
                                    <strong>رئيس قسم</strong>
                                </div>
                                <div class="panel-body text-center">
                                    <small>أخضر</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-2">
                            <div class="panel panel-default">
                                <div class="panel-heading" style="background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); color: white;">
                                    <strong>مساعد إدارة</strong>
                                </div>
                                <div class="panel-body text-center">
                                    <small>برتقالي</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-2">
                            <div class="panel panel-default">
                                <div class="panel-heading" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                                    <strong>مشرف</strong>
                                </div>
                                <div class="panel-body text-center">
                                    <small>أزرق</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h5><i class="fa fa-cog"></i> اختبار الوظائف:</h5>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-primary" onclick="showProfileModal()">
                            <i class="fa fa-user"></i> عرض الملف الشخصي
                        </button>
                        
                        <button type="button" class="btn btn-info" onclick="showNotifications()">
                            <i class="fa fa-bell"></i> عرض الإشعارات
                        </button>
                        
                        <button type="button" class="btn btn-success" onclick="showHelp()">
                            <i class="fa fa-question-circle"></i> عرض المساعدة
                        </button>
                        
                        <button type="button" class="btn btn-warning" onclick="testDropdowns()">
                            <i class="fa fa-list"></i> اختبار القوائم المنسدلة
                        </button>
                    </div>
                    
                    <hr>
                    
                    <h5><i class="fa fa-info-circle"></i> معلومات تقنية:</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <tr>
                                <td><strong>دور المستخدم الحالي:</strong></td>
                                <td><?php echo $user_role; ?></td>
                            </tr>
                            <tr>
                                <td><strong>اسم المستخدم:</strong></td>
                                <td><?php echo htmlspecialchars($current_user['username']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>المسار الأساسي:</strong></td>
                                <td><?php echo $base_path; ?></td>
                            </tr>
                            <tr>
                                <td><strong>في مجلد frontend:</strong></td>
                                <td><?php echo $is_in_frontend ? 'نعم' : 'لا'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>مسار الأصول (Assets):</strong></td>
                                <td><?php echo $assets_path; ?></td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fa fa-lightbulb-o"></i>
                        <strong>نصيحة:</strong> قم بتسجيل الدخول بأدوار مختلفة لرؤية كيفية تغير النظام حسب كل دور.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Test function for dropdowns
function testDropdowns() {
    var dropdowns = $('.dropdown').length;
    alert('يوجد ' + dropdowns + ' قائمة منسدلة في الصفحة.\n\nجرب النقر على القوائم المختلفة لاختبار وظائفها.');
}

// Add some demo functionality
$(document).ready(function() {
    // Highlight current user role in the color scheme section
    var userRole = '<?php echo $user_role; ?>';
    console.log('Current user role:', userRole);
    
    // Show welcome message
    setTimeout(function() {
        if (confirm('مرحباً! هل تريد عرض جولة سريعة على النظام الموحد؟')) {
            showHelp();
        }
    }, 1000);
});
</script>

<?php
// Close the HTML properly
echo '</body></html>';
?>
