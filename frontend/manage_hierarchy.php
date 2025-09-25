<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require admin role
requireRole(['admin']);

$current_user = getCurrentUser();
$success_message = '';
$error_message = '';

// Handle hierarchy updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error_message = 'خطأ في التحقق من الأمان';
    } else {
        if ($_POST['action'] === 'update_hierarchy') {
            $user_id = $_POST['user_id'] ?? '';
            $manager_id = $_POST['manager_id'] ?: null;
            
            if (empty($user_id)) {
                $error_message = 'يجب اختيار المستخدم';
            } else {
                $result = updateUserHierarchy($user_id, $manager_id);
                if ($result['success']) {
                    $success_message = $result['message'];
                } else {
                    $error_message = $result['message'];
                }
            }
        }
    }
}

// Get all users with hierarchy information
$all_users = getUsersByRole(null, true);

// Group users by role
$users_by_role = [
    'director' => [],
    'manager' => [],
    'supervisor' => [],
    'admin' => []
];

foreach ($all_users as $user) {
    if (isset($users_by_role[$user['role']])) {
        $users_by_role[$user['role']][] = $user;
    }
}

$managers = getUsersByRole('manager');
$directors = getUsersByRole('director');
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة التسلسل الإداري - نظام تتبع القوى العاملة</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/css/arabic-style.css">
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">
                            <i class="fa fa-sitemap"></i> إدارة التسلسل الإداري
                        </h3>
                    </div>
                    <div class="panel-body">
                        
                        <?php if ($success_message): ?>
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                                <?php echo $success_message; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($error_message): ?>
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                                <?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Hierarchy Overview -->
                        <div class="row">
                            <div class="col-md-12">
                                <h4>نظرة عامة على التسلسل الإداري</h4>
                                <div class="hierarchy-chart">
                                    
                                    <!-- Directors -->
                                    <?php if (!empty($users_by_role['director'])): ?>
                                        <div class="hierarchy-level director-level">
                                            <h5><i class="fa fa-user-tie"></i> المديرين العامين</h5>
                                            <?php foreach ($users_by_role['director'] as $director): ?>
                                                <div class="user-card director-card">
                                                    <strong><?php echo htmlspecialchars($director['full_name']); ?></strong>
                                                    <small>(<?php echo getRoleNameArabic($director['role']); ?>)</small>
                                                </div>
                                                
                                                <!-- Managers under this director -->
                                                <?php 
                                                $director_managers = array_filter($users_by_role['manager'], function($m) use ($director) {
                                                    return $m['manager_id'] == $director['id'];
                                                });
                                                ?>
                                                <?php if (!empty($director_managers)): ?>
                                                    <div class="hierarchy-sub-level manager-level">
                                                        <h6><i class="fa fa-users"></i> المديرين</h6>
                                                        <?php foreach ($director_managers as $manager): ?>
                                                            <div class="user-card manager-card">
                                                                <strong><?php echo htmlspecialchars($manager['full_name']); ?></strong>
                                                                <small>(<?php echo getRoleNameArabic($manager['role']); ?>)</small>
                                                            </div>
                                                            
                                                            <!-- Supervisors under this manager -->
                                                            <?php 
                                                            $manager_supervisors = array_filter($users_by_role['supervisor'], function($s) use ($manager) {
                                                                return $s['manager_id'] == $manager['id'];
                                                            });
                                                            ?>
                                                            <?php if (!empty($manager_supervisors)): ?>
                                                                <div class="hierarchy-sub-level supervisor-level">
                                                                    <h6><i class="fa fa-user"></i> المشرفين</h6>
                                                                    <?php foreach ($manager_supervisors as $supervisor): ?>
                                                                        <div class="user-card supervisor-card">
                                                                            <strong><?php echo htmlspecialchars($supervisor['full_name']); ?></strong>
                                                                            <small>(<?php echo htmlspecialchars($supervisor['assigned_project_name'] ?? 'لا يوجد مشروع'); ?>)</small>
                                                                        </div>
                                                                    <?php endforeach; ?>
                                                                </div>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- Unassigned users -->
                                    <?php 
                                    $unassigned_managers = array_filter($users_by_role['manager'], function($m) {
                                        return empty($m['manager_id']);
                                    });
                                    $unassigned_supervisors = array_filter($users_by_role['supervisor'], function($s) {
                                        return empty($s['manager_id']);
                                    });
                                    ?>
                                    
                                    <?php if (!empty($unassigned_managers) || !empty($unassigned_supervisors)): ?>
                                        <div class="alert alert-warning">
                                            <h5><i class="fa fa-exclamation-triangle"></i> مستخدمين غير مخصصين للتسلسل الإداري</h5>
                                            <?php if (!empty($unassigned_managers)): ?>
                                                <p><strong>مديرين:</strong>
                                                    <?php foreach ($unassigned_managers as $manager): ?>
                                                        <?php echo htmlspecialchars($manager['full_name']); ?>,
                                                    <?php endforeach; ?>
                                                </p>
                                            <?php endif; ?>
                                            <?php if (!empty($unassigned_supervisors)): ?>
                                                <p><strong>مشرفين:</strong>
                                                    <?php foreach ($unassigned_supervisors as $supervisor): ?>
                                                        <?php echo htmlspecialchars($supervisor['full_name']); ?>,
                                                    <?php endforeach; ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <!-- Update Hierarchy Form -->
                        <div class="row">
                            <div class="col-md-6">
                                <h4>تحديث التسلسل الإداري</h4>
                                
                                <form method="POST" action="">
                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                    <input type="hidden" name="action" value="update_hierarchy">
                                    
                                    <div class="form-group">
                                        <label for="user_id">اختر المستخدم *</label>
                                        <select class="form-control" id="user_id" name="user_id" required>
                                            <option value="">اختر المستخدم</option>
                                            <optgroup label="مشرفين">
                                                <?php foreach ($users_by_role['supervisor'] as $user): ?>
                                                    <option value="<?php echo $user['id']; ?>">
                                                        <?php echo htmlspecialchars($user['full_name']); ?>
                                                        (<?php echo htmlspecialchars($user['assigned_project_name'] ?? 'لا يوجد مشروع'); ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                            <optgroup label="مديرين">
                                                <?php foreach ($users_by_role['manager'] as $user): ?>
                                                    <option value="<?php echo $user['id']; ?>">
                                                        <?php echo htmlspecialchars($user['full_name']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="manager_id">المدير المباشر</label>
                                        <select class="form-control" id="manager_id" name="manager_id">
                                            <option value="">اختر المدير المباشر (اختياري)</option>
                                            <optgroup label="مديرين">
                                                <?php foreach ($managers as $manager): ?>
                                                    <option value="<?php echo $manager['id']; ?>">
                                                        <?php echo htmlspecialchars($manager['full_name']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                            <optgroup label="مديرين عامين">
                                                <?php foreach ($directors as $director): ?>
                                                    <option value="<?php echo $director['id']; ?>">
                                                        <?php echo htmlspecialchars($director['full_name']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                        </select>
                                        <small class="text-muted">المشرفون يتبعون المديرين، والمديرون يتبعون المدير العام</small>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save"></i> تحديث التسلسل الإداري
                                    </button>
                                </form>
                            </div>
                            
                            <div class="col-md-6">
                                <h4>الإرشادات</h4>
                                <div class="alert alert-info">
                                    <h5>التسلسل الإداري المطلوب:</h5>
                                    <ul>
                                        <li><strong>المشرفين:</strong> يجب أن يتبعوا مدير</li>
                                        <li><strong>المديرين:</strong> يجب أن يتبعوا المدير العام</li>
                                        <li><strong>المدير العام:</strong> لا يتبع أحد (المستوى الأعلى)</li>
                                        <li><strong>مدير النظام:</strong> لا يتبع أحد (صلاحيات خاصة)</li>
                                    </ul>
                                </div>
                                
                                <div class="alert alert-warning">
                                    <h5>ملاحظات مهمة:</h5>
                                    <ul>
                                        <li>تأثير التسلسل على عرض البيانات فوري</li>
                                        <li>المديرين سيشاهدون فقط بيانات المشرفين التابعين لهم</li>
                                        <li>المدير العام سيشاهد فقط البيانات المعتمدة من المديرين</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    
    <style>
    .hierarchy-chart {
        margin: 20px 0;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 8px;
    }
    
    .hierarchy-level {
        margin: 15px 0;
        padding: 15px;
        border-left: 4px solid #007bff;
        background: white;
        border-radius: 5px;
    }
    
    .hierarchy-sub-level {
        margin: 10px 0 10px 20px;
        padding: 10px;
        border-left: 3px solid #28a745;
        background: #f8f9fa;
        border-radius: 3px;
    }
    
    .director-level {
        border-left-color: #dc3545;
    }
    
    .manager-level {
        border-left-color: #ffc107;
    }
    
    .supervisor-level {
        border-left-color: #28a745;
    }
    
    .user-card {
        display: inline-block;
        margin: 5px 10px;
        padding: 8px 12px;
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        min-width: 200px;
    }
    
    .director-card {
        background: #fff5f5;
        border-color: #dc3545;
    }
    
    .manager-card {
        background: #fffbf0;
        border-color: #ffc107;
    }
    
    .supervisor-card {
        background: #f0fff4;
        border-color: #28a745;
    }
    </style>
    
</body>
</html>
