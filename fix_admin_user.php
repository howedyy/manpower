<?php
/**
 * Fix Admin User Script
 * This script will create or fix the admin user in the database
 */

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/auth.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = getDBConnection();
        
        // Check if admin exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = 'admin'");
        $stmt->execute();
        $exists = $stmt->fetch();
        
        if ($exists) {
            // Update existing admin
            $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("
                UPDATE users SET 
                    password_hash = ?, 
                    role = 'admin',
                    is_active = TRUE,
                    email = 'admin@manpower.com',
                    full_name = 'مدير النظام'
                WHERE username = 'admin'
            ");
            $stmt->execute([$passwordHash]);
            $message = "✅ Admin user updated successfully!";
        } else {
            // Create new admin
            $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("
                INSERT INTO users (username, email, password_hash, full_name, role, is_active, created_at) 
                VALUES ('admin', 'admin@manpower.com', ?, 'مدير النظام', 'admin', TRUE, NOW())
            ");
            $stmt->execute([$passwordHash]);
            $message = "✅ Admin user created successfully!";
        }
        
        // Verify the fix
        $stmt = $pdo->prepare("SELECT username, role, is_active FROM users WHERE username = 'admin'");
        $stmt->execute();
        $admin = $stmt->fetch();
        
        $message .= "<br>Verified: Username=" . $admin['username'] . ", Role=" . $admin['role'] . ", Active=" . ($admin['is_active'] ? 'YES' : 'NO');
        
    } catch (Exception $e) {
        $message = "❌ Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إصلاح مستخدم الإدارة</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; direction: rtl; }
        .container { max-width: 600px; margin: 0 auto; }
        .alert { padding: 15px; border-radius: 5px; margin: 10px 0; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .btn { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .btn:hover { background: #0056b3; }
        pre { background: #f8f9fa; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 إصلاح مستخدم الإدارة</h1>
        
        <?php if ($message): ?>
            <div class="alert <?php echo strpos($message, '❌') !== false ? 'alert-error' : 'alert-success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <h2>المشكلة المحتملة:</h2>
        <ul>
            <li>مستخدم الإدارة غير موجود في قاعدة البيانات</li>
            <li>دور المستخدم ليس 'admin'</li>
            <li>المستخدم غير مفعل (is_active = FALSE)</li>
            <li>كلمة المرور خاطئة</li>
        </ul>
        
        <h2>الحل:</h2>
        <p>هذا السكريبت سيقوم بإنشاء أو إصلاح مستخدم الإدارة بالبيانات التالية:</p>
        
        <pre>
اسم المستخدم: admin
كلمة المرور: admin123
البريد الإلكتروني: admin@manpower.com
الاسم الكامل: مدير النظام
الدور: admin
الحالة: مفعل
        </pre>
        
        <form method="POST">
            <button type="submit" class="btn" onclick="return confirm('هل أنت متأكد من إصلاح مستخدم الإدارة؟')">
                🔧 إصلاح مستخدم الإدارة
            </button>
        </form>
        
        <hr>
        
        <h2>اختبار بعد الإصلاح:</h2>
        <ol>
            <li><a href="debug_admin_login.php">🔍 صفحة التشخيص</a></li>
            <li><a href="login.php">🔓 تسجيل الدخول</a></li>
            <li><a href="frontend/admin_dashboard.php">📊 لوحة تحكم الإدارة مباشرة</a></li>
        </ol>
        
        <h2>التحقق من قاعدة البيانات:</h2>
        <?php
        try {
            $pdo = getDBConnection();
            $stmt = $pdo->prepare("SELECT id, username, email, full_name, role, is_active, created_at FROM users WHERE username = 'admin'");
            $stmt->execute();
            $admin = $stmt->fetch();
            
            if ($admin) {
                echo "<pre>";
                echo "✅ مستخدم الإدارة موجود:\n";
                echo "ID: " . $admin['id'] . "\n";
                echo "اسم المستخدم: " . $admin['username'] . "\n";
                echo "البريد: " . $admin['email'] . "\n";
                echo "الاسم الكامل: " . $admin['full_name'] . "\n";
                echo "الدور: " . $admin['role'] . "\n";
                echo "مفعل: " . ($admin['is_active'] ? 'نعم' : 'لا') . "\n";
                echo "تاريخ الإنشاء: " . $admin['created_at'] . "\n";
                echo "</pre>";
            } else {
                echo "<pre>❌ مستخدم الإدارة غير موجود في قاعدة البيانات</pre>";
            }
        } catch (Exception $e) {
            echo "<pre>❌ خطأ في الاتصال بقاعدة البيانات: " . $e->getMessage() . "</pre>";
        }
        ?>
    </div>
</body>
</html>
