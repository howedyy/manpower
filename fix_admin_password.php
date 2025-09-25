<?php
/**
 * Script to fix admin password
 * This script will update the admin user password to "admin123"
 * Run this script once via browser or command line, then delete it for security
 */

// Include database configuration
require_once 'config/database.php';

// Set content type for proper display
header('Content-Type: text/html; charset=utf-8');

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تصحيح كلمة مرور المدير</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
            direction: rtl;
            text-align: right;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
            border: 1px solid #c3e6cb;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
            border: 1px solid #f5c6cb;
        }
        .warning {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
            border: 1px solid #ffeaa7;
        }
        .info {
            background: #d1ecf1;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
            border: 1px solid #bee5eb;
        }
        .btn {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 10px 5px;
        }
        .btn:hover {
            background: #0056b3;
        }
        .btn-danger {
            background: #dc3545;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        pre {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            direction: ltr;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 تصحيح كلمة مرور المدير</h1>
        
        <div class="warning">
            <strong>تحذير:</strong> هذا السكريبت سيقوم بتحديث كلمة مرور المدير إلى "admin123". احذف هذا الملف بعد الانتهاء لأسباب أمنية.
        </div>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'fix_password') {
        try {
            // Test database connection
            $pdo = getDBConnection();
            
            // Generate new password hash for "admin123"
            $new_password = 'admin123';
            $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            
            // Update admin user password
            $stmt = $pdo->prepare("
                UPDATE users 
                SET password_hash = ?, updated_at = NOW() 
                WHERE username = 'admin' OR email = 'admin@company.com'
            ");
            
            $result = $stmt->execute([$password_hash]);
            
            if ($result) {
                $affected_rows = $stmt->rowCount();
                
                if ($affected_rows > 0) {
                    echo '<div class="success">';
                    echo '<h3>✅ تم التحديث بنجاح!</h3>';
                    echo '<p><strong>اسم المستخدم:</strong> admin</p>';
                    echo '<p><strong>كلمة المرور الجديدة:</strong> admin123</p>';
                    echo '<p><strong>عدد السجلات المُحدثة:</strong> ' . $affected_rows . '</p>';
                    echo '<p><strong>وقت التحديث:</strong> ' . date('Y-m-d H:i:s') . '</p>';
                    echo '</div>';
                    
                    echo '<div class="info">';
                    echo '<h4>الخطوات التالية:</h4>';
                    echo '<ol>';
                    echo '<li>جرب تسجيل الدخول باستخدام: admin / admin123</li>';
                    echo '<li>احذف هذا الملف (fix_admin_password.php) فوراً لأسباب أمنية</li>';
                    echo '<li>غير كلمة المرور من لوحة التحكم إلى كلمة مرور أكثر أماناً</li>';
                    echo '</ol>';
                    echo '</div>';
                    
                    echo '<a href="login.php" class="btn">تسجيل الدخول الآن</a>';
                    echo '<button onclick="confirmDelete()" class="btn btn-danger">حذف هذا الملف</button>';
                    
                } else {
                    echo '<div class="error">';
                    echo '<h3>❌ لم يتم العثور على المستخدم</h3>';
                    echo '<p>لم يتم العثور على مستخدم admin في قاعدة البيانات.</p>';
                    echo '</div>';
                    
                    // Show current users
                    $stmt = $pdo->prepare("SELECT id, username, email, role FROM users LIMIT 5");
                    $stmt->execute();
                    $users = $stmt->fetchAll();
                    
                    if ($users) {
                        echo '<div class="info">';
                        echo '<h4>المستخدمون الموجودون:</h4>';
                        echo '<ul>';
                        foreach ($users as $user) {
                            echo '<li>' . htmlspecialchars($user['username']) . ' (' . htmlspecialchars($user['email']) . ') - ' . htmlspecialchars($user['role']) . '</li>';
                        }
                        echo '</ul>';
                        echo '</div>';
                    }
                }
            } else {
                echo '<div class="error">';
                echo '<h3>❌ فشل التحديث</h3>';
                echo '<p>حدث خطأ أثناء تحديث كلمة المرور.</p>';
                echo '</div>';
            }
            
        } catch (Exception $e) {
            echo '<div class="error">';
            echo '<h3>❌ خطأ في قاعدة البيانات</h3>';
            echo '<p><strong>رسالة الخطأ:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>';
            echo '</div>';
            
            echo '<div class="info">';
            echo '<h4>تحقق من الآتي:</h4>';
            echo '<ul>';
            echo '<li>إعدادات قاعدة البيانات في config/database.php</li>';
            echo '<li>أن قاعدة البيانات manpower_tracking موجودة</li>';
            echo '<li>أن المستخدم له صلاحيات الوصول</li>';
            echo '<li>أن خدمة MySQL تعمل</li>';
            echo '</ul>';
            echo '</div>';
        }
        
    } elseif ($_POST['action'] === 'create_admin') {
        try {
            $pdo = getDBConnection();
            
            // Check if admin already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = 'admin'");
            $stmt->execute();
            $existing = $stmt->fetch();
            
            if ($existing) {
                echo '<div class="warning">';
                echo '<h3>⚠️ المستخدم موجود بالفعل</h3>';
                echo '<p>المستخدم admin موجود بالفعل. استخدم خيار "تحديث كلمة المرور" بدلاً من ذلك.</p>';
                echo '</div>';
            } else {
                // Create new admin user
                $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
                
                $stmt = $pdo->prepare("
                    INSERT INTO users (username, email, password_hash, full_name, role, is_active, created_at)
                    VALUES ('admin', 'admin@company.com', ?, 'مدير النظام', 'admin', TRUE, NOW())
                ");
                
                $result = $stmt->execute([$password_hash]);
                
                if ($result) {
                    echo '<div class="success">';
                    echo '<h3>✅ تم إنشاء المستخدم بنجاح!</h3>';
                    echo '<p><strong>اسم المستخدم:</strong> admin</p>';
                    echo '<p><strong>كلمة المرور:</strong> admin123</p>';
                    echo '<p><strong>الدور:</strong> مدير النظام</p>';
                    echo '</div>';
                    
                    echo '<a href="login.php" class="btn">تسجيل الدخول الآن</a>';
                    echo '<button onclick="confirmDelete()" class="btn btn-danger">حذف هذا الملف</button>';
                } else {
                    echo '<div class="error">';
                    echo '<h3>❌ فشل إنشاء المستخدم</h3>';
                    echo '</div>';
                }
            }
            
        } catch (Exception $e) {
            echo '<div class="error">';
            echo '<h3>❌ خطأ في إنشاء المستخدم</h3>';
            echo '<p><strong>رسالة الخطأ:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>';
            echo '</div>';
        }
    } elseif ($_POST['action'] === 'test_connection') {
        try {
            $pdo = getDBConnection();
            echo '<div class="success">';
            echo '<h3>✅ الاتصال بقاعدة البيانات ناجح!</h3>';
            echo '<p>تم الاتصال بقاعدة البيانات بنجاح.</p>';
            echo '</div>';
            
            // Show database info
            $stmt = $pdo->query("SELECT COUNT(*) as user_count FROM users");
            $result = $stmt->fetch();
            
            echo '<div class="info">';
            echo '<h4>معلومات قاعدة البيانات:</h4>';
            echo '<p><strong>عدد المستخدمين:</strong> ' . $result['user_count'] . '</p>';
            echo '</div>';
            
        } catch (Exception $e) {
            echo '<div class="error">';
            echo '<h3>❌ فشل الاتصال بقاعدة البيانات</h3>';
            echo '<p><strong>رسالة الخطأ:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>';
            echo '</div>';
            
            echo '<div class="info">';
            echo '<h4>إعدادات قاعدة البيانات الحالية:</h4>';
            echo '<pre>';
            echo 'Host: ' . DB_HOST . "\n";
            echo 'Database: ' . DB_NAME . "\n"; 
            echo 'User: ' . DB_USER . "\n";
            echo 'Password: ' . (DB_PASS ? '***مخفية***' : 'فارغة') . "\n";
            echo '</pre>';
            echo '</div>';
        }
    }
} else {
    // Show the form
    echo '<div class="info">';
    echo '<h3>اختر العملية المطلوبة:</h3>';
    echo '</div>';
    ?>
    
    <form method="POST" style="margin: 20px 0;">
        <button type="submit" name="action" value="test_connection" class="btn">
            🔗 اختبار الاتصال بقاعدة البيانات
        </button>
    </form>
    
    <form method="POST" style="margin: 20px 0;">
        <button type="submit" name="action" value="fix_password" class="btn">
            🔧 تحديث كلمة مرور admin إلى admin123
        </button>
    </form>
    
    <form method="POST" style="margin: 20px 0;">
        <button type="submit" name="action" value="create_admin" class="btn">
            👤 إنشاء مستخدم admin جديد
        </button>
    </form>
    
    <div class="info">
        <h4>معلومات مهمة:</h4>
        <ul>
            <li>تأكد من تشغيل خدمة MySQL</li>
            <li>تأكد من إنشاء قاعدة البيانات باستخدام config/database_schema.sql</li>
            <li>تأكد من صحة إعدادات قاعدة البيانات في config/database.php</li>
            <li>احذف هذا الملف بعد الانتهاء لأسباب أمنية</li>
        </ul>
    </div>
    
    <?php
}
?>

        <hr>
        <div class="warning">
            <strong>تنبيه أمني:</strong> احذف هذا الملف (fix_admin_password.php) فور الانتهاء من استخدامه.
        </div>
    </div>

    <script>
        function confirmDelete() {
            if (confirm('هل أنت متأكد من حذف هذا الملف؟ لن تتمكن من استرداده بعد الحذف.')) {
                // إنشاء طلب AJAX لحذف الملف
                fetch('fix_admin_password.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'action=delete_file'
                }).then(response => {
                    if (response.ok) {
                        alert('تم حذف الملف بنجاح. سيتم توجيهك إلى صفحة تسجيل الدخول.');
                        window.location.href = 'login.php';
                    } else {
                        alert('فشل في حذف الملف. يرجى حذفه يدوياً من الخادم.');
                    }
                }).catch(error => {
                    alert('احذف الملف يدوياً من الخادم لأسباب أمنية.');
                });
            }
        }
    </script>
</body>
</html>

<?php
// Handle file deletion request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_file') {
    // Attempt to delete this file
    if (unlink(__FILE__)) {
        http_response_code(200);
        echo 'File deleted successfully';
    } else {
        http_response_code(500);
        echo 'Failed to delete file';
    }
    exit();
}
?>
