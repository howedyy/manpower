<?php
// Clean login.php - clear session first to avoid redirects
session_start();
session_destroy(); // Clear any existing session
session_start(); // Start fresh

error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    require_once 'includes/auth.php';
} catch (Exception $e) {
    die("Error loading auth: " . $e->getMessage());
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter username and password';
    } else {
        // Test authentication
        try {
            if (authenticateUser($username, $password)) {
                // Success - redirect based on user role
                $redirectUrl = getRoleRedirectUrl($_SESSION['role']);
                header('Location: ' . $redirectUrl);
                exit();
            } else {
                $error = 'Invalid username or password';
            }
        } catch (Exception $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - نظام تتبع القوى العاملة</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            direction: rtl;
        }
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .logo {
            font-size: 60px;
            margin-bottom: 20px;
        }
        h1 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 24px;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .form-group {
            margin-bottom: 20px;
            text-align: right;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            direction: rtl;
            text-align: right;
        }
        input:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
        .help {
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            font-size: 12px;
            color: #666;
        }
        .help code {
            background: #e9ecef;
            padding: 2px 4px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="logo">🛡️</div>
        <h1>نظام تتبع القوى العاملة</h1>
        <p class="subtitle">إدارة الأمن - تسجيل الدخول</p>
        
        <div style="background: #e2e3e5; color: #383d41; padding: 10px; border-radius: 5px; margin: 10px 0; font-size: 12px;">
            <strong>Session Debug:</strong><br>
            Session ID: <?php echo session_id(); ?><br>
            Session Status: <?php echo session_status(); ?><br>
            Logged In: <?php echo isLoggedIn() ? 'YES' : 'NO'; ?><br>
            <?php if (isset($_SESSION['role'])): ?>
                Role: <?php echo $_SESSION['role']; ?><br>
            <?php endif; ?>
        </div>
        
        <?php if ($error): ?>
            <div class="error">⚠️ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        
        <form method="POST">
            <div class="form-group">
                <label for="username">اسم المستخدم</label>
                <input type="text" id="username" name="username" value="admin" required>
            </div>
            
            <div class="form-group">
                <label for="password">كلمة المرور</label>
                <input type="password" id="password" name="password" value="admin123" required>
            </div>
            
            <button type="submit" class="btn-login">🔓 تسجيل الدخول</button>
        </form>
        
        <div class="help">
            <p><strong>بيانات تسجيل الدخول:</strong></p>
            <p>اسم المستخدم: <code>admin</code></p>
            <p>كلمة المرور: <code>admin123</code></p>
        </div>
        
        <div style="margin-top: 20px;">
            <p><strong>Other links for testing:</strong></p>
            <p><a href="setup_quick.php" target="_blank">🔧 Setup Database</a></p>
            <p><a href="test_login.php" target="_blank">🧪 Test Login</a></p>
        </div>
    </div>
</body>
</html>
