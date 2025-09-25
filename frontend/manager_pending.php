<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require manager role
requireRole(['manager', 'admin']);

$current_user = getCurrentUser();

// Get pending entries for this manager
$pending_entries = getManpowerEntries(['status' => 'pending']);

// Get dashboard statistics
$stats = getDashboardStats();

$success_message = '';
$error_message = '';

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
                // Refresh data
                $pending_entries = getManpowerEntries(['status' => 'pending']);
            } else {
                $error_message = $result['message'];
            }
        } elseif ($_POST['action'] === 'delete_entry') {
            $entry_id = $_POST['entry_id'] ?? '';
            
            $result = deleteManpowerEntry($entry_id);
            if ($result['success']) {
                $success_message = $result['message'];
                // Refresh data
                $pending_entries = getManpowerEntries(['status' => 'pending']);
            } else {
                $error_message = $result['message'];
            }
        }
    }
}

// Get supervisors under this manager
$my_supervisors = getSupervisorsUnderManager($current_user['id']);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الإدخالات المعلقة - نظام تتبع القوى العاملة</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/css/arabic-style.css">
    <link rel="stylesheet" href="../assets/css/datatables.min.css">
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="container" style="margin-top: 70px;">
        <div class="row">
            <div class="col-md-12">
                <div class="page-header">
                    <h1 class="page-title">
                        <i class="fa fa-clock-o"></i>
                        الإدخالات المعلقة للمراجعة
                        <span class="badge badge-warning"><?php echo count($pending_entries); ?></span>
                    </h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="manager_dashboard.php"><i class="fa fa-dashboard"></i> لوحة التحكم</a></li>
                            <li class="breadcrumb-item active">الإدخالات المعلقة</li>
                        </ol>
                    </nav>
                </div>
                
                <?php if ($success_message): ?>
                    <div class="alert alert-success">
                        <i class="fa fa-check-circle"></i> <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($error_message): ?>
                    <div class="alert alert-danger">
                        <i class="fa fa-exclamation-circle"></i> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row">
            <div class="col-md-3">
                <div class="stats-card pending">
                    <div class="stats-icon">
                        <i class="fa fa-clock-o"></i>
                    </div>
                    <div class="stats-content">
                        <h3><?php echo count($pending_entries); ?></h3>
                        <p>إدخالات معلقة</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card supervisors">
                    <div class="stats-icon">
                        <i class="fa fa-users"></i>
                    </div>
                    <div class="stats-content">
                        <h3><?php echo count($my_supervisors); ?></h3>
                        <p>مشرف تابع</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card total-personnel">
                    <div class="stats-icon">
                        <i class="fa fa-user"></i>
                    </div>
                    <div class="stats-content">
                        <h3><?php echo array_sum(array_column($pending_entries, 'total_personnel')); ?></h3>
                        <p>إجمالي الأفراد</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card projects">
                    <div class="stats-icon">
                        <i class="fa fa-building"></i>
                    </div>
                    <div class="stats-content">
                        <h3><?php echo count(array_unique(array_column($pending_entries, 'project_id'))); ?></h3>
                        <p>مشروع متأثر</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Entries Section -->
        <div class="row">
            <div class="col-md-12">
                <div class="form-section">
                    <div class="section-header">
                        <h3><i class="fa fa-list"></i> الإدخالات المعلقة للمراجعة</h3>
                        <div class="section-actions">
                            <button class="btn btn-info btn-sm" onclick="refreshData()">
                                <i class="fa fa-refresh"></i> تحديث البيانات
                            </button>
                        </div>
                    </div>
                    
                    <?php if (empty($pending_entries)): ?>
                        <div class="alert alert-info text-center">
                            <i class="fa fa-info-circle fa-2x"></i>
                            <h4>لا توجد إدخالات معلقة للمراجعة</h4>
                            <p>جميع الإدخالات تمت مراجعتها أو لا توجد إدخالات جديدة من المشرفين التابعين لك.</p>
                            <a href="manager_dashboard.php" class="btn btn-primary">
                                <i class="fa fa-arrow-right"></i> العودة إلى لوحة التحكم
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="entries-container">
                            <?php foreach ($pending_entries as $entry): ?>
                                <div class="entry-card pending-entry" data-entry-id="<?php echo $entry['id']; ?>">
                                    <div class="entry-header">
                                        <div class="entry-title">
                                            <h4>
                                                <i class="fa fa-building"></i>
                                                <strong><?php echo htmlspecialchars($entry['project_name']); ?></strong>
                                                <span class="entry-code">[<?php echo htmlspecialchars($entry['project_code']); ?>]</span>
                                            </h4>
                                            <div class="entry-meta">
                                                <span class="shift-info">
                                                    <i class="fa fa-clock-o"></i>
                                                    <?php echo htmlspecialchars($entry['shift_name']); ?>
                                                </span>
                                                <span class="date-info">
                                                    <i class="fa fa-calendar"></i>
                                                    <?php echo formatDate($entry['entry_date'], 'd/m/Y'); ?>
                                                </span>
                                                <span class="time-info">
                                                    <i class="fa fa-time"></i>
                                                    <?php echo formatDate($entry['created_at'], 'H:i'); ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="entry-actions">
                                            <a href="edit_entry.php?id=<?php echo $entry['id']; ?>" class="btn btn-info btn-sm" title="تعديل الإدخال">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete(<?php echo $entry['id']; ?>)" title="حذف الإدخال">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="entry-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="info-group">
                                                    <label>المشرف:</label>
                                                    <span><?php echo htmlspecialchars($entry['supervisor_name']); ?></span>
                                                </div>
                                                <div class="info-group">
                                                    <label>عدد الأفراد:</label>
                                                    <span class="personnel-count"><?php echo $entry['total_personnel']; ?></span>
                                                    <?php if ($entry['required_personnel']): ?>
                                                        <small class="text-muted">/ <?php echo $entry['required_personnel']; ?> مطلوب</small>
                                                    <?php endif; ?>
                                                </div>
                                                <?php if ($entry['required_personnel']): ?>
                                                    <div class="info-group">
                                                        <label>حالة التوظيف:</label>
                                                        <?php 
                                                        $shortage = $entry['shortage'] ?? 0;
                                                        if ($shortage > 0): ?>
                                                            <span class="text-danger">
                                                                <i class="fa fa-exclamation-triangle"></i>
                                                                نقص <?php echo $shortage; ?> أفراد
                                                            </span>
                                                        <?php elseif ($shortage < 0): ?>
                                                            <span class="text-info">
                                                                <i class="fa fa-plus-circle"></i>
                                                                زيادة <?php echo abs($shortage); ?> أفراد
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="text-success">
                                                                <i class="fa fa-check-circle"></i>
                                                                مكتمل
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-md-8">
                                                <?php if ($entry['supervisor_notes']): ?>
                                                    <div class="notes-section">
                                                        <label>ملاحظات المشرف:</label>
                                                        <p class="notes-content"><?php echo htmlspecialchars($entry['supervisor_notes']); ?></p>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <!-- Review Form -->
                                                <form method="POST" action="" class="review-form">
                                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                    <input type="hidden" name="action" value="update_status">
                                                    <input type="hidden" name="entry_id" value="<?php echo $entry['id']; ?>">
                                                    
                                                    <div class="form-row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>قرار المراجعة:</label>
                                                                <select class="form-control" name="status" required>
                                                                    <option value="">اختر القرار</option>
                                                                    <option value="approved">✓ موافقة</option>
                                                                    <option value="rejected">✗ رفض</option>
                                                                    <option value="needs_revision">⚠ يحتاج مراجعة</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>تعليقات المدير:</label>
                                                                <input type="text" class="form-control" name="comments" placeholder="أضف تعليقك أو ملاحظاتك...">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <div class="form-group">
                                                                <label>&nbsp;</label>
                                                                <button type="submit" class="btn btn-primary btn-block">
                                                                    <i class="fa fa-save"></i> حفظ
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Hidden Delete Form -->
                                    <form method="POST" action="" id="deleteForm_<?php echo $entry['id']; ?>" style="display: none;">
                                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                        <input type="hidden" name="action" value="delete_entry">
                                        <input type="hidden" name="entry_id" value="<?php echo $entry['id']; ?>">
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/js/datatables.min.js"></script>
    <script>
        // Delete confirmation function
        function confirmDelete(entryId) {
            if (confirm('هل أنت متأكد من حذف هذا الإدخال؟\n\nتحذير: هذا الإجراء لا يمكن التراجع عنه!')) {
                document.getElementById('deleteForm_' + entryId).submit();
            }
        }
        
        // Refresh data function
        function refreshData() {
            location.reload();
        }
        
        // Auto-refresh every 30 seconds
        setInterval(function() {
            // Add subtle indicator that data is being refreshed
            $('body').append('<div id="refresh-indicator" style="position: fixed; top: 20px; right: 20px; background: #337ab7; color: white; padding: 10px; border-radius: 5px; z-index: 9999;"><i class="fa fa-refresh fa-spin"></i> جاري التحديث...</div>');
            
            setTimeout(function() {
                $('#refresh-indicator').remove();
                location.reload();
            }, 2000);
        }, 30000);
        
        // Form submission enhancement
        $('.review-form').on('submit', function(e) {
            const status = $(this).find('select[name="status"]').val();
            if (!status) {
                e.preventDefault();
                alert('يرجى اختيار قرار المراجعة');
                return false;
            }
            
            // Add loading state
            $(this).find('button[type="submit"]').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> جاري الحفظ...');
        });
    </script>
    
    <style>
    .page-header {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }
    
    .page-title {
        margin: 0;
        color: #333;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .badge {
        background: #f39c12;
        color: white;
        padding: 5px 10px;
        border-radius: 15px;
        font-size: 14px;
    }
    
    .breadcrumb {
        background: transparent;
        padding: 8px 0;
        margin: 10px 0 0 0;
    }
    
    .breadcrumb a {
        color: #337ab7;
        text-decoration: none;
    }
    
    .breadcrumb .active {
        color: #777;
    }
    
    /* Statistics Cards */
    .stats-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        border-left: 4px solid;
        transition: transform 0.3s ease;
    }
    
    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }
    
    .stats-card.pending {
        border-left-color: #f39c12;
    }
    
    .stats-card.supervisors {
        border-left-color: #3498db;
    }
    
    .stats-card.total-personnel {
        border-left-color: #27ae60;
    }
    
    .stats-card.projects {
        border-left-color: #9b59b6;
    }
    
    .stats-card .stats-icon {
        float: right;
        margin-left: 15px;
    }
    
    .stats-card .stats-icon i {
        font-size: 40px;
        opacity: 0.3;
    }
    
    .stats-card .stats-content h3 {
        margin: 0;
        font-size: 28px;
        font-weight: bold;
        color: #2c3e50;
    }
    
    .stats-card .stats-content p {
        margin: 5px 0 0 0;
        color: #7f8c8d;
        font-size: 14px;
    }
    
    /* Section Header */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #3498db;
    }
    
    .section-header h3 {
        margin: 0;
        color: #2c3e50;
    }
    
    /* Entry Cards */
    .entry-card {
        background: white;
        border-radius: 10px;
        margin-bottom: 20px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        border-left: 5px solid #f39c12;
    }
    
    .entry-card:hover {
        box-shadow: 0 5px 25px rgba(0,0,0,0.15);
        transform: translateY(-2px);
    }
    
    .entry-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 15px 20px;
        border-radius: 10px 10px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .entry-title h4 {
        margin: 0 0 10px 0;
        color: #2c3e50;
    }
    
    .entry-code {
        color: #6c757d;
        font-size: 14px;
        font-weight: normal;
    }
    
    .entry-meta {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }
    
    .entry-meta span {
        color: #6c757d;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .entry-actions {
        display: flex;
        gap: 5px;
    }
    
    .entry-body {
        padding: 20px;
    }
    
    .info-group {
        margin-bottom: 15px;
    }
    
    .info-group label {
        font-weight: bold;
        color: #34495e;
        display: block;
        margin-bottom: 5px;
    }
    
    .info-group span {
        display: block;
        color: #2c3e50;
    }
    
    .personnel-count {
        font-size: 18px;
        font-weight: bold;
        color: #27ae60;
    }
    
    .notes-section {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 3px solid #17a2b8;
    }
    
    .notes-section label {
        font-weight: bold;
        color: #495057;
        margin-bottom: 8px;
        display: block;
    }
    
    .notes-content {
        margin: 0;
        color: #6c757d;
        line-height: 1.6;
        font-style: italic;
    }
    
    .review-form {
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
    }
    
    .form-row {
        display: flex;
        gap: 15px;
        align-items: end;
    }
    
    .form-group label {
        font-weight: bold;
        color: #495057;
        margin-bottom: 5px;
        display: block;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .entry-header {
            flex-direction: column;
            align-items: stretch;
        }
        
        .entry-actions {
            margin-top: 15px;
            justify-content: center;
        }
        
        .form-row {
            flex-direction: column;
        }
        
        .entry-meta {
            justify-content: center;
        }
        
        .section-header {
            flex-direction: column;
            align-items: stretch;
            gap: 15px;
        }
    }
    </style>
</body>
</html>
