<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require manager or director role
requireRole(['manager', 'director', 'admin']);

$current_user = getCurrentUser();

// Get recent entries that user can upload files to
$recent_entries = [];
if ($current_user['role'] === 'manager') {
    // Managers can upload to their project entries
    $recent_entries = getManpowerEntries([
        'date_from' => date('Y-m-d', strtotime('-30 days')),
        'project_manager' => $current_user['id'],
        'limit' => 50
    ]);
} else {
    // Directors can upload to any entries
    $recent_entries = getManpowerEntries([
        'date_from' => date('Y-m-d', strtotime('-30 days')),
        'limit' => 50
    ]);
}

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رفع الملفات - نظام تتبع القوى العاملة</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/css/arabic-style.css">
    <style>
        .upload-zone {
            border: 2px dashed #3498db;
            border-radius: 10px;
            padding: 40px;
            text-align: center;
            background: #f8f9fa;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .upload-zone:hover,
        .upload-zone.dragover {
            border-color: #2980b9;
            background: #e3f2fd;
        }
        
        .upload-zone.uploading {
            border-color: #f39c12;
            background: #fff3cd;
        }
        
        .upload-icon {
            font-size: 48px;
            color: #3498db;
            margin-bottom: 15px;
        }
        
        .file-preview {
            max-width: 200px;
            max-height: 150px;
            border-radius: 5px;
            margin: 10px;
        }
        
        .uploaded-files {
            margin-top: 20px;
        }
        
        .file-item {
            display: flex;
            align-items: center;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 10px;
            background: white;
        }
        
        .file-icon {
            font-size: 24px;
            margin-left: 15px;
            width: 30px;
        }
        
        .progress {
            margin-top: 10px;
        }
        
        .entry-selector {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="container" style="margin-top: 70px;">
        <div class="row">
            <div class="col-md-12">
                <h1 class="page-title">
                    <i class="fa fa-cloud-upload"></i>
                    رفع الملفات والمرفقات
                </h1>
                <p class="lead">رفع الصور والفيديوهات والوثائق المتعلقة بإدخالات القوى العاملة</p>
            </div>
        </div>

        <!-- Entry Selection -->
        <div class="row">
            <div class="col-md-12">
                <div class="entry-selector">
                    <h3><i class="fa fa-list"></i> اختيار الإدخال</h3>
                    <div class="form-group">
                        <label for="entry_id">الإدخال المراد إرفاق الملفات إليه:</label>
                        <select id="entry_id" class="form-control" required>
                            <option value="">اختر الإدخال...</option>
                            <?php foreach ($recent_entries as $entry): ?>
                                <option value="<?php echo $entry['id']; ?>">
                                    <?php echo date('d/m/Y', strtotime($entry['entry_date'])); ?> - 
                                    <?php echo htmlspecialchars($entry['project_code']); ?> - 
                                    <?php echo htmlspecialchars($entry['shift_name']); ?> - 
                                    <?php echo htmlspecialchars($entry['supervisor_name']); ?>
                                    (<?php echo $entry['total_personnel']; ?> أفراد)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upload Zone -->
        <div class="row">
            <div class="col-md-8">
                <div class="form-section">
                    <h3><i class="fa fa-upload"></i> رفع الملفات</h3>
                    
                    <div class="upload-zone" id="uploadZone">
                        <div class="upload-icon">
                            <i class="fa fa-cloud-upload"></i>
                        </div>
                        <h4>اسحب الملفات هنا أو انقر للاختيار</h4>
                        <p class="text-muted">
                            الملفات المدعومة: الصور (JPG, PNG, GIF), الفيديوهات (MP4, AVI, MOV), الوثائق (PDF, DOC, XLS)<br>
                            الحد الأقصى: 100 ميجابايت
                        </p>
                        <input type="file" id="fileInput" multiple accept="image/*,video/*,.pdf,.doc,.docx,.xls,.xlsx,.txt" style="display: none;">
                    </div>
                    
                    <div class="progress" id="uploadProgress" style="display: none;">
                        <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                    </div>
                    
                    <div id="uploadStatus" class="alert" style="display: none; margin-top: 15px;"></div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-section">
                    <h3><i class="fa fa-info-circle"></i> معلومات مهمة</h3>
                    <ul class="list-unstyled">
                        <li><i class="fa fa-check text-success"></i> يمكن رفع عدة ملفات في نفس الوقت</li>
                        <li><i class="fa fa-check text-success"></i> يتم حفظ الملفات بشكل آمن</li>
                        <li><i class="fa fa-check text-success"></i> يمكن عرض الملفات في تفاصيل الإدخال</li>
                        <li><i class="fa fa-warning text-warning"></i> تأكد من اختيار الإدخال الصحيح</li>
                        <li><i class="fa fa-info text-info"></i> سيتم تسجيل اسمك مع كل ملف مرفوع</li>
                    </ul>
                    
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <strong>إحصائيات الرفع</strong>
                        </div>
                        <div class="panel-body">
                            <div id="uploadStats">
                                <p><strong>ملفات تم رفعها اليوم:</strong> <span id="todayUploads">0</span></p>
                                <p><strong>إجمالي الملفات:</strong> <span id="totalUploads">0</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Uploaded Files Display -->
        <div class="row">
            <div class="col-md-12">
                <div class="form-section">
                    <h3><i class="fa fa-files-o"></i> الملفات المرفوعة</h3>
                    <div id="uploadedFiles" class="uploaded-files">
                        <p class="text-muted">لم يتم رفع أي ملفات بعد...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    
    <script>
        $(document).ready(function() {
            const uploadZone = $('#uploadZone');
            const fileInput = $('#fileInput');
            const uploadProgress = $('#uploadProgress');
            const uploadStatus = $('#uploadStatus');
            const uploadedFiles = $('#uploadedFiles');
            
            // Click to select files
            uploadZone.on('click', function() {
                if (!$('#entry_id').val()) {
                    alert('يرجى اختيار الإدخال أولاً');
                    return;
                }
                fileInput.click();
            });
            
            // File selection handler
            fileInput.on('change', function(e) {
                handleFiles(e.target.files);
            });
            
            // Drag and drop handlers
            uploadZone.on('dragover dragenter', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).addClass('dragover');
            });
            
            uploadZone.on('dragleave', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).removeClass('dragover');
            });
            
            uploadZone.on('drop', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).removeClass('dragover');
                
                if (!$('#entry_id').val()) {
                    alert('يرجى اختيار الإدخال أولاً');
                    return;
                }
                
                const files = e.originalEvent.dataTransfer.files;
                handleFiles(files);
            });
            
            // Handle file uploads
            function handleFiles(files) {
                if (files.length === 0) return;
                
                const entryId = $('#entry_id').val();
                if (!entryId) {
                    showStatus('يرجى اختيار الإدخال أولاً', 'danger');
                    return;
                }
                
                uploadZone.addClass('uploading');
                uploadProgress.show();
                
                let completedUploads = 0;
                let totalFiles = files.length;
                
                Array.from(files).forEach((file, index) => {
                    uploadFile(file, entryId, function(success, response) {
                        completedUploads++;
                        updateProgress(completedUploads, totalFiles);
                        
                        if (success) {
                            addUploadedFileToDisplay(response.file_info);
                        }
                        
                        if (completedUploads === totalFiles) {
                            uploadZone.removeClass('uploading');
                            setTimeout(() => {
                                uploadProgress.hide();
                            }, 1000);
                            
                            showStatus(`تم رفع ${completedUploads} ملف بنجاح`, 'success');
                            updateUploadStats();
                        }
                    });
                });
            }
            
            // Upload single file
            function uploadFile(file, entryId, callback) {
                const formData = new FormData();
                formData.append('file', file);
                formData.append('entry_id', entryId);
                
                $.ajax({
                    url: '../backend/upload_file.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        callback(response.success, response);
                        if (!response.success) {
                            showStatus(response.message, 'danger');
                        }
                    },
                    error: function() {
                        callback(false, {message: 'خطأ في الاتصال'});
                        showStatus('خطأ في الاتصال', 'danger');
                    }
                });
            }
            
            // Update progress bar
            function updateProgress(completed, total) {
                const percentage = (completed / total) * 100;
                $('.progress-bar').css('width', percentage + '%');
                $('.progress-bar').text(Math.round(percentage) + '%');
            }
            
            // Show status message
            function showStatus(message, type) {
                uploadStatus.removeClass().addClass('alert alert-' + type).text(message).show();
                setTimeout(() => {
                    uploadStatus.fadeOut();
                }, 5000);
            }
            
            // Add uploaded file to display
            function addUploadedFileToDisplay(fileInfo) {
                if (uploadedFiles.find('p.text-muted').length) {
                    uploadedFiles.empty();
                }
                
                const fileItem = $(`
                    <div class="file-item">
                        <i class="fa fa-${getFileIcon(fileInfo.file_type)} file-icon"></i>
                        <div class="file-details">
                            <strong>${fileInfo.original_name}</strong><br>
                            <small class="text-muted">${fileInfo.file_type} • ${fileInfo.file_size}</small>
                        </div>
                    </div>
                `);
                
                uploadedFiles.append(fileItem);
            }
            
            // Get file icon
            function getFileIcon(fileType) {
                const icons = {
                    'image': 'picture-o',
                    'video': 'video-camera',
                    'document': 'file-o'
                };
                return icons[fileType] || 'file-o';
            }
            
            // Update upload statistics
            function updateUploadStats() {
                // This would normally fetch from server
                $('#todayUploads').text(parseInt($('#todayUploads').text()) + 1);
                $('#totalUploads').text(parseInt($('#totalUploads').text()) + 1);
            }
            
            // Load existing files when entry is selected
            $('#entry_id').on('change', function() {
                const entryId = $(this).val();
                if (entryId) {
                    loadExistingFiles(entryId);
                } else {
                    uploadedFiles.html('<p class="text-muted">لم يتم رفع أي ملفات بعد...</p>');
                }
            });
            
            // Load existing files for selected entry
            function loadExistingFiles(entryId) {
                $.ajax({
                    url: '../backend/get_entry_files.php',
                    type: 'GET',
                    data: { entry_id: entryId },
                    success: function(response) {
                        if (response.success && response.files.length > 0) {
                            uploadedFiles.empty();
                            response.files.forEach(file => {
                                addExistingFileToDisplay(file);
                            });
                        } else {
                            uploadedFiles.html('<p class="text-muted">لا توجد ملفات مرفقة لهذا الإدخال</p>');
                        }
                    },
                    error: function() {
                        console.log('فشل في تحميل الملفات الموجودة');
                    }
                });
            }
            
            // Add existing file to display
            function addExistingFileToDisplay(file) {
                const fileItem = $(`
                    <div class="file-item">
                        <i class="fa fa-${getFileIcon(file.file_type)} file-icon"></i>
                        <div class="file-details">
                            <strong>${file.original_name}</strong><br>
                            <small class="text-muted">
                                ${file.file_type} • ${file.file_size} • 
                                رفع بواسطة: ${file.uploader_name} • 
                                ${file.upload_date}
                            </small>
                        </div>
                        <div style="margin-right: auto;">
                            <a href="../uploads/${file.file_path}" target="_blank" class="btn btn-sm btn-info">
                                <i class="fa fa-eye"></i> عرض
                            </a>
                        </div>
                    </div>
                `);
                
                uploadedFiles.append(fileItem);
            }
        });
    </script>
</body>
</html>

