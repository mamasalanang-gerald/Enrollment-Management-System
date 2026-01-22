-- Add sample student record linked to 'student' user account
-- Run this SQL to link the existing 'student' user to a student record

-- First, add a program if none exists
INSERT IGNORE INTO tblprograms (program_code, program_name, dept_id) VALUES
('BSCS', 'Bachelor of Science in Computer Science', (SELECT dept_id FROM tbldepartments WHERE dept_code = 'CS' LIMIT 1));

-- Add the student record (student_no matches the username 'student')
INSERT INTO tblstudents (student_no, last_name, first_name, email, gender, birthdate, year_level, program_id) 
VALUES ('student', 'Student', 'Sample', 'student@school.edu', 'Male', '2000-05-15', 2, 
    (SELECT program_id FROM tblprograms WHERE program_code = 'BSCS' LIMIT 1))
ON DUPLICATE KEY UPDATE last_name = 'Student';

-- Add sample courses if none exist
INSERT IGNORE INTO tblcourses (course_code, course_title, units, lecture_hours, lab_hours, dept_id) VALUES
('CS101', 'Introduction to Programming', 3, 2, 3, (SELECT dept_id FROM tbldepartments WHERE dept_code = 'CS' LIMIT 1)),
('CS102', 'Data Structures', 3, 3, 0, (SELECT dept_id FROM tbldepartments WHERE dept_code = 'CS' LIMIT 1)),
('CS201', 'Database Systems', 3, 2, 3, (SELECT dept_id FROM tbldepartments WHERE dept_code = 'CS' LIMIT 1)),
('MATH101', 'College Algebra', 3, 3, 0, (SELECT dept_id FROM tbldepartments WHERE dept_code = 'MATH' LIMIT 1)),
('ENG101', 'English Communication', 3, 3, 0, (SELECT dept_id FROM tbldepartments WHERE dept_code = 'ENG' LIMIT 1));

-- Add sample instructors if none exist
INSERT IGNORE INTO tblinstructors (last_name, first_name, email, dept_id) VALUES
('Smith', 'John', 'jsmith@school.edu', (SELECT dept_id FROM tbldepartments WHERE dept_code = 'CS' LIMIT 1)),
('Johnson', 'Mary', 'mjohnson@school.edu', (SELECT dept_id FROM tbldepartments WHERE dept_code = 'CS' LIMIT 1));

-- Add sample sections if none exist
INSERT IGNORE INTO tblsections (section_code, course_id, term_id, instructor_id, day_pattern, start_time, end_time, room_id, max_capacity) VALUES
('A', (SELECT course_id FROM tblcourses WHERE course_code = 'CS101' LIMIT 1), 
     (SELECT term_id FROM tblterms ORDER BY term_id DESC LIMIT 1),
     (SELECT instructor_id FROM tblinstructors WHERE last_name = 'Smith' LIMIT 1),
     'MWF', '08:00:00', '09:00:00', 
     (SELECT room_id FROM tblrooms LIMIT 1), 40),
('B', (SELECT course_id FROM tblcourses WHERE course_code = 'CS101' LIMIT 1), 
     (SELECT term_id FROM tblterms ORDER BY term_id DESC LIMIT 1),
     (SELECT instructor_id FROM tblinstructors WHERE last_name = 'Smith' LIMIT 1),
     'TTH', '10:00:00', '11:30:00', 
     (SELECT room_id FROM tblrooms LIMIT 1 OFFSET 1), 35),
('A', (SELECT course_id FROM tblcourses WHERE course_code = 'MATH101' LIMIT 1), 
     (SELECT term_id FROM tblterms ORDER BY term_id DESC LIMIT 1),
     (SELECT instructor_id FROM tblinstructors WHERE last_name = 'Johnson' LIMIT 1),
     'MWF', '10:00:00', '11:00:00', 
     (SELECT room_id FROM tblrooms LIMIT 1), 40),
('A', (SELECT course_id FROM tblcourses WHERE course_code = 'ENG101' LIMIT 1), 
     (SELECT term_id FROM tblterms ORDER BY term_id DESC LIMIT 1),
     (SELECT instructor_id FROM tblinstructors WHERE last_name = 'Johnson' LIMIT 1),
     'TTH', '13:00:00', '14:30:00', 
     (SELECT room_id FROM tblrooms LIMIT 1 OFFSET 1), 35);

SELECT 'Sample student data added successfully!' AS result;
