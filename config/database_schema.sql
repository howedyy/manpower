-- Manpower Tracking System Database Schema
-- Security Department - 8 Projects Management
-- Created for MySQL Workbench

CREATE DATABASE IF NOT EXISTS manpower_tracking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE manpower_tracking;

-- Users table with role-based access control
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('supervisor', 'section_head', 'manager', 'director', 'sub_admin', 'admin') NOT NULL,
    assigned_project_id INT NULL, -- Only for supervisors
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    created_by INT NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Projects table (8 security projects)
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_name VARCHAR(100) NOT NULL,
    project_code VARCHAR(20) UNIQUE NOT NULL,
    description TEXT,
    location VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Shifts table (different time periods)
CREATE TABLE shifts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shift_name VARCHAR(50) NOT NULL, -- Morning, Evening, Night
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Manpower entries (main submission table)
CREATE TABLE manpower_entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    shift_id INT NOT NULL,
    supervisor_id INT NOT NULL,
    entry_date DATE NOT NULL,
    total_personnel INT NOT NULL,
    personnel_names TEXT, -- JSON format for names list
    supervisor_notes TEXT,
    manager_comments TEXT,
    approval_status ENUM('pending', 'approved', 'rejected', 'needs_revision') DEFAULT 'pending',
    approved_by INT NULL,
    approved_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE RESTRICT,
    FOREIGN KEY (shift_id) REFERENCES shifts(id) ON DELETE RESTRICT,
    FOREIGN KEY (supervisor_id) REFERENCES users(id) ON DELETE RESTRICT,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    
    UNIQUE KEY unique_project_shift_date (project_id, shift_id, entry_date)
);

-- Personnel details (individual entries for better tracking)
CREATE TABLE personnel_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    manpower_entry_id INT NOT NULL,
    personnel_name VARCHAR(100) NOT NULL,
    employee_id VARCHAR(50),
    position VARCHAR(50),
    attendance_status ENUM('present', 'absent', 'late') DEFAULT 'present',
    notes TEXT,
    
    FOREIGN KEY (manpower_entry_id) REFERENCES manpower_entries(id) ON DELETE CASCADE
);

-- Project requirements (for shortage calculations)
CREATE TABLE project_requirements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    shift_id INT NOT NULL,
    required_personnel INT NOT NULL,
    minimum_personnel INT NOT NULL,
    effective_date DATE NOT NULL,
    end_date DATE NULL,
    
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (shift_id) REFERENCES shifts(id) ON DELETE CASCADE
);

-- Activity logs for audit trail
CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50),
    record_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
);

-- Insert default shifts
INSERT INTO shifts (shift_name, start_time, end_time) VALUES
('الورقة الصباحية', '06:00:00', '14:00:00'),
('الورقة المسائية', '14:00:00', '22:00:00'),
('الورقة الليلية', '22:00:00', '06:00:00');

-- Insert default projects (8 security projects)
INSERT INTO projects (project_name, project_code, description, location) VALUES
('مشروع أمن المدخل الرئيسي', 'SEC-001', 'تأمين المدخل الرئيسي للمنشأة', 'المدخل الرئيسي'),
('مشروع أمن المباني الإدارية', 'SEC-002', 'تأمين المباني الإدارية', 'المباني الإدارية'),
('مشروع أمن المستودعات', 'SEC-003', 'تأمين منطقة المستودعات', 'منطقة المستودعات'),
('مشروع أمن موقف السيارات', 'SEC-004', 'تأمين موقف السيارات', 'موقف السيارات'),
('مشروع أمن المنطقة الصناعية', 'SEC-005', 'تأمين المنطقة الصناعية', 'المنطقة الصناعية'),
('مشروع أمن المختبرات', 'SEC-006', 'تأمين مباني المختبرات', 'مباني المختبرات'),
('مشروع الدوريات الخارجية', 'SEC-007', 'دوريات أمنية خارجية', 'المحيط الخارجي'),
('مشروع أمن منطقة الطوارئ', 'SEC-008', 'تأمين منطقة الطوارئ', 'منطقة الطوارئ');

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password_hash, full_name, role, is_active) VALUES
('admin', 'admin@company.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'مدير النظام', 'admin', TRUE);

-- Insert sample project requirements
INSERT INTO project_requirements (project_id, shift_id, required_personnel, minimum_personnel, effective_date) VALUES
(1, 1, 4, 3, '2025-01-01'), (1, 2, 4, 3, '2025-01-01'), (1, 3, 4, 3, '2025-01-01'),
(2, 1, 3, 2, '2025-01-01'), (2, 2, 3, 2, '2025-01-01'), (2, 3, 3, 2, '2025-01-01'),
(3, 1, 5, 4, '2025-01-01'), (3, 2, 5, 4, '2025-01-01'), (3, 3, 5, 4, '2025-01-01'),
(4, 1, 2, 1, '2025-01-01'), (4, 2, 2, 1, '2025-01-01'), (4, 3, 2, 1, '2025-01-01'),
(5, 1, 6, 5, '2025-01-01'), (5, 2, 6, 5, '2025-01-01'), (5, 3, 6, 5, '2025-01-01'),
(6, 1, 3, 2, '2025-01-01'), (6, 2, 3, 2, '2025-01-01'), (6, 3, 3, 2, '2025-01-01'),
(7, 1, 4, 3, '2025-01-01'), (7, 2, 4, 3, '2025-01-01'), (7, 3, 4, 3, '2025-01-01'),
(8, 1, 2, 1, '2025-01-01'), (8, 2, 2, 1, '2025-01-01'), (8, 3, 2, 1, '2025-01-01');

-- Create indexes for better performance
CREATE INDEX idx_manpower_project_date ON manpower_entries(project_id, entry_date);
CREATE INDEX idx_manpower_shift_date ON manpower_entries(shift_id, entry_date);
CREATE INDEX idx_manpower_status ON manpower_entries(approval_status);
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_activity_logs_user_date ON activity_logs(user_id, created_at);

-- Create views for common queries
CREATE VIEW v_dashboard_summary AS
SELECT 
    p.project_name,
    p.project_code,
    s.shift_name,
    DATE(me.entry_date) as entry_date,
    me.total_personnel,
    pr.required_personnel,
    (pr.required_personnel - me.total_personnel) as shortage,
    me.approval_status,
    u.full_name as supervisor_name
FROM manpower_entries me
JOIN projects p ON me.project_id = p.id
JOIN shifts s ON me.shift_id = s.id
JOIN users u ON me.supervisor_id = u.id
LEFT JOIN project_requirements pr ON (pr.project_id = me.project_id AND pr.shift_id = me.shift_id)
WHERE p.is_active = TRUE AND s.is_active = TRUE;

CREATE VIEW v_current_manpower AS
SELECT 
    p.project_name,
    p.project_code,
    SUM(CASE WHEN s.shift_name = 'الورقة الصباحية' THEN me.total_personnel ELSE 0 END) as morning_personnel,
    SUM(CASE WHEN s.shift_name = 'الورقة المسائية' THEN me.total_personnel ELSE 0 END) as evening_personnel,
    SUM(CASE WHEN s.shift_name = 'الورقة الليلية' THEN me.total_personnel ELSE 0 END) as night_personnel,
    SUM(me.total_personnel) as total_personnel
FROM manpower_entries me
JOIN projects p ON me.project_id = p.id
JOIN shifts s ON me.shift_id = s.id
WHERE me.entry_date = CURDATE() AND me.approval_status = 'approved'
GROUP BY p.id, p.project_name, p.project_code;
