-- Additional tables for comments and file attachments
-- Execute this after the main database_schema.sql

USE manpower_tracking;

-- Entry comments table for director and manager comments
CREATE TABLE IF NOT EXISTS entry_comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entry_id INT NOT NULL,
    user_id INT NOT NULL,
    comment_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (entry_id) REFERENCES manpower_entries(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
    
    INDEX idx_entry_comments_entry (entry_id),
    INDEX idx_entry_comments_user (user_id),
    INDEX idx_entry_comments_date (created_at)
);

-- Entry attachments table for file uploads (images, videos, documents)
CREATE TABLE IF NOT EXISTS entry_attachments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entry_id INT NOT NULL,
    uploaded_by INT NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_type ENUM('image', 'video', 'document', 'audio') NOT NULL,
    file_size INT NOT NULL,
    mime_type VARCHAR(100),
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (entry_id) REFERENCES manpower_entries(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE RESTRICT,
    
    INDEX idx_entry_attachments_entry (entry_id),
    INDEX idx_entry_attachments_user (uploaded_by),
    INDEX idx_entry_attachments_type (file_type),
    INDEX idx_entry_attachments_date (uploaded_at)
);

-- Update manpower_entries table to support additional comment fields
ALTER TABLE manpower_entries 
ADD COLUMN IF NOT EXISTS director_comments TEXT AFTER manager_comments;

-- Create uploads directory structure (to be created manually)
-- uploads/
-- ├── images/
-- ├── videos/
-- ├── documents/
-- └── temp/

-- Sample data for testing (optional)
-- INSERT INTO entry_comments (entry_id, user_id, comment_text) VALUES
-- (1, 1, 'هذا تعليق تجريبي من المدير العام على الإدخال الأول');

-- Grant necessary permissions for file uploads
-- Make sure PHP has write permissions to uploads directory

