<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require supervisor role
requireRole(['section_head']);

$current_user = getCurrentUser();
$projects = getAllProjects();
$shifts = getAllShifts();

// Get supervisor's assigned project
$assigned_project = null;
$security_points = [];
$project_requirements = null;
if ($current_user['assigned_project_id']) {
    $assigned_project = getProjectById($current_user['assigned_project_id']);
    $security_points = getSecurityPointsByProjectId($current_user['assigned_project_id']);
    
    // Get project requirements
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT required_personnel, minimum_personnel 
            FROM project_requirements 
            WHERE project_id = ? 
            LIMIT 1
        ");
        $stmt->execute([$current_user['assigned_project_id']]);
        $project_requirements = $stmt->fetch();
        
        // Fallback values if no project requirements found
        if (!$project_requirements) {
            $project_requirements = [
                'required_personnel' => 10,  // Default value
                'minimum_personnel' => 5     // Default value
            ];
        }
    } catch (Exception $e) {
        error_log("Get project requirements error: " . $e->getMessage());
        $project_requirements = [
            'required_personnel' => 10,  // Default value
            'minimum_personnel' => 5     // Default value
        ];
    }
}

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error_message = 'Ø®Ø·Ø£ ÙÙŠ Ø§Ù„ØªØ­Ù‚Ù‚ Ù…Ù† Ø§Ù„Ø£Ù…Ø§Ù†';
    } else {
        $personnel_names = [];
        $personnel_details = [];
        
        // Process personnel names
        if (!empty($_POST['personnel_names'])) {
            foreach ($_POST['personnel_names'] as $name) {
                if (!empty(trim($name))) {
                    $personnel_names[] = trim($name);
                }
            }
        }
        
        // Process personnel details
        if (!empty($_POST['personnel_details'])) {
            foreach ($_POST['personnel_details'] as $detail) {
                if (!empty(trim($detail['name']))) {
                    $personnel_details[] = [
                        'name' => trim($detail['name']),
                        'employee_id' => trim($detail['employee_id'] ?? ''),
                        'assignment_type' => trim($detail['assignment_type'] ?? ''),
                        'position' => trim($detail['position'] ?? ''),
                        'security_point_id' => trim($detail['security_point_id'] ?? ''),
                        'attendance_status' => $detail['attendance_status'] ?? 'present',
                        'notes' => trim($detail['notes'] ?? '')
                    ];
                }
            }
        }
        
        $entry_data = [
            'project_id' => $assigned_project ? $assigned_project['id'] : ($_POST['project_id'] ?? ''),
            'shift_id' => $_POST['shift_id'] ?? '',
            'entry_date' => $_POST['entry_date'] ?? '',
            'total_personnel' => count($personnel_names),
            'personnel_names' => $personnel_names,
            'personnel_details' => $personnel_details,
            'supervisor_notes' => trim($_POST['supervisor_notes'] ?? '')
        ];
        
        $validation_errors = validateManpowerEntry($entry_data);
        
        if (empty($validation_errors)) {
            $result = submitManpowerEntry($entry_data);
            if ($result['success']) {
                $success_message = $result['message'];
                // Clear form data
                $_POST = [];
            } else {
                $error_message = $result['message'];
            }
        } else {
            $error_message = implode('<br>', $validation_errors);
        }
    }
}

// Get supervisor's recent submissions
$recent_entries = getManpowerEntries([
    'project_id' => $assigned_project ? $assigned_project['id'] : null,
    'date_from' => date('Y-m-d', strtotime('-30 days'))
]);

// Filter only this supervisor's entries
$recent_entries = array_filter($recent_entries, function($entry) {
    return $entry['supervisor_id'] == $_SESSION['user_id'];
});
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ù„ÙˆØ­Ø© ØªØ­ÙƒÙ… Ø§Ù„Ù…Ø´Ø±Ù - Ù†Ø¸Ø§Ù… ØªØªØ¨Ø¹ Ø§Ù„Ù‚ÙˆÙ‰ Ø§Ù„Ø¹Ø§Ù…Ù„Ø©</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/css/arabic-style.css">
    
    <link rel=" stylesheet\ href=\../assets/css/style.css\>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="container" style="margin-top: 70px;">
        <div class="row">
            <div class="col-md-12">
                <h1 class="page-title">
                    <i class="fa fa-dashboard"></i>
                    Ù…Ø±Ø­Ø¨Ø§Ù‹ <?php echo htmlspecialchars($current_user['full_name']); ?>
                </h1>
                
                <?php if ($assigned_project): ?>
                    <div class="project-card">
                        <div class="project-code"><?php echo htmlspecialchars($assigned_project['project_code']); ?></div>
                        <div class="project-name"><?php echo htmlspecialchars($assigned_project['project_name']); ?></div>
                        <div class="project-location">
                            <i class="fa fa-map-marker"></i>
                            <?php echo htmlspecialchars($assigned_project['location']); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-8">
                <div class="form-section">
                    <h3><i class="fa fa-plus-circle"></i> Ø¥Ø¯Ø®Ø§Ù„ Ø¨ÙŠØ§Ù†Ø§Øª Ø§Ù„Ù‚ÙˆÙ‰ Ø§Ù„Ø¹Ø§Ù…Ù„Ø©</h3>
                    
                    <!-- Personnel Counter -->
                    <?php if ($project_requirements): ?>
                    <div class="personnel-counter">
                        <div class="counter-header">
                            <h4><i class="fa fa-users"></i> Ø¹Ø¯Ø§Ø¯ Ø£ÙØ±Ø§Ø¯ Ø§Ù„Ø£Ù…Ù†</h4>
                        </div>
                        <div class="counter-stats">
                            <div class="counter-item counter-current">
                                <span class="counter-number" id="currentCount">0</span>
                                <div class="counter-label">Ø§Ù„Ø­Ø§Ù„ÙŠ</div>
                            </div>
                            <div class="counter-item counter-minimum">
                                <span class="counter-number"><?php echo $project_requirements['minimum_personnel']; ?></span>
                                <div class="counter-label">Ø§Ù„Ø­Ø¯ Ø§Ù„Ø£Ø¯Ù†Ù‰</div>
                            </div>
                            <div class="counter-item counter-required">
                                <span class="counter-number"><?php echo $project_requirements['required_personnel']; ?></span>
                                <div class="counter-label">Ø§Ù„Ù…Ø·Ù„ÙˆØ¨</div>
                            </div>
                        </div>
                        <div class="counter-progress">
                            <div class="counter-progress-bar" id="progressBar"></div>
                        </div>
                        <div class="counter-status" id="counterStatus">
                            ÙŠØ±Ø¬Ù‰ Ø¥Ø¶Ø§ÙØ© Ø£ÙØ±Ø§Ø¯ Ø§Ù„Ø£Ù…Ù† Ù„Ù„ÙˆØµÙˆÙ„ Ù„Ù„Ø­Ø¯ Ø§Ù„Ø£Ø¯Ù†Ù‰
                        </div>
                    </div>
                    <?php endif; ?>
                    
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
                    
                    <form method="POST" action="" id="manpowerForm" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="row">
                            <?php if (!$assigned_project): ?>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="project_id">Ø§Ù„Ù…Ø´Ø±ÙˆØ¹ *</label>
                                        <select class="form-control" id="project_id" name="project_id" required>
                                            <option value="">Ø§Ø®ØªØ± Ø§Ù„Ù…Ø´Ø±ÙˆØ¹</option>
                                            <?php foreach ($projects as $project): ?>
                                                <option value="<?php echo $project['id']; ?>" 
                                                        <?php echo (($_POST['project_id'] ?? '') == $project['id']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($project['project_name']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            <?php else: ?>
                                <input type="hidden" name="project_id" value="<?php echo $assigned_project['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="shift_id">Ø§Ù„ÙˆØ±Ø¯ÙŠØ© *</label>
                                    <select class="form-control" id="shift_id" name="shift_id" required>
                                        <option value="">Ø§Ø®ØªØ± Ø§Ù„ÙˆØ±Ø¯ÙŠØ©</option>
                                        <?php foreach ($shifts as $shift): ?>
                                            <option value="<?php echo $shift['id']; ?>" 
                                                    <?php echo (($_POST['shift_id'] ?? '') == $shift['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($shift['shift_name']); ?>
                                                (<?php echo formatTime($shift['start_time']) . ' - ' . formatTime($shift['end_time']); ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="entry_date">Ø§Ù„ØªØ§Ø±ÙŠØ® *</label>
                                    <input type="date" class="form-control" id="entry_date" name="entry_date" 
                                           value="<?php echo $_POST['entry_date'] ?? date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <h4><i class="fa fa-users"></i> Ø¨ÙŠØ§Ù†Ø§Øª Ø§Ù„Ø£ÙØ±Ø§Ø¯</h4>
                        
                        <div id="personnelContainer">
                            <div class="personnel-entry">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Ø§Ù„ØªØ¹ÙŠÙŠÙ†</label>
                                            <select class="form-control assignment-type" name="personnel_details[0][assignment_type]" onchange="toggleEmployeeId(this)">
                                                <option value="">Ø§Ø®ØªØ± Ù†ÙˆØ¹ Ø§Ù„ØªØ¹ÙŠÙŠÙ†</option>
                                                <option value="company_management">Ø´Ø±ÙƒÙ‡ Ø§Ø¯Ø§Ø±Ù‡</option>
                                                <option value="external_assignment">ØªØ¹ÙŠÙŠÙ† Ø®Ø§Ø±Ø¬ÙŠ</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Ø§Ø³Ù… Ø§Ù„ÙØ±Ø¯ *</label>
                                            <input type="text" class="form-control" name="personnel_names[]" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Ø±Ù‚Ù… Ø§Ù„Ù…ÙˆØ¸Ù</label>
                                            <input type="text" class="form-control employee-id-field" name="personnel_details[0][employee_id]" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Ø§Ù„Ù…Ù†ØµØ¨</label>
                                            <select class="form-control" name="personnel_details[0][position]">
                                                <option value="">Ø§Ø®ØªØ± Ø§Ù„Ù…Ù†ØµØ¨</option>
                                                <option value="Ù…Ø´Ø±Ù">Ù…Ø´Ø±Ù</option>
                                                <option value="ÙØ±Ø¯ Ø§Ù…Ù†">ÙØ±Ø¯ Ø§Ù…Ù†</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Ø§Ù„Ù†Ù‚Ø·Ù‡ Ø§Ù„Ø§Ù…Ù†ÙŠÙ‡</label>
                                            <div class="searchable-dropdown" data-name="personnel_details[0][security_point_id]">
                                                <input type="text" 
                                                       class="security-point-input" 
                                                       placeholder="Ø§Ø®ØªØ± Ø£Ùˆ Ø§Ø¨Ø­Ø« Ø¹Ù† Ø§Ù„Ù†Ù‚Ø·Ø© Ø§Ù„Ø£Ù…Ù†ÙŠØ©..."
                                                       autocomplete="off">
                                                <i class="fa fa-chevron-down dropdown-arrow"></i>
                                                <div class="dropdown-list">
                                                    <!-- Options will be populated by JavaScript -->
                                                </div>
                                                <input type="hidden" name="personnel_details[0][security_point_id]" class="security-point-value">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Ø§Ù„Ø­Ø¶ÙˆØ±</label>
                                            <select class="form-control" name="personnel_details[0][attendance_status]">
                                                <option value="present">Ø­Ø§Ø¶Ø±</option>
                                                <option value="absent">ØºØ§Ø¦Ø¨</option>
                                                <option value="late">Ù…ØªØ£Ø®Ø±</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-10">
                                        <div class="form-group">
                                            <label>Ù…Ù„Ø§Ø­Ø¸Ø§Øª</label>
                                            <input type="text" class="form-control" name="personnel_details[0][notes]">
                                            <input type="hidden" name="personnel_details[0][name]" class="personnel-name-hidden">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>&nbsp;</label>
                                            <button type="button" class="btn remove-personnel-btn form-control" onclick="removePersonnel(this)" style="display: none;">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <button type="button" class="btn add-personnel-btn" onclick="addPersonnel()">
                                    <i class="fa fa-plus"></i> Ø¥Ø¶Ø§ÙØ© ÙØ±Ø¯ Ø¢Ø®Ø±
                                </button>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="supervisor_notes">Ù…Ù„Ø§Ø­Ø¸Ø§Øª Ø§Ù„Ù…Ø´Ø±Ù</label>
                            <textarea class="form-control" id="supervisor_notes" name="supervisor_notes" 
                                      rows="3"><?php echo htmlspecialchars($_POST['supervisor_notes'] ?? ''); ?></textarea>
                        </div>
                        
                        <!-- File Attachment Section -->
                        <div class="form-section">
                            <div class="attachment-header">
                                <label><i class="fa fa-paperclip"></i> Ø¥Ø±ÙØ§Ù‚ Ù…Ù„ÙØ§Øª (Ø§Ø®ØªÙŠØ§Ø±ÙŠ)</label>
                                <small class="text-muted">ÙŠÙ…ÙƒÙ†Ùƒ Ø¥Ø±ÙØ§Ù‚ ØµÙˆØ±ØŒ Ù…Ø³ØªÙ†Ø¯Ø§ØªØŒ Ø£Ùˆ Ù…Ù„ÙØ§Øª Ø£Ø®Ø±Ù‰ Ù„Ø¯Ø¹Ù… ØªÙ‚Ø±ÙŠØ±Ùƒ</small>
                            </div>
                            
                            <div class="file-upload-area" id="fileUploadArea">
                                <div class="upload-zone" onclick="document.getElementById('fileInput').click()">
                                    <div class="upload-icon">
                                        <i class="fa fa-cloud-upload fa-3x"></i>
                                    </div>
                                    <div class="upload-text">
                                        <p><strong>Ø§Ø¶ØºØ· Ù„Ø§Ø®ØªÙŠØ§Ø± Ø§Ù„Ù…Ù„ÙØ§Øª (Ù…ØªØ¹Ø¯Ø¯Ø©)</strong></p>
                                        <p class="text-muted">Ø£Ùˆ Ø§Ø³Ø­Ø¨ Ø§Ù„Ù…Ù„ÙØ§Øª Ù‡Ù†Ø§ - ÙŠÙ…ÙƒÙ† Ø¥Ø®ØªÙŠØ§Ø± Ø¹Ø¯Ø© Ù…Ù„ÙØ§Øª</p>
                                        <p class="file-types">Ø§Ù„Ø£Ù†ÙˆØ§Ø¹ Ø§Ù„Ù…Ø¯Ø¹ÙˆÙ…Ø©: PDF, DOC, DOCX, JPG, PNG, MP4 (Ø§Ù„Ø­Ø¯ Ø§Ù„Ø£Ù‚ØµÙ‰: 10 Ù…ÙŠØ¬Ø§Ø¨Ø§ÙŠØª Ù„ÙƒÙ„ Ù…Ù„Ù)</p>
                                    </div>
                                </div>
                                
                                <input type="file" id="fileInput" name="attachments[]" multiple 
                                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.mp4,.avi,.mov" 
                                       style="display: none;">
                                
                                <div class="selected-files" id="selectedFiles" style="display: none;">
                                    <h6><i class="fa fa-files-o"></i> Ø§Ù„Ù…Ù„ÙØ§Øª Ø§Ù„Ù…Ø­Ø¯Ø¯Ø©:</h6>
                                    <div class="files-list" id="filesList"></div>
                                </div>
                                
                                <!-- Image Preview Section -->
                                <div class="image-preview-section" id="imagePreviewSection" style="display: none;">
                                    <h6><i class="fa fa-image"></i> Ù…Ø¹Ø§ÙŠÙ†Ø© Ø§Ù„ØµÙˆØ±:</h6>
                                    <div class="image-preview-grid" id="imagePreviewGrid"></div>
                                </div>
                            </div>
                            
                            <div class="upload-guidelines">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6><i class="fa fa-check-circle text-success"></i> Ø§Ù„Ø£Ù†ÙˆØ§Ø¹ Ø§Ù„Ù…Ø³Ù…ÙˆØ­Ø©:</h6>
                                        <ul class="guidelines-list">
                                            <li>Ù…Ø³ØªÙ†Ø¯Ø§Øª: PDF, DOC, DOCX</li>
                                            <li>ØµÙˆØ±: JPG, PNG, JPEG</li>
                                            <li>ÙÙŠØ¯ÙŠÙˆ: MP4, AVI, MOV</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h6><i class="fa fa-info-circle text-info"></i> Ø¥Ø±Ø´Ø§Ø¯Ø§Øª:</h6>
                                        <ul class="guidelines-list">
                                            <li>Ø§Ù„Ø­Ø¯ Ø§Ù„Ø£Ù‚ØµÙ‰ Ù„Ø­Ø¬Ù… Ø§Ù„Ù…Ù„Ù: 10 Ù…ÙŠØ¬Ø§Ø¨Ø§ÙŠØª</li>
                                            <li>ÙŠÙ…ÙƒÙ† Ø¥Ø±ÙØ§Ù‚ Ø¹Ø¯Ø© Ù…Ù„ÙØ§Øª ÙˆØµÙˆØ± ÙÙŠ Ù†ÙØ³ Ø§Ù„ÙˆÙ‚Øª</li>
                                            <li>Ø§Ù„ØµÙˆØ± Ø³ØªØ¸Ù‡Ø± ÙƒÙ…Ø¹Ø§ÙŠÙ†Ø© Ù…ØµØºØ±Ø©</li>
                                            <li>ØªØ£ÙƒØ¯ Ù…Ù† ÙˆØ¶ÙˆØ­ Ø§Ù„ØµÙˆØ± ÙˆØ§Ù„Ù…Ø³ØªÙ†Ø¯Ø§Øª</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fa fa-save"></i> Ø­ÙØ¸ Ø§Ù„Ø¨ÙŠØ§Ù†Ø§Øª
                            </button>
                            <button type="reset" class="btn btn-default btn-lg">
                                <i class="fa fa-refresh"></i> Ø¥Ø¹Ø§Ø¯Ø© ØªØ¹ÙŠÙŠÙ†
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-section">
                    <h4><i class="fa fa-history"></i> Ø¢Ø®Ø± Ø§Ù„Ø¥Ø¯Ø®Ø§Ù„Ø§Øª</h4>
                    
                    <?php if (empty($recent_entries)): ?>
                        <p class="text-muted">Ù„Ø§ ØªÙˆØ¬Ø¯ Ø¥Ø¯Ø®Ø§Ù„Ø§Øª Ø³Ø§Ø¨Ù‚Ø©</p>
                    <?php else: ?>
                        <div class="recent-entries">
                            <?php foreach (array_slice($recent_entries, 0, 5) as $entry): ?>
                                <div class="entry-item">
                                    <div class="entry-date">
                                        <i class="fa fa-calendar"></i>
                                        <?php echo formatDate($entry['entry_date'], 'd/m/Y'); ?>
                                    </div>
                                    <div class="entry-shift">
                                        <?php echo htmlspecialchars($entry['shift_name']); ?>
                                    </div>
                                    <div class="entry-personnel">
                                        <i class="fa fa-users"></i>
                                        <?php echo $entry['total_personnel']; ?> Ø£ÙØ±Ø§Ø¯
                                    </div>
                                    <div class="entry-status">
                                        <?php echo getStatusBadge($entry['approval_status']); ?>
                                    </div>
                                </div>
                                <hr>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="dashboard-card">
                    <div class="card-icon" style="background: #3498db;">
                        <i class="fa fa-info-circle"></i>
                    </div>
                    <div class="card-title">ØªØ¹Ù„ÙŠÙ…Ø§Øª Ù…Ù‡Ù…Ø©</div>
                    <ul style="text-align: right; font-size: 14px; line-height: 1.6;">
                        <li>ÙŠØ¬Ø¨ Ø¥Ø¯Ø®Ø§Ù„ Ø¨ÙŠØ§Ù†Ø§Øª ÙƒÙ„ ÙˆØ±Ø¯ÙŠØ© Ù‚Ø¨Ù„ Ø§Ù†ØªÙ‡Ø§Ø¦Ù‡Ø§</li>
                        <li>ØªØ£ÙƒØ¯ Ù…Ù† Ø¯Ù‚Ø© Ø£Ø³Ù…Ø§Ø¡ Ø§Ù„Ø£ÙØ±Ø§Ø¯</li>
                        <li>Ø£Ø¶Ù Ø£ÙŠ Ù…Ù„Ø§Ø­Ø¸Ø§Øª Ù…Ù‡Ù…Ø© ÙÙŠ Ø§Ù„Ø­Ù‚Ù„ Ø§Ù„Ù…Ø®ØµØµ</li>
                        <li>ÙÙŠ Ø­Ø§Ù„Ø© ÙˆØ¬ÙˆØ¯ Ù…Ø´ÙƒÙ„Ø©ØŒ ØªÙˆØ§ØµÙ„ Ù…Ø¹ Ø§Ù„Ù…Ø¯ÙŠØ±</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script>
        // Security points data for JavaScript use
        const securityPoints = <?php echo json_encode($security_points, JSON_UNESCAPED_UNICODE); ?>;
        
        // Project requirements data for JavaScript use
        const projectRequirements = <?php echo json_encode($project_requirements, JSON_UNESCAPED_UNICODE); ?>;
        
        // Initialize Bootstrap components when page loads
        $(document).ready(function() {
            console.log('Supervisor dashboard loaded');
            
            // Initialize Bootstrap dropdowns
            $('.dropdown-toggle').dropdown();
            
            // Fix dropdown functionality for header
            $(document).on('click', '.dropdown-toggle', function(e) {
                e.preventDefault();
                var $dropdown = $(this).closest('.dropdown');
                $('.dropdown').not($dropdown).removeClass('open');
                $dropdown.toggleClass('open');
            });
            
            // Close dropdowns when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.dropdown').length) {
                    $('.dropdown').removeClass('open');
                }
            });
            
            // Handle navbar toggle for mobile
            $('.navbar-toggle').on('click', function() {
                var target = $(this).attr('data-target');
                $(target).collapse('toggle');
            });
            
            // Initialize profile modal
            $('#profileModal').modal({
                show: false
            });
            
            // Add keyboard navigation support
            $(document).keydown(function(e) {
                // ESC key closes dropdowns and modals
                if (e.keyCode === 27) {
                    $('.dropdown').removeClass('open');
                    $('.modal').modal('hide');
                }
            });
            
            // Add ARIA attributes for accessibility
            $('.dropdown-toggle').attr('aria-haspopup', 'true');
            $('.dropdown-toggle').attr('aria-expanded', 'false');
            
            // Update ARIA attributes when dropdown state changes
            $('.dropdown').on('show.bs.dropdown', function() {
                $(this).find('.dropdown-toggle').attr('aria-expanded', 'true');
            });
            
            $('.dropdown').on('hide.bs.dropdown', function() {
                $(this).find('.dropdown-toggle').attr('aria-expanded', 'false');
            });
            
            console.log('Bootstrap components initialized successfully');
        });

        let personnelCount = 1;
        
        // Personnel Counter Functions
        function updatePersonnelCounter() {
            if (!projectRequirements) return;
            
            const entries = document.querySelectorAll('.personnel-entry');
            let securityCount = 0;
            
            entries.forEach(entry => {
                const positionSelect = entry.querySelector('select[name*="[position]"]');
                if (positionSelect && positionSelect.value) {
                    const position = positionSelect.value;
                    if (position === 'Ù…Ø´Ø±Ù' || position === 'ÙØ±Ø¯ Ø§Ù…Ù†') {
                        securityCount++;
                    }
                }
            });
            
            updateCounterDisplay(securityCount);
        }
        
        function updateCounterDisplay(currentCount) {
            if (!projectRequirements) return;
            
            const requiredPersonnel = parseInt(projectRequirements.required_personnel);
            const minimumPersonnel = parseInt(projectRequirements.minimum_personnel);
            
            // Update counter number
            document.getElementById('currentCount').textContent = currentCount;
            
            // Calculate progress percentage
            const progressPercentage = Math.min((currentCount / requiredPersonnel) * 100, 100);
            const progressBar = document.getElementById('progressBar');
            progressBar.style.width = progressPercentage + '%';
            
            // Update status and colors
            const statusElement = document.getElementById('counterStatus');
            
            if (currentCount >= requiredPersonnel) {
                // Target achieved
                progressBar.className = 'counter-progress-bar';
                statusElement.innerHTML = '<i class="fa fa-check-circle"></i> ØªÙ… Ø§Ù„ÙˆØµÙˆÙ„ Ù„Ù„Ø¹Ø¯Ø¯ Ø§Ù„Ù…Ø·Ù„ÙˆØ¨';
                statusElement.className = 'counter-status status-ok';
            } else if (currentCount >= minimumPersonnel) {
                // Above minimum but below target
                progressBar.className = 'counter-progress-bar warning';
                statusElement.innerHTML = '<i class="fa fa-exclamation-triangle"></i> ØªÙ… Ø§Ù„ÙˆØµÙˆÙ„ Ù„Ù„Ø­Ø¯ Ø§Ù„Ø£Ø¯Ù†Ù‰ - ÙŠØ­ØªØ§Ø¬ ' + (requiredPersonnel - currentCount) + ' Ø£ÙØ±Ø§Ø¯ Ø¥Ø¶Ø§ÙÙŠÙŠÙ†';
                statusElement.className = 'counter-status status-warning';
            } else if (currentCount > 0) {
                // Below minimum
                progressBar.className = 'counter-progress-bar danger';
                statusElement.innerHTML = '<i class="fa fa-times-circle"></i> Ø£Ù‚Ù„ Ù…Ù† Ø§Ù„Ø­Ø¯ Ø§Ù„Ø£Ø¯Ù†Ù‰ - ÙŠØ­ØªØ§Ø¬ ' + (minimumPersonnel - currentCount) + ' Ø£ÙØ±Ø§Ø¯ Ø¥Ø¶Ø§ÙÙŠÙŠÙ†';
                statusElement.className = 'counter-status status-danger';
            } else {
                // No personnel added
                progressBar.className = 'counter-progress-bar danger';
                statusElement.innerHTML = '<i class="fa fa-info-circle"></i> ÙŠØ±Ø¬Ù‰ Ø¥Ø¶Ø§ÙØ© Ø£ÙØ±Ø§Ø¯ Ø§Ù„Ø£Ù…Ù† Ù„Ù„ÙˆØµÙˆÙ„ Ù„Ù„Ø­Ø¯ Ø§Ù„Ø£Ø¯Ù†Ù‰';
                statusElement.className = 'counter-status status-danger';
            }
        }
        
        function addPersonnel() {
            const container = document.getElementById('personnelContainer');
            const newEntry = document.createElement('div');
            newEntry.className = 'personnel-entry';
            newEntry.innerHTML = `
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Ø§Ù„ØªØ¹ÙŠÙŠÙ†</label>
                            <select class="form-control assignment-type" name="personnel_details[${personnelCount}][assignment_type]" onchange="toggleEmployeeId(this)">
                                <option value="">Ø§Ø®ØªØ± Ù†ÙˆØ¹ Ø§Ù„ØªØ¹ÙŠÙŠÙ†</option>
                                <option value="company_management">Ø´Ø±ÙƒÙ‡ Ø§Ø¯Ø§Ø±Ù‡</option>
                                <option value="external_assignment">ØªØ¹ÙŠÙŠÙ† Ø®Ø§Ø±Ø¬ÙŠ</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Ø§Ø³Ù… Ø§Ù„ÙØ±Ø¯ *</label>
                            <input type="text" class="form-control" name="personnel_names[]" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Ø±Ù‚Ù… Ø§Ù„Ù…ÙˆØ¸Ù</label>
                            <input type="text" class="form-control employee-id-field" name="personnel_details[${personnelCount}][employee_id]" disabled>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Ø§Ù„Ù…Ù†ØµØ¨</label>
                            <select class="form-control" name="personnel_details[${personnelCount}][position]">
                                <option value="">Ø§Ø®ØªØ± Ø§Ù„Ù…Ù†ØµØ¨</option>
                                <option value="Ù…Ø´Ø±Ù">Ù…Ø´Ø±Ù</option>
                                <option value="ÙØ±Ø¯ Ø§Ù…Ù†">ÙØ±Ø¯ Ø§Ù…Ù†</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Ø§Ù„Ù†Ù‚Ø·Ù‡ Ø§Ù„Ø§Ù…Ù†ÙŠÙ‡</label>
                            <div class="searchable-dropdown" data-name="personnel_details[${personnelCount}][security_point_id]">
                                <input type="text" 
                                       class="security-point-input" 
                                       placeholder="Ø§Ø®ØªØ± Ø£Ùˆ Ø§Ø¨Ø­Ø« Ø¹Ù† Ø§Ù„Ù†Ù‚Ø·Ø© Ø§Ù„Ø£Ù…Ù†ÙŠØ©..."
                                       autocomplete="off">
                                <i class="fa fa-chevron-down dropdown-arrow"></i>
                                <div class="dropdown-list">
                                    <!-- Options will be populated by JavaScript -->
                                </div>
                                <input type="hidden" name="personnel_details[${personnelCount}][security_point_id]" class="security-point-value">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Ø§Ù„Ø­Ø¶ÙˆØ±</label>
                            <select class="form-control" name="personnel_details[${personnelCount}][attendance_status]">
                                <option value="present">Ø­Ø§Ø¶Ø±</option>
                                <option value="absent">ØºØ§Ø¦Ø¨</option>
                                <option value="late">Ù…ØªØ£Ø®Ø±</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-10">
                        <div class="form-group">
                            <label>Ù…Ù„Ø§Ø­Ø¸Ø§Øª</label>
                            <input type="text" class="form-control" name="personnel_details[${personnelCount}][notes]">
                            <input type="hidden" name="personnel_details[${personnelCount}][name]" class="personnel-name-hidden">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <button type="button" class="btn remove-personnel-btn form-control" onclick="removePersonnel(this)">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            
            container.appendChild(newEntry);
            
            // Initialize searchable dropdown for the new entry
            const searchableDropdown = newEntry.querySelector('.searchable-dropdown');
            initializeSearchableDropdown(searchableDropdown);
            
            // Add event listener for position change to update counter
            const positionSelect = newEntry.querySelector('select[name*="[position]"]');
            if (positionSelect) {
                positionSelect.addEventListener('change', updatePersonnelCounter);
            }
            
            personnelCount++;
            updateRemoveButtons();
            updatePersonnelCounter();
        }
        
        function removePersonnel(button) {
            const entry = button.closest('.personnel-entry');
            entry.remove();
            updateRemoveButtons();
            updatePersonnelCounter();
        }
        
        function updateRemoveButtons() {
            const entries = document.querySelectorAll('.personnel-entry');
            entries.forEach((entry, index) => {
                const removeBtn = entry.querySelector('.remove-personnel-btn');
                if (entries.length > 1) {
                    removeBtn.style.display = 'block';
                } else {
                    removeBtn.style.display = 'none';
                }
            });
        }
        
        // Function to initialize searchable dropdown
        function initializeSearchableDropdown(dropdownElement) {
            const input = dropdownElement.querySelector('.security-point-input');
            const dropdownList = dropdownElement.querySelector('.dropdown-list');
            const hiddenInput = dropdownElement.querySelector('.security-point-value');
            
            // Populate initial options
            populateDropdownOptions(dropdownList, securityPoints);
            
            // Add event listeners
            input.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const filteredPoints = securityPoints.filter(point => 
                    point.point_name.toLowerCase().includes(searchTerm)
                );
                populateDropdownOptions(dropdownList, filteredPoints);
                showDropdown(dropdownList);
                
                // Clear hidden value if input is modified
                if (hiddenInput.value && this.value !== getPointNameById(hiddenInput.value)) {
                    hiddenInput.value = '';
                }
            });
            
            input.addEventListener('click', function() {
                populateDropdownOptions(dropdownList, securityPoints);
                showDropdown(dropdownList);
            });
            
            input.addEventListener('focus', function() {
                populateDropdownOptions(dropdownList, securityPoints);
                showDropdown(dropdownList);
            });
            
            // Keyboard navigation
            input.addEventListener('keydown', function(e) {
                const items = dropdownList.querySelectorAll('.dropdown-item:not(.no-results)');
                const highlighted = dropdownList.querySelector('.dropdown-item.highlighted');
                
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (highlighted) {
                        highlighted.classList.remove('highlighted');
                        const next = highlighted.nextElementSibling;
                        if (next && !next.classList.contains('no-results')) {
                            next.classList.add('highlighted');
                        } else if (items.length > 0) {
                            items[0].classList.add('highlighted');
                        }
                    } else if (items.length > 0) {
                        items[0].classList.add('highlighted');
                    }
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (highlighted) {
                        highlighted.classList.remove('highlighted');
                        const prev = highlighted.previousElementSibling;
                        if (prev && !prev.classList.contains('no-results')) {
                            prev.classList.add('highlighted');
                        } else if (items.length > 0) {
                            items[items.length - 1].classList.add('highlighted');
                        }
                    } else if (items.length > 0) {
                        items[items.length - 1].classList.add('highlighted');
                    }
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    if (highlighted && !highlighted.classList.contains('no-results')) {
                        selectOption(highlighted, input, hiddenInput, dropdownList);
                    }
                } else if (e.key === 'Escape') {
                    hideDropdown(dropdownList);
                }
            });
        }
        
        // Function to populate dropdown options
        function populateDropdownOptions(dropdownList, points) {
            dropdownList.innerHTML = '';
            
            if (points && points.length > 0) {
                points.forEach(function(point) {
                    const item = document.createElement('div');
                    item.className = 'dropdown-item';
                    item.textContent = point.point_name;
                    item.setAttribute('data-value', point.id);
                    item.setAttribute('data-text', point.point_name);
                    
                    item.addEventListener('click', function() {
                        const input = dropdownList.parentElement.querySelector('.security-point-input');
                        const hiddenInput = dropdownList.parentElement.querySelector('.security-point-value');
                        selectOption(this, input, hiddenInput, dropdownList);
                    });
                    
                    dropdownList.appendChild(item);
                });
            } else {
                const noResults = document.createElement('div');
                noResults.className = 'dropdown-item no-results';
                noResults.textContent = 'Ù„Ø§ ØªÙˆØ¬Ø¯ Ù†ØªØ§Ø¦Ø¬';
                dropdownList.appendChild(noResults);
            }
        }
        
        // Function to select an option
        function selectOption(item, input, hiddenInput, dropdownList) {
            const value = item.getAttribute('data-value');
            const text = item.getAttribute('data-text');
            
            input.value = text;
            hiddenInput.value = value;
            hideDropdown(dropdownList);
            
            // Remove any highlighted items
            dropdownList.querySelectorAll('.dropdown-item').forEach(i => i.classList.remove('highlighted'));
        }
        
        // Function to show dropdown
        function showDropdown(dropdownList) {
            dropdownList.classList.add('show');
        }
        
        // Function to hide dropdown
        function hideDropdown(dropdownList) {
            dropdownList.classList.remove('show');
            dropdownList.querySelectorAll('.dropdown-item').forEach(i => i.classList.remove('highlighted'));
        }
        
        // Helper function to get point name by ID
        function getPointNameById(id) {
            const point = securityPoints.find(p => p.id == id);
            return point ? point.point_name : '';
        }

        // Function to toggle employee ID field based on assignment type
        function toggleEmployeeId(selectElement) {
            const entry = selectElement.closest('.personnel-entry');
            const employeeIdField = entry.querySelector('.employee-id-field');
            
            if (selectElement.value === 'company_management') {
                // Enable the employee ID field for company management
                employeeIdField.disabled = false;
                employeeIdField.style.backgroundColor = '';
                employeeIdField.setAttribute('placeholder', 'Ø£Ø¯Ø®Ù„ Ø±Ù‚Ù… Ø§Ù„Ù…ÙˆØ¸Ù');
            } else if (selectElement.value === 'external_assignment') {
                // Disable the employee ID field for external assignment
                employeeIdField.disabled = true;
                employeeIdField.value = '';
                employeeIdField.style.backgroundColor = '#f5f5f5';
                employeeIdField.setAttribute('placeholder', 'ØºÙŠØ± Ù…Ø·Ù„ÙˆØ¨ Ù„Ù„ØªØ¹ÙŠÙŠÙ† Ø§Ù„Ø®Ø§Ø±Ø¬ÙŠ');
            } else {
                // Default state - disabled
                employeeIdField.disabled = true;
                employeeIdField.value = '';
                employeeIdField.style.backgroundColor = '#f5f5f5';
                employeeIdField.setAttribute('placeholder', 'Ø§Ø®ØªØ± Ù†ÙˆØ¹ Ø§Ù„ØªØ¹ÙŠÙŠÙ† Ø£ÙˆÙ„Ø§Ù‹');
            }
        }

        // Sync personnel names with hidden fields
        document.addEventListener('input', function(e) {
            if (e.target.name === 'personnel_names[]') {
                const entry = e.target.closest('.personnel-entry');
                const hiddenField = entry.querySelector('.personnel-name-hidden');
                if (hiddenField) {
                    hiddenField.value = e.target.value;
                }
            }
        });
        
        // Form validation
        document.getElementById('manpowerForm').addEventListener('submit', function(e) {
            const personnelNames = document.querySelectorAll('input[name="personnel_names[]"]');
            let hasValidNames = false;
            
            personnelNames.forEach(input => {
                if (input.value.trim() !== '') {
                    hasValidNames = true;
                }
            });
            
            if (!hasValidNames) {
                e.preventDefault();
                alert('ÙŠØ¬Ø¨ Ø¥Ø¯Ø®Ø§Ù„ Ø§Ø³Ù… ÙØ±Ø¯ ÙˆØ§Ø­Ø¯ Ø¹Ù„Ù‰ Ø§Ù„Ø£Ù‚Ù„');
                return false;
            }
        });
        
        // Initialize employee ID fields on page load
        function initializeEmployeeIdFields() {
            const employeeIdFields = document.querySelectorAll('.employee-id-field');
            employeeIdFields.forEach(field => {
                field.style.backgroundColor = '#f5f5f5';
                field.setAttribute('placeholder', 'Ø§Ø®ØªØ± Ù†ÙˆØ¹ Ø§Ù„ØªØ¹ÙŠÙŠÙ† Ø£ÙˆÙ„Ø§Ù‹');
            });
        }

        // Initialize security points searchable dropdowns on page load
        function initializeSecurityPointsDropdowns() {
            const searchableDropdowns = document.querySelectorAll('.searchable-dropdown');
            searchableDropdowns.forEach(dropdown => {
                initializeSearchableDropdown(dropdown);
            });
        }
        
        // Initialize personnel counter and position listeners
        function initializePersonnelCounter() {
            // Add event listener for the initial position select
            const initialPositionSelect = document.querySelector('select[name="personnel_details[0][position]"]');
            if (initialPositionSelect) {
                initialPositionSelect.addEventListener('change', updatePersonnelCounter);
            }
            
            // Initialize counter display
            updatePersonnelCounter();
        }
        
        // Global event handler to close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.searchable-dropdown')) {
                const dropdownLists = document.querySelectorAll('.dropdown-list');
                dropdownLists.forEach(list => {
                    hideDropdown(list);
                });
            }
        });

        // File Upload Functionality
        let selectedFiles = [];
        const maxFileSize = 10 * 1024 * 1024; // 10MB
        const allowedTypes = {
            'application/pdf': 'fa-file-pdf-o',
            'application/msword': 'fa-file-word-o',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document': 'fa-file-word-o',
            'image/jpeg': 'fa-file-image-o',
            'image/jpg': 'fa-file-image-o',
            'image/png': 'fa-file-image-o',
            'video/mp4': 'fa-file-video-o',
            'video/avi': 'fa-file-video-o',
            'video/quicktime': 'fa-file-video-o'
        };
        
        function initializeFileUpload() {
            const fileInput = document.getElementById('fileInput');
            const uploadZone = document.querySelector('.upload-zone');
            const filesList = document.getElementById('filesList');
            const selectedFilesDiv = document.getElementById('selectedFiles');
            
            // File input change event
            fileInput.addEventListener('change', function(e) {
                handleFiles(e.target.files);
            });
            
            // Drag and drop events
            uploadZone.addEventListener('dragover', function(e) {
                e.preventDefault();
                e.stopPropagation();
                uploadZone.classList.add('drag-over');
            });
            
            uploadZone.addEventListener('dragleave', function(e) {
                e.preventDefault();
                e.stopPropagation();
                uploadZone.classList.remove('drag-over');
            });
            
            uploadZone.addEventListener('drop', function(e) {
                e.preventDefault();
                e.stopPropagation();
                uploadZone.classList.remove('drag-over');
                
                const files = e.dataTransfer.files;
                handleFiles(files);
            });
        }
        
        function handleFiles(files) {
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                
                // Validate file
                const validation = validateFile(file);
                if (validation.valid) {
                    // Check if file already exists
                    const exists = selectedFiles.some(f => f.name === file.name && f.size === file.size);
                    if (!exists) {
                        selectedFiles.push(file);
                    }
                } else {
                    alert(`Ø®Ø·Ø£ ÙÙŠ Ø§Ù„Ù…Ù„Ù "${file.name}": ${validation.error}`);
                }
            }
            
            updateFilesDisplay();
            updateFileInput();
        }
        
        function validateFile(file) {
            // Check file type
            if (!allowedTypes.hasOwnProperty(file.type)) {
                return {
                    valid: false,
                    error: 'Ù†ÙˆØ¹ Ø§Ù„Ù…Ù„Ù ØºÙŠØ± Ù…Ø¯Ø¹ÙˆÙ…. Ø§Ù„Ø£Ù†ÙˆØ§Ø¹ Ø§Ù„Ù…Ø³Ù…ÙˆØ­Ø©: PDF, DOC, DOCX, JPG, PNG, MP4, AVI, MOV'
                };
            }
            
            // Check file size
            if (file.size > maxFileSize) {
                return {
                    valid: false,
                    error: `Ø­Ø¬Ù… Ø§Ù„Ù…Ù„Ù ÙƒØ¨ÙŠØ± Ø¬Ø¯Ø§Ù‹. Ø§Ù„Ø­Ø¯ Ø§Ù„Ø£Ù‚ØµÙ‰: ${formatFileSize(maxFileSize)}`
                };
            }
            
            return { valid: true };
        }
        
        function updateFilesDisplay() {
            const filesList = document.getElementById('filesList');
            const selectedFilesDiv = document.getElementById('selectedFiles');
            const imagePreviewSection = document.getElementById('imagePreviewSection');
            const imagePreviewGrid = document.getElementById('imagePreviewGrid');
            
            if (selectedFiles.length === 0) {
                selectedFilesDiv.style.display = 'none';
                imagePreviewSection.style.display = 'none';
                return;
            }
            
            selectedFilesDiv.style.display = 'block';
            filesList.innerHTML = '';
            
            // Separate images from other files
            const images = [];
            const otherFiles = [];
            
            selectedFiles.forEach((file, index) => {
                if (isImageFile(file.type)) {
                    images.push({file, index});
                } else {
                    otherFiles.push({file, index});
                }
            });
            
            // Display non-image files in the regular list
            otherFiles.forEach(({file, index}) => {
                const fileItem = document.createElement('div');
                fileItem.className = 'file-item';
                
                const fileIcon = getFileIcon(file.type);
                
                fileItem.innerHTML = `
                    <div class="file-info">
                        <div class="file-icon">
                            <i class="fa ${fileIcon}"></i>
                        </div>
                        <div class="file-details">
                            <div class="file-name">${file.name}</div>
                            <div class="file-size">${formatFileSize(file.size)}</div>
                        </div>
                    </div>
                    <div class="file-remove" onclick="removeFile(${index})" title="Ø¥Ø²Ø§Ù„Ø© Ø§Ù„Ù…Ù„Ù">
                        <i class="fa fa-times"></i>
                    </div>
                `;
                
                filesList.appendChild(fileItem);
            });
            
            // Display images in the preview grid
            if (images.length > 0) {
                imagePreviewSection.style.display = 'block';
                imagePreviewGrid.innerHTML = '';
                
                images.forEach(({file, index}) => {
                    const previewItem = document.createElement('div');
                    previewItem.className = 'image-preview-item';
                    
                    previewItem.innerHTML = `
                        <div class="image-loading">
                            <i class="fa fa-spinner fa-spin"></i> Ø¬Ø§Ø±ÙŠ Ø§Ù„ØªØ­Ù…ÙŠÙ„...
                        </div>
                        <div class="image-preview-info">
                            <div class="image-preview-name">${file.name}</div>
                            <div class="image-preview-size">${formatFileSize(file.size)}</div>
                        </div>
                        <button class="image-preview-remove" onclick="removeFile(${index})" title="Ø¥Ø²Ø§Ù„Ø© Ø§Ù„ØµÙˆØ±Ø©">
                            <i class="fa fa-times"></i>
                        </button>
                    `;
                    
                    imagePreviewGrid.appendChild(previewItem);
                    
                    // Load and display the image
                    loadImagePreview(file, previewItem);
                });
            } else {
                imagePreviewSection.style.display = 'none';
            }
            
            // Hide the files list if it's empty
            if (otherFiles.length === 0) {
                selectedFilesDiv.style.display = 'none';
            }
        }
        
        function isImageFile(mimeType) {
            return mimeType.startsWith('image/');
        }
        
        function loadImagePreview(file, previewItem) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const loadingDiv = previewItem.querySelector('.image-loading');
                if (loadingDiv) {
                    const img = document.createElement('img');
                    img.className = 'image-preview-img';
                    img.src = e.target.result;
                    img.alt = file.name;
                    
                    img.onload = function() {
                        loadingDiv.replaceWith(img);
                    };
                    
                    img.onerror = function() {
                        loadingDiv.innerHTML = '<i class="fa fa-exclamation-triangle"></i> Ø®Ø·Ø£ ÙÙŠ ØªØ­Ù…ÙŠÙ„ Ø§Ù„ØµÙˆØ±Ø©';
                        loadingDiv.className = 'image-error';
                    };
                }
            };
            
            reader.onerror = function() {
                const loadingDiv = previewItem.querySelector('.image-loading');
                if (loadingDiv) {
                    loadingDiv.innerHTML = '<i class="fa fa-exclamation-triangle"></i> Ø®Ø·Ø£ ÙÙŠ Ù‚Ø±Ø§Ø¡Ø© Ø§Ù„Ù…Ù„Ù';
                    loadingDiv.className = 'image-error';
                }
            };
            
            reader.readAsDataURL(file);
        }
        
        function removeFile(index) {
            selectedFiles.splice(index, 1);
            updateFilesDisplay();
            updateFileInput();
        }
        
        function updateFileInput() {
            const fileInput = document.getElementById('fileInput');
            
            // Create a new FileList-like object
            const dataTransfer = new DataTransfer();
            selectedFiles.forEach(file => {
                dataTransfer.items.add(file);
            });
            
            fileInput.files = dataTransfer.files;
        }
        
        function getFileIcon(mimeType) {
            return allowedTypes[mimeType] || 'fa-file-o';
        }
        
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Ø¨Ø§ÙŠØª';
            
            const k = 1024;
            const sizes = ['Ø¨Ø§ÙŠØª', 'ÙƒÙŠÙ„ÙˆØ¨Ø§ÙŠØª', 'Ù…ÙŠØ¬Ø§Ø¨Ø§ÙŠØª', 'Ø¬ÙŠØ¬Ø§Ø¨Ø§ÙŠØª'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }
        
        // Enhanced form validation to include file attachments
        function validateFormWithAttachments() {
            const form = document.getElementById('manpowerForm');
            const originalSubmit = form.onsubmit;
            
            form.addEventListener('submit', function(e) {
                // Validate personnel (existing validation)
                const personnelNames = document.querySelectorAll('input[name="personnel_names[]"]');
                let hasValidNames = false;
                
                personnelNames.forEach(input => {
                    if (input.value.trim() !== '') {
                        hasValidNames = true;
                    }
                });
                
                if (!hasValidNames) {
                    e.preventDefault();
                    alert('ÙŠØ¬Ø¨ Ø¥Ø¯Ø®Ø§Ù„ Ø§Ø³Ù… ÙØ±Ø¯ ÙˆØ§Ø­Ø¯ Ø¹Ù„Ù‰ Ø§Ù„Ø£Ù‚Ù„');
                    return false;
                }
                
                // Validate file attachments if any
                if (selectedFiles.length > 0) {
                    let totalSize = 0;
                    for (let file of selectedFiles) {
                        totalSize += file.size;
                        
                        const validation = validateFile(file);
                        if (!validation.valid) {
                            e.preventDefault();
                            alert(`Ø®Ø·Ø£ ÙÙŠ Ø§Ù„Ù…Ù„Ù "${file.name}": ${validation.error}`);
                            return false;
                        }
                    }
                    
                    // Check total size (max 50MB for all files)
                    const maxTotalSize = 50 * 1024 * 1024;
                    if (totalSize > maxTotalSize) {
                        e.preventDefault();
                        alert(`Ø¥Ø¬Ù…Ø§Ù„ÙŠ Ø­Ø¬Ù… Ø§Ù„Ù…Ù„ÙØ§Øª ÙƒØ¨ÙŠØ± Ø¬Ø¯Ø§Ù‹. Ø§Ù„Ø­Ø¯ Ø§Ù„Ø£Ù‚ØµÙ‰: ${formatFileSize(maxTotalSize)}`);
                        return false;
                    }
                }
                
                // Show loading state
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Ø¬Ø§Ø±ÙŠ Ø§Ù„Ø­ÙØ¸...';
                
                // Re-enable button after a delay if form submission fails
                setTimeout(() => {
                    if (submitBtn.disabled) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    }
                }, 10000);
            });
        }
        
        // Initialize
        updateRemoveButtons();
        initializeEmployeeIdFields();
        initializeSecurityPointsDropdowns();
        initializePersonnelCounter();
        initializeFileUpload();
        validateFormWithAttachments();
    </script>
</body>
</html>
