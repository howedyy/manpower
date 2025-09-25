<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require director role
requireRole(['director', 'admin']);

$current_user = getCurrentUser();
$projects = getAllProjects();
$shifts = getAllShifts();

// Get dashboard statistics for different date ranges
try {
    $today_stats = getDashboardStats(date('Y-m-d'));
    $week_stats = getDashboardStats();
    $all_stats = getDashboardStats();
} catch (Exception $e) {
    error_log("Dashboard stats error: " . $e->getMessage());
    // Provide fallback data structure
    $today_stats = [
        'summary' => [
            'total_entries' => 0,
            'total_personnel' => 0,
            'approved_entries' => 0,
            'pending_entries' => 0
        ],
        'manpower_data' => []
    ];
    $week_stats = $today_stats;
    $all_stats = $today_stats;
}

// Get approved entries for the last 30 days
try {
    $approved_entries = getManpowerEntries([
        'status' => 'approved',
        'date_from' => date('Y-m-d', strtotime('-30 days'))
    ]);
} catch (Exception $e) {
    error_log("Approved entries error: " . $e->getMessage());
    $approved_entries = [];
}

// Calculate weekly statistics
$weekly_data = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-{$i} days"));
    $day_data = getDashboardStats($date);
    $weekly_data[] = [
        'date' => $date,
        'total_personnel' => $day_data['summary']['total_personnel'] ?? 0,
        'date_formatted' => date('d/m', strtotime($date))
    ];
}

// Calculate project efficiency (personnel vs required)
$project_efficiency = [];
foreach ($projects as $project) {
    $project_entries = array_filter($approved_entries, function($entry) use ($project) {
        return $entry['project_id'] == $project['id'];
    });
    
    $total_personnel = array_sum(array_column($project_entries, 'total_personnel'));
    $total_required = array_sum(array_column($project_entries, 'required_personnel'));
    
    $efficiency = $total_required > 0 ? ($total_personnel / $total_required) * 100 : 100;
    
    $project_efficiency[] = [
        'project_name' => $project['project_name'],
        'project_code' => $project['project_code'],
        'total_personnel' => $total_personnel,
        'total_required' => $total_required,
        'efficiency' => round($efficiency, 1),
        'shortage' => max(0, $total_required - $total_personnel)
    ];
}

// Sort by efficiency
usort($project_efficiency, function($a, $b) {
    return $b['efficiency'] <=> $a['efficiency'];
});
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم المدير العام - نظام تتبع القوى العاملة</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/css/arabic-style.css">
    <link rel="stylesheet" href="../assets/css/datatables.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns/dist/chartjs-adapter-date-fns.bundle.min.js"></script>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="container" style="margin-top: 70px;">
        <div class="row">
            <div class="col-md-12">
                <h1 class="page-title">
                    <i class="fa fa-line-chart"></i>
                    لوحة التحكم التنفيذية
                </h1>
                <p class="lead">نظرة شاملة على أداء القوى العاملة في جميع المشاريع</p>
            </div>
        </div>
        
        <!-- Executive Summary Cards -->
        <div class="row">
            <div class="col-md-2">
                <div class="dashboard-card">
                    <div class="card-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <i class="fa fa-building"></i>
                    </div>
                    <div class="card-title">المشاريع النشطة</div>
                    <div class="card-value"><?php echo count($projects); ?></div>
                    <div class="card-subtitle">مشروع أمني</div>
                </div>
            </div>
            
            <div class="col-md-2">
                <div class="dashboard-card">
                    <div class="card-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <i class="fa fa-users"></i>
                    </div>
                    <div class="card-title">إجمالي الأفراد</div>
                    <div class="card-value"><?php echo $today_stats['summary']['total_personnel'] ?? 0; ?></div>
                    <div class="card-subtitle">اليوم</div>
                </div>
            </div>
            
            <div class="col-md-2">
                <div class="dashboard-card">
                    <div class="card-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <i class="fa fa-clock-o"></i>
                    </div>
                    <div class="card-title">الورديات</div>
                    <div class="card-value"><?php echo count($shifts); ?></div>
                    <div class="card-subtitle">ورديات يومية</div>
                </div>
            </div>
            
            <div class="col-md-2">
                <div class="dashboard-card">
                    <div class="card-icon" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                        <i class="fa fa-check-circle"></i>
                    </div>
                    <div class="card-title">معدل الموافقة</div>
                    <div class="card-value">
                        <?php 
                        $total = isset($today_stats['summary']['total_entries']) ? (int)$today_stats['summary']['total_entries'] : 1;
                        $approved = isset($today_stats['summary']['approved_entries']) ? (int)$today_stats['summary']['approved_entries'] : 0;
                        
                        if ($total > 0) {
                            echo round(($approved / $total) * 100); 
                        } else {
                            echo "0";
                        }
                        ?>%
                    </div>
                    <div class="card-subtitle">اليوم</div>
                </div>
            </div>
            
            <div class="col-md-2">
                <div class="dashboard-card">
                    <div class="card-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                        <i class="fa fa-warning"></i>
                    </div>
                    <div class="card-title">المشاريع بنقص</div>
                    <div class="card-value">
                        <?php echo count(array_filter($project_efficiency, function($p) { return $p['shortage'] > 0; })); ?>
                    </div>
                    <div class="card-subtitle">يحتاج اهتمام</div>
                </div>
            </div>
            
            <div class="col-md-2">
                <div class="dashboard-card">
                    <div class="card-icon" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
                        <i class="fa fa-trophy"></i>
                    </div>
                    <div class="card-title">أفضل أداء</div>
                    <div class="card-value">
                        <?php echo !empty($project_efficiency) ? $project_efficiency[0]['efficiency'] : 0; ?>%
                    </div>
                    <div class="card-subtitle">كفاءة المشروع</div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Weekly Trend Chart -->
            <div class="col-md-8">
                <div class="chart-container">
                    <h3 class="chart-title">اتجاه القوى العاملة - آخر 7 أيام</h3>
                    <canvas id="weeklyTrendChart" width="400" height="200"></canvas>
                </div>
            </div>
            
            <!-- Shift Distribution -->
            <div class="col-md-4">
                <div class="chart-container">
                    <h3 class="chart-title">توزيع الورديات</h3>
                    <canvas id="shiftDistributionChart" width="300" height="200"></canvas>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Project Performance -->
            <div class="col-md-6">
                <div class="chart-container">
                    <h3 class="chart-title">أداء المشاريع (الكفاءة %)</h3>
                    <canvas id="projectPerformanceChart" width="400" height="300"></canvas>
                </div>
            </div>
            
            <!-- Project Efficiency Table -->
            <div class="col-md-6">
                <div class="form-section">
                    <h3><i class="fa fa-bar-chart"></i> تفاصيل أداء المشاريع</h3>
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>المشروع</th>
                                    <th>الأفراد الفعلي</th>
                                    <th>المطلوب</th>
                                    <th>الكفاءة</th>
                                    <th>النقص</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($project_efficiency as $project): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($project['project_code']); ?></strong><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($project['project_name']); ?></small>
                                        </td>
                                        <td><?php echo $project['total_personnel']; ?></td>
                                        <td><?php echo $project['total_required']; ?></td>
                                        <td>
                                            <span class="label <?php echo $project['efficiency'] >= 90 ? 'label-success' : ($project['efficiency'] >= 70 ? 'label-warning' : 'label-danger'); ?>">
                                                <?php echo $project['efficiency']; ?>%
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($project['shortage'] > 0): ?>
                                                <span class="text-danger">
                                                    <i class="fa fa-warning"></i> <?php echo $project['shortage']; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-success">
                                                    <i class="fa fa-check"></i> مكتمل
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Project Cards Overview -->
        <div class="row">
            <div class="col-md-12">
                <div class="form-section">
                    <h3><i class="fa fa-building"></i> نظرة سريعة على المشاريع</h3>
                    
                    <div class="row">
                        <?php foreach ($project_efficiency as $index => $project): ?>
                            <div class="col-md-3">
                                <div class="project-card <?php echo $project['shortage'] > 0 ? 'project-shortage' : ''; ?>">
                                    <div class="project-code"><?php echo htmlspecialchars($project['project_code']); ?></div>
                                    <div class="project-name"><?php echo htmlspecialchars($project['project_name']); ?></div>
                                    <div class="project-stats">
                                        <div class="project-personnel"><?php echo $project['total_personnel']; ?></div>
                                        <div class="project-efficiency-badge">
                                            كفاءة <?php echo $project['efficiency']; ?>%
                                        </div>
                                    </div>
                                    <?php if ($project['shortage'] > 0): ?>
                                        <div class="project-shortage-alert">
                                            <i class="fa fa-warning"></i>
                                            نقص <?php echo $project['shortage']; ?> أفراد
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if (($index + 1) % 4 == 0): ?>
                                </div><div class="row">
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Reports Section -->
        <div class="row">
            <div class="col-md-12">
                <div class="form-section">
                    <h3><i class="fa fa-file-text-o"></i> التقارير الحديثة - آخر 30 يوم</h3>
                    
                    <div class="table-responsive">
                        <table id="recentReportsTable" class="table table-striped table-hover">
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
                                <?php foreach ($approved_entries as $entry): ?>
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
                                            <span class="label label-success">معتمد</span>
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
                    
                    <div class="text-center" style="margin-top: 20px;">
                        <a href="director_reports.php" class="btn btn-primary">
                            <i class="fa fa-file-text-o"></i> عرض جميع التقارير
                        </a>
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
                <form id="commentForm">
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
        // Initialize DataTable for reports
        $(document).ready(function() {
            $('#recentReportsTable').DataTable({
                "language": {
                    "url": "../assets/js/Arabic.json"
                },
                "order": [[ 0, "desc" ]],
                "pageLength": 10,
                "responsive": true,
                "dom": 'frtip'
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

        // Handle comment form submission
        $('#commentForm').on('submit', function(e) {
            e.preventDefault();
            
            var formData = $(this).serialize();
            
            $.ajax({
                url: '../backend/add_director_comment.php',
                method: 'POST',
                data: formData,
                success: function(response) {
                    var result = JSON.parse(response);
                    if (result.success) {
                        alert('تم إضافة التعليق بنجاح');
                        $('#addCommentModal').modal('hide');
                        // Refresh the page to show the new comment
                        location.reload();
                    } else {
                        alert('فشل في إضافة التعليق: ' + result.message);
                    }
                },
                error: function() {
                    alert('حدث خطأ في النظام');
                }
            });
        });
        
        // Weekly Trend Chart
        const weeklyData = <?php echo json_encode($weekly_data); ?>;
        const weeklyCtx = document.getElementById('weeklyTrendChart').getContext('2d');
        const weeklyChart = new Chart(weeklyCtx, {
            type: 'line',
            data: {
                labels: weeklyData.map(d => d.date_formatted),
                datasets: [{
                    label: 'إجمالي الأفراد',
                    data: weeklyData.map(d => d.total_personnel),
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
        
        // Shift Distribution Chart
        <?php 
        $shift_distribution = [];
        if (isset($today_stats['manpower_data']) && is_array($today_stats['manpower_data'])) {
            $shift_distribution = array_reduce($today_stats['manpower_data'], function($carry, $item) {
                $shift = $item['shift_name'] ?? 'غير محدد';
                if (!isset($carry[$shift])) {
                    $carry[$shift] = 0;
                }
                $carry[$shift] += intval($item['total_personnel'] ?? 0);
                return $carry;
            }, []);
        }
        ?>
        const shiftData = <?php echo json_encode(array_values($shift_distribution)); ?>;
        const shiftLabels = <?php echo json_encode(array_keys($shift_distribution)); ?>;
        
        const shiftCtx = document.getElementById('shiftDistributionChart').getContext('2d');
        const shiftChart = new Chart(shiftCtx, {
            type: 'doughnut',
            data: {
                labels: shiftLabels,
                datasets: [{
                    data: shiftData,
                    backgroundColor: ['#3498db', '#e74c3c', '#2ecc71']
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
        
        // Project Performance Chart
        const projectEfficiencyData = <?php echo json_encode(array_column($project_efficiency, 'efficiency')); ?>;
        const projectNames = <?php echo json_encode(array_column($project_efficiency, 'project_code')); ?>;
        
        const projectCtx = document.getElementById('projectPerformanceChart').getContext('2d');
        const projectChart = new Chart(projectCtx, {
            type: 'bar',
            data: {
                labels: projectNames,
                datasets: [{
                    label: 'الكفاءة %',
                    data: projectEfficiencyData,
                    backgroundColor: projectEfficiencyData.map(val => 
                        val >= 90 ? '#2ecc71' : (val >= 70 ? '#f39c12' : '#e74c3c')
                    )
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
    
    <style>
        .project-shortage {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%) !important;
        }
        
        .project-efficiency-badge {
            font-size: 12px;
            background: rgba(255, 255, 255, 0.2);
            padding: 4px 8px;
            border-radius: 4px;
        }
        
        .project-shortage-alert {
            margin-top: 10px;
            font-size: 12px;
            background: rgba(255, 255, 255, 0.2);
            padding: 4px 8px;
            border-radius: 4px;
            text-align: center;
        }
        
        .chart-title {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
            font-weight: 600;
        }
        
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        
        .dashboard-card .card-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        /* Reports Table Styles */
        .badge {
            font-size: 12px;
            padding: 4px 8px;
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
        
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        
        .table-responsive {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 0;
            overflow: hidden;
        }
        
        .form-section {
            margin-bottom: 30px;
        }
    </style>
</body>
</html>
