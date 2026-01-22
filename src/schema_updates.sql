-- Schema updates for RBAC, Audit Logs, and Backup tracking
-- Run this SQL in your MySQL database

-- Users table for authentication
CREATE TABLE IF NOT EXISTS tblusers (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('super_admin', 'faculty', 'student') NOT NULL DEFAULT 'student',
    is_active TINYINT(1) DEFAULT 1,
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Audit logs table
CREATE TABLE IF NOT EXISTS tblaudit_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(50) NOT NULL,
    table_name VARCHAR(50),
    record_id INT,
    details TEXT,
    ip_address VARCHAR(45),
    user_agent VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES tblusers(user_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Backups tracking table
CREATE TABLE IF NOT EXISTS tblbackups (
    backup_id INT AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    file_size BIGINT,
    tables_included TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES tblusers(user_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default super admin user (password: admin123)
INSERT INTO tblusers (username, password_hash, full_name, email, role) 
VALUES ('admin', '$2y$10$FX8aE7jRMe.WnGmdJJGggO4MFyghpesoJwjiUoyk456vu80/Wl1Qu', 'System Administrator', 'admin@school.edu', 'super_admin')
ON DUPLICATE KEY UPDATE username=username;

-- Insert sample faculty user (password: faculty123)
INSERT INTO tblusers (username, password_hash, full_name, email, role) 
VALUES ('faculty', '$2y$10$cP.Lz788LyT9V0mgMOx6/uV1KLe5MYBVOGtnQNkWAIfCzKUr4DjNi', 'Faculty Member', 'faculty@school.edu', 'faculty')
ON DUPLICATE KEY UPDATE username=username;

-- Insert sample student user (password: student123)
INSERT INTO tblusers (username, password_hash, full_name, email, role) 
VALUES ('student', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sample Student', 'student@school.edu', 'student')
ON DUPLICATE KEY UPDATE username=username;

-- Add index for faster audit log queries
CREATE INDEX idx_audit_user ON tblaudit_logs(user_id);
CREATE INDEX idx_audit_action ON tblaudit_logs(action);
CREATE INDEX idx_audit_created ON tblaudit_logs(created_at);

-- Role permissions table for customizable RBAC
CREATE TABLE IF NOT EXISTS tblrole_permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role VARCHAR(50) NOT NULL,
    permission VARCHAR(100) NOT NULL,
    granted TINYINT(1) NOT NULL DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY role_permission (role, permission)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default permissions for Super Admin (all granted)
INSERT INTO tblrole_permissions (role, permission, granted) VALUES
('super_admin', 'manage_users', 1),
('super_admin', 'manage_permissions', 1),
('super_admin', 'backup_restore', 1),
('super_admin', 'system_maintenance', 1),
('super_admin', 'view_audit_logs', 1),
('super_admin', 'manage_departments', 1),
('super_admin', 'manage_programs', 1),
('super_admin', 'manage_courses', 1),
('super_admin', 'manage_prerequisites', 1),
('super_admin', 'manage_instructors', 1),
('super_admin', 'manage_students', 1),
('super_admin', 'manage_rooms', 1),
('super_admin', 'manage_terms', 1),
('super_admin', 'manage_sections', 1),
('super_admin', 'manage_enrollments', 1),
('super_admin', 'view_reports', 1),
('super_admin', 'export_data', 1)
ON DUPLICATE KEY UPDATE granted = VALUES(granted);

-- Insert default permissions for Faculty
INSERT INTO tblrole_permissions (role, permission, granted) VALUES
('faculty', 'manage_users', 0),
('faculty', 'manage_permissions', 0),
('faculty', 'backup_restore', 0),
('faculty', 'system_maintenance', 0),
('faculty', 'view_audit_logs', 0),
('faculty', 'manage_departments', 0),
('faculty', 'manage_programs', 0),
('faculty', 'manage_courses', 1),
('faculty', 'manage_prerequisites', 1),
('faculty', 'manage_instructors', 0),
('faculty', 'manage_students', 1),
('faculty', 'manage_rooms', 0),
('faculty', 'manage_terms', 0),
('faculty', 'manage_sections', 1),
('faculty', 'manage_enrollments', 1),
('faculty', 'view_reports', 1),
('faculty', 'export_data', 1)
ON DUPLICATE KEY UPDATE granted = VALUES(granted);

-- Insert default permissions for Student
INSERT INTO tblrole_permissions (role, permission, granted) VALUES
('student', 'manage_users', 0),
('student', 'manage_permissions', 0),
('student', 'backup_restore', 0),
('student', 'system_maintenance', 0),
('student', 'view_audit_logs', 0),
('student', 'manage_departments', 0),
('student', 'manage_programs', 0),
('student', 'manage_courses', 0),
('student', 'manage_prerequisites', 0),
('student', 'manage_instructors', 0),
('student', 'manage_students', 0),
('student', 'manage_rooms', 0),
('student', 'manage_terms', 0),
('student', 'manage_sections', 0),
('student', 'manage_enrollments', 0),
('student', 'view_reports', 0),
('student', 'export_data', 0)
ON DUPLICATE KEY UPDATE granted = VALUES(granted);
