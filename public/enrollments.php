<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/prerequisites.php';

// Students can only view, Faculty/Admin can manage
$canManage = hasPermission('manage_enrollments');
$action = $_GET['action'] ?? 'list';

// ========================================
// STUDENT SELF-ENROLLMENT
// ========================================

if($action === 'self_enroll' && isStudent()){
    $user = getCurrentUser();
    $errors = []; $success = [];
    
    // Find the student record linked to this user (with program and department info)
    $stmt = $pdo->prepare("SELECT s.*, p.program_name, p.dept_id, d.dept_name 
        FROM tblstudents s 
        LEFT JOIN tblprograms p ON s.program_id = p.program_id 
        LEFT JOIN tbldepartments d ON p.dept_id = d.dept_id
        WHERE s.student_no = :username OR s.email = :email LIMIT 1");
    $stmt->execute([':username' => $user['username'], ':email' => $user['username'] . '@student.edu']);
    $studentData = $stmt->fetch();
    
    if (!$studentData) {
        include __DIR__ . '/../src/header.php';
        echo '<div class="error-box">Your account is not linked to a student record. Please contact the registrar.</div>';
        echo '<a href="enrollments.php" class="btn secondary">← Back to My Enrollments</a>';
        include __DIR__ . '/../src/footer.php';
        exit;
    }
    
    $section_id = $_GET['section_id'] ?? $_POST['section_id'] ?? null;
    $studentDeptId = $studentData['dept_id'];
    
    // Get sections already enrolled in
    $enrolledStmt = $pdo->prepare("SELECT section_id FROM tblenrollments WHERE student_id = :sid");
    $enrolledStmt->execute([':sid' => $studentData['student_id']]);
    $enrolledSections = $enrolledStmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Build query for available sections - ONLY from student's department
    $params = [];
    $sectionsQuery = "SELECT s.*, c.course_code, c.course_title, c.units, c.dept_id as course_dept_id,
        t.term_code, t.start_date, t.end_date,
        i.last_name AS instructor_name, i.first_name AS instructor_first, r.room_code,
        (SELECT COUNT(*) FROM tblenrollments WHERE section_id = s.section_id AND status = 'Enrolled') as enrolled_count
        FROM tblsections s 
        LEFT JOIN tblcourses c ON s.course_id = c.course_id 
        LEFT JOIN tblterms t ON s.term_id = t.term_id 
        LEFT JOIN tblinstructors i ON s.instructor_id = i.instructor_id
        LEFT JOIN tblrooms r ON s.room_id = r.room_id
        WHERE 1=1";
    
    // Filter by student's department
    if ($studentDeptId) {
        $sectionsQuery .= " AND c.dept_id = :dept_id";
        $params[':dept_id'] = $studentDeptId;
    }
    
    // Exclude already enrolled sections
    if (!empty($enrolledSections)) {
        $placeholders = [];
        foreach ($enrolledSections as $idx => $secId) {
            $key = ":enrolled_$idx";
            $placeholders[] = $key;
            $params[$key] = $secId;
        }
        $sectionsQuery .= " AND s.section_id NOT IN (" . implode(',', $placeholders) . ")";
    }
    
    $sectionsQuery .= " ORDER BY c.course_code, s.section_code";
    
    $sectionsStmt = $pdo->prepare($sectionsQuery);
    $sectionsStmt->execute($params);
    $availableSections = $sectionsStmt->fetchAll();
    
    // Handle enrollment submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $section_id) {
        requireCSRF();
        
        // Verify section exists, is available, and is in student's department
        $secStmt = $pdo->prepare("SELECT s.*, c.course_code, c.course_title, c.units, c.dept_id,
            (SELECT COUNT(*) FROM tblenrollments WHERE section_id = s.section_id AND status = 'Enrolled') as enrolled_count
            FROM tblsections s 
            LEFT JOIN tblcourses c ON s.course_id = c.course_id 
            WHERE s.section_id = :sid");
        $secStmt->execute([':sid' => $section_id]);
        $section = $secStmt->fetch();
        
        if (!$section) {
            $errors[] = 'Section not found';
        } elseif ($studentDeptId && $section['dept_id'] != $studentDeptId) {
            $errors[] = 'You can only enroll in courses from your department';
        } else {
            // Check if already enrolled
            $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM tblenrollments WHERE student_id = :sid AND section_id = :secid");
            $checkStmt->execute([':sid' => $studentData['student_id'], ':secid' => $section_id]);
            if ($checkStmt->fetchColumn() > 0) {
                $errors[] = 'You are already enrolled in this section';
            }
            
            // Check capacity
            if (empty($errors) && $section['max_capacity'] && $section['enrolled_count'] >= $section['max_capacity']) {
                $errors[] = 'This section is full (capacity: ' . $section['max_capacity'] . ')';
            }
            
            // Check prerequisites
            if (empty($errors)) {
                $validation = validateEnrollment($pdo, $studentData['student_id'], $section_id, false);
                if (!$validation['valid']) {
                    foreach ($validation['errors'] as $err) {
                        $errors[] = $err;
                    }
                }
            }
            
            // Enroll the student
            if (empty($errors)) {
                $pdo->prepare('INSERT INTO tblenrollments (student_id, section_id, date_enrolled, status) VALUES (:sid, :secid, :de, :st)')
                    ->execute([
                        ':sid' => $studentData['student_id'],
                        ':secid' => $section_id,
                        ':de' => date('Y-m-d'),
                        ':st' => 'Enrolled'
                    ]);
                logAudit($_SESSION['user_id'], 'self_enroll', 'tblenrollments', $pdo->lastInsertId(), 
                    "Student self-enrolled in {$section['course_code']} section {$section_id}");
                $success[] = "Successfully enrolled in {$section['course_code']} - {$section['course_title']}!";
                
                // Refresh available sections
                $enrolledStmt->execute([':sid' => $studentData['student_id']]);
                $enrolledSections = $enrolledStmt->fetchAll(PDO::FETCH_COLUMN);
                
                // Rebuild query
                $params = [];
                $sectionsQuery = "SELECT s.*, c.course_code, c.course_title, c.units, c.dept_id as course_dept_id,
                    t.term_code, t.start_date, t.end_date,
                    i.last_name AS instructor_name, i.first_name AS instructor_first, r.room_code,
                    (SELECT COUNT(*) FROM tblenrollments WHERE section_id = s.section_id AND status = 'Enrolled') as enrolled_count
                    FROM tblsections s 
                    LEFT JOIN tblcourses c ON s.course_id = c.course_id 
                    LEFT JOIN tblterms t ON s.term_id = t.term_id 
                    LEFT JOIN tblinstructors i ON s.instructor_id = i.instructor_id
                    LEFT JOIN tblrooms r ON s.room_id = r.room_id
                    WHERE 1=1";
                
                if ($studentDeptId) {
                    $sectionsQuery .= " AND c.dept_id = :dept_id";
                    $params[':dept_id'] = $studentDeptId;
                }
                
                if (!empty($enrolledSections)) {
                    $placeholders = [];
                    foreach ($enrolledSections as $idx => $secId) {
                        $key = ":enrolled_$idx";
                        $placeholders[] = $key;
                        $params[$key] = $secId;
                    }
                    $sectionsQuery .= " AND s.section_id NOT IN (" . implode(',', $placeholders) . ")";
                }
                
                $sectionsQuery .= " ORDER BY c.course_code, s.section_code";
                $sectionsStmt = $pdo->prepare($sectionsQuery);
                $sectionsStmt->execute($params);
                $availableSections = $sectionsStmt->fetchAll();
            }
        }
    }
    
    include __DIR__ . '/../src/header.php';
    
    if ($errors) echo '<div class="error-box">' . implode('<br>', array_map('h', $errors)) . '</div>';
    if ($success) echo '<div class="success-box">' . implode('<br>', array_map('h', $success)) . '</div>';
    ?>
    
    <div class="page-actions">
        <a href="enrollments.php" class="btn secondary">← Back to My Enrollments</a>
    </div>
    
    <div class="enroll-info-card">
        <div class="enroll-info-icon"><i class="fas fa-graduation-cap"></i></div>
        <div class="enroll-info-content">
            <h3>Course Enrollment</h3>
            <p>Showing courses available for <strong><?= h($studentData['dept_name'] ?? 'your department') ?></strong></p>
            <p class="text-muted">Select a section below to enroll. Prerequisites are checked automatically.</p>
        </div>
    </div>
    
    <?php if (empty($availableSections)): ?>
    <div class="empty-state-card">
        <div class="empty-icon"><i class="fas fa-inbox"></i></div>
        <h3>No Available Sections</h3>
        <p>There are no sections available for enrollment at this time.</p>
        <p class="text-muted">You may have already enrolled in all available sections, or no sections are currently open for your department.</p>
    </div>
    <?php else: ?>
    <div class="enroll-sections-grid">
        <?php foreach ($availableSections as $sec): 
            $isFull = $sec['max_capacity'] && $sec['enrolled_count'] >= $sec['max_capacity'];
            $spotsLeft = $sec['max_capacity'] ? ($sec['max_capacity'] - $sec['enrolled_count']) : null;
        ?>
        <div class="enroll-card <?= $isFull ? 'full' : '' ?>">
            <div class="enroll-card-header">
                <span class="enroll-course-code"><?= h($sec['course_code']) ?></span>
                <span class="enroll-section-badge">Section <?= h($sec['section_code']) ?></span>
            </div>
            <div class="enroll-card-body">
                <h4 class="enroll-course-title"><?= h($sec['course_title']) ?></h4>
                <div class="enroll-details">
                    <div class="enroll-detail-row">
                        <span class="enroll-detail-icon"><i class="fas fa-calendar"></i></span>
                        <span><?= h($sec['term_code'] ?? 'TBA') ?></span>
                    </div>
                    <div class="enroll-detail-row">
                        <span class="enroll-detail-icon"><i class="fas fa-book"></i></span>
                        <span><?= h($sec['units'] ?? '—') ?> units</span>
                    </div>
                    <div class="enroll-detail-row">
                        <span class="enroll-detail-icon"><i class="fas fa-history"></i></span>
                        <span><?= h($sec['day_pattern'] ?? 'TBA') ?> <?= $sec['start_time'] ? h(date('g:ia', strtotime($sec['start_time']))) . ' - ' . h(date('g:ia', strtotime($sec['end_time']))) : '' ?></span>
                    </div>
                    <div class="enroll-detail-row">
                        <span class="enroll-detail-icon"><i class="fas fa-school"></i></span>
                        <span><?= h($sec['room_code'] ?? 'TBA') ?></span>
                    </div>
                    <?php if ($sec['instructor_name']): ?>
                    <div class="enroll-detail-row">
                        <span class="enroll-detail-icon"><i class="fas fa-chalkboard-user"></i></span>
                        <span><?= h($sec['instructor_name']) ?>, <?= h($sec['instructor_first']) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="enroll-capacity <?= $isFull ? 'full' : ($spotsLeft && $spotsLeft <= 5 ? 'low' : '') ?>">
                    <?php if ($isFull): ?>
                        <span><i class="fas fa-times-circle"></i> Section Full</span>
                    <?php elseif ($sec['max_capacity']): ?>
                        <span><i class="fas fa-users"></i> <?= $sec['enrolled_count'] ?>/<?= $sec['max_capacity'] ?> enrolled</span>
                        <?php if ($spotsLeft <= 5): ?>
                            <span class="spots-warning">(<?= $spotsLeft ?> spots left)</span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span><i class="fas fa-users"></i> <?= $sec['enrolled_count'] ?> enrolled</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="enroll-card-footer">
                <?php if ($isFull): ?>
                    <button class="btn secondary" disabled>Section Full</button>
                <?php else: ?>
                    <form method="post" onsubmit="return confirm('Enroll in <?= h($sec['course_code']) ?>?')">
                        <?= csrfField() ?>
                        <input type="hidden" name="section_id" value="<?= h($sec['section_id']) ?>">
                        <button type="submit" class="btn success"><i class="fas fa-check"></i> Enroll</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <style>
    .enroll-info-card {
        display: flex;
        align-items: center;
        gap: 20px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 24px;
        border-radius: var(--radius-lg);
        margin-bottom: 24px;
    }
    .enroll-info-icon {
        font-size: 48px;
        flex-shrink: 0;
    }
    .enroll-info-content h3 {
        margin: 0 0 8px 0;
        font-size: 20px;
    }
    .enroll-info-content p {
        margin: 0;
        opacity: 0.9;
    }
    .enroll-info-content .text-muted {
        opacity: 0.7;
        font-size: 13px;
        margin-top: 4px;
    }
    
    .empty-state-card {
        text-align: center;
        padding: 60px 40px;
        background: var(--bg-secondary);
        border-radius: var(--radius-lg);
        border: 1px solid var(--border-color);
    }
    .empty-state-card .empty-icon {
        font-size: 64px;
        margin-bottom: 16px;
    }
    .empty-state-card h3 {
        margin: 0 0 8px 0;
        color: var(--text-primary);
    }
    .empty-state-card p {
        margin: 0;
        color: var(--text-secondary);
    }
    .empty-state-card .text-muted {
        font-size: 13px;
        margin-top: 8px;
    }
    
    .enroll-sections-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 20px;
    }
    
    .enroll-card {
        background: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .enroll-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }
    .enroll-card.full {
        opacity: 0.6;
    }
    
    .enroll-card-header {
        background: var(--primary);
        color: white;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .enroll-course-code {
        font-size: 18px;
        font-weight: 700;
    }
    .enroll-section-badge {
        background: rgba(255,255,255,0.2);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .enroll-card-body {
        padding: 20px;
        flex: 1;
    }
    .enroll-course-title {
        margin: 0 0 16px 0;
        font-size: 16px;
        font-weight: 600;
        color: var(--text-primary);
        line-height: 1.4;
    }
    
    .enroll-details {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .enroll-detail-row {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        color: var(--text-secondary);
    }
    .enroll-detail-icon {
        width: 20px;
        text-align: center;
        flex-shrink: 0;
    }
    
    .enroll-capacity {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid var(--border-color);
        font-size: 13px;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .enroll-capacity.full {
        color: var(--danger);
    }
    .enroll-capacity.low {
        color: var(--warning);
    }
    .spots-warning {
        font-weight: 600;
    }
    
    .enroll-card-footer {
        padding: 16px 20px;
        background: var(--bg-tertiary);
        border-top: 1px solid var(--border-color);
    }
    .enroll-card-footer form {
        margin: 0;
    }
    .enroll-card-footer .btn {
        width: 100%;
    }
    </style>
    
    <?php
    include __DIR__ . '/../src/footer.php';
    exit;
}

// ========================================
// STUDENT DROP ENROLLMENT
// ========================================

if($action === 'drop' && isStudent()){
    $user = getCurrentUser();
    $enrollment_id = $_GET['id'] ?? null;
    
    if (!$enrollment_id) {
        header('Location: enrollments.php');
        exit;
    }
    
    // Find the student record
    $stmt = $pdo->prepare("SELECT student_id FROM tblstudents WHERE student_no = :username OR email = :email LIMIT 1");
    $stmt->execute([':username' => $user['username'], ':email' => $user['username'] . '@student.edu']);
    $studentData = $stmt->fetch();
    
    if (!$studentData) {
        header('Location: enrollments.php');
        exit;
    }
    
    // Verify this enrollment belongs to the student
    $checkStmt = $pdo->prepare("SELECT e.*, c.course_code, c.course_title FROM tblenrollments e 
        LEFT JOIN tblsections s ON e.section_id = s.section_id
        LEFT JOIN tblcourses c ON s.course_id = c.course_id
        WHERE e.enrollment_id = :eid AND e.student_id = :sid AND e.status = 'Enrolled'");
    $checkStmt->execute([':eid' => $enrollment_id, ':sid' => $studentData['student_id']]);
    $enrollment = $checkStmt->fetch();
    
    if (!$enrollment) {
        $_SESSION['flash_error'] = 'Enrollment not found or cannot be dropped';
        header('Location: enrollments.php');
        exit;
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        requireCSRF();
        
        // Update status to Dropped
        $pdo->prepare("UPDATE tblenrollments SET status = 'Dropped' WHERE enrollment_id = :eid")
            ->execute([':eid' => $enrollment_id]);
        
        logAudit($_SESSION['user_id'], 'self_drop', 'tblenrollments', $enrollment_id, 
            "Student dropped {$enrollment['course_code']}");
        
        $_SESSION['flash_success'] = "Successfully dropped {$enrollment['course_code']} - {$enrollment['course_title']}";
        header('Location: enrollments.php');
        exit;
    }
    
    include __DIR__ . '/../src/header.php';
    ?>
    <div class="form-section" style="max-width:500px">
        <div class="form-section-title"><i class="fas fa-exclamation-triangle"></i> Drop Course</div>
        <p>Are you sure you want to drop this course?</p>
        <div style="background:var(--bg-tertiary);padding:16px;border-radius:8px;margin:16px 0">
            <strong><?= h($enrollment['course_code']) ?></strong> - <?= h($enrollment['course_title']) ?>
        </div>
        <p class="text-muted" style="font-size:13px">This action will change your enrollment status to "Dropped". You may need to re-enroll if you change your mind.</p>
        <form method="post" style="margin-top:20px">
            <?= csrfField() ?>
            <button type="submit" class="btn danger">Yes, Drop This Course</button>
            <a href="enrollments.php" class="btn secondary">Cancel</a>
        </form>
    </div>
    <?php
    include __DIR__ . '/../src/footer.php';
    exit;
}

// ========================================
// BULK ENROLLMENT ACTIONS
// ========================================

if($action === 'bulk_enroll' && $canManage){
    requirePermission('manage_enrollments');
    $errors = []; $success = []; $warnings = [];
    
    $sections = $pdo->query('SELECT s.*, c.course_code, c.course_title, t.term_code FROM tblsections s LEFT JOIN tblcourses c ON s.course_id=c.course_id LEFT JOIN tblterms t ON s.term_id=t.term_id ORDER BY t.term_code DESC, c.course_code')->fetchAll();
    
    // Get programs for filter dropdown
    $programs = $pdo->query('SELECT * FROM tblprograms ORDER BY program_name')->fetchAll();
    
    // Filter students
    $programFilter = $_GET['program'] ?? '';
    $yearFilter = $_GET['year'] ?? '';
    $searchFilter = $_GET['sq'] ?? '';
    
    $studentWhere = '1=1';
    $studentParams = [];
    if($programFilter) {
        $studentWhere .= ' AND s.program_id = :prog';
        $studentParams[':prog'] = $programFilter;
    }
    if($yearFilter) {
        $studentWhere .= ' AND s.year_level = :year';
        $studentParams[':year'] = $yearFilter;
    }
    if($searchFilter) {
        $studentWhere .= ' AND (s.student_no LIKE :sq OR s.last_name LIKE :sq OR s.first_name LIKE :sq)';
        $studentParams[':sq'] = "%$searchFilter%";
    }
    
    $stmt = $pdo->prepare("SELECT s.*, p.program_name FROM tblstudents s LEFT JOIN tblprograms p ON s.program_id=p.program_id WHERE $studentWhere ORDER BY s.last_name, s.first_name LIMIT 100");
    $stmt->execute($studentParams);
    $students = $stmt->fetchAll();
    
    $totalStudents = $pdo->prepare("SELECT COUNT(*) FROM tblstudents s WHERE $studentWhere");
    $totalStudents->execute($studentParams);
    $totalCount = $totalStudents->fetchColumn();
    
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        requireCSRF();
        $section_id = $_POST['section_id'] ?? null;
        $student_ids = $_POST['student_ids'] ?? [];
        $date_enrolled = $_POST['date_enrolled'] ?: date('Y-m-d');
        $skip_prereq = isset($_POST['skip_prereq_check']);
        
        if(!$section_id) $errors[] = 'Please select a section';
        if(empty($student_ids)) $errors[] = 'Please select at least one student';
        
        if(empty($errors)){
            $enrolled = 0;
            $skipped = 0;
            
            foreach($student_ids as $student_id){
                $check = $pdo->prepare('SELECT COUNT(*) FROM tblenrollments WHERE student_id=:sid AND section_id=:secid');
                $check->execute([':sid'=>$student_id, ':secid'=>$section_id]);
                if($check->fetchColumn() > 0){
                    $skipped++;
                    continue;
                }
                
                $validation = validateEnrollment($pdo, $student_id, $section_id, $skip_prereq);
                if(!$validation['valid'] && !$skip_prereq){
                    $stmt = $pdo->prepare('SELECT student_no, last_name FROM tblstudents WHERE student_id=:id');
                    $stmt->execute([':id'=>$student_id]);
                    $st = $stmt->fetch();
                    $warnings[] = "{$st['student_no']} - {$st['last_name']}: " . implode(', ', $validation['errors']);
                    continue;
                }
                
                $pdo->prepare('INSERT INTO tblenrollments (student_id, section_id, date_enrolled, status) VALUES (:sid, :secid, :de, :st)')
                    ->execute([':sid'=>$student_id, ':secid'=>$section_id, ':de'=>$date_enrolled, ':st'=>'Enrolled']);
                $enrolled++;
                logAudit($_SESSION['user_id'], 'create', 'tblenrollments', $pdo->lastInsertId(), "Bulk enrolled student $student_id in section $section_id");
            }
            
            if($enrolled > 0) $success[] = "Successfully enrolled $enrolled student(s)";
            if($skipped > 0) $warnings[] = "$skipped student(s) were already enrolled and skipped";
        }
    }
    
    include __DIR__ . '/../src/header.php';
    
    if($errors) echo '<div class="error-box">'.implode('<br>',array_map('h',$errors)).'</div>';
    if($success) echo '<div class="success-box">'.implode('<br>',array_map('h',$success)).'</div>';
    if($warnings) echo '<div class="warning-box"><i class="fas fa-exclamation-triangle"></i> '.implode('<br>',array_map('h',$warnings)).'</div>';
    ?>
    <form method="post">
        <?= csrfField() ?>
        
        <div class="bulk-enroll-layout">
            <div class="bulk-enroll-sidebar">
                <div class="form-section" style="margin-bottom:16px">
                    <div class="form-section-title"><i class="fas fa-book"></i> Section & Date</div>
                    <div class="form-row required">
                        <label>Section</label>
                        <select name="section_id" required>
                            <option value="">Select Section</option>
                            <?php foreach($sections as $sec): ?>
                                <option value="<?= h($sec['section_id']) ?>"><?= h($sec['section_code']) ?> - <?= h($sec['course_code']) ?> (<?= h($sec['term_code']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-row">
                        <label>Date Enrolled</label>
                        <input type="date" name="date_enrolled" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="form-row">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px">
                            <input type="checkbox" name="skip_prereq_check" style="width:16px;height:16px">
                            Skip prerequisite check
                        </label>
                    </div>
                </div>
                
                <div class="form-section">
                    <div class="form-section-title"><i class="fas fa-search"></i> Filter Students</div>
                    <div class="form-row">
                        <label>Program</label>
                        <select onchange="applyFilter()" id="filter_program">
                            <option value="">All Programs</option>
                            <?php foreach($programs as $p): ?>
                                <option value="<?= h($p['program_id']) ?>" <?= $programFilter==$p['program_id']?'selected':'' ?>><?= h($p['program_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-row">
                        <label>Year Level</label>
                        <select onchange="applyFilter()" id="filter_year">
                            <option value="">All Years</option>
                            <option value="1" <?= $yearFilter=='1'?'selected':'' ?>>1st Year</option>
                            <option value="2" <?= $yearFilter=='2'?'selected':'' ?>>2nd Year</option>
                            <option value="3" <?= $yearFilter=='3'?'selected':'' ?>>3rd Year</option>
                            <option value="4" <?= $yearFilter=='4'?'selected':'' ?>>4th Year</option>
                        </select>
                    </div>
                    <div class="form-row">
                        <label>Search</label>
                        <input type="text" id="filter_search" value="<?= h($searchFilter) ?>" placeholder="Name or ID..." onkeydown="if(event.key==='Enter'){event.preventDefault();applyFilter();}">
                    </div>
                    <button type="button" class="btn secondary" onclick="applyFilter()" style="width:100%">Apply Filter</button>
                </div>
                
                <div style="margin-top:16px">
                    <button class="btn success" type="submit" style="width:100%"><i class="fas fa-sign-in-alt"></i> Enroll Selected</button>
                    <a class="btn secondary" href="enrollments.php" style="width:100%;margin-top:8px;text-align:center">Cancel</a>
                </div>
            </div>
            
            <div class="bulk-enroll-main">
                <div class="bulk-student-header">
                    <span><strong><?= count($students) ?></strong><?php if($totalCount > 100): ?> of <?= $totalCount ?> (filtered)<?php endif; ?> students</span>
                    <span id="selected_count">0 selected</span>
                    <button type="button" class="btn secondary" onclick="selectAll()">Select All</button>
                    <button type="button" class="btn secondary" onclick="deselectAll()">Deselect All</button>
                </div>
                
                <div class="bulk-student-table">
                    <table>
                        <thead>
                            <tr>
                                <th style="width:40px"><input type="checkbox" id="select_all_cb" onchange="toggleAll(this.checked)"></th>
                                <th>Student No</th>
                                <th>Name</th>
                                <th>Program</th>
                                <th>Year</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($students as $s): ?>
                            <tr>
                                <td><input type="checkbox" name="student_ids[]" value="<?= h($s['student_id']) ?>" class="student-cb" onchange="updateCount()"></td>
                                <td><?= h($s['student_no']) ?></td>
                                <td><?= h($s['last_name']) ?>, <?= h($s['first_name']) ?></td>
                                <td style="font-size:12px;color:var(--text-muted)"><?= h($s['program_name'] ?? '—') ?></td>
                                <td style="text-align:center"><?= h($s['year_level'] ?? '—') ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($students)): ?>
                            <tr><td colspan="5" style="text-align:center;padding:20px;color:var(--text-muted)">No students found. Try adjusting filters.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </form>
    
    <script>
    function applyFilter(){
        const prog = document.getElementById('filter_program').value;
        const year = document.getElementById('filter_year').value;
        const sq = document.getElementById('filter_search').value;
        let url = 'enrollments.php?action=bulk_enroll';
        if(prog) url += '&program=' + prog;
        if(year) url += '&year=' + year;
        if(sq) url += '&sq=' + encodeURIComponent(sq);
        window.location = url;
    }
    
    function updateCount(){
        const count = document.querySelectorAll('.student-cb:checked').length;
        document.getElementById('selected_count').textContent = count + ' selected';
    }
    
    function toggleAll(checked){
        document.querySelectorAll('.student-cb').forEach(cb => cb.checked = checked);
        updateCount();
    }
    
    function selectAll(){
        document.querySelectorAll('.student-cb').forEach(cb => cb.checked = true);
        document.getElementById('select_all_cb').checked = true;
        updateCount();
    }
    
    function deselectAll(){
        document.querySelectorAll('.student-cb').forEach(cb => cb.checked = false);
        document.getElementById('select_all_cb').checked = false;
        updateCount();
    }
    </script>
    <?php
    include __DIR__ . '/../src/footer.php';
    exit;
}

if($action === 'bulk_grade' && $canManage){
    requirePermission('manage_enrollments');
    $errors = []; $success = [];
    
    $sections = $pdo->query('SELECT s.*, c.course_code, t.term_code FROM tblsections s LEFT JOIN tblcourses c ON s.course_id=c.course_id LEFT JOIN tblterms t ON s.term_id=t.term_id ORDER BY t.term_code DESC, c.course_code')->fetchAll();
    
    $section_id = $_GET['section_id'] ?? $_POST['section_id'] ?? null;
    $enrollments = [];
    $sectionInfo = null;
    
    if($section_id){
        $stmt = $pdo->prepare('SELECT e.*, s.student_no, s.last_name, s.first_name FROM tblenrollments e JOIN tblstudents s ON e.student_id=s.student_id WHERE e.section_id=:sid ORDER BY s.last_name, s.first_name');
        $stmt->execute([':sid'=>$section_id]);
        $enrollments = $stmt->fetchAll();
        
        $secStmt = $pdo->prepare('SELECT s.*, c.course_code, t.term_code FROM tblsections s LEFT JOIN tblcourses c ON s.course_id=c.course_id LEFT JOIN tblterms t ON s.term_id=t.term_id WHERE s.section_id=:sid');
        $secStmt->execute([':sid'=>$section_id]);
        $sectionInfo = $secStmt->fetch();
    }
    
    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['grades'])){
        requireCSRF();
        $grades = $_POST['grades'] ?? [];
        $updated = 0;
        
        foreach($grades as $enrollment_id => $grade){
            $grade = $grade ?: null;
            $pdo->prepare('UPDATE tblenrollments SET letter_grade=:g WHERE enrollment_id=:id')
                ->execute([':g'=>$grade, ':id'=>$enrollment_id]);
            $updated++;
        }
        
        logAudit($_SESSION['user_id'], 'update', 'tblenrollments', null, "Bulk updated grades for section $section_id ($updated records)");
        $success[] = "Successfully updated grades for $updated enrollment(s)";
        
        // Refresh
        $stmt = $pdo->prepare('SELECT e.*, s.student_no, s.last_name, s.first_name FROM tblenrollments e JOIN tblstudents s ON e.student_id=s.student_id WHERE e.section_id=:sid ORDER BY s.last_name, s.first_name');
        $stmt->execute([':sid'=>$section_id]);
        $enrollments = $stmt->fetchAll();
    }
    
    include __DIR__ . '/../src/header.php';
    
    if($errors) echo '<div class="error-box">'.implode('<br>',array_map('h',$errors)).'</div>';
    if($success) echo '<div class="success-box">'.implode('<br>',array_map('h',$success)).'</div>';
    
    if($section_id):
    ?>
    <form method="post">
        <?= csrfField() ?>
        <input type="hidden" name="section_id" value="<?= h($section_id) ?>">
        
        <div class="bulk-enroll-layout">
            <div class="bulk-enroll-sidebar">
                <div class="form-section" style="margin-bottom:16px">
                    <div class="form-section-title"><i class="fas fa-book"></i> Section</div>
                    <div style="font-weight:600;margin-bottom:4px"><?= h($sectionInfo['section_code']) ?> - <?= h($sectionInfo['course_code']) ?></div>
                    <div style="font-size:13px;color:var(--text-muted);margin-bottom:12px"><?= h($sectionInfo['term_code']) ?></div>
                    <a class="btn secondary" href="enrollments.php?action=bulk_grade" style="width:100%;text-align:center;font-size:12px">Change Section</a>
                </div>
                
                <div class="form-section" style="margin-bottom:16px">
                    <div class="form-section-title"><i class="fas fa-bolt"></i> Quick Set</div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                        <button type="button" class="btn secondary" onclick="setAllGrades('1.00')">All 1.00</button>
                        <button type="button" class="btn secondary" onclick="setAllGrades('2.00')">All 2.00</button>
                        <button type="button" class="btn secondary" onclick="setAllGrades('3.00')">All 3.00</button>
                        <button type="button" class="btn secondary" onclick="setAllGrades('4.00')">All 4.00</button>
                        <button type="button" class="btn secondary" onclick="setAllGrades('5.00')">All 5.00</button>
                        <button type="button" class="btn secondary" onclick="setAllGrades('')">Clear</button>
                    </div>
                </div>
                
                <div style="margin-top:16px">
                    <button class="btn success" type="submit" style="width:100%"><i class="fas fa-save"></i> Save All Grades</button>
                    <a class="btn secondary" href="enrollments.php" style="width:100%;margin-top:8px;text-align:center">Cancel</a>
                </div>
            </div>
            
            <div class="bulk-enroll-main">
                <?php if(!empty($enrollments)): ?>
                <div class="bulk-student-header">
                    <span><strong><?= count($enrollments) ?></strong> students</span>
                </div>
                
                <div class="bulk-student-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Student No</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th style="width:120px">Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($enrollments as $e): ?>
                            <tr>
                                <td><?= h($e['student_no']) ?></td>
                                <td><?= h($e['last_name']) ?>, <?= h($e['first_name']) ?></td>
                                <td style="font-size:12px"><?= h($e['status']) ?></td>
                                <td>
                                    <select name="grades[<?= h($e['enrollment_id']) ?>]" class="grade-select" style="width:100%">
                                        <option value="">—</option>
                                        <option value="1.00" <?= $e['letter_grade']=='1.00'?'selected':'' ?>>1.00 - Excellent</option>
                                        <option value="1.25" <?= $e['letter_grade']=='1.25'?'selected':'' ?>>1.25 - Very Superior</option>
                                        <option value="1.50" <?= $e['letter_grade']=='1.50'?'selected':'' ?>>1.50 - Superior</option>
                                        <option value="1.75" <?= $e['letter_grade']=='1.75'?'selected':'' ?>>1.75 - Very Good</option>
                                        <option value="2.00" <?= $e['letter_grade']=='2.00'?'selected':'' ?>>2.00 - Good</option>
                                        <option value="2.25" <?= $e['letter_grade']=='2.25'?'selected':'' ?>>2.25 - Satisfactory+</option>
                                        <option value="2.50" <?= $e['letter_grade']=='2.50'?'selected':'' ?>>2.50 - Satisfactory</option>
                                        <option value="2.75" <?= $e['letter_grade']=='2.75'?'selected':'' ?>>2.75 - Fair</option>
                                        <option value="3.00" <?= $e['letter_grade']=='3.00'?'selected':'' ?>>3.00 - Passing</option>
                                        <option value="4.00" <?= $e['letter_grade']=='4.00'?'selected':'' ?>>4.00 - Conditional</option>
                                        <option value="5.00" <?= $e['letter_grade']=='5.00'?'selected':'' ?>>5.00 - Failed</option>
                                    </select>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="info-box">
                    <strong><?= h($sectionInfo['section_code']) ?></strong> - No students enrolled in this section yet.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </form>
    
    <script>
    function setAllGrades(grade){
        document.querySelectorAll('.grade-select').forEach(sel => sel.value = grade);
    }
    </script>
    <?php else: ?>
    <div class="form-section">
        <div class="form-section-title"><i class="fas fa-book"></i> Select Section</div>
        <form method="get">
            <input type="hidden" name="action" value="bulk_grade">
            <div class="form-row">
                <label>Section</label>
                <select name="section_id" onchange="this.form.submit()">
                    <option value="">Select Section</option>
                    <?php foreach($sections as $sec): ?>
                        <option value="<?= h($sec['section_id']) ?>"><?= h($sec['section_code']) ?> - <?= h($sec['course_code']) ?> (<?= h($sec['term_code']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
        <?php if($section_id && empty($enrollments)): ?>
            <div class="info-box" style="margin-top:16px">No students enrolled in this section yet.</div>
        <?php endif; ?>
        <div style="margin-top:16px">
            <a class="btn secondary" href="enrollments.php">← Back to Enrollments</a>
        </div>
    </div>
    <?php endif; ?>
    <?php
    include __DIR__ . '/../src/footer.php';
    exit;
}

if($action === 'bulk_status' && $canManage){
    requirePermission('manage_enrollments');
    $errors = []; $success = [];
    
    $sections = $pdo->query('SELECT s.*, c.course_code, t.term_code FROM tblsections s LEFT JOIN tblcourses c ON s.course_id=c.course_id LEFT JOIN tblterms t ON s.term_id=t.term_id ORDER BY t.term_code DESC, c.course_code')->fetchAll();
    
    $section_id = $_GET['section_id'] ?? $_POST['section_id'] ?? null;
    $enrollments = [];
    $sectionInfo = null;
    
    if($section_id){
        $stmt = $pdo->prepare('SELECT e.*, s.student_no, s.last_name, s.first_name FROM tblenrollments e JOIN tblstudents s ON e.student_id=s.student_id WHERE e.section_id=:sid ORDER BY s.last_name, s.first_name');
        $stmt->execute([':sid'=>$section_id]);
        $enrollments = $stmt->fetchAll();
        
        $secStmt = $pdo->prepare('SELECT s.*, c.course_code, t.term_code FROM tblsections s LEFT JOIN tblcourses c ON s.course_id=c.course_id LEFT JOIN tblterms t ON s.term_id=t.term_id WHERE s.section_id=:sid');
        $secStmt->execute([':sid'=>$section_id]);
        $sectionInfo = $secStmt->fetch();
    }
    
    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_status'])){
        requireCSRF();
        $enrollment_ids = $_POST['enrollment_ids'] ?? [];
        $new_status = $_POST['new_status'];
        
        if(empty($enrollment_ids)){
            $errors[] = 'Please select at least one student';
        } elseif(!in_array($new_status, ['Enrolled', 'Dropped', 'Completed'])){
            $errors[] = 'Invalid status';
        } else {
            $placeholders = implode(',', array_fill(0, count($enrollment_ids), '?'));
            $stmt = $pdo->prepare("UPDATE tblenrollments SET status=? WHERE enrollment_id IN ($placeholders)");
            $stmt->execute(array_merge([$new_status], $enrollment_ids));
            
            logAudit($_SESSION['user_id'], 'update', 'tblenrollments', null, "Bulk status change to $new_status for " . count($enrollment_ids) . " enrollments");
            $success[] = "Updated " . count($enrollment_ids) . " student(s) to '$new_status'";
            
            // Refresh
            $stmt = $pdo->prepare('SELECT e.*, s.student_no, s.last_name, s.first_name FROM tblenrollments e JOIN tblstudents s ON e.student_id=s.student_id WHERE e.section_id=:sid ORDER BY s.last_name, s.first_name');
            $stmt->execute([':sid'=>$section_id]);
            $enrollments = $stmt->fetchAll();
        }
    }
    
    include __DIR__ . '/../src/header.php';
    
    if($errors) echo '<div class="error-box">'.implode('<br>',array_map('h',$errors)).'</div>';
    if($success) echo '<div class="success-box">'.implode('<br>',array_map('h',$success)).'</div>';
    
    if($section_id):
    ?>
    <form method="post">
        <?= csrfField() ?>
        <input type="hidden" name="section_id" value="<?= h($section_id) ?>">
        
        <div class="bulk-enroll-layout">
            <div class="bulk-enroll-sidebar">
                <div class="form-section" style="margin-bottom:16px">
                    <div class="form-section-title"><i class="fas fa-book"></i> Section</div>
                    <div style="font-weight:600;margin-bottom:4px"><?= h($sectionInfo['section_code']) ?> - <?= h($sectionInfo['course_code']) ?></div>
                    <div style="font-size:13px;color:var(--text-muted);margin-bottom:12px"><?= h($sectionInfo['term_code']) ?></div>
                    <a class="btn secondary" href="enrollments.php?action=bulk_status" style="width:100%;text-align:center;font-size:12px">Change Section</a>
                </div>
                
                <div class="form-section" style="margin-bottom:16px">
                    <div class="form-section-title"><i class="fas fa-bullseye"></i> New Status</div>
                    <div class="form-row">
                        <select name="new_status" required style="width:100%">
                            <option value="">Select Status</option>
                            <option value="Enrolled"><i class="fas fa-check-circle"></i> Enrolled</option>
                            <option value="Dropped"><i class="fas fa-times-circle"></i> Dropped</option>
                            <option value="Completed"><i class="fas fa-graduation-cap"></i> Completed</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-section">
                    <div class="form-section-title"><i class="fas fa-bolt"></i> Quick Select</div>
                    <div style="display:flex;flex-direction:column;gap:8px">
                        <button type="button" class="btn secondary" onclick="selectByStatus('Enrolled')">Select Enrolled</button>
                        <button type="button" class="btn secondary" onclick="selectByStatus('Dropped')">Select Dropped</button>
                        <button type="button" class="btn secondary" onclick="selectByStatus('Completed')">Select Completed</button>
                    </div>
                </div>
                
                <div style="margin-top:16px">
                    <button class="btn success" type="submit" style="width:100%"><i class="fas fa-sync-alt"></i> Update Status</button>
                    <a class="btn secondary" href="enrollments.php" style="width:100%;margin-top:8px;text-align:center">Cancel</a>
                </div>
            </div>
            
            <div class="bulk-enroll-main">
                <?php if(!empty($enrollments)): ?>
                <div class="bulk-student-header">
                    <span><strong><?= count($enrollments) ?></strong> students</span>
                    <span id="selected_count">0 selected</span>
                    <button type="button" class="btn secondary" onclick="selectAll()">Select All</button>
                    <button type="button" class="btn secondary" onclick="deselectAll()">Deselect All</button>
                </div>
                
                <div class="bulk-student-table">
                    <table>
                        <thead>
                            <tr>
                                <th style="width:40px"><input type="checkbox" id="select_all_cb" onchange="toggleAll(this.checked)"></th>
                                <th>Student No</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($enrollments as $e): 
                                $statusIcon = ['Enrolled'=>'<i class="fas fa-check-circle"></i>', 'Dropped'=>'<i class="fas fa-times-circle"></i>', 'Completed'=>'<i class="fas fa-graduation-cap"></i>'];
                            ?>
                            <tr data-status="<?= h($e['status']) ?>">
                                <td><input type="checkbox" name="enrollment_ids[]" value="<?= h($e['enrollment_id']) ?>" class="status-cb" onchange="updateCount()"></td>
                                <td><?= h($e['student_no']) ?></td>
                                <td><?= h($e['last_name']) ?>, <?= h($e['first_name']) ?></td>
                                <td><?= ($statusIcon[$e['status']] ?? '') . ' ' . h($e['status']) ?></td>
                                <td><?= h($e['letter_grade'] ?? '—') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="info-box">
                    <strong><?= h($sectionInfo['section_code']) ?></strong> - No students enrolled in this section yet.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </form>
    
    <script>
    function updateCount(){
        const count = document.querySelectorAll('.status-cb:checked').length;
        document.getElementById('selected_count').textContent = count + ' selected';
    }
    
    function toggleAll(checked){
        document.querySelectorAll('.status-cb').forEach(cb => cb.checked = checked);
        updateCount();
    }
    
    function selectAll(){
        document.querySelectorAll('.status-cb').forEach(cb => cb.checked = true);
        document.getElementById('select_all_cb').checked = true;
        updateCount();
    }
    
    function deselectAll(){
        document.querySelectorAll('.status-cb').forEach(cb => cb.checked = false);
        document.getElementById('select_all_cb').checked = false;
        updateCount();
    }
    
    function selectByStatus(status){
        deselectAll();
        document.querySelectorAll('tr[data-status="'+status+'"] .status-cb').forEach(cb => cb.checked = true);
        updateCount();
    }
    </script>
    <?php else: ?>
    <div class="form-section">
        <div class="form-section-title"><i class="fas fa-book"></i> Select Section</div>
        <form method="get">
            <input type="hidden" name="action" value="bulk_status">
            <div class="form-row">
                <label>Section</label>
                <select name="section_id" onchange="this.form.submit()">
                    <option value="">Select Section</option>
                    <?php foreach($sections as $sec): ?>
                        <option value="<?= h($sec['section_id']) ?>"><?= h($sec['section_code']) ?> - <?= h($sec['course_code']) ?> (<?= h($sec['term_code']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
        <?php if($section_id && empty($enrollments)): ?>
            <div class="info-box" style="margin-top:16px">No students enrolled in this section yet.</div>
        <?php endif; ?>
        <div style="margin-top:16px">
            <a class="btn secondary" href="enrollments.php">← Back to Enrollments</a>
        </div>
    </div>
    <?php endif; ?>
    <?php
    include __DIR__ . '/../src/footer.php';
    exit;
}

if($action==='list'){
    require_once __DIR__ . '/../src/sorting.php';
    require_once __DIR__ . '/../src/pagination.php';
    $q=$_GET['q']??'';
    $user = getCurrentUser();
    $isStudent = getUserRole() === ROLE_STUDENT;
    
    // For students, find their linked student record
    $studentId = null;
    if ($isStudent) {
        $stmt = $pdo->prepare("SELECT student_id FROM tblstudents WHERE student_no = :username OR email = :email LIMIT 1");
        $stmt->execute([':username' => $user['username'], ':email' => $user['username'] . '@student.edu']);
        $studentRecord = $stmt->fetch();
        $studentId = $studentRecord ? $studentRecord['student_id'] : -1; // -1 means no match, show nothing
    }
    
    $allowed_sorts = ['enrollment_id', 'student_no', 'student_last', 'section_code', 'course_code', 'date_enrolled', 'status', 'letter_grade'];
    $sort_params = getSortParams('enrollment_id', $allowed_sorts, $_GET);
    $sort = $sort_params['sort'];
    $order = $sort_params['order'];
    
    // Handle sorting for joined table columns
    $sort_field = 'e.' . $sort;
    if (in_array($sort, ['student_no', 'student_last'])) {
        $sort_field = 's.' . $sort;
    } elseif ($sort === 'section_code') {
        $sort_field = 'sec.section_code';
    } elseif ($sort === 'course_code') {
        $sort_field = 'c.course_code';
    }
    
    $pagination = getPaginationParams();
    
    // Build WHERE clause - students only see their own enrollments
    $whereClause = "(s.student_no LIKE :q OR s.last_name LIKE :q)";
    $params = [':q' => '%'.$q.'%'];
    if ($isStudent) {
        $whereClause .= " AND e.student_id = :student_id";
        $params[':student_id'] = $studentId;
    }
    
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM tblenrollments e LEFT JOIN tblstudents s ON e.student_id=s.student_id WHERE $whereClause");
    $countStmt->execute($params);
    $totalItems = $countStmt->fetchColumn();
    $totalPages = getTotalPages($totalItems);
    
    $stmt=$pdo->prepare("SELECT e.*, s.student_no, s.last_name AS student_last, s.first_name AS student_first, sec.section_code, c.course_code, c.course_title, t.term_code, i.last_name AS instructor_name, r.room_code, sec.day_pattern, sec.start_time, sec.end_time FROM tblenrollments e LEFT JOIN tblstudents s ON e.student_id=s.student_id LEFT JOIN tblsections sec ON e.section_id=sec.section_id LEFT JOIN tblcourses c ON sec.course_id=c.course_id LEFT JOIN tblterms t ON sec.term_id=t.term_id LEFT JOIN tblinstructors i ON sec.instructor_id=i.instructor_id LEFT JOIN tblrooms r ON sec.room_id=r.room_id WHERE $whereClause ORDER BY $sort_field $order LIMIT :limit OFFSET :offset"); 
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', $pagination['limit'], PDO::PARAM_INT);
    $stmt->bindValue(':offset', $pagination['offset'], PDO::PARAM_INT);
    $stmt->execute();
    $rows=$stmt->fetchAll(); 
    include __DIR__ . '/../src/header.php'; 
    
    // Primary actions row - clean like other pages
    echo '<div class="action-bar">';
    echo '<div class="section-title">';
    echo '<h2><i class="fas fa-chart-bar"></i> Enrollments</h2>';
    echo '</div>';
    echo '<div class="action-group">';
    if ($canManage) {
        echo '<a class="btn primary" href="enrollments.php?action=add"><i class="fas fa-plus"></i> Add Enrollment</a>';
    }
    if ($isStudent) {
        // Student gets self-enroll button
        echo '<a class="btn success" href="enrollments.php?action=self_enroll"><i class="fas fa-book"></i> Enroll in New Course</a>';
    }
    if (!$isStudent) {
        echo '<form class="inline" method="get" action="enrollments.php" style="display:flex;gap:8px">';
        echo '<input type="hidden" name="action" value="list">';
        echo '<input type="hidden" name="sort" value="'.h($sort).'">';
        echo '<input type="hidden" name="order" value="'.h($order).'">';
        echo '<input class="search-input" name="q" value="'.h($q).'" placeholder="Search enrollments..." style="flex:1;min-width:200px">';
        echo '<button class="btn secondary"><i class="fas fa-search"></i> Search</button>';
        echo '</form>';
    }
    if (hasPermission('export_data')) {
        echo '<div class="action-group">';
        echo '<a class="btn" href="enrollments.php?action=export&format=csv&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-download"></i> CSV</a>';
        echo '<a class="btn" href="enrollments.php?action=export&format=excel&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-chart-bar"></i> Excel</a>';
        echo '<a class="btn" href="enrollments.php?action=export&format=pdf&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-file-pdf"></i> PDF</a>';
        echo '</div>';
    }
    echo '</div>';
    echo '</div>';
    
    // Show flash messages
    if (!empty($_SESSION['flash_success'])) {
        echo '<div class="message success"><i class="fas fa-check-circle"></i> ' . h($_SESSION['flash_success']) . '</div>';
        unset($_SESSION['flash_success']);
    }
    if (!empty($_SESSION['flash_error'])) {
        echo '<div class="message error"><i class="fas fa-times-circle"></i> ' . h($_SESSION['flash_error']) . '</div>';
        unset($_SESSION['flash_error']);
    }
    
    // Different table layout for students vs admin/faculty
    if ($isStudent) {
        // Student view - show course details, hide student info (it's their own data)
        echo '<div class="table-wrapper"><table class="interactive"><thead><tr>';
        echo sortLink('Course', 'course_code', $sort, $order, $q, 'enrollments');
        echo '<th>Section</th>';
        echo '<th>Schedule</th>';
        echo '<th>Instructor</th>';
        echo sortLink('Term', 'term_code', $sort, $order, $q, 'enrollments');
        echo sortLink('Status', 'status', $sort, $order, $q, 'enrollments');
        echo sortLink('Grade', 'letter_grade', $sort, $order, $q, 'enrollments');
        echo '<th style="width:100px">Actions</th>';
        echo '</tr></thead><tbody>';
        foreach($rows as $r){ 
            $statusClass = strtolower($r['status'] ?? 'enrolled');
            echo '<tr>';
            echo '<td><strong>'.h($r['course_code']).'</strong><br><small style="color:var(--text-muted)">'.h($r['course_title']).'</small></td>';
            echo '<td>'.h($r['section_code']).'</td>';
            echo '<td><small>'.h($r['day_pattern'] ?? 'TBA').' '.h($r['start_time'] ?? '').' - '.h($r['end_time'] ?? '').'<br>'.h($r['room_code'] ?? 'TBA').'</small></td>';
            echo '<td>'.h($r['instructor_name'] ?? '—').'</td>';
            echo '<td>'.h($r['term_code'] ?? '—').'</td>';
            echo '<td><span class="status-badge '.$statusClass.'">'.h($r['status']).'</span></td>';
            echo '<td>'.($r['letter_grade'] ? '<span class="badge success">'.h($r['letter_grade']).'</span>' : '—').'</td>';
            echo '<td class="actions">';
            // Students can only drop courses that are still "Enrolled" status
            if ($r['status'] === 'Enrolled') {
                echo '<a class="btn danger" style="font-size:12px;padding:6px 12px" href="enrollments.php?action=drop&id='.h($r['enrollment_id']).'">Drop</a>';
            } else {
                echo '<span class="text-muted">—</span>';
            }
            echo '</td>';
            echo '</tr>'; 
        }
        echo '</tbody></table></div>';
    } else {
        // Admin/Faculty view - show all details including student info
        echo '<div class="table-wrapper"><table class="interactive"><thead><tr>';
        echo sortLink('ID', 'enrollment_id', $sort, $order, $q, 'enrollments');
        echo sortLink('Student', 'student_last', $sort, $order, $q, 'enrollments');
        echo sortLink('Section', 'section_code', $sort, $order, $q, 'enrollments');
        echo sortLink('Course', 'course_code', $sort, $order, $q, 'enrollments');
        echo sortLink('Date Enrolled', 'date_enrolled', $sort, $order, $q, 'enrollments');
        echo sortLink('Status', 'status', $sort, $order, $q, 'enrollments');
        echo sortLink('Grade', 'letter_grade', $sort, $order, $q, 'enrollments');
        echo '<th style="width:120px">Actions</th>';
        echo '</tr></thead><tbody>';
        foreach($rows as $r){ 
            echo '<tr><td>'.h($r['enrollment_id']).'</td><td>'.h($r['student_no']).' - '.h($r['student_last']).'</td><td>'.h($r['section_code']).'</td><td>'.h($r['course_code']).'</td><td>'.h($r['date_enrolled']).'</td><td><span class="badge primary">'.h($r['status']).'</span></td><td>'.($r['letter_grade'] ? '<span class="badge success">'.h($r['letter_grade']).'</span>' : '—').'</td><td class="actions" style="display:flex;gap:6px">';
            if ($canManage) {
                echo '<a class="btn ghost" style="font-size:11px;padding:6px 10px" href="enrollments.php?action=edit&id='.h($r['enrollment_id']).'">Edit</a> ';
                echo '<a class="btn danger" style="font-size:11px;padding:6px 10px" href="#" onclick="confirmDelete(\'enrollments.php?action=delete&id='.h($r['enrollment_id']).'&csrf_token='.h(generateCSRFToken()).'\')">Delete</a>';
            } else {
                echo '<span class="view-only">View only</span>';
            }
            echo '</td></tr>'; 
        }
        echo '</tbody></table></div>';
    }
    echo renderPagination($pagination['page'], $totalPages);
    echo '<div class="pagination-info"><i class="fas fa-chart-bar"></i> Showing <strong>' . count($rows) . '</strong> of <strong>' . $totalItems . '</strong> ' . ($isStudent ? 'enrollments' : 'enrollments') . '</div>';
    
    // Show helpful message for students with no enrollments
    if ($isStudent && empty($rows)) {
        echo '<div class="empty-state" style="margin-top:20px">';
        echo '<div class="empty-state-icon"><i class="fas fa-book"></i></div>';
        echo '<div class="empty-state-title">No Enrollments Yet</div>';
        echo '<div class="empty-state-text">You are not enrolled in any courses. Click the button above to browse available sections.</div>';
        echo '<a class="btn primary" href="enrollments.php?action=self_enroll">Start Enrolling</a>';
        echo '</div>';
    }
    
    include __DIR__ . '/../src/footer.php'; echo "<script>if(typeof initPage==='function'){ initPage('enrollments'); }</script>"; exit;
}

if($action==='add' || $action==='edit'){
    requirePermission('manage_enrollments');
    $errors=[]; $warnings=[]; $id=$_GET['id']??null; 
    $students=$pdo->query('SELECT * FROM tblstudents ORDER BY last_name')->fetchAll(); 
    $sections=$pdo->query('SELECT s.*, c.course_code, c.course_id FROM tblsections s LEFT JOIN tblcourses c ON s.course_id=c.course_id ORDER BY s.section_code')->fetchAll();
    
    if($_SERVER['REQUEST_METHOD']==='POST'){
        requireCSRF();
        $student_id=$_POST['student_id']?:null; 
        $section_id=$_POST['section_id']?:null; 
        $date_enrolled=$_POST['date_enrolled']?:date('Y-m-d'); 
        $status=$_POST['status']?:'Enrolled'; 
        $letter_grade=$_POST['letter_grade']?:null;
        $skip_prereq = isset($_POST['skip_prereq_check']);
        
        if(!$student_id) $errors[]='Student required'; 
        if(!$section_id) $errors[]='Section required';
        
        // Validate prerequisites for new enrollments
        if(empty($errors) && $action==='add'){
            $validation = validateEnrollment($pdo, $student_id, $section_id, $skip_prereq);
            if(!$validation['valid']){
                foreach($validation['errors'] as $err){
                    if(strpos($err, 'prerequisite') !== false && !$skip_prereq){
                        $warnings[] = $err . ' (Check "Override prerequisite check" to bypass)';
                    } else {
                        $errors[] = $err;
                    }
                }
            }
        }
        
        if(empty($errors) && empty($warnings)){
            if($action==='add'){
                $pdo->prepare('INSERT INTO tblenrollments (student_id,section_id,date_enrolled,status,letter_grade) VALUES (:sid,:secid,:de,:st,:lg)')->execute([':sid'=>$student_id,':secid'=>$section_id,':de'=>$date_enrolled,':st'=>$status,':lg'=>$letter_grade]);
                logAudit($_SESSION['user_id'], 'create', 'tblenrollments', $pdo->lastInsertId(), "Enrolled student $student_id in section $section_id");
            } else {
                $pdo->prepare('UPDATE tblenrollments SET student_id=:sid,section_id=:secid,date_enrolled=:de,status=:st,letter_grade=:lg WHERE enrollment_id=:id')->execute([':sid'=>$student_id,':secid'=>$section_id,':de'=>$date_enrolled,':st'=>$status,':lg'=>$letter_grade,':id'=>$id]);
                logAudit($_SESSION['user_id'], 'update', 'tblenrollments', $id, "Updated enrollment $id");
            }
            header('Location: enrollments.php'); exit;
        }
    } else { 
        if($action==='edit'){ 
            $stmt=$pdo->prepare('SELECT * FROM tblenrollments WHERE enrollment_id=:id'); 
            $stmt->execute([':id'=>$id]); 
            $row=$stmt->fetch(); 
            $student_id=$row['student_id']; 
            $section_id=$row['section_id']; 
            $date_enrolled=$row['date_enrolled']; 
            $status=$row['status']; 
            $letter_grade=$row['letter_grade']; 
        } else { 
            $student_id='';$section_id='';$date_enrolled=date('Y-m-d');$status='Enrolled';$letter_grade=''; 
        } 
    }
    include __DIR__ . '/../src/header.php'; 
    if($action==='add'){
        echo '<div class="action-bar" style="margin-bottom:20px">';
        echo '<div class="section-title"><h2><i class="fas fa-plus"></i> Add New Enrollment</h2></div>';
        echo '<a class="btn success" href="enrollments.php?action=bulk_enroll"><i class="fas fa-clipboard"></i> Bulk Enroll</a>';
        echo '</div>';
    } else {
        echo '<h2><i class="fas fa-edit"></i> Edit Enrollment #' . h($id) . '</h2>';
    }
    if($errors) echo '<div class="message error"><i class="fas fa-times-circle"></i> '.implode('<br>',array_map('h',$errors)).'</div>';
    if($warnings) echo '<div class="message warning"><i class="fas fa-exclamation-triangle"></i> '.implode('<br>',array_map('h',$warnings)).'</div>';
    ?>
    <form method="post">
        <?= csrfField() ?>
        
        <div class="form-section">
            <div class="form-section-title"><i class="fas fa-user"></i> Student & Section</div>
            <div class="form-grid">
                <div class="form-row required">
                    <label>Student</label>
                    <select name="student_id" required>
                        <option value="">Select Student</option>
                        <?php foreach($students as $s): ?>
                            <option value="<?= h($s['student_id']) ?>" <?= $s['student_id']==$student_id?'selected':'' ?>><?= h($s['student_no']) ?> - <?= h($s['last_name']) ?>, <?= h($s['first_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row required">
                    <label>Section</label>
                    <select name="section_id" required>
                        <option value="">Select Section</option>
                        <?php foreach($sections as $sec): ?>
                            <option value="<?= h($sec['section_id']) ?>" <?= $sec['section_id']==$section_id?'selected':'' ?>><?= h($sec['section_code']) ?> - <?= h($sec['course_code']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="form-section">
            <div class="form-section-title"><i class="fas fa-clipboard"></i> Enrollment Details</div>
            <div class="form-grid">
                <div class="form-row">
                    <label>Date Enrolled</label>
                    <input type="date" name="date_enrolled" value="<?= h($date_enrolled) ?>">
                </div>
                <div class="form-row">
                    <label>Status</label>
                    <select name="status">
                        <option value="Enrolled" <?= $status=='Enrolled'?'selected':'' ?>><i class="fas fa-check-circle"></i> Enrolled</option>
                        <option value="Dropped" <?= $status=='Dropped'?'selected':'' ?>><i class="fas fa-times-circle"></i> Dropped</option>
                        <option value="Completed" <?= $status=='Completed'?'selected':'' ?>><i class="fas fa-graduation-cap"></i> Completed</option>
                    </select>
                </div>
                <div class="form-row">
                    <label>Letter Grade</label>
                    <select name="letter_grade">
                        <option value="">No Grade</option>
                        <option value="1.00" <?= $letter_grade=='1.00'?'selected':'' ?>>1.00 - Excellent</option>
                        <option value="1.25" <?= $letter_grade=='1.25'?'selected':'' ?>>1.25 - Very Superior</option>
                        <option value="1.50" <?= $letter_grade=='1.50'?'selected':'' ?>>1.50 - Superior</option>
                        <option value="1.75" <?= $letter_grade=='1.75'?'selected':'' ?>>1.75 - Very Good</option>
                        <option value="2.00" <?= $letter_grade=='2.00'?'selected':'' ?>>2.00 - Good</option>
                        <option value="2.25" <?= $letter_grade=='2.25'?'selected':'' ?>>2.25 - Satisfactory+</option>
                        <option value="2.50" <?= $letter_grade=='2.50'?'selected':'' ?>>2.50 - Satisfactory</option>
                        <option value="2.75" <?= $letter_grade=='2.75'?'selected':'' ?>>2.75 - Fair</option>
                        <option value="3.00" <?= $letter_grade=='3.00'?'selected':'' ?>>3.00 - Passing</option>
                        <option value="4.00" <?= $letter_grade=='4.00'?'selected':'' ?>>4.00 - Conditional</option>
                        <option value="5.00" <?= $letter_grade=='5.00'?'selected':'' ?>>5.00 - Failed</option>
                    </select>
                </div>
            </div>
        </div>
        
        <?php if($action==='add'): ?>
        <div class="form-section">
            <div class="form-section-title"><i class="fas fa-cog"></i> Options</div>
            <div class="form-row">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                    <input type="checkbox" name="skip_prereq_check" style="width:auto">
                    Override prerequisite check (Admin only)
                </label>
                <span class="form-help">Check this to bypass prerequisite validation</span>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="form-actions">
            <button class="btn" type="submit"><i class="fas fa-save"></i> Save Enrollment</button>
            <a class="btn secondary" href="enrollments.php">Cancel</a>
        </div>
    </form>
    <?php
    include __DIR__ . '/../src/footer.php'; exit;
}

if($action==='delete'){ 
    requirePermission('manage_enrollments');
    if (!validateCSRFToken($_GET['csrf_token'] ?? null)) {
        die('Invalid CSRF token');
    }
    $id=$_GET['id']; 
    $pdo->prepare('DELETE FROM tblenrollments WHERE enrollment_id=:id')->execute([':id'=>$id]); 
    logAudit($_SESSION['user_id'], 'delete', 'tblenrollments', $id, "Deleted enrollment $id");
    header('Location: enrollments.php'); 
    exit; 
}

if($action==='export'){
    requirePermission('export_data');
    require_once __DIR__ . '/../src/exporter.php';
    $q=$_GET['q']??''; 
    $sort = $_GET['sort'] ?? 'enrollment_id';
    $order = $_GET['order'] ?? 'desc';
    $format = $_GET['format'] ?? 'csv';
    
    // Validate sort column
    $allowed_sorts = ['enrollment_id', 'student_no', 'student_last', 'section_code', 'course_code', 'date_enrolled', 'status', 'letter_grade'];
    if (!in_array($sort, $allowed_sorts)) {
        $sort = 'enrollment_id';
    }
    
    // Validate order
    $allowed_orders = ['asc', 'desc'];
    if (!in_array($order, $allowed_orders)) {
        $order = 'desc';
    }
    
    // Handle sorting for joined table columns
    $sort_field = 'e.' . $sort;
    if (in_array($sort, ['student_no', 'student_last'])) {
        $sort_field = 's.' . $sort;
    } elseif ($sort === 'section_code') {
        $sort_field = 'sec.section_code';
    } elseif ($sort === 'course_code') {
        $sort_field = 'c.course_code';
    }
    
    $stmt=$pdo->prepare("SELECT e.*, s.student_no, st.last_name AS student_last, sec.section_code, c.course_code FROM tblenrollments e LEFT JOIN tblstudents s ON e.student_id=s.student_id LEFT JOIN tblstudents st ON e.student_id=st.student_id LEFT JOIN tblsections sec ON e.section_id=sec.section_id LEFT JOIN tblcourses c ON sec.course_id=c.course_id WHERE s.student_no LIKE :q OR st.last_name LIKE :q ORDER BY $sort_field $order"); 
    $stmt->execute([':q'=>'%'.$q.'%']); 
    $rows=$stmt->fetchAll();
    $headers=['enrollment_id','student_no','student_last','section_code','course_code','date_enrolled','status','letter_grade']; $data=[]; foreach($rows as $r) $data[] = [$r['enrollment_id'],$r['student_no'],$r['student_last'],$r['section_code'],$r['course_code'],$r['date_enrolled'],$r['status'],$r['letter_grade']];
    if($format==='excel') export_excel_csv('enrollments.xls',$headers,$data);
    if($format==='pdf') export_pdf('enrollments.pdf','Enrollments',$headers,$data);
    export_csv('enrollments.csv',$headers,$data);
}
