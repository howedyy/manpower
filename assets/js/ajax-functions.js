/**
 * AJAX Functions for Manpower Tracking System
 * Handles dynamic form submissions and real-time updates
 */

// Global AJAX settings - moved to document ready to ensure jQuery is loaded
$(document).ready(function() {
    if (typeof $ !== 'undefined' && $.ajaxSetup) {
$.ajaxSetup({
    beforeSend: function(xhr, settings) {
        // Add CSRF token to all AJAX requests
        if (settings.type !== 'GET') {
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        }
    },
    error: function(xhr, status, error) {
        console.error('AJAX Error:', status, error);
                if (typeof showAlert === 'function') {
        showAlert('حدث خطأ في الاتصال. يرجى المحاولة مرة أخرى.', 'danger');
                }
            }
        });
    }
});

/**
 * Show alert message
 */
function showAlert(message, type = 'info', duration = 5000) {
    const alertClass = `alert-${type}`;
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade in" style="position: fixed; top: 70px; right: 20px; z-index: 9999; min-width: 300px;">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            ${message}
        </div>
    `;
    
    $('body').append(alertHtml);
    
    // Auto-dismiss after duration
    setTimeout(function() {
        $('.alert').fadeOut(500, function() {
            $(this).remove();
        });
    }, duration);
}

/**
 * Show loading spinner
 */
function showLoading(element) {
    const originalText = element.html();
    element.data('original-text', originalText);
    element.prop('disabled', true);
    element.html('<i class="loading-spinner"></i> جاري المعالجة...');
}

/**
 * Hide loading spinner
 */
function hideLoading(element) {
    const originalText = element.data('original-text');
    element.prop('disabled', false);
    element.html(originalText);
}

/**
 * Submit manpower entry form (Supervisor)
 */
function submitManpowerEntry(formElement) {
    const $form = $(formElement);
    const $submitBtn = $form.find('button[type="submit"]');
    
    // Validate form
    if (!validateManpowerForm($form)) {
        return false;
    }
    
    showLoading($submitBtn);
    
    $.ajax({
        url: '../backend/submit_manpower.php',
        type: 'POST',
        data: $form.serialize(),
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showAlert(response.message, 'success');
                $form[0].reset();
                updatePersonnelContainer();
                // Skip for supervisor dashboard - handled by class method
                if (!window.location.pathname.includes('supervisor_dashboard.php')) {
                loadRecentEntries();
                }
            } else {
                showAlert(response.message, 'danger');
            }
        },
        complete: function() {
            hideLoading($submitBtn);
        }
    });
    
    return false;
}

/**
 * Update entry status (Manager)
 */
function updateEntryStatus(entryId, status, comments) {
    $.ajax({
        url: '../backend/update_entry_status.php',
        type: 'POST',
        data: {
            entry_id: entryId,
            status: status,
            comments: comments,
            csrf_token: $('input[name="csrf_token"]').val()
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showAlert(response.message, 'success');
                // Refresh the entries list
                location.reload();
            } else {
                showAlert(response.message, 'danger');
            }
        }
    });
}

/**
 * Load recent entries for supervisor
 */
function loadRecentEntries() {
    // Skip for supervisor dashboard - handled by class method
    if (window.location.pathname.includes('supervisor_dashboard.php')) {
        return;
    }
    
    $.ajax({
        url: '../backend/get_recent_entries.php',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                updateRecentEntriesDisplay(response.data);
            }
        }
    });
}

/**
 * Update recent entries display
 */
function updateRecentEntriesDisplay(entries) {
    const $container = $('.recent-entries');
    if (entries.length === 0) {
        $container.html('<p class="text-muted">لا توجد إدخالات سابقة</p>');
        return;
    }
    
    let html = '';
    entries.forEach(function(entry) {
        html += `
            <div class="entry-item">
                <div class="entry-date">
                    <i class="fa fa-calendar"></i>
                    ${entry.entry_date_formatted}
                </div>
                <div class="entry-shift">${entry.shift_name}</div>
                <div class="entry-personnel">
                    <i class="fa fa-users"></i>
                    ${entry.total_personnel} أفراد
                </div>
                <div class="entry-status">${entry.status_badge}</div>
            </div>
            <hr>
        `;
    });
    
    $container.html(html);
}

/**
 * Validate manpower form
 */
function validateManpowerForm($form) {
    let isValid = true;
    const errors = [];
    
    // Check required fields
    $form.find('[required]').each(function() {
        if (!$(this).val().trim()) {
            isValid = false;
            $(this).addClass('has-error');
            errors.push(`الحقل "${$(this).prev('label').text()}" مطلوب`);
        } else {
            $(this).removeClass('has-error');
        }
    });
    
    // Check personnel names
    const personnelNames = $form.find('input[name="personnel_names[]"]');
    let hasValidNames = false;
    
    personnelNames.each(function() {
        if ($(this).val().trim()) {
            hasValidNames = true;
        }
    });
    
    if (!hasValidNames) {
        isValid = false;
        errors.push('يجب إدخال اسم فرد واحد على الأقل');
    }
    
    if (!isValid) {
        showAlert(errors.join('<br>'), 'danger');
    }
    
    return isValid;
}

/**
 * Add personnel entry dynamically
 */
function addPersonnelEntry() {
    const container = document.getElementById('personnelContainer');
    const entries = container.querySelectorAll('.personnel-entry');
    const newIndex = entries.length;
    
    const newEntry = document.createElement('div');
    newEntry.className = 'personnel-entry';
    newEntry.innerHTML = `
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label>اسم الفرد *</label>
                    <input type="text" class="form-control" name="personnel_names[]" required>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>رقم الموظف</label>
                    <input type="text" class="form-control" name="personnel_details[${newIndex}][employee_id]">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>المنصب</label>
                    <input type="text" class="form-control" name="personnel_details[${newIndex}][position]">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label>الحضور</label>
                    <select class="form-control" name="personnel_details[${newIndex}][attendance_status]">
                        <option value="present">حاضر</option>
                        <option value="absent">غائب</option>
                        <option value="late">متأخر</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-10">
                <div class="form-group">
                    <label>ملاحظات</label>
                    <input type="text" class="form-control" name="personnel_details[${newIndex}][notes]">
                    <input type="hidden" name="personnel_details[${newIndex}][name]" class="personnel-name-hidden">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label>&nbsp;</label>
                    <button type="button" class="btn remove-personnel-btn form-control" onclick="removePersonnelEntry(this)">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
    
    container.appendChild(newEntry);
    updateRemoveButtons();
    
    // Add fade-in animation
    $(newEntry).hide().fadeIn(300);
}

/**
 * Remove personnel entry
 */
function removePersonnelEntry(button) {
    const entry = button.closest('.personnel-entry');
    $(entry).fadeOut(300, function() {
        entry.remove();
        updateRemoveButtons();
    });
}

/**
 * Update remove buttons visibility
 */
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

/**
 * Update personnel container after form reset
 */
function updatePersonnelContainer() {
    const container = document.getElementById('personnelContainer');
    const entries = container.querySelectorAll('.personnel-entry');
    
    // Keep only the first entry
    for (let i = 1; i < entries.length; i++) {
        entries[i].remove();
    }
    
    // Clear the first entry
    if (entries.length > 0) {
        const firstEntry = entries[0];
        firstEntry.querySelectorAll('input, select, textarea').forEach(field => {
            field.value = '';
        });
    }
    
    updateRemoveButtons();
}

/**
 * Load dashboard data dynamically
 */
function loadDashboardData() {
    // Skip dashboard data loading for supervisor dashboard
    if (window.location.pathname.includes('supervisor_dashboard.php')) {
        console.log('Skipping dashboard data load for supervisor dashboard');
        return;
    }
    
    $.ajax({
        url: '../backend/get_dashboard_data.php',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                updateDashboardCards(response.data);
                updateCharts(response.data);
            } else {
                console.error('Dashboard data error:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('Failed to load dashboard data:', error);
        }
    });
}

/**
 * Update dashboard cards
 */
function updateDashboardCards(data) {
    // Update statistics cards
    $('.dashboard-card').each(function() {
        const cardType = $(this).data('card-type');
        if (data[cardType]) {
            $(this).find('.card-value').text(data[cardType]);
        }
    });
}

/**
 * Auto-refresh dashboard data
 */
function startAutoRefresh(interval = 60000) {
    // Skip auto-refresh for supervisor dashboard
    if (window.location.pathname.includes('supervisor_dashboard.php')) {
        console.log('Auto-refresh disabled for supervisor dashboard');
        return;
    }
    
    setInterval(function() {
        loadDashboardData();
    }, interval);
}

/**
 * Search functionality
 */
function performSearch(query, searchType) {
    $.ajax({
        url: '../backend/search.php',
        type: 'GET',
        data: {
            query: query,
            type: searchType
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                displaySearchResults(response.data);
            } else {
                showAlert('لا توجد نتائج للبحث', 'info');
            }
        }
    });
}

/**
 * Display search results
 */
function displaySearchResults(results) {
    const $resultsContainer = $('#searchResults');
    let html = '';
    
    if (results.length === 0) {
        html = '<p class="text-muted">لا توجد نتائج</p>';
    } else {
        results.forEach(function(result) {
            html += `
                <div class="search-result-item">
                    <h5>${result.title}</h5>
                    <p>${result.description}</p>
                    <small class="text-muted">${result.date}</small>
                </div>
                <hr>
            `;
        });
    }
    
    $resultsContainer.html(html);
}

/**
 * Initialize AJAX functionality
 */
$(document).ready(function() {
    // Sync personnel names with hidden fields
    $(document).on('input', 'input[name="personnel_names[]"]', function() {
        const entry = $(this).closest('.personnel-entry');
        const hiddenField = entry.find('.personnel-name-hidden');
        hiddenField.val($(this).val());
    });
    
    // Handle form submissions with AJAX (skip for supervisor dashboard)
    $(document).on('submit', '#manpowerForm', function(e) {
        // Skip for supervisor dashboard - handled by class method
        if (window.location.pathname.includes('supervisor_dashboard.php')) {
            return; // Let the supervisor dashboard handle it
        }
        
        e.preventDefault();
        submitManpowerEntry(this);
    });
    
    // Handle review form submissions
    $(document).on('submit', '.review-form', function(e) {
        e.preventDefault();
        const $form = $(this);
        const entryId = $form.find('input[name="entry_id"]').val();
        const status = $form.find('select[name="status"]').val();
        const comments = $form.find('input[name="comments"]').val();
        
        if (!status) {
            showAlert('يرجى اختيار الحالة', 'warning');
            return;
        }
        
        updateEntryStatus(entryId, status, comments);
    });
    
    // Initialize auto-refresh for dashboards
    if ($('.dashboard-card').length > 0) {
        startAutoRefresh();
    }
    
    // Initialize tooltips (moved to individual pages to avoid conflicts)
    // Tooltip initialization is now handled in each page separately
    
    // Handle real-time search
    $(document).on('input', '#searchInput', function() {
        const query = $(this).val();
        if (query.length >= 3) {
            performSearch(query, 'general');
        }
    });
});

/**
 * Export functionality
 */
function exportData(format, filters = {}) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '../backend/export_data.php';
    form.target = '_blank';
    
    // Add format input
    const formatInput = document.createElement('input');
    formatInput.type = 'hidden';
    formatInput.name = 'format';
    formatInput.value = format;
    form.appendChild(formatInput);
    
    // Add filters
    Object.keys(filters).forEach(key => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = filters[key];
        form.appendChild(input);
    });
    
    // Add CSRF token
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = 'csrf_token';
    csrfInput.value = $('input[name="csrf_token"]').val();
    form.appendChild(csrfInput);
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
    
    showAlert('جاري تحضير الملف للتحميل...', 'info');
}

/**
 * Real-time notifications
 * Note: checkNotifications is defined in header.php
 */

/**
 * Update notification badge
 */
function updateNotificationBadge(count) {
    const badge = $('#notificationBadge');
    if (count > 0) {
        badge.text(count).show();
    } else {
        badge.hide();
    }
}

/**
 * Show new notifications
 */
function showNewNotifications(notifications) {
    notifications.forEach(function(notification) {
        if (notification.is_new) {
            showAlert(notification.message, notification.type, 10000);
        }
    });
}
