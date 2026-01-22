<?php
// src/prerequisites.php - Prerequisite validation functions

/**
 * Get all prerequisites for a course
 */
function getCoursePrerequisites($pdo, int $courseId): array {
    $stmt = $pdo->prepare("
        SELECT cp.prereq_course_id, c.course_code, c.course_title 
        FROM tblcourse_prerequisites cp 
        JOIN tblcourses c ON cp.prereq_course_id = c.course_id 
        WHERE cp.course_id = :course_id
    ");
    $stmt->execute([':course_id' => $courseId]);
    return $stmt->fetchAll();
}

/**
 * Get all courses a student has completed (status = 'Completed' with passing grade)
 */
function getStudentCompletedCourses($pdo, int $studentId): array {
    $stmt = $pdo->prepare("
        SELECT DISTINCT c.course_id, c.course_code, c.course_title, e.letter_grade
        FROM tblenrollments e
        JOIN tblsections s ON e.section_id = s.section_id
        JOIN tblcourses c ON s.course_id = c.course_id
        WHERE e.student_id = :student_id 
        AND e.status = 'Completed'
        AND e.letter_grade IS NOT NULL
        AND e.letter_grade NOT IN ('F', 'INC', 'DRP', 'W')
    ");
    $stmt->execute([':student_id' => $studentId]);
    return $stmt->fetchAll();
}

/**
 * Check if a student has completed all prerequisites for a course
 * Returns array with 'passed' boolean and 'missing' array of missing prerequisites
 */
function checkPrerequisites($pdo, int $studentId, int $courseId): array {
    $prerequisites = getCoursePrerequisites($pdo, $courseId);
    
    // No prerequisites required
    if (empty($prerequisites)) {
        return ['passed' => true, 'missing' => [], 'message' => 'No prerequisites required'];
    }
    
    $completedCourses = getStudentCompletedCourses($pdo, $studentId);
    $completedIds = array_column($completedCourses, 'course_id');
    
    $missing = [];
    foreach ($prerequisites as $prereq) {
        if (!in_array($prereq['prereq_course_id'], $completedIds)) {
            $missing[] = $prereq;
        }
    }
    
    if (empty($missing)) {
        return ['passed' => true, 'missing' => [], 'message' => 'All prerequisites satisfied'];
    }
    
    $missingCodes = array_column($missing, 'course_code');
    return [
        'passed' => false, 
        'missing' => $missing,
        'message' => 'Missing prerequisites: ' . implode(', ', $missingCodes)
    ];
}

/**
 * Check if student is already enrolled in a section of the same course
 */
function isAlreadyEnrolled($pdo, int $studentId, int $sectionId): bool {
    // Get course for this section
    $stmt = $pdo->prepare("SELECT course_id FROM tblsections WHERE section_id = :section_id");
    $stmt->execute([':section_id' => $sectionId]);
    $section = $stmt->fetch();
    
    if (!$section) return false;
    
    // Check if student has active enrollment in any section of this course
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM tblenrollments e
        JOIN tblsections s ON e.section_id = s.section_id
        WHERE e.student_id = :student_id 
        AND s.course_id = :course_id
        AND e.status IN ('Enrolled', 'Completed')
    ");
    $stmt->execute([':student_id' => $studentId, ':course_id' => $section['course_id']]);
    
    return $stmt->fetchColumn() > 0;
}

/**
 * Get course ID from section ID
 */
function getCourseFromSection($pdo, int $sectionId): ?int {
    $stmt = $pdo->prepare("SELECT course_id FROM tblsections WHERE section_id = :section_id");
    $stmt->execute([':section_id' => $sectionId]);
    $result = $stmt->fetch();
    return $result ? $result['course_id'] : null;
}

/**
 * Validate enrollment with full checks
 */
function validateEnrollment($pdo, int $studentId, int $sectionId, bool $skipPrereqCheck = false): array {
    $errors = [];
    
    // Check if section exists
    $courseId = getCourseFromSection($pdo, $sectionId);
    if (!$courseId) {
        $errors[] = 'Invalid section selected';
        return ['valid' => false, 'errors' => $errors];
    }
    
    // Check if already enrolled
    if (isAlreadyEnrolled($pdo, $studentId, $sectionId)) {
        $errors[] = 'Student is already enrolled in this course';
    }
    
    // Check prerequisites
    if (!$skipPrereqCheck) {
        $prereqCheck = checkPrerequisites($pdo, $studentId, $courseId);
        if (!$prereqCheck['passed']) {
            $errors[] = $prereqCheck['message'];
        }
    }
    
    return [
        'valid' => empty($errors),
        'errors' => $errors
    ];
}
