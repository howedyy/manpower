<?php
/**
 * Sample script to setup hierarchy data
 * Run this once to create sample users with proper hierarchy
 * WARNING: This will create sample data - use only for testing
 */

require_once 'config/database.php';
require_once 'includes/auth.php';

// Check if running from command line or with admin access
if (!defined('STDIN')) {
    // If running from web, require admin login
    session_start();
    if (!isLoggedIn() || !hasRole(['admin'])) {
        die('Access denied. Admin login required.');
    }
}

try {
    $pdo = getDBConnection();
    
    echo "Setting up sample hierarchy...\n";
    
    // Step 1: Create director if not exists
    $directorStmt = $pdo->prepare("SELECT id FROM users WHERE role = 'director' AND username = 'director'");
    $directorStmt->execute();
    $director = $directorStmt->fetch();
    
    if (!$director) {
        $stmt = $pdo->prepare("
            INSERT INTO users (username, email, password_hash, full_name, role, assigned_project_id, manager_id, is_active)
            VALUES (?, ?, ?, ?, 'director', NULL, NULL, TRUE)
        ");
        $stmt->execute([
            'director', 
            'director@company.com', 
            password_hash('director123', PASSWORD_DEFAULT), 
            'المدير العام - أحمد محمد'
        ]);
        $director_id = $pdo->lastInsertId();
        echo "✓ Created director: المدير العام - أحمد محمد (ID: $director_id)\n";
    } else {
        $director_id = $director['id'];
        echo "✓ Director exists: ID $director_id\n";
    }
    
    // Step 2: Create managers and assign them to director
    $managers_data = [
        ['manager1', 'manager1@company.com', 'مدير الأمن الأول - خالد علي', NULL],
        ['manager2', 'manager2@company.com', 'مدير الأمن الثاني - محمد سالم', NULL]
    ];
    
    $manager_ids = [];
    foreach ($managers_data as $manager_data) {
        $managerStmt = $pdo->prepare("SELECT id FROM users WHERE username = ? AND role = 'manager'");
        $managerStmt->execute([$manager_data[0]]);
        $manager = $managerStmt->fetch();
        
        if (!$manager) {
            $stmt = $pdo->prepare("
                INSERT INTO users (username, email, password_hash, full_name, role, assigned_project_id, manager_id, is_active)
                VALUES (?, ?, ?, ?, 'manager', ?, ?, TRUE)
            ");
            $stmt->execute([
                $manager_data[0],
                $manager_data[1],
                password_hash('manager123', PASSWORD_DEFAULT),
                $manager_data[2],
                $manager_data[3], // assigned_project_id
                $director_id      // manager_id (reports to director)
            ]);
            $manager_id = $pdo->lastInsertId();
            $manager_ids[] = $manager_id;
            echo "✓ Created manager: {$manager_data[2]} (ID: $manager_id)\n";
        } else {
            // Update existing manager to report to director
            $updateStmt = $pdo->prepare("UPDATE users SET manager_id = ? WHERE id = ?");
            $updateStmt->execute([$director_id, $manager['id']]);
            $manager_ids[] = $manager['id'];
            echo "✓ Updated manager: ID {$manager['id']} to report to director\n";
        }
    }
    
    // Step 3: Create supervisors and assign them to managers
    $supervisors_data = [
        ['supervisor1', 'supervisor1@company.com', 'مشرف الأمن - أحمد محمود', 1, $manager_ids[0]], // Project 1, Manager 1
        ['supervisor2', 'supervisor2@company.com', 'مشرف الأمن - علي سعد', 2, $manager_ids[0]],    // Project 2, Manager 1
        ['supervisor3', 'supervisor3@company.com', 'مشرف الأمن - محمد يوسف', 3, $manager_ids[0]],  // Project 3, Manager 1
        ['supervisor4', 'supervisor4@company.com', 'مشرف الأمن - سالم أحمد', 4, $manager_ids[0]],  // Project 4, Manager 1
        ['supervisor5', 'supervisor5@company.com', 'مشرف الأمن - يوسف علي', 5, $manager_ids[1]],   // Project 5, Manager 2
        ['supervisor6', 'supervisor6@company.com', 'مشرف الأمن - حسن محمد', 6, $manager_ids[1]],   // Project 6, Manager 2
        ['supervisor7', 'supervisor7@company.com', 'مشرف الأمن - عمر سالم', 7, $manager_ids[1]],   // Project 7, Manager 2
        ['supervisor8', 'supervisor8@company.com', 'مشرف الأمن - فهد أحمد', 8, $manager_ids[1]]    // Project 8, Manager 2
    ];
    
    foreach ($supervisors_data as $supervisor_data) {
        $supervisorStmt = $pdo->prepare("SELECT id FROM users WHERE username = ? AND role = 'supervisor'");
        $supervisorStmt->execute([$supervisor_data[0]]);
        $supervisor = $supervisorStmt->fetch();
        
        if (!$supervisor) {
            $stmt = $pdo->prepare("
                INSERT INTO users (username, email, password_hash, full_name, role, assigned_project_id, manager_id, is_active)
                VALUES (?, ?, ?, ?, 'supervisor', ?, ?, TRUE)
            ");
            $stmt->execute([
                $supervisor_data[0],
                $supervisor_data[1],
                password_hash('supervisor123', PASSWORD_DEFAULT),
                $supervisor_data[2],
                $supervisor_data[3], // assigned_project_id
                $supervisor_data[4]  // manager_id
            ]);
            $supervisor_id = $pdo->lastInsertId();
            echo "✓ Created supervisor: {$supervisor_data[2]} (ID: $supervisor_id, Project: {$supervisor_data[3]})\n";
        } else {
            // Update existing supervisor
            $updateStmt = $pdo->prepare("UPDATE users SET assigned_project_id = ?, manager_id = ? WHERE id = ?");
            $updateStmt->execute([$supervisor_data[3], $supervisor_data[4], $supervisor['id']]);
            echo "✓ Updated supervisor: ID {$supervisor['id']} (Project: {$supervisor_data[3]})\n";
        }
    }
    
    echo "\n" . str_repeat("=", 60) . "\n";
    echo "HIERARCHY SETUP COMPLETE!\n";
    echo str_repeat("=", 60) . "\n";
    echo "Sample Login Credentials:\n";
    echo "Director: username=director, password=director123\n";
    echo "Manager 1: username=manager1, password=manager123\n";
    echo "Manager 2: username=manager2, password=manager123\n";
    echo "Supervisors: username=supervisor1-8, password=supervisor123\n";
    echo str_repeat("=", 60) . "\n";
    
    // Display hierarchy
    echo "\nCurrent Hierarchy Structure:\n";
    $hierarchyStmt = $pdo->prepare("
        SELECT u.username, u.full_name, u.role, 
               p.project_name,
               m.full_name as manager_name
        FROM users u
        LEFT JOIN projects p ON u.assigned_project_id = p.id
        LEFT JOIN users m ON u.manager_id = m.id
        WHERE u.is_active = TRUE
        ORDER BY FIELD(u.role, 'director', 'manager', 'supervisor'), u.full_name
    ");
    $hierarchyStmt->execute();
    $hierarchy = $hierarchyStmt->fetchAll();
    
    foreach ($hierarchy as $user) {
        $project = $user['project_name'] ? " [{$user['project_name']}]" : '';
        $manager = $user['manager_name'] ? " → تحت إدارة: {$user['manager_name']}" : '';
        echo "- {$user['full_name']} ({$user['role']})$project$manager\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nHierarchy setup completed successfully!\n";
?>
