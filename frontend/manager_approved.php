<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require manager role
requireRole(['manager', 'admin']);

$current_user = getCurrentUser();

// Get approved entries for this manager (last 30 days by default)
$date_from = $_GET['date_from'] ?? date('Y-m-d', strtotime('-30 days'));
$date_to = $_GET['date_to'] ?? date('Y-m-d');

$approved_entries = getManpowerEntries([
    'status' => 'approved',
    'date_from' => $date_from,
    'date_to' => $date_to
]);

// Get dashboard statistics
$stats = getDashboardStats();

// Get supervisors under this manager
$my_supervisors = getSupervisorsUnderManager($current_user['id']);

// Calculate statistics
$total_personnel = array_sum(array_column($approved_entries, 'total_personnel'));
$unique_projects = count(array_unique(array_column($approved_entries, 'project_id')));
$unique_supervisors = count(array_unique(array_column($approved_entries, 'supervisor_id')));

// Group entries by project for better display
$entries_by_project = [];
foreach ($approved_entries as $entry) {
    $project_id = $entry['project_id'];
    if (!isset($entries_by_project[$project_id])) {
        $entries_by_project[$project_id] = [
            'project_name' => $entry['project_name'],
            'project_code' => $entry['project_code'],
            'entries' => []
        ];
    }
    $entries_by_project[$project_id]['entries'][] = $entry;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الإدخالات المعتمدة - نظام تتبع القوى العاملة</title>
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
                        <i class="fa fa-check-circle"></i>
                        الإدخالات المعتمدة
                        <span class="badge badge-success"><?php echo count($approved_entries); ?></span>
                    </h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="manager_dashboard.php"><i class="fa fa-dashboard"></i> لوحة التحكم</a></li>
                            <li class="breadcrumb-item active">الإدخالات المعتمدة</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="row">
            <div class="col-md-12">
                <div class="filter-section">
                    <form method="GET" action="" class="filter-form">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>من تاريخ:</label>
                                    <input type="date" class="form-control" name="date_from" value="<?php echo $date_from; ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>إلى تاريخ:</label>
                                    <input type="date" class="form-control" name="date_to" value="<?php echo $date_to; ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fa fa-search"></i> بحث
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div class="btn-group btn-block">
                                        <button type="button" class="btn btn-success" onclick="exportData()">
                                            <i class="fa fa-download"></i> تصدير
                                        </button>
                                        <button type="button" class="btn btn-info" onclick="printData()">
                                            <i class="fa fa-print"></i> طباعة
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row">
            <div class="col-md-3">
                <div class="stats-card approved">
                    <div class="stats-icon">
                        <i class="fa fa-check-circle"></i>
                    </div>
                    <div class="stats-content">
                        <h3><?php echo count($approved_entries); ?></h3>
                        <p>إدخال معتمد</p>
                        <small>من <?php echo formatDate($date_from, 'd/m'); ?> إلى <?php echo formatDate($date_to, 'd/m'); ?></small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card personnel">
                    <div class="stats-icon">
                        <i class="fa fa-users"></i>
                    </div>
                    <div class="stats-content">
                        <h3><?php echo $total_personnel; ?></h3>
                        <p>إجمالي الأفراد</p>
                        <small>في الفترة المحددة</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card projects">
                    <div class="stats-icon">
                        <i class="fa fa-building"></i>
                    </div>
                    <div class="stats-content">
                        <h3><?php echo $unique_projects; ?></h3>
                        <p>مشروع متأثر</p>
                        <small>في الفترة المحددة</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card supervisors">
                    <div class="stats-icon">
                        <i class="fa fa-user-check"></i>
                    </div>
                    <div class="stats-content">
                        <h3><?php echo $unique_supervisors; ?></h3>
                        <p>مشرف نشط</p>
                        <small>في الفترة المحددة</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Approved Entries Section -->
        <div class="row">
            <div class="col-md-12">
                <div class="form-section">
                    <div class="section-header">
                        <h3><i class="fa fa-check-square"></i> الإدخالات المعتمدة</h3>
                        <div class="section-actions">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-default" onclick="viewMode('cards')" id="btn-cards">
                                    <i class="fa fa-th-large"></i> بطاقات
                                </button>
                                <button class="btn btn-sm btn-primary" onclick="viewMode('table')" id="btn-table">
                                    <i class="fa fa-table"></i> جدول
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (empty($approved_entries)): ?>
                        <div class="alert alert-info text-center">
                            <i class="fa fa-info-circle fa-2x"></i>
                            <h4>لا توجد إدخالات معتمدة في الفترة المحددة</h4>
                            <p>جرب تغيير نطاق التاريخ أو تحقق من وجود إدخالات معتمدة.</p>
                            <div class="alert-actions">
                                <a href="manager_pending.php" class="btn btn-warning">
                                    <i class="fa fa-clock-o"></i> الإدخالات المعلقة
                                </a>
                                <a href="manager_dashboard.php" class="btn btn-primary">
                                    <i class="fa fa-arrow-right"></i> العودة إلى لوحة التحكم
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        
                        <!-- Cards View -->
                        <div id="cards-view" class="view-mode">
                            <?php foreach ($entries_by_project as $project_id => $project_data): ?>
                                <div class="project-group">
                                    <div class="project-header">
                                        <h4>
                                            <i class="fa fa-building"></i>
                                            <?php echo htmlspecialchars($project_data['project_name']); ?>
                                            <span class="project-code">[<?php echo htmlspecialchars($project_data['project_code']); ?>]</span>
                                            <span class="entries-count"><?php echo count($project_data['entries']); ?> إدخال</span>
                                        </h4>
                                    </div>
                                    
                                    <div class="entries-grid">
                                        <?php foreach ($project_data['entries'] as $entry): ?>
                                            <div class="entry-card approved-entry">
                                                <div class="entry-header">
                                                    <div class="entry-info">
                                                        <h5>
                                                            <i class="fa fa-clock-o"></i>
                                                            <?php echo htmlspecialchars($entry['shift_name']); ?>
                                                        </h5>
                                                        <div class="entry-date">
                                                            <i class="fa fa-calendar"></i>
                                                            <?php echo formatDate($entry['entry_date'], 'd/m/Y'); ?>
                                                        </div>
                                                    </div>
                                                    <div class="approval-badge">
                                                        <i class="fa fa-check-circle"></i>
                                                        معتمد
                                                    </div>
                                                </div>
                                                
                                                <div class="entry-body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="info-item">
                                                                <label>المشرف:</label>
                                                                <span><?php echo htmlspecialchars($entry['supervisor_name']); ?></span>
                                                            </div>
                                                            <div class="info-item">
                                                                <label>عدد الأفراد:</label>
                                                                <span class="personnel-count"><?php echo $entry['total_personnel']; ?></span>
                                                            </div>
                                                            <div class="info-item">
                                                                <label>تاريخ الاعتماد:</label>
                                                                <span><?php echo $entry['approved_at'] ? formatDate($entry['approved_at'], 'd/m/Y H:i') : '-'; ?></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <?php if ($entry['manager_comments']): ?>
                                                                <div class="comments-section">
                                                                    <label>تعليقات المدير:</label>
                                                                    <p><?php echo htmlspecialchars($entry['manager_comments']); ?></p>
                                                                </div>
                                                            <?php endif; ?>
                                                            
                                                            <?php if ($entry['supervisor_notes']): ?>
                                                                <div class="notes-section">
                                                                    <label>ملاحظات المشرف:</label>
                                                                    <p><?php echo htmlspecialchars($entry['supervisor_notes']); ?></p>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Table View -->
                        <div id="table-view" class="view-mode" style="display: none;">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover" id="approvedEntriesTable">
                                    <thead>
                                        <tr>
                                            <th>التاريخ</th>
                                            <th>المشروع</th>
                                            <th>الوردية</th>
                                            <th>المشرف</th>
                                            <th>عدد الأفراد</th>
                                            <th>تاريخ الاعتماد</th>
                                            <th>معتمد بواسطة</th>
                                            <th>الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($approved_entries as $entry): ?>
                                            <tr>
                                                <td><?php echo formatDate($entry['entry_date'], 'd/m/Y'); ?></td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($entry['project_name']); ?></strong><br>
                                                    <small class="text-muted"><?php echo htmlspecialchars($entry['project_code']); ?></small>
                                                </td>
                                                <td><?php echo htmlspecialchars($entry['shift_name']); ?></td>
                                                <td><?php echo htmlspecialchars($entry['supervisor_name']); ?></td>
                                                <td>
                                                    <span class="badge badge-success"><?php echo $entry['total_personnel']; ?></span>
                                                </td>
                                                <td><?php echo $entry['approved_at'] ? formatDate($entry['approved_at'], 'd/m/Y H:i') : '-'; ?></td>
                                                <td><?php echo htmlspecialchars($entry['approved_by_name'] ?? 'غير محدد'); ?></td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <button class="btn btn-info" onclick="viewDetails(<?php echo $entry['id']; ?>)" title="عرض التفاصيل">
                                                            <i class="fa fa-eye"></i>
                                                        </button>
                                                        <button class="btn btn-success" onclick="printEntry(<?php echo $entry['id']; ?>)" title="طباعة">
                                                            <i class="fa fa-print"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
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
    
    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/js/datatables.min.js"></script>
    <script>
        // Initialize DataTable
        $(document).ready(function() {
            $('#approvedEntriesTable').DataTable({
                "language": {
                    "url": "../assets/js/Arabic.json"
                },
                "order": [[ 0, "desc" ]],
                "pageLength": 25,
                "responsive": true
            });
        });
        
        // View mode switching
        function viewMode(mode) {
            if (mode === 'cards') {
                $('#cards-view').show();
                $('#table-view').hide();
                $('#btn-cards').addClass('btn-primary').removeClass('btn-default');
                $('#btn-table').addClass('btn-default').removeClass('btn-primary');
            } else {
                $('#cards-view').hide();
                $('#table-view').show();
                $('#btn-table').addClass('btn-primary').removeClass('btn-default');
                $('#btn-cards').addClass('btn-default').removeClass('btn-primary');
            }
        }
        
        // Export data function
        function exportData() {
            const dateFrom = '<?php echo $date_from; ?>';
            const dateTo = '<?php echo $date_to; ?>';
            window.open(`../backend/export_approved_entries.php?date_from=${dateFrom}&date_to=${dateTo}`, '_blank');
        }
        
        // Print data function
        function printData() {
            window.print();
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
    
    .badge-success {
        background: #27ae60;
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
    
    .stats-card.approved { border-left-color: #27ae60; }
    .stats-card.personnel { border-left-color: #3498db; }
    .stats-card.projects { border-left-color: #9b59b6; }
    .stats-card.supervisors { border-left-color: #e67e22; }
    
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
    
    .stats-card .stats-content small {
        color: #95a5a6;
        font-size: 12px;
    }
    
    /* Section Header */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #27ae60;
    }
    
    /* Project Groups */
    .project-group {
        margin-bottom: 30px;
    }
    
    .project-header {
        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        color: white;
        padding: 15px 20px;
        border-radius: 10px 10px 0 0;
        margin-bottom: 0;
    }
    
    .project-header h4 {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .project-code {
        opacity: 0.8;
        font-size: 14px;
    }
    
    .entries-count {
        background: rgba(255,255,255,0.2);
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 12px;
        margin-right: auto;
    }
    
    /* Entry Cards */
    .entries-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
        gap: 20px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 0 0 10px 10px;
    }
    
    .entry-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .entry-card:hover {
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        transform: translateY(-2px);
    }
    
    .entry-card .entry-header {
        background: linear-gradient(135deg, #ecf0f1 0%, #bdc3c7 100%);
        padding: 15px;
        border-radius: 8px 8px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .approval-badge {
        background: #27ae60;
        color: white;
        padding: 5px 10px;
        border-radius: 15px;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .entry-body {
        padding: 15px;
    }
    
    .info-item {
        margin-bottom: 10px;
    }
    
    .info-item label {
        font-weight: bold;
        color: #34495e;
        display: block;
        margin-bottom: 3px;
        font-size: 13px;
    }
    
    .info-item span {
        color: #2c3e50;
        font-size: 14px;
    }
    
    .personnel-count {
        color: #27ae60;
        font-weight: bold;
        font-size: 16px;
    }
    
    .comments-section, .notes-section {
        background: #f8f9fa;
        padding: 10px;
        border-radius: 5px;
        margin-top: 10px;
        border-left: 3px solid #27ae60;
    }
    
    .comments-section label, .notes-section label {
        font-weight: bold;
        color: #495057;
        font-size: 12px;
        margin-bottom: 5px;
    }
    
    .comments-section p, .notes-section p {
        margin: 0;
        color: #6c757d;
        font-size: 13px;
        line-height: 1.4;
    }
    
    /* Table Styles */
    .table th {
        background: #f8f9fa;
        border-bottom: 2px solid #27ae60;
        color: #2c3e50;
        font-weight: bold;
    }
    
    .table td {
        vertical-align: middle;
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
        .entries-grid {
            grid-template-columns: 1fr;
            padding: 10px;
        }
        
        .section-header {
            flex-direction: column;
            align-items: stretch;
            gap: 15px;
        }
        
        .filter-form .row {
            margin: 0;
        }
        
        .filter-form .col-md-3 {
            padding: 0 5px;
            margin-bottom: 10px;
        }
    }
    
    /* Print Styles */
    @media print {
        .page-header, .filter-section, .section-actions, .btn, .modal {
            display: none !important;
        }
        
        .entry-card {
            page-break-inside: avoid;
            box-shadow: none;
            border: 1px solid #ccc;
        }
        
        .container {
            width: 100% !important;
            max-width: none !important;
        }
    }
    </style>
</body>
</html>
