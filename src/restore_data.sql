-- Restore data script
-- This will clear existing data and insert new data
-- Matches your existing table schema

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET FOREIGN_KEY_CHECKS = 0;

-- Clear all existing data (in correct order due to foreign keys)
DELETE FROM tblenrollments;
DELETE FROM tblsections;
DELETE FROM tblcourse_prerequisites;
DELETE FROM tblstudents;
DELETE FROM tblinstructors;
DELETE FROM tblcourses;
DELETE FROM tblprograms;
DELETE FROM tblrooms;
DELETE FROM tblterms;
DELETE FROM tbldepartments;

-- Reset auto-increment values
ALTER TABLE tblenrollments AUTO_INCREMENT = 1;
ALTER TABLE tblsections AUTO_INCREMENT = 1;
ALTER TABLE tblstudents AUTO_INCREMENT = 1;
ALTER TABLE tblinstructors AUTO_INCREMENT = 1;
ALTER TABLE tblcourses AUTO_INCREMENT = 1;
ALTER TABLE tblprograms AUTO_INCREMENT = 1;
ALTER TABLE tblrooms AUTO_INCREMENT = 1;
ALTER TABLE tblterms AUTO_INCREMENT = 1;
ALTER TABLE tbldepartments AUTO_INCREMENT = 1;

SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------------
-- Insert data into tbldepartments
-- --------------------------------------------------------

INSERT INTO `tbldepartments` (`dept_id`, `dept_code`, `dept_name`) VALUES
(1, 'CE', 'College of Engineering'),
(2, 'CBA', 'College of Business Adminstration'),
(3, 'CCIS', 'College of Computer and Information Sciences'),
(5, 'COED', 'College of Education'),
(9, 'CSSH', 'College of Social Sciences and Humanities');

-- --------------------------------------------------------
-- Insert data into tblterms
-- --------------------------------------------------------
  
INSERT INTO `tblterms` (`term_id`, `term_code`, `start_date`, `end_date`) VALUES
(1, '1ST-2024-2025', '2024-08-05', '2024-12-15'),
(2, '2ND-2024-2025', '2025-01-06', '2025-05-30'),
(3, 'SUMMER-2024-2025', '2025-06-02', '2025-07-26'),
(4, '1ST-2025-2026', '2025-08-04', '2025-12-14'),
(5, '2ND-2025-2026', '2026-01-05', '2026-05-29'),
(6, 'SUMMER-2025-2026', '2026-06-01', '2026-07-25');

-- --------------------------------------------------------
-- Insert data into tblrooms
-- --------------------------------------------------------

INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES
(1, 'A201', 'Building A', 50),
(2, 'A202', 'Building A', 50),
(3, 'A203', 'Building A', 50),
(4, 'A204', 'Building A', 50),
(5, 'ABOITIZ', 'Building A', 50),
(6, 'DOST', 'Building A', 50),
(7, 'A301', 'Building A', 50),
(8, 'A302', 'Building A', 50),
(9, 'A303', 'Building A', 50),
(10, 'A304', 'Building A', 50),
(11, 'A305', 'Building A', 50),
(12, 'BAYER', 'Building A', 50),
(13, 'A401', 'Building A', 50),
(14, 'A402', 'Building A', 50),
(15, 'A403', 'Building A', 50),
(16, 'A404', 'Building A', 50),
(17, 'A405', 'Building A', 55),
(18, 'B101', 'Building B', 50),
(19, 'B102', 'Building B', 50),
(20, 'B103', 'Building B', 50),
(21, 'E101', 'Engineering Building', 50),
(22, 'E201', 'Engineering Building', 50),
(23, 'E202', 'Engineering Building', 50),
(24, 'E301', 'Engineering Building', 50),
(25, 'E302', 'Engineering Building', 50),
(26, 'E401', 'Engineering Building', 50),
(27, 'E402', 'Engineering Building', 50);

-- --------------------------------------------------------
-- Insert data into tblprograms
-- --------------------------------------------------------

INSERT INTO `tblprograms` (`program_id`, `program_code`, `program_name`, `dept_id`) VALUES
(1, 'BSECE', 'Bachelor of Science in Electronics Engineering', 1),
(2, 'BSME', 'Bachelor of Science in Mechanical Engineering', 1),
(3, 'BSA', 'Bachelor of Science in Accountancy', 2),
(4, 'BSBA-HRDM', 'Bachelor of Science in Business Administration major in Human Resource Development Management', 2),
(5, 'BSBA-MM', 'Bachelor of Science in Business Administration major in Marketing Management', 2),
(6, 'BSOA', 'Bachelor of Science in Office Administration', 2),
(7, 'BSENTREP', 'Bachelor of Science in Entrepreneurship', 2),
(8, 'DOMT', 'Diploma in Office Management Technology', 2),
(9, 'BSIT', 'Bachelor of Science in Information Technology', 3),
(10, 'DIT', 'Diploma in Information Technology', 3),
(11, 'BSAM', 'Bachelor of Science in Applied Mathematics', 5),
(12, 'BSED-ENG', 'Bachelor in Secondary Education major in English', 5),
(13, 'BSED-MATH', 'Bachelor in Secondary Education major in Mathematics', 5),
(14, 'BSPsych', 'Bachelor of Science in Psychology', 9);

-- --------------------------------------------------------
-- Insert data into tblcourses
-- --------------------------------------------------------

INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES
(1, 'GEED 032', 'Filipinolohiya at Pambansang Kaunlaran', 3, 3, 0, 3),
(2, 'GEED 005', 'Purposive Communication/Malayuning Komunikasyon', 3, 3, 0, 3),
(3, 'GEED 004', 'Mathematics in the Modern World', 3, 3, 0, 3),
(4, 'ACCO 014', 'Principles of Accounting', 3, 3, 0, 3),
(5, 'COMP 001', 'Introduction to Computing', 3, 2, 3, 3),
(6, 'COMP 002', 'Computer Programming 1', 3, 2, 3, 3),
(7, 'PATHFIT 1', 'Physical Activity Towards Health and Fitness 1', 2, 2, 0, 3),
(8, 'NSTP 001', 'National Service Training Program 1', 3, 3, 0, 3),
(9, 'COMP 003', 'Computer Programming 2', 3, 2, 3, 3),
(10, 'COMP 004', 'Discrete Structures 1', 3, 3, 0, 3),
(11, 'GEED 002', 'Readings in Philippine History', 3, 3, 0, 3),
(12, 'GEED 010', 'People and the Earths Ecosystems', 3, 3, 0, 3),
(13, 'GEED 020', 'Politics, Governance and Citizenship', 3, 3, 0, 3),
(14, 'GEED 033', 'Pagsasalin sa Kontekstong Filipino', 3, 3, 0, 3),
(15, 'NSTP 002', 'National Service Training Program 2', 3, 3, 0, 3),
(16, 'PATHFIT 2', 'Physical Activity Towards Health and Fitness 2', 2, 2, 0, 3),
(17, 'COMP 006', 'Data Structures and Algorithms', 3, 2, 3, 3),
(18, 'COMP 007', 'Operating Systems', 3, 2, 3, 3),
(19, 'COMP 008', 'Data Communications and Networking', 3, 2, 3, 3),
(20, 'GEED 001', 'Understanding the Self', 3, 3, 0, 3),
(21, 'GEED 028', 'Reading Visual Arts', 3, 3, 0, 3),
(22, 'INTE 201', 'Programming 3 (Structured Programming)', 3, 2, 3, 3),
(23, 'PATHFIT 3', 'Physical Activity Towards Health and Fitness 3', 2, 2, 0, 3),
(24, 'COMP 009', 'Object Oriented Programming', 3, 2, 3, 3),
(25, 'COMP 010', 'Information Management', 3, 2, 3, 3),
(26, 'COMP 012', 'Network Administration', 3, 2, 3, 3),
(27, 'COMP 013', 'Human Computer Interaction', 3, 3, 0, 3),
(28, 'COMP 014', 'Quantitative Methods with Modeling and Simulation', 3, 3, 0, 3),
(29, 'INTE 202', 'Integrative Programming and Technologies 1', 3, 2, 3, 3),
(30, 'PATHFIT 4', 'Physical Activity Towards Health and Fitness 4', 2, 2, 0, 3),
(31, 'COMP 015', 'Fundamentals of Research', 3, 3, 0, 3),
(32, 'COMP 016', 'Web Development', 3, 2, 3, 3),
(33, 'COMP 017', 'Multimedia', 3, 2, 3, 3),
(34, 'COMP 018', 'Database Administration', 3, 2, 3, 3),
(35, 'GEED 006', 'Art Appreciation', 3, 3, 0, 3),
(36, 'INTE 301', 'Systems Integration and Architecture 1', 3, 3, 0, 3),
(37, 'COMP 019', 'Applications Development and Emerging Technologies', 3, 2, 3, 3),
(38, 'GEED 003', 'The Contemporary World', 3, 3, 0, 3),
(39, 'GEED 008', 'Ethics', 3, 3, 0, 3),
(40, 'HRMA 001', 'Principles of Organization and Management', 3, 3, 0, 3),
(41, 'INTE 302', 'Information Assurance and Security 1', 3, 2, 3, 3),
(42, 'INTE 303', 'Capstone Project 1', 3, 2, 3, 3),
(43, 'GEED 037', 'Life and Works of Rizal', 3, 3, 0, 3),
(44, 'COMP 023', 'Social and Professional Issues in Computing', 3, 3, 0, 3),
(45, 'GEED 007', 'Science, Technology and Society', 3, 3, 0, 3),
(46, 'INTE 401', 'Information Assurance and Security 2', 3, 3, 0, 3),
(47, 'INTE 402', 'Capstone Project 2', 3, 3, 0, 3),
(48, 'INTE 403', 'Systems Administration and Maintenance', 3, 2, 3, 3),
(49, 'COMP 024', 'Technopreneurship', 3, 3, 0, 3),
(50, 'INTE 404', 'Practicum (500 Hours)', 6, 6, 0, 3);

INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES
(51, 'ITEC 101', 'Keyboarding and Documents Processing with Laboratory', 3, 2, 3, 3),
(52, 'ITEC 102', 'Basic Computer Hardware Servicing', 3, 2, 3, 3),
(53, 'ITEC 103', 'Hardware/Software Installation and Maintenance', 3, 2, 3, 3),
(54, 'ITEC 104', 'Basic Electronics', 2, 0, 6, 3),
(55, 'COMP 030', 'Business Intelligence', 3, 2, 3, 3),
(56, 'ITEC 201', 'Practicum 1 (300 hours)', 3, 1, 6, 3),
(57, 'COMP 025', 'Project Management', 3, 2, 3, 3),
(58, 'COMP 027', 'Mobile Application Development', 3, 2, 3, 3),
(59, 'INTE 351', 'Systems Analysis and Design', 3, 3, 0, 3),
(60, 'ITEC 301', 'Advance Programming', 3, 2, 3, 3),
(61, 'ITEC 302', 'Capstone', 3, 2, 3, 3),
(62, 'ITEC 303', 'Practicum 2 (300 hours)', 3, 1, 6, 3),
(63, 'ITEC 304', 'Seminar on Issues and Trends in IT', 2, 0, 6, 3);

-- --------------------------------------------------------
-- Insert data into tblinstructors
-- --------------------------------------------------------

INSERT INTO `tblinstructors` (`instructor_id`, `last_name`, `first_name`, `email`, `dept_id`) VALUES
(1, 'Almiranez', 'Gecilie', 'gecilie.almiranez@pup.edu.ph', 3),
(2, 'Villarosa', 'Steven', 'steven.villarosa@pup.edu.ph', 3),
(3, 'Tengco', 'Ronald Joy', 'ronald.tengco@pup.edu.ph', 3),
(4, 'Santos', 'John Dustin', 'john.santos@pup.edu.ph', 3),
(5, 'San Luis', 'Angelo Joshua', 'angelo.sanluis@pup.edu.ph', 3),
(6, 'Modesto', 'Lady Melinda Minette', 'lady.modesto@pup.edu.ph', 3),
(7, 'Minalagbag', 'Christian Jim', 'Minalagbag.Jim@pup.edu.ph', 3),
(8, 'Santos', 'Aren', 'santos.aren@pup.edu.ph', 3),
(9, 'Jocosol', 'Angelou', 'jocosol.angelou@pup.edu.ph', 2),
(10, 'Franco', 'Francis', 'franco.francis@pup.edu.ph', 3),
(11, 'Lingo', 'Orlando', 'lingo.orlando@pup.edu.ph', 3),
(12, 'Canlas', 'Bernadette', 'canlas.bernadette@pup.edu.ph', 5),
(13, 'Angeles', 'Nelson', 'angeles.nelson@pup.edu.ph', 3),
(14, 'Rabe', 'Yolanda', 'rabe.yolanda@pup.edu.ph', 3),
(15, 'Villacorta', 'Karl Kristian', 'villacorta.ker@pup.edu.ph', 5),
(16, 'Ortega', 'Israel', 'ortega.israel@pup.edu.ph', 5),
(17, 'Flogio', 'Katherine', 'flogio.kath@pup.edu.ph', 5),
(18, 'Bayot', 'Vicente', 'bayot.vicente@pup.edu.ph', 3);

-- --------------------------------------------------------
-- Insert data into tblstudents (matching your schema without middle_name, is_deleted)
-- --------------------------------------------------------

INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES
(1, '2023-00424-TG-0', 'Alejandro', 'Aleck Mcklaiyre', 'aleck.alejandro04@gmail.com', 'Female', '2004-09-03', 3, 10),
(2, '2023-00425-TG-0', 'Andaya', 'Gener Jr', 'generandaya4@gmail.com', 'Male', '2004-09-17', 3, 10),
(3, '2023-00426-TG-0', 'Arroyo', 'John Matthew', 'johnmatthewarroyo2@gmail.com', 'Male', '2005-01-01', 3, 10),
(4, '2023-00427-TG-0', 'Barcelos', 'Kevin Joseph', 'kevinbarcelos1@gmail.com', 'Male', '2005-02-18', 3, 10),
(5, '2023-00429-TG-0', 'Citron', 'Kathleen', 'kccitron@gmail.com', 'Female', '2005-06-08', 3, 10),
(6, '2023-00431-TG-0', 'Consultado', 'Kirby', 'kirbyconsultado@gmail.com', 'Male', '2005-09-10', 3, 10),
(7, '2023-00432-TG-0', 'De Leon', 'Jasmine Robelle', 'yaskyeria@gmail.com', 'Female', '2004-08-04', 3, 10),
(8, '2023-00433-TG-0', 'Delima', 'Justine', 'delimajustine24@gmail.com', 'Male', '2005-02-24', 3, 10),
(9, '2023-00496-TG-0', 'Delumen', 'Ivan', 'ivandelumen05@gmail.com', 'Male', '2004-10-28', 3, 10),
(10, '2023-00434-TG-0', 'Durante', 'Stephanie', 'durantestephanie07@gmail.com', 'Female', '2005-02-22', 3, 10),
(11, '2023-00435-TG-0', 'Esparagoza', 'Mikka Kette', 'esparagozamikkakette@gmail.com', 'Female', '2004-11-12', 3, 10),
(12, '2023-00436-TG-0', 'Florido', 'Maydelyn', 'maydelynflorido07@gmail.com', 'Female', '2005-06-07', 3, 10),
(13, '2023-00437-TG-0', 'Francisco', 'Krislyn Janelle', 'krislynfrancisco0815@gmail.com', 'Female', '2005-08-20', 3, 10),
(14, '2023-00438-TG-0', 'Genandoy', 'Hannah Lorainne', 'hann000345@gmail.com', 'Female', '2005-04-03', 3, 10),
(15, '2023-00439-TG-0', 'Gomez', 'Ashley Hermione', 'hermionegomez49@gmail.com', 'Female', '2005-07-10', 3, 10),
(16, '2023-00498-TG-0', 'Lazaro', 'Franco Alfonso', 'francoalfonso411@gmail.com', 'Male', '2005-04-11', 3, 10),
(17, '2023-00440-TG-0', 'Mamasalanang', 'Gerald', 'cscb.vpr.gerald@gmail.com', 'Male', '2005-10-26', 3, 10),
(18, '2023-00441-TG-0', 'Mejares', 'James Michael', 'jamesmichaelmejares@gmail.com', 'Male', '2005-11-07', 3, 10),
(19, '2023-00443-TG-0', 'Mosquito', 'Michael Angelo', 'michaelmosquito147@gmail.com', 'Male', '2005-06-08', 3, 10),
(20, '2023-00519-TG-0', 'Nolluda', 'John Carlo', 'johncarlonolluda@gmail.com', 'Male', '2004-09-18', 3, 10),
(21, '2023-00444-TG-0', 'Piadozo', 'Edriane', 'piadozoedriane@gmail.com', 'Male', '2005-01-01', 3, 10),
(22, '2023-00445-TG-0', 'Quiambao', 'Ma. Patricia Anne', 'patriciaquiambao078@gmail.com', 'Female', '2004-07-13', 3, 10),
(23, '2023-00446-TG-0', 'Relente', 'Patricia Joy', 'relente.patriciajoy@gmail.com', 'Female', '2004-01-03', 3, 10),
(24, '2023-00447-TG-0', 'Reyes', 'Simone Jake', 'simone.reyes@student.edu', 'Male', '2004-01-01', 3, 10),
(25, '2023-00448-TG-0', 'Riomalos', 'Zyrrah Feil', 'zriomalos@gmail.com', 'Female', '2005-09-24', 3, 10),
(26, '2023-00449-TG-0', 'Siervo', 'Jallaine Perpetua', 'jallainesiervo143@gmail.com', 'Female', '2004-08-23', 3, 10),
(27, '2023-00450-TG-0', 'Uy', 'Angelica', 'angelicajoyuy16@gmail.com', 'Female', '2004-12-16', 3, 10),
(28, '2023-00451-TG-0', 'Veslino', 'Marc', 'marcveslino000@gmail.com', 'Male', '2005-05-04', 3, 10),
(29, '2023-00495-TG-0', 'Victorioso', 'Daniel', 'daniel.victorioso@student.edu', 'Male', '2000-11-05', 3, 10),
(30, '2023-00452-TG-0', 'Villas', 'Clarence', 'villasclarence56@gmail.com', 'Female', '2004-10-04', 3, 10),
(31, '2023-00453-TG-0', 'Ynion', 'Ma. Bea Mae', 'mabeamaeynion@gmail.com', 'Female', '2004-07-29', 3, 10);

INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES
(32, '2024-00309-TG-0', 'Acido', 'Roland Renz', 'acidorenz22@gmail.com', 'Male', '2004-09-22', 2, 10),
(33, '2024-00310-TG-0', 'Allego', 'Yuan Paolo', 'allegoyuanpaolo@gmail.com', 'Male', '2005-12-30', 2, 10),
(34, '2024-00515-TG-0', 'Andador', 'Kim Phillip', 'andadorkimphillipg@gmail.com', 'Male', '2005-11-16', 2, 10),
(35, '2024-00524-TG-0', 'Arellano', 'Charlz Keneth', 'tkminer000@gmail.com', 'Male', '2003-12-09', 2, 10),
(36, '2024-00311-TG-0', 'Ariba', 'Mariane Andrea', 'marianeariba12@gmail.com', 'Female', '2005-12-10', 2, 10),
(37, '2024-00480-TG-0', 'Bangaysiso', 'Denze Gervin', 'denzegervin@gmail.com', 'Male', '2005-06-12', 2, 10),
(38, '2024-00312-TG-0', 'Baquiran', 'Prinz Walter', 'baquiranprinzwalter@gmail.com', 'Male', '2006-10-09', 2, 10),
(39, '2024-00313-TG-0', 'Bawlite', 'Aivan Gabriel', 'bawliteaivan@gmail.com', 'Male', '2006-08-08', 2, 10),
(40, '2024-00314-TG-0', 'Bigtas', 'Jose Manuel', 'jmbigtasp0325@gmail.com', 'Male', '2006-03-25', 2, 10),
(41, '2024-00315-TG-0', 'Cabasug', 'Francis Dale', 'franciscabasug26@gmail.com', 'Male', '2006-01-25', 2, 10),
(42, '2024-00368-TG-0', 'Cabiades', 'Stephen Cedric', 'sccabiades@gmail.com', 'Male', '2006-09-02', 2, 10),
(43, '2024-00317-TG-0', 'Castillo', 'John Paul', 'castillojohnpaul001@gmail.com', 'Male', '2005-09-01', 2, 10),
(44, '2024-00320-TG-0', 'Castro', 'John Vincent', 'castrojohn105@gmail.com', 'Male', '2006-05-17', 2, 10),
(45, '2024-00358-TG-0', 'Catalan', 'James Rolmer', 'jamescatalan19@gmail.com', 'Male', '2006-03-19', 2, 10),
(46, '2024-00479-TG-0', 'Crisanto', 'Lyra', 'crisantolyra@gmail.com', 'Male', '2006-05-24', 2, 10),
(47, '2024-00324-TG-0', 'Cruz', 'Arvin James', 'arvinjamescruz23@gmail.com', 'Male', '2006-08-23', 2, 10),
(48, '2024-00325-TG-0', 'Dulaca', 'Amando III', 'amandodulacaiii0@gmail.com', 'Male', '2006-07-20', 2, 10),
(49, '2024-00327-TG-0', 'Espedido', 'Narciso Miguel', 'migz9.narciso@gmail.com', 'Male', '2004-04-10', 2, 10),
(50, '2024-00328-TG-0', 'Floresca', 'Duvan', 'duvanfloresca@gmail.com', 'Male', '2004-05-15', 2, 10),
(51, '2024-00329-TG-0', 'Furaque', 'Patricia Hannah', 'furaquepatriciahannah@gmail.com', 'Female', '2004-12-08', 2, 10),
(52, '2024-00330-TG-0', 'Libay', 'Jed', 'libayjeddelarema@gmail.com', 'Male', '2006-02-07', 2, 10),
(53, '2024-00332-TG-0', 'Limbana', 'Renz Johanan', 'renzlimbana@gmail.com', 'Male', '2005-06-02', 2, 10),
(54, '2024-00333-TG-0', 'Lipata', 'Hanz Gemuel', 'lipatagemuelhanzy@gmail.com', 'Male', '2006-05-09', 2, 10),
(55, '2024-00334-TG-0', 'Lopez', 'Xander Ney', 'lopez.xander.ney016@gmail.com', 'Male', '2005-05-12', 2, 10),
(56, '2024-00337-TG-0', 'Mabalo', 'Jeremiah', 'mabalojeremiah@gmail.com', 'Male', '2006-08-07', 2, 10),
(57, '2024-00340-TG-0', 'Mandapat', 'Lloyd Frederick Jr.', 'lloyd.mandapat36@gmail.com', 'Male', '2006-03-06', 2, 10),
(58, '2024-00341-TG-0', 'Mariano', 'Iya Leonora', 'iyaonairam@gmail.com', 'Female', '2006-01-16', 2, 10),
(59, '2024-00343-TG-0', 'Mejilla', 'Hezekiah', 'hrmejilla@gmail.com', 'Male', '2005-12-30', 2, 10),
(60, '2024-00346-TG-0', 'Meneses', 'Daniel', 'danielmeneses434@gmail.com', 'Male', '2006-01-06', 2, 10),
(61, '2024-00351-TG-0', 'Nale', 'Luther Ian', 'lutheriannale@gmail.com', 'Male', '2005-03-19', 2, 10),
(62, '2024-00353-TG-0', 'Navarro', 'Leanne Jean', 'leannejn4@gmail.com', 'Female', '2006-07-04', 2, 10);

INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES
(63, '2024-00369-TG-0', 'Pascua', 'Vlee Joel', 'vleepascua04@gmail.com', 'Male', '2006-04-04', 2, 10),
(64, '2024-00356-TG-0', 'Ramos', 'John Renz', 'johnrenzr03@gmail.com', 'Male', '2003-08-23', 2, 10),
(65, '2024-00357-TG-0', 'Reniva', 'Rolando Miguel', 'miggireniva123@gmail.com', 'Male', '2005-12-16', 2, 10),
(66, '2024-00359-TG-0', 'Salosagcol', 'Marco Miguel', 'smarcomiguel222@gmail.com', 'Male', '2005-08-28', 2, 10),
(67, '2024-00400-TG-0', 'Salvador', 'Mary Elizabeth', 'maryelizabeth09584@gmail.com', 'Female', '2005-07-12', 2, 10),
(68, '2024-00360-TG-0', 'Samuya', 'Avelino Joseph', 'avelinosamuya1@gmail.com', 'Male', '2005-04-24', 2, 10),
(69, '2024-00361-TG-0', 'Sanchez', 'Gabriel', 'gabriel.raknchez@gmail.com', 'Male', '2005-03-01', 2, 10),
(70, '2024-00362-TG-0', 'Sequite', 'Kurt Laurence', 'kurtlaurencesequite23@gmail.com', 'Male', '2006-05-22', 2, 10),
(71, '2024-00364-TG-0', 'Tilog', 'Zyron Drei', 'tilogzyrondrei@gmail.com', 'Male', '2005-11-30', 2, 10),
(72, '2024-00365-TG-0', 'Tolentino', 'Vincent Johan', 'vincentjohantolentino@gmail.com', 'Male', '2005-05-06', 2, 10),
(73, '2024-00366-TG-0', 'Valila', 'Lhuise Gahbrielle', 'gahbie.valila@gmail.com', 'Male', '2006-09-28', 2, 10),
(74, '2024-00367-TG-0', 'Vasquez', 'Clark Justin', 'vasquezclarkjustin2006@gmail.com', 'Male', '2006-08-10', 2, 10),
(75, '2025-00420-TG-0', 'Abanag', 'Ruzzel Andrei', 'ruzzelbanag@gmail.com', 'Male', '2007-07-17', 1, 10),
(76, '2025-00421-TG-0', 'Adto', 'Daniel', 'danieladto@gmail.com', 'Male', '2007-06-21', 1, 10),
(77, '2025-00422-TG-0', 'Aldeza', 'Gabriel Dathan', 'gabrielaldeza@gmail.com', 'Male', '2006-12-09', 1, 10),
(78, '2025-00423-TG-0', 'Angco', 'Micaella', 'micaella2023@gmail.com', 'Female', '2006-11-23', 1, 10),
(79, '2025-00424-TG-0', 'Aroncillo', 'Andre', 'andrearoncillo30@gmail.com', 'Male', '2007-07-30', 1, 10),
(80, '2025-00425-TG-0', 'Bacsal', 'Justin', 'justinbacsal35@gmail.com', 'Male', '2007-01-24', 1, 10),
(81, '2025-00426-TG-0', 'Bognalbal', 'Devan', 'devybogzzy@gmail.com', 'Male', '2007-02-13', 1, 10),
(82, '2025-00427-TG-0', 'Botial', 'Christian Kim', 'christianbotial@gmail.com', 'Male', '2006-04-23', 1, 10),
(83, '2025-00428-TG-0', 'Caceres', 'Mark Kenneth', 'caceresmarkkenneth@gmail.com', 'Male', '2006-03-08', 1, 10),
(84, '2025-00249-TG-0', 'Cho', 'Taisang', 'cts098098@gmail.com', 'Male', '2006-12-10', 1, 10),
(85, '2025-00430-TG-0', 'Cudera', 'Lorenz Samuel', 'lrnz.cdra2@gmail.com', 'Male', '2006-10-23', 1, 10),
(86, '2025-00431-TG-0', 'Daza', 'Dilan', 'dilandaza@gmail.com', 'Male', '2007-06-03', 1, 10),
(87, '2025-00432-TG-0', 'De Guzman', 'Steven Zanter', 'stevendeguzman@gmail.com', 'Male', '2007-01-12', 1, 10),
(88, '2025-00433-TG-0', 'Delos Santos', 'Kimberly Anne', 'delossantoskimberly227@gmail.com', 'Female', '2007-03-11', 1, 10),
(89, '2025-00435-TG-0', 'Efson', 'Jhon Marco', 'jhonefson@gmail.com', 'Male', '2005-11-04', 1, 10),
(90, '2025-00436-TG-0', 'Felipe', 'April', 'aprilfelipe@gmail.com', 'Female', '2007-04-19', 1, 10),
(91, '2025-00437-TG-0', 'Fuentes', 'Diana', 'diana.fuentes9700@gmail.com', 'Female', '2006-01-01', 1, 10),
(92, '2025-00438-TG-0', 'Gacoccos', 'Angel Ces', 'angelgacoccos@gmail.com', 'Female', '2007-08-20', 1, 10),
(93, '2025-00439-TG-0', 'Gatchalian', 'Edward Dave', 'edwardgatchalian@gmail.com', 'Male', '2006-12-30', 1, 10);

INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES
(94, '2025-00440-TG-0', 'Glifonea', 'Alexander', 'glifoneaalexander89@gmail.com', 'Male', '2007-07-20', 1, 10),
(95, '2025-00441-TG-0', 'Gutierrez', 'Ghail Nashane', 'ghailnashanegutierrez@gmail.com', 'Female', '2004-12-19', 1, 10),
(96, '2025-00442-TG-2', 'Huertas', 'Erica', 'ericahuertas@gmail.com', 'Female', '2006-01-04', 1, 10),
(97, '2025-00443-TG-0', 'Lorenzo', 'Caleb Miguel', 'calebmiguel51@gmail.com', 'Male', '2007-01-07', 1, 10),
(98, '2025-00444-TG-0', 'Magbanua', 'Juliana Theressee', 'julianamagbanua@gmail.com', 'Female', '2007-10-29', 1, 10),
(99, '2025-00446-TG-0', 'Mansibang', 'Friyah Caszandra', 'friyahmansibang@gmail.com', 'Female', '2007-10-12', 1, 10),
(100, '2025-00447-TG-0', 'Masungsong', 'Lean Chad', 'leanchad21@gmail.com', 'Male', '2006-09-29', 1, 10),
(101, '2025-00448-TG-0', 'Murillo', 'Zius John', 'ziusmurillo@gmail.com', 'Male', '2007-06-01', 1, 10),
(102, '2025-00449-TG-0', 'Naron', 'Arianney', 'ariannynaron@gmail.com', 'Female', '2007-07-31', 1, 10),
(103, '2025-00450-TG-0', 'Paccial', 'Jericjosh', 'paccialkim19@gmail.com', 'Male', '2006-11-19', 1, 10),
(104, '2025-00451-TG-0', 'Pacer', 'Kim Justin', 'pacerkimjustin9@gmail.com', 'Male', '2006-09-27', 1, 10),
(105, '2025-00452-TG-0', 'Palita', 'Ephraim', 'ephraimpalita@gmail.com', 'Male', '2007-04-11', 1, 10),
(106, '2025-00453-TG-0', 'Pastrana', 'Noel', 'noelpastrana@gmail.com', 'Male', '2007-08-28', 1, 10),
(107, '2025-00455-TG-0', 'Penid', 'Joshua', 'penidjoshu4@gmail.com', 'Male', '2002-09-01', 1, 10),
(108, '2025-00454-TG-0', 'Pepito', 'Michael Rey', 'michaelpepito@gmail.com', 'Male', '2007-10-18', 1, 10),
(109, '2025-00456-TG-0', 'Portas', 'Jewel Jomar Nash', 'jewelportas@gmail.com', 'Male', '2005-01-01', 1, 10),
(110, '2025-00458-TG-0', 'Rafael', 'Aaron Lemuel', 'kashimono443@gmail.com', 'Male', '2007-01-12', 1, 10),
(111, '2025-00457-TG-0', 'Ramilo', 'Meijen Florence', 'meijenramilo@gmail.com', 'Male', '2007-09-05', 1, 10),
(112, '2025-00459-TG-0', 'Reli', 'Marco', 'marcoreli@gmail.com', 'Male', '2006-05-12', 1, 10),
(113, '2025-00460-TG-0', 'Resma', 'Jhon Philip', 'jhonphilipresma46@gmail.com', 'Male', '2007-01-21', 1, 10),
(114, '2025-00461-TG-0', 'Rosales', 'Jermaine Dee', 'jermainedee042207@gmail.com', 'Male', '2007-04-22', 1, 10),
(115, '2025-00503-TG-0', 'Salazar', 'Junior', 'salazarjc030@gmail.com', 'Male', '2007-05-25', 1, 10),
(116, '2025-00462-TG-0', 'Samonte', 'Gian Andrei', 'giansamonte@gmail.com', 'Male', '2007-10-26', 1, 10),
(117, '2025-00463-TG-0', 'Siladan', 'Jeremiah', 'jeremiahsiladan32206@gmail.com', 'Male', '2006-03-22', 1, 10),
(118, '2025-00464-TG-0', 'Tapic', 'Neo', 'neotapic21@gmail.com', 'Male', '2005-12-03', 1, 10),
(119, '2025-00465-TG-0', 'Traquena', 'Lyka Ericka Bianca', 'lykatraquena@gmail.com', 'Female', '2005-01-02', 1, 10),
(120, '2025-00466-TG-0', 'Varron', 'Avner Roi', 'avnerroivarron11@gmail.com', 'Male', '2007-10-11', 1, 10),
(121, '2025-00467-TG-0', 'Villagarcia', 'Dion Alexander', 'dionalexandervillagarcia@gmail.com', 'Male', '2006-03-03', 1, 10),
(122, '2025-00468-TG-0', 'Yulo', 'Thyonne Pierre', 'thyonneyulo@gmail.com', 'Male', '2007-05-17', 1, 10),
(123, '2025-00469-TG-0', 'Zagada', 'John Joshua', 'johnjoshuazagada@gmail.com', 'Male', '2007-04-20', 1, 10);

-- --------------------------------------------------------
-- Insert data into tblsections
-- --------------------------------------------------------

INSERT INTO `tblsections` (`section_id`, `section_code`, `course_id`, `term_id`, `instructor_id`, `day_pattern`, `start_time`, `end_time`, `room_id`, `max_capacity`) VALUES
(1, 'DIT 3-1 (2025-2026)', 34, 4, 1, '18', '10:30:00', '15:30:00', 6, 60),
(2, 'DIT 3-1 (2025-2026)', 33, 4, 6, '18', '15:30:00', '18:30:00', 5, 60),
(3, 'DIT 3-1 (2025-2026)', 32, 5, 2, '18', '07:30:00', '12:30:00', 5, 60),
(4, 'DIT 3-1 (2025-2026)', 31, 4, 6, '18', '15:00:00', '18:00:00', 5, 60),
(5, 'DIT 3-1 (2025-2026)', 37, 4, 2, '18', '13:00:00', '18:00:00', 12, 60),
(6, 'DIT 3-1 (2025-2026)', 57, 4, 7, '18', '10:30:00', '14:30:00', 5, 60);

-- --------------------------------------------------------
-- Insert data into tblcourse_prerequisites
-- --------------------------------------------------------

INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES
(9, 6),
(10, 3),
(14, 1),
(16, 7),
(17, 9),
(18, 5),
(22, 9),
(23, 16),
(24, 9),
(25, 17),
(26, 19),
(27, 6),
(30, 23),
(32, 24),
(33, 32),
(36, 29),
(37, 24),
(41, 36),
(42, 31),
(46, 41),
(47, 42),
(48, 36),
(50, 19),
(50, 37),
(50, 41),
(50, 42),
(53, 52),
(60, 9);

-- --------------------------------------------------------
-- Insert data into tblenrollments (matching your schema without course_id column)
-- --------------------------------------------------------

INSERT INTO `tblenrollments` (`enrollment_id`, `student_id`, `section_id`, `date_enrolled`, `status`, `letter_grade`) VALUES
(1, 1, 3, '2025-09-22', 'Enrolled', 'A'),
(2, 2, 3, '2025-09-22', 'Enrolled', 'A'),
(3, 3, 3, '2025-09-22', 'Enrolled', 'A'),
(4, 4, 3, '2025-09-22', 'Enrolled', 'A'),
(5, 5, 3, '2025-09-22', 'Enrolled', 'A'),
(6, 6, 3, '2025-09-22', 'Enrolled', 'A'),
(7, 7, 3, '2025-09-22', 'Enrolled', 'A'),
(8, 8, 3, '2025-09-22', 'Enrolled', 'A'),
(9, 9, 3, '2025-09-22', 'Enrolled', 'A'),
(10, 10, 3, '2025-09-22', 'Enrolled', 'A'),
(11, 11, 3, '2025-09-22', 'Enrolled', 'A'),
(12, 12, 3, '2025-09-22', 'Enrolled', 'A'),
(13, 13, 3, '2025-09-22', 'Enrolled', 'A'),
(14, 14, 3, '2025-09-22', 'Enrolled', 'A'),
(15, 15, 3, '2025-09-22', 'Enrolled', 'A'),
(16, 16, 3, '2025-09-22', 'Enrolled', 'A'),
(17, 17, 3, '2025-09-22', 'Enrolled', 'A'),
(18, 18, 3, '2025-09-22', 'Enrolled', 'A'),
(19, 19, 3, '2025-09-22', 'Enrolled', 'A'),
(20, 20, 3, '2025-09-22', 'Enrolled', 'A'),
(21, 21, 3, '2025-09-22', 'Enrolled', 'A'),
(22, 22, 3, '2025-09-22', 'Enrolled', 'A'),
(23, 23, 3, '2025-09-22', 'Enrolled', 'A'),
(24, 24, 3, '2025-09-22', 'Enrolled', 'A'),
(25, 25, 3, '2025-09-22', 'Enrolled', 'A'),
(26, 26, 3, '2025-09-22', 'Enrolled', 'A'),
(27, 27, 3, '2025-09-22', 'Enrolled', 'A'),
(28, 28, 3, '2025-09-22', 'Enrolled', 'A'),
(29, 29, 3, '2025-09-22', 'Enrolled', 'A'),
(30, 30, 3, '2025-09-22', 'Enrolled', 'A'),
(31, 31, 3, '2025-09-22', 'Enrolled', 'A'),
(32, 1, 2, '2025-09-01', 'Enrolled', 'A'),
(33, 2, 2, '2025-09-01', 'Enrolled', 'A'),
(34, 3, 2, '2025-09-01', 'Enrolled', 'A'),
(35, 4, 2, '2025-09-01', 'Enrolled', 'A'),
(36, 5, 2, '2025-09-01', 'Enrolled', 'A'),
(37, 6, 2, '2025-09-01', 'Enrolled', 'A'),
(38, 7, 2, '2025-09-01', 'Enrolled', 'A'),
(39, 8, 2, '2025-09-01', 'Enrolled', 'A'),
(40, 9, 2, '2025-09-01', 'Enrolled', 'A'),
(41, 10, 2, '2025-09-01', 'Enrolled', 'A'),
(42, 11, 2, '2025-09-01', 'Enrolled', 'A'),
(43, 12, 2, '2025-09-01', 'Enrolled', 'A'),
(44, 13, 2, '2025-09-01', 'Enrolled', 'A'),
(45, 14, 2, '2025-09-01', 'Enrolled', 'A'),
(46, 15, 2, '2025-09-01', 'Enrolled', 'A'),
(47, 16, 2, '2025-09-01', 'Enrolled', 'A'),
(48, 17, 2, '2025-09-01', 'Enrolled', 'A'),
(49, 18, 2, '2025-09-01', 'Enrolled', 'A'),
(50, 19, 2, '2025-09-01', 'Enrolled', 'A');

INSERT INTO `tblenrollments` (`enrollment_id`, `student_id`, `section_id`, `date_enrolled`, `status`, `letter_grade`) VALUES
(51, 20, 2, '2025-09-01', 'Enrolled', 'A'),
(52, 21, 2, '2025-09-01', 'Enrolled', 'A'),
(53, 22, 2, '2025-09-01', 'Enrolled', 'A'),
(54, 23, 2, '2025-09-01', 'Enrolled', 'A'),
(55, 24, 2, '2025-09-01', 'Enrolled', 'A'),
(56, 25, 2, '2025-09-01', 'Enrolled', 'A'),
(57, 26, 2, '2025-09-01', 'Enrolled', 'A'),
(58, 27, 2, '2025-09-01', 'Enrolled', 'A'),
(59, 28, 2, '2025-09-01', 'Enrolled', 'A'),
(60, 29, 2, '2025-09-01', 'Enrolled', 'A'),
(61, 30, 2, '2025-09-01', 'Enrolled', 'A'),
(62, 31, 2, '2025-09-01', 'Enrolled', 'A'),
(63, 1, 1, '2025-02-01', 'Enrolled', 'A'),
(64, 2, 1, '2025-02-01', 'Enrolled', 'A'),
(65, 3, 1, '2025-02-01', 'Enrolled', 'A'),
(66, 4, 1, '2025-02-01', 'Enrolled', 'A'),
(67, 5, 1, '2025-02-01', 'Enrolled', 'A'),
(68, 6, 1, '2025-02-01', 'Enrolled', 'A'),
(69, 7, 1, '2025-02-01', 'Enrolled', 'A'),
(70, 8, 1, '2025-02-01', 'Enrolled', 'A'),
(71, 9, 1, '2025-02-01', 'Enrolled', 'A'),
(72, 10, 1, '2025-02-01', 'Enrolled', 'A'),
(73, 11, 1, '2025-02-01', 'Enrolled', 'A'),
(74, 12, 1, '2025-02-01', 'Enrolled', 'A'),
(75, 13, 1, '2025-02-01', 'Enrolled', 'A'),
(76, 14, 1, '2025-02-01', 'Enrolled', 'A'),
(77, 15, 1, '2025-02-01', 'Enrolled', 'A'),
(78, 16, 1, '2025-02-01', 'Enrolled', 'A'),
(79, 17, 1, '2025-02-01', 'Enrolled', 'A'),
(80, 18, 1, '2025-02-01', 'Enrolled', 'A'),
(81, 19, 1, '2025-02-01', 'Enrolled', 'A'),
(82, 20, 1, '2025-02-01', 'Enrolled', 'A'),
(83, 21, 1, '2025-02-01', 'Enrolled', 'A'),
(84, 22, 1, '2025-02-01', 'Enrolled', 'A'),
(85, 23, 1, '2025-02-01', 'Enrolled', 'A'),
(86, 24, 1, '2025-02-01', 'Enrolled', 'A'),
(87, 25, 1, '2025-02-01', 'Enrolled', 'A'),
(88, 26, 1, '2025-02-01', 'Enrolled', 'A'),
(89, 27, 1, '2025-02-01', 'Enrolled', 'A'),
(90, 28, 1, '2025-02-01', 'Enrolled', 'A'),
(91, 29, 1, '2025-02-01', 'Enrolled', 'A'),
(92, 30, 1, '2025-02-01', 'Enrolled', 'A'),
(93, 31, 1, '2025-02-01', 'Enrolled', 'A'),
(94, 1, 4, '2025-11-25', 'Enrolled', 'A'),
(95, 2, 4, '2025-11-25', 'Enrolled', 'A'),
(96, 3, 4, '2025-11-25', 'Enrolled', 'A'),
(97, 4, 4, '2025-11-25', 'Enrolled', 'A'),
(98, 5, 4, '2025-11-25', 'Enrolled', 'A'),
(99, 6, 4, '2025-11-25', 'Enrolled', 'A'),
(100, 7, 4, '2025-11-25', 'Enrolled', 'A');

INSERT INTO `tblenrollments` (`enrollment_id`, `student_id`, `section_id`, `date_enrolled`, `status`, `letter_grade`) VALUES
(101, 8, 4, '2025-11-25', 'Enrolled', 'A'),
(102, 9, 4, '2025-11-25', 'Enrolled', 'A'),
(103, 10, 4, '2025-11-25', 'Enrolled', 'A'),
(104, 11, 4, '2025-11-25', 'Enrolled', 'A'),
(105, 12, 4, '2025-11-25', 'Enrolled', 'A'),
(106, 13, 4, '2025-11-25', 'Enrolled', 'A'),
(107, 14, 4, '2025-11-25', 'Enrolled', 'A'),
(108, 15, 4, '2025-11-25', 'Enrolled', 'A'),
(109, 16, 4, '2025-11-25', 'Enrolled', 'A'),
(110, 17, 4, '2025-11-25', 'Enrolled', 'A'),
(111, 18, 4, '2025-11-25', 'Enrolled', 'A'),
(112, 19, 4, '2025-11-25', 'Enrolled', 'A'),
(113, 20, 4, '2025-11-25', 'Enrolled', 'A'),
(114, 21, 4, '2025-11-25', 'Enrolled', 'A'),
(115, 22, 4, '2025-11-25', 'Enrolled', 'A'),
(116, 23, 4, '2025-11-25', 'Enrolled', 'A'),
(117, 24, 4, '2025-11-25', 'Enrolled', 'A'),
(118, 25, 4, '2025-11-25', 'Enrolled', 'A'),
(119, 26, 4, '2025-11-25', 'Enrolled', 'A'),
(120, 27, 4, '2025-11-25', 'Enrolled', 'A'),
(121, 28, 4, '2025-11-25', 'Enrolled', 'A'),
(122, 29, 4, '2025-11-25', 'Enrolled', 'A'),
(123, 30, 4, '2025-11-25', 'Enrolled', 'A'),
(124, 31, 4, '2025-11-25', 'Enrolled', 'A'),
(125, 1, 5, '2025-11-25', 'Enrolled', 'A'),
(126, 2, 5, '2025-11-25', 'Enrolled', 'A'),
(127, 3, 5, '2025-11-25', 'Enrolled', 'A'),
(128, 4, 5, '2025-11-25', 'Enrolled', 'A'),
(129, 5, 5, '2025-11-25', 'Enrolled', 'A'),
(130, 6, 5, '2025-11-25', 'Enrolled', 'A'),
(131, 7, 5, '2025-11-25', 'Enrolled', 'A'),
(132, 8, 5, '2025-11-25', 'Enrolled', 'A'),
(133, 9, 5, '2025-11-25', 'Enrolled', 'A'),
(134, 10, 5, '2025-11-25', 'Enrolled', 'A'),
(135, 11, 5, '2025-11-25', 'Enrolled', 'A'),
(136, 12, 5, '2025-11-25', 'Enrolled', 'A'),
(137, 13, 5, '2025-11-25', 'Enrolled', 'A'),
(138, 14, 5, '2025-11-25', 'Enrolled', 'A'),
(139, 15, 5, '2025-11-25', 'Enrolled', 'A'),
(140, 16, 5, '2025-11-25', 'Enrolled', 'A'),
(141, 17, 5, '2025-11-25', 'Enrolled', 'A'),
(142, 18, 5, '2025-11-25', 'Enrolled', 'A'),
(143, 19, 5, '2025-11-25', 'Enrolled', 'A'),
(144, 20, 5, '2025-11-25', 'Enrolled', 'A'),
(145, 21, 5, '2025-11-25', 'Enrolled', 'A'),
(146, 22, 5, '2025-11-25', 'Enrolled', 'A'),
(147, 23, 5, '2025-11-25', 'Enrolled', 'A'),
(148, 24, 5, '2025-11-25', 'Enrolled', 'A'),
(149, 25, 5, '2025-11-25', 'Enrolled', 'A'),
(150, 26, 5, '2025-11-25', 'Enrolled', 'A');

INSERT INTO `tblenrollments` (`enrollment_id`, `student_id`, `section_id`, `date_enrolled`, `status`, `letter_grade`) VALUES
(151, 27, 5, '2025-11-25', 'Enrolled', 'A'),
(152, 28, 5, '2025-11-25', 'Enrolled', 'A'),
(153, 29, 5, '2025-11-25', 'Enrolled', 'A'),
(154, 30, 5, '2025-11-25', 'Enrolled', 'A'),
(155, 31, 5, '2025-11-25', 'Enrolled', 'A'),
(156, 1, 6, '2025-11-25', 'Enrolled', 'A'),
(157, 2, 6, '2025-11-25', 'Enrolled', 'A'),
(158, 3, 6, '2025-11-25', 'Enrolled', 'A'),
(159, 4, 6, '2025-11-25', 'Enrolled', 'A'),
(160, 5, 6, '2025-11-25', 'Enrolled', 'A'),
(161, 6, 6, '2025-11-25', 'Enrolled', 'A'),
(162, 7, 6, '2025-11-25', 'Enrolled', 'A'),
(163, 8, 6, '2025-11-25', 'Enrolled', 'A'),
(164, 9, 6, '2025-11-25', 'Enrolled', 'A'),
(165, 10, 6, '2025-11-25', 'Enrolled', 'A'),
(166, 11, 6, '2025-11-25', 'Enrolled', 'A'),
(167, 12, 6, '2025-11-25', 'Enrolled', 'A'),
(168, 13, 6, '2025-11-25', 'Enrolled', 'A'),
(169, 14, 6, '2025-11-25', 'Enrolled', 'A'),
(170, 15, 6, '2025-11-25', 'Enrolled', 'A'),
(171, 16, 6, '2025-11-25', 'Enrolled', 'A'),
(172, 17, 6, '2025-11-25', 'Enrolled', 'A'),
(173, 18, 6, '2025-11-25', 'Enrolled', 'A'),
(174, 19, 6, '2025-11-25', 'Enrolled', 'A'),
(175, 20, 6, '2025-11-25', 'Enrolled', 'A'),
(176, 21, 6, '2025-11-25', 'Enrolled', 'A'),
(177, 22, 6, '2025-11-25', 'Enrolled', 'A'),
(178, 23, 6, '2025-11-25', 'Enrolled', 'A'),
(179, 24, 6, '2025-11-25', 'Enrolled', 'A'),
(180, 25, 6, '2025-11-25', 'Enrolled', 'A'),
(181, 26, 6, '2025-11-25', 'Enrolled', 'A'),
(182, 27, 6, '2025-11-25', 'Enrolled', 'A'),
(183, 28, 6, '2025-11-25', 'Enrolled', 'A'),
(184, 29, 6, '2025-11-25', 'Enrolled', 'A'),
(185, 30, 6, '2025-11-25', 'Enrolled', 'A'),
(186, 31, 6, '2025-11-25', 'Enrolled', 'A');

COMMIT;