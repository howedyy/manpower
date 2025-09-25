<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require manager or director role
requireRole(['manager', 'director', 'admin']);

header('Content-Type: application/json');

$response = ['success' => false, 'files' => []];

try {
    if (!isset($_GET['entry_id'])) {
        throw new Exception('معرف الإدخال مطلوب');
    }
    
    $entry_id = (int)$_GET['entry_id'];
    
    // Get attachments for this entry
    $attachments = getEntryAttachments($entry_id);
    
    // Format the files data
    $files = [];
    foreach ($attachments as $attachment) {
        $files[] = [
            'id' => $attachment['id'],
            'original_name' => $attachment['original_name'],
            'file_path' => $attachment['file_path'],
            'file_type' => $attachment['file_type'],
            'file_size' => formatFileSize($attachment['file_size']),
            'uploader_name' => getUserNameById($attachment['uploaded_by']),
            'upload_date' => date('d/m/Y H:i', strtotime($attachment['uploaded_at']))
        ];
    }
    
    $response['success'] = true;
    $response['files'] = $files;
    
} catch (Exception $e) {
    error_log("Get entry files error: " . $e->getMessage());
    $response['message'] = $e->getMessage();
}

echo json_encode($response);

// Helper function to get user name by ID
function getUserNameById($user_id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT full_name FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        return $user ? $user['full_name'] : 'غير معروف';
    } catch (Exception $e) {
        return 'غير معروف';
    }
}
?>

