<?php
require_once __DIR__ . '/auth.php';
requireLogin();

$user = getCurrentUser();
$current = basename($_SERVER['SCRIPT_NAME'] ?? '');

// Define navigation groups
// student_view: allows students to see the page (view-only, filtered to their own data)
// faculty_view: allows faculty to see the page (view-only for reference data)
$navGroups = [
    'main' => [
        'icon' => '<i class="fas fa-home"></i>',
        'label' => 'Dashboard',
        'items' => [
            ['href' => 'index.php', 'icon' => '<i class="fas fa-home"></i>', 'label' => 'Home', 'always' => true, 'hideGroupLabel' => true],
        ]
    ],
    'academic' => [
        'icon' => '<i class="fas fa-book"></i>',
        'label' => 'Academic',
        'items' => [
            ['href' => 'courses.php', 'icon' => '<i class="fas fa-book-open"></i>', 'label' => 'Courses', 'permission' => 'manage_courses', 'student_view' => true, 'faculty_view' => true],
            ['href' => 'prerequisites.php', 'icon' => '<i class="fas fa-link"></i>', 'label' => 'Prerequisites', 'permission' => 'manage_prerequisites', 'student_view' => true, 'faculty_view' => true],
            ['href' => 'departments.php', 'icon' => '<i class="fas fa-building"></i>', 'label' => 'Departments', 'permission' => 'manage_departments', 'faculty_view' => true],
            ['href' => 'programs.php', 'icon' => '<i class="fas fa-graduation-cap"></i>', 'label' => 'Programs', 'permission' => 'manage_programs', 'faculty_view' => true],
        ]
    ],
    'people' => [
        'icon' => '<i class="fas fa-users"></i>',
        'label' => 'People',
        'items' => [
            ['href' => 'students.php', 'icon' => '<i class="fas fa-user-graduate"></i>', 'label' => 'Students', 'permission' => 'manage_students'],
            ['href' => 'instructors.php', 'icon' => '<i class="fas fa-chalkboard-user"></i>', 'label' => 'Instructors', 'permission' => 'manage_instructors', 'faculty_view' => true],
        ]
    ],
    'scheduling' => [
        'icon' => '<i class="fas fa-calendar"></i>',
        'label' => 'Scheduling',
        'items' => [
            ['href' => 'faculty-classes.php', 'icon' => '<i class="fas fa-book"></i>', 'label' => 'My Classes', 'faculty_view' => true],
            ['href' => 'sections.php', 'icon' => '<i class="fas fa-pen"></i>', 'label' => 'Sections', 'permission' => 'manage_sections', 'student_view' => true, 'faculty_view' => true],
            ['href' => 'terms.php', 'icon' => '<i class="fas fa-calendar"></i>', 'label' => 'Terms', 'permission' => 'manage_terms', 'faculty_view' => true],
            ['href' => 'rooms.php', 'icon' => '<i class="fas fa-landmark"></i>', 'label' => 'Rooms', 'permission' => 'manage_rooms', 'faculty_view' => true],
        ]
    ],
    'enrollment' => [
        'icon' => '<i class="fas fa-check"></i>',
        'label' => 'Enrollment',
        'items' => [
            ['href' => 'enrollments.php', 'icon' => '<i class="fas fa-clipboard"></i>', 'label' => 'My Enrollments', 'student_view' => true],
            ['href' => 'enrollments.php', 'icon' => '<i class="fas fa-check"></i>', 'label' => 'Enrollments', 'permission' => 'manage_enrollments'],
            ['href' => 'process.php', 'icon' => '<i class="fas fa-cogs"></i>', 'label' => 'Process', 'permission' => 'manage_enrollments'],
        ]
    ],
    'admin' => [
        'icon' => '<i class="fas fa-cog"></i>',
        'label' => 'Administration',
        'items' => [
            ['href' => 'users.php', 'icon' => '<i class="fas fa-user"></i>', 'label' => 'Users', 'permission' => 'manage_users'],
            ['href' => 'permissions.php', 'icon' => '<i class="fas fa-key"></i>', 'label' => 'Permissions', 'permission' => 'manage_permissions'],
            ['href' => 'backup.php', 'icon' => '<i class="fas fa-save"></i>', 'label' => 'Backup', 'permission' => 'backup_restore'],
            ['href' => 'maintenance.php', 'icon' => '<i class="fas fa-wrench"></i>', 'label' => 'Maintenance', 'permission' => 'system_maintenance'],
            ['href' => 'audit.php', 'icon' => '<i class="fas fa-scroll"></i>', 'label' => 'Audit Log', 'permission' => 'view_audit_logs'],
        ]
    ],
];

function canShowNavItem($item) {
    if (!empty($item['always'])) return true;
    if (!empty($item['permission']) && hasPermission($item['permission'])) return true;
    if (!empty($item['student_view']) && getUserRole() === ROLE_STUDENT) return true;
    if (!empty($item['faculty_view']) && getUserRole() === ROLE_FACULTY) return true;
    return false;
}

function hasVisibleItems($group) {
    foreach ($group['items'] as $item) {
        if (canShowNavItem($item)) return true;
    }
    return false;
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Enrollment Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/DBA/public/assets/style.css?v=<?= time() ?>">
    <script src="/DBA/public/assets/app.js?v=<?= time() ?>"></script>
</head>
<body>
<div class="app-layout">
    <!-- Sidebar Navigation -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h1 class="sidebar-logo"><span class="logo-icon"><i class="fas fa-graduation-cap"></i></span><span class="logo-text"> EMS</span></h1>
            <button class="sidebar-toggle" id="sidebarToggle" title="Toggle Sidebar">≡</button>
        </div>
        
        <div class="sidebar-user">
            <div class="user-avatar"><?= strtoupper(substr($user['full_name'], 0, 1)) ?></div>
            <div class="user-info">
                <span class="user-name"><?= h($user['full_name']) ?></span>
                <span class="role-badge role-<?= h($user['role']) ?>"><?= h(ucfirst(str_replace('_', ' ', $user['role']))) ?></span>
            </div>
        </div>
        
        <nav class="sidebar-nav">
            <?php foreach ($navGroups as $groupKey => $group): ?>
                <?php if (hasVisibleItems($group)): ?>
                    <?php $hideGroupLabel = !empty($group['items'][0]['hideGroupLabel']); ?>
                    <div class="nav-group">
                        <?php if (!$hideGroupLabel): ?>
                        <div class="nav-group-label"><span><?= $group['icon'] ?></span> <span><?= $group['label'] ?></span></div>
                        <?php endif; ?>
                        <?php foreach ($group['items'] as $item): ?>
                            <?php if (canShowNavItem($item)): ?>
                                <a href="<?= $item['href'] ?>" class="nav-item <?= $current === $item['href'] ? 'active' : '' ?>">
                                    <span class="nav-icon"><?= $item['icon'] ?></span>
                                    <span class="nav-label"><?= $item['label'] ?></span>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
        
        <div class="sidebar-footer">
            <a href="logout.php" class="nav-item logout-btn">
                <span class="nav-icon"><i class="fas fa-sign-out-alt"></i></span>
                <span class="nav-label">Logout</span>
            </a>
        </div>
    </aside>
    
    <!-- Main Content -->
    <div class="main-wrapper">
        <header class="top-header">
            <button class="mobile-menu-btn" id="mobileMenuBtn"><i class="fas fa-bars"></i></button>
            <div class="header-title">
                <?php
                // Map filenames to proper page titles
                $pageTitles = [
                    'index.php' => 'Dashboard',
                    'students.php' => 'Students',
                    'courses.php' => 'Courses',
                    'departments.php' => 'Departments',
                    'programs.php' => 'Programs',
                    'instructors.php' => 'Instructors',
                    'sections.php' => 'Sections',
                    'enrollments.php' => 'Enrollments',
                    'terms.php' => 'Terms',
                    'rooms.php' => 'Rooms',
                    'prerequisites.php' => 'Prerequisites',
                    'users.php' => 'User Management',
                    'permissions.php' => 'Permissions',
                    'backup.php' => 'Backup & Restore',
                    'maintenance.php' => 'System Maintenance',
                    'audit.php' => 'Audit Logs',
                    'process.php' => 'Enrollment Process',
                    'faculty-classes.php' => 'My Classes',
                ];
                $pageTitle = $pageTitles[$current] ?? ucfirst(str_replace('.php', '', $current));
                ?>
                <h1 class="page-title"><?= h($pageTitle) ?></h1>
            </div>
            <div class="header-actions">
                <span class="header-user"><?= h($user['full_name']) ?></span>
            </div>
        </header>
        
        <main class="main-content">
