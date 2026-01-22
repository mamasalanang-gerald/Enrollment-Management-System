-- DB Enrollment Backup
-- Generated: 2025-12-25 20:32:42
-- Tables: tbldepartments, tblprograms, tblstudents, tblinstructors, tblrooms, tblterms, tblcourses, tblcourse_prerequisites, tblsections, tblenrollments, tblusers, tblaudit_logs, tblbackups, tblrole_permissions

SET FOREIGN_KEY_CHECKS=0;

-- Table: tbldepartments
DROP TABLE IF EXISTS `tbldepartments`;
CREATE TABLE `tbldepartments` (
  `dept_id` int(11) NOT NULL AUTO_INCREMENT,
  `dept_code` varchar(20) NOT NULL,
  `dept_name` varchar(100) NOT NULL,
  PRIMARY KEY (`dept_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tbldepartments` (`dept_id`, `dept_code`, `dept_name`) VALUES ('1', 'CCIS', 'College of Computer Studies');
INSERT INTO `tbldepartments` (`dept_id`, `dept_code`, `dept_name`) VALUES ('2', 'COED', 'College of Education');
INSERT INTO `tbldepartments` (`dept_id`, `dept_code`, `dept_name`) VALUES ('3', 'CASS', 'College of Arts and Social Sciences');
INSERT INTO `tbldepartments` (`dept_id`, `dept_code`, `dept_name`) VALUES ('4', 'CBA', 'College of Business Administration');
INSERT INTO `tbldepartments` (`dept_id`, `dept_code`, `dept_name`) VALUES ('5', 'COE', 'College of Engineering');

-- Table: tblprograms
DROP TABLE IF EXISTS `tblprograms`;
CREATE TABLE `tblprograms` (
  `program_id` int(11) NOT NULL AUTO_INCREMENT,
  `program_code` varchar(20) NOT NULL,
  `program_name` varchar(100) NOT NULL,
  `dept_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`program_id`),
  KEY `dept_id` (`dept_id`),
  CONSTRAINT `tblprograms_ibfk_1` FOREIGN KEY (`dept_id`) REFERENCES `tbldepartments` (`dept_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tblprograms` (`program_id`, `program_code`, `program_name`, `dept_id`) VALUES ('1', 'DIT', 'Diploma in Information Technology', '1');
INSERT INTO `tblprograms` (`program_id`, `program_code`, `program_name`, `dept_id`) VALUES ('2', 'BSIT', 'Bachelor of Science in Information Technology', '1');
INSERT INTO `tblprograms` (`program_id`, `program_code`, `program_name`, `dept_id`) VALUES ('3', 'BSED-MATH', 'Bachelor in Secondary Education Major in Mathematics', '2');
INSERT INTO `tblprograms` (`program_id`, `program_code`, `program_name`, `dept_id`) VALUES ('4', 'BSED-ENG', 'Bachelor in Secondary Education Major in English', '2');
INSERT INTO `tblprograms` (`program_id`, `program_code`, `program_name`, `dept_id`) VALUES ('5', 'BSPSY', 'Bachelor of Science in Psychology', '3');
INSERT INTO `tblprograms` (`program_id`, `program_code`, `program_name`, `dept_id`) VALUES ('6', 'DOMT', 'Diploma in Office Management Technology', '4');
INSERT INTO `tblprograms` (`program_id`, `program_code`, `program_name`, `dept_id`) VALUES ('7', 'BSOA', 'Bachelor of Science in Office Administration', '4');
INSERT INTO `tblprograms` (`program_id`, `program_code`, `program_name`, `dept_id`) VALUES ('8', 'BSBA-MM', 'Bachelor of Science in Business Administration Major in Marketing Management', '4');
INSERT INTO `tblprograms` (`program_id`, `program_code`, `program_name`, `dept_id`) VALUES ('9', 'BSBA-HRDM', 'Bachelor of Science in Business Administration Major in Human Resource Development Management', '4');
INSERT INTO `tblprograms` (`program_id`, `program_code`, `program_name`, `dept_id`) VALUES ('10', 'BSA', 'Bachelor of Science in Accountancy', '4');
INSERT INTO `tblprograms` (`program_id`, `program_code`, `program_name`, `dept_id`) VALUES ('11', 'BSME', 'Bachelor of Science in Mechanical Engineering', '5');
INSERT INTO `tblprograms` (`program_id`, `program_code`, `program_name`, `dept_id`) VALUES ('12', 'BSECE', 'Bachelor of Science in Electronics Engineering', '5');

-- Table: tblstudents
DROP TABLE IF EXISTS `tblstudents`;
CREATE TABLE `tblstudents` (
  `student_id` int(11) NOT NULL AUTO_INCREMENT,
  `student_no` varchar(20) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `gender` enum('Male','Female') DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `year_level` varchar(20) DEFAULT NULL,
  `program_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`student_id`),
  KEY `program_id` (`program_id`),
  CONSTRAINT `tblstudents_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `tblprograms` (`program_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=67 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('34', '2023-00425-TG-0', 'Andaya', 'Gener Jr', 'generandaya4@gmail.com', 'Male', '2004-05-22', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('35', '2023-00426-TG-0', 'Arroyo', 'John Matthew', 'johnmatthewarroyo2@gmail.com', 'Male', '2004-07-10', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('36', '2023-00427-TG-0', 'Barcelos', 'Kevin Joseph', 'kevinbarcelos@gmail.com', 'Male', '2004-09-18', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('37', '2023-00429-TG-0', 'Gilton', 'Kathleen', 'kathleengilton@gmail.com', 'Female', '2004-11-25', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('38', '2023-00431-TG-0', 'Consultado', 'Kirby', 'kirbyconsultado@gmail.com', 'Male', '2004-01-30', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('39', '2023-00432-TG-0', 'De Leon', 'Jasmine Robelle', 'jasmindedeleon@gmail.com', 'Female', '2004-04-12', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('40', '2023-00433-TG-0', 'Delima', 'Justine', 'delimajustine24@gmail.com', 'Male', '2004-06-05', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('41', '2023-00496-TG-0', 'Delumen', 'Ivan', 'ivandelumen05@gmail.com', 'Male', '2004-08-20', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('42', '2023-00434-TG-0', 'Durante', 'Stephanie', 'durantestephanie07@gmail.com', 'Female', '2004-10-15', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('43', '2023-00435-TG-0', 'Esparagoza', 'Mikka Kette', 'esparagozamikkakette@gmail.com', 'Female', '2004-12-08', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('44', '2023-00436-TG-0', 'Florido', 'Maydelyn', 'maydelynflorido07@gmail.com', 'Female', '2004-02-14', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('45', '2023-00437-TG-0', 'Francisco', 'Krislyn Janelle', 'krislynfrancisco0815@gmail.com', 'Female', '2004-08-15', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('46', '2023-00438-TG-0', 'Genandoy', 'Hannah Lorainne', 'hannahlorainnegenandoy@gmail.com', 'Female', '2004-03-28', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('47', '2023-00439-TG-0', 'Gomez', 'Ashley Hermione', 'ashleygomez@gmail.com', 'Female', '2004-07-19', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('48', '2023-00498-TG-0', 'Lazaro', 'Franco Alfonso', 'francoalfonso411@gmail.com', 'Male', '2004-11-11', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('49', '2023-00440-TG-0', 'Mamasalanang', 'Gerald', 'baragirgerald@gmail.com', 'Male', '2004-01-25', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('50', '2023-00441-TG-0', 'Mejares', 'James Michael', 'jamesmichaelmejares@gmail.com', 'Male', '2004-05-09', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('51', '2023-00443-TG-0', 'Mosquito', 'Michael Angelo', 'michaelmosquito147@gmail.com', 'Male', '2004-09-22', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('52', '2023-00519-TG-0', 'Nolluda', 'John Carlo', 'johncarlonolluda@gmail.com', 'Male', '2004-12-30', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('53', '2023-00444-TG-0', 'Piadozo', 'Edriane', 'piadozoedriane@gmail.com', 'Male', '2004-02-17', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('54', '2023-00445-TG-0', 'Quiambao', 'Ma. Patricia Anne', 'patriciaquiambao@gmail.com', 'Female', '2004-06-11', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('55', '2023-00446-TG-0', 'Relente', 'Patricia Joy', 'patriciarelente03@gmail.com', 'Female', '2004-10-03', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('56', '2023-00447-TG-0', 'Reyes', 'Simone Jake', 'reyesjake262@gmail.com', 'Male', '2004-04-26', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('57', '2023-00448-TG-0', 'Riomalos', 'Zyrrah Feil', 'zriomalos@gmail.com', 'Female', '2004-08-08', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('58', '2023-00449-TG-0', 'Siervo', 'Jallaine Perpetua', 'jallainesiervo143@gmail.com', 'Female', '2004-11-14', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('59', '2023-00450-TG-0', 'Uy', 'Angelica Joy', 'angelicajoyuy16@gmail.com', 'Female', '2004-01-16', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('60', '2023-00451-TG-0', 'Vesliño', 'Marc', 'marcveslino000@gmail.com', 'Male', '2004-03-21', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('61', '2023-00495-TG-0', 'Victorioso', 'Daniel', 'danielvictorioso03@gmail.com', 'Male', '2004-07-07', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('62', '2023-00452-TG-0', 'Villas', 'Clarence', 'villasclarence56@gmail.com', 'Male', '2004-09-13', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('63', '2023-00453-TG-0', 'Ynion', 'Ma. Bea Mae', 'mabeamaeynion@gmail.com', 'Female', '2004-12-19', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('64', '2023-00510-TG-0', 'Buco', 'Stella', 'stellabuco24@gmail.com', 'Female', '2004-02-24', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('65', '2023-00520-TG-0', 'Cacharo', 'Philip', 'philipzcacharro@gmail.com', 'Male', '2004-06-15', '3', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('66', '2023-00521-TG-0', 'Concepcion', 'Rhei Mhart', 'imhartconcepcion06@gmail.com', 'Male', '2004-10-06', '3', '1');

-- Table: tblinstructors
DROP TABLE IF EXISTS `tblinstructors`;
CREATE TABLE `tblinstructors` (
  `instructor_id` int(11) NOT NULL AUTO_INCREMENT,
  `last_name` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `dept_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`instructor_id`),
  KEY `dept_id` (`dept_id`),
  CONSTRAINT `tblinstructors_ibfk_1` FOREIGN KEY (`dept_id`) REFERENCES `tbldepartments` (`dept_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tblinstructors` (`instructor_id`, `last_name`, `first_name`, `email`, `dept_id`) VALUES ('1', 'Almirañez', 'Gecilie', 'gecilie.almiranes@pup.edu.ph', '3');
INSERT INTO `tblinstructors` (`instructor_id`, `last_name`, `first_name`, `email`, `dept_id`) VALUES ('2', 'Villarosa', 'Steven', 'steven.villarosa@pup.edu.ph', '3');
INSERT INTO `tblinstructors` (`instructor_id`, `last_name`, `first_name`, `email`, `dept_id`) VALUES ('3', 'Modesto', 'Lady', 'lady.modesto@pup.edu.ph', '3');
INSERT INTO `tblinstructors` (`instructor_id`, `last_name`, `first_name`, `email`, `dept_id`) VALUES ('4', 'Santos', 'Aren', 'aren.santos@pup.edu.ph', '3');
INSERT INTO `tblinstructors` (`instructor_id`, `last_name`, `first_name`, `email`, `dept_id`) VALUES ('5', 'Santos', 'Dustin', 'dustin.santos@pup.edu.ph', '3');
INSERT INTO `tblinstructors` (`instructor_id`, `last_name`, `first_name`, `email`, `dept_id`) VALUES ('6', 'San Luis', 'Angelo Joshua', 'angelo.sanluis@pup.edu.ph', '3');
INSERT INTO `tblinstructors` (`instructor_id`, `last_name`, `first_name`, `email`, `dept_id`) VALUES ('7', 'Minalabag', 'Jim', 'jim.minalabag@pup.edu.ph', '2');

-- Table: tblrooms
DROP TABLE IF EXISTS `tblrooms`;
CREATE TABLE `tblrooms` (
  `room_id` int(11) NOT NULL AUTO_INCREMENT,
  `room_code` varchar(20) NOT NULL,
  `building` varchar(50) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  PRIMARY KEY (`room_id`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('1', 'A101', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('2', 'A102', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('3', 'A103', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('4', 'A104', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('5', 'A105', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('6', 'A106', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('7', 'A107', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('8', 'A201', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('9', 'A202', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('10', 'A203', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('11', 'A204', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('12', 'A205', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('13', 'A206', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('14', 'A207', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('15', 'A208', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('16', 'A301', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('17', 'A302', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('18', 'A303', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('19', 'A304', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('20', 'A305', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('21', 'A306', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('22', 'A307', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('23', 'A308', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('24', 'A309', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('25', 'A310', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('26', 'A401', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('27', 'A402', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('28', 'A403', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('29', 'A404', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('30', 'A405', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('31', 'A406', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('32', 'A407', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('33', 'A408', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('34', 'A409', 'Building A', '50');
INSERT INTO `tblrooms` (`room_id`, `room_code`, `building`, `capacity`) VALUES ('35', 'A410', 'Building A', '50');

-- Table: tblterms
DROP TABLE IF EXISTS `tblterms`;
CREATE TABLE `tblterms` (
  `term_id` int(11) NOT NULL AUTO_INCREMENT,
  `term_code` varchar(20) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  PRIMARY KEY (`term_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tblterms` (`term_id`, `term_code`, `start_date`, `end_date`) VALUES ('1', 'First Semester', '2025-09-01', '2026-01-17');
INSERT INTO `tblterms` (`term_id`, `term_code`, `start_date`, `end_date`) VALUES ('2', 'Second Semester', '2026-02-09', '2026-06-21');
INSERT INTO `tblterms` (`term_id`, `term_code`, `start_date`, `end_date`) VALUES ('3', 'Summer Term', '2026-06-29', '2026-08-08');

-- Table: tblcourses
DROP TABLE IF EXISTS `tblcourses`;
CREATE TABLE `tblcourses` (
  `course_id` int(11) NOT NULL AUTO_INCREMENT,
  `course_code` varchar(20) NOT NULL,
  `course_title` varchar(100) NOT NULL,
  `units` int(11) DEFAULT NULL,
  `lecture_hours` int(11) DEFAULT NULL,
  `lab_hours` int(11) DEFAULT NULL,
  `dept_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`course_id`),
  KEY `dept_id` (`dept_id`),
  CONSTRAINT `tblcourses_ibfk_1` FOREIGN KEY (`dept_id`) REFERENCES `tbldepartments` (`dept_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('1', 'COMP015', 'Fundamentals of Research', '3', '3', '0', '2');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('2', 'COMP017', 'Multimedia', '3', '2', '3', '2');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('3', 'COMP018', 'Database Administration', '3', '2', '3', '2');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('4', 'COMP019', 'Applications Development and Emerging Technologies', '3', '2', '3', '2');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('5', 'COMP025', 'Project Management', '3', '3', '0', '2');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('6', 'COMP027', 'Mobile Application Development (SMP PLUS)', '3', '2', '3', '2');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('7', 'INTE351', 'Systems Analysis and Design', '3', '3', '0', '2');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('8', 'ITEC301', 'Advance Programming', '3', '2', '3', '2');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('9', 'ENSC016', 'Statics of Rigid Bodies', '3', '3', '0', '2');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('10', 'IT101', 'Introduction to Computing', '3', '2', '3', '1');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('11', 'COMP101', 'Discrete Structures 1', '3', '3', '0', '2');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('12', 'COMP102', 'Hardware/Software Installation and Maintenance', '3', '2', '3', '2');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('14', 'PE102', 'Physical Activity Towards Health and Fitness 2', '2', '0', '2', '3');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('21', 'COMP201', 'Operating Systems', '3', '2', '3', '2');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('22', 'PE103', 'Physical Activity Towards Health and Fitness 3', '2', '0', '2', '3');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('23', 'COMP301', 'Programming 3 (Structured Programming)', '3', '2', '3', '2');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('28', 'COMP401', 'Network Administration', '3', '2', '3', '2');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('29', 'COMP302', 'Object-Oriented Programming', '3', '2', '3', '2');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('30', 'PE104', 'Physical Activity Towards Health and Fitness 4', '2', '0', '2', '3');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('33', 'COMP403', 'Web Development', '3', '2', '3', '2');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('35', 'COMP303', 'Advanced Programming', '3', '2', '3', '2');
INSERT INTO `tblcourses` (`course_id`, `course_code`, `course_title`, `units`, `lecture_hours`, `lab_hours`, `dept_id`) VALUES ('40', 'COMP404', 'Multimedia', '3', '2', '3', '2');

-- Table: tblcourse_prerequisites
DROP TABLE IF EXISTS `tblcourse_prerequisites`;
CREATE TABLE `tblcourse_prerequisites` (
  `course_id` int(11) NOT NULL,
  `prereq_course_id` int(11) NOT NULL,
  PRIMARY KEY (`course_id`,`prereq_course_id`),
  KEY `prereq_course_id` (`prereq_course_id`),
  CONSTRAINT `tblcourse_prerequisites_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `tblcourses` (`course_id`) ON DELETE CASCADE,
  CONSTRAINT `tblcourse_prerequisites_ibfk_2` FOREIGN KEY (`prereq_course_id`) REFERENCES `tblcourses` (`course_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('2', '10');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('3', '10');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('4', '3');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('5', '4');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('6', '4');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('7', '11');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('8', '23');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('21', '10');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('21', '11');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('22', '14');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('23', '21');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('28', '21');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('28', '23');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('29', '23');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('30', '22');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('33', '23');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('33', '29');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('35', '23');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('35', '29');
INSERT INTO `tblcourse_prerequisites` (`course_id`, `prereq_course_id`) VALUES ('40', '33');

-- Table: tblsections
DROP TABLE IF EXISTS `tblsections`;
CREATE TABLE `tblsections` (
  `section_id` int(11) NOT NULL AUTO_INCREMENT,
  `section_code` varchar(20) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `term_id` int(11) DEFAULT NULL,
  `instructor_id` int(11) DEFAULT NULL,
  `day_pattern` varchar(20) DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `max_capacity` int(11) DEFAULT NULL,
  PRIMARY KEY (`section_id`),
  KEY `course_id` (`course_id`),
  KEY `term_id` (`term_id`),
  KEY `instructor_id` (`instructor_id`),
  KEY `room_id` (`room_id`),
  CONSTRAINT `tblsections_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `tblcourses` (`course_id`) ON DELETE SET NULL,
  CONSTRAINT `tblsections_ibfk_2` FOREIGN KEY (`term_id`) REFERENCES `tblterms` (`term_id`) ON DELETE SET NULL,
  CONSTRAINT `tblsections_ibfk_3` FOREIGN KEY (`instructor_id`) REFERENCES `tblinstructors` (`instructor_id`) ON DELETE SET NULL,
  CONSTRAINT `tblsections_ibfk_4` FOREIGN KEY (`room_id`) REFERENCES `tblrooms` (`room_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tblsections` (`section_id`, `section_code`, `course_id`, `term_id`, `instructor_id`, `day_pattern`, `start_time`, `end_time`, `room_id`, `max_capacity`) VALUES ('1', 'DIT 3-1', '2', '1', '3', 'Day', '15:21:00', '03:20:00', '2', '50');
INSERT INTO `tblsections` (`section_id`, `section_code`, `course_id`, `term_id`, `instructor_id`, `day_pattern`, `start_time`, `end_time`, `room_id`, `max_capacity`) VALUES ('2', 'DIT 3-1', '3', '1', '1', 'Day', '05:22:00', '05:20:00', '6', '50');
INSERT INTO `tblsections` (`section_id`, `section_code`, `course_id`, `term_id`, `instructor_id`, `day_pattern`, `start_time`, `end_time`, `room_id`, `max_capacity`) VALUES ('3', 'DIT 3-1', '5', '1', '7', 'Day', '04:23:00', '06:24:00', '6', '50');
INSERT INTO `tblsections` (`section_id`, `section_code`, `course_id`, `term_id`, `instructor_id`, `day_pattern`, `start_time`, `end_time`, `room_id`, `max_capacity`) VALUES ('4', 'DIT 3-1', '23', '1', '5', 'Day', '06:25:00', '07:27:00', '14', '50');

-- Table: tblenrollments
DROP TABLE IF EXISTS `tblenrollments`;
CREATE TABLE `tblenrollments` (
  `enrollment_id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) DEFAULT NULL,
  `section_id` int(11) DEFAULT NULL,
  `date_enrolled` date DEFAULT NULL,
  `status` enum('Enrolled','Dropped','Completed') DEFAULT 'Enrolled',
  `letter_grade` varchar(5) DEFAULT NULL,
  PRIMARY KEY (`enrollment_id`),
  KEY `student_id` (`student_id`),
  KEY `section_id` (`section_id`),
  CONSTRAINT `tblenrollments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `tblstudents` (`student_id`) ON DELETE CASCADE,
  CONSTRAINT `tblenrollments_ibfk_2` FOREIGN KEY (`section_id`) REFERENCES `tblsections` (`section_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: tblusers
DROP TABLE IF EXISTS `tblusers`;
CREATE TABLE `tblusers` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('super_admin','faculty','student') NOT NULL DEFAULT 'student',
  `is_active` tinyint(1) DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tblusers` (`user_id`, `username`, `password_hash`, `full_name`, `email`, `role`, `is_active`, `last_login`, `created_at`, `updated_at`) VALUES ('1', 'admin', '$2y$10$FX8aE7jRMe.WnGmdJJGggO4MFyghpesoJwjiUoyk456vu80/Wl1Qu', 'System Administrator', 'admin@school.edu', 'super_admin', '1', '2025-12-26 03:31:36', '2025-12-25 21:06:31', '2025-12-26 03:31:36');
INSERT INTO `tblusers` (`user_id`, `username`, `password_hash`, `full_name`, `email`, `role`, `is_active`, `last_login`, `created_at`, `updated_at`) VALUES ('2', 'faculty', '$2y$10$cP.Lz788LyT9V0mgMOx6/uV1KLe5MYBVOGtnQNkWAIfCzKUr4DjNi', 'Faculty Member', 'faculty@school.edu', 'faculty', '1', '2025-12-25 23:54:56', '2025-12-25 21:08:01', '2025-12-25 23:54:56');
INSERT INTO `tblusers` (`user_id`, `username`, `password_hash`, `full_name`, `email`, `role`, `is_active`, `last_login`, `created_at`, `updated_at`) VALUES ('3', 'student', '$2y$10$.4Ph9MQwBCZiSSxNMgf4LOKYyQHBfPjSGdMs8k9aiTzcj1Qr2c5eO', 'Sample Student', 'student@school.edu', 'student', '1', '2025-12-25 23:54:27', '2025-12-25 21:08:01', '2025-12-25 23:54:27');

-- Table: tblaudit_logs
DROP TABLE IF EXISTS `tblaudit_logs`;
CREATE TABLE `tblaudit_logs` (
  `log_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `table_name` varchar(50) DEFAULT NULL,
  `record_id` int(11) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`log_id`)
) ENGINE=InnoDB AUTO_INCREMENT=86 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('1', '1', 'logout', 'tblusers', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 21:06:49');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('2', NULL, 'login_failed', 'tblusers', NULL, 'Failed login attempt for: faculty', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 21:07:01');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('3', NULL, 'login_failed', 'tblusers', NULL, 'Failed login attempt for: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 21:07:46');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('4', '3', 'login', 'tblusers', '3', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 21:08:04');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('5', '3', 'logout', 'tblusers', '3', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 21:08:11');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('6', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 21:08:21');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('7', '1', 'create', 'tblstudents', '1', 'Created student: 2021-00441-TG-0', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 21:10:06');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('8', '1', 'clear_logs', 'tblaudit_logs', NULL, 'Cleared 0 logs older than 30 days', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 21:11:15');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('9', '1', 'backup_create', 'tblbackups', '1', 'Created backup: backup_2025-12-25_14-12-03.sql', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 21:12:03');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('10', '1', 'backup_delete', 'tblbackups', NULL, 'Deleted backup: backup_2025-12-25_14-12-03.sql', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 21:12:10');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('11', '1', 'optimize_tables', NULL, NULL, 'Optimized 13 tables', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 21:12:31');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('12', '1', 'repair_tables', NULL, NULL, 'Repaired 13 tables', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 21:12:34');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('13', '1', 'delete', 'tblstudents', '1', 'Deleted student ID: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 21:12:45');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('14', '1', 'logout', 'tblusers', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 21:13:54');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('15', '3', 'login', 'tblusers', '3', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 21:14:10');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('16', '3', 'logout', 'tblusers', '3', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 21:16:16');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('17', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 21:16:26');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('18', NULL, 'login_failed', 'tblusers', NULL, 'Failed login attempt for: admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 21:19:31');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('19', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 21:19:43');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('20', '1', 'logout', 'tblusers', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 21:29:32');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('21', '2', 'login', 'tblusers', '2', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 21:29:39');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('22', '2', 'logout', 'tblusers', '2', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 21:30:04');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('23', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 21:31:32');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('24', '1', 'backup_create', 'tblbackups', '2', 'Created backup: backup_2025-12-25_14-54-12.sql', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 21:54:12');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('25', '1', 'logout', 'tblusers', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 21:59:46');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('26', '2', 'login', 'tblusers', '2', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 21:59:56');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('27', '2', 'logout', 'tblusers', '2', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 22:00:13');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('28', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 22:00:19');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('29', '1', 'clear_logs', 'tblaudit_logs', NULL, 'Cleared 0 logs older than 7 days', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 22:14:59');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('30', '1', 'clear_logs', 'tblaudit_logs', NULL, 'Cleared 0 logs older than 30 days', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 22:20:38');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('31', '1', 'logout', 'tblusers', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 22:37:41');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('32', '3', 'login', 'tblusers', '3', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 22:37:53');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('33', '3', 'logout', 'tblusers', '3', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 22:38:17');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('34', '2', 'login', 'tblusers', '2', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 22:38:26');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('35', '2', 'logout', 'tblusers', '2', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 22:38:44');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('36', '1', 'logout', 'tblusers', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 22:41:10');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('37', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 22:53:44');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('38', '1', 'logout', 'tblusers', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 22:53:46');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('39', '3', 'login', 'tblusers', '3', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 22:54:23');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('40', '3', 'logout', 'tblusers', '3', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 22:55:57');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('41', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 22:55:59');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('42', '1', 'logout', 'tblusers', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 22:58:44');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('43', '3', 'login', 'tblusers', '3', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 22:58:46');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('44', '3', 'logout', 'tblusers', '3', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 22:59:04');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('45', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 22:59:08');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('46', '1', 'update', 'tblrole_permissions', NULL, 'Updated permissions for role: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:02:08');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('47', '1', 'logout', 'tblusers', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:02:11');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('48', '3', 'login', 'tblusers', '3', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:02:14');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('49', '3', 'logout', 'tblusers', '3', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:02:17');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('50', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:02:19');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('51', '1', 'update', 'tblrole_permissions', NULL, 'Updated permissions for role: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:02:28');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('52', '1', 'logout', 'tblusers', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:02:30');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('53', '3', 'login', 'tblusers', '3', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:02:32');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('54', '3', 'logout', 'tblusers', '3', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:02:39');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('55', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:02:42');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('56', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 23:03:55');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('57', '1', 'repair_tables', NULL, NULL, 'Repaired 13 tables', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:17:22');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('58', '1', 'logout', 'tblusers', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:20:02');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('59', '3', 'login', 'tblusers', '3', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:20:17');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('60', '3', 'logout', 'tblusers', '3', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:21:36');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('61', '2', 'login', 'tblusers', '2', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:21:39');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('62', '2', 'logout', 'tblusers', '2', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:24:56');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('63', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:24:58');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('64', '1', 'logout', 'tblusers', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:25:16');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('65', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:25:18');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('66', '1', 'update', 'tblrole_permissions', NULL, 'Updated permissions for role: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:25:28');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('67', '1', 'logout', 'tblusers', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:25:32');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('68', '3', 'login', 'tblusers', '3', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:25:34');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('69', '3', 'logout', 'tblusers', '3', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:25:39');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('70', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:25:42');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('71', '1', 'update', 'tblrole_permissions', NULL, 'Updated permissions for role: student', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:25:51');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('72', '1', 'logout', 'tblusers', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:27:34');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('73', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-25 23:33:11');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('74', '1', 'logout', 'tblusers', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 23:54:26');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('75', '3', 'login', 'tblusers', '3', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 23:54:27');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('76', '3', 'logout', 'tblusers', '3', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 23:54:54');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('77', '2', 'login', 'tblusers', '2', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 23:54:56');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('78', '2', 'logout', 'tblusers', '2', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 23:55:23');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('79', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-25 23:55:26');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('80', '1', 'logout', 'tblusers', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-26 00:04:47');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('81', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-26 00:04:52');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('82', '1', 'logout', 'tblusers', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-26 00:04:54');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('83', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-26 00:04:58');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('84', '1', 'logout', 'tblusers', '1', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-26 03:31:33');
INSERT INTO `tblaudit_logs` (`log_id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES ('85', '1', 'login', 'tblusers', '1', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 OPR/124.0.0.0', '2025-12-26 03:31:36');

-- Table: tblbackups
DROP TABLE IF EXISTS `tblbackups`;
CREATE TABLE `tblbackups` (
  `backup_id` int(11) NOT NULL AUTO_INCREMENT,
  `filename` varchar(255) NOT NULL,
  `file_size` bigint(20) DEFAULT NULL,
  `tables_included` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`backup_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tblbackups` (`backup_id`, `filename`, `file_size`, `tables_included`, `created_by`, `created_at`) VALUES ('1', 'backup_2025-12-25_14-12-03.sql', '12265', 'tbldepartments, tblprograms, tblstudents, tblinstructors, tblrooms, tblterms, tblcourses, tblcourse_prerequisites, tblsections, tblenrollments, tblusers, tblaudit_logs, tblbackups', '1', '2025-12-25 21:12:03');
INSERT INTO `tblbackups` (`backup_id`, `filename`, `file_size`, `tables_included`, `created_by`, `created_at`) VALUES ('2', 'backup_2025-12-25_14-54-12.sql', '42505', 'tbldepartments, tblprograms, tblstudents, tblinstructors, tblrooms, tblterms, tblcourses, tblcourse_prerequisites, tblsections, tblenrollments, tblusers, tblaudit_logs, tblbackups', '1', '2025-12-25 21:54:12');

-- Table: tblrole_permissions
DROP TABLE IF EXISTS `tblrole_permissions`;
CREATE TABLE `tblrole_permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role` varchar(50) NOT NULL,
  `permission` varchar(100) NOT NULL,
  `granted` tinyint(1) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_permission` (`role`,`permission`)
) ENGINE=InnoDB AUTO_INCREMENT=120 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('1', 'super_admin', 'manage_users', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('2', 'super_admin', 'manage_permissions', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('3', 'super_admin', 'backup_restore', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('4', 'super_admin', 'system_maintenance', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('5', 'super_admin', 'view_audit_logs', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('6', 'super_admin', 'manage_departments', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('7', 'super_admin', 'manage_programs', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('8', 'super_admin', 'manage_courses', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('9', 'super_admin', 'manage_prerequisites', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('10', 'super_admin', 'manage_instructors', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('11', 'super_admin', 'manage_students', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('12', 'super_admin', 'manage_rooms', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('13', 'super_admin', 'manage_terms', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('14', 'super_admin', 'manage_sections', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('15', 'super_admin', 'manage_enrollments', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('16', 'super_admin', 'view_reports', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('17', 'super_admin', 'export_data', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('18', 'faculty', 'manage_users', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('19', 'faculty', 'manage_permissions', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('20', 'faculty', 'backup_restore', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('21', 'faculty', 'system_maintenance', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('22', 'faculty', 'view_audit_logs', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('23', 'faculty', 'manage_departments', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('24', 'faculty', 'manage_programs', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('25', 'faculty', 'manage_courses', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('26', 'faculty', 'manage_prerequisites', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('27', 'faculty', 'manage_instructors', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('28', 'faculty', 'manage_students', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('29', 'faculty', 'manage_rooms', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('30', 'faculty', 'manage_terms', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('31', 'faculty', 'manage_sections', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('32', 'faculty', 'manage_enrollments', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('33', 'faculty', 'view_reports', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('34', 'faculty', 'export_data', '1', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('35', 'student', 'manage_users', '0', '2025-12-25 23:25:50');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('36', 'student', 'manage_permissions', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('37', 'student', 'backup_restore', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('38', 'student', 'system_maintenance', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('39', 'student', 'view_audit_logs', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('40', 'student', 'manage_departments', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('41', 'student', 'manage_programs', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('42', 'student', 'manage_courses', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('43', 'student', 'manage_prerequisites', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('44', 'student', 'manage_instructors', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('45', 'student', 'manage_students', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('46', 'student', 'manage_rooms', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('47', 'student', 'manage_terms', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('48', 'student', 'manage_sections', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('49', 'student', 'manage_enrollments', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('50', 'student', 'view_reports', '0', '2025-12-25 23:01:01');
INSERT INTO `tblrole_permissions` (`id`, `role`, `permission`, `granted`, `updated_at`) VALUES ('51', 'student', 'export_data', '0', '2025-12-25 23:01:01');

SET FOREIGN_KEY_CHECKS=1;
