<?php
require_once '../includes/auth.php';
requireRole(['supervisor', 'section_head']);
$current_user = getCurrentUser();
$page_title = 'سجلاتي';
$is_in_frontend = true;

// Get recent entries
require_once '../includes/functions.php';
$pdo = getDBConnection();

// Get pagination parameters
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 50; // Show 50 entries per page
$offset = ($page - 1) * $limit;

// Get total count for pagination
$countStmt = $pdo->prepare("
    SELECT COUNT(*) as total
    FROM manpower_entries me
    WHERE me.supervisor_id = ?
");
$countStmt->execute([$_SESSION['user_id']]);
$totalEntries = $countStmt->fetch()['total'];
$totalPages = ceil($totalEntries / $limit);

$stmt = $pdo->prepare("
    SELECT me.*, p.project_name, s.shift_name
    FROM manpower_entries me
    JOIN projects p ON me.project_id = p.id
    JOIN shifts s ON me.shift_id = s.id
    WHERE me.supervisor_id = ?
    ORDER BY me.created_at DESC
    LIMIT $limit OFFSET $offset
");
$stmt->execute([$_SESSION['user_id']]);
$entries = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Process entries
foreach ($entries as &$entry) {
    if (!empty($entry['personnel_names'])) {
        $entry['personnel_names'] = json_decode($entry['personnel_names'], true) ?: [];
    } else {
        $entry['personnel_names'] = [];
    }
    
    $entry['entry_date_formatted'] = date('d/m/Y', strtotime($entry['entry_date']));
    $entry['created_at_formatted'] = date('d/m/Y H:i', strtotime($entry['created_at']));
    
    switch ($entry['approval_status']) {
        case 'pending':
            $entry['status_display'] = 'في الانتظار';
            $entry['status_class'] = 'warning';
            break;
        case 'approved':
            $entry['status_display'] = 'موافق عليه';
            $entry['status_class'] = 'success';
            break;
        case 'rejected':
            $entry['status_display'] = 'مرفوض';
            $entry['status_class'] = 'danger';
            break;
        case 'needs_revision':
            $entry['status_display'] = 'يحتاج مراجعة';
            $entry['status_class'] = 'info';
            break;
        default:
            $entry['status_display'] = 'غير محدد';
            $entry['status_class'] = 'secondary';
    }
}

include '../header.php';
?>

<div class="main-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="page-header">
                    <h1>
                        <i class="fa fa-list"></i>
                        سجلاتي
                        <small>إدخالاتك السابقة</small>
                    </h1>
                </div>

                <!-- إحصائيات سريعة -->
                <div class="row" style="margin-bottom: 20px;">
                    <div class="col-md-3 col-sm-6">
                        <div class="stat-box" style="background: linear-gradient(45deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 15px;">
                            <h3 style="margin: 0; font-size: 28px;"><?php echo $totalEntries; ?></h3>
                            <p style="margin: 5px 0 0 0; font-size: 14px;">إجمالي السجلات</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="stat-box" style="background: linear-gradient(45deg, #f093fb 0%, #f5576c 100%); color: white; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 15px;">
                            <h3 style="margin: 0; font-size: 28px;"><?php echo count($entries); ?></h3>
                            <p style="margin: 5px 0 0 0; font-size: 14px;">في هذه الصفحة</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="stat-box" style="background: linear-gradient(45deg, #4facfe 0%, #00f2fe 100%); color: white; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 15px;">
                            <h3 style="margin: 0; font-size: 28px;"><?php echo $totalPages; ?></h3>
                            <p style="margin: 5px 0 0 0; font-size: 14px;">إجمالي الصفحات</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="stat-box" style="background: linear-gradient(45deg, #43e97b 0%, #38f9d7 100%); color: white; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 15px;">
                            <h3 style="margin: 0; font-size: 28px;">50</h3>
                            <p style="margin: 5px 0 0 0; font-size: 14px;">سجل/صفحة</p>
                        </div>
                    </div>
                </div>
                
                <!-- تفسير الفرق -->
                <div class="alert alert-info" style="margin-bottom: 20px;">
                    <div class="row">
                        <div class="col-md-6">
                            <h5><i class="fa fa-info-circle"></i> الفرق بين العرضين:</h5>
                            <ul style="margin: 10px 0; padding-right: 20px;">
                                <li><strong>الداشبورد:</strong> آخر 5 إدخالات فقط (عرض سريع)</li>
                                <li><strong>هذه الصفحة:</strong> كل السجلات (50 سجل/صفحة)</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="fa fa-lightbulb-o"></i> الغرض:</h5>
                            <ul style="margin: 10px 0; padding-right: 20px;">
                                <li><strong>الداشبورد:</strong> متابعة سريعة للأنشطة الحديثة</li>
                                <li><strong>هذه الصفحة:</strong> مراجعة مفصلة لكل السجلات</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <?php if (empty($entries)): ?>
                    <div class="alert alert-info text-center">
                        <i class="fa fa-info-circle fa-2x"></i>
                        <h4>لا توجد إدخالات</h4>
                        <p>لم تقم بإنشاء أي إدخالات بعد.</p>
                        <a href="supervisor_dashboard.php" class="btn btn-primary">
                            <i class="fa fa-plus"></i> إنشاء إدخال جديد
                        </a>
                    </div>
                <?php else: ?>
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">
                                <i class="fa fa-list"></i>
                                إدخالاتك (<?php echo count($entries); ?>)
                            </h3>
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>التاريخ</th>
                                            <th>المشروع</th>
                                            <th>الوردية</th>
                                            <th>عدد الأفراد</th>
                                            <th>الحالة</th>
                                            <th>وقت الإنشاء</th>
                                            <th>العمليات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($entries as $entry): ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo $entry['entry_date_formatted']; ?></strong>
                                                </td>
                                                <td>
                                                    <i class="fa fa-building"></i>
                                                    <?php echo htmlspecialchars($entry['project_name']); ?>
                                                </td>
                                                <td>
                                                    <i class="fa fa-clock-o"></i>
                                                    <?php echo htmlspecialchars($entry['shift_name']); ?>
                                                </td>
                                                <td>
                                                    <span class="badge badge-primary">
                                                        <?php echo $entry['total_personnel']; ?> فرد
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="label label-<?php echo $entry['status_class']; ?>">
                                                        <?php echo $entry['status_display']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        <?php echo $entry['created_at_formatted']; ?>
                                                    </small>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-info" onclick="viewEntry(<?php echo $entry['id']; ?>)">
                                                        <i class="fa fa-eye"></i> عرض
                                                    </button>
                                                    <?php if ($entry['approval_status'] === 'pending'): ?>
                                                        <button class="btn btn-sm btn-warning" onclick="editEntry(<?php echo $entry['id']; ?>)">
                                                            <i class="fa fa-edit"></i> تعديل
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Pagination -->
                        <?php if ($totalPages > 1): ?>
                        <div class="panel-footer" style="border-top: 1px solid #ddd; background: #f9f9f9;">
                            <nav>
                                <ul class="pagination pagination-sm" style="margin: 10px 0; justify-content: center;">
                                    <?php if ($page > 1): ?>
                                        <li>
                                            <a href="?page=<?php echo ($page-1); ?>" aria-label="Previous">
                                                <span aria-hidden="true">&laquo;</span>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    
                                    <?php 
                                    $start = max(1, $page - 2);
                                    $end = min($totalPages, $page + 2);
                                    
                                    for ($i = $start; $i <= $end; $i++): ?>
                                        <li class="<?php echo ($i == $page) ? 'active' : ''; ?>">
                                            <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                        </li>
                                    <?php endfor; ?>
                                    
                                    <?php if ($page < $totalPages): ?>
                                        <li>
                                            <a href="?page=<?php echo ($page+1); ?>" aria-label="Next">
                                                <span aria-hidden="true">&raquo;</span>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                            <div class="text-center">
                                <small class="text-muted">
                                    عرض <?php echo (($page-1) * $limit + 1); ?>-<?php echo min($page * $limit, $totalEntries); ?> 
                                    من أصل <?php echo $totalEntries; ?> سجل
                                    (صفحة <?php echo $page; ?> من <?php echo $totalPages; ?>)
                                </small>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="panel-footer">
                            <div class="text-center">
                                <a href="supervisor_dashboard.php" class="btn btn-success">
                                    <i class="fa fa-plus"></i> إنشاء إدخال جديد
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function viewEntry(entryId) {
    alert('عرض تفاصيل الإدخال رقم ' + entryId);
    // TODO: Implement view entry modal or page
}

function editEntry(entryId) {
    if (confirm('هل تريد تعديل هذا الإدخال؟')) {
        alert('تعديل الإدخال رقم ' + entryId);
        // TODO: Implement edit entry functionality
    }
}
</script>

<style>
.main-content {
    margin-top: 70px;
    padding: 20px;
}

.page-header {
    border-bottom: 2px solid #f5f5f5;
    margin-bottom: 30px;
    padding-bottom: 15px;
}

.page-header h1 {
    color: #333;
    margin: 0;
}

.page-header h1 i {
    color: #5bc0de;
    margin-left: 10px;
}

.page-header small {
    color: #777;
    font-size: 14px;
}

.panel {
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border-radius: 8px;
}

.panel-heading {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 8px 8px 0 0;
    border: none;
}

.table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #333;
}

.table-hover tbody tr:hover {
    background-color: #f8f9fa;
}

.btn-sm {
    margin: 2px;
}

.label {
    font-size: 12px;
    padding: 4px 8px;
    border-radius: 4px;
}

.badge {
    background: #5bc0de;
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
}

.alert {
    border-radius: 8px;
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
</style>

<script>
function viewEntry(entryId) {
    // Open entry details in a modal or new window
    window.open('view_entry.php?id=' + entryId, '_blank', 'width=800,height=600,scrollbars=yes');
}

function editEntry(entryId) {
    // Redirect to edit entry page
    window.location.href = 'edit_entry.php?id=' + entryId;
}

// Initialize DataTable if available
$(document).ready(function() {
    if ($.fn.DataTable) {
        $('#entriesTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Arabic.json"
            },
            "order": [[ 0, "desc" ]], // Order by date descending
            "pageLength": 25,
            "responsive": true
        });
    }
});

// Additional dropdown initialization for navbar
$(document).ready(function() {
    console.log('Records page: Initializing navbar dropdowns...');
    
    // Initialize Bootstrap dropdowns with a delay to ensure DOM is ready
    setTimeout(function() {
        if (typeof $.fn.dropdown !== 'undefined') {
            $('.dropdown-toggle').dropdown();
            console.log('Records page: Bootstrap dropdowns initialized');
        } else {
            console.error('Records page: Bootstrap dropdown function not available');
        }
        
        // Manual dropdown functionality using same method as supervisor_dashboard.php
        $('.navbar .dropdown-toggle').off('click.recordspage').on('click.recordspage', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            var $dropdown = $(this).parent();
            var $menu = $dropdown.find('.dropdown-menu');
            var isOpen = $menu.is(':visible');
            
            // Close all other dropdowns instantly
            $('.navbar .dropdown-menu').hide();
            $('.navbar .dropdown').removeClass('open');
            
            // Toggle current dropdown instantly (no animation)
            if (!isOpen) {
                $menu.show();
                $dropdown.addClass('open');
            }
            
            console.log('Records page - Dropdown clicked:', isOpen ? 'closed' : 'open');
        });
        
        // Close dropdowns when clicking outside
        $(document).off('click.recordspage').on('click.recordspage', function(e) {
            if (!$(e.target).closest('.navbar .dropdown').length) {
                $('.navbar .dropdown-menu').hide();
                $('.navbar .dropdown').removeClass('open');
            }
        });
        
        // Prevent dropdown menu from closing when clicking inside
        $('.navbar .dropdown-menu').off('click.recordspage').on('click.recordspage', function(e) {
            e.stopPropagation();
        });
        
    }, 500); // 500ms delay to ensure everything is loaded
    
    console.log('Records page: Navbar dropdown initialization complete');
});
</script>

<?php include '../footer.php'; ?> 