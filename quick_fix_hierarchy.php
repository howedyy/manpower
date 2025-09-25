<?php
/**
 * Quick Fix Script for Hierarchy Issues
 * This will ensure supervisor2 reports to manager2
 */

require_once 'config/database.php';

echo "<html><body>";
echo "<h2>Quick Hierarchy Fix</h2>";
echo "<pre>";

try {
    $pdo = getDBConnection();
    
    // Step 1: Check if manager_id column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'manager_id'");
    $column_exists = $stmt->fetch();
    
    if (!$column_exists) {
        echo "Adding manager_id column to users table...\n";
        $pdo->exec("ALTER TABLE users ADD COLUMN manager_id INT NULL AFTER assigned_project_id");
        $pdo->exec("ALTER TABLE users ADD FOREIGN KEY fk_users_manager (manager_id) REFERENCES users(id) ON DELETE SET NULL");
        $pdo->exec("CREATE INDEX idx_users_manager ON users(manager_id)");
        echo "✅ Database schema updated!\n";
    } else {
        echo "✅ Database schema already up to date\n";
    }
    
    // Step 2: Ensure director exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE role = 'director' AND username = 'director'");
    $stmt->execute();
    $director = $stmt->fetch();
    
    if (!$director) {
        echo "Creating director...\n";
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
        echo "✅ Created director (ID: $director_id)\n";
    } else {
        $director_id = $director['id'];
        echo "✅ Director exists (ID: $director_id)\n";
    }
    
    // Step 3: Ensure manager2 exists and reports to director
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = 'manager2' AND role = 'manager'");
    $stmt->execute();
    $manager2 = $stmt->fetch();
    
    if (!$manager2) {
        echo "Creating manager2...\n";
        $stmt = $pdo->prepare("
            INSERT INTO users (username, email, password_hash, full_name, role, assigned_project_id, manager_id, is_active)
            VALUES (?, ?, ?, ?, 'manager', NULL, ?, TRUE)
        ");
        $stmt->execute([
            'manager2',
            'manager2@company.com',
            password_hash('manager123', PASSWORD_DEFAULT),
            'مدير الأمن الثاني - محمد سالم',
            $director_id
        ]);
        $manager2_id = $pdo->lastInsertId();
        echo "✅ Created manager2 (ID: $manager2_id)\n";
    } else {
        $manager2_id = $manager2['id'];
        // Update manager2 to report to director
        $stmt = $pdo->prepare("UPDATE users SET manager_id = ? WHERE id = ?");
        $stmt->execute([$director_id, $manager2_id]);
        echo "✅ Manager2 exists and updated to report to director (ID: $manager2_id)\n";
    }
    
    // Step 4: Ensure supervisor2 exists and reports to manager2
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = 'supervisor2' AND role = 'supervisor'");
    $stmt->execute();
    $supervisor2 = $stmt->fetch();
    
    if (!$supervisor2) {
        echo "Creating supervisor2...\n";
        $stmt = $pdo->prepare("
            INSERT INTO users (username, email, password_hash, full_name, role, assigned_project_id, manager_id, is_active)
            VALUES (?, ?, ?, ?, 'supervisor', ?, ?, TRUE)
        ");
        $stmt->execute([
            'supervisor2',
            'supervisor2@company.com',
            password_hash('supervisor123', PASSWORD_DEFAULT),
            'مشرف الأمن - علي سعد',
            2, // Project ID 2
            $manager2_id
        ]);
        $supervisor2_id = $pdo->lastInsertId();
        echo "✅ Created supervisor2 (ID: $supervisor2_id, Project: 2, Manager: $manager2_id)\n";
    } else {
        $supervisor2_id = $supervisor2['id'];
        // Update supervisor2 to report to manager2 and be assigned to project 2
        $stmt = $pdo->prepare("UPDATE users SET assigned_project_id = 2, manager_id = ? WHERE id = ?");
        $stmt->execute([$manager2_id, $supervisor2_id]);
        echo "✅ Supervisor2 exists and updated (ID: $supervisor2_id, Project: 2, Manager: $manager2_id)\n";
    }
    
    // Step 5: Show final hierarchy
    echo "\n=== FINAL HIERARCHY ===\n";
    $stmt = $pdo->query("
        SELECT u.username, u.full_name, u.role, 
               p.project_name, p.project_code,
               m.full_name as manager_name
        FROM users u
        LEFT JOIN projects p ON u.assigned_project_id = p.id
        LEFT JOIN users m ON u.manager_id = m.id
        WHERE u.username IN ('director', 'manager2', 'supervisor2') AND u.is_active = TRUE
        ORDER BY FIELD(u.role, 'director', 'manager', 'supervisor')
    ");
    
    $hierarchy = $stmt->fetchAll();
    
    foreach ($hierarchy as $user) {
        $project = $user['project_name'] ? " [Project: {$user['project_name']}]" : '';
        $manager = $user['manager_name'] ? " → Reports to: {$user['manager_name']}" : ' → Top Level';
        echo "• {$user['full_name']} ({$user['role']})$project$manager\n";
    }
    
    echo "\n✅ HIERARCHY FIX COMPLETE!\n\n";
    echo "Login Credentials:\n";
    echo "• Director: director / director123\n";
    echo "• Manager2: manager2 / manager123\n";
    echo "• Supervisor2: supervisor2 / supervisor123\n\n";
    
    echo "Now when supervisor2 submits a form for project 2, it WILL show for manager2!\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}

echo "</pre></body></html>";
?>
