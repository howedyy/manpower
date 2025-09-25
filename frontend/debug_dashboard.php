<?php
// Debug version of admin dashboard to see what's happening
session_start();
echo "<h1>🔍 Debug Admin Dashboard</h1>";

echo "<h2>Session Information:</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h2>Testing auth.php inclusion:</h2>";
try {
    require_once '../includes/auth.php';
    echo "<p style='color: green;'>✅ Auth included successfully</p>";
    
    echo "<h2>Testing isLoggedIn function:</h2>";
    if (isLoggedIn()) {
        echo "<p style='color: green;'>✅ User is logged in</p>";
        echo "<p>User ID: " . $_SESSION['user_id'] . "</p>";
        echo "<p>Role: " . $_SESSION['role'] . "</p>";
        echo "<p>Username: " . $_SESSION['username'] . "</p>";
    } else {
        echo "<p style='color: red;'>❌ User is NOT logged in</p>";
    }
    
    echo "<h2>Testing role check:</h2>";
    if (hasRole(['admin'])) {
        echo "<p style='color: green;'>✅ User has admin role</p>";
    } else {
        echo "<p style='color: red;'>❌ User does NOT have admin role</p>";
        echo "<p>Current role: " . ($_SESSION['role'] ?? 'not set') . "</p>";
    }
    
    echo "<h2>Testing getCurrentUser function:</h2>";
    $user = getCurrentUser();
    if ($user) {
        echo "<p style='color: green;'>✅ User data retrieved:</p>";
        echo "<pre>";
        print_r($user);
        echo "</pre>";
    } else {
        echo "<p style='color: red;'>❌ Could not get user data</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h2>Links:</h2>";
echo "<p><a href='admin_dashboard.php'>Try Real Admin Dashboard</a></p>";
echo "<p><a href='../login.php'>Back to Login</a></p>";
?>
