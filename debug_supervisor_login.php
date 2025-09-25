<?php
// Debug supervisor login issue
session_start();
require_once 'includes/auth.php';

echo "<h1>Debug Supervisor Login</h1>";
echo "<style>body{font-family:Arial;padding:20px;} .info{background:#d1ecf1;padding:10px;margin:10px;border-radius:5px;} .error{background:#f8d7da;padding:10px;margin:10px;border-radius:5px;}</style>";

try {
    $pdo = getDBConnection();
    
    // Check supervisor users
    echo "<h2>1. Check Supervisor Users in Database</h2>";
    $stmt = $pdo->query("SELECT id, username, full_name, role, is_active FROM users WHERE role = 'supervisor'");
    $supervisors = $stmt->fetchAll();
    
    echo "<div class='info'>";
    echo "Found " . count($supervisors) . " supervisor users:<br>";
    foreach ($supervisors as $sup) {
        echo "- ID: {$sup['id']}, Username: {$sup['username']}, Name: {$sup['full_name']}, Active: " . ($sup['is_active'] ? 'YES' : 'NO') . "<br>";
    }
    echo "</div>";
    
    // Check database role enum
    echo "<h2>2. Check Database Role ENUM</h2>";
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'role'");
    $roleColumn = $stmt->fetch();
    echo "<div class='info'>Role ENUM: " . $roleColumn['Type'] . "</div>";
    
    // Test authentication manually
    echo "<h2>3. Test Manual Authentication</h2>";
    if (!empty($supervisors)) {
        $testUser = $supervisors[0];
        echo "<div class='info'>Testing user: {$testUser['username']}</div>";
        
        // Test password hash verification
        $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE username = ?");
        $stmt->execute([$testUser['username']]);
        $hashData = $stmt->fetch();
        
        if ($hashData) {
            echo "<div class='info'>Password hash found: " . substr($hashData['password_hash'], 0, 30) . "...</div>";
            
            // Try common passwords
            $testPasswords = ['supervisor123', 'password', '123456', 'admin123'];
            foreach ($testPasswords as $pass) {
                if (password_verify($pass, $hashData['password_hash'])) {
                    echo "<div class='info'>✅ PASSWORD FOUND: '{$pass}' works for user {$testUser['username']}</div>";
                    break;
                }
            }
        }
    }
    
    // Test session and role checking
    echo "<h2>4. Test Session and Role Functions</h2>";
    
    // Clear session first
    session_unset();
    
    echo "<div class='info'>";
    echo "isLoggedIn(): " . (isLoggedIn() ? 'TRUE' : 'FALSE') . "<br>";
    echo "hasRole('supervisor'): " . (hasRole('supervisor') ? 'TRUE' : 'FALSE') . "<br>";
    echo "Current session role: " . ($_SESSION['role'] ?? 'not set') . "<br>";
    echo "</div>";
    
    // Test supervisor dashboard access
    echo "<h2>5. Test Supervisor Dashboard File</h2>";
    $dashboardPath = 'frontend/supervisor_dashboard.php';
    echo "<div class='info'>";
    echo "Dashboard file exists: " . (file_exists($dashboardPath) ? 'YES' : 'NO') . "<br>";
    echo "getRoleRedirectUrl('supervisor'): " . getRoleRedirectUrl('supervisor') . "<br>";
    echo "</div>";
    
    // Test requireRole function
    echo "<h2>6. Test requireRole Function</h2>";
    try {
        // This should fail since no user is logged in
        requireRole(['supervisor']);
        echo "<div class='error'>❌ requireRole should have redirected but didn't</div>";
    } catch (Exception $e) {
        echo "<div class='info'>✅ requireRole working - redirected as expected</div>";
    }
    
    // Manual login test form
    echo "<h2>7. Manual Login Test</h2>";
    if ($_POST['test_login'] ?? false) {
        $username = $_POST['username'];
        $password = $_POST['password'];
        
        echo "<div class='info'>Testing login: Username = {$username}</div>";
        
        if (authenticateUser($username, $password)) {
            echo "<div class='info'>✅ LOGIN SUCCESS!</div>";
            echo "<div class='info'>Session role: " . ($_SESSION['role'] ?? 'not set') . "</div>";
            echo "<div class='info'>Should redirect to: " . getRoleRedirectUrl($_SESSION['role']) . "</div>";
        } else {
            echo "<div class='error'>❌ LOGIN FAILED</div>";
        }
    }
    
    echo "<form method='POST'>";
    echo "Username: <input type='text' name='username' value='supervisor'><br><br>";
    echo "Password: <input type='password' name='password' placeholder='Enter password'><br><br>";
    echo "<input type='submit' name='test_login' value='Test Login'>";
    echo "</form>";
    
} catch (Exception $e) {
    echo "<div class='error'>Error: " . $e->getMessage() . "</div>";
}

echo "<p><a href='login.php'>← Back to Login</a></p>";
?>
