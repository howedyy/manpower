<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require manager or director role
requireRole(['manager', 'director', 'admin']);

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

try {
    if (!isset($_POST['entry_id']) || !isset($_FILES['file'])) {
        throw new Exception('البيانات مطلوبة غير متوفرة');
    }
    
    $entry_id = (int)$_POST['entry_id'];
    $current_user = getCurrentUser();
    
    // Validate that the entry exists and user has access
    $entry = getManpowerEntryDetails($entry_id);
    if (!$entry) {
        throw new Exception('الإدخال غير موجود');
    }
    
    // Validate file
    $file = $_FILES['file'];
    $validation = validateUploadedFile($file, ['image', 'video', 'document'], 100 * 1024 * 1024); // 100MB max
    
    if (!empty($validation['errors'])) {
        throw new Exception(implode(', ', $validation['errors']));
    }
    
    $file_type = $validation['file_type'];
    
    // Create uploads directory if it doesn't exist
    $upload_dir = '../uploads/';
    $type_dir = $upload_dir . $file_type . 's/';
    
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    if (!is_dir($type_dir)) {
        mkdir($type_dir, 0755, true);
    }
    
    // Generate unique filename
    $original_name = $file['name'];
    $unique_filename = generateUniqueFilename($original_name);
    $file_path = $file_type . 's/' . $unique_filename;
    $full_path = $type_dir . $unique_filename;
    
    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $full_path)) {
        throw new Exception('فشل في حفظ الملف');
    }
    
    // Add attachment record to database
    $success = addEntryAttachment(
        $entry_id,
        $current_user['id'],
        $original_name,
        $file_path,
        $file_type,
        $file['size']
    );
    
    if (!$success) {
        // Delete uploaded file if database insert failed
        unlink($full_path);
        throw new Exception('فشل في حفظ معلومات الملف');
    }
    
    $response['success'] = true;
    $response['message'] = 'تم رفع الملف بنجاح';
    $response['file_info'] = [
        'original_name' => $original_name,
        'file_type' => $file_type,
        'file_size' => formatFileSize($file['size']),
        'file_path' => $file_path
    ];
    
} catch (Exception $e) {
    error_log("File upload error: " . $e->getMessage());
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>

