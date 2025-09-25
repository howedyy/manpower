<?php
require_once '../includes/auth.php';

// Require admin role
requireRole(['admin']);

$current_user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة مستخدم جديد - نظام تتبع القوى العاملة</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/css/arabic-style.css">
    <link rel="stylesheet" href="../assets/css/responsive-enhancements.css">
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <!-- Page Header -->
                <div class="page-header">
                    <div class="row">
                        <div class="col-md-8">
                            <h1 class="page-title">
                                <i class="fa fa-user-plus"></i>
                                إضافة مستخدم جديد
                            </h1>
                            <p class="lead">إنشاء حساب مستخدم جديد في النظام</p>
                        </div>
                        <div class="col-md-4 text-left">
                            <a href="admin_dashboard.php" class="btn btn-default btn-lg">
                                <i class="fa fa-arrow-left"></i> العودة للوحة التحكم
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Alert Messages (will be populated by JavaScript) -->
                <div id="alert-container"></div>
            </div>
        </div>
        
        <div class="row">
            <!-- Add User Form -->
            <div class="col-md-8 col-md-offset-2">
                <div class="form-section">
                    <h3><i class="fa fa-user-plus"></i> بيانات المستخدم الجديد</h3>
                    
                    <form id="addUserForm">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="full_name">الاسم الكامل *</label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="full_name" 
                                           name="full_name" 
                                           required
                                           placeholder="أدخل الاسم الكامل">
                                    <small class="text-muted">مثال: أحمد محمد العلي</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="username">اسم المستخدم *</label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="username" 
                                           name="username" 
                                           required
                                           placeholder="أدخل اسم المستخدم">
                                    <small class="text-muted">يجب أن يكون فريدًا (أحرف إنجليزية وأرقام فقط)</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">البريد الإلكتروني *</label>
                                    <input type="email" 
                                           class="form-control" 
                                           id="email" 
                                           name="email" 
                                           required
                                           placeholder="example@company.com">
                                    <small class="text-muted">سيستخدم لتسجيل الدخول والإشعارات</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password">كلمة المرور *</label>
                                    <input type="password" 
                                           class="form-control" 
                                           id="password" 
                                           name="password" 
                                           required
                                           minlength="6"
                                           placeholder="أدخل كلمة مرور قوية">
                                    <small class="text-muted">6 أحرف على الأقل، يُنصح بمزج أحرف وأرقام</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="role">الدور *</label>
                                    <select class="form-control" id="role" name="role" required>
                                        <option value="">اختر الدور</option>
                                        <option value="supervisor">مشرف</option>
                                        <option value="manager">مدير</option>
                                        <option value="director">مدير عام</option>
                                        <option value="admin">مدير النظام</option>
                                    </select>
                                    <small class="text-muted">يحدد صلاحيات المستخدم في النظام</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group" id="project-group" style="display: none;">
                                    <label for="assigned_project_id">المشروع المخصص *</label>
                                    <select class="form-control" id="assigned_project_id" name="assigned_project_id">
                                        <option value="">اختر المشروع</option>
                                        <!-- Will be populated by JavaScript -->
                                    </select>
                                    <small class="text-muted">مطلوب للمشرفين والمديرين</small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Manager Selection Row -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group" id="manager-group" style="display: none;">
                                    <label for="manager_id">المدير المباشر *</label>
                                    <select class="form-control" id="manager_id" name="manager_id">
                                        <option value="">اختر المدير المباشر</option>
                                        <!-- Will be populated by JavaScript -->
                                    </select>
                                    <small class="text-muted">المشرفون يتبعون المديرين، والمديرون يتبعون المدير العام</small>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <!-- Debug Panel (remove in production) -->
                        <div class="alert alert-info" id="debug-panel" style="display: none;">
                            <h5>معلومات التشخيص:</h5>
                            <p><strong>عدد المشاريع المتاحة:</strong> <?php echo count($projects); ?></p>
                            <p><strong>المشاريع:</strong> 
                                <?php if (!empty($projects)): ?>
                                    <?php foreach ($projects as $p): ?>
                                        <?php echo htmlspecialchars($p['project_name']); ?>,
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    لا توجد مشاريع
                                <?php endif; ?>
                            </p>
                            <p id="js-debug">اختبار JavaScript...</p>
                        </div>
                        
                        <button type="button" class="btn btn-warning btn-sm" onclick="toggleDebug()">
                            <i class="fa fa-bug"></i> عرض معلومات التشخيص
                        </button>
                        
                        <hr>
                        
                        <!-- Action Buttons -->
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                                        <i class="fa fa-save"></i> حفظ المستخدم
                                    </button>
                                </div>
                                <div class="col-md-3">
                                    <button type="reset" class="btn btn-warning btn-lg btn-block">
                                        <i class="fa fa-refresh"></i> إعادة تعيين
                                    </button>
                                </div>
                                <div class="col-md-3">
                                    <a href="admin_dashboard.php" class="btn btn-default btn-lg btn-block">
                                        <i class="fa fa-times"></i> إلغاء
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Role Information Panel -->
        <div class="row">
            <div class="col-md-12">
                <div class="form-section">
                    <h4><i class="fa fa-info-circle"></i> معلومات عن الأدوار</h4>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="role-info">
                                <h5><i class="fa fa-user-secret text-info"></i> مشرف</h5>
                                <ul>
                                    <li>إدخال بيانات القوى العاملة</li>
                                    <li>مراقبة مشروع واحد مخصص</li>
                                    <li>تقديم التقارير اليومية</li>
                                    <li><strong>يتطلب تخصيص مشروع</strong></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="role-info">
                                <h5><i class="fa fa-user-circle text-warning"></i> مدير</h5>
                                <ul>
                                    <li>مراجعة وموافقة البيانات</li>
                                    <li>إدارة عدة مشاريع</li>
                                    <li>تصدير التقارير</li>
                                    <li><strong>يتطلب تخصيص مشروع</strong></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="role-info">
                                <h5><i class="fa fa-building text-success"></i> مدير عام</h5>
                                <ul>
                                    <li>عرض جميع البيانات المعتمدة</li>
                                    <li>تقارير إدارية شاملة</li>
                                    <li>إشراف عام على النظام</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="role-info">
                                <h5><i class="fa fa-shield text-danger"></i> مدير النظام</h5>
                                <ul>
                                    <li>إدارة المستخدمين</li>
                                    <li>إعدادات النظام</li>
                                    <li>صلاحية كاملة</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../assets/js/jquery.min.js"></script>
    <script>
        // Fallback to CDN if local jQuery fails
        if (typeof jQuery === 'undefined') {
            document.write('<script src="https://code.jquery.com/jquery-3.6.0.min.js"><\/script>');
            console.log('Loading jQuery from CDN as fallback');
        }
    </script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script>
        // Wait for everything to load
        jQuery(document).ready(function($) {
            console.log('jQuery loaded successfully:', typeof $ !== 'undefined');
            console.log('jQuery version:', $.fn.jquery);
            
            // Debug: Check if elements exist
            console.log('Role select found:', $('#role').length > 0);
            console.log('Project group found:', $('#project-group').length > 0);
            console.log('Projects available:', $('#assigned_project_id option').length);
            
            // Show/hide project selection and manager selection based on role
            $('#role').on('change', function() {
                var selectedRole = $(this).val();
                var projectGroup = $('#project-group');
                var projectSelect = $('#assigned_project_id');
                var managerGroup = $('#manager-group');
                var managerSelect = $('#manager_id');
                var managersGroup = $('#managers-group');
                var directorsGroup = $('#directors-group');
                
                console.log('Role changed to:', selectedRole);
                
                // Clear any existing styles and classes
                projectGroup.removeClass('hidden').removeAttr('style');
                managerGroup.removeClass('hidden').removeAttr('style');
                
                if (selectedRole === 'supervisor') {
                    // Supervisor: Show project and manager selection (managers only)
                    projectGroup.show().css('display', 'block');
                    projectSelect.prop('required', true);
                    managerGroup.show().css('display', 'block');
                    managerSelect.prop('required', true);
                    managersGroup.show();
                    directorsGroup.hide();
                    console.log('✅ Supervisor: Project and Manager (managers) SHOWN');
                } else if (selectedRole === 'manager') {
                    // Manager: Show project and manager selection (directors only)
                    projectGroup.show().css('display', 'block');
                    projectSelect.prop('required', true);
                    managerGroup.show().css('display', 'block');
                    managerSelect.prop('required', true);
                    managersGroup.hide();
                    directorsGroup.show();
                    console.log('✅ Manager: Project and Manager (directors) SHOWN');
                } else if (selectedRole === 'director' || selectedRole === 'admin' || selectedRole === '') {
                    // Director/Admin: Hide both project and manager selection
                    projectGroup.hide().css('display', 'none');
                    projectSelect.val('').prop('required', false);
                    managerGroup.hide().css('display', 'none');
                    managerSelect.val('').prop('required', false);
                    managersGroup.hide();
                    directorsGroup.hide();
                    console.log('✅ Director/Admin: Project and Manager HIDDEN');
                } else {
                    // Default case - hide both
                    projectGroup.hide().css('display', 'none');
                    projectSelect.val('').prop('required', false);
                    managerGroup.hide().css('display', 'none');
                    managerSelect.val('').prop('required', false);
                    managersGroup.hide();
                    directorsGroup.hide();
                    console.log('✅ Unknown role: Project and Manager HIDDEN');
                }
                
                // Debug: Check final state
                setTimeout(function() {
                    var isVisible = projectGroup.is(':visible');
                    var isRequired = projectSelect.prop('required');
                    console.log('Final state - Visible:', isVisible, 'Required:', isRequired);
                }, 100);
            });
            
            // Trigger change event on page load to show/hide project field
            $('#role').trigger('change');
            
            // Update debug panel
            function updateDebugPanel() {
                var currentRole = $('#role').val();
                var isProjectVisible = $('#project-group').is(':visible');
                var isProjectRequired = $('#assigned_project_id').prop('required');
                var projectValue = $('#assigned_project_id').val();
                
                $('#js-debug').html('jQuery متاح: ' + (typeof $ !== 'undefined' ? 'نعم' : 'لا') + 
                                   '<br>إصدار jQuery: ' + (typeof $.fn !== 'undefined' ? $.fn.jquery : 'غير متاح') +
                                   '<br>عناصر الدور: ' + $('#role').length +
                                   '<br>عناصر المشروع: ' + $('#assigned_project_id option').length +
                                   '<br><strong>الدور الحالي:</strong> ' + (currentRole || 'لم يتم اختيار') +
                                   '<br><strong>المشروع ظاهر:</strong> ' + (isProjectVisible ? 'نعم' : 'لا') +
                                   '<br><strong>المشروع مطلوب:</strong> ' + (isProjectRequired ? 'نعم' : 'لا') +
                                   '<br><strong>قيمة المشروع:</strong> ' + (projectValue || 'فارغ'));
            }
            
            updateDebugPanel();
            
            // Update debug panel when role changes
            $('#role').on('change', function() {
                setTimeout(updateDebugPanel, 200);
            });
            
            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                if (typeof $ !== 'undefined') {
                    $('.alert').fadeOut();
                }
            }, 5000);
            
            // Form validation
            $('#addUserForm').on('submit', function(e) {
                console.log('Form submission started');
                var isValid = true;
                var errors = [];
                
                // Debug: Check form values
                console.log('Role selected:', $('#role').val());
                console.log('Project dropdown visible:', $('#project-group').is(':visible'));
                console.log('Project selected:', $('#assigned_project_id').val());
                console.log('Project required:', $('#assigned_project_id').prop('required'));
                
                // Check required fields
                $(this).find('[required]').each(function() {
                    var fieldName = $(this).attr('name') || $(this).attr('id');
                    var fieldValue = $(this).val() ? $(this).val().trim() : '';
                    console.log('Checking field:', fieldName, 'Value:', fieldValue, 'Required:', $(this).prop('required'));
                    
                    if (!fieldValue) {
                        isValid = false;
                        $(this).addClass('has-error');
                        errors.push('الحقل ' + fieldName + ' مطلوب');
                    } else {
                        $(this).removeClass('has-error');
                    }
                });
                
                // Password strength check
                var password = $('#password').val();
                if (password && password.length < 6) {
                    isValid = false;
                    $('#password').addClass('has-error');
                    errors.push('كلمة المرور يجب أن تكون 6 أحرف على الأقل');
                }
                
                // Email validation
                var email = $('#email').val();
                var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (email && !emailRegex.test(email)) {
                    isValid = false;
                    $('#email').addClass('has-error');
                    errors.push('البريد الإلكتروني غير صحيح');
                }
                
                // Username validation
                var username = $('#username').val();
                var usernameRegex = /^[a-zA-Z0-9_]+$/;
                if (username && !usernameRegex.test(username)) {
                    isValid = false;
                    $('#username').addClass('has-error');
                    errors.push('اسم المستخدم يجب أن يحتوي على أحرف إنجليزية وأرقام فقط');
                }
                
                if (!isValid) {
                    e.preventDefault();
                    console.log('Form validation failed. Errors:', errors);
                    alert('يرجى تصحيح الأخطاء التالية:\n• ' + [...new Set(errors)].join('\n• '));
                } else {
                    console.log('Form validation passed, submitting form');
                }
            });
            
            // Real-time validation feedback
            $('#password').on('input', function() {
                var password = $(this).val();
                var feedback = $(this).siblings('.text-muted');
                
                if (password.length < 6) {
                    $(this).addClass('has-error');
                    feedback.html('<span class="text-danger">كلمة المرور قصيرة جداً</span>');
                } else if (password.length < 8) {
                    $(this).removeClass('has-error');
                    feedback.html('<span class="text-warning">كلمة مرور متوسطة القوة</span>');
                } else {
                    $(this).removeClass('has-error');
                    feedback.html('<span class="text-success">كلمة مرور قوية</span>');
                }
            });
            
            $('#email').on('blur', function() {
                var email = $(this).val();
                var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                var feedback = $(this).siblings('.text-muted');
                
                if (email && !emailRegex.test(email)) {
                    $(this).addClass('has-error');
                    feedback.html('<span class="text-danger">البريد الإلكتروني غير صحيح</span>');
                } else {
                    $(this).removeClass('has-error');
                    feedback.html('سيستخدم لتسجيل الدخول والإشعارات');
                }
            });
            
            $('#username').on('blur', function() {
                var username = $(this).val();
                var usernameRegex = /^[a-zA-Z0-9_]+$/;
                var feedback = $(this).siblings('.text-muted');
                
                if (username && !usernameRegex.test(username)) {
                    $(this).addClass('has-error');
                    feedback.html('<span class="text-danger">يجب أن يحتوي على أحرف إنجليزية وأرقام فقط</span>');
                } else {
                    $(this).removeClass('has-error');
                    feedback.html('يجب أن يكون فريدًا (أحرف إنجليزية وأرقام فقط)');
                }
            });
        });
        
        // Fallback for browsers without jQuery
        if (typeof $ === 'undefined') {
            console.error('jQuery failed to load, using vanilla JavaScript fallback');
            document.addEventListener('DOMContentLoaded', function() {
                var roleSelect = document.getElementById('role');
                var projectGroup = document.getElementById('project-group');
                var projectSelect = document.getElementById('assigned_project_id');
                
                function toggleProjectGroup() {
                    var selectedRole = roleSelect.value;
                    console.log('Vanilla JS - Role changed to:', selectedRole);
                    
                    if (selectedRole === 'supervisor' || selectedRole === 'manager') {
                        projectGroup.style.display = 'block';
                        projectSelect.required = true;
                        console.log('Vanilla JS - Project dropdown SHOWN for ' + selectedRole);
                    } else {
                        projectGroup.style.display = 'none';
                        projectSelect.value = '';
                        projectSelect.required = false;
                        console.log('Vanilla JS - Project dropdown HIDDEN for ' + selectedRole);
                    }
                }
                
                roleSelect.addEventListener('change', toggleProjectGroup);
                toggleProjectGroup(); // Initialize on load
            });
        }
        
        // Debug toggle function
        function toggleDebug() {
            var panel = document.getElementById('debug-panel');
            if (panel.style.display === 'none' || panel.style.display === '') {
                panel.style.display = 'block';
            } else {
                panel.style.display = 'none';
            }
        }
    </script>
    
    <style>
        .page-header {
            border-bottom: 3px solid #3498db;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .form-section {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .role-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            border-left: 4px solid #3498db;
            margin-bottom: 20px;
        }
        
        .role-info h5 {
            margin-top: 0;
            color: #2c3e50;
        }
        
        .role-info ul {
            margin: 0;
            padding-left: 20px;
        }
        
        .role-info li {
            color: #7f8c8d;
            margin-bottom: 5px;
        }
        
        .has-error .form-control {
            border-color: #e74c3c;
            box-shadow: inset 0 1px 1px rgba(0,0,0,.075), 0 0 6px rgba(231, 76, 60, 0.6);
        }
        
        .btn-lg {
            padding: 12px 20px;
            font-size: 16px;
        }
        
        .alert {
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        /* Ensure project dropdown hides properly */
        #project-group.hidden,
        #project-group[style*="display: none"] {
            display: none !important;
            visibility: hidden !important;
        }
        
        #project-group {
            transition: all 0.3s ease;
        }
        
        /* Debug styles for testing */
        .debug-visible {
            border: 2px solid green !important;
            background-color: rgba(0, 255, 0, 0.1) !important;
        }
        
        .debug-hidden {
            border: 2px solid red !important;
            background-color: rgba(255, 0, 0, 0.1) !important;
        }
        
        @media (max-width: 768px) {
            .col-md-offset-2 {
                margin-left: 0;
            }
            
            .form-section {
                padding: 20px;
            }
            
            .btn-lg {
                margin-bottom: 10px;
            }
        }
    </style>

    <!-- API Client -->
    <script src="../assets/js/api-client.js"></script>
    
    <script>
        // Add User Page JavaScript with APIs
        class AddUserPage {
            constructor() {
                this.projects = [];
                this.managers = [];
                this.directors = [];
                this.init();
            }

            async init() {
                await this.loadData();
                this.setupEventListeners();
                this.updateFormVisibility();
            }

            async loadData() {
                try {
                    // Load projects, managers, and directors from APIs
                    const [projectsResponse, managersResponse, directorsResponse] = await Promise.all([
                        api.getProjects(),
                        api.getUsers('manager'),
                        api.getUsers('director')
                    ]);

                    if (projectsResponse.success) {
                        this.projects = projectsResponse.data;
                        this.populateProjects();
                    }

                    if (managersResponse.success) {
                        this.managers = managersResponse.data;
                    }

                    if (directorsResponse.success) {
                        this.directors = directorsResponse.data;
                    }

                    console.log('Data loaded:', {
                        projects: this.projects.length,
                        managers: this.managers.length,
                        directors: this.directors.length
                    });

                } catch (error) {
                    console.error('Error loading data:', error);
                    this.showAlert('خطأ في تحميل البيانات', 'danger');
                }
            }

            populateProjects() {
                const projectSelect = document.getElementById('assigned_project_id');
                // Clear existing options except the first one
                projectSelect.innerHTML = '<option value="">اختر المشروع</option>';
                
                this.projects.forEach(project => {
                    const option = document.createElement('option');
                    option.value = project.id;
                    option.textContent = project.project_name;
                    projectSelect.appendChild(option);
                });
            }

            populateManagers(role) {
                const managerSelect = document.getElementById('manager_id');
                managerSelect.innerHTML = '<option value="">اختر المدير المباشر</option>';

                if (role === 'supervisor') {
                    // Show managers for supervisors
                    this.managers.forEach(manager => {
                        const option = document.createElement('option');
                        option.value = manager.id;
                        option.textContent = manager.full_name;
                        managerSelect.appendChild(option);
                    });
                } else if (role === 'manager') {
                    // Show directors for managers
                    this.directors.forEach(director => {
                        const option = document.createElement('option');
                        option.value = director.id;
                        option.textContent = director.full_name;
                        managerSelect.appendChild(option);
                    });
                }
            }

            setupEventListeners() {
                // Role change handler
                document.getElementById('role').addEventListener('change', (e) => {
                    this.handleRoleChange(e.target.value);
                });

                // Form submit handler
                document.getElementById('addUserForm').addEventListener('submit', (e) => {
                    e.preventDefault();
                    this.handleFormSubmit(e.target);
                });

                // Reset button handler
                document.querySelector('button[type="reset"]').addEventListener('click', () => {
                    this.resetForm();
                });
            }

            handleRoleChange(role) {
                const projectGroup = document.getElementById('project-group');
                const managerGroup = document.getElementById('manager-group');
                const projectSelect = document.getElementById('assigned_project_id');
                const managerSelect = document.getElementById('manager_id');

                if (role === 'supervisor' || role === 'manager') {
                    // Show project and manager selection
                    projectGroup.style.display = 'block';
                    managerGroup.style.display = 'block';
                    projectSelect.required = true;
                    managerSelect.required = true;
                    
                    // Populate managers based on role
                    this.populateManagers(role);
                } else {
                    // Hide project and manager selection
                    projectGroup.style.display = 'none';
                    managerGroup.style.display = 'none';
                    projectSelect.required = false;
                    managerSelect.required = false;
                    projectSelect.value = '';
                    managerSelect.value = '';
                }
            }

            updateFormVisibility() {
                // Call this on page load to set initial state
                const role = document.getElementById('role').value;
                this.handleRoleChange(role);
            }

            async handleFormSubmit(form) {
                try {
                    const submitButton = form.querySelector('button[type="submit"]');
                    const originalText = submitButton.innerHTML;
                    
                    // Show loading state
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="fa fa-spinner fa-spin"></i> جاري الحفظ...';

                    // Prepare form data
                    const formData = new FormData(form);
                    const userData = {};
                    
                    for (let [key, value] of formData.entries()) {
                        userData[key] = value;
                    }

                    // Validate required fields
                    if (!this.validateForm(userData)) {
                        return;
                    }

                    // Submit via API
                    const response = await api.createUser(userData);

                    if (response.success) {
                        this.showAlert('تم إنشاء المستخدم بنجاح', 'success');
                        this.resetForm();
                    } else {
                        this.showAlert(response.message || 'حدث خطأ أثناء إنشاء المستخدم', 'danger');
                    }

                } catch (error) {
                    console.error('Form submit error:', error);
                    this.showAlert('خطأ في إرسال البيانات', 'danger');
                } finally {
                    // Reset button state
                    const submitButton = form.querySelector('button[type="submit"]');
                    submitButton.disabled = false;
                    submitButton.innerHTML = '<i class="fa fa-save"></i> حفظ المستخدم';
                }
            }

            validateForm(userData) {
                const errors = [];

                if (!userData.username) {
                    errors.push('اسم المستخدم مطلوب');
                }

                if (!userData.email || !this.isValidEmail(userData.email)) {
                    errors.push('البريد الإلكتروني غير صحيح');
                }

                if (!userData.password || userData.password.length < 6) {
                    errors.push('كلمة المرور يجب أن تكون 6 أحرف على الأقل');
                }

                if (!userData.full_name) {
                    errors.push('الاسم الكامل مطلوب');
                }

                if (!userData.role) {
                    errors.push('الدور مطلوب');
                }

                if ((userData.role === 'supervisor' || userData.role === 'manager') && !userData.assigned_project_id) {
                    errors.push('يجب اختيار مشروع للمشرف أو المدير');
                }

                if ((userData.role === 'supervisor' || userData.role === 'manager') && !userData.manager_id) {
                    errors.push('يجب اختيار مدير للمشرف أو المدير');
                }

                if (errors.length > 0) {
                    this.showAlert(errors.join('<br>'), 'danger');
                    return false;
                }

                return true;
            }

            isValidEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            }

            resetForm() {
                document.getElementById('addUserForm').reset();
                this.updateFormVisibility();
                this.clearAlerts();
            }

            showAlert(message, type = 'info') {
                const alertContainer = document.getElementById('alert-container');
                const alertClass = type === 'danger' ? 'alert-danger' : 
                                 type === 'success' ? 'alert-success' : 
                                 type === 'warning' ? 'alert-warning' : 'alert-info';

                const alertHTML = `
                    <div class="alert ${alertClass} alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fa ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
                        ${message}
                    </div>
                `;

                alertContainer.innerHTML = alertHTML;

                // Auto-hide success messages after 5 seconds
                if (type === 'success') {
                    setTimeout(() => {
                        this.clearAlerts();
                    }, 5000);
                }

                // Scroll to top to show alert
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            clearAlerts() {
                document.getElementById('alert-container').innerHTML = '';
            }
        }

        // Initialize when DOM is ready and API client is available
        document.addEventListener('DOMContentLoaded', () => {
            // Wait a bit for API client to initialize
            setTimeout(() => {
                if (window.api) {
                    window.addUserPage = new AddUserPage();
                } else {
                    console.error('API client not available');
                }
            }, 500);
        });
    </script>
</body>
</html>
