-- DB Enrollment Backup
-- Generated: 2025-12-25 14:54:12
-- Tables: tbldepartments, tblprograms, tblstudents, tblinstructors, tblrooms, tblterms, tblcourses, tblcourse_prerequisites, tblsections, tblenrollments, tblusers, tblaudit_logs, tblbackups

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
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('1', '2023-00001-TG-0', 'Almirañez', 'Gecilie', 'gecilie.almiranez@pup.edu.ph', 'Female', '2003-05-15', '3rd Year', '2');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('2', '2023-00002-TG-0', 'Villarosa', 'Steven', 'steven.villarosa@pup.edu.ph', 'Male', '2003-08-22', '3rd Year', '2');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('3', '2023-00003-TG-0', 'Modesto', 'Lady', 'lady.modesto@pup.edu.ph', 'Female', '2003-03-10', '3rd Year', '2');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('4', '2023-00004-TG-0', 'Santos', 'Aren', 'aren.santos@pup.edu.ph', 'Male', '2003-11-05', '3rd Year', '2');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('5', '2023-00005-TG-0', 'Santos', 'Dustin', 'dustin.santos@pup.edu.ph', 'Male', '2003-07-18', '3rd Year', '2');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('6', '2023-00006-TG-0', 'San Luis', 'Angelo Joshua', 'angelo.sanluis@pup.edu.ph', 'Male', '2003-09-25', '3rd Year', '2');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('7', '2023-00007-TG-0', 'Minalabag', 'Jim', 'jim.minalabag@pup.edu.ph', 'Male', '2003-01-30', '3rd Year', '2');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('8', '2023-00008-TG-0', 'Dela Cruz', 'Maria', 'maria.delacruz@pup.edu.ph', 'Female', '2004-02-14', '2nd Year', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('9', '2023-00009-TG-0', 'Reyes', 'Juan', 'juan.reyes@pup.edu.ph', 'Male', '2004-06-20', '2nd Year', '1');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('10', '2023-00010-TG-0', 'Garcia', 'Ana', 'ana.garcia@pup.edu.ph', 'Female', '2002-04-08', '4th Year', '3');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('11', '2023-00011-TG-0', 'Lopez', 'Pedro', 'pedro.lopez@pup.edu.ph', 'Male', '2002-10-12', '4th Year', '3');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('12', '2023-00012-TG-0', 'Martinez', 'Rosa', 'rosa.martinez@pup.edu.ph', 'Female', '2005-12-03', '1st Year', '4');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('13', '2023-00013-TG-0', 'Hernandez', 'Carlos', 'carlos.hernandez@pup.edu.ph', 'Male', '2005-08-17', '1st Year', '4');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('14', '2023-00014-TG-0', 'Flores', 'Elena', 'elena.flores@pup.edu.ph', 'Female', '2004-05-25', '2nd Year', '5');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('15', '2023-00015-TG-0', 'Rivera', 'Miguel', 'miguel.rivera@pup.edu.ph', 'Male', '2004-09-30', '2nd Year', '5');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('16', '2023-00016-TG-0', 'Ramos', 'Sofia', 'sofia.ramos@pup.edu.ph', 'Female', '2005-11-11', '1st Year', '6');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('17', '2023-00017-TG-0', 'Cruz', 'Antonio', 'antonio.cruz@pup.edu.ph', 'Male', '2005-07-07', '1st Year', '6');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('18', '2023-00018-TG-0', 'Santos', 'Isabella', 'isabella.santos@pup.edu.ph', 'Female', '2003-03-19', '3rd Year', '7');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('19', '2023-00019-TG-0', 'Reyes', 'Gabriel', 'gabriel.reyes@pup.edu.ph', 'Male', '2003-06-28', '3rd Year', '7');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('20', '2023-00020-TG-0', 'Garcia', 'Lucia', 'lucia.garcia@pup.edu.ph', 'Female', '2004-01-15', '2nd Year', '8');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('21', '2023-00021-TG-0', 'Mendoza', 'Diego', 'diego.mendoza@pup.edu.ph', 'Male', '2004-04-22', '2nd Year', '8');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('22', '2023-00022-TG-0', 'Torres', 'Carmen', 'carmen.torres@pup.edu.ph', 'Female', '2002-02-28', '4th Year', '9');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('23', '2023-00023-TG-0', 'Lopez', 'Rafael', 'rafael.lopez@pup.edu.ph', 'Male', '2002-08-05', '4th Year', '9');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('24', '2023-00024-TG-0', 'Gonzales', 'Teresa', 'teresa.gonzales@pup.edu.ph', 'Female', '2003-10-10', '3rd Year', '10');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('25', '2023-00025-TG-0', 'Martinez', 'Fernando', 'fernando.martinez@pup.edu.ph', 'Male', '2003-12-20', '3rd Year', '10');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('26', '2023-00026-TG-0', 'Hernandez', 'Patricia', 'patricia.hernandez@pup.edu.ph', 'Female', '2004-07-14', '2nd Year', '11');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('27', '2023-00027-TG-0', 'Flores', 'Ricardo', 'ricardo.flores@pup.edu.ph', 'Male', '2004-11-08', '2nd Year', '11');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('28', '2023-00028-TG-0', 'Rivera', 'Monica', 'monica.rivera@pup.edu.ph', 'Female', '2005-09-16', '1st Year', '12');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('29', '2023-00029-TG-0', 'Ramos', 'Eduardo', 'eduardo.ramos@pup.edu.ph', 'Male', '2005-05-23', '1st Year', '12');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('30', '2023-00030-TG-0', 'Cruz', 'Beatriz', 'beatriz.cruz@pup.edu.ph', 'Female', '2002-06-30', '4th Year', '2');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('31', '2023-00031-TG-0', 'Santos', 'Alejandro', 'alejandro.santos@pup.edu.ph', 'Male', '2002-03-12', '4th Year', '2');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('32', '2023-00032-TG-0', 'Reyes', 'Victoria', 'victoria.reyes@pup.edu.ph', 'Female', '2005-10-25', '1st Year', '2');
INSERT INTO `tblstudents` (`student_id`, `student_no`, `last_name`, `first_name`, `email`, `gender`, `birthdate`, `year_level`, `program_id`) VALUES ('33', '2023-00033-TG-0', 'Garcia', 'Manuel', 'manuel.garcia@pup.edu.ph', 'Male', '2005-04-18', '1st Year', '2');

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

INSERT INTO `tblsections` (`section_id`, `section_code`, `course_id`, `term_id`, `instructor_id`, `day_pattern`, `start_time`, `end_time`, `room_id`, `max_capacity`) VALUES ('1', 'IT101-A', '10', '1', '1', 'MWF', '08:00:00', '09:00:00', '1', '40');
INSERT INTO `tblsections` (`section_id`, `section_code`, `course_id`, `term_id`, `instructor_id`, `day_pattern`, `start_time`, `end_time`, `room_id`, `max_capacity`) VALUES ('2', 'COMP101-A', '11', '1', '2', 'TTH', '09:00:00', '10:30:00', '2', '35');
INSERT INTO `tblsections` (`section_id`, `section_code`, `course_id`, `term_id`, `instructor_id`, `day_pattern`, `start_time`, `end_time`, `room_id`, `max_capacity`) VALUES ('3', 'COMP201-A', '21', '1', '3', 'MWF', '10:00:00', '11:00:00', '3', '40');
INSERT INTO `tblsections` (`section_id`, `section_code`, `course_id`, `term_id`, `instructor_id`, `day_pattern`, `start_time`, `end_time`, `room_id`, `max_capacity`) VALUES ('4', 'COMP301-A', '23', '1', '4', 'TTH', '13:00:00', '14:30:00', '4', '35');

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tblenrollments` (`enrollment_id`, `student_id`, `section_id`, `date_enrolled`, `status`, `letter_grade`) VALUES ('1', '1', '1', '2025-09-01', 'Enrolled', NULL);
INSERT INTO `tblenrollments` (`enrollment_id`, `student_id`, `section_id`, `date_enrolled`, `status`, `letter_grade`) VALUES ('2', '2', '1', '2025-09-01', 'Enrolled', NULL);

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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tblusers` (`user_id`, `username`, `password_hash`, `full_name`, `email`, `role`, `is_active`, `last_login`, `created_at`, `updated_at`) VALUES ('1', 'admin', '$2y$10$FX8aE7jRMe.WnGmdJJGggO4MFyghpesoJwjiUoyk456vu80/Wl1Qu', 'System Administrator', 'admin@school.edu', 'super_admin', '1', '2025-12-25 21:31:32', '2025-12-25 21:06:31', '2025-12-25 21:31:32');
INSERT INTO `tblusers` (`user_id`, `username`, `password_hash`, `full_name`, `email`, `role`, `is_active`, `last_login`, `created_at`, `updated_at`) VALUES ('2', 'faculty', '$2y$10$cP.Lz788LyT9V0mgMOx6/uV1KLe5MYBVOGtnQNkWAIfCzKUr4DjNi', 'Faculty Member', 'faculty@school.edu', 'faculty', '1', '2025-12-25 21:29:39', '2025-12-25 21:08:01', '2025-12-25 21:29:39');
INSERT INTO `tblusers` (`user_id`, `username`, `password_hash`, `full_name`, `email`, `role`, `is_active`, `last_login`, `created_at`, `updated_at`) VALUES ('3', 'student', '$2y$10$.4Ph9MQwBCZiSSxNMgf4LOKYyQHBfPjSGdMs8k9aiTzcj1Qr2c5eO', 'Sample Student', 'student@school.edu', 'student', '1', '2025-12-25 21:14:10', '2025-12-25 21:08:01', '2025-12-25 21:14:10');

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
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tblbackups` (`backup_id`, `filename`, `file_size`, `tables_included`, `created_by`, `created_at`) VALUES ('1', 'backup_2025-12-25_14-12-03.sql', '12265', 'tbldepartments, tblprograms, tblstudents, tblinstructors, tblrooms, tblterms, tblcourses, tblcourse_prerequisites, tblsections, tblenrollments, tblusers, tblaudit_logs, tblbackups', '1', '2025-12-25 21:12:03');

SET FOREIGN_KEY_CHECKS=1;
