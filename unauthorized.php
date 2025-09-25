<?php
session_start();
header('Content-Type: application/json');

// Return JSON error for AJAX requests
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'غير مصرح لك بالوصول إلى هذا المورد',
        'redirect' => 'login.php'
    ]);
    exit();
}

// For regular page requests, redirect to login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// If somehow we get here, show unauthorized page
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>غير مصرح - نظام تتبع القوى العاملة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            direction: rtl;
            text-align: right;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            max-width: 500px;
        }
        .error-icon {
            color: #f44336;
            font-size: 4rem;
            margin-bottom: 20px;
        }
        .error-title {
            color: #333;
            margin-bottom: 15px;
        }
        .error-message {
            color: #666;
            margin-bottom: 30px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <i class="fas fa-shield-alt error-icon"></i>
        <h2 class="error-title">غير مصرح بالوصول</h2>
        <p class="error-message">عذراً، ليس لديك الصلاحية للوصول إلى هذا المورد.</p>
        <a href="login.php" class="btn btn-primary btn-lg">
            <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
        </a>
    </div>
</body>
</html>