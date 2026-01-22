<?php 
require_once __DIR__ . '/../src/auth.php';
requireLogin();
$user = getCurrentUser();
$role = getUserRole();

// Get personalized data based on role
$studentData = null;
$myEnrollments = [];
$availableSections = [];

if ($role === ROLE_STUDENT) {
    // Try to find the student record linked to this user (by matching username or email)
    $stmt = $pdo->prepare("SELECT * FROM tblstudents WHERE student_no = :username OR email = :email LIMIT 1");
    $stmt->execute([':username' => $user['username'], ':email' => $user['username'] . '@student.edu']);
    $studentData = $stmt->fetch();
    
    if ($studentData) {
        // Get MY enrollments only
        $stmt = $pdo->prepare("SELECT e.*, s.section_code, c.course_code, c.course_title, c.units, t.term_code,
            i.last_name as instructor_name, r.room_code, s.day_pattern, s.start_time, s.end_time
            FROM tblenrollments e 
            LEFT JOIN tblsections s ON e.section_id = s.section_id 
            LEFT JOIN tblcourses c ON s.course_id = c.course_id 
            LEFT JOIN tblterms t ON s.term_id = t.term_id 
            LEFT JOIN tblinstructors i ON s.instructor_id = i.instructor_id
            LEFT JOIN tblrooms r ON s.room_id = r.room_id
            WHERE e.student_id = :student_id
            ORDER BY e.date_enrolled DESC");
        $stmt->execute([':student_id' => $studentData['student_id']]);
        $myEnrollments = $stmt->fetchAll();
    }
    
    // Get available sections for browsing (not enrolled yet)
    $enrolledSectionIds = array_column($myEnrollments, 'section_id');
    
    $sql = "SELECT s.*, c.course_code, c.course_title, c.units, t.term_code, 
        i.last_name as instructor_name, i.first_name as instructor_first, r.room_code,
        (SELECT COUNT(*) FROM tblenrollments WHERE section_id = s.section_id) as enrolled_count
        FROM tblsections s 
        LEFT JOIN tblcourses c ON s.course_id = c.course_id 
        LEFT JOIN tblterms t ON s.term_id = t.term_id 
        LEFT JOIN tblinstructors i ON s.instructor_id = i.instructor_id
        LEFT JOIN tblrooms r ON s.room_id = r.room_id";
    
    if (!empty($enrolledSectionIds)) {
        $placeholders = implode(',', array_fill(0, count($enrolledSectionIds), '?'));
        $sql .= " WHERE s.section_id NOT IN ($placeholders)";
    }
    
    $sql .= " ORDER BY t.start_date DESC, c.course_code LIMIT 6";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute(!empty($enrolledSectionIds) ? $enrolledSectionIds : []);
    $availableSections = $stmt->fetchAll();
    
} elseif ($role === ROLE_FACULTY) {
    // Try to find instructor record linked to this faculty user (by email match)
    $instructorStmt = $pdo->prepare("SELECT * FROM tblinstructors WHERE email = :email LIMIT 1");
    $instructorStmt->execute([':email' => $user['username'] . '@school.edu']);
    $instructorData = $instructorStmt->fetch();
    
    // Get MY sections (where I'm the instructor)
    $mySections = [];
    if ($instructorData) {
        $stmt = $pdo->prepare("SELECT s.*, c.course_code, c.course_title, t.term_code, r.room_code,
            (SELECT COUNT(*) FROM tblenrollments WHERE section_id = s.section_id AND status = 'Enrolled') as enrolled_count
            FROM tblsections s 
            LEFT JOIN tblcourses c ON s.course_id = c.course_id 
            LEFT JOIN tblterms t ON s.term_id = t.term_id 
            LEFT JOIN tblrooms r ON s.room_id = r.room_id
            WHERE s.instructor_id = :iid
            ORDER BY t.start_date DESC, c.course_code");
        $stmt->execute([':iid' => $instructorData['instructor_id']]);
        $mySections = $stmt->fetchAll();
    }
    
    // Get recent enrollments in MY sections (if instructor linked) or all (if not)
    if ($instructorData) {
        $stmt = $pdo->prepare("SELECT e.*, st.student_no, st.last_name as student_name, st.first_name as student_first,
            s.section_code, c.course_code, c.course_title
            FROM tblenrollments e 
            LEFT JOIN tblstudents st ON e.student_id = st.student_id
            LEFT JOIN tblsections s ON e.section_id = s.section_id 
            LEFT JOIN tblcourses c ON s.course_id = c.course_id 
            WHERE s.instructor_id = :iid
            ORDER BY e.date_enrolled DESC LIMIT 5");
        $stmt->execute([':iid' => $instructorData['instructor_id']]);
    } else {
        $stmt = $pdo->prepare("SELECT e.*, st.student_no, st.last_name as student_name, st.first_name as student_first,
            s.section_code, c.course_code, c.course_title
            FROM tblenrollments e 
            LEFT JOIN tblstudents st ON e.student_id = st.student_id
            LEFT JOIN tblsections s ON e.section_id = s.section_id 
            LEFT JOIN tblcourses c ON s.course_id = c.course_id 
            ORDER BY e.date_enrolled DESC LIMIT 5");
        $stmt->execute();
    }
    $myEnrollments = $stmt->fetchAll();
    
    // Get all sections with enrollment counts (for overview)
    $stmt = $pdo->prepare("SELECT s.*, c.course_code, c.course_title, t.term_code, r.room_code,
        i.last_name as instructor_name,
        (SELECT COUNT(*) FROM tblenrollments WHERE section_id = s.section_id) as enrolled_count
        FROM tblsections s 
        LEFT JOIN tblcourses c ON s.course_id = c.course_id 
        LEFT JOIN tblterms t ON s.term_id = t.term_id 
        LEFT JOIN tblrooms r ON s.room_id = r.room_id
        LEFT JOIN tblinstructors i ON s.instructor_id = i.instructor_id
        ORDER BY t.start_date DESC, c.course_code LIMIT 5");
    $stmt->execute();
    $availableSections = $stmt->fetchAll();
}

// Calculate student stats
$totalUnits = 0;
$completedCourses = 0;
$currentEnrollments = 0;
foreach ($myEnrollments as $e) {
    if ($e['status'] === 'enrolled') $currentEnrollments++;
    if ($e['status'] === 'completed') $completedCourses++;
    if (in_array($e['status'], ['enrolled', 'completed'])) $totalUnits += ($e['units'] ?? 0);
}

include __DIR__ . '/../src/header.php'; 
?>
<div class="dashboard">
    <?php if ($role === ROLE_STUDENT): ?>
    <!-- Student Welcome Banner -->
    <div class="welcome-banner student">
        <div class="welcome-content">
            <h2><i class="fas fa-hand-paper" style="transform: scaleX(-1)"></i> Hello, <?= h($user['full_name']) ?>!</h2>
            <p>Welcome to your student portal. View your enrollments and browse available courses.</p>
        </div>
        <div class="welcome-date">
            <div class="date-display">
                <span class="day" id="current-day"></span>
                <span class="month-year" id="current-month-year"></span>
            </div>
        </div>
    </div>
    
    <!-- Student Stats Tiles -->
    <div class="tiles-grid">
        <div class="tile">
            <div class="tile-title">MY ENROLLMENTS</div>
            <div class="tile-count"><?= $currentEnrollments ?></div>
            <a class="tile-link" href="enrollments.php">View Details →</a>
        </div>
        <div class="tile">
            <div class="tile-title">TOTAL UNITS</div>
            <div class="tile-count"><?= $totalUnits ?></div>
            <span class="tile-link text-muted">This term</span>
        </div>
        <div class="tile">
            <div class="tile-title">COMPLETED</div>
            <div class="tile-count"><?= $completedCourses ?></div>
            <span class="tile-link text-muted">Courses</span>
        </div>
        <div class="tile">
            <div class="tile-title">AVAILABLE SECTIONS</div>
            <div class="tile-count"><?= count($availableSections) ?></div>
            <a class="tile-link" href="sections.php">Browse →</a>
        </div>
        <div class="tile">
            <div class="tile-title">COURSES</div>
            <div class="tile-count"><i class="fas fa-book"></i></div>
            <a class="tile-link" href="courses.php">View Catalog →</a>
        </div>
    </div>

    <!-- Quick Actions Section -->
    <div class="admin-section">
        <h3>Quick Actions</h3>
        <div class="admin-cards-grid">
            <a href="courses.php" class="admin-card-new purple">
                <div class="admin-card-title">COURSE CATALOG</div>
                <div class="admin-card-icon"><i class="fas fa-book"></i></div>
                <span class="admin-card-link">Browse Courses →</span>
            </a>
            <a href="sections.php" class="admin-card-new green">
                <div class="admin-card-title">CLASS SCHEDULE</div>
                <div class="admin-card-icon"><i class="fas fa-calendar-alt"></i></div>
                <span class="admin-card-link">View Sections →</span>
            </a>
            <a href="prerequisites.php" class="admin-card-new pink">
                <div class="admin-card-title">PREREQUISITES</div>
                <div class="admin-card-icon"><i class="fas fa-link"></i></div>
                <span class="admin-card-link">Check Requirements →</span>
            </a>
            <a href="enrollments.php?action=self_enroll" class="admin-card-new orange">
                <div class="admin-card-title">ENROLL NOW</div>
                <div class="admin-card-icon"><i class="fas fa-check-circle"></i></div>
                <span class="admin-card-link">Register for Courses →</span>
            </a>
        </div>
    </div>

    <!-- Student Dashboard Grid -->
    <div class="dashboard-grid-full">
        <!-- My Current Enrollments -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class="fas fa-file-alt"></i> My Enrollments</h3>
                <a href="enrollments.php" class="card-link">View All &#8594;</a>
            </div>
            <div class="card-content">
                <?php if (empty($myEnrollments)): ?>
                <div class="empty-state">
                    <span class="empty-icon"><i class="fas fa-file-alt"></i></span>
                    <p>You're not enrolled in any courses yet</p>
                    <a href="sections.php" class="btn mt-2">Browse Sections</a>
                </div>
                <?php else: ?>
                <div class="enrollment-list">
                    <?php foreach ($myEnrollments as $enrollment): ?>
                    <div class="enrollment-item">
                        <div class="enrollment-course">
                            <div class="course-code"><?= h($enrollment['course_code']) ?></div>
                            <div class="course-title"><?= h($enrollment['course_title']) ?></div>
                            <div class="course-meta">
                                Section <?= h($enrollment['section_code']) ?> &#8226; 
                                <?= h($enrollment['day_pattern']) ?> <?= h($enrollment['start_time']) ?>-<?= h($enrollment['end_time']) ?>
                                <?php if ($enrollment['room_code']): ?> &#8226; <?= h($enrollment['room_code']) ?><?php endif; ?>
                            </div>
                            <?php if ($enrollment['instructor_name']): ?>
                            <div class="course-instructor"><i class="fas fa-chalkboard-user"></i> <?= h($enrollment['instructor_name']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="enrollment-status">
                            <span class="status-badge <?= $enrollment['status'] ?>"><?= ucfirst(h($enrollment['status'])) ?></span>
                            <?php if ($enrollment['letter_grade']): ?>
                            <span class="grade-badge"><?= h($enrollment['letter_grade']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Available Sections to Browse -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class="fas fa-book"></i> Available Sections</h3>
                <a href="sections.php" class="card-link">Browse All →</a>
            </div>
            <div class="card-content">
                <?php if (empty($availableSections)): ?>
                <div class="empty-state">
                    <span class="empty-icon"><i class="fas fa-file-alt"></i></span>
                    <p>No sections available at this time</p>
                </div>
                <?php else: ?>
                <div class="sections-list">
                    <?php foreach ($availableSections as $section): ?>
                    <div class="section-item">
                        <div class="section-info">
                            <div class="section-code"><?= h($section['course_code']) ?>-<?= h($section['section_code']) ?></div>
                            <div class="section-title"><?= h($section['course_title']) ?> (<?= h($section['units']) ?> units)</div>
                            <div class="section-meta">
                                <?= h($section['day_pattern'] ?? 'TBA') ?> 
                                <?= $section['start_time'] ? h($section['start_time']) . '-' . h($section['end_time']) : 'TBA' ?>
                                <?php if ($section['room_code']): ?> &#8226; <?= h($section['room_code']) ?><?php endif; ?>
                            </div>
                            <?php if ($section['instructor_name']): ?>
                            <div class="section-instructor"><i class="fas fa-chalkboard-user"></i> <?= h($section['instructor_name']) ?>, <?= h($section['instructor_first']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="section-stats">
                            <span class="enrolled-count"><?= $section['enrolled_count'] ?></span>
                            <span class="enrolled-label">enrolled</span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php elseif ($role === ROLE_FACULTY): ?>
    <!-- Faculty Welcome Banner -->
    <div class="welcome-banner faculty">
        <div class="welcome-content">
            <h2><i class="fas fa-hand-paper" style="transform: scaleX(-1)"></i> Hello, <?= h($user['full_name']) ?>!</h2>
            <p>Welcome to your faculty dashboard. <?= $instructorData ? 'Manage your classes and student enrollments.' : 'Manage courses, sections, and student enrollments.' ?></p>
        </div>
        <div class="welcome-date">
            <div class="date-display">
                <span class="day" id="current-day"></span>
                <span class="month-year" id="current-month-year"></span>
            </div>
        </div>
    </div>
    
    <!-- Faculty Stats Tiles -->
    <div class="tiles-grid">
        <?php if ($instructorData): ?>
        <div class="tile highlight">
            <div class="tile-title">MY CLASSES</div>
            <div class="tile-count"><?= count($mySections) ?></div>
            <span class="tile-link">This term</span>
        </div>
        <?php endif; ?>
        <div class="tile" data-key="students">
            <div class="tile-title">STUDENTS</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="students.php">Manage &#8594;</a>
        </div>
        <div class="tile" data-key="courses">
            <div class="tile-title">COURSES</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="courses.php">Manage &#8594;</a>
        </div>
        <div class="tile" data-key="sections">
            <div class="tile-title">SECTIONS</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="sections.php">Manage &#8594;</a>
        </div>
        <div class="tile" data-key="enrollments">
            <div class="tile-title">ENROLLMENTS</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="enrollments.php">Manage &#8594;</a>
        </div>
    </div>

    <!-- Faculty Stats Tiles - Row 2 (View Only) -->
    <div class="tiles-grid mt-2">
        <div class="tile" data-key="instructors">
            <div class="tile-title">INSTRUCTORS</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="instructors.php">View →</a>
        </div>
        <div class="tile" data-key="rooms">
            <div class="tile-title">ROOMS</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="rooms.php">View →</a>
        </div>
        <div class="tile" data-key="terms">
            <div class="tile-title">TERMS</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="terms.php">View →</a>
        </div>
        <div class="tile" data-key="programs">
            <div class="tile-title">PROGRAMS</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="programs.php">View →</a>
        </div>
        <div class="tile" data-key="departments">
            <div class="tile-title">DEPARTMENTS</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="departments.php">View →</a>
        </div>
    </div>

    <?php if ($instructorData && !empty($mySections)): ?>
    <!-- My Classes Section -->
    <div class="my-classes-section">
        <div class="section-header">
            <h3><i class="fas fa-book"></i> My Classes</h3>
            <a href="faculty-classes.php" class="btn sm">See All Classes →</a>
        </div>
        <div class="my-classes-grid">
            <?php foreach (array_slice($mySections, 0, 2) as $sec): ?>
            <div class="my-class-card">
                <div class="my-class-header">
                    <span class="my-class-code"><?= h($sec['course_code']) ?></span>
                    <span class="my-class-section">Section <?= h($sec['section_code']) ?></span>
                </div>
                <div class="my-class-body">
                    <div class="my-class-title"><?= h($sec['course_title']) ?></div>
                    <div class="my-class-meta">
                        <div class="meta-item">
                            <span class="meta-icon"><i class="fas fa-calendar-alt"></i></span>
                            <span><?= h($sec['term_code'] ?? 'TBA') ?></span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-icon"><i class="fas fa-map-pin"></i></span>
                            <span><?= h($sec['room_code'] ?? 'TBA') ?></span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-icon"><i class="fas fa-clock"></i></span>
                            <span><?= h($sec['day_pattern'] ?? 'TBA') ?> <?= $sec['start_time'] ? date('g:ia', strtotime($sec['start_time'])) . '-' . date('g:ia', strtotime($sec['end_time'])) : '' ?></span>
                        </div>
                    </div>
                    <div class="my-class-students">
                        <div class="student-count"><?= $sec['enrolled_count'] ?></div>
                        <div class="student-label">students enrolled</div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <style>
    .my-classes-section {
        margin-top: 24px;
        background: var(--bg-secondary);
        border-radius: var(--radius-lg);
        padding: 24px;
        border: 1px solid var(--border-color);
    }
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .section-header h3 {
        margin: 0;
        font-size: 18px;
        color: var(--text-primary);
    }
    .section-count {
        font-size: 13px;
        color: var(--text-muted);
        background: var(--bg-tertiary);
        padding: 4px 12px;
        border-radius: 20px;
    }
    .my-classes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 16px;
    }
    .my-class-card {
        background: var(--bg-tertiary);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .my-class-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }
    .my-class-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 12px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .my-class-code {
        font-weight: 700;
        font-size: 15px;
    }
    .my-class-section {
        background: rgba(255,255,255,0.2);
        padding: 2px 10px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 500;
    }
    .my-class-body {
        padding: 16px;
    }
    .my-class-title {
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 12px;
        color: var(--text-primary);
        line-height: 1.3;
    }
    .my-class-meta {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 12px;
    }
    .meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: var(--text-muted);
    }
    .meta-icon {
        width: 16px;
        text-align: center;
    }
    .my-class-students {
        display: flex;
        align-items: baseline;
        gap: 6px;
        padding-top: 12px;
        border-top: 1px solid var(--border-color);
    }
    .student-count {
        font-size: 24px;
        font-weight: 700;
        color: var(--primary);
    }
    .student-label {
        font-size: 12px;
        color: var(--text-muted);
    }
    .my-class-actions {
        padding: 12px 16px;
        background: var(--bg-secondary);
        border-top: 1px solid var(--border-color);
        display: flex;
        gap: 8px;
    }
    .my-class-actions .btn {
        flex: 1;
        text-align: center;
        font-size: 12px;
        padding: 8px 12px;
    }
    .tile.highlight {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
    }
    .tile.highlight .tile-title,
    .tile.highlight .tile-link {
        color: rgba(255,255,255,0.8);
    }
    .tile.highlight .tile-count {
        color: white;
    }
    </style>
    <?php endif; ?>

    <!-- Faculty Dashboard Grid -->
    <div class="dashboard-grid-full">
        <!-- Recent Enrollments -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class="fas fa-file-alt"></i> <?= $instructorData ? 'Recent Enrollments in My Classes' : 'Recent Enrollments' ?></h3>
                <a href="enrollments.php" class="card-link">View All &#8594;</a>
            </div>
            <div class="card-content">
                <?php if (empty($myEnrollments)): ?>
                <div class="empty-state">
                    <span class="empty-icon"><i class="fas fa-file-alt"></i></span>
                    <p>No recent enrollments</p>
                </div>
                <?php else: ?>
                <div class="enrollment-list">
                    <?php foreach ($myEnrollments as $enrollment): ?>
                    <div class="enrollment-item">
                        <div class="enrollment-course">
                            <div class="course-code"><?= h($enrollment['student_no']) ?> - <?= h($enrollment['student_name']) ?>, <?= h($enrollment['student_first']) ?></div>
                            <div class="course-title"><?= h($enrollment['course_code']) ?> - <?= h($enrollment['course_title']) ?></div>
                            <div class="course-meta">Section <?= h($enrollment['section_code']) ?></div>
                        </div>
                        <div class="enrollment-status">
                            <span class="status-badge <?= $enrollment['status'] ?>"><?= ucfirst(h($enrollment['status'])) ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Sections Overview -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class="fas fa-book"></i> Sections Overview</h3>
                <a href="sections.php" class="card-link">View All →</a>
            </div>
            <div class="card-content">
                <?php if (empty($availableSections)): ?>
                <div class="empty-state">
                    <span class="empty-icon"><i class="fas fa-calendar-alt"></i></span>
                    <p>No sections available</p>
                </div>
                <?php else: ?>
                <div class="sections-list">
                    <?php foreach ($availableSections as $section): ?>
                    <div class="section-item">
                        <div class="section-info">
                            <div class="section-code"><?= h($section['course_code']) ?>-<?= h($section['section_code']) ?></div>
                            <div class="section-title"><?= h($section['course_title']) ?></div>
                            <div class="section-meta">
                                <?= h($section['term_code'] ?? 'TBA') ?>
                                <?php if ($section['room_code']): ?> &#8226; <?= h($section['room_code']) ?><?php endif; ?>
                            </div>
                            <?php if ($section['instructor_name']): ?>
                            <div class="section-instructor">Instructor: <?= h($section['instructor_name']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="section-stats">
                            <span class="enrolled-count"><?= $section['enrolled_count'] ?></span>
                            <span class="enrolled-label">enrolled</span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php else: ?>
    <!-- Super Admin Welcome Banner -->
    <div class="welcome-banner admin">
        <div class="welcome-content">
            <h2><i class="fas fa-hand-paper" style="transform: scaleX(-1)"></i> Hello, <?= h($user['full_name']) ?>!</h2>
            <p>Welcome to the admin dashboard. You have full administrative access to the system.</p>
        </div>
        <div class="welcome-date">
            <div class="date-display">
                <span class="day" id="current-day"></span>
                <span class="month-year" id="current-month-year"></span>
            </div>
        </div>
    </div>
    
    <!-- Admin Stats Tiles - Row 1 -->
    <div class="tiles-grid" id="dashboardTiles">
        <div class="tile" data-key="students">
            <div class="tile-title">STUDENTS</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="students.php">Manage &#8594;</a>
        </div>
        <div class="tile" data-key="courses">
            <div class="tile-title">COURSES</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="courses.php">Manage &#8594;</a>
        </div>
        <div class="tile" data-key="instructors">
            <div class="tile-title">INSTRUCTORS</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="instructors.php">Manage &#8594;</a>
        </div>
        <div class="tile" data-key="enrollments">
            <div class="tile-title">ENROLLMENTS</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="enrollments.php">Manage &#8594;</a>
        </div>
        <div class="tile" data-key="departments">
            <div class="tile-title">DEPARTMENTS</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="departments.php">Manage &#8594;</a>
        </div>
    </div>
    
    <!-- Admin Stats Tiles - Row 2 -->
    <div class="tiles-grid mt-2">
        <div class="tile" data-key="programs">
            <div class="tile-title">PROGRAMS</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="programs.php">Manage &#8594;</a>
        </div>
        <div class="tile" data-key="rooms">
            <div class="tile-title">ROOMS</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="rooms.php">Manage &#8594;</a>
        </div>
        <div class="tile" data-key="terms">
            <div class="tile-title">TERMS</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="terms.php">Manage &#8594;</a>
        </div>
        <div class="tile" data-key="sections">
            <div class="tile-title">SECTIONS</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="sections.php">Manage &#8594;</a>
        </div>
        <div class="tile" data-key="prerequisites">
            <div class="tile-title">PREREQUISITES</div>
            <div class="tile-count">&#8212;</div>
            <a class="tile-link" href="prerequisites.php">Manage &#8594;</a>
        </div>
    </div>
    
    <!-- Administration Section -->
    <div class="admin-section">
        <h3><i class="fas fa-wrench"></i> Administration</h3>
        <div class="admin-cards-grid">
            <div class="admin-card-new purple">
                <div class="admin-card-title">USER MANAGEMENT</div>
                <div class="admin-card-icon"><i class="fas fa-user"></i></div>
                <a class="admin-card-link" href="users.php">Manage Users →</a>
            </div>
            <div class="admin-card-new green">
                <div class="admin-card-title">BACKUP & RESTORE</div>
                <div class="admin-card-icon"><i class="fas fa-save"></i></div>
                <a class="admin-card-link" href="backup.php">Manage Backups →</a>
            </div>
            <div class="admin-card-new pink">
                <div class="admin-card-title">SYSTEM MAINTENANCE</div>
                <div class="admin-card-icon"><i class="fas fa-wrench"></i></div>
                <a class="admin-card-link" href="maintenance.php">View Status →</a>
            </div>
            <div class="admin-card-new orange">
                <div class="admin-card-title">AUDIT LOGS</div>
                <div class="admin-card-icon"><i class="fas fa-file-alt"></i></div>
                <a class="admin-card-link" href="audit.php">View Logs →</a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
// Load dashboard counts via AJAX
document.addEventListener('DOMContentLoaded', function() {
    // Set current date dynamically
    const now = new Date();
    const day = now.getDate().toString().padStart(2, '0');
    const months = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];
    const month = months[now.getMonth()];
    const year = now.getFullYear();
    
    const dayEl = document.getElementById('current-day');
    const monthYearEl = document.getElementById('current-month-year');
    if (dayEl) dayEl.textContent = day;
    if (monthYearEl) monthYearEl.textContent = month + ' ' + year;

    // Load tile counts
    const tiles = document.querySelectorAll('.tile[data-key]');
    tiles.forEach(tile => {
        const key = tile.dataset.key;
        fetch('process.php?action=count&table=' + key)
            .then(r => r.json())
            .then(data => {
                if (data.count !== undefined) {
                    tile.querySelector('.tile-count').textContent = data.count;
                }
            })
            .catch(() => {});
    });
});
</script>

<?php include __DIR__ . '/../src/footer.php'; ?>
