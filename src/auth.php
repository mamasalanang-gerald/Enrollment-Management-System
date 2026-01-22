<?php
// src/auth.php - Authentication and RBAC system
session_start();

require_once __DIR__ . '/config.php';

// Role constants
define('ROLE_SUPER_ADMIN', 'super_admin');
define('ROLE_FACULTY', 'faculty');
define('ROLE_STUDENT', 'student');

// Role permissions - Sensible defaults (used as fallback if DB not available)
// Super Admin: Full access to everything
// Faculty: Can manage academic content (courses, sections, enrollments, students) but not system settings
// Student: View-only access to their own enrollment data and course catalog
$DEFAULT_ROLE_PERMISSIONS = [
    ROLE_SUPER_ADMIN => [
        'manage_users' => true,
        'manage_permissions' => true,
        'backup_restore' => true,
        'system_maintenance' => true,
        'view_audit_logs' => true,
        'manage_departments' => true,
        'manage_programs' => true,
        'manage_courses' => true,
        'manage_prerequisites' => true,
        'manage_instructors' => true,
        'manage_students' => true,
        'manage_rooms' => true,
        'manage_terms' => true,
        'manage_sections' => true,
        'manage_enrollments' => true,
        'view_reports' => true,
        'export_data' => true,
    ],
    ROLE_FACULTY => [
        'manage_users' => false,
        'manage_permissions' => false,
        'backup_restore' => false,
        'system_maintenance' => false,
        'view_audit_logs' => false,
        'manage_departments' => false,  // View only (via faculty_view in nav)
        'manage_programs' => false,     // View only (via faculty_view in nav)
        'manage_courses' => true,       // Can manage courses
        'manage_prerequisites' => true, // Can manage prerequisites
        'manage_instructors' => false,  // View only (via faculty_view in nav)
        'manage_students' => true,      // Can manage student records
        'manage_rooms' => false,        // View only (via faculty_view in nav)
        'manage_terms' => false,        // View only (via faculty_view in nav)
        'manage_sections' => true,      // Can manage sections
        'manage_enrollments' => true,   // Can manage enrollments
        'view_reports' => true,
        'export_data' => true,
    ],
    ROLE_STUDENT => [
        'manage_users' => false,
        'manage_permissions' => false,
        'backup_restore' => false,
        'system_maintenance' => false,
        'view_audit_logs' => false,
        'manage_departments' => false,
        'manage_programs' => false,
        'manage_courses' => false,      // View only (via student_view in nav)
        'manage_prerequisites' => false,// View only (via student_view in nav)
        'manage_instructors' => false,
        'manage_students' => false,     // Cannot access student records
        'manage_rooms' => false,
        'manage_terms' => false,
        'manage_sections' => false,     // View only (via student_view in nav)
        'manage_enrollments' => false,  // View only their own (via student_view in nav)
        'view_reports' => false,
        'export_data' => false,
    ],
];

// Load permissions from database or use defaults
function loadRolePermissions() {
    global $pdo, $DEFAULT_ROLE_PERMISSIONS;
    
    try {
        // Check if table exists
        $stmt = $pdo->query("SHOW TABLES LIKE 'tblrole_permissions'");
        if ($stmt->rowCount() === 0) {
            return $DEFAULT_ROLE_PERMISSIONS;
        }
        
        // Load from database
        $stmt = $pdo->query("SELECT role, permission, granted FROM tblrole_permissions");
        $rows = $stmt->fetchAll();
        
        if (empty($rows)) {
            return $DEFAULT_ROLE_PERMISSIONS;
        }
        
        $permissions = $DEFAULT_ROLE_PERMISSIONS;
        foreach ($rows as $row) {
            if (isset($permissions[$row['role']])) {
                $permissions[$row['role']][$row['permission']] = (bool)$row['granted'];
            }
        }
        
        return $permissions;
    } catch (Exception $e) {
        return $DEFAULT_ROLE_PERMISSIONS;
    }
}

$ROLE_PERMISSIONS = loadRolePermissions();

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function getCurrentUser(): ?array {
    if (!isLoggedIn()) return null;
    return [
        'user_id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'role' => $_SESSION['role'],
        'full_name' => $_SESSION['full_name'],
    ];
}

function getUserRole(): ?string {
    return $_SESSION['role'] ?? null;
}

function isStudent(): bool {
    return getUserRole() === ROLE_STUDENT;
}

function isFaculty(): bool {
    return getUserRole() === ROLE_FACULTY;
}

function isSuperAdmin(): bool {
    return getUserRole() === ROLE_SUPER_ADMIN;
}

function hasPermission(string $permission): bool {
    global $ROLE_PERMISSIONS;
    $role = getUserRole();
    if (!$role) return false;
    return $ROLE_PERMISSIONS[$role][$permission] ?? false;
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function requirePermission(string $permission): void {
    requireLogin();
    if (!hasPermission($permission)) {
        http_response_code(403);
        die('<h1>Access Denied</h1><p>You do not have permission to access this page.</p><a href="index.php">Go Home</a>');
    }
}

function login(string $username, string $password): array {
    global $pdo;
    
    $stmt = $pdo->prepare('SELECT * FROM tblusers WHERE username = :username AND is_active = 1');
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();
    
    if (!$user || !password_verify($password, $user['password_hash'])) {
        logAudit(null, 'login_failed', 'tblusers', null, "Failed login attempt for: $username");
        return ['success' => false, 'error' => 'Invalid username or password'];
    }
    
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['full_name'] = $user['full_name'];
    
    // Update last login
    $pdo->prepare('UPDATE tblusers SET last_login = NOW() WHERE user_id = :id')
        ->execute([':id' => $user['user_id']]);
    
    logAudit($user['user_id'], 'login', 'tblusers', $user['user_id'], 'User logged in');
    
    return ['success' => true, 'user' => $user];
}

function logout(): void {
    if (isLoggedIn()) {
        logAudit($_SESSION['user_id'], 'logout', 'tblusers', $_SESSION['user_id'], 'User logged out');
    }
    session_destroy();
    header('Location: login.php');
    exit;
}

function generateCSRFToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRFToken(?string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token ?? '');
}

function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' . h(generateCSRFToken()) . '">';
}

function requireCSRF(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!validateCSRFToken($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            die('Invalid CSRF token');
        }
    }
}

function logAudit(?int $userId, string $action, ?string $tableName, ?int $recordId, ?string $details = null): void {
    global $pdo;
    try {
        $stmt = $pdo->prepare('INSERT INTO tblaudit_logs (user_id, action, table_name, record_id, details, ip_address, user_agent) VALUES (:uid, :action, :tbl, :rid, :details, :ip, :ua)');
        $stmt->execute([
            ':uid' => $userId,
            ':action' => $action,
            ':tbl' => $tableName,
            ':rid' => $recordId,
            ':details' => $details,
            ':ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            ':ua' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        ]);
    } catch (Exception $e) {
        // Silently fail - don't break the app if audit logging fails
    }
}

function hashPassword(string $password): string {
    return password_hash($password, PASSWORD_DEFAULT);
}
