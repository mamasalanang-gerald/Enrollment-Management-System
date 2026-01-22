-- Full Database Schema for dbenrollment
-- Run this SQL to recreate all tables

SET FOREIGN_KEY_CHECKS=0;

-- Drop orphaned tables first (to clear error #1932)
DROP TABLE IF EXISTS tblcourse_prerequisites;
DROP TABLE IF EXISTS tblenrollments;
DROP TABLE IF EXISTS tblsections;
DROP TABLE IF EXISTS tblstudents;
DROP TABLE IF EXISTS tblcourses;
DROP TABLE IF EXISTS tblinstructors;
DROP TABLE IF EXISTS tblprograms;
DROP TABLE IF EXISTS tbldepartments;
DROP TABLE IF EXISTS tblrooms;
DROP TABLE IF EXISTS tblterms;

-- =====================================================
-- CORE TABLES
-- =====================================================

-- Departments table
CREATE TABLE tbldepartments (
    dept_id INT AUTO_INCREMENT PRIMARY KEY,
    dept_code VARCHAR(20) NOT NULL,
    dept_name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Programs table
CREATE TABLE tblprograms (
    program_id INT AUTO_INCREMENT PRIMARY KEY,
    program_code VARCHAR(20) NOT NULL,
    program_name VARCHAR(100) NOT NULL,
    dept_id INT,
    FOREIGN KEY (dept_id) REFERENCES tbldepartments(dept_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Courses table
CREATE TABLE tblcourses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL,
    course_title VARCHAR(100) NOT NULL,
    units INT,
    lecture_hours INT,
    lab_hours INT,
    dept_id INT,
    FOREIGN KEY (dept_id) REFERENCES tbldepartments(dept_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Course Prerequisites table
CREATE TABLE tblcourse_prerequisites (
    course_id INT NOT NULL,
    prereq_course_id INT NOT NULL,
    PRIMARY KEY (course_id, prereq_course_id),
    FOREIGN KEY (course_id) REFERENCES tblcourses(course_id) ON DELETE CASCADE,
    FOREIGN KEY (prereq_course_id) REFERENCES tblcourses(course_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Instructors table
CREATE TABLE tblinstructors (
    instructor_id INT AUTO_INCREMENT PRIMARY KEY,
    last_name VARCHAR(50) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    email VARCHAR(100),
    dept_id INT,
    FOREIGN KEY (dept_id) REFERENCES tbldepartments(dept_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Rooms table
CREATE TABLE tblrooms (
    room_id INT AUTO_INCREMENT PRIMARY KEY,
    room_code VARCHAR(20) NOT NULL,
    building VARCHAR(50),
    capacity INT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Terms table
CREATE TABLE tblterms (
    term_id INT AUTO_INCREMENT PRIMARY KEY,
    term_code VARCHAR(20) NOT NULL,
    start_date DATE,
    end_date DATE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Students table
CREATE TABLE tblstudents (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    student_no VARCHAR(20) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    email VARCHAR(100),
    gender ENUM('Male', 'Female'),
    birthdate DATE,
    year_level INT,
    program_id INT,
    FOREIGN KEY (program_id) REFERENCES tblprograms(program_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sections table
CREATE TABLE tblsections (
    section_id INT AUTO_INCREMENT PRIMARY KEY,
    section_code VARCHAR(20) NOT NULL,
    course_id INT,
    term_id INT,
    instructor_id INT,
    day_pattern VARCHAR(20),
    start_time TIME,
    end_time TIME,
    room_id INT,
    max_capacity INT,
    FOREIGN KEY (course_id) REFERENCES tblcourses(course_id) ON DELETE SET NULL,
    FOREIGN KEY (term_id) REFERENCES tblterms(term_id) ON DELETE SET NULL,
    FOREIGN KEY (instructor_id) REFERENCES tblinstructors(instructor_id) ON DELETE SET NULL,
    FOREIGN KEY (room_id) REFERENCES tblrooms(room_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Enrollments table
CREATE TABLE tblenrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    section_id INT,
    date_enrolled DATE,
    status ENUM('Enrolled', 'Dropped', 'Completed') DEFAULT 'Enrolled',
    letter_grade VARCHAR(5),
    FOREIGN KEY (student_id) REFERENCES tblstudents(student_id) ON DELETE CASCADE,
    FOREIGN KEY (section_id) REFERENCES tblsections(section_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- SYSTEM TABLES (Users, Audit, Backups)
-- =====================================================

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
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Backups tracking table
CREATE TABLE IF NOT EXISTS tblbackups (
    backup_id INT AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    file_size BIGINT,
    tables_included TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Role permissions table for customizable RBAC
CREATE TABLE IF NOT EXISTS tblrole_permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role VARCHAR(50) NOT NULL,
    permission VARCHAR(100) NOT NULL,
    granted TINYINT(1) NOT NULL DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY role_permission (role, permission)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS=1;

-- =====================================================
-- DEFAULT DATA
-- =====================================================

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
VALUES ('student', '$2y$10$.4Ph9MQwBCZiSSxNMgf4LOKYyQHBfPjSGdMs8k9aiTzcj1Qr2c5eO', 'Sample Student', 'student@school.edu', 'student')
ON DUPLICATE KEY UPDATE username=username;

-- Sample data for testing (optional)
INSERT INTO tbldepartments (dept_code, dept_name) VALUES 
('CS', 'Computer Science'),
('MATH', 'Mathematics'),
('ENG', 'Engineering');

INSERT INTO tblprograms (program_code, program_name, dept_id) VALUES
('BSCS', 'Bachelor of Science in Computer Science', 1),
('BSIT', 'Bachelor of Science in Information Technology', 1),
('BSMATH', 'Bachelor of Science in Mathematics', 2);

INSERT INTO tblterms (term_code, start_date, end_date) VALUES 
('2025-1', '2025-01-06', '2025-05-15'),
('2025-2', '2025-08-18', '2025-12-12');

INSERT INTO tblrooms (room_code, building, capacity) VALUES 
('R101', 'Main Building', 40),
('R102', 'Main Building', 35),
('LAB1', 'Science Building', 30);

-- Sample student record linked to 'student' user (student_no matches username)
INSERT INTO tblstudents (student_no, last_name, first_name, email, gender, birthdate, year_level, program_id) VALUES
('student', 'Student', 'Sample', 'student@school.edu', 'Male', '2000-05-15', 2, 1);

-- Sample courses
INSERT INTO tblcourses (course_code, course_title, units, lecture_hours, lab_hours, dept_id) VALUES
('CS101', 'Introduction to Programming', 3, 2, 3, 1),
('CS102', 'Data Structures', 3, 3, 0, 1),
('CS201', 'Database Systems', 3, 2, 3, 1),
('MATH101', 'College Algebra', 3, 3, 0, 2),
('MATH102', 'Calculus I', 3, 3, 0, 2),
('ENG101', 'English Communication', 3, 3, 0, 3);

-- Sample instructors
INSERT INTO tblinstructors (last_name, first_name, email, dept_id) VALUES
('Member', 'Faculty', 'faculty@school.edu', 1),
('Smith', 'John', 'jsmith@school.edu', 1),
('Johnson', 'Mary', 'mjohnson@school.edu', 1),
('Williams', 'Robert', 'rwilliams@school.edu', 2);

-- Sample sections (assign some to the faculty user's instructor record)
INSERT INTO tblsections (section_code, course_id, term_id, instructor_id, day_pattern, start_time, end_time, room_id, max_capacity) VALUES
('A', 1, 1, 1, 'MWF', '08:00:00', '09:00:00', 1, 40),
('B', 1, 1, 2, 'TTH', '10:00:00', '11:30:00', 2, 35),
('A', 2, 1, 1, 'MWF', '09:00:00', '10:00:00', 1, 40),
('A', 3, 1, 1, 'TTH', '13:00:00', '14:30:00', 3, 30),
('A', 4, 1, 4, 'MWF', '10:00:00', '11:00:00', 2, 35),
('A', 5, 1, 4, 'TTH', '08:00:00', '09:30:00', 1, 40),
('A', 6, 1, 3, 'MWF', '14:00:00', '15:00:00', 2, 35);

-- Sample prerequisites (CS102 requires CS101, CS201 requires CS102)
INSERT INTO tblcourse_prerequisites (course_id, prereq_course_id) VALUES
(2, 1),
(3, 2);
