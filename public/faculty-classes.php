<?php
// public/faculty-classes.php - Faculty My Classes Page
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/auth.php';
requireLogin();

$user = getCurrentUser();
$role = getUserRole();

// Only faculty and super_admin can access this page
if ($role !== ROLE_FACULTY && $role !== ROLE_SUPER_ADMIN) {
    include __DIR__ . '/../src/header.php';
    echo '<div class="error-box">This page is only for faculty members. Your role: ' . h($role) . '</div>';
    echo '<a href="index.php" class="btn secondary">← Back to Dashboard</a>';
    include __DIR__ . '/../src/footer.php';
    exit;
}

// Find instructor record linked to this faculty user
$instructorData = null;

// Try multiple email patterns to find the instructor
$emailPatterns = [
    $user['username'] . '@school.edu',
    $user['username'] . '@student.edu',
    strtolower(str_replace(' ', '', $user['full_name'])) . '@school.edu'
];

foreach ($emailPatterns as $email) {
    $stmt = $pdo->prepare("SELECT * FROM tblinstructors WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    $instructorData = $stmt->fetch();
    if ($instructorData) break;
}

// Also try matching by name
if (!$instructorData) {
    $nameParts = explode(' ', $user['full_name']);
    if (count($nameParts) >= 2) {
        $firstName = $nameParts[0];
        $lastName = $nameParts[count($nameParts)-1];
        $stmt = $pdo->prepare("SELECT * FROM tblinstructors WHERE first_name = :first AND last_name = :last LIMIT 1");
        $stmt->execute([':first' => $firstName, ':last' => $lastName]);
        $instructorData = $stmt->fetch();
    }
}

if (!$instructorData) {
    include __DIR__ . '/../src/header.php';
    ?>
    <div class="error-box">
        <strong>Account Not Linked</strong><br>
        Your faculty account is not linked to an instructor record in the system.
    </div>
    <div class="info-box" style="margin-top:16px">
        <strong>How to fix this:</strong><br>
        An administrator needs to create an instructor record with your email address.
        <br><br>
        <strong>Your account details:</strong><br>
        Username: <?= h($user['username']) ?><br>
        Full Name: <?= h($user['full_name']) ?><br>
        Expected email: <?= h($user['username']) ?>@school.edu
    </div>
    <div style="margin-top:20px">
        <a href="index.php" class="btn secondary">← Back to Dashboard</a>
        <?php if (hasPermission('manage_instructors')): ?>
        <a href="instructors.php" class="btn">Manage Instructors</a>
        <?php endif; ?>
    </div>
    <?php
    include __DIR__ . '/../src/footer.php';
    exit;
}

// Get all sections assigned to this instructor
$stmt = $pdo->prepare("SELECT s.*, c.course_code, c.course_title, c.units, t.term_code, t.start_date, r.room_code,
    (SELECT COUNT(*) FROM tblenrollments WHERE section_id = s.section_id AND status = 'Enrolled') as enrolled_count,
    (SELECT COUNT(*) FROM tblenrollments WHERE section_id = s.section_id AND status = 'Completed') as completed_count,
    (SELECT COUNT(*) FROM tblenrollments WHERE section_id = s.section_id AND status = 'Dropped') as dropped_count
    FROM tblsections s 
    LEFT JOIN tblcourses c ON s.course_id = c.course_id 
    LEFT JOIN tblterms t ON s.term_id = t.term_id 
    LEFT JOIN tblrooms r ON s.room_id = r.room_id
    WHERE s.instructor_id = :iid
    ORDER BY t.start_date DESC, c.course_code");
$stmt->execute([':iid' => $instructorData['instructor_id']]);
$mySections = $stmt->fetchAll();

$totalStudents = 0;
$totalSections = count($mySections);
foreach ($mySections as $sec) {
    $totalStudents += $sec['enrolled_count'];
}

include __DIR__ . '/../src/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
    <h2 style="margin: 0;"><i class="fas fa-book"></i> My Teaching Schedule</h2>
    <div style="display: flex; gap: 16px; font-size: 14px; color: var(--text-secondary);">
        <span><strong><?= $totalSections ?></strong> Classes</span>
        <span><strong><?= $totalStudents ?></strong> Students</span>
        <span><strong><?= $totalSections > 0 ? round($totalStudents / $totalSections) : 0 ?></strong> Avg/Class</span>
    </div>
</div>

<?php if (empty($mySections)): ?>
<div class="info-box">
    <strong><i class="fas fa-book"></i> No Classes Assigned</strong><br>
    You don't have any classes assigned to you yet.
</div>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Course</th>
            <th>Section</th>
            <th>Term</th>
            <th>Schedule</th>
            <th>Room</th>
            <th>Enrolled</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($mySections as $sec): ?>
        <tr>
            <td>
                <strong><?= h($sec['course_code']) ?></strong><br>
                <small><?= h($sec['course_title']) ?></small>
            </td>
            <td><?= h($sec['section_code']) ?></td>
            <td><?= h($sec['term_code'] ?? 'TBA') ?></td>
            <td>
                <?= h($sec['day_pattern'] ?? 'TBA') ?><br>
                <small><?= $sec['start_time'] ? date('g:ia', strtotime($sec['start_time'])) . '-' . date('g:ia', strtotime($sec['end_time'])) : '' ?></small>
            </td>
            <td><?= h($sec['room_code'] ?? 'TBA') ?></td>
            <td>
                <span class="badge success"><?= $sec['enrolled_count'] ?></span>
            </td>
            <td class="actions">
                <a href="enrollments.php?action=bulk_grade&section_id=<?= $sec['section_id'] ?>" class="btn sm"><i class="fas fa-pen"></i> Grades</a>
                <a href="enrollments.php?section_id=<?= $sec['section_id'] ?>" class="btn sm secondary"><i class="fas fa-file-alt"></i> Roster</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php include __DIR__ . '/../src/footer.php'; ?>
