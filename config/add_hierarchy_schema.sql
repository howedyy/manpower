-- Add Hierarchical Reporting System
-- Execute this after the main database_schema.sql and add_comments_attachments.sql

USE manpower_tracking;

-- Add manager_id field to users table to establish supervisor-manager relationship
ALTER TABLE users 
ADD COLUMN manager_id INT NULL AFTER assigned_project_id,
ADD FOREIGN KEY fk_users_manager (manager_id) REFERENCES users(id) ON DELETE SET NULL;

-- Add index for better performance
CREATE INDEX idx_users_manager ON users(manager_id);

-- Update the users table structure:
-- - Supervisors: assigned_project_id (their project), manager_id (their manager)  
-- - Managers: assigned_project_id (can be NULL for multiple projects), manager_id (should be director's user_id or NULL)
-- - Director: assigned_project_id (NULL), manager_id (NULL)
-- - Admin: assigned_project_id (NULL), manager_id (NULL)

-- Create a view to show the hierarchy clearly
CREATE OR REPLACE VIEW v_user_hierarchy AS
SELECT 
    u.id,
    u.username,
    u.full_name,
    u.role,
    u.assigned_project_id,
    p.project_name as assigned_project_name,
    u.manager_id,
    m.full_name as manager_name,
    m.role as manager_role,
    u.is_active
FROM users u
LEFT JOIN projects p ON u.assigned_project_id = p.id
LEFT JOIN users m ON u.manager_id = m.id
WHERE u.is_active = TRUE
ORDER BY u.role, u.full_name;

-- Create a view for manpower entries with hierarchy information
CREATE OR REPLACE VIEW v_manpower_with_hierarchy AS
SELECT 
    me.*,
    p.project_name,
    p.project_code,
    s.shift_name,
    supervisor.full_name as supervisor_name,
    supervisor.manager_id as supervisor_manager_id,
    manager.full_name as supervisor_manager_name,
    manager.role as supervisor_manager_role
FROM manpower_entries me
JOIN projects p ON me.project_id = p.id
JOIN shifts s ON me.shift_id = s.id
JOIN users supervisor ON me.supervisor_id = supervisor.id
LEFT JOIN users manager ON supervisor.manager_id = manager.id;

-- Example of how to set up the hierarchy (run these manually as needed):

-- Step 1: Create director user (if not exists)
-- INSERT INTO users (username, email, password_hash, full_name, role, assigned_project_id, manager_id)
-- VALUES ('director', 'director@company.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'المدير العام', 'director', NULL, NULL);

-- Step 2: Create managers and assign them to report to director
-- INSERT INTO users (username, email, password_hash, full_name, role, assigned_project_id, manager_id)
-- VALUES 
-- ('manager1', 'manager1@company.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'مدير المشاريع الأول', 'manager', NULL, (SELECT id FROM users WHERE role='director' LIMIT 1)),
-- ('manager2', 'manager2@company.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'مدير المشاريع الثاني', 'manager', NULL, (SELECT id FROM users WHERE role='director' LIMIT 1));

-- Step 3: Update existing supervisors to assign them to managers
-- UPDATE users SET manager_id = (SELECT id FROM users WHERE role='manager' LIMIT 1) WHERE role='supervisor' AND assigned_project_id IN (1,2,3,4);
-- UPDATE users SET manager_id = (SELECT id FROM users WHERE role='manager' LIMIT 1 OFFSET 1) WHERE role='supervisor' AND assigned_project_id IN (5,6,7,8);

-- Create a function to get manager's supervised supervisors
DELIMITER //
CREATE OR REPLACE FUNCTION get_manager_supervisors(manager_user_id INT)
RETURNS TEXT
READS SQL DATA
DETERMINISTIC
BEGIN
    DECLARE supervisor_list TEXT DEFAULT '';
    SELECT GROUP_CONCAT(id) INTO supervisor_list 
    FROM users 
    WHERE manager_id = manager_user_id AND role = 'supervisor' AND is_active = TRUE;
    RETURN IFNULL(supervisor_list, '');
END//
DELIMITER ;

-- Create a function to check if a user can access an entry
DELIMITER //
CREATE OR REPLACE FUNCTION can_user_access_entry(user_id INT, entry_supervisor_id INT, user_role VARCHAR(20))
RETURNS BOOLEAN
READS SQL DATA
DETERMINISTIC
BEGIN
    DECLARE can_access BOOLEAN DEFAULT FALSE;
    DECLARE supervisor_manager_id INT;
    
    -- Admin can access everything
    IF user_role = 'admin' THEN
        RETURN TRUE;
    END IF;
    
    -- Supervisor can only access their own entries
    IF user_role = 'supervisor' THEN
        RETURN user_id = entry_supervisor_id;
    END IF;
    
    -- Manager can access entries from supervisors under them
    IF user_role = 'manager' THEN
        SELECT manager_id INTO supervisor_manager_id 
        FROM users 
        WHERE id = entry_supervisor_id;
        RETURN user_id = supervisor_manager_id;
    END IF;
    
    -- Director can access approved entries from all managers
    IF user_role = 'director' THEN
        SELECT manager_id INTO supervisor_manager_id 
        FROM users 
        WHERE id = entry_supervisor_id;
        -- Check if the supervisor's manager reports to this director
        RETURN EXISTS (
            SELECT 1 FROM users 
            WHERE id = supervisor_manager_id 
            AND role = 'manager' 
            AND (manager_id = user_id OR manager_id IS NULL)
        );
    END IF;
    
    RETURN FALSE;
END//
DELIMITER ;

-- Add some helpful comments to the users table columns for clarity
ALTER TABLE users MODIFY COLUMN assigned_project_id INT NULL COMMENT 'Project assigned to supervisor, can be NULL for managers/directors';
ALTER TABLE users MODIFY COLUMN manager_id INT NULL COMMENT 'Manager this user reports to - NULL for top-level users';

