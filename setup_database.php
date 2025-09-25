<?php
// Automated Database Setup for Manpower System
echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Manpower System Database Setup</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 10px; }
        h2 { color: #34495e; background: #ecf0f1; padding: 10px; border-radius: 5px; }
        .pass { color: #27ae60; font-weight: bold; }
        .fail { color: #e74c3c; font-weight: bold; }
        .warning { color: #f39c12; font-weight: bold; }
        .info { color: #3498db; font-weight: bold; }
        .code { background: #2c3e50; color: #ecf0f1; padding: 15px; margin: 10px 0; border-radius: 5px; font-family: monospace; }
        .section { margin: 20px 0; padding: 15px; border-left: 4px solid #3498db; background: #f8f9fa; }
        .button { display: inline-block; background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 5px; }
        .credentials { background: #d5f4e6; border: 1px solid #28a745; border-radius: 8px; padding: 15px; margin: 20px 0; }
    </style>
</head>
<body>
<div class='container'>";

echo "<h1>🔧 Automated Database Setup</h1>";
echo "<p style='color: #666;'>This script will create and configure your manpower tracking database</p>";

// Enable error display
error_reporting(E_ALL);
ini_set('display_errors', 1);

$setup_success = true;
$steps_completed = 0;
$total_steps = 6;

echo "<h2>Step 1: MySQL Connection Test</h2>";
try {
    $dsn = "mysql:host=localhost;charset=utf8mb4";
    $pdo = new PDO($dsn, 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div class='pass'>✅ Connected to MySQL successfully</div>";
    $steps_completed++;
} catch (Exception $e) {
    echo "<div class='fail'>❌ MySQL connection failed: " . $e->getMessage() . "</div>";
    echo "<div class='fail'>🚫 Please start XAMPP MySQL service first!</div>";
    $setup_success = false;
}

if ($setup_success) {
    echo "<h2>Step 2: Create Database</h2>";
    try {
        $pdo->exec("CREATE DATABASE IF NOT EXISTS manpower_tracking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "<div class='pass'>✅ Database 'manpower_tracking' created/verified</div>";
        $steps_completed++;
    } catch (Exception $e) {
        echo "<div class='fail'>❌ Failed to create database: " . $e->getMessage() . "</div>";
        $setup_success = false;
    }
}

if ($setup_success) {
    echo "<h2>Step 3: Select Database</h2>";
    try {
        $pdo->exec("USE manpower_tracking");
        echo "<div class='pass'>✅ Using manpower_tracking database</div>";
        $steps_completed++;
    } catch (Exception $e) {
        echo "<div class='fail'>❌ Failed to select database: " . $e->getMessage() . "</div>";
        $setup_success = false;
    }
}

if ($setup_success) {
    echo "<h2>Step 4: Create Tables & Structure</h2>";
    
    // Create tables with proper structure
    $tables = [
        'users' => "
            CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) UNIQUE NOT NULL,
                email VARCHAR(100) UNIQUE NOT NULL,
                password_hash VARCHAR(255) NOT NULL,
                full_name VARCHAR(100) NOT NULL,
                role ENUM('supervisor', 'manager', 'director', 'admin') NOT NULL,
                assigned_project_id INT NULL,
                manager_id INT NULL,
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                last_login TIMESTAMP NULL,
                created_by INT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ",
        
        'projects' => "
            CREATE TABLE IF NOT EXISTS projects (
                id INT AUTO_INCREMENT PRIMARY KEY,
                project_name VARCHAR(100) NOT NULL,
                project_code VARCHAR(20) UNIQUE NOT NULL,
                description TEXT,
                location VARCHAR(255),
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ",
        
        'shifts' => "
            CREATE TABLE IF NOT EXISTS shifts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                shift_name VARCHAR(50) NOT NULL,
                start_time TIME NOT NULL,
                end_time TIME NOT NULL,
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ",
        
        'manpower_entries' => "
            CREATE TABLE IF NOT EXISTS manpower_entries (
                id INT AUTO_INCREMENT PRIMARY KEY,
                project_id INT NOT NULL,
                shift_id INT NOT NULL,
                supervisor_id INT NOT NULL,
                entry_date DATE NOT NULL,
                total_personnel INT NOT NULL,
                personnel_names TEXT,
                supervisor_notes TEXT,
                manager_comments TEXT,
                approval_status ENUM('pending', 'approved', 'rejected', 'needs_revision') DEFAULT 'pending',
                approved_by INT NULL,
                approved_at TIMESTAMP NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                UNIQUE KEY unique_project_shift_date (project_id, shift_id, entry_date)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ",
        
        'activity_logs' => "
            CREATE TABLE IF NOT EXISTS activity_logs (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                action VARCHAR(100) NOT NULL,
                table_name VARCHAR(50),
                record_id INT,
                old_values JSON,
                new_values JSON,
                ip_address VARCHAR(45),
                user_agent TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        "
    ];
    
    $created_tables = 0;
    foreach ($tables as $table_name => $sql) {
        try {
            $pdo->exec($sql);
            echo "<div class='pass'>✅ Created table: {$table_name}</div>";
            $created_tables++;
        } catch (Exception $e) {
            echo "<div class='fail'>❌ Error creating table {$table_name}: " . $e->getMessage() . "</div>";
            $setup_success = false;
        }
    }
    
    if ($created_tables == count($tables)) {
        echo "<div class='pass'>✅ All {$created_tables} tables created successfully</div>";
        $steps_completed++;
    }
}

if ($setup_success) {
    echo "<h2>Step 5: Insert Default Data</h2>";
    
    try {
        // Insert shifts
        $pdo->exec("
            INSERT IGNORE INTO shifts (shift_name, start_time, end_time) VALUES
            ('الورقة الصباحية', '06:00:00', '14:00:00'),
            ('الورقة المسائية', '14:00:00', '22:00:00'),
            ('الورقة الليلية', '22:00:00', '06:00:00')
        ");
        echo "<div class='pass'>✅ Inserted work shifts</div>";
        
        // Insert projects
        $pdo->exec("
            INSERT IGNORE INTO projects (project_name, project_code, description, location) VALUES
            ('مشروع أمن المدخل الرئيسي', 'SEC-001', 'تأمين المدخل الرئيسي للمنشأة', 'المدخل الرئيسي'),
            ('مشروع أمن المباني الإدارية', 'SEC-002', 'تأمين المباني الإدارية', 'المباني الإدارية'),
            ('مشروع أمن المستودعات', 'SEC-003', 'تأمين منطقة المستودعات', 'منطقة المستودعات'),
            ('مشروع أمن موقف السيارات', 'SEC-004', 'تأمين موقف السيارات', 'موقف السيارات'),
            ('مشروع أمن المنطقة الصناعية', 'SEC-005', 'تأمين المنطقة الصناعية', 'المنطقة الصناعية'),
            ('مشروع أمن المختبرات', 'SEC-006', 'تأمين مباني المختبرات', 'مباني المختبرات'),
            ('مشروع الدوريات الخارجية', 'SEC-007', 'دوريات أمنية خارجية', 'المحيط الخارجي'),
            ('مشروع أمن منطقة الطوارئ', 'SEC-008', 'تأمين منطقة الطوارئ', 'منطقة الطوارئ')
        ");
        echo "<div class='pass'>✅ Inserted 8 security projects</div>";
        
        // Check if admin user exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = 'admin'");
        $stmt->execute();
        $admin_exists = $stmt->fetchColumn() > 0;
        
        if (!$admin_exists) {
            // Insert admin user (password: admin123)
            $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
            $pdo->prepare("
                INSERT INTO users (username, email, password_hash, full_name, role, is_active) 
                VALUES ('admin', 'admin@company.com', ?, 'مدير النظام', 'admin', TRUE)
            ")->execute([$admin_password]);
            echo "<div class='pass'>✅ Created admin user</div>";
        } else {
            echo "<div class='info'>ℹ️ Admin user already exists</div>";
        }
        
        $steps_completed++;
        
    } catch (Exception $e) {
        echo "<div class='fail'>❌ Error inserting data: " . $e->getMessage() . "</div>";
        $setup_success = false;
    }
}

if ($setup_success) {
    echo "<h2>Step 6: Final Verification</h2>";
    
    try {
        // Count records
        $tables_check = ['users', 'projects', 'shifts'];
        foreach ($tables_check as $table) {
            $stmt = $pdo->query("SELECT COUNT(*) FROM {$table}");
            $count = $stmt->fetchColumn();
            echo "<div class='pass'>✅ Table '{$table}': {$count} records</div>";
        }
        
        echo "<div class='pass'>✅ Database setup completed successfully!</div>";
        $steps_completed++;
        
    } catch (Exception $e) {
        echo "<div class='fail'>❌ Verification error: " . $e->getMessage() . "</div>";
    }
}

echo "<h2>📊 Setup Summary</h2>";
echo "<div class='section'>";
echo "<p><strong>Steps Completed:</strong> {$steps_completed} / {$total_steps}</p>";

if ($setup_success && $steps_completed == $total_steps) {
    echo "<div class='credentials'>";
    echo "<h3>🎉 Setup Successful!</h3>";
    echo "<p>Your manpower tracking system database is ready!</p>";
    
    echo "<h4>🔑 Default Login Credentials</h4>";
    echo "<div class='code'>";
    echo "<strong>Username:</strong> admin<br>";
    echo "<strong>Password:</strong> admin123<br>";
    echo "<strong>Role:</strong> System Administrator";
    echo "</div>";
    
    echo "<h4>📊 What Was Created</h4>";
    echo "<ul>";
    echo "<li>✅ Database: manpower_tracking</li>";
    echo "<li>✅ 5 Core tables (users, projects, shifts, manpower_entries, activity_logs)</li>";
    echo "<li>✅ 8 Security projects (SEC-001 to SEC-008)</li>";
    echo "<li>✅ 3 Work shifts (Morning, Evening, Night)</li>";
    echo "<li>✅ 1 Admin user account</li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<h4>🚀 Next Steps</h4>";
    echo "<a href='login.php' class='button' target='_blank'>🔐 Go to Login Page</a>";
    echo "<a href='comprehensive_diagnostic.php' class='button' target='_blank'>🔍 Run Full Diagnostic</a>";
    
} else {
    echo "<div class='section' style='background: #ffebee; border-left-color: #f44336;'>";
    echo "<h3>❌ Setup Incomplete</h3>";
    echo "<p>The database setup could not be completed. Please:</p>";
    echo "<ol>";
    echo "<li>Make sure XAMPP MySQL service is running</li>";
    echo "<li>Check that you have proper MySQL permissions</li>";
    echo "<li>Try running the setup again</li>";
    echo "<li>Contact technical support if issues persist</li>";
    echo "</ol>";
    echo "</div>";
}

echo "</div>";
echo "</div></body></html>";
?>
