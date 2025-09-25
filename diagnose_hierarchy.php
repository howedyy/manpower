<?php
/**
 * Diagnostic script to check hierarchy implementation
 */

require_once 'config/database.php';
require_once 'includes/auth.php';

// Start session for web access
session_start();

echo "<html><body>";
echo "<h2>Hierarchy Diagnostic Report</h2>";
echo "<pre>";

try {
    $pdo = getDBConnection();
    
    // Check if manager_id column exists
    echo "=== DATABASE STRUCTURE CHECK ===\n";
    $stmt = $pdo->query("DESCRIBE users");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (in_array('manager_id', $columns)) {
        echo "✅ manager_id column exists in users table\n";
    } else {
        echo "❌ manager_id column MISSING - Database schema not applied!\n";
        echo "SOLUTION: Run config/add_hierarchy_schema.sql in your database\n";
    }
    
    // Check current users and hierarchy
    echo "\n=== CURRENT USERS ===\n";
    $stmt = $pdo->query("
        SELECT u.id, u.username, u.full_name, u.role, u.assigned_project_id, u.manager_id,
               p.project_name, m.full_name as manager_name
        FROM users u
        LEFT JOIN projects p ON u.assigned_project_id = p.id  
        LEFT JOIN users m ON u.manager_id = m.id
        WHERE u.is_active = TRUE
        ORDER BY u.role, u.id
    ");
    
    $users = $stmt->fetchAll();
    
    foreach ($users as $user) {
        echo sprintf("ID: %d | %s (%s) | %s | Project: %s | Manager: %s\n",
            $user['id'],
            $user['username'],
            $user['full_name'],
            $user['role'],
            $user['project_name'] ?? 'None',
            $user['manager_name'] ?? 'None'
        );
    }
    
    // Check supervisor2 specifically
    echo "\n=== SUPERVISOR2 CHECK ===\n";
    $stmt = $pdo->prepare("
        SELECT u.*, p.project_name, m.full_name as manager_name, m.role as manager_role
        FROM users u
        LEFT JOIN projects p ON u.assigned_project_id = p.id
        LEFT JOIN users m ON u.manager_id = m.id
        WHERE u.username = 'supervisor2'
    ");
    $stmt->execute();
    $supervisor2 = $stmt->fetch();
    
    if ($supervisor2) {
        echo "Found supervisor2:\n";
        echo "- ID: {$supervisor2['id']}\n";
        echo "- Full Name: {$supervisor2['full_name']}\n";
        echo "- Project: {$supervisor2['project_name']} (ID: {$supervisor2['assigned_project_id']})\n";
        echo "- Manager: {$supervisor2['manager_name']} (ID: {$supervisor2['manager_id']})\n";
        
        // Check manager2
        echo "\n=== MANAGER2 CHECK ===\n";
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = 'manager2'");
        $stmt->execute();
        $manager2 = $stmt->fetch();
        
        if ($manager2) {
            echo "Found manager2:\n";
            echo "- ID: {$manager2['id']}\n";
            echo "- Full Name: {$manager2['full_name']}\n";
            
            // Check if supervisor2 reports to manager2
            if ($supervisor2['manager_id'] == $manager2['id']) {
                echo "✅ supervisor2 correctly reports to manager2\n";
            } else {
                echo "❌ supervisor2 does NOT report to manager2\n";
                echo "SOLUTION: Update supervisor2's manager_id to {$manager2['id']}\n";
            }
        } else {
            echo "❌ manager2 not found - needs to be created\n";
        }
    } else {
        echo "❌ supervisor2 not found - needs to be created\n";
    }
    
    // Check recent manpower entries
    echo "\n=== RECENT MANPOWER ENTRIES ===\n";
    $stmt = $pdo->query("
        SELECT me.id, me.entry_date, me.total_personnel, me.approval_status,
               p.project_name, s.shift_name, 
               supervisor.username as supervisor_username,
               supervisor.full_name as supervisor_name,
               manager.username as manager_username,
               manager.full_name as manager_name
        FROM manpower_entries me
        JOIN users supervisor ON me.supervisor_id = supervisor.id
        JOIN projects p ON me.project_id = p.id
        JOIN shifts s ON me.shift_id = s.id
        LEFT JOIN users manager ON supervisor.manager_id = manager.id
        ORDER BY me.created_at DESC
        LIMIT 10
    ");
    
    $entries = $stmt->fetchAll();
    
    if (empty($entries)) {
        echo "No manpower entries found\n";
    } else {
        foreach ($entries as $entry) {
            echo sprintf("Entry ID: %d | %s | %s | %s (%d personnel) | Status: %s | Supervisor: %s | Manager: %s\n",
                $entry['id'],
                $entry['entry_date'],
                $entry['project_name'],
                $entry['shift_name'],
                $entry['total_personnel'],
                $entry['approval_status'],
                $entry['supervisor_username'],
                $entry['manager_username'] ?? 'None'
            );
        }
    }
    
    // Test filtering function
    echo "\n=== TESTING FILTERING FUNCTION ===\n";
    
    // Simulate being manager2
    if (isset($manager2)) {
        $_SESSION['user_id'] = $manager2['id'];
        $_SESSION['role'] = 'manager';
        
        echo "Simulating manager2 login...\n";
        
        // Get entries that manager2 should see
        $manager_entries = [];
        try {
            // This will use the filtering logic we implemented
            require_once 'includes/functions.php';
            $manager_entries = getManpowerEntries(['status' => 'pending']);
            
            echo "Manager2 can see " . count($manager_entries) . " pending entries:\n";
            foreach ($manager_entries as $entry) {
                echo "- Entry {$entry['id']}: {$entry['project_name']} by {$entry['supervisor_name']}\n";
            }
        } catch (Exception $e) {
            echo "Error testing filter: " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n=== RECOMMENDATIONS ===\n";
    
    if (!in_array('manager_id', $columns)) {
        echo "1. ❗ URGENT: Apply database schema changes from config/add_hierarchy_schema.sql\n";
    }
    
    if (!$supervisor2 || !$manager2) {
        echo "2. 🔧 Create sample users by running setup_hierarchy_sample.php\n";
    }
    
    if ($supervisor2 && $manager2 && $supervisor2['manager_id'] != $manager2['id']) {
        echo "3. 🔗 Fix hierarchy: supervisor2 should report to manager2\n";
        echo "   SQL: UPDATE users SET manager_id = {$manager2['id']} WHERE username = 'supervisor2';\n";
    }
    
    echo "\n=== QUICK FIXES ===\n";
    echo "Visit: /manpower/frontend/manage_hierarchy.php (as admin) to set up hierarchy\n";
    echo "Or run SQL commands shown above\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

echo "</pre></body></html>";
?>
