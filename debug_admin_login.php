<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/auth.php';

echo "<h2>🔍 Admin Login Debug Tool</h2>";

// Check if logged in
echo "<h3>Session Status:</h3>";
echo "<pre>";
echo "Session ID: " . session_id() . "\n";
echo "Logged In: " . (isLoggedIn() ? 'YES' : 'NO') . "\n";
echo "User Role: " . ($_SESSION['role'] ?? 'NOT SET') . "\n";
echo "User ID: " . ($_SESSION['user_id'] ?? 'NOT SET') . "\n";
echo "Username: " . ($_SESSION['username'] ?? 'NOT SET') . "\n";
echo "Full Name: " . ($_SESSION['full_name'] ?? 'NOT SET') . "\n";
echo "</pre>";

// Check database for admin user
echo "<h3>Database Check:</h3>";
try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT id, username, role, is_active, password_hash FROM users WHERE username = 'admin'");
    $stmt->execute();
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<pre>";
        echo "Admin User Found:\n";
        echo "ID: " . $admin['id'] . "\n";
        echo "Username: " . $admin['username'] . "\n";
        echo "Role: " . $admin['role'] . "\n";
        echo "Active: " . ($admin['is_active'] ? 'YES' : 'NO') . "\n";
        echo "Password Hash: " . substr($admin['password_hash'], 0, 20) . "...\n";
        echo "</pre>";
        
        // Test password
        if (password_verify('admin123', $admin['password_hash'])) {
            echo "✅ Password verification: SUCCESS\n";
        } else {
            echo "❌ Password verification: FAILED\n";
        }
    } else {
        echo "❌ Admin user NOT FOUND in database\n";
    }
} catch (Exception $e) {
    echo "❌ Database Error: " . $e->getMessage() . "\n";
}

// Test redirect URL
echo "<h3>Redirect Test:</h3>";
if (isset($_SESSION['role'])) {
    $redirectUrl = getRoleRedirectUrl($_SESSION['role']);
    echo "Role: " . $_SESSION['role'] . "\n";
    echo "Redirect URL: " . $redirectUrl . "\n";
    
    // Check if file exists
    if (file_exists($redirectUrl)) {
        echo "✅ Target file EXISTS: " . $redirectUrl . "\n";
    } else {
        echo "❌ Target file NOT FOUND: " . $redirectUrl . "\n";
    }
}

// Check admin dashboard accessibility
echo "<h3>Admin Dashboard Check:</h3>";
$dashboardPath = 'frontend/admin_dashboard.php';
if (file_exists($dashboardPath)) {
    echo "✅ Admin dashboard file exists\n";
    echo "File permissions: " . substr(sprintf('%o', fileperms($dashboardPath)), -4) . "\n";
    
    // Try to include it (this will show any PHP errors)
    echo "<h4>Testing admin_dashboard.php inclusion:</h4>";
    ob_start();
    try {
        // Don't actually include, just check for syntax errors
        $content = file_get_contents($dashboardPath);
        if ($content !== false) {
            echo "✅ Admin dashboard file readable\n";
        } else {
            echo "❌ Cannot read admin dashboard file\n";
        }
    } catch (Exception $e) {
        echo "❌ Error reading admin dashboard: " . $e->getMessage() . "\n";
    }
    ob_end_clean();
} else {
    echo "❌ Admin dashboard file NOT FOUND: " . $dashboardPath . "\n";
}

// Test login process
echo "<h3>Login Test:</h3>";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_login'])) {
    echo "Testing login with admin/admin123...\n";
    if (authenticateUser('admin', 'admin123')) {
        echo "✅ Authentication successful\n";
        echo "Role after login: " . $_SESSION['role'] . "\n";
        $redirectUrl = getRoleRedirectUrl($_SESSION['role']);
        echo "Should redirect to: " . $redirectUrl . "\n";
        
        echo '<p><a href="' . $redirectUrl . '">👆 Click here to go to admin dashboard</a></p>';
    } else {
        echo "❌ Authentication failed\n";
    }
}

?>

<form method="POST">
    <button type="submit" name="test_login">🧪 Test Admin Login</button>
</form>

<hr>
<p><strong>Quick Actions:</strong></p>
<ul>
    <li><a href="login.php">🔓 Go to Login Page</a></li>
    <li><a href="frontend/admin_dashboard.php">📊 Try Admin Dashboard Direct</a></li>
    <li><a href="logout.php">🚪 Logout</a></li>
</ul>

<style>
body { font-family: Arial, sans-serif; padding: 20px; }
pre { background: #f5f5f5; padding: 10px; border-radius: 5px; }
h2 { color: #2c3e50; }
h3 { color: #34495e; border-bottom: 2px solid #ecf0f1; }
</style>
