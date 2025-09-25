<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require director or admin role
requireRole(['director', 'admin']);

$current_user = getCurrentUser();

// Get report filters
$project_filter = $_GET['project_id'] ?? '';
$status_filter = $_GET['status'] ?? '';
$date_from = $_GET['date_from'] ?? date('Y-m-d', strtotime('-30 days'));
$date_to = $_GET['date_to'] ?? date('Y-m-d');

// Get all projects for filter
$all_projects = getAllProjects();

// Get filtered manpower entries with detailed information
$filters = [
    'date_from' => $date_from,
    'date_to' => $date_to
];

if ($project_filter) {
    $filters['project_id'] = $project_filter;
}

if ($status_filter) {
    $filters['status'] = $status_filter;
}

$manpower_entries = getManpowerEntries($filters);

// Handle comment submission
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'add_comment') {
    $entry_id = $_POST['entry_id'];
    $comment = trim($_POST['comment']);
    
    if ($comment && $entry_id) {
        $success = addDirectorComment($entry_id, $current_user['id'], $comment);
        
        if ($success) {
            $message = "تم إضافة التعليق بنجاح";
            $message_type = "success";
        } else {
            $message = "فشل في إضافة التعليق";
            $message_type = "danger";
        }
    }
}

// Get comments for each entry
$entry_comments = [];
foreach ($manpower_entries as $entry) {
    $entry_comments[$entry['id']] = getEntryComments($entry['id']);
}

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التقارير التفصيلية - نظام تتبع القوى العاملة</title>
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
                <h1 class="page-title">
                    <i class="fa fa-file-text-o"></i>
                    التقارير التفصيلية
                </h1>
                <p class="lead">عرض تفصيلي لجميع إدخالات القوى العاملة مع إمكانية التعليق</p>
            </div>
        </div>

        <?php if (isset($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- Filters -->
        <div class="row">
            <div class="col-md-12">
                <div class="form-section">
                    <h3><i class="fa fa-filter"></i> فلترة التقارير</h3>
                    
                    <form method="GET" class="form-inline">
                        <div class="form-group">
                            <label for="project_id">المشروع:</label>
                            <select name="project_id" id="project_id" class="form-control">
                                <option value="">جميع المشاريع</option>
                                <?php foreach ($all_projects as $project): ?>
                                    <option value="<?php echo $project['id']; ?>" 
                                            <?php echo $project_filter == $project['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($project['project_code'] . ' - ' . $project['project_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="status">الحالة:</label>
                            <select name="status" id="status" class="form-control">
                                <option value="">جميع الحالات</option>
                                <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>معلق</option>
                                <option value="approved" <?php echo $status_filter == 'approved' ? 'selected' : ''; ?>>معتمد</option>
                                <option value="rejected" <?php echo $status_filter == 'rejected' ? 'selected' : ''; ?>>مرفوض</option>
                                <option value="needs_revision" <?php echo $status_filter == 'needs_revision' ? 'selected' : ''; ?>>يحتاج مراجعة</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="date_from">من تاريخ:</label>
                            <input type="date" name="date_from" id="date_from" class="form-control" value="<?php echo $date_from; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="date_to">إلى تاريخ:</label>
                            <input type="date" name="date_to" id="date_to" class="form-control" value="<?php echo $date_to; ?>">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search"></i> فلترة
                        </button>
                        
                        <a href="director_reports.php" class="btn btn-default">
                            <i class="fa fa-refresh"></i> إعادة تعيين
                        </a>
                    </form>
                </div>
            </div>
        </div>

        <!-- Reports Table -->
        <div class="row">
            <div class="col-md-12">
                <div class="form-section">
                    <h3><i class="fa fa-table"></i> تفاصيل الإدخالات</h3>
                    
                    <div class="table-responsive">
                        <table id="reportsTable" class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>التاريخ</th>
                                    <th>المشروع</th>
                                    <th>الوردية</th>
                                    <th>المشرف</th>
                                    <th>عدد الأفراد</th>
                                    <th>المطلوب</th>
                                    <th>النقص</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($manpower_entries as $entry): ?>
                                    <tr>
                                        <td><?php echo date('d/m/Y', strtotime($entry['entry_date'])); ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($entry['project_code']); ?></strong><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($entry['project_name']); ?></small>
                                        </td>
                                        <td><?php echo htmlspecialchars($entry['shift_name']); ?></td>
                                        <td><?php echo htmlspecialchars($entry['supervisor_name']); ?></td>
                                        <td>
                                            <span class="badge badge-info"><?php echo $entry['total_personnel']; ?></span>
                                        </td>
                                        <td>
                                            <span class="badge badge-secondary"><?php echo $entry['required_personnel'] ?? 'غير محدد'; ?></span>
                                        </td>
                                        <td>
                                            <?php 
                                            $shortage = ($entry['required_personnel'] ?? 0) - $entry['total_personnel'];
                                            if ($shortage > 0): ?>
                                                <span class="badge badge-danger"><?php echo $shortage; ?></span>
                                            <?php elseif ($shortage < 0): ?>
                                                <span class="badge badge-success">+<?php echo abs($shortage); ?></span>
                                            <?php else: ?>
                                                <span class="badge badge-success">مكتمل</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $status_class = '';
                                            $status_text = '';
                                            switch($entry['approval_status']) {
                                                case 'pending':
                                                    $status_class = 'warning';
                                                    $status_text = 'معلق';
                                                    break;
                                                case 'approved':
                                                    $status_class = 'success';
                                                    $status_text = 'معتمد';
                                                    break;
                                                case 'rejected':
                                                    $status_class = 'danger';
                                                    $status_text = 'مرفوض';
                                                    break;
                                                case 'needs_revision':
                                                    $status_class = 'info';
                                                    $status_text = 'يحتاج مراجعة';
                                                    break;
                                            }
                                            ?>
                                            <span class="label label-<?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-info" onclick="viewDetails(<?php echo $entry['id']; ?>)">
                                                <i class="fa fa-eye"></i> تفاصيل
                                            </button>
                                            <button class="btn btn-sm btn-primary" onclick="addComment(<?php echo $entry['id']; ?>)">
                                                <i class="fa fa-comment"></i> تعليق
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Entry Details Modal -->
    <div class="modal fade" id="entryDetailsModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">تفاصيل الإدخال</h4>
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

    <!-- Add Comment Modal -->
    <div class="modal fade" id="addCommentModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">إضافة تعليق</h4>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add_comment">
                        <input type="hidden" name="entry_id" id="commentEntryId">
                        
                        <div class="form-group">
                            <label for="comment">التعليق:</label>
                            <textarea name="comment" id="comment" class="form-control" rows="4" 
                                      placeholder="اكتب تعليقك هنا..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> حفظ التعليق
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
        $(document).ready(function() {
            // Initialize DataTable
            $('#reportsTable').DataTable({
                "language": {
                    "url": "../assets/js/Arabic.json"
                },
                "order": [[ 0, "desc" ]],
                "pageLength": 25,
                "responsive": true
            });
        });

        function viewDetails(entryId) {
            // Load entry details via AJAX
            $.ajax({
                url: '../backend/get_entry_details.php',
                method: 'GET',
                data: { entry_id: entryId },
                success: function(response) {
                    $('#entryDetailsContent').html(response);
                    $('#entryDetailsModal').modal('show');
                },
                error: function() {
                    alert('فشل في تحميل التفاصيل');
                }
            });
        }

        function addComment(entryId) {
            $('#commentEntryId').val(entryId);
            $('#comment').val('');
            $('#addCommentModal').modal('show');
        }
    </script>

    <style>
        .form-inline .form-group {
            margin-right: 15px;
            margin-bottom: 10px;
        }
        
        .form-inline label {
            margin-left: 5px;
            font-weight: 600;
        }
        
        .badge {
            font-size: 12px;
            padding: 4px 8px;
        }
        
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        
        .btn-sm {
            margin: 2px;
        }
        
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
    </style>
</body>
</html>

