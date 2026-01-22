## Grading Scale

| **Grade** | **Percent Equivalent (Approx.)** | **Description**                                                     |
| --------- | -------------------------------- | ------------------------------------------------------------------- |
| **1.00**  | ~97–100%                         | Excellent / Highest                                                 |
| **1.25**  | ~94–96%                          | Very Superior                                                       |
| **1.50**  | ~91–93%                          | Superior                                                            |
| **1.75**  | ~88–90%                          | Very Good                                                           |
| **2.00**  | ~85–87%                          | Good                                                                |
| **2.25**  | ~82–84%                          | Satisfactory+                                                       |
| **2.50**  | ~79–81%                          | Satisfactory                                                        |
| **2.75**  | ~76–78%                          | Fair                                                                |
| **3.00**  | 75%                              | **Lowest Passing Grade**                                            |
| **4.00**  | –                                | Conditional / Remedial (often retake exam or complete requirements) |
| **5.00**  | <75%                             | **Fail / Did Not Pass**                                             |

---

## 1. DATA DEFINITION LANGUAGE (DDL) STATEMENTS

### 1.1 CREATE TABLE Statements

#### Create Departments Table
```sql
CREATE TABLE `tbldepartments` (
  `dept_id` int(11) NOT NULL,
  `dept_code` varchar(20) NOT NULL,
  `dept_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

#### Create Programs Table
```sql
CREATE TABLE `tblprograms` (
  `program_id` int(11) NOT NULL,
  `program_code` varchar(20) NOT NULL,
  `program_name` varchar(150) NOT NULL,
  `dept_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

#### Create Students Table
```sql
CREATE TABLE `tblstudents` (
  `student_id` int(11) NOT NULL,
  `student_no` varchar(20) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `birthdate` date DEFAULT NULL,
  `year_level` int(11) DEFAULT NULL,
  `program_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

#### Create Instructors Table
```sql
CREATE TABLE `tblinstructors` (
  `instructor_id` int(11) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `dept_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

#### Create Courses Table
```sql
CREATE TABLE `tblcourses` (
  `course_id` int(11) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `course_title` varchar(150) NOT NULL,
  `units` int(11) DEFAULT NULL,
  `lecture_hours` int(11) DEFAULT NULL,
  `lab_hours` int(11) DEFAULT NULL,
  `dept_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

#### Create Course Prerequisites Table
```sql
CREATE TABLE `tblcourse_prerequisites` (
  `course_id` int(11) NOT NULL,
  `prereq_course_id` int(11) NOT NULL,
  `course_title` varchar(255) DEFAULT NULL,
  `prereq_title` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

#### Create Rooms Table
```sql
CREATE TABLE `tblrooms` (
  `room_id` int(11) NOT NULL,
  `room_code` varchar(20) NOT NULL,
  `building` varchar(100) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

#### Create Terms Table
```sql
CREATE TABLE `tblterms` (
  `term_id` int(11) NOT NULL,
  `term_code` varchar(20) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

#### Create Sections Table
```sql
CREATE TABLE `tblsections` (
  `section_id` int(11) NOT NULL,
  `section_code` varchar(20) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `term_id` int(11) DEFAULT NULL,
  `instructor_id` int(11) DEFAULT NULL,
  `day_pattern` varchar(20) DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `max_capacity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

#### Create Enrollments Table
```sql
CREATE TABLE `tblenrollments` (
  `enrollment_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `section_id` int(11) DEFAULT NULL,
  `date_enrolled` date DEFAULT NULL,
  `status` enum('Enrolled','Dropped','Completed') DEFAULT 'Enrolled',
  `letter_grade` char(2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

### 1.2 ALTER TABLE Statements

#### Primary Keys
```sql
ALTER TABLE `tbldepartments` ADD PRIMARY KEY (`dept_id`);
ALTER TABLE `tblprograms` ADD PRIMARY KEY (`program_id`);
ALTER TABLE `tblstudents` ADD PRIMARY KEY (`student_id`);
ALTER TABLE `tblinstructors` ADD PRIMARY KEY (`instructor_id`);
ALTER TABLE `tblcourses` ADD PRIMARY KEY (`course_id`);
ALTER TABLE `tblcourse_prerequisites` ADD PRIMARY KEY (`course_id`,`prereq_course_id`);
ALTER TABLE `tblrooms` ADD PRIMARY KEY (`room_id`);
ALTER TABLE `tblterms` ADD PRIMARY KEY (`term_id`);
ALTER TABLE `tblsections` ADD PRIMARY KEY (`section_id`);
ALTER TABLE `tblenrollments` ADD PRIMARY KEY (`enrollment_id`);
```

#### Foreign Key Constraints
```sql
ALTER TABLE `tblcourses`
  ADD CONSTRAINT `tblcourses_ibfk_1` FOREIGN KEY (`dept_id`) REFERENCES `tbldepartments` (`dept_id`);

ALTER TABLE `tblcourse_prerequisites`
  ADD CONSTRAINT `tblcourse_prerequisites_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `tblcourses` (`course_id`),
  ADD CONSTRAINT `tblcourse_prerequisites_ibfk_2` FOREIGN KEY (`prereq_course_id`) REFERENCES `tblcourses` (`course_id`);

ALTER TABLE `tblenrollments`
  ADD CONSTRAINT `tblenrollments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `tblstudents` (`student_id`),
  ADD CONSTRAINT `tblenrollments_ibfk_2` FOREIGN KEY (`section_id`) REFERENCES `tblsections` (`section_id`);

ALTER TABLE `tblinstructors`
  ADD CONSTRAINT `tblinstructors_ibfk_1` FOREIGN KEY (`dept_id`) REFERENCES `tbldepartments` (`dept_id`);

ALTER TABLE `tblprograms`
  ADD CONSTRAINT `tblprograms_ibfk_1` FOREIGN KEY (`dept_id`) REFERENCES `tbldepartments` (`dept_id`);

ALTER TABLE `tblsections`
  ADD CONSTRAINT `tblsections_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `tblcourses` (`course_id`),
  ADD CONSTRAINT `tblsections_ibfk_2` FOREIGN KEY (`term_id`) REFERENCES `tblterms` (`term_id`),
  ADD CONSTRAINT `tblsections_ibfk_3` FOREIGN KEY (`instructor_id`) REFERENCES `tblinstructors` (`instructor_id`),
  ADD CONSTRAINT `tblsections_ibfk_4` FOREIGN KEY (`room_id`) REFERENCES `tblrooms` (`room_id`);

ALTER TABLE `tblstudents`
  ADD CONSTRAINT `tblstudents_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `tblprograms` (`program_id`);
```

---

## 2. DATA MANIPULATION LANGUAGE (DML) STATEMENTS

### 2.1 SELECT Statements

#### Select All Departments with Search
```sql
SELECT * FROM tbldepartments 
WHERE dept_code LIKE :q OR dept_name LIKE :q 
ORDER BY dept_id DESC;
```

#### Select All Programs with Department Name (JOIN)
```sql
SELECT p.*, d.dept_name 
FROM tblprograms p 
LEFT JOIN tbldepartments d ON p.dept_id=d.dept_id 
WHERE p.program_code LIKE :q OR p.program_name LIKE :q 
ORDER BY p.program_id DESC;
```

#### Select All Students with Program Name (JOIN)
```sql
SELECT s.*, p.program_name 
FROM tblstudents s 
LEFT JOIN tblprograms p ON s.program_id=p.program_id 
WHERE s.student_no LIKE :q OR s.last_name LIKE :q OR s.first_name LIKE :q 
ORDER BY s.student_id DESC;
```

#### Select All Instructors with Department Name (JOIN)
```sql
SELECT i.*, d.dept_name 
FROM tblinstructors i 
LEFT JOIN tbldepartments d ON i.dept_id=d.dept_id 
WHERE i.last_name LIKE :q OR i.first_name LIKE :q 
ORDER BY i.instructor_id DESC;
```

#### Select All Courses with Department Name (JOIN)
```sql
SELECT c.*, d.dept_name 
FROM tblcourses c 
LEFT JOIN tbldepartments d ON c.dept_id=d.dept_id 
WHERE c.course_code LIKE :q OR c.course_title LIKE :q 
ORDER BY c.course_id DESC;
```

#### Select All Rooms with Search
```sql
SELECT * FROM tblrooms 
WHERE room_code LIKE :q OR building LIKE :q 
ORDER BY room_id DESC;
```

#### Select All Terms with Search
```sql
SELECT * FROM tblterms 
WHERE term_code LIKE :q 
ORDER BY term_id DESC;
```

#### Select All Sections with Multiple JOINs
```sql
SELECT s.*, c.course_code, t.term_code, i.last_name AS instructor_name, r.room_code 
FROM tblsections s 
LEFT JOIN tblcourses c ON s.course_id=c.course_id 
LEFT JOIN tblterms t ON s.term_id=t.term_id 
LEFT JOIN tblinstructors i ON s.instructor_id=i.instructor_id 
LEFT JOIN tblrooms r ON s.room_id=r.room_id 
WHERE c.course_code LIKE :q OR s.section_code LIKE :q 
ORDER BY s.section_id DESC;
```

#### Select All Enrollments with Multiple JOINs
```sql
SELECT e.*, s.student_no, st.last_name AS student_last, sec.section_code, c.course_code 
FROM tblenrollments e 
LEFT JOIN tblstudents s ON e.student_id=s.student_id 
LEFT JOIN tblstudents st ON e.student_id=st.student_id 
LEFT JOIN tblsections sec ON e.section_id=sec.section_id 
LEFT JOIN tblcourses c ON sec.course_id=c.course_id 
WHERE s.student_no LIKE :q OR st.last_name LIKE :q 
ORDER BY e.enrollment_id DESC;
```

#### Select Single Record by ID (Used in Edit Forms)
```sql
-- Departments
SELECT * FROM tbldepartments WHERE dept_id=:id;

-- Programs
SELECT * FROM tblprograms WHERE program_id=:id;

-- Students
SELECT * FROM tblstudents WHERE student_id=:id;

-- Instructors
SELECT * FROM tblinstructors WHERE instructor_id=:id;

-- Courses
SELECT * FROM tblcourses WHERE course_id=:id;

-- Rooms
SELECT * FROM tblrooms WHERE room_id=:id;

-- Terms
SELECT * FROM tblterms WHERE term_id=:id;

-- Sections
SELECT * FROM tblsections WHERE section_id=:id;

-- Enrollments
SELECT * FROM tblenrollments WHERE enrollment_id=:id;
```

#### Select for Dropdown Lists
```sql
-- All Departments (for dropdowns)
SELECT * FROM tbldepartments ORDER BY dept_name;

-- All Programs (for dropdowns)
SELECT * FROM tblprograms ORDER BY program_name;

-- All Courses (for dropdowns)
SELECT * FROM tblcourses ORDER BY course_code;

-- All Terms (for dropdowns)
SELECT * FROM tblterms ORDER BY term_code;

-- All Instructors (for dropdowns)
SELECT * FROM tblinstructors ORDER BY last_name;

-- All Rooms (for dropdowns)
SELECT * FROM tblrooms ORDER BY room_code;
```

#### Health Check Query (Count Records)
```sql
SELECT COUNT(*) AS c FROM tbldepartments;
SELECT COUNT(*) AS c FROM tblprograms;
SELECT COUNT(*) AS c FROM tblstudents;
SELECT COUNT(*) AS c FROM tblinstructors;
SELECT COUNT(*) AS c FROM tblrooms;
SELECT COUNT(*) AS c FROM tblterms;
SELECT COUNT(*) AS c FROM tblcourses;
SELECT COUNT(*) AS c FROM tblcourse_prerequisites;
SELECT COUNT(*) AS c FROM tblsections;
SELECT COUNT(*) AS c FROM tblenrollments;
```

### 2.2 INSERT Statements

#### Insert Department
```sql
INSERT INTO tbldepartments (dept_code, dept_name) 
VALUES (:c, :n);
```

#### Insert Program
```sql
INSERT INTO tblprograms (program_code, program_name, dept_id) 
VALUES (:c, :n, :d);
```

#### Insert Student
```sql
INSERT INTO tblstudents (student_no, last_name, first_name, email, gender, birthdate, year_level, program_id) 
VALUES (:no, :ln, :fn, :em, :g, :bd, :yl, :pid);
```

#### Insert Instructor
```sql
INSERT INTO tblinstructors (last_name, first_name, email, dept_id) 
VALUES (:ln, :fn, :em, :d);
```

#### Insert Course
```sql
INSERT INTO tblcourses (course_code, course_title, units, lecture_hours, lab_hours, dept_id) 
VALUES (:c, :t, :u, :lh, :lab, :d);
```

#### Insert Course Prerequisite
```sql
INSERT INTO tblcourse_prerequisites (course_id, prereq_course_id) 
VALUES (:c, :p);
```

#### Insert Room
```sql
INSERT INTO tblrooms (room_code, building, capacity) 
VALUES (:c, :b, :cap);
```

#### Insert Term
```sql
INSERT INTO tblterms (term_code, start_date, end_date) 
VALUES (:c, :s, :e);
```

#### Insert Section
```sql
INSERT INTO tblsections (section_code, course_id, term_id, instructor_id, day_pattern, start_time, end_time, room_id, max_capacity) 
VALUES (:sc, :cid, :tid, :iid, :dp, :st, :et, :rid, :mc);
```

#### Insert Enrollment
```sql
INSERT INTO tblenrollments (student_id, section_id, date_enrolled, status, letter_grade) 
VALUES (:sid, :secid, :de, :s, :lg);
```

### 2.3 UPDATE Statements

#### Update Department
```sql
UPDATE tbldepartments 
SET dept_code=:c, dept_name=:n 
WHERE dept_id=:id;
```

#### Update Program
```sql
UPDATE tblprograms 
SET program_code=:c, program_name=:n, dept_id=:d 
WHERE program_id=:id;
```

#### Update Student
```sql
UPDATE tblstudents 
SET student_no=:no, last_name=:ln, first_name=:fn, email=:em, gender=:g, birthdate=:bd, year_level=:yl, program_id=:pid 
WHERE student_id=:id;
```

#### Update Instructor
```sql
UPDATE tblinstructors 
SET last_name=:ln, first_name=:fn, email=:em, dept_id=:d 
WHERE instructor_id=:id;
```

#### Update Course
```sql
UPDATE tblcourses 
SET course_code=:c, course_title=:t, units=:u, lecture_hours=:lh, lab_hours=:lab, dept_id=:d 
WHERE course_id=:id;
```

#### Update Room
```sql
UPDATE tblrooms 
SET room_code=:c, building=:b, capacity=:cap 
WHERE room_id=:id;
```

#### Update Term
```sql
UPDATE tblterms 
SET term_code=:c, start_date=:s, end_date=:e 
WHERE term_id=:id;
```

#### Update Section
```sql
UPDATE tblsections 
SET section_code=:sc, course_id=:cid, term_id=:tid, instructor_id=:iid, day_pattern=:dp, start_time=:st, end_time=:et, room_id=:rid, max_capacity=:mc 
WHERE section_id=:id;
```

#### Update Enrollment
```sql
UPDATE tblenrollments 
SET student_id=:sid, section_id=:secid, date_enrolled=:de, status=:s, letter_grade=:lg 
WHERE enrollment_id=:id;
```

### 2.4 DELETE Statements

#### Delete Department
```sql
DELETE FROM tbldepartments WHERE dept_id=:id;
```

#### Delete Program
```sql
DELETE FROM tblprograms WHERE program_id=:id;
```

#### Delete Student
```sql
DELETE FROM tblstudents WHERE student_id=:id;
```

#### Delete Instructor
```sql
DELETE FROM tblinstructors WHERE instructor_id=:id;
```

#### Delete Course
```sql
DELETE FROM tblcourses WHERE course_id=:id;
```

#### Delete Course Prerequisite
```sql
DELETE FROM tblcourse_prerequisites 
WHERE course_id=:c AND prereq_course_id=:p;
```

#### Delete Room
```sql
DELETE FROM tblrooms WHERE room_id=:id;
```

#### Delete Term
```sql
DELETE FROM tblterms WHERE term_id=:id;
```

#### Delete Section
```sql
DELETE FROM tblsections WHERE section_id=:id;
```

#### Delete Enrollment
```sql
DELETE FROM tblenrollments WHERE enrollment_id=:id;
```

---

## 3. SUMMARY STATISTICS

### Total SQL Statement Types:
- **CREATE TABLE**: 10 statements
- **ALTER TABLE**: 20+ statements (Primary Keys, Foreign Keys, Constraints)
- **SELECT**: 25+ statements (with various JOINs and WHERE clauses)
- **INSERT**: 10 statements (one for each main table)
- **UPDATE**: 9 statements
- **DELETE**: 10 statements

### Total: **100+ SQL Statements**

---

## 4. KEY FEATURES DEMONSTRATED

1. **Database Schema Design**: 10 normalized tables with proper relationships
2. **Referential Integrity**: Foreign key constraints ensure data consistency
3. **Data Retrieval**: Complex JOIN queries to retrieve related data
4. **Search Functionality**: LIKE queries with parameterized statements
5. **CRUD Operations**: Complete Create, Read, Update, Delete operations
6. **Security**: Prepared statements with parameterized queries to prevent SQL injection
7. **Data Relationships**: Multiple JOIN types (LEFT JOIN) to maintain referential integrity

---

## 5. PRESENTATION NOTES

### For AVP Recording:
1. Start with an overview of the database structure (10 tables)
2. Show CREATE TABLE statements for each table
3. Demonstrate foreign key relationships
4. Show SELECT statements with JOINs for data retrieval
5. Demonstrate INSERT, UPDATE, DELETE operations
6. Highlight security features (prepared statements)
7. End with summary statistics

### Key Points to Emphasize:
- Normalized database design
- Proper use of foreign keys
- Prepared statements for security
- Complex JOIN queries for data relationships
- Complete CRUD functionality

---
