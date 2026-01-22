<?php
// public/process.php - Full Process Workflow Demo
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/prerequisites.php';

// Handle AJAX count requests for dashboard
if (isset($_GET['action']) && $_GET['action'] === 'count') {
    header('Content-Type: application/json');
    requireLogin();
    
    $table = $_GET['table'] ?? '';
    $tableMap = [
        'students' => 'tblstudents',
        'courses' => 'tblcourses',
        'instructors' => 'tblinstructors',
        'enrollments' => 'tblenrollments',
        'departments' => 'tbldepartments',
        'programs' => 'tblprograms',
        'sections' => 'tblsections',
        'terms' => 'tblterms',
        'rooms' => 'tblrooms',
        'prerequisites' => 'tblcourse_prerequisites',
    ];
    
    if (isset($tableMap[$table])) {
        $count = $pdo->query("SELECT COUNT(*) FROM " . $tableMap[$table])->fetchColumn();
        echo json_encode(['count' => $count]);
    } else {
        echo json_encode(['error' => 'Invalid table']);
    }
    exit;
}

requireLogin();

$step = $_GET['step'] ?? 'overview';
$message = $_SESSION['process_message'] ?? null;
unset($_SESSION['process_message']);

// Handle enrollment submission before any output
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $step === 'step4' && hasPermission('manage_enrollments')) {
    $student_id = $_GET['student_id'] ?? null;
    $section_id = $_GET['section_id'] ?? null;
    requireCSRF();
    $pdo->prepare('INSERT INTO tblenrollments (student_id, section_id, date_enrolled, status) VALUES (:sid, :secid, :date, :status)')
        ->execute([':sid' => $student_id, ':secid' => $section_id, ':date' => date('Y-m-d'), ':status' => 'Enrolled']);
    logAudit($_SESSION['user_id'], 'create', 'tblenrollments', $pdo->lastInsertId(), "Enrolled student $student_id in section $section_id via process workflow");
    $_SESSION['process_message'] = "Successfully enrolled in section!";
    header('Location: process.php?step=step5');
    exit;
}

include __DIR__ . '/../src/header.php';
?>

<div style="display:flex;gap:8px;margin-bottom:24px;flex-wrap:wrap">
    <a class="btn <?= $step === 'overview' ? '' : 'secondary' ?>" href="process.php?step=overview">Overview</a>
    <a class="btn <?= $step === 'step1' ? '' : 'secondary' ?>" href="process.php?step=step1">1. Student Entry</a>
    <a class="btn <?= $step === 'step2' ? '' : 'secondary' ?>" href="process.php?step=step2">2. Course Selection</a>
    <a class="btn <?= $step === 'step3' ? '' : 'secondary' ?>" href="process.php?step=step3">3. Prerequisite Check</a>
    <a class="btn <?= $step === 'step4' ? '' : 'secondary' ?>" href="process.php?step=step4">4. Enrollment</a>
    <a class="btn <?= $step === 'step5' ? '' : 'secondary' ?>" href="process.php?step=step5">5. Reports</a>
</div>

<?php if ($message): ?>
    <div style="background:#e8f5e9;color:#2e7d32;padding:12px;border-radius:6px;margin-bottom:16px"><?= h($message) ?></div>
<?php endif; ?>

<?php if ($step === 'overview'): ?>
<div style="background:var(--bg-secondary);padding:24px;border-radius:8px;border:1px solid var(--border)">
    <h3 style="margin-top:0">Enrollment Process Overview</h3>
    <p>This workflow demonstrates the complete enrollment process from student registration to final reporting.</p>
    
    <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:16px;margin-top:24px">
        <div style="text-align:center;padding:16px;background:var(--bg-tertiary);border-radius:8px">
            <div style="font-size:32px;margin-bottom:8px"><i class="fas fa-clipboard-list" style="color: #2563eb;"></i></div>
            <strong>Step 1</strong>
            <p style="font-size:13px;color:var(--text-muted);margin:8px 0 0">Student Entry</p>
        </div>
        <div style="text-align:center;padding:16px;background:var(--bg-tertiary);border-radius:8px">
            <div style="font-size:32px;margin-bottom:8px"><i class="fas fa-clipboard-list" style="color: #2563eb;"></i></div>
            <strong>Step 2</strong>
            <p style="font-size:13px;color:var(--text-muted);margin:8px 0 0">Course Selection</p>
        </div>
        <div style="text-align:center;padding:16px;background:var(--bg-tertiary);border-radius:8px">
            <div style="font-size:32px;margin-bottom:8px"><i class="fas fa-check-circle" style="color: #10b981;"></i></div>
            <strong>Step 3</strong>
            <p style="font-size:13px;color:var(--text-muted);margin:8px 0 0">Prerequisite Check</p>
        </div>
        <div style="text-align:center;padding:16px;background:var(--bg-tertiary);border-radius:8px">
            <div style="font-size:32px;margin-bottom:8px"><i class="fas fa-sticky-note"></i></div>
            <strong>Step 4</strong>
            <p style="font-size:13px;color:var(--text-muted);margin:8px 0 0">Enrollment</p>
        </div>
        <div style="text-align:center;padding:16px;background:var(--bg-tertiary);border-radius:8px">
            <div style="font-size:32px;margin-bottom:8px"><i class="fas fa-chart-bar" style="color: #10b981;"></i></div>
            <strong>Step 5</strong>
            <p style="font-size:13px;color:var(--text-muted);margin:8px 0 0">Reports</p>
        </div>
    </div>
    
    <div style="margin-top:24px;text-align:center">
        <a class="btn" href="process.php?step=step1">Start Process →</a>
    </div>
</div>

<?php elseif ($step === 'step1'): ?>
<div style="background:var(--bg-secondary);padding:24px;border-radius:8px;border:1px solid var(--border)">
    <h3 style="margin-top:0">Step 1: Student Entry</h3>
    <p>Register a new student or select an existing student to proceed with enrollment.</p>
    
    <?php
    $students = $pdo->query('SELECT s.*, p.program_name FROM tblstudents s LEFT JOIN tblprograms p ON s.program_id = p.program_id ORDER BY s.last_name LIMIT 10')->fetchAll();
    ?>
    
    <h4>Recent Students</h4>
    <table class="interactive">
        <tr><th>Student No</th><th>Name</th><th>Program</th><th>Action</th></tr>
        <?php foreach ($students as $s): ?>
        <tr>
            <td><?= h($s['student_no']) ?></td>
            <td><?= h($s['last_name']) ?>, <?= h($s['first_name']) ?></td>
            <td><?= h($s['program_name'] ?? 'N/A') ?></td>
            <td><a class="btn ghost" href="process.php?step=step2&student_id=<?= $s['student_id'] ?>">Select →</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
    
    <?php if (hasPermission('manage_students')): ?>
    <div style="margin-top:16px">
        <a class="btn" href="students.php?action=add">+ Add New Student</a>
    </div>
    <?php endif; ?>
</div>

<?php elseif ($step === 'step2'): ?>
<?php
$student_id = $_GET['student_id'] ?? null;
$student = null;
if ($student_id) {
    $stmt = $pdo->prepare('SELECT s.*, p.program_name FROM tblstudents s LEFT JOIN tblprograms p ON s.program_id = p.program_id WHERE s.student_id = :id');
    $stmt->execute([':id' => $student_id]);
    $student = $stmt->fetch();
}
?>
<div style="background:var(--bg-secondary);padding:24px;border-radius:8px;border:1px solid var(--border)">
    <h3 style="margin-top:0">Step 2: Course Selection</h3>
    
    <?php if ($student): ?>
    <div style="background:var(--bg-tertiary);padding:16px;border-radius:6px;margin-bottom:16px">
        <strong>Selected Student:</strong> <?= h($student['student_no']) ?> - <?= h($student['last_name']) ?>, <?= h($student['first_name']) ?>
        <br><small>Program: <?= h($student['program_name'] ?? 'N/A') ?></small>
    </div>
    
    <h4>Available Sections</h4>
    <?php
    $sections = $pdo->query('SELECT s.*, c.course_code, c.course_title, c.course_id, t.term_code, i.last_name as instructor FROM tblsections s 
        LEFT JOIN tblcourses c ON s.course_id = c.course_id 
        LEFT JOIN tblterms t ON s.term_id = t.term_id 
        LEFT JOIN tblinstructors i ON s.instructor_id = i.instructor_id 
        ORDER BY c.course_code LIMIT 15')->fetchAll();
    ?>
    <table class="interactive">
        <tr><th>Section</th><th>Course</th><th>Term</th><th>Instructor</th><th>Schedule</th><th>Action</th></tr>
        <?php foreach ($sections as $sec): ?>
        <tr>
            <td><?= h($sec['section_code']) ?></td>
            <td><?= h($sec['course_code']) ?> - <?= h($sec['course_title']) ?></td>
            <td><?= h($sec['term_code']) ?></td>
            <td><?= h($sec['instructor']) ?></td>
            <td><?= h($sec['day_pattern']) ?> <?= h($sec['start_time']) ?>-<?= h($sec['end_time']) ?></td>
            <td><a class="btn ghost" href="process.php?step=step3&student_id=<?= $student_id ?>&section_id=<?= $sec['section_id'] ?>&course_id=<?= $sec['course_id'] ?>">Check Prerequisites →</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php else: ?>
    <p style="color:var(--danger)">Please select a student first.</p>
    <a class="btn" href="process.php?step=step1">← Back to Step 1</a>
    <?php endif; ?>
</div>

<?php elseif ($step === 'step3'): ?>
<?php
$student_id = $_GET['student_id'] ?? null;
$section_id = $_GET['section_id'] ?? null;
$course_id = $_GET['course_id'] ?? null;

$student = $section = $course = null;
$prereqCheck = ['passed' => true, 'missing' => [], 'message' => 'No prerequisites required'];

if ($student_id) {
    $stmt = $pdo->prepare('SELECT * FROM tblstudents WHERE student_id = :id');
    $stmt->execute([':id' => $student_id]);
    $student = $stmt->fetch();
}
if ($section_id) {
    $stmt = $pdo->prepare('SELECT s.*, c.course_code, c.course_title FROM tblsections s LEFT JOIN tblcourses c ON s.course_id = c.course_id WHERE s.section_id = :id');
    $stmt->execute([':id' => $section_id]);
    $section = $stmt->fetch();
}
if ($course_id && $student_id) {
    $prereqCheck = checkPrerequisites($pdo, $student_id, $course_id);
}
?>
<div style="background:var(--bg-secondary);padding:24px;border-radius:8px;border:1px solid var(--border)">
    <h3 style="margin-top:0">Step 3: Prerequisite Validation</h3>
    
    <?php if ($student && $section): ?>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
        <div style="background:var(--bg-tertiary);padding:16px;border-radius:6px">
            <strong>Student:</strong> <?= h($student['student_no']) ?> - <?= h($student['last_name']) ?>, <?= h($student['first_name']) ?>
        </div>
        <div style="background:var(--bg-tertiary);padding:16px;border-radius:6px">
            <strong>Course:</strong> <?= h($section['course_code']) ?> - <?= h($section['course_title']) ?>
        </div>
    </div>
    
    <h4>Prerequisite Check Result</h4>
    <?php if ($prereqCheck['passed']): ?>
    <div style="background:#e8f5e9;color:#2e7d32;padding:16px;border-radius:6px;margin-bottom:16px">
        <i class="fas fa-check-circle"></i> <strong>Prerequisites Satisfied!</strong><br>
        <?= h($prereqCheck['message']) ?>
    </div>
    <a class="btn" href="process.php?step=step4&student_id=<?= $student_id ?>&section_id=<?= $section_id ?>">Proceed to Enrollment →</a>
    <?php else: ?>
    <div style="background:#ffebee;color:#c62828;padding:16px;border-radius:6px;margin-bottom:16px">
        <i class="fas fa-times-circle"></i> <strong>Prerequisites Not Met</strong><br>
        <?= h($prereqCheck['message']) ?>
    </div>
    
    <h4>Missing Prerequisites:</h4>
    <ul>
        <?php foreach ($prereqCheck['missing'] as $missing): ?>
        <li><?= h($missing['course_code']) ?> - <?= h($missing['course_title']) ?></li>
        <?php endforeach; ?>
    </ul>
    
    <p style="margin-top:16px">The student must complete the above courses before enrolling in <?= h($section['course_code']) ?>.</p>
    <a class="btn secondary" href="process.php?step=step2&student_id=<?= $student_id ?>">← Select Different Course</a>
    <?php if (hasPermission('manage_enrollments')): ?>
    <a class="btn danger" href="process.php?step=step4&student_id=<?= $student_id ?>&section_id=<?= $section_id ?>&override=1" onclick="return confirm('Override prerequisite check? This should only be done with proper authorization.')">Override & Proceed →</a>
    <?php endif; ?>
    <?php endif; ?>
    <?php else: ?>
    <p style="color:var(--danger)">Missing student or section information.</p>
    <a class="btn" href="process.php?step=step1">← Start Over</a>
    <?php endif; ?>
</div>

<?php elseif ($step === 'step4'): ?>
<?php
$student_id = $_GET['student_id'] ?? null;
$section_id = $_GET['section_id'] ?? null;
$override = $_GET['override'] ?? false;

$student = $section = null;
if ($student_id) {
    $stmt = $pdo->prepare('SELECT * FROM tblstudents WHERE student_id = :id');
    $stmt->execute([':id' => $student_id]);
    $student = $stmt->fetch();
}
if ($section_id) {
    $stmt = $pdo->prepare('SELECT s.*, c.course_code, c.course_title FROM tblsections s LEFT JOIN tblcourses c ON s.course_id = c.course_id WHERE s.section_id = :id');
    $stmt->execute([':id' => $section_id]);
    $section = $stmt->fetch();
}
?>
<div style="background:var(--bg-secondary);padding:24px;border-radius:8px;border:1px solid var(--border)">
    <h3 style="margin-top:0">Step 4: Confirm Enrollment</h3>
    
    <?php if ($student && $section && hasPermission('manage_enrollments')): ?>
    <div style="background:var(--bg-tertiary);padding:24px;border-radius:8px;margin-bottom:16px">
        <h4 style="margin-top:0">Enrollment Summary</h4>
        <table style="width:100%">
            <tr><td style="width:150px"><strong>Student:</strong></td><td><?= h($student['student_no']) ?> - <?= h($student['last_name']) ?>, <?= h($student['first_name']) ?></td></tr>
            <tr><td><strong>Course:</strong></td><td><?= h($section['course_code']) ?> - <?= h($section['course_title']) ?></td></tr>
            <tr><td><strong>Section:</strong></td><td><?= h($section['section_code']) ?></td></tr>
            <tr><td><strong>Date:</strong></td><td><?= date('Y-m-d') ?></td></tr>
            <tr><td><strong>Status:</strong></td><td>Enrolled</td></tr>
        </table>
    </div>
    
    <form method="post">
        <?= csrfField() ?>
        <button class="btn" type="submit"><i class="fas fa-check-circle"></i> Confirm Enrollment</button>
        <a class="btn secondary" href="process.php?step=step2&student_id=<?= $student_id ?>">← Back</a>
    </form>
    <?php else: ?>
    <p style="color:var(--danger)">Missing information or insufficient permissions.</p>
    <a class="btn" href="process.php?step=step1">← Start Over</a>
    <?php endif; ?>
</div>

<?php elseif ($step === 'step5'): ?>
<div style="background:var(--bg-secondary);padding:24px;border-radius:8px;border:1px solid var(--border)">
    <h3 style="margin-top:0">Step 5: Reports & Summary</h3>
    
    <h4>Recent Enrollments</h4>
    <?php
    $enrollments = $pdo->query('SELECT e.*, s.student_no, st.last_name, st.first_name, sec.section_code, c.course_code 
        FROM tblenrollments e 
        LEFT JOIN tblstudents s ON e.student_id = s.student_id 
        LEFT JOIN tblstudents st ON e.student_id = st.student_id 
        LEFT JOIN tblsections sec ON e.section_id = sec.section_id 
        LEFT JOIN tblcourses c ON sec.course_id = c.course_id 
        ORDER BY e.date_enrolled DESC, e.enrollment_id DESC LIMIT 10')->fetchAll();
    ?>
    <table class="interactive">
        <tr><th>Date</th><th>Student</th><th>Course</th><th>Section</th><th>Status</th></tr>
        <?php foreach ($enrollments as $e): ?>
        <tr>
            <td><?= h($e['date_enrolled']) ?></td>
            <td><?= h($e['student_no']) ?> - <?= h($e['last_name']) ?></td>
            <td><?= h($e['course_code']) ?></td>
            <td><?= h($e['section_code']) ?></td>
            <td><?= h($e['status']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    
    <div style="margin-top:24px;display:flex;gap:12px">
        <a class="btn" href="process.php?step=step1"><i class="fas fa-redo"></i> Start New Enrollment</a>
        <a class="btn secondary" href="enrollments.php">View All Enrollments</a>
        <?php if (hasPermission('export_data')): ?>
        <a class="btn secondary" href="enrollments.php?action=export&format=pdf">Export PDF Report</a>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../src/footer.php'; ?>
