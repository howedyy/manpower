<?php
/**
 * Authentication and Authorization Functions
 * Manpower Tracking System
 */

require_once __DIR__ . '/../config/database.php';

// Configure session settings BEFORE starting session
if (session_status() === PHP_SESSION_NONE) {
    // Session configuration
    ini_set('session.gc_maxlifetime', 3600); // 1 hour
    session_set_cookie_params(3600); // 1 hour
    
    // Start session
    session_start();
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

/**
 * Check if user has required role
 */
function hasRole($required_roles) {
    if (!isLoggedIn()) {
        return false;
    }
    
    if (is_string($required_roles)) {
        $required_roles = [$required_roles];
    }
    
    return in_array($_SESSION['role'], $required_roles);
}

/**
 * Redirect if not authenticated
 */
function requireAuth() {
    if (!isLoggedIn()) {
        // Determine the correct path to login.php based on current location
        $login_path = 'login.php';
        
        // If we're in a subdirectory (like frontend/), go up one level
        if (strpos($_SERVER['REQUEST_URI'], '/frontend/') !== false) {
            $login_path = '../login.php';
        }
        
        header('Location: ' . $login_path);
        exit();
    }
}

/**
 * Redirect if user doesn't have required role
 */
function requireRole($required_roles) {
    requireAuth();
    if (!hasRole($required_roles)) {
        // Debug logging
        error_log("Access denied - User role: " . ($_SESSION['role'] ?? 'not set') . 
                  ", Required roles: " . implode(', ', $required_roles) . 
                  ", Request URI: " . $_SERVER['REQUEST_URI']);
        
        // Determine the correct path to unauthorized.php based on current location
        $unauthorized_path = 'unauthorized.php';
        
        // If we're in a subdirectory (like frontend/), go up one level
        if (strpos($_SERVER['REQUEST_URI'], '/frontend/') !== false) {
            $unauthorized_path = '../unauthorized.php';
        }
        
        header('Location: ' . $unauthorized_path);
        exit();
    }
}

/**
 * Authenticate user
 */
function authenticateUser($username, $password) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT id, username, email, password_hash, full_name, role, assigned_project_id, is_active
            FROM users 
            WHERE (username = ? OR email = ?) AND is_active = TRUE
        ");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password_hash'])) {
            // Debug logging
            error_log("Login successful - User: " . $user['username'] . ", Role: " . $user['role'] . ", Active: " . $user['is_active']);
            
            // Update last login
            $updateStmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
            $updateStmt->execute([$user['id']]);
            
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['assigned_project_id'] = $user['assigned_project_id'];
            
            // Debug: Log session data
            error_log("Session set - Role: " . $_SESSION['role'] . ", User ID: " . $_SESSION['user_id']);
            
            // Log the login activity
            logActivity($user['id'], 'تسجيل الدخول', 'users', $user['id']);
            
            return true;
        } else {
            // Debug logging for failed login
            if ($user) {
                error_log("Login failed - Password verification failed for user: " . $user['username']);
            } else {
                error_log("Login failed - User not found: " . $username);
            }
        }
        
        return false;
    } catch (Exception $e) {
        error_log("Authentication error: " . $e->getMessage());
        return false;
    }
}

/**
 * Logout user
 */
function logout() {
    if (isLoggedIn()) {
        logActivity($_SESSION['user_id'], 'تسجيل الخروج', 'users', $_SESSION['user_id']);
    }
    
    session_destroy();
    header('Location: login.php');
    exit();
}

/**
 * Get user role redirect URL
 */
function getRoleRedirectUrl($role) {
    switch ($role) {
        case 'supervisor':
            return 'frontend/supervisor_dashboard.php';
        case 'manager':
            return 'frontend/manager_dashboard.php';
        case 'section_head':
            return 'frontend/section_head_dashboard.php';
        case 'director':
            return 'frontend/director_dashboard.php';
        case 'sub_admin':
            return 'frontend/sub_admin_dashboard.php';
        case 'admin':
            return 'frontend/admin_dashboard.php';
        default:
            return 'login.php';
    }
}

/**
 * Create new user (admin only)
 */
function createUser($username, $email, $password, $full_name, $role, $assigned_project_id = null, $manager_id = null) {
    try {
        requireRole(['admin']);
        
        $pdo = getDBConnection();
        
        // Check if username or email already exists
        $checkStmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $checkStmt->execute([$username, $email]);
        if ($checkStmt->fetch()) {
            return ['success' => false, 'message' => 'اسم المستخدم أو البريد الإلكتروني موجود بالفعل'];
        }
        
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("
            INSERT INTO users (username, email, password_hash, full_name, role, assigned_project_id, manager_id, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $result = $stmt->execute([
            $username, $email, $password_hash, $full_name, $role, $assigned_project_id, $manager_id, $_SESSION['user_id']
        ]);
        
        if ($result) {
            $user_id = $pdo->lastInsertId();
            logActivity($_SESSION['user_id'], 'إنشاء مستخدم جديد', 'users', $user_id, null, [
                'username' => $username,
                'email' => $email,
                'role' => $role
            ]);
            
            return ['success' => true, 'message' => 'تم إنشاء المستخدم بنجاح', 'user_id' => $user_id];
        }
        
        return ['success' => false, 'message' => 'فشل في إنشاء المستخدم'];
        
    } catch (Exception $e) {
        error_log("Create user error: " . $e->getMessage());
        return ['success' => false, 'message' => 'حدث خطأ في النظام'];
    }
}

/**
 * Get current user info
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    try {
        $pdo = getDBConnection();
        
        // Simple query first - get user data only
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        
        if (!$user) {
            error_log("User not found in database: " . $_SESSION['user_id']);
            return null;
        }
        
        // Add project data if assigned_project_id exists
        if ($user['assigned_project_id']) {
            try {
                $stmt = $pdo->prepare("SELECT project_name, project_code FROM projects WHERE id = ?");
                $stmt->execute([$user['assigned_project_id']]);
                $project = $stmt->fetch();
                if ($project) {
                    $user['project_name'] = $project['project_name'];
                    $user['project_code'] = $project['project_code'];
                }
            } catch (Exception $e) {
                error_log("Error getting project data: " . $e->getMessage());
                // Continue without project data
            }
        }
        
        return $user;
    } catch (Exception $e) {
        error_log("Get current user error: " . $e->getMessage());
        return null;
    }
}

/**
 * Log user activity
 */
function logActivity($user_id, $action, $table_name = null, $record_id = null, $old_values = null, $new_values = null) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            INSERT INTO activity_logs (user_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $user_id,
            $action,
            $table_name,
            $record_id,
            $old_values ? json_encode($old_values) : null,
            $new_values ? json_encode($new_values) : null,
            $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
        ]);
        
    } catch (Exception $e) {
        error_log("Activity log error: " . $e->getMessage());
    }
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sanitize input data
 */
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Validate email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Check password strength
 */
function isStrongPassword($password) {
    return strlen($password) >= 8 && 
           preg_match('/[A-Z]/', $password) && 
           preg_match('/[a-z]/', $password) && 
           preg_match('/[0-9]/', $password);
}

?>
