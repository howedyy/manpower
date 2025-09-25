<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Project Dropdown</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <style>
        body { margin: 20px; font-family: Arial, sans-serif; }
        .form-section { background: white; padding: 20px; border: 1px solid #ddd; border-radius: 5px; margin: 20px 0; }
        .has-error { border-color: red !important; }
    </style>
</head>
<body>
    <h2>Test Project Dropdown Functionality</h2>
    
    <div class="form-section">
        <h3>Role Selection Test</h3>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="role">الدور *</label>
                    <select class="form-control" id="role" name="role" required>
                        <option value="">اختر الدور</option>
                        <option value="supervisor">مشرف</option>
                        <option value="manager">مدير</option>
                        <option value="director">مدير عام</option>
                        <option value="admin">مدير النظام</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group" id="project-group" style="display: none;">
                    <label for="assigned_project_id">المشروع المخصص *</label>
                    <select class="form-control" id="assigned_project_id" name="assigned_project_id">
                        <option value="">اختر المشروع</option>
                        <option value="1">مشروع أمني 1</option>
                        <option value="2">مشروع أمني 2</option>
                        <option value="3">مشروع أمني 3</option>
                    </select>
                    <small class="text-muted">مطلوب للمشرفين والمديرين</small>
                </div>
            </div>
        </div>
        
        <div class="alert alert-info">
            <h4>التحقق من الوظائف:</h4>
            <ul>
                <li><strong>مشرف:</strong> يجب أن يظهر اختيار المشروع</li>
                <li><strong>مدير:</strong> يجب أن يظهر اختيار المشروع</li>
                <li><strong>مدير عام:</strong> يجب أن يختفي اختيار المشروع</li>
                <li><strong>مدير النظام:</strong> يجب أن يختفي اختيار المشروع</li>
            </ul>
        </div>
        
        <div class="alert alert-warning">
            <h4>حالة الاختبار الحالية:</h4>
            <p><strong>الدور المحدد:</strong> <span id="current-role">لم يتم اختيار</span></p>
            <p><strong>حالة المشروع:</strong> <span id="project-status">مخفي</span></p>
            <p><strong>مطلوب:</strong> <span id="required-status">لا</span></p>
        </div>
    </div>
    
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            console.log('Test page loaded');
            console.log('jQuery version:', $.fn.jquery);
            
            // Function to update status display
            function updateStatus() {
                var selectedRole = $('#role').val();
                var isVisible = $('#project-group').is(':visible');
                var isRequired = $('#assigned_project_id').prop('required');
                
                $('#current-role').text(selectedRole || 'لم يتم اختيار');
                $('#project-status').text(isVisible ? 'ظاهر' : 'مخفي');
                $('#required-status').text(isRequired ? 'نعم' : 'لا');
            }
            
            // Show/hide project selection based on role
            $('#role').on('change', function() {
                var selectedRole = $(this).val();
                var projectGroup = $('#project-group');
                var projectSelect = $('#assigned_project_id');
                
                console.log('Role changed to:', selectedRole);
                
                if (selectedRole === 'supervisor' || selectedRole === 'manager') {
                    projectGroup.show();
                    projectSelect.prop('required', true);
                    console.log('✓ Project dropdown shown for ' + selectedRole);
                } else {
                    projectGroup.hide();
                    projectSelect.val('').prop('required', false);
                    console.log('✓ Project dropdown hidden for ' + selectedRole);
                }
                
                updateStatus();
            });
            
            // Initial status update
            updateStatus();
            
            // Test each role automatically after 2 seconds
            setTimeout(function() {
                console.log('=== Starting Automatic Tests ===');
                
                var roles = ['supervisor', 'manager', 'director', 'admin'];
                var index = 0;
                
                function testRole() {
                    if (index < roles.length) {
                        var role = roles[index];
                        console.log('Testing role:', role);
                        $('#role').val(role).trigger('change');
                        
                        setTimeout(function() {
                            var shouldShow = (role === 'supervisor' || role === 'manager');
                            var isShowing = $('#project-group').is(':visible');
                            
                            if (shouldShow === isShowing) {
                                console.log('✅ PASS: ' + role + ' - dropdown behavior correct');
                            } else {
                                console.log('❌ FAIL: ' + role + ' - expected: ' + shouldShow + ', actual: ' + isShowing);
                            }
                            
                            index++;
                            setTimeout(testRole, 1000);
                        }, 500);
                    } else {
                        console.log('=== Tests Complete ===');
                    }
                }
                
                testRole();
            }, 2000);
        });
        
        // Vanilla JavaScript fallback test
        if (typeof $ === 'undefined') {
            console.log('jQuery not available, using vanilla JavaScript');
            document.addEventListener('DOMContentLoaded', function() {
                var roleSelect = document.getElementById('role');
                var projectGroup = document.getElementById('project-group');
                var projectSelect = document.getElementById('assigned_project_id');
                
                function toggleProjectGroup() {
                    if (roleSelect.value === 'supervisor' || roleSelect.value === 'manager') {
                        projectGroup.style.display = 'block';
                        projectSelect.required = true;
                    } else {
                        projectGroup.style.display = 'none';
                        projectSelect.value = '';
                        projectSelect.required = false;
                    }
                }
                
                roleSelect.addEventListener('change', toggleProjectGroup);
                toggleProjectGroup();
            });
        }
    </script>
</body>
</html>
