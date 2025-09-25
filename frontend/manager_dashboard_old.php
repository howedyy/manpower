<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require manager role
requireRole(['manager', 'admin']);

$current_user = getCurrentUser();
$projects = getAllProjects();
$shifts = getAllShifts();

// Get dashboard statistics
$stats = getDashboardStats();

// Get different types of entries for review
$pending_entries = getManpowerEntries(['status' => 'pending']);
$approved_entries = getManpowerEntries(['status' => 'approved', 'date_from' => date('Y-m-d', strtotime('-7 days'))]);
$rejected_entries = getManpowerEntries(['status' => 'rejected', 'date_from' => date('Y-m-d', strtotime('-30 days'))]);
$needs_revision_entries = getManpowerEntries(['status' => 'needs_revision']);
$today_entries = getManpowerEntries(['date_from' => date('Y-m-d'), 'date_to' => date('Y-m-d')]);

// Handle various actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error_message = 'خطأ في التحقق من الأمان';
    } else {
        if ($_POST['action'] === 'update_status') {
            $entry_id = $_POST['entry_id'] ?? '';
            $status = $_POST['status'] ?? '';
            $comments = $_POST['comments'] ?? '';
            
            $result = updateEntryStatus($entry_id, $status, $comments);
            if ($result['success']) {
                $success_message = $result['message'];
                // Refresh all entry data
                $pending_entries = getManpowerEntries(['status' => 'pending']);
                $approved_entries = getManpowerEntries(['status' => 'approved', 'date_from' => date('Y-m-d', strtotime('-7 days'))]);
                $rejected_entries = getManpowerEntries(['status' => 'rejected', 'date_from' => date('Y-m-d', strtotime('-30 days'))]);
                $needs_revision_entries = getManpowerEntries(['status' => 'needs_revision']);
                $today_entries = getManpowerEntries(['date_from' => date('Y-m-d'), 'date_to' => date('Y-m-d')]);
            } else {
                $error_message = $result['message'];
            }
        } elseif ($_POST['action'] === 'delete_entry') {
            $entry_id = $_POST['entry_id'] ?? '';
            
            $result = deleteManpowerEntry($entry_id);
            if ($result['success']) {
                $success_message = $result['message'];
                // Refresh all entry data
                $pending_entries = getManpowerEntries(['status' => 'pending']);
                $approved_entries = getManpowerEntries(['status' => 'approved', 'date_from' => date('Y-m-d', strtotime('-7 days'))]);
                $rejected_entries = getManpowerEntries(['status' => 'rejected', 'date_from' => date('Y-m-d', strtotime('-30 days'))]);
                $needs_revision_entries = getManpowerEntries(['status' => 'needs_revision']);
                $today_entries = getManpowerEntries(['date_from' => date('Y-m-d'), 'date_to' => date('Y-m-d')]);
            } else {
                $error_message = $result['message'];
            }
        }
    }
}

// Get recent approved entries
$recent_approved = getManpowerEntries([
    'status' => 'approved',
    'date_from' => date('Y-m-d', strtotime('-7 days'))
]);

// Get supervisors under this manager
$my_supervisors = getSupervisorsUnderManager($current_user['id']);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم المدير - نظام تتبع القوى العاملة</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/css/arabic-style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="container" style="margin-top: 70px;">
        <div class="row">
            <div class="col-md-12">
                <h1 class="page-title">
                    <i class="fa fa-dashboard"></i>
                    لوحة تحكم المدير
                </h1>
                
                <?php if (isset($success_message)): ?>
                    <div class="alert alert-success">
                        <i class="fa fa-check-circle"></i> <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger">
                        <i class="fa fa-exclamation-circle"></i> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="row">
            <div class="col-md-3">
                <div class="dashboard-card">
                    <div class="card-icon" style="background: #3498db;">
                        <i class="fa fa-file-text"></i>
                    </div>
                    <div class="card-title">إجمالي الإدخالات</div>
                    <div class="card-value"><?php echo $stats['summary']['total_entries'] ?? 0; ?></div>
                    <div class="card-subtitle">اليوم</div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="dashboard-card">
                    <div class="card-icon" style="background: #f39c12;">
                        <i class="fa fa-clock-o"></i>
                    </div>
                    <div class="card-title">في الانتظار</div>
                    <div class="card-value"><?php echo $stats['summary']['pending_entries'] ?? 0; ?></div>
                    <div class="card-subtitle">يحتاج مراجعة</div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="dashboard-card">
                    <div class="card-icon" style="background: #27ae60;">
                        <i class="fa fa-check-circle"></i>
                    </div>
                    <div class="card-title">موافق عليها</div>
                    <div class="card-value"><?php echo $stats['summary']['approved_entries'] ?? 0; ?></div>
                    <div class="card-subtitle">اليوم</div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="dashboard-card">
                    <div class="card-icon" style="background: #e74c3c;">
                        <i class="fa fa-users"></i>
                    </div>
                    <div class="card-title">إجمالي الأفراد</div>
                    <div class="card-value"><?php echo $stats['summary']['total_personnel'] ?? 0; ?></div>
                    <div class="card-subtitle">اليوم</div>
                </div>
            </div>
        </div>
        
        <!-- My Supervisors Section -->
        <div class="row">
            <div class="col-md-12">
                <div class="form-section">
                    <h3><i class="fa fa-users"></i> المشرفين التابعين لي</h3>
                    
                    <?php if (empty($my_supervisors)): ?>
                        <div class="alert alert-warning">
                            <i class="fa fa-exclamation-triangle"></i> 
                            لا يوجد مشرفين تابعين لك حالياً. يرجى مراجعة مدير النظام لتخصيص المشرفين.
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($my_supervisors as $supervisor): ?>
                                <div class="col-md-4 col-sm-6">
                                    <div class="supervisor-card">
                                        <div class="supervisor-header">
                                            <i class="fa fa-user"></i>
                                            <strong><?php echo htmlspecialchars($supervisor['full_name']); ?></strong>
                                        </div>
                                        <div class="supervisor-details">
                                            <div class="detail-item">
                                                <span class="detail-label">المشروع:</span>
                                                <span class="detail-value"><?php echo htmlspecialchars($supervisor['assigned_project_name'] ?? 'غير محدد'); ?></span>
                                            </div>
                                            <div class="detail-item">
                                                <span class="detail-label">اسم المستخدم:</span>
                                                <span class="detail-value"><?php echo htmlspecialchars($supervisor['username']); ?></span>
                                            </div>
                                            <div class="detail-item">
                                                <span class="detail-label">البريد الإلكتروني:</span>
                                                <span class="detail-value"><?php echo htmlspecialchars($supervisor['email']); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> 
                            <strong>ملاحظة:</strong> ستشاهد فقط البيانات والتقارير الخاصة بالمشرفين المذكورين أعلاه.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Dynamic Entries Section -->
            <div class="col-md-6">
                <div class="form-section">
                    <div class="entries-header">
                        <h3><i class="fa fa-list"></i> الإدخالات</h3>
                        <div class="dropdown entries-dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="entriesDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-clock-o"></i> المعلقة للمراجعة <span class="badge"><?php echo count($pending_entries); ?></span>
                                <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="entriesDropdown">
                                <li><a href="manager_pending.php">
                                    <i class="fa fa-clock-o"></i> الإدخالات المعلقة 
                                    <span class="badge pull-left"><?php echo count($pending_entries); ?></span>
                                </a></li>
                                <li><a href="manager_approved.php">
                                    <i class="fa fa-check-circle"></i> الإدخالات المعتمدة
                                    <span class="badge pull-left"><?php echo count($approved_entries); ?></span>
                                </a></li>
                                <li><a href="manager_all_entries.php">
                                    <i class="fa fa-list"></i> جميع الإدخالات
                                    <span class="badge pull-left"><?php echo count($pending_entries) + count($approved_entries) + count($rejected_entries) + count($needs_revision_entries) + count($today_entries); ?></span>
                                </a></li>
                                <li class="divider"></li>
                                <li><a href="manager_all_entries.php?status=rejected">
                                    <i class="fa fa-times-circle"></i> الإدخالات المرفوضة
                                    <span class="badge pull-left"><?php echo count($rejected_entries); ?></span>
                                </a></li>
                                <li><a href="manager_all_entries.php?status=needs_revision">
                                    <i class="fa fa-edit"></i> تحتاج مراجعة
                                    <span class="badge pull-left"><?php echo count($needs_revision_entries); ?></span>
                                </a></li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Quick Overview -->
                    <div class="overview-section">
                        <div class="alert alert-info">
                            <h4><i class="fa fa-info-circle"></i> لوحة التحكم السريع</h4>
                            <p>استخدم القائمة المنسدلة أعلاه للوصول إلى صفحات الإدخالات المختلفة:</p>
                            <div class="quick-links">
                                <a href="manager_pending.php" class="btn btn-warning btn-sm">
                                    <i class="fa fa-clock-o"></i> الإدخالات المعلقة (<?php echo count($pending_entries); ?>)
                                </a>
                                <a href="manager_approved.php" class="btn btn-success btn-sm">
                                    <i class="fa fa-check-circle"></i> الإدخالات المعتمدة (<?php echo count($approved_entries); ?>)
                                </a>
                                <a href="manager_all_entries.php" class="btn btn-primary btn-sm">
                                    <i class="fa fa-list"></i> جميع الإدخالات
                                </a>
                            </div>
                        </div>
                        
                        <?php if (count($pending_entries) > 0): ?>
                            <div class="alert alert-warning">
                                <h5><i class="fa fa-exclamation-triangle"></i> تنبيه</h5>
                                <p>لديك <strong><?php echo count($pending_entries); ?></strong> إدخال معلق يحتاج لمراجعتك.</p>
                                <a href="manager_pending.php" class="btn btn-warning btn-sm">
                                    <i class="fa fa-arrow-left"></i> مراجعة الآن
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Charts -->
            <div class="col-md-6">
                <div class="chart-container">
                    <h3 class="chart-title">توزيع القوى العاملة حسب المشروع</h3>
                    <canvas id="projectChart" width="400" height="300"></canvas>
                </div>
                
                <div class="chart-container">
                    <h3 class="chart-title">توزيع القوى العاملة حسب الوردية</h3>
                    <canvas id="shiftChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Recent Approved Entries -->
        <div class="row">
            <div class="col-md-12">
                <div class="form-section">
                    <h3><i class="fa fa-check-circle"></i> الإدخالات المعتمدة مؤخراً</h3>
                    
                    <?php if (empty($recent_approved)): ?>
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> لا توجد إدخالات معتمدة في الأسبوع الماضي
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>التاريخ</th>
                                        <th>المشروع</th>
                                        <th>الوردية</th>
                                        <th>المشرف</th>
                                        <th>عدد الأفراد</th>
                                        <th>المطلوب</th>
                                        <th>النقص</th>
                                        <th>تاريخ الاعتماد</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_approved as $entry): ?>
                                        <tr>
                                            <td><?php echo formatDate($entry['entry_date'], 'd/m/Y'); ?></td>
                                            <td><?php echo htmlspecialchars($entry['project_name']); ?></td>
                                            <td><?php echo htmlspecialchars($entry['shift_name']); ?></td>
                                            <td><?php echo htmlspecialchars($entry['supervisor_name']); ?></td>
                                            <td><?php echo $entry['total_personnel']; ?></td>
                                            <td><?php echo $entry['required_personnel'] ?: '-'; ?></td>
                                            <td class="<?php echo ($entry['shortage'] > 0) ? 'text-danger' : 'text-success'; ?>">
                                                <?php echo $entry['shortage'] ?: '0'; ?>
                                            </td>
                                            <td><?php echo $entry['approved_at'] ? formatDate($entry['approved_at'], 'd/m/Y H:i') : '-'; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script>
        // Delete confirmation function
        function confirmDelete(entryId) {
            if (confirm('هل أنت متأكد من حذف هذا الإدخال؟\n\nتحذير: هذا الإجراء لا يمكن التراجع عنه!')) {
                document.getElementById('deleteForm_' + entryId).submit();
            }
        }
        
        // Initialize dropdown on page load
        $(document).ready(function() {
            // Add click handlers for Bootstrap dropdown
            $('.entries-dropdown .dropdown-toggle').on('click', function(e) {
                e.preventDefault();
                $(this).parent('.dropdown').toggleClass('open');
            });
            
            // Close dropdown when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.entries-dropdown').length) {
                    $('.entries-dropdown').removeClass('open');
                }
            });
        });
    </script>
    <script>
        // Project Chart
        const projectData = <?php echo json_encode(array_values(array_reduce($stats['manpower_data'], function($carry, $item) {
            $project = $item['project_name'];
            if (!isset($carry[$project])) {
                $carry[$project] = 0;
            }
            $carry[$project] += $item['total_personnel'];
            return $carry;
        }, []))); ?>;
        
        const projectLabels = <?php echo json_encode(array_keys(array_reduce($stats['manpower_data'], function($carry, $item) {
            $project = $item['project_name'];
            if (!isset($carry[$project])) {
                $carry[$project] = 0;
            }
            $carry[$project] += $item['total_personnel'];
            return $carry;
        }, []))); ?>;
        
        const projectCtx = document.getElementById('projectChart').getContext('2d');
        const projectChart = new Chart(projectCtx, {
            type: 'doughnut',
            data: {
                labels: projectLabels,
                datasets: [{
                    data: projectData,
                    backgroundColor: [
                        '#3498db', '#e74c3c', '#2ecc71', '#f39c12', 
                        '#9b59b6', '#1abc9c', '#34495e', '#e67e22'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        
        // Shift Chart
        const shiftData = <?php echo json_encode(array_values(array_reduce($stats['manpower_data'], function($carry, $item) {
            $shift = $item['shift_name'];
            if (!isset($carry[$shift])) {
                $carry[$shift] = 0;
            }
            $carry[$shift] += $item['total_personnel'];
            return $carry;
        }, []))); ?>;
        
        const shiftLabels = <?php echo json_encode(array_keys(array_reduce($stats['manpower_data'], function($carry, $item) {
            $shift = $item['shift_name'];
            if (!isset($carry[$shift])) {
                $carry[$shift] = 0;
            }
            $carry[$shift] += $item['total_personnel'];
            return $carry;
        }, []))); ?>;
        
        const shiftCtx = document.getElementById('shiftChart').getContext('2d');
        const shiftChart = new Chart(shiftCtx, {
            type: 'bar',
            data: {
                labels: shiftLabels,
                datasets: [{
                    label: 'عدد الأفراد',
                    data: shiftData,
                    backgroundColor: ['#3498db', '#e74c3c', '#2ecc71']
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
    
    <style>
    .supervisor-card {
        background: white;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        transition: box-shadow 0.3s ease;
    }
    
    .supervisor-card:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    
    .supervisor-header {
        background: #f8f9fa;
        margin: -15px -15px 15px -15px;
        padding: 12px 15px;
        border-radius: 8px 8px 0 0;
        border-bottom: 1px solid #e9ecef;
    }
    
    .supervisor-header i {
        color: #28a745;
        margin-left: 8px;
    }
    
    .supervisor-details {
        font-size: 14px;
    }
    
    .detail-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        padding: 4px 0;
        border-bottom: 1px dotted #e9ecef;
    }
    
    .detail-label {
        font-weight: bold;
        color: #495057;
        flex: 0 0 40%;
    }
    
    .detail-value {
        color: #6c757d;
        flex: 1;
        text-align: left;
    }
    
    .detail-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }
    
    /* Entries Dropdown Styles */
    .entries-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    
    .entries-header h3 {
        margin: 0;
        flex: 1;
    }
    
    .entries-dropdown {
        margin-right: 15px;
    }
    
    .entries-dropdown .dropdown-toggle {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 10px 20px;
        border-radius: 25px;
        color: white;
        font-weight: bold;
        transition: all 0.3s ease;
        box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }
    
    .entries-dropdown .dropdown-toggle:hover,
    .entries-dropdown .dropdown-toggle:focus {
        background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        transform: translateY(-2px);
    }
    
    .entries-dropdown .dropdown-toggle .badge {
        background: rgba(255,255,255,0.3);
        color: white;
        margin-right: 5px;
        font-size: 12px;
        padding: 3px 8px;
        border-radius: 15px;
    }
    
    .entries-dropdown .dropdown-menu {
        border: none;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        border-radius: 10px;
        padding: 0;
        margin-top: 5px;
        min-width: 280px;
    }
    
    .entries-dropdown .dropdown-menu li {
        border-bottom: 1px solid #f1f1f1;
    }
    
    .entries-dropdown .dropdown-menu li:last-child {
        border-bottom: none;
    }
    
    .entries-dropdown .dropdown-menu li a {
        padding: 12px 20px;
        color: #333;
        transition: all 0.3s ease;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .entries-dropdown .dropdown-menu li a:hover {
        background: linear-gradient(135deg, #f8f9ff 0%, #e3e8ff 100%);
        color: #5a67d8;
        transform: translateX(5px);
    }
    
    .entries-dropdown .dropdown-menu li.active a {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .entries-dropdown .dropdown-menu li a i {
        margin-left: 10px;
        width: 20px;
        text-align: center;
    }
    
    .entries-dropdown .dropdown-menu li a .badge {
        background: #e2e8f0;
        color: #4a5568;
        font-size: 11px;
        padding: 2px 8px;
        border-radius: 12px;
    }
    
    .entries-dropdown .dropdown-menu li.active a .badge {
        background: rgba(255,255,255,0.3);
        color: white;
    }
    
    /* Entry Sections Animations */
    .entries-section {
        animation: fadeIn 0.5s ease;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Panel Color Variations */
    .panel-success {
        border-color: #d6e9c6;
    }
    
    .panel-success .panel-heading {
        background: linear-gradient(135deg, #5cb85c 0%, #449d44 100%);
        color: white;
        border: none;
    }
    
    .panel-danger {
        border-color: #ebccd1;
    }
    
    .panel-danger .panel-heading {
        background: linear-gradient(135deg, #d9534f 0%, #c9302c 100%);
        color: white;
        border: none;
    }
    
    .panel-warning {
        border-color: #faebcc;
    }
    
    .panel-warning .panel-heading {
        background: linear-gradient(135deg, #f0ad4e 0%, #ec971f 100%);
        color: white;
        border: none;
    }
    
    .panel-info {
        border-color: #bce8f1;
    }
    
    .panel-info .panel-heading {
        background: linear-gradient(135deg, #5bc0de 0%, #31b0d5 100%);
        color: white;
        border: none;
    }
    
    /* Quick Links Styling */
    .quick-links {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 15px;
    }
    
    .quick-links .btn {
        flex: 1;
        min-width: 150px;
        text-align: center;
    }
    
    .overview-section {
        margin-top: 20px;
    }
    
    .overview-section .alert {
        border-radius: 8px;
        border-left: 4px solid;
    }
    
    .overview-section .alert-info {
        border-left-color: #3498db;
    }
    
    .overview-section .alert-warning {
        border-left-color: #f39c12;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .entries-header {
            flex-direction: column;
            align-items: stretch;
        }
        
        .entries-header h3 {
            margin-bottom: 15px;
            text-align: center;
        }
        
        .entries-dropdown {
            margin-right: 0;
        }
        
        .entries-dropdown .dropdown-toggle {
            width: 100%;
            text-align: center;
        }
        
        .entries-dropdown .dropdown-menu {
            width: 100%;
        }
        
        .quick-links {
            flex-direction: column;
        }
        
        .quick-links .btn {
            width: 100%;
            margin-bottom: 10px;
        }
    }
    </style>
</body>
</html>
