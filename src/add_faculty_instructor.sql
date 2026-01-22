-- Link the 'faculty' user to an instructor record
-- The system matches by email: faculty username + @school.edu

-- Add instructor record for the faculty user
INSERT INTO tblinstructors (last_name, first_name, email, dept_id) 
VALUES ('Member', 'Faculty', 'faculty@school.edu', 
    (SELECT dept_id FROM tbldepartments WHERE dept_code = 'CS' LIMIT 1))
ON DUPLICATE KEY UPDATE email = 'faculty@school.edu';

-- Get the instructor_id we just created
SET @faculty_instructor_id = (SELECT instructor_id FROM tblinstructors WHERE email = 'faculty@school.edu' LIMIT 1);

-- Assign some sections to this instructor (update existing sections)
UPDATE tblsections SET instructor_id = @faculty_instructor_id 
WHERE section_id IN (SELECT section_id FROM (SELECT section_id FROM tblsections LIMIT 3) AS tmp);

SELECT 'Faculty instructor link created!' AS result;
SELECT CONCAT('Instructor ID: ', @faculty_instructor_id) AS info;
