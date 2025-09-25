<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require admin role
requireRole(['admin']);

$current_user = getCurrentUser();

// Get user ID from URL
$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$user_id) {
    header('Location: admin_dashboard.php?error=معرف المستخدم غير صحيح');
    exit;
}

// Get user data
try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        header('Location: admin_dashboard.php?error=المستخدم غير موجود');
        exit;
    }
} catch (Exception $e) {
    header('Location: admin_dashboard.php?error=خطأ في قاعدة البيانات');
    exit;
}

// Handle user update
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error_message = 'خطأ في التحقق من الأمان';
    } else {
        if ($_POST['action'] === 'update_user') {
            $username = sanitizeInput($_POST['username']);
            $email = sanitizeInput($_POST['email']);
            $full_name = sanitizeInput($_POST['full_name']);
            $role = $_POST['role'];
            $assigned_project_id = $_POST['assigned_project_id'] ?: null;
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            
            // Validate input
            $errors = [];
            if (empty($username)) {
                $errors[] = 'اسم المستخدم مطلوب';
            }
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'البريد الإلكتروني غير صحيح';
            }
            if (empty($full_name)) {
                $errors[] = 'الاسم الكامل مطلوب';
            }
            if (empty($role)) {
                $errors[] = 'الدور مطلوب';
            }
            if (($role === 'supervisor' || $role === 'manager') && empty($assigned_project_id)) {
                $errors[] = 'يجب اختيار مشروع للمشرف أو المدير';
            }
            
            if (empty($errors)) {
                try {
                    // Check if username or email already exists (excluding current user)
                    $checkStmt = $pdo->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
                    $checkStmt->execute([$username, $email, $user_id]);
                    if ($checkStmt->fetch()) {
                        $error_message = 'اسم المستخدم أو البريد الإلكتروني موجود بالفعل';
                    } else {
                        // Update user
                        $updateStmt = $pdo->prepare("
                            UPDATE users 
                            SET username = ?, email = ?, full_name = ?, role = ?, assigned_project_id = ?, is_active = ?
                            WHERE id = ?
                        ");
                        
                        $result = $updateStmt->execute([
                            $username, $email, $full_name, $role, $assigned_project_id, $is_active, $user_id
                        ]);
                        
                        if ($result) {
                            $success_message = 'تم تحديث بيانات المستخدم بنجاح';
                            // Refresh user data
                            $stmt->execute([$user_id]);
                            $user = $stmt->fetch();
                        } else {
                            $error_message = 'فشل في تحديث بيانات المستخدم';
                        }
                    }
                } catch (Exception $e) {
                    $error_message = 'حدث خطأ في النظام';
                    error_log("Update user error: " . $e->getMessage());
                }
            } else {
                $error_message = implode('<br>', $errors);
            }
        }
    }
}

// Get projects for dropdown
$projects = getAllProjects();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المستخدم - نظام تتبع القوى العاملة</title>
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
                                <i class="fa fa-user-edit"></i>
                                تعديل المستخدم: <?php echo htmlspecialchars($user['full_name']); ?>
                            </h1>
                            <p class="lead">تحديث بيانات المستخدم في النظام</p>
                        </div>
                        <div class="col-md-4 text-left">
                            <a href="admin_dashboard.php" class="btn btn-default btn-lg">
                                <i class="fa fa-arrow-left"></i> العودة للوحة التحكم
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Alert Messages -->
                <?php if (!empty($success_message)): ?>
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fa fa-check-circle"></i> <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fa fa-exclamation-circle"></i> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="row">
            <!-- Edit User Form -->
            <div class="col-md-8 col-md-offset-2">
                <div class="form-section">
                    <h3><i class="fa fa-user-edit"></i> تحديث بيانات المستخدم</h3>
                    
                    <form method="POST" action="" id="editUserForm">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <input type="hidden" name="action" value="update_user">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="full_name">الاسم الكامل *</label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="full_name" 
                                           name="full_name" 
                                           value="<?php echo htmlspecialchars($user['full_name']); ?>"
                                           required
                                           placeholder="أدخل الاسم الكامل">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="username">اسم المستخدم *</label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="username" 
                                           name="username" 
                                           value="<?php echo htmlspecialchars($user['username']); ?>"
                                           required
                                           placeholder="أدخل اسم المستخدم">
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
                                           value="<?php echo htmlspecialchars($user['email']); ?>"
                                           required
                                           placeholder="example@company.com">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="role">الدور *</label>
                                    <select class="form-control" id="role" name="role" required>
                                        <option value="">اختر الدور</option>
                                        <option value="supervisor" <?php echo ($user['role'] === 'supervisor') ? 'selected' : ''; ?>>مشرف</option>
                                        <option value="manager" <?php echo ($user['role'] === 'manager') ? 'selected' : ''; ?>>مدير</option>
                                        <option value="director" <?php echo ($user['role'] === 'director') ? 'selected' : ''; ?>>مدير عام</option>
                                        <option value="admin" <?php echo ($user['role'] === 'admin') ? 'selected' : ''; ?>>مدير النظام</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group" id="project-group" style="<?php echo ($user['role'] === 'supervisor' || $user['role'] === 'manager') ? '' : 'display: none;'; ?>">
                                    <label for="assigned_project_id">المشروع المخصص *</label>
                                    <select class="form-control" id="assigned_project_id" name="assigned_project_id">
                                        <option value="">اختر المشروع</option>
                                        <?php foreach ($projects as $project): ?>
                                            <option value="<?php echo $project['id']; ?>" 
                                                    <?php echo ($user['assigned_project_id'] == $project['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($project['project_name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>
                                        <input type="checkbox" name="is_active" value="1" 
                                               <?php echo $user['is_active'] ? 'checked' : ''; ?>>
                                        حساب نشط
                                    </label>
                                    <p class="help-block">إلغاء التحديد سيقوم بتعطيل الحساب</p>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <!-- User Info -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="user-info">
                                    <h4>معلومات إضافية</h4>
                                    <p><strong>تاريخ الإنشاء:</strong> <?php echo formatDate($user['created_at'], 'd/m/Y H:i'); ?></p>
                                    <p><strong>آخر تسجيل دخول:</strong> <?php echo $user['last_login'] ? formatDate($user['last_login'], 'd/m/Y H:i') : 'لم يسجل دخول بعد'; ?></p>
                                    <p><strong>الحالة:</strong> 
                                        <?php if ($user['is_active']): ?>
                                            <span class="label label-success">نشط</span>
                                        <?php else: ?>
                                            <span class="label label-danger">غير نشط</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <!-- Action Buttons -->
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                                        <i class="fa fa-save"></i> حفظ التغييرات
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
    </div>
    
    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            // Show/hide project selection based on role
            $('#role').change(function() {
                var selectedRole = $(this).val();
                var projectGroup = $('#project-group');
                var projectSelect = $('#assigned_project_id');
                
                if (selectedRole === 'supervisor' || selectedRole === 'manager') {
                    projectGroup.show();
                    projectSelect.prop('required', true);
                } else {
                    projectGroup.hide();
                    projectSelect.val('').prop('required', false);
                }
            });
            
            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').fadeOut();
            }, 5000);
            
            // Form validation
            $('#editUserForm').on('submit', function(e) {
                var isValid = true;
                var errors = [];
                
                // Check required fields
                $(this).find('[required]').each(function() {
                    if (!$(this).val().trim()) {
                        isValid = false;
                        $(this).addClass('has-error');
                        errors.push('جميع الحقول المطلوبة يجب ملؤها');
                    } else {
                        $(this).removeClass('has-error');
                    }
                });
                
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
                    alert('يرجى تصحيح الأخطاء التالية:\n• ' + [...new Set(errors)].join('\n• '));
                }
            });
        });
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
        
        .user-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            border-left: 4px solid #3498db;
        }
        
        .user-info h4 {
            margin-top: 0;
            color: #2c3e50;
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
</body>
</html>
