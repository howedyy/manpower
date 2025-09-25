<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require director or admin role
requireRole(['director', 'admin']);

if (!isset($_GET['entry_id'])) {
    http_response_code(400);
    echo "معرف الإدخال مطلوب";
    exit;
}

$entry_id = (int)$_GET['entry_id'];
$entry = getManpowerEntryDetails($entry_id);

if (!$entry) {
    http_response_code(404);
    echo "الإدخال غير موجود";
    exit;
}

// Get comments for this entry
$comments = getEntryComments($entry_id);

// Get personnel details if available
$personnel_details = getPersonnelDetails($entry_id);

// Get attachments if available
$attachments = getEntryAttachments($entry_id);
?>

<div class="row">
    <div class="col-md-6">
        <h4><i class="fa fa-info-circle"></i> معلومات أساسية</h4>
        <table class="table table-bordered">
            <tr>
                <th width="30%">التاريخ:</th>
                <td><?php echo date('d/m/Y', strtotime($entry['entry_date'])); ?></td>
            </tr>
            <tr>
                <th>المشروع:</th>
                <td><?php echo htmlspecialchars($entry['project_code'] . ' - ' . $entry['project_name']); ?></td>
            </tr>
            <tr>
                <th>الوردية:</th>
                <td><?php echo htmlspecialchars($entry['shift_name']); ?></td>
            </tr>
            <tr>
                <th>المشرف:</th>
                <td><?php echo htmlspecialchars($entry['supervisor_name']); ?></td>
            </tr>
            <tr>
                <th>عدد الأفراد:</th>
                <td><span class="badge badge-info"><?php echo $entry['total_personnel']; ?></span></td>
            </tr>
            <tr>
                <th>المطلوب:</th>
                <td><span class="badge badge-secondary"><?php echo $entry['required_personnel'] ?? 'غير محدد'; ?></span></td>
            </tr>
            <tr>
                <th>الحالة:</th>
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
            </tr>
            <?php if ($entry['approved_by']): ?>
            <tr>
                <th>معتمد بواسطة:</th>
                <td><?php echo htmlspecialchars($entry['approved_by_name']); ?></td>
            </tr>
            <tr>
                <th>تاريخ الاعتماد:</th>
                <td><?php echo date('d/m/Y H:i', strtotime($entry['approved_at'])); ?></td>
            </tr>
            <?php endif; ?>
        </table>
    </div>
    
    <div class="col-md-6">
        <?php if (!empty($entry['supervisor_notes'])): ?>
        <h4><i class="fa fa-sticky-note"></i> ملاحظات المشرف</h4>
        <div class="well">
            <?php echo nl2br(htmlspecialchars($entry['supervisor_notes'])); ?>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($entry['manager_comments'])): ?>
        <h4><i class="fa fa-comment"></i> تعليقات المدير</h4>
        <div class="well">
            <?php echo nl2br(htmlspecialchars($entry['manager_comments'])); ?>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($attachments)): ?>
        <h4><i class="fa fa-paperclip"></i> المرفقات</h4>
        <div class="attachments-list">
            <?php foreach ($attachments as $attachment): ?>
                <div class="attachment-item">
                    <i class="fa fa-<?php echo getFileIcon($attachment['file_type']); ?>"></i>
                    <a href="../uploads/<?php echo htmlspecialchars($attachment['file_path']); ?>" target="_blank">
                        <?php echo htmlspecialchars($attachment['original_name']); ?>
                    </a>
                    <small class="text-muted">(<?php echo formatFileSize($attachment['file_size']); ?>)</small>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($personnel_details)): ?>
<div class="row">
    <div class="col-md-12">
        <h4><i class="fa fa-users"></i> تفاصيل الأفراد</h4>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>رقم الموظف</th>
                        <th>المنصب</th>
                        <th>حالة الحضور</th>
                        <th>ملاحظات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($personnel_details as $person): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($person['personnel_name']); ?></td>
                            <td><?php echo htmlspecialchars($person['employee_id'] ?: '-'); ?></td>
                            <td><?php echo htmlspecialchars($person['position'] ?: '-'); ?></td>
                            <td>
                                <?php
                                $attendance_class = '';
                                $attendance_text = '';
                                switch($person['attendance_status']) {
                                    case 'present':
                                        $attendance_class = 'success';
                                        $attendance_text = 'حاضر';
                                        break;
                                    case 'absent':
                                        $attendance_class = 'danger';
                                        $attendance_text = 'غائب';
                                        break;
                                    case 'late':
                                        $attendance_class = 'warning';
                                        $attendance_text = 'متأخر';
                                        break;
                                }
                                ?>
                                <span class="label label-<?php echo $attendance_class; ?>"><?php echo $attendance_text; ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($person['notes'] ?: '-'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if (!empty($comments)): ?>
<div class="row">
    <div class="col-md-12">
        <h4><i class="fa fa-comments"></i> التعليقات والملاحظات</h4>
        <div class="comments-list">
            <?php foreach ($comments as $comment): ?>
                <div class="comment-item">
                    <div class="comment-header">
                        <strong><?php echo htmlspecialchars($comment['author_name']); ?></strong>
                        <span class="comment-role">(<?php echo getRoleNameArabic($comment['author_role']); ?>)</span>
                        <span class="comment-date"><?php echo date('d/m/Y H:i', strtotime($comment['created_at'])); ?></span>
                    </div>
                    <div class="comment-content">
                        <?php echo nl2br(htmlspecialchars($comment['comment_text'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
.attachment-item {
    margin-bottom: 5px;
    padding: 5px;
    border-left: 3px solid #3498db;
    padding-left: 10px;
}

.comment-item {
    border: 1px solid #ddd;
    border-radius: 5px;
    margin-bottom: 10px;
    padding: 10px;
}

.comment-header {
    border-bottom: 1px solid #eee;
    padding-bottom: 5px;
    margin-bottom: 8px;
}

.comment-role {
    color: #666;
    font-size: 0.9em;
}

.comment-date {
    float: left;
    color: #999;
    font-size: 0.85em;
}

.comment-content {
    line-height: 1.5;
}

.well {
    background-color: #f9f9f9;
    border: 1px solid #e3e3e3;
    border-radius: 4px;
    padding: 15px;
}
</style>

