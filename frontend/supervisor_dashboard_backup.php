<?php
require_once '../includes/auth.php';

// Require supervisor role
requireRole(['supervisor', 'section_head', 'director']);

$current_user = getCurrentUser();

// Data will be loaded via APIs in JavaScript
?>

<?php include '../header.php'; ?>

<link rel="stylesheet" href="../assets/css/style.css">
        
        <div class="row">
            <div class="col-md-12">
                <h1 class="page-title">
                    <i class="fa fa-dashboard"></i>
                    مرحباً <?php echo htmlspecialchars($current_user['full_name']); ?>
                </h1>
                
                <!-- Project Card -->
                <div class="project-card" id="project-card">
                    <h4><i class="fas fa-project-diagram"></i> معلومات المشروع</h4>
                    <div class="project-code" id="project-code">كود المشروع: سيتم التحميل...</div>
                    <div class="project-name" id="project-name">اسم المشروع: سيتم التحميل...</div>
                    <div class="project-location">
                        <i class="fa fa-map-marker"></i>
                        <span id="project-location">الموقع: سيتم التحميل...</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-8">
                <div class="form-section">
                    <h3><i class="fa fa-plus-circle"></i> إدخال بيانات القوى العاملة</h3>
                    
                    <!-- Personnel Counter -->
                    <div class="personnel-counter" id="personnel-counter">
                        <div class="counter-header">
                            <h4><i class="fa fa-users"></i> Ø¹Ø¯Ø§Ø¯ Ø£ÙØ±Ø§Ø¯ Ø§Ù„Ø£Ù…Ù†</h4>
                        </div>
                        <div class="counter-stats">
                            <div class="counter-item counter-current">
                                <span class="counter-number" id="currentCount">0</span>
                                <div class="counter-label">الحالي</div>
                            </div>
                            <div class="counter-item counter-minimum">
                                <span class="counter-number" id="minimumCount">0</span>
                                <div class="counter-label">الحد الأدنى</div>
                            </div>
                            <div class="counter-item counter-required">
                                <span class="counter-number" id="requiredCount">0</span>
                                <div class="counter-label">المطلوب</div>
                            </div>
                        </div>
                        <div class="counter-progress">
                            <div class="counter-progress-bar" id="progressBar"></div>
                        </div>
                        <div class="counter-status" id="counterStatus">
                            ÙŠØ±Ø¬Ù‰ Ø¥Ø¶Ø§ÙØ© Ø£ÙØ±Ø§Ø¯ Ø§Ù„Ø£Ù…Ù† Ù„Ù„ÙˆØµÙˆÙ„ Ù„Ù„Ø­Ø¯ Ø§Ù„Ø£Ø¯Ù†Ù‰
                        </div>
                    </div>
                    
                    <!-- Alert Messages (will be populated by JavaScript) -->
                    <div id="alert-container"></div>
                    
                    <form id="manpowerForm">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="row">
                            <div class="col-md-6" id="project-selection">
                                    <div class="form-group">
                                        <label for="project_id">Ø§Ù„Ù…Ø´Ø±ÙˆØ¹ *</label>
                                        <select class="form-control" id="project_id" name="project_id" required>
                                            <option value="">Ø¬Ø§Ø±ÙŠ ØªØ­Ù…ÙŠÙ„ Ø§Ù„Ù…Ø´Ø§Ø±ÙŠØ¹...</option>
                                        </select>
                                    </div>
                                </div>
                            
                            <input type="hidden" id="assigned_project_id" name="project_id" value="">
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="shift_id">Ø§Ù„ÙˆØ±Ø¯ÙŠØ© *</label>
                                    <select class="form-control" id="shift_id" name="shift_id" required>
                                        <option value="">Ø§Ø®ØªØ± Ø§Ù„ÙˆØ±Ø¯ÙŠØ©</option>
                                        <option value="1">Ø§Ù„ÙˆØ±Ù‚Ø© Ø§Ù„ØµØ¨Ø§Ø­ÙŠØ© (08:00 - 20:00)</option>
                                        <option value="2">Ø§Ù„ÙˆØ±Ù‚Ø© Ø§Ù„Ù…Ø³Ø§Ø¦ÙŠØ© (20:00 - 08:00)</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="entry_date">Ø§Ù„ØªØ§Ø±ÙŠØ® *</label>
                                    <input type="date" class="form-control" id="entry_date" name="entry_date" required>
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
                                            <select class="form-control assignment-type" name="personnel_details[0][assignment_type]" onchange="handleAssignmentChange(this, 0)">
                                                <option value="">Ø§Ø®ØªØ± Ù†ÙˆØ¹ Ø§Ù„ØªØ¹ÙŠÙŠÙ†</option>
                                                <option value="company_management">Ø´Ø±ÙƒÙ‡ Ø§Ø¯Ø§Ø±Ù‡</option>
                                                <option value="external_assignment">ØªØ¹ÙŠÙŠÙ† Ø®Ø§Ø±Ø¬ÙŠ</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Ø§Ø³Ù… Ø§Ù„ÙØ±Ø¯ *</label>
                                            <!-- Searchable dropdown Ù„Ù„Ø´Ø±ÙƒØ© Ø¥Ø¯Ø§Ø±Ø© -->
                                            <div class="searchable-dropdown name-dropdown" data-name="personnel_names[0]" style="display: none;">
                                                <input type="text" 
                                                       class="employee-name-input" 
                                                       placeholder="Ø§Ø®ØªØ± Ø£Ùˆ Ø§Ø¨Ø­Ø« Ø¹Ù† Ø§Ù„Ù…ÙˆØ¸Ù..."
                                                       autocomplete="off">
                                                <i class="fa fa-chevron-down dropdown-arrow"></i>
                                                <div class="dropdown-list">
                                                    <!-- Options will be populated by JavaScript -->
                                                </div>
                                                <input type="hidden" name="personnel_names[]" class="employee-name-value">
                                                <input type="hidden" name="personnel_employee_ids[]" class="employee-id-value">
                                            </div>
                                            <!-- Input Ù„Ù„ØªØ¹ÙŠÙŠÙ† Ø§Ù„Ø®Ø§Ø±Ø¬ÙŠ -->
                                            <input type="text" class="form-control name-input" name="personnel_names[]" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Ø±Ù‚Ù… Ø§Ù„Ù…ÙˆØ¸Ù</label>
                                            <input type="text" class="form-control employee-id-field" name="personnel_details[0][employee_id]" disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Ø§Ù„Ù…Ù†ØµØ¨</label>
                                            <select class="form-control position-select" name="personnel_details[0][position]">
                                                <option value="">Ø§Ø®ØªØ± Ø§Ù„Ù…Ù†ØµØ¨</option>
                                                <option value="Ù…Ø´Ø±Ù Ø§ÙˆÙ„">Ù…Ø´Ø±Ù Ø§ÙˆÙ„</option>
                                                <option value="Ù…Ø´Ø±Ù">Ù…Ø´Ø±Ù</option>
                                                <option value="Ù… . Ù…Ø´Ø±Ù">Ù… . Ù…Ø´Ø±Ù</option>
                                                <option value="Ù…Ø±Ø§Ù‚Ø¨ Ø§Ù…Ù†">Ù…Ø±Ø§Ù‚Ø¨ Ø§Ù…Ù†</option>
                                                <option value="Ø³Ø§Ø¦Ù‚">Ø³Ø§Ø¦Ù‚</option>
                                                <option value="ÙØ±Ø¯ Ø§Ù…Ù†">ÙØ±Ø¯ Ø§Ù…Ù†</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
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
                                    <div class="col-md-3">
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
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Ù…Ù„Ø§Ø­Ø¸Ø§Øª</label>
                                            <div class="notes-input-container">
                                                <input type="text" class="form-control notes-input" name="personnel_details[0][notes]" placeholder="Ø£Ø¶Ù Ù…Ù„Ø§Ø­Ø¸Ø§Øª Ø¥Ø¶Ø§ÙÙŠØ©...">
                                                <button type="button" class="btn remove-personnel-btn" onclick="removePersonnel(this)" style="display: block;" title="Ø­Ø°Ù Ù‡Ø°Ø§ Ø§Ù„ÙØ±Ø¯">
                                                    <i class="fa fa-times"></i>
                                            </button>
                                            </div>
                                            <input type="hidden" name="personnel_details[0][name]" class="personnel-name-hidden">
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
                                      rows="3"></textarea>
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
                    
                    <!-- Recent entries will be populated by JavaScript -->
                    <div id="recent-entries-container">
                        <p class="text-muted">Ø¬Ø§Ø±ÙŠ ØªØ­Ù…ÙŠÙ„ Ø§Ù„Ø¥Ø¯Ø®Ø§Ù„Ø§Øª...</p>
                                    </div>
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
    
    <!-- jQuery and Bootstrap are loaded in header.php -->
    
    <!-- Include AJAX functions for compatibility -->
    <script src="../assets/js/ajax-functions.js?v=<?php echo time(); ?>"></script>
    <script>
        // Initialize global variables for compatibility
        var securityPoints = [];
        var projectRequirements = null;
        var selectedEmployees = new Set(); // Track selected employee IDs to prevent duplicates
        var selectedSecurityPoints = new Set(); // Track selected security point IDs to prevent duplicates
        
        // Initialize page-specific components when page loads
        $(document).ready(function() {
            console.log('Supervisor dashboard loaded');
            
            // Only initialize page-specific components, not navigation
            // The header.php handles all navigation functionality
            
            // Initialize tooltips for page content only
            setTimeout(function() {
                if (typeof $.fn.tooltip === 'function') {
                    $('[data-toggle="tooltip"]').tooltip();
                    console.log('âœ… Tooltips initialized successfully');
                }
            }, 500);
            
            console.log('Page-specific components initialized successfully');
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
            
            // Update counter numbers using original IDs
            document.getElementById('currentCount').textContent = currentCount;
            document.getElementById('requiredCount').textContent = requiredPersonnel;
            document.getElementById('minimumCount').textContent = minimumPersonnel;
            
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
                statusElement.innerHTML = '<i class="fa fa-exclamation-triangle"></i> ØªÙ… Ø§Ù„ÙˆØµÙˆÙ„ Ù„Ù„Ø­Ø¯ Ø§Ù„Ø£Ø¯Ù†Ù‰ - ÙŠØ­ØªØ§Ø¬ ' + (requiredPersonnel - currentCount) + ' Ø£ÙØ±Ø§Ø¯ Ø¥Ø¶Ø§ÙÙŠÙŠÙ† Ù„Ù„ÙˆØµÙˆÙ„ Ù„Ù„Ø¹Ø¯Ø¯ Ø§Ù„Ù…Ø·Ù„ÙˆØ¨';
                statusElement.className = 'counter-status status-warning';
            } else if (currentCount > 0) {
                // Below minimum
                progressBar.className = 'counter-progress-bar warning';
                statusElement.innerHTML = '<i class="fa fa-exclamation-triangle"></i> Ø£Ù‚Ù„ Ù…Ù† Ø§Ù„Ø­Ø¯ Ø§Ù„Ø£Ø¯Ù†Ù‰ - ÙŠÙ…ÙƒÙ† Ø§Ù„Ø­ÙØ¸ Ø¨Ø§Ù„Ø¹Ø¯Ø¯ Ø§Ù„Ø­Ø§Ù„ÙŠ Ø£Ùˆ Ø¥Ø¶Ø§ÙØ© ' + (minimumPersonnel - currentCount) + ' Ø£ÙØ±Ø§Ø¯ Ø¥Ø¶Ø§ÙÙŠÙŠÙ†';
                statusElement.className = 'counter-status status-warning';
            } else {
                // No personnel added
                progressBar.className = 'counter-progress-bar danger';
                statusElement.innerHTML = '<i class="fa fa-info-circle"></i> ÙŠØ±Ø¬Ù‰ Ø¥Ø¶Ø§ÙØ© ÙØ±Ø¯ ÙˆØ§Ø­Ø¯ Ø¹Ù„Ù‰ Ø§Ù„Ø£Ù‚Ù„ Ù„Ø­ÙØ¸ Ø§Ù„Ø¨ÙŠØ§Ù†Ø§Øª';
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
                            <select class="form-control assignment-type" name="personnel_details[${personnelCount}][assignment_type]" onchange="handleAssignmentChange(this, ${personnelCount})">
                                <option value="">Ø§Ø®ØªØ± Ù†ÙˆØ¹ Ø§Ù„ØªØ¹ÙŠÙŠÙ†</option>
                                <option value="company_management">Ø´Ø±ÙƒÙ‡ Ø§Ø¯Ø§Ø±Ù‡</option>
                                <option value="external_assignment">ØªØ¹ÙŠÙŠÙ† Ø®Ø§Ø±Ø¬ÙŠ</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Ø§Ø³Ù… Ø§Ù„ÙØ±Ø¯ *</label>
                            <!-- Searchable dropdown Ù„Ù„Ø´Ø±ÙƒØ© Ø¥Ø¯Ø§Ø±Ø© -->
                            <div class="searchable-dropdown name-dropdown" data-name="personnel_names[${personnelCount}]" style="display: none;">
                                <input type="text" 
                                       class="employee-name-input" 
                                       placeholder="Ø§Ø®ØªØ± Ø£Ùˆ Ø§Ø¨Ø­Ø« Ø¹Ù† Ø§Ù„Ù…ÙˆØ¸Ù..."
                                       autocomplete="off">
                                <i class="fa fa-chevron-down dropdown-arrow"></i>
                                <div class="dropdown-list">
                                    <!-- Options will be populated by JavaScript -->
                                </div>
                                <input type="hidden" name="personnel_names[]" class="employee-name-value">
                                <input type="hidden" name="personnel_employee_ids[]" class="employee-id-value">
                            </div>
                            <!-- Input Ù„Ù„ØªØ¹ÙŠÙŠÙ† Ø§Ù„Ø®Ø§Ø±Ø¬ÙŠ -->
                            <input type="text" class="form-control name-input" name="personnel_names[]" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Ø±Ù‚Ù… Ø§Ù„Ù…ÙˆØ¸Ù</label>
                            <input type="text" class="form-control employee-id-field" name="personnel_details[${personnelCount}][employee_id]" disabled>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Ø§Ù„Ù…Ù†ØµØ¨</label>
                            <select class="form-control position-select" name="personnel_details[${personnelCount}][position]">
                                <option value="">Ø§Ø®ØªØ± Ø§Ù„Ù…Ù†ØµØ¨</option>
                                <option value="Ù…Ø´Ø±Ù Ø§ÙˆÙ„">Ù…Ø´Ø±Ù Ø§ÙˆÙ„</option>
                                <option value="Ù…Ø´Ø±Ù">Ù…Ø´Ø±Ù</option>
                                <option value="Ù… . Ù…Ø´Ø±Ù">Ù… . Ù…Ø´Ø±Ù</option>
                                <option value="Ù…Ø±Ø§Ù‚Ø¨ Ø§Ù…Ù†">Ù…Ø±Ø§Ù‚Ø¨ Ø§Ù…Ù†</option>
                                <option value="Ø³Ø§Ø¦Ù‚">Ø³Ø§Ø¦Ù‚</option>
                                <option value="ÙØ±Ø¯ Ø§Ù…Ù†">ÙØ±Ø¯ Ø§Ù…Ù†</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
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
                    <div class="col-md-3">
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
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Ù…Ù„Ø§Ø­Ø¸Ø§Øª</label>
                            <div class="notes-input-container">
                                <input type="text" class="form-control notes-input" name="personnel_details[${personnelCount}][notes]" placeholder="Ø£Ø¶Ù Ù…Ù„Ø§Ø­Ø¸Ø§Øª Ø¥Ø¶Ø§ÙÙŠØ©...">
                                <button type="button" class="btn remove-personnel-btn" onclick="removePersonnel(this)" title="Ø­Ø°Ù Ù‡Ø°Ø§ Ø§Ù„ÙØ±Ø¯">
                                    <i class="fa fa-times"></i>
                            </button>
                            </div>
                            <input type="hidden" name="personnel_details[${personnelCount}][name]" class="personnel-name-hidden">
                        </div>
                    </div>
                </div>
            `;
            
            container.appendChild(newEntry);
            
            // Initialize security points dropdown for the new entry (skip employee name dropdown)
            const securityPointsDropdown = newEntry.querySelector('.searchable-dropdown:not(.name-dropdown)');
            if (securityPointsDropdown) {
                initializeSearchableDropdown(securityPointsDropdown);
            }
            
            // Initialize employee name dropdown for the new entry 
            const employeeNameDropdown = newEntry.querySelector('.name-dropdown');
            if (employeeNameDropdown && !employeeNameDropdown.classList.contains('initialized')) {
                initializeEmployeeSearchableDropdown(employeeNameDropdown);
                employeeNameDropdown.classList.add('initialized');
            }
            
            // Initialize name input/dropdown state for the new entry
            const nameInput = newEntry.querySelector('.name-input');
            const nameDropdown = newEntry.querySelector('.name-dropdown');
            const employeeIdField = newEntry.querySelector('.employee-id-field');
            
            if (nameInput && nameDropdown && employeeIdField) {
                // Default state: show input, hide searchable dropdown
                nameInput.style.display = 'block';
                nameInput.required = true;
                nameDropdown.style.display = 'none';
                
                const searchInput = nameDropdown.querySelector('.employee-name-input');
                if (searchInput) searchInput.required = false;
                
                employeeIdField.disabled = true;
                employeeIdField.style.backgroundColor = '#f5f5f5';
                

            }
            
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
            
            // Remove selected employee from the set before removing the entry
            const hiddenIdValue = entry.querySelector('.employee-id-value');
            if (hiddenIdValue && hiddenIdValue.value) {
                selectedEmployees.delete(hiddenIdValue.value);
            }
            
            // Remove selected security point from the set before removing the entry
            const hiddenSecurityPointValue = entry.querySelector('.security-point-value');
            if (hiddenSecurityPointValue && hiddenSecurityPointValue.value) {
                selectedSecurityPoints.delete(String(hiddenSecurityPointValue.value));
            }
            
            entry.remove();
            updateRemoveButtons();
            updatePersonnelCounter();
            
            // Update all dropdowns to make the removed items available again
            updateAllEmployeeDropdowns();
            updateAllSecurityPointDropdowns();
        }
        
        function updateRemoveButtons() {
            const entries = document.querySelectorAll('.personnel-entry');
            entries.forEach((entry, index) => {
                const removeBtn = entry.querySelector('.remove-personnel-btn');
                // Ø¥Ø¸Ù‡Ø§Ø± Ø²Ø±Ø§Ø± Ø§Ù„Ø­Ø°Ù Ø¯Ø§Ø¦Ù…Ø§Ù‹
                removeBtn.style.display = 'flex';
                
                // Ø¥Ø°Ø§ ÙƒØ§Ù† Ø§Ù„Ø¥Ø¯Ø®Ø§Ù„ Ø§Ù„ÙˆØ­ÙŠØ¯ØŒ Ù†Ø¬Ø¹Ù„ Ø§Ù„Ø²Ø±Ø§Ø± ØºÙŠØ± ÙØ¹Ø§Ù„
                if (entries.length === 1) {
                    removeBtn.style.opacity = '0.6';
                    removeBtn.onclick = function(e) {
                        e.preventDefault();
                        alert('Ù„Ø§ ÙŠÙ…ÙƒÙ† Ø­Ø°Ù Ø§Ù„Ø¥Ø¯Ø®Ø§Ù„ Ø§Ù„ÙˆØ­ÙŠØ¯. Ø£Ø¶Ù Ø¥Ø¯Ø®Ø§Ù„ Ø¢Ø®Ø± Ø£ÙˆÙ„Ø§Ù‹.');
                        return false;
                    };
                } else {
                    removeBtn.style.opacity = '1';
                    removeBtn.onclick = function() {
                        removePersonnel(this);
                    };
                }
            });
        }
        
        // Function to initialize searchable dropdown
        function initializeSearchableDropdown(dropdownElement) {
            // Check if this is a security points dropdown or employee name dropdown
            const isSecurityPointDropdown = !dropdownElement.classList.contains('name-dropdown');
            
            if (!isSecurityPointDropdown) {
                console.log('ðŸš« Skipping employee name dropdown - handled separately');
                return;
            }
            
            const input = dropdownElement.querySelector('.security-point-input');
            const dropdownList = dropdownElement.querySelector('.dropdown-list');
            const hiddenInput = dropdownElement.querySelector('.security-point-value');
            
            console.log('ðŸ”§ Initializing security points dropdown with', window.securityPoints ? window.securityPoints.length : 0, 'points');
            
            // Check if required elements exist
            if (!input || !dropdownList || !hiddenInput) {
                console.error('âŒ Missing required elements in security points dropdown');
                return;
            }
            
            // Initialize selected security points first (if not already done)
            if (typeof selectedSecurityPoints === 'undefined') {
                selectedSecurityPoints = new Set();
            }
            
            // Populate initial options
            populateDropdownOptions(dropdownList, window.securityPoints || []);
            
            // Add event listeners
            input.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const currentSecurityPoints = window.securityPoints || [];
                const filteredPoints = currentSecurityPoints.filter(point => 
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
                const currentSecurityPoints = window.securityPoints || [];
                populateDropdownOptions(dropdownList, currentSecurityPoints);
                showDropdown(dropdownList);
            });
            
            input.addEventListener('focus', function() {
                const currentSecurityPoints = window.securityPoints || [];
                populateDropdownOptions(dropdownList, currentSecurityPoints);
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
            
            // Get current selected security point for this dropdown
            const dropdown = dropdownList.closest('.searchable-dropdown');
            const hiddenValue = dropdown ? dropdown.querySelector('.security-point-value') : null;
            const currentSelectedId = hiddenValue ? hiddenValue.value : null;
            
            if (points && points.length > 0) {
                points.forEach(function(point) {
                    const item = document.createElement('div');
                    item.className = 'dropdown-item';
                    item.textContent = point.point_name;
                    item.setAttribute('data-value', point.id);
                    item.setAttribute('data-text', point.point_name);
                    
                    // Hide if this point is selected in another dropdown (but show if it's selected in current dropdown)
                    // Convert to string for consistent comparison
                    const pointId = String(point.id);
                    const currentId = String(currentSelectedId);
                    
                    if (pointId !== currentId && selectedSecurityPoints.has(pointId)) {
                        item.style.display = 'none';
                        console.log('ðŸš« Hiding already selected point:', point.point_name, '(ID:', pointId, ')');
                    }
                    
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
            
            console.log('ðŸŽ¯ Security point selected:', text);
            console.log('ðŸ“‹ Current selected security points before update:', Array.from(selectedSecurityPoints));
            
            // Check if this dropdown already had a selected security point and remove it from selected set
            const previousSecurityPointId = String(hiddenInput.value);
            const newSecurityPointId = String(value);
            
            if (previousSecurityPointId && previousSecurityPointId !== newSecurityPointId) {
                selectedSecurityPoints.delete(previousSecurityPointId);
            }
            
            // Add new security point to selected set
            selectedSecurityPoints.add(newSecurityPointId);
            
            input.value = text;
            hiddenInput.value = value;
            hideDropdown(dropdownList);
            
            // Remove any highlighted items
            dropdownList.querySelectorAll('.dropdown-item').forEach(i => i.classList.remove('highlighted'));
            
            console.log('ðŸ“‹ Updated selected security points:', Array.from(selectedSecurityPoints));
            
            // Update all other security point dropdowns to hide the selected point
            updateAllSecurityPointDropdowns();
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

        // Old toggleEmployeeId function removed - now using handleAssignmentChange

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
            // Only select security points dropdowns (not employee name dropdowns)
            const securityPointDropdowns = document.querySelectorAll('.searchable-dropdown:not(.name-dropdown)');
            
            securityPointDropdowns.forEach((dropdown, index) => {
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

        // Initialize
        updateRemoveButtons();
        initializeEmployeeIdFields();
        initializeSecurityPointsDropdowns();
        initializePersonnelCounter();
        initializeSelectedEmployees();
        initializeSelectedSecurityPoints();
    </script>

    <!-- API Client -->
    <script src="../assets/js/api-client.js?v=<?php echo time(); ?>"></script>
    
    <script>
        // Supervisor Dashboard with APIs
        class SupervisorDashboard {
            constructor() {
                this.currentUser = null;
                this.assignedProject = null;
                this.shifts = [];
                this.securityPoints = [];
                this.projectRequirements = null;
                this.init();
            }

            async init() {
                try {
                    await this.loadCurrentUser();
                    await this.loadData();
                    this.setupFormHandler();
                    this.updateFormDisplay();
                    this.loadRecentEntries();
                    
                    // Check if we're in edit mode
                    const urlParams = new URLSearchParams(window.location.search);
                    const editEntryId = urlParams.get('edit');
                    
                    if (editEntryId) {
                        await this.loadEntryForEdit(editEntryId);
                    } else {
                        // Set today's date only if not in edit mode
                        document.getElementById('entry_date').value = new Date().toISOString().split('T')[0];
                    }
                } catch (error) {
                    console.error('Dashboard initialization error:', error);
                    this.showAlert('Ø®Ø·Ø£ ÙÙŠ ØªØ­Ù…ÙŠÙ„ Ø§Ù„Ø¨ÙŠØ§Ù†Ø§Øª', 'danger');
                }
            }

            async loadEntryForEdit(entryId) {
                try {
                    // For now, just show an alert that edit mode is not fully implemented
                    this.showAlert('ÙˆØ¶Ø¹ Ø§Ù„ØªØ¹Ø¯ÙŠÙ„ Ù‚ÙŠØ¯ Ø§Ù„ØªØ·ÙˆÙŠØ±. ÙŠØ±Ø¬Ù‰ Ø¥Ù†Ø´Ø§Ø¡ Ø¥Ø¯Ø®Ø§Ù„ Ø¬Ø¯ÙŠØ¯.', 'info');
                    
                    // Clear the edit parameter from URL
                    const url = new URL(window.location);
                    url.searchParams.delete('edit');
                    window.history.replaceState({}, '', url);
                } catch (error) {
                    console.error('Error loading entry for edit:', error);
                    this.showAlert('Ø®Ø·Ø£ ÙÙŠ ØªØ­Ù…ÙŠÙ„ Ø§Ù„Ø¥Ø¯Ø®Ø§Ù„ Ù„Ù„ØªØ¹Ø¯ÙŠÙ„', 'danger');
                }
            }

            async loadCurrentUser() {
                console.log('ðŸ”„ Loading current user...');
                const response = await api.getCurrentUser();
                console.log('ðŸ‘¤ getCurrentUser response:', response);
                
                if (response.success) {
                    this.currentUser = response.data;
                    console.log('âœ… Current user loaded:', {
                        username: this.currentUser.username,
                        full_name: this.currentUser.full_name,
                        assigned_project_id: this.currentUser.assigned_project_id
                    });
                }
            }

            async loadData() {
                try {
                    // Load shifts
                    const shiftsResponse = await api.getShifts();
                    if (shiftsResponse.success) {
                        this.shifts = shiftsResponse.data;
                        this.populateShifts();
                    }

                    // Load assigned project data if user has one
                    if (this.currentUser.assigned_project_id) {
                        await this.loadAssignedProjectData();
                    } else {
                        // Load all projects if user is not assigned to specific project
                        const projectsResponse = await api.getProjects();
                        if (projectsResponse.success) {
                            this.populateProjects(projectsResponse.data);
                            document.getElementById('project-selection').style.display = 'block';
                        }
                    }
                } catch (error) {
                    console.error('Error loading data:', error);
                    this.showAlert('Ø®Ø·Ø£ ÙÙŠ ØªØ­Ù…ÙŠÙ„ Ø§Ù„Ø¨ÙŠØ§Ù†Ø§Øª', 'danger');
                }
            }

            async loadAssignedProjectData() {
                try {
                    // Get assigned project details
                    const projectsResponse = await api.getProjects();
                    
                    if (projectsResponse.success) {
                        this.assignedProject = projectsResponse.data.find(
                            p => p.id == this.currentUser.assigned_project_id
                        );
                        
                        if (this.assignedProject) {
                            document.getElementById('assigned_project_id').value = this.assignedProject.id;
                            // Update project card display
                            this.updateProjectCard();
                        }
                    }

                    // Load security points for assigned project
                    const securityResponse = await api.getSecurityPoints(this.currentUser.assigned_project_id);
                    
                    if (securityResponse.success) {
                        this.securityPoints = securityResponse.data;
                        // Update global security points for existing JavaScript
                        window.securityPoints = this.securityPoints;
                        console.log('âœ… Loaded', window.securityPoints.length, 'security points for project', this.currentUser.assigned_project_id);
                        
                        this.initializeSecurityPointsDropdowns();
                    } else {
                        console.error('âŒ Failed to load security points:', securityResponse.message);
                    }

                    // Update project requirements display if available
                    await this.updateProjectRequirements();

                } catch (error) {
                    console.error('Error loading assigned project data:', error);
                }
            }

            populateShifts() {
                const shiftSelect = document.getElementById('shift_id');
                shiftSelect.innerHTML = '<option value="">Ø§Ø®ØªØ± Ø§Ù„ÙˆØ±Ø¯ÙŠØ©</option>';
                
                this.shifts.forEach(shift => {
                    const option = document.createElement('option');
                    option.value = shift.id;
                    option.textContent = `${shift.shift_name} (${shift.start_time} - ${shift.end_time})`;
                    shiftSelect.appendChild(option);
                });
            }

            populateProjects(projects) {
                const projectSelect = document.getElementById('project_id');
                projectSelect.innerHTML = '<option value="">Ø§Ø®ØªØ± Ø§Ù„Ù…Ø´Ø±ÙˆØ¹</option>';
                
                projects.forEach(project => {
                    const option = document.createElement('option');
                    option.value = project.id;
                    option.textContent = project.project_name;
                    projectSelect.appendChild(option);
                });
            }

            async updateProjectRequirements() {
                const counterElement = document.querySelector('.personnel-counter');
                
                // Always show counter for supervisors and section heads
                if (counterElement) {
                    counterElement.style.display = 'block';
                }
                
                // If no assigned project, use general defaults and return
                if (!this.currentUser.assigned_project_id) {
                    this.projectRequirements = {
                        required_personnel: 10,
                        minimum_personnel: 5
                    };
                    
                    // Update global project requirements for existing JavaScript
                    window.projectRequirements = this.projectRequirements;
                    
                    // Update personnel counter with default requirements
                    updatePersonnelCounter();
                    return;
                }

                try {
                    // Get selected shift
                    const shiftSelect = document.getElementById('shift_id');
                    const selectedShift = shiftSelect ? shiftSelect.value : null;
                    
                    if (!selectedShift) {
                        // Set default requirements if no shift selected
                        this.projectRequirements = {
                            required_personnel: 10,
                            minimum_personnel: 5
                        };

                    } else {
                        // Fetch requirements from API
                        const response = await api.getProjectRequirements(this.currentUser.assigned_project_id, selectedShift);
                        if (response.success) {
                            this.projectRequirements = response.data;
                        } else {
                            // Fallback to defaults
                            this.projectRequirements = {
                                required_personnel: 10,
                                minimum_personnel: 5
                            };
                        }
                    }

                    // Update global project requirements for existing JavaScript
                    window.projectRequirements = this.projectRequirements;
                    
                    // Show counter if we have requirements
                    if (counterElement && this.projectRequirements) {
                        counterElement.style.display = 'block';
                    }

                    // Update personnel counter with new requirements
                    updatePersonnelCounter();

                } catch (error) {
                    console.error('Error loading project requirements:', error);
                    // Set default requirements on error
                    this.projectRequirements = {
                        required_personnel: 10,
                        minimum_personnel: 5
                    };
                    window.projectRequirements = this.projectRequirements;
                    
                    // Update personnel counter with default requirements
                    updatePersonnelCounter();
                }
            }

            updateProjectCard() {
                const projectCard = document.getElementById('project-card');
                const projectCode = document.getElementById('project-code');
                const projectName = document.getElementById('project-name');
                const projectLocation = document.getElementById('project-location');

                if (!this.assignedProject) {
                    // Hide project card if no assigned project
                    if (projectCard) {
                        projectCard.style.display = 'none';
                    }
                    return;
                }

                // Update project card elements
                if (projectCode) {
                    projectCode.textContent = this.assignedProject.project_code || '';
                }
                if (projectName) {
                    projectName.textContent = this.assignedProject.project_name || '';
                }
                if (projectLocation) {
                    projectLocation.textContent = this.assignedProject.location || '';
                }

                // Show project card
                if (projectCard) {
                    projectCard.style.display = 'block';
                }
            }

            initializeSecurityPointsDropdowns() {
                console.log('ðŸ”„ Re-initializing', window.securityPoints ? window.securityPoints.length : 0, 'security points...');
                
                // Re-initialize security points dropdowns with new data
                setTimeout(() => {
                    // Only select security points dropdowns (not employee name dropdowns)  
                    const securityPointDropdowns = document.querySelectorAll('.searchable-dropdown:not(.name-dropdown)');
                    
                    securityPointDropdowns.forEach((dropdown, index) => {
                        initializeSearchableDropdown(dropdown);
                    });
                    
                    // After initializing dropdowns, update selected security points and hide them
                    initializeSelectedSecurityPoints();
                    updateAllSecurityPointDropdowns();
                }, 100);
            }

            updateFormDisplay() {
                if (this.assignedProject) {
                    // Hide project selection for assigned supervisors
                    document.getElementById('project-selection').style.display = 'none';
                    
                    // Set the assigned project ID in the hidden field
                    const assignedProjectField = document.getElementById('assigned_project_id');
                    if (assignedProjectField && this.assignedProject.id) {
                        assignedProjectField.value = this.assignedProject.id;
                        // Remove required attribute from the visible project select
                        const projectSelect = document.getElementById('project_id');
                        if (projectSelect) {
                            projectSelect.removeAttribute('required');
                        }
                    }
                    
                    // Show project info in header
                    const projectInfo = document.querySelector('.project-card');
                    if (projectInfo) {
                        projectInfo.style.display = 'block';
                    }
                } else {
                    // Show project selection for non-assigned users
                    document.getElementById('project-selection').style.display = 'block';
                    
                    // Make sure the visible project select is required
                    const projectSelect = document.getElementById('project_id');
                    if (projectSelect) {
                        projectSelect.setAttribute('required', 'required');
                    }
                    
                    // Clear the hidden field
                    const assignedProjectField = document.getElementById('assigned_project_id');
                    if (assignedProjectField) {
                        assignedProjectField.value = '';
                    }
                }
            }

            setupFormHandler() {
                const form = document.getElementById('manpowerForm');
                form.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    await this.handleFormSubmit(form);
                });

                // Add listener for shift change to update requirements
                const shiftSelect = document.getElementById('shift_id');
                if (shiftSelect) {
                    shiftSelect.addEventListener('change', async () => {
                        await this.updateProjectRequirements();
                    });
                }
            }

            async handleFormSubmit(form) {
                const submitButton = form.querySelector('button[type="submit"]');
                
                if (!submitButton) {
                    return;
                }
                
                try {
                    // Show loading state
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Ø¬Ø§Ø±ÙŠ Ø§Ù„Ø­ÙØ¸...';

                    // Safety timeout as backup
                    const safetyTimeout = setTimeout(() => {
                        if (submitButton && submitButton.disabled) {
                            submitButton.disabled = false;
                            submitButton.innerHTML = '<i class="fa fa-save"></i> Ø­ÙØ¸ Ø§Ù„Ø¨ÙŠØ§Ù†Ø§Øª';
                        }
                    }, 15000); // 15 seconds as final backup

                    // Prepare form data
                    const formData = new FormData(form);
                    const entryData = this.prepareEntryData(formData);

                    // Validate form
                    if (!this.validateForm(entryData)) {
                        clearTimeout(safetyTimeout);
                        return; // Will trigger finally block
                    }

                    // Submit via API
                    const response = await api.submitManpowerEntry(entryData);
                    
                    clearTimeout(safetyTimeout);
                    
                    if (response && response.success === true) {
                        this.showAlert('ØªÙ… Ø­ÙØ¸ Ø§Ù„Ø¨ÙŠØ§Ù†Ø§Øª Ø¨Ù†Ø¬Ø§Ø­ âœ…', 'success');
                        this.resetForm();
                        this.loadRecentEntries(); // Reload recent entries
                    } else {
                        this.showAlert(response.message || 'Ø­Ø¯Ø« Ø®Ø·Ø£ Ø£Ø«Ù†Ø§Ø¡ Ø­ÙØ¸ Ø§Ù„Ø¨ÙŠØ§Ù†Ø§Øª', 'danger');
                    }

                } catch (error) {
                    this.showAlert('Ø®Ø·Ø£ ÙÙŠ Ø¥Ø±Ø³Ø§Ù„ Ø§Ù„Ø¨ÙŠØ§Ù†Ø§Øª', 'danger');
                } finally {
                    // Reset button state always
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.innerHTML = '<i class="fa fa-save"></i> Ø­ÙØ¸ Ø§Ù„Ø¨ÙŠØ§Ù†Ø§Øª';
                    }
                }
            }

            prepareEntryData(formData) {
                const entryData = {};
                
                // Basic form fields
                for (let [key, value] of formData.entries()) {
                    if (key === 'personnel_names[]') {
                        if (!entryData.personnel_names) entryData.personnel_names = [];
                        if (value.trim()) entryData.personnel_names.push(value.trim());
                    } else if (key.startsWith('personnel_details[')) {
                        if (!entryData.personnel_details) entryData.personnel_details = [];
                        // Handle nested personnel details structure
                        // This would need more complex parsing
                    } else {
                        entryData[key] = value;
                    }
                }

                // Process personnel details properly
                entryData.personnel_details = this.extractPersonnelDetails();
                entryData.total_personnel = entryData.personnel_names ? entryData.personnel_names.length : 0;

                return entryData;
            }

            extractPersonnelDetails() {
                const details = [];
                const entries = document.querySelectorAll('.personnel-entry');
                
                entries.forEach((entry, index) => {
                    const nameInput = entry.querySelector('input[name="personnel_names[]"]');
                    if (nameInput && nameInput.value.trim()) {
                        const detail = {
                            name: nameInput.value.trim(),
                            employee_id: entry.querySelector(`input[name*="employee_id"]`)?.value || '',
                            assignment_type: entry.querySelector(`select[name*="assignment_type"]`)?.value || '',
                            position: entry.querySelector(`select[name*="position"]`)?.value || '',
                            security_point_id: entry.querySelector(`input[name*="security_point_id"]`)?.value || '',
                            attendance_status: entry.querySelector(`select[name*="attendance_status"]`)?.value || 'present',
                            notes: entry.querySelector(`input[name*="notes"]`)?.value || ''
                        };
                        details.push(detail);
                    }
                });

                return details;
            }

            validateForm(entryData) {
                const errors = [];

                // Check for required fields - only if project selection is visible
                const projectSelectionVisible = document.getElementById('project-selection').style.display !== 'none';
                if (projectSelectionVisible && !entryData.project_id) {
                    errors.push('ÙŠØ¬Ø¨ Ø§Ø®ØªÙŠØ§Ø± Ø§Ù„Ù…Ø´Ø±ÙˆØ¹');
                } else if (!projectSelectionVisible) {
                    // For assigned supervisors, use the hidden field value
                    const assignedProjectField = document.getElementById('assigned_project_id');
                    if (!assignedProjectField || !assignedProjectField.value) {
                        errors.push('Ø®Ø·Ø£ ÙÙŠ ØªØ­Ø¯ÙŠØ¯ Ø§Ù„Ù…Ø´Ø±ÙˆØ¹ Ø§Ù„Ù…Ø®ØµØµ');
                    } else {
                        // Set project_id from the hidden field for assigned supervisors
                        entryData.project_id = assignedProjectField.value;
                    }
                }

                if (!entryData.shift_id) {
                    errors.push('ÙŠØ¬Ø¨ Ø§Ø®ØªÙŠØ§Ø± Ø§Ù„ÙˆØ±Ø¯ÙŠØ©');
                }

                if (!entryData.entry_date) {
                    errors.push('ÙŠØ¬Ø¨ ØªØ­Ø¯ÙŠØ¯ ØªØ§Ø±ÙŠØ® Ø§Ù„Ø¥Ø¯Ø®Ø§Ù„');
                }

                if (!entryData.personnel_names || entryData.personnel_names.length === 0) {
                    errors.push('ÙŠØ¬Ø¨ Ø¥Ø¯Ø®Ø§Ù„ Ø§Ø³Ù… ÙØ±Ø¯ ÙˆØ§Ø­Ø¯ Ø¹Ù„Ù‰ Ø§Ù„Ø£Ù‚Ù„');
                }

                if (errors.length > 0) {
                    this.showAlert(errors.join('<br>'), 'danger');
                    return false;
                }

                return true;
            }

            resetForm() {
                document.getElementById('manpowerForm').reset();
                document.getElementById('entry_date').value = new Date().toISOString().split('T')[0];
                
                // Reset personnel container to single entry
                const container = document.getElementById('personnelContainer');
                const entries = container.querySelectorAll('.personnel-entry');
                entries.forEach((entry, index) => {
                    if (index > 0) entry.remove();
                });
                
                // Reset first entry
                const firstEntry = container.querySelector('.personnel-entry');
                if (firstEntry) {
                    firstEntry.querySelectorAll('input').forEach(input => input.value = '');
                    firstEntry.querySelectorAll('select').forEach(select => select.value = '');
                }
                
                updateRemoveButtons();
                updatePersonnelCounter();
                this.clearAlerts();
            }

            async loadRecentEntries() {
                const container = document.getElementById('recent-entries-container');
                if (!container) return;
                
                try {
                    const response = await api.getRecentEntries(5);
                    
                    if (response && response.success) {
                        this.renderRecentEntries(response.data || []);
                    } else {
                        container.innerHTML = '<p class="text-muted"><i class="fa fa-info-circle"></i> Ù„Ø§ ØªÙˆØ¬Ø¯ Ø¥Ø¯Ø®Ø§Ù„Ø§Øª Ø³Ø§Ø¨Ù‚Ø©</p>';
                    }
                } catch (error) {
                    console.warn('Could not load recent entries:', error);
                    // Show a simple message without alarming the user
                    container.innerHTML = '<p class="text-muted"><i class="fa fa-refresh"></i> Ø§Ù†Ù‚Ø± <a href="#" onclick="window.supervisorDashboard.loadRecentEntries(); return false;" style="color: #007bff;">Ù‡Ù†Ø§</a> Ù„Ø¥Ø¹Ø§Ø¯Ø© Ø§Ù„ØªØ­Ù…ÙŠÙ„</p>';
                }
            }

            renderRecentEntries(entries) {
                const container = document.getElementById('recent-entries-container');
                if (!container) return;

                if (!entries || entries.length === 0) {
                    container.innerHTML = '<p class="text-muted">Ù„Ø§ ØªÙˆØ¬Ø¯ Ø¥Ø¯Ø®Ø§Ù„Ø§Øª Ø³Ø§Ø¨Ù‚Ø©</p>';
                    return;
                }

                let html = '';
                entries.slice(0, 5).forEach(entry => {
                    const statusBadge = this.getStatusBadge(entry.status || entry.approval_status || 'pending');
                    const entryDate = entry.entry_date_formatted || entry.entry_date || '';
                    const shiftName = entry.shift_name || 'ØºÙŠØ± Ù…Ø­Ø¯Ø¯';
                    const totalPersonnel = entry.total_personnel || 0;
                    
                    html += `
                        <div class="entry-item">
                            <div class="entry-date">
                                <i class="fa fa-calendar"></i>
                                ${entryDate}
                            </div>
                            <div class="entry-shift">${shiftName}</div>
                            <div class="entry-personnel">
                                <i class="fa fa-users"></i>
                                ${totalPersonnel} Ø£ÙØ±Ø§Ø¯
                            </div>
                            <div class="entry-status">${statusBadge}</div>
                        </div>
                        <hr>
                    `;
                });

                container.innerHTML = html;
            }

            getStatusBadge(status) {
                const badges = {
                    'pending': '<span class="label label-warning">ÙÙŠ Ø§Ù„Ø§Ù†ØªØ¸Ø§Ø±</span>',
                    'approved': '<span class="label label-success">Ù…Ø¹ØªÙ…Ø¯</span>',
                    'rejected': '<span class="label label-danger">Ù…Ø±ÙÙˆØ¶</span>',
                    'needs_revision': '<span class="label label-info">ÙŠØ­ØªØ§Ø¬ Ù…Ø±Ø§Ø¬Ø¹Ø©</span>'
                };
                return badges[status] || `<span class="label label-default">${status}</span>`;
            }

            showAlert(message, type = 'info') {
                const alertContainer = document.getElementById('alert-container');
                const alertClass = type === 'danger' ? 'alert-danger' : 
                                 type === 'success' ? 'alert-success' : 
                                 type === 'warning' ? 'alert-warning' : 'alert-info';

                const alertHTML = `
                    <div class="alert ${alertClass} alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fa ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
                        ${message}
                    </div>
                `;

                alertContainer.innerHTML = alertHTML;

                // Auto-hide success messages after 5 seconds
                if (type === 'success') {
                    setTimeout(() => {
                        this.clearAlerts();
                    }, 5000);
                }

                // Scroll to top to show alert
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            clearAlerts() {
                document.getElementById('alert-container').innerHTML = '';
            }

            // New methods for handling employee selection
            async loadEmployees(projectId, shiftId) {
                try {
                    const url = `../backend/get_employees.php?project_id=${projectId}&shift_id=${shiftId}`;
                    console.log('ðŸ” Fetching employees from:', url);
                    
                    const response = await fetch(url);
                    console.log('ðŸ“¡ Response status:', response.status);
                    
                    const data = await response.json();
                    console.log('ðŸ“‹ API Response:', data);
                    
                    if (data.success) {
                        console.log('âœ… Employees loaded successfully:', data.data.length, 'employees');
                        return data.data;
                    } else {
                        console.warn('âš ï¸ Error loading employees:', data.message);
                        return [];
                    }
                } catch (error) {
                    console.error('âŒ Error loading employees:', error);
                    return [];
                }
            }

            async updateEmployeeDropdowns() {
                const shiftSelect = document.getElementById('shift_id');
                
                // Check if shift is selected and user has assigned project
                if (!shiftSelect.value || !this.currentUser || !this.currentUser.assigned_project_id) {
                    console.log('Missing shift or assigned project:', {
                        shift: shiftSelect.value,
                        currentUser: this.currentUser,
                        assigned_project_id: this.currentUser?.assigned_project_id
                    });
                    return;
                }
                
                console.log('ðŸš€ Loading employees for project:', this.currentUser.assigned_project_id, 'shift:', shiftSelect.value);
                const employees = await this.loadEmployees(this.currentUser.assigned_project_id, shiftSelect.value);
                
                const allNameDropdowns = document.querySelectorAll('.name-dropdown');
                console.log('ðŸŽ¯ Updating', allNameDropdowns.length, 'employee dropdowns with', employees.length, 'employees');
                
                allNameDropdowns.forEach((dropdown, index) => {
                    
                    const dropdownList = dropdown.querySelector('.dropdown-list');
                    if (!dropdownList) {
                        console.warn(`âš ï¸ No dropdown-list found in dropdown ${index + 1}`);
                        return;
                    }
                    
                    // Clear existing options
                    dropdownList.innerHTML = '';
                    
                    // Add employee options
                    employees.forEach((employee, empIndex) => {
                        const option = document.createElement('div');
                        option.className = 'dropdown-option';
                        option.textContent = employee.name;
                        option.dataset.value = employee.id;
                        option.dataset.name = employee.name;
                        option.dataset.codeNumber = employee.code_number;
                        option.dataset.position = employee.position;
                        
                        // Add click handler for employee selection
                        option.addEventListener('click', () => {
                            handleEmployeeSelection(dropdown, employee);
                        });
                        
                        dropdownList.appendChild(option);
                        

                    });
                    
                                        // Initialize searchable functionality if not already initialized
                    if (!dropdown.classList.contains('initialized')) {
                        initializeEmployeeSearchableDropdown(dropdown);
                        dropdown.classList.add('initialized');
                    }
                    
 
                });
                
                // After updating all dropdowns, initialize selected employees and hide them
                initializeSelectedEmployees();
                updateAllEmployeeDropdowns();
            }
        }

        // Functions for handling employee selection
        function handleAssignmentChange(select, index) {
            const entry = select.closest('.personnel-entry');
            const nameInput = entry.querySelector('.name-input');
            const nameDropdown = entry.querySelector('.name-dropdown');
            const employeeIdField = entry.querySelector('.employee-id-field');
            const positionSelect = entry.querySelector('.position-select');
            
            // Clear all fields first
            if (nameInput) nameInput.value = '';
            if (employeeIdField) employeeIdField.value = '';
            
            // Clear searchable dropdown and remove from selected employees
            if (nameDropdown) {
                const searchInput = nameDropdown.querySelector('.employee-name-input');
                const hiddenNameValue = nameDropdown.querySelector('.employee-name-value');
                const hiddenIdValue = nameDropdown.querySelector('.employee-id-value');
                
                // Remove previously selected employee from the set
                if (hiddenIdValue && hiddenIdValue.value) {
                    selectedEmployees.delete(hiddenIdValue.value);
                }
                
                if (searchInput) searchInput.value = '';
                if (hiddenNameValue) hiddenNameValue.value = '';
                if (hiddenIdValue) hiddenIdValue.value = '';
            }
            
            if (select.value === 'company_management') {
                // Show searchable dropdown, hide input
                if (nameInput) {
                    nameInput.style.display = 'none';
                    nameInput.required = false;
                }
                if (nameDropdown) {
                    nameDropdown.style.display = 'block';
                    const searchInput = nameDropdown.querySelector('.employee-name-input');
                    if (searchInput) searchInput.required = true;
                }
                
                if (employeeIdField) {
                    employeeIdField.disabled = false;
                    employeeIdField.style.backgroundColor = '';
                }
                
                // Load employees from user's assigned project
                if (window.supervisorDashboard) {
                    window.supervisorDashboard.updateEmployeeDropdowns();
                }
            } else if (select.value === 'external_assignment') {
                // Show input, hide searchable dropdown
                if (nameInput) {
                    nameInput.style.display = 'block';
                    nameInput.required = true;
                }
                if (nameDropdown) {
                    nameDropdown.style.display = 'none';
                    const searchInput = nameDropdown.querySelector('.employee-name-input');
                    if (searchInput) searchInput.required = false;
                }
                
                if (employeeIdField) {
                    employeeIdField.disabled = true;
                    employeeIdField.value = '';
                    employeeIdField.style.backgroundColor = '#f5f5f5';
                }
                
                // Set position to "ÙØ±Ø¯ Ø§Ù…Ù†" for external assignment
                if (positionSelect) {
                    positionSelect.value = 'ÙØ±Ø¯ Ø§Ù…Ù†';
                }
                

            } else {
                // Reset to default - show input, hide searchable dropdown
                if (nameInput) {
                    nameInput.style.display = 'block';
                    nameInput.required = true;
                }
                if (nameDropdown) {
                    nameDropdown.style.display = 'none';
                    const searchInput = nameDropdown.querySelector('.employee-name-input');
                    if (searchInput) searchInput.required = false;
                }
                
                if (employeeIdField) {
                    employeeIdField.disabled = true;
                    employeeIdField.value = '';
                    employeeIdField.style.backgroundColor = '#f5f5f5';
                }
                

            }
            
            // Update all dropdowns to reflect the current selected items
            updateAllEmployeeDropdowns();
            updateAllSecurityPointDropdowns();
        }
        
        // Initialize selected employees set based on current form state
        function initializeSelectedEmployees() {
            selectedEmployees.clear(); // Clear any existing data
            
            const allNameDropdowns = document.querySelectorAll('.name-dropdown');
            allNameDropdowns.forEach(dropdown => {
                const hiddenIdValue = dropdown.querySelector('.employee-id-value');
                if (hiddenIdValue && hiddenIdValue.value) {
                    selectedEmployees.add(hiddenIdValue.value);
                }
            });
            
            // Initialized selected employees based on current form state
        }
        
        // Initialize selected security points set based on current form state
        function initializeSelectedSecurityPoints() {
            selectedSecurityPoints.clear(); // Clear any existing data
            
            const allSecurityPointDropdowns = document.querySelectorAll('.searchable-dropdown:not(.name-dropdown)');
            allSecurityPointDropdowns.forEach(dropdown => {
                const hiddenValue = dropdown.querySelector('.security-point-value');
                if (hiddenValue && hiddenValue.value) {
                    selectedSecurityPoints.add(String(hiddenValue.value));
                }
            });
            
            if (selectedSecurityPoints.size > 0) {
                console.log('ðŸ”„ Initialized selected security points:', Array.from(selectedSecurityPoints));
            }
        }

        // Handle employee selection from searchable dropdown
        function handleEmployeeSelection(dropdown, employee) {
            const entry = dropdown.closest('.personnel-entry');
            const searchInput = dropdown.querySelector('.employee-name-input');
            const hiddenNameValue = dropdown.querySelector('.employee-name-value');
            const hiddenIdValue = dropdown.querySelector('.employee-id-value');
            const employeeIdField = entry.querySelector('.employee-id-field');
            const positionSelect = entry.querySelector('.position-select');
            const dropdownList = dropdown.querySelector('.dropdown-list');
            
            console.log('ðŸŽ¯ Employee selected:', employee.name);
            
            // Check if this dropdown already had a selected employee and remove it from selected set
            const previousEmployeeId = hiddenIdValue ? hiddenIdValue.value : null;
            if (previousEmployeeId && previousEmployeeId !== employee.id) {
                selectedEmployees.delete(previousEmployeeId);
            }
            
            // Add new employee to selected set
            selectedEmployees.add(employee.id);
            
            // Set values
            if (searchInput) searchInput.value = employee.name;
            if (hiddenNameValue) hiddenNameValue.value = employee.name;
            if (hiddenIdValue) hiddenIdValue.value = employee.id;
            if (employeeIdField) employeeIdField.value = employee.code_number || '';
            if (positionSelect && employee.position) {
                positionSelect.value = employee.position;
            }
            
            // Hide dropdown list
            if (dropdownList) {
                dropdownList.style.display = 'none';
            }
            
            // Update all other dropdowns to hide the selected employee
            updateAllEmployeeDropdowns();
            
            console.log('âœ… Employee data filled:', {
                name: employee.name,
                id: employee.id,
                code_number: employee.code_number,
                position: employee.position
            });
        }

        // Initialize searchable dropdown functionality
        function initializeEmployeeSearchableDropdown(dropdown) {
            const searchInput = dropdown.querySelector('.employee-name-input');
            const dropdownList = dropdown.querySelector('.dropdown-list');
            const dropdownArrow = dropdown.querySelector('.dropdown-arrow');
            
            if (!searchInput || !dropdownList) return;
            
            // Show/hide dropdown on input focus
            searchInput.addEventListener('focus', () => {
                dropdownList.style.display = 'block';
            });
            
            // Search functionality
            searchInput.addEventListener('input', (e) => {
                const searchValue = e.target.value.toLowerCase();
                const options = dropdownList.querySelectorAll('.dropdown-option');
                
                options.forEach(option => {
                    const text = option.textContent.toLowerCase();
                    if (text.includes(searchValue)) {
                        option.style.display = 'block';
                    } else {
                        option.style.display = 'none';
                    }
                });
                
                dropdownList.style.display = 'block';
            });
            
            // Toggle dropdown on arrow click
            if (dropdownArrow) {
                dropdownArrow.addEventListener('click', () => {
                    const isVisible = dropdownList.style.display === 'block';
                    dropdownList.style.display = isVisible ? 'none' : 'block';
                });
            }
            
            // Hide dropdown when clicking outside
            document.addEventListener('click', (e) => {
                if (!dropdown.contains(e.target)) {
                    dropdownList.style.display = 'none';
                }
            });
            
            console.log('ðŸ”§ Initialized searchable dropdown for employee names');
        }
        
        // Update all employee dropdowns to hide selected employees
        function updateAllEmployeeDropdowns() {
            const allNameDropdowns = document.querySelectorAll('.name-dropdown');
            
            allNameDropdowns.forEach(dropdown => {
                const dropdownList = dropdown.querySelector('.dropdown-list');
                if (!dropdownList) return;
                
                // Get current selected employee for this dropdown
                const hiddenIdValue = dropdown.querySelector('.employee-id-value');
                const currentSelectedId = hiddenIdValue ? hiddenIdValue.value : null;
                
                // Show/hide options based on selection status
                const options = dropdownList.querySelectorAll('.dropdown-option');
                options.forEach(option => {
                    const employeeId = option.dataset.value;
                    
                    // Show if it's the current dropdown's selected employee, or if it's not selected elsewhere
                    if (employeeId === currentSelectedId || !selectedEmployees.has(employeeId)) {
                        option.style.display = 'block';
                    } else {
                        option.style.display = 'none';
                    }
                });
            });
            
            // Updated all employee dropdowns to hide selected employees
        }
        
        // Update all security point dropdowns to hide selected security points
        function updateAllSecurityPointDropdowns() {
            const allSecurityPointDropdowns = document.querySelectorAll('.searchable-dropdown:not(.name-dropdown)');
            
            allSecurityPointDropdowns.forEach(dropdown => {
                const dropdownList = dropdown.querySelector('.dropdown-list');
                if (!dropdownList) return;
                
                // Get current selected security point for this dropdown
                const hiddenValue = dropdown.querySelector('.security-point-value');
                const currentSelectedId = hiddenValue ? String(hiddenValue.value) : null;
                
                // Show/hide options based on selection status
                const options = dropdownList.querySelectorAll('.dropdown-item');
                options.forEach(option => {
                    const securityPointId = String(option.getAttribute('data-value'));
                    
                    // Show if it's the current dropdown's selected security point, or if it's not selected elsewhere
                    if (securityPointId === currentSelectedId || !selectedSecurityPoints.has(securityPointId)) {
                        option.style.display = 'block';
                    } else {
                        option.style.display = 'none';
                    }
                });
            });
            
            // Updated all security point dropdowns to hide selected security points
        }

        // Initialize when DOM is ready and API client is available
        document.addEventListener('DOMContentLoaded', () => {
            // Initialize remove buttons display immediately
            updateRemoveButtons();
            
            // Show loading message immediately
            const container = document.getElementById('recent-entries-container');
            if (container) {
                container.innerHTML = '<p class="text-muted"><i class="fa fa-spinner fa-spin"></i> Ø¬Ø§Ø±ÙŠ ØªØ­Ù…ÙŠÙ„ Ø§Ù„Ø¥Ø¯Ø®Ø§Ù„Ø§Øª...</p>';
            }
            
            // Set initial state for all personnel entries
            document.querySelectorAll('.personnel-entry').forEach(entry => {
                const nameInput = entry.querySelector('.name-input');
                const nameDropdown = entry.querySelector('.name-dropdown');
                const employeeIdField = entry.querySelector('.employee-id-field');
                
                if (nameInput && nameDropdown && employeeIdField) {
                    // Default state: show input, hide searchable dropdown
                    nameInput.style.display = 'block';
                    nameInput.required = true;
                    nameDropdown.style.display = 'none';
                    
                    const searchInput = nameDropdown.querySelector('.employee-name-input');
                    if (searchInput) searchInput.required = false;
                    
                    employeeIdField.disabled = true;
                    employeeIdField.style.backgroundColor = '#f5f5f5';
                }
            });

            // Add event listeners for shift changes (project comes from user's assignment)
            const shiftSelect = document.getElementById('shift_id');
            
            if (shiftSelect) {
                shiftSelect.addEventListener('change', () => {
                    if (window.supervisorDashboard && shiftSelect.value) {
                        console.log('Shift changed to:', shiftSelect.value);
                        window.supervisorDashboard.updateEmployeeDropdowns();
                    }
                });
            }
            
            // Check if API client is available and initialize
            function initializeDashboard() {
                if (window.api) {
                    console.log('API client found, initializing dashboard...');
                    window.supervisorDashboard = new SupervisorDashboard();
                } else {
                    console.log('API client not ready, waiting...');
                    setTimeout(initializeDashboard, 100);
                }
            }
            
            // Start checking after a short delay
            setTimeout(initializeDashboard, 200);
        });
    </script>
