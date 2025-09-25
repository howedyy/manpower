<?php
/**
 * Fix Supervisor Login Issues
 * This script fixes common supervisor login problems
 */

require_once 'includes/auth.php';
require_once 'config/database.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = getDBConnection();
        
        if (isset($_POST['fix_role_enum'])) {
            // Fix database role ENUM to include supervisor
            $alterQuery = "ALTER TABLE users MODIFY COLUMN role ENUM('supervisor', 'section_head', 'manager', 'director', 'sub_admin', 'admin') NOT NULL";
            $pdo->exec($alterQuery);
            $message = "✅ Database role ENUM updated successfully!";
        }
        
        if (isset($_POST['reset_supervisor_password'])) {
            // Reset supervisor password to known value
            $username = $_POST['supervisor_username'];
            $newPassword = 'supervisor123';
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE username = ? AND role = 'supervisor'");
            if ($stmt->execute([$hashedPassword, $username])) {
                $message = "✅ Password reset for '{$username}' - New password: supervisor123";
            } else {
                $error = "❌ Failed to reset password";
            }
        }
        
        if (isset($_POST['activate_supervisors'])) {
            // Activate all supervisor users
            $stmt = $pdo->prepare("UPDATE users SET is_active = TRUE WHERE role = 'supervisor'");
            $rowCount = $stmt->execute() ? $stmt->rowCount() : 0;
            $message = "✅ Activated {$rowCount} supervisor users";
        }
        
    } catch (Exception $e) {
        $error = "❌ Error: " . $e->getMessage();
    }
}

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إصلاح مشكلة تسجيل المشرف</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; direction: rtl; background: #f8f9fa; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .message { padding: 15px; margin: 15px 0; border-radius: 8px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .info { background: #cce7ff; color: #0c5460; border: 1px solid #b3d7ff; }
        .btn { padding: 12px 20px; margin: 10px 5px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .btn-primary { background: #007bff; color: white; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-success { background: #28a745; color: white; }
        .btn:hover { opacity: 0.9; }
        h1 { color: #2c3e50; text-align: center; margin-bottom: 30px; }
        h2 { color: #3498db; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: right; }
        th { background: #f2f2f2; }
        form { margin: 20px 0; padding: 20px; background: #f8f9fa; border-radius: 8px; }
        input[type="text"] { padding: 8px; border: 1px solid #ccc; border-radius: 4px; margin: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 إصلاح مشكلة تسجيل المشرف</h1>
        
        <?php if ($message): ?>
            <div class="message success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php
        try {
            $pdo = getDBConnection();
            
            // Show current supervisor users
            echo "<h2>المشرفين الحاليين في قاعدة البيانات</h2>";
            $stmt = $pdo->query("SELECT id, username, full_name, role, is_active, created_at FROM users WHERE role = 'supervisor' ORDER BY created_at DESC");
            $supervisors = $stmt->fetchAll();
            
            if (!empty($supervisors)) {
                echo "<table>";
                echo "<tr><th>الرقم</th><th>اسم المستخدم</th><th>الاسم الكامل</th><th>الحالة</th><th>تاريخ الإنشاء</th></tr>";
                foreach ($supervisors as $sup) {
                    echo "<tr>";
                    echo "<td>{$sup['id']}</td>";
                    echo "<td><strong>{$sup['username']}</strong></td>";
                    echo "<td>{$sup['full_name']}</td>";
                    echo "<td>" . ($sup['is_active'] ? '<span style="color:green">نشط</span>' : '<span style="color:red">غير نشط</span>') . "</td>";
                    echo "<td>" . date('Y-m-d H:i', strtotime($sup['created_at'])) . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<div class='message error'>❌ لا يوجد مستخدمين بدور مشرف في قاعدة البيانات</div>";
            }
            
            // Check database role ENUM
            echo "<h2>فحص قاعدة البيانات</h2>";
            $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'role'");
            $roleColumn = $stmt->fetch();
            echo "<div class='message info'>";
            echo "<strong>أدوار المستخدمين المسموحة:</strong><br>";
            echo $roleColumn['Type'];
            echo "</div>";
            
            if (strpos($roleColumn['Type'], 'supervisor') === false) {
                echo "<div class='message error'>❌ دور 'supervisor' غير موجود في قاعدة البيانات!</div>";
                echo "<form method='POST'>";
                echo "<button type='submit' name='fix_role_enum' class='btn btn-primary'>إصلاح أدوار قاعدة البيانات</button>";
                echo "</form>";
            } else {
                echo "<div class='message success'>✅ دور 'supervisor' موجود في قاعدة البيانات</div>";
            }
            
        } catch (Exception $e) {
            echo "<div class='message error'>خطأ في قاعدة البيانات: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
        ?>
        
        <h2>إجراءات الإصلاح</h2>
        
        <!-- Reset supervisor password -->
        <?php if (!empty($supervisors)): ?>
        <form method="POST">
            <h3>🔑 إعادة تعيين كلمة مرور المشرف</h3>
            <p>اختر مستخدم مشرف وأعد تعيين كلمة المرور إلى: <strong>supervisor123</strong></p>
            <select name="supervisor_username" required>
                <option value="">اختر مشرف...</option>
                <?php foreach ($supervisors as $sup): ?>
                    <option value="<?php echo htmlspecialchars($sup['username']); ?>">
                        <?php echo htmlspecialchars($sup['username'] . ' - ' . $sup['full_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" name="reset_supervisor_password" class="btn btn-warning">إعادة تعيين كلمة المرور</button>
        </form>
        <?php endif; ?>
        
        <!-- Activate all supervisors -->
        <form method="POST">
            <h3>✅ تفعيل جميع المشرفين</h3>
            <p>تفعيل جميع المستخدمين بدور مشرف في النظام</p>
            <button type="submit" name="activate_supervisors" class="btn btn-success">تفعيل جميع المشرفين</button>
        </form>
        
        <div class="message info">
            <h3>💡 خطوات ما بعد الإصلاح:</h3>
            <ol>
                <li>قم بتشغيل أدوات الإصلاح المطلوبة أعلاه</li>
                <li>جرب تسجيل الدخول بالبيانات المحدثة</li>
                <li>إذا استمرت المشكلة، استخدم أداة التشخيص</li>
            </ol>
        </div>
        
        <div style="text-align: center; margin-top: 40px;">
            <a href="debug_supervisor_login.php" class="btn btn-primary">🔍 أداة التشخيص التفصيلية</a>
            <a href="login.php" class="btn btn-success">🔓 تسجيل الدخول</a>
        </div>
    </div>
</body>
</html>
