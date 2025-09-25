<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require manager role
requireRole(['manager', 'admin']);

$current_user = getCurrentUser();

// Get filter parameters
$status_filter = $_GET['status'] ?? 'all';
$project_filter = $_GET['project_id'] ?? '';
$supervisor_filter = $_GET['supervisor_id'] ?? '';
$date_from = $_GET['date_from'] ?? date('Y-m-d', strtotime('-30 days'));
$date_to = $_GET['date_to'] ?? date('Y-m-d');

// Build filter array
$filters = [
    'date_from' => $date_from,
    'date_to' => $date_to
];

if ($status_filter !== 'all') {
    $filters['status'] = $status_filter;
}
if ($project_filter) {
    $filters['project_id'] = $project_filter;
}
if ($supervisor_filter) {
    $filters['supervisor_id'] = $supervisor_filter;
}

// Get all entries based on filters
$all_entries = getManpowerEntries($filters);

// Get reference data
$projects = getAllProjects();
$shifts = getAllShifts();
$my_supervisors = getSupervisorsUnderManager($current_user['id']);

// Calculate statistics
$total_entries = count($all_entries);
$total_personnel = array_sum(array_column($all_entries, 'total_personnel'));
$unique_projects = count(array_unique(array_column($all_entries, 'project_id')));

// Group entries by status for statistics
$entries_by_status = [
    'pending' => 0,
    'approved' => 0,
    'rejected' => 0,
    'needs_revision' => 0
];

foreach ($all_entries as $entry) {
    $status = $entry['approval_status'];
    if (isset($entries_by_status[$status])) {
        $entries_by_status[$status]++;
    }
}

// Success/Error message handling
$success_message = '';
$error_message = '';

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
                $all_entries = getManpowerEntries($filters);
            } else {
                $error_message = $result['message'];
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جميع الإدخالات - نظام تتبع القوى العاملة</title>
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
                        <i class="fa fa-list"></i>
                        جميع الإدخالات
                        <span class="badge badge-primary"><?php echo $total_entries; ?></span>
                    </h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="manager_dashboard.php"><i class="fa fa-dashboard"></i> لوحة التحكم</a></li>
                            <li class="breadcrumb-item active">جميع الإدخالات</li>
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

        <!-- Advanced Filter Section -->
        <div class="row">
            <div class="col-md-12">
                <div class="filter-section">
                    <div class="filter-header">
                        <h4><i class="fa fa-filter"></i> تصفية البيانات</h4>
                        <button class="btn btn-sm btn-default" onclick="resetFilters()">
                            <i class="fa fa-refresh"></i> إعادة تعيين
                        </button>
                    </div>
                    <form method="GET" action="" class="filter-form">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>الحالة:</label>
                                    <select class="form-control" name="status">
                                        <option value="all" <?php echo $status_filter === 'all' ? 'selected' : ''; ?>>جميع الحالات</option>
                                        <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>معلقة</option>
                                        <option value="approved" <?php echo $status_filter === 'approved' ? 'selected' : ''; ?>>معتمدة</option>
                                        <option value="rejected" <?php echo $status_filter === 'rejected' ? 'selected' : ''; ?>>مرفوضة</option>
                                        <option value="needs_revision" <?php echo $status_filter === 'needs_revision' ? 'selected' : ''; ?>>تحتاج مراجعة</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>المشروع:</label>
                                    <select class="form-control" name="project_id">
                                        <option value="">جميع المشاريع</option>
                                        <?php foreach ($projects as $project): ?>
                                            <option value="<?php echo $project['id']; ?>" <?php echo $project_filter == $project['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($project['project_name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>المشرف:</label>
                                    <select class="form-control" name="supervisor_id">
                                        <option value="">جميع المشرفين</option>
                                        <?php foreach ($my_supervisors as $supervisor): ?>
                                            <option value="<?php echo $supervisor['id']; ?>" <?php echo $supervisor_filter == $supervisor['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($supervisor['full_name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>من تاريخ:</label>
                                    <input type="date" class="form-control" name="date_from" value="<?php echo $date_from; ?>">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>إلى تاريخ:</label>
                                    <input type="date" class="form-control" name="date_to" value="<?php echo $date_to; ?>">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fa fa-search"></i> بحث
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row">
            <div class="col-md-2">
                <div class="stats-card total">
                    <div class="stats-icon">
                        <i class="fa fa-list"></i>
                    </div>
                    <div class="stats-content">
                        <h3><?php echo $total_entries; ?></h3>
                        <p>إجمالي الإدخالات</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="stats-card pending">
                    <div class="stats-icon">
                        <i class="fa fa-clock-o"></i>
                    </div>
                    <div class="stats-content">
                        <h3><?php echo $entries_by_status['pending']; ?></h3>
                        <p>معلقة</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="stats-card approved">
                    <div class="stats-icon">
                        <i class="fa fa-check-circle"></i>
                    </div>
                    <div class="stats-content">
                        <h3><?php echo $entries_by_status['approved']; ?></h3>
                        <p>معتمدة</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="stats-card rejected">
                    <div class="stats-icon">
                        <i class="fa fa-times-circle"></i>
                    </div>
                    <div class="stats-content">
                        <h3><?php echo $entries_by_status['rejected']; ?></h3>
                        <p>مرفوضة</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="stats-card revision">
                    <div class="stats-icon">
                        <i class="fa fa-edit"></i>
                    </div>
                    <div class="stats-content">
                        <h3><?php echo $entries_by_status['needs_revision']; ?></h3>
                        <p>تحتاج مراجعة</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="stats-card personnel">
                    <div class="stats-icon">
                        <i class="fa fa-users"></i>
                    </div>
                    <div class="stats-content">
                        <h3><?php echo $total_personnel; ?></h3>
                        <p>إجمالي الأفراد</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Entries Section -->
        <div class="row">
            <div class="col-md-12">
                <div class="form-section">
                    <div class="section-header">
                        <h3><i class="fa fa-table"></i> جميع الإدخالات</h3>
                        <div class="section-actions">
                            <div class="btn-group">
                                <button class="btn btn-success btn-sm" onclick="exportData()">
                                    <i class="fa fa-download"></i> تصدير
                                </button>
                                <button class="btn btn-info btn-sm" onclick="printData()">
                                    <i class="fa fa-print"></i> طباعة
                                </button>
                                <button class="btn btn-primary btn-sm" onclick="refreshData()">
                                    <i class="fa fa-refresh"></i> تحديث
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (empty($all_entries)): ?>
                        <div class="alert alert-info text-center">
                            <i class="fa fa-info-circle fa-2x"></i>
                            <h4>لا توجد إدخالات تطابق المعايير المحددة</h4>
                            <p>جرب تغيير معايير التصفية أو نطاق التاريخ.</p>
                            <div class="alert-actions">
                                <button class="btn btn-warning" onclick="resetFilters()">
                                    <i class="fa fa-refresh"></i> إعادة تعيين التصفية
                                </button>
                                <a href="manager_dashboard.php" class="btn btn-primary">
                                    <i class="fa fa-arrow-right"></i> العودة إلى لوحة التحكم
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="allEntriesTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>التاريخ</th>
                                        <th>المشروع</th>
                                        <th>الوردية</th>
                                        <th>المشرف</th>
                                        <th>عدد الأفراد</th>
                                        <th>الحالة</th>
                                        <th>تاريخ الإنشاء</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($all_entries as $index => $entry): ?>
                                        <tr class="entry-row <?php echo $entry['approval_status']; ?>">
                                            <td><?php echo $index + 1; ?></td>
                                            <td><?php echo formatDate($entry['entry_date'], 'd/m/Y'); ?></td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($entry['project_name']); ?></strong><br>
                                                <small class="text-muted"><?php echo htmlspecialchars($entry['project_code']); ?></small>
                                            </td>
                                            <td>
                                                <span class="shift-badge">
                                                    <?php echo htmlspecialchars($entry['shift_name']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($entry['supervisor_name']); ?></td>
                                            <td>
                                                <span class="personnel-badge">
                                                    <?php echo $entry['total_personnel']; ?>
                                                </span>
                                                <?php if ($entry['required_personnel']): ?>
                                                    <small class="text-muted">/ <?php echo $entry['required_personnel']; ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php echo getStatusBadge($entry['approval_status']); ?>
                                            </td>
                                            <td>
                                                <small>
                                                    <?php echo formatDate($entry['created_at'], 'd/m/Y'); ?><br>
                                                    <?php echo formatDate($entry['created_at'], 'H:i'); ?>
                                                </small>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <button class="btn btn-info" onclick="viewDetails(<?php echo $entry['id']; ?>)" title="عرض التفاصيل">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                    
                                                    <?php if ($entry['approval_status'] === 'pending'): ?>
                                                        <a href="edit_entry.php?id=<?php echo $entry['id']; ?>" class="btn btn-warning" title="تعديل">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                        <button class="btn btn-success" onclick="quickApprove(<?php echo $entry['id']; ?>)" title="موافقة سريعة">
                                                            <i class="fa fa-check"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                    
                                                    <button class="btn btn-default" onclick="printEntry(<?php echo $entry['id']; ?>)" title="طباعة">
                                                        <i class="fa fa-print"></i>
                                                    </button>
                                                </div>
                                            </td>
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
    
    <!-- Entry Details Modal -->
    <div class="modal fade" id="entryDetailsModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">تفاصيل الإدخال</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body" id="entryDetailsContent">
                    <!-- Content will be loaded dynamically -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Approve Modal -->
    <div class="modal fade" id="quickApproveModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">موافقة سريعة</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="entry_id" id="quickApproveEntryId">
                        <input type="hidden" name="status" value="approved">
                        
                        <div class="form-group">
                            <label>تعليقات الموافقة (اختياري):</label>
                            <textarea class="form-control" name="comments" rows="3" placeholder="أضف أي تعليقات إضافية..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-check"></i> موافقة
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/js/datatables.min.js"></script>
    <script>
        // Initialize DataTable
        $(document).ready(function() {
            $('#allEntriesTable').DataTable({
                "language": {
                    "url": "../assets/js/Arabic.json"
                },
                "order": [[ 1, "desc" ]],
                "pageLength": 50,
                "responsive": true,
                "columnDefs": [
                    { "orderable": false, "targets": -1 }
                ]
            });
        });
        
        // Reset filters function
        function resetFilters() {
            window.location.href = 'manager_all_entries.php';
        }
        
        // Export data function
        function exportData() {
            const params = new URLSearchParams(window.location.search);
            window.open(`../backend/export_all_entries.php?${params.toString()}`, '_blank');
        }
        
        // Print data function
        function printData() {
            window.print();
        }
        
        // Refresh data function
        function refreshData() {
            location.reload();
        }
        
        // View entry details
        function viewDetails(entryId) {
            $('#entryDetailsContent').html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> جاري التحميل...</div>');
            $('#entryDetailsModal').modal('show');
            
            $.get('../backend/get_entry_details.php', { id: entryId }, function(data) {
                $('#entryDetailsContent').html(data);
            }).fail(function() {
                $('#entryDetailsContent').html('<div class="alert alert-danger">حدث خطأ في تحميل البيانات</div>');
            });
        }
        
        // Quick approve function
        function quickApprove(entryId) {
            $('#quickApproveEntryId').val(entryId);
            $('#quickApproveModal').modal('show');
        }
        
        // Print single entry
        function printEntry(entryId) {
            window.open(`../backend/print_entry.php?id=${entryId}`, '_blank');
        }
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
    
    .badge-primary {
        background: #337ab7;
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
    
    /* Filter Section */
    .filter-section {
        background: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .filter-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    
    /* Statistics Cards */
    .stats-card {
        background: white;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        border-left: 4px solid;
        transition: transform 0.3s ease;
        text-align: center;
    }
    
    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }
    
    .stats-card.total { border-left-color: #34495e; }
    .stats-card.pending { border-left-color: #f39c12; }
    .stats-card.approved { border-left-color: #27ae60; }
    .stats-card.rejected { border-left-color: #e74c3c; }
    .stats-card.revision { border-left-color: #9b59b6; }
    .stats-card.personnel { border-left-color: #3498db; }
    
    .stats-card .stats-icon {
        margin-bottom: 10px;
    }
    
    .stats-card .stats-icon i {
        font-size: 30px;
        opacity: 0.7;
    }
    
    .stats-card .stats-content h3 {
        margin: 0;
        font-size: 24px;
        font-weight: bold;
        color: #2c3e50;
    }
    
    .stats-card .stats-content p {
        margin: 5px 0 0 0;
        color: #7f8c8d;
        font-size: 12px;
    }
    
    /* Section Header */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #337ab7;
    }
    
    /* Table Enhancements */
    .table th {
        background: #f8f9fa;
        border-bottom: 2px solid #337ab7;
        color: #2c3e50;
        font-weight: bold;
        font-size: 13px;
    }
    
    .table td {
        vertical-align: middle;
        font-size: 13px;
    }
    
    .entry-row.pending { background-color: rgba(243, 156, 18, 0.1); }
    .entry-row.approved { background-color: rgba(39, 174, 96, 0.1); }
    .entry-row.rejected { background-color: rgba(231, 76, 60, 0.1); }
    .entry-row.needs_revision { background-color: rgba(155, 89, 182, 0.1); }
    
    .shift-badge {
        background: #ecf0f1;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 11px;
        color: #2c3e50;
    }
    
    .personnel-badge {
        background: #3498db;
        color: white;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: bold;
    }
    
    /* Alert Actions */
    .alert-actions {
        margin-top: 20px;
    }
    
    .alert-actions .btn {
        margin: 0 5px;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .section-header {
            flex-direction: column;
            align-items: stretch;
            gap: 15px;
        }
        
        .filter-form .row {
            margin: 0;
        }
        
        .filter-form .col-md-2 {
            padding: 0 5px;
            margin-bottom: 10px;
        }
        
        .stats-card {
            margin-bottom: 10px;
        }
    }
    
    /* Print Styles */
    @media print {
        .page-header, .filter-section, .section-actions, .btn, .modal {
            display: none !important;
        }
        
        .table {
            font-size: 11px;
        }
        
        .container {
            width: 100% !important;
            max-width: none !important;
        }
    }
    </style>
</body>
</html>
