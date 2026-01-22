<?php
// public/permissions.php - Role Permissions Management (Super Admin only)
require_once __DIR__ . '/../src/auth.php';
requirePermission('manage_permissions');

global $pdo, $ROLE_PERMISSIONS;

// Permission categories for better organization
$permissionCategories = [
    'System Administration' => [
        'manage_users' => 'Manage Users',
        'manage_permissions' => 'Manage Permissions',
        'backup_restore' => 'Backup & Restore',
        'system_maintenance' => 'System Maintenance',
        'view_audit_logs' => 'View Audit Logs',
    ],
    'Academic Structure' => [
        'manage_departments' => 'Manage Departments',
        'manage_programs' => 'Manage Programs',
        'manage_courses' => 'Manage Courses',
        'manage_prerequisites' => 'Manage Prerequisites',
    ],
    'People Management' => [
        'manage_instructors' => 'Manage Instructors',
        'manage_students' => 'Manage Students',
    ],
    'Scheduling' => [
        'manage_rooms' => 'Manage Rooms',
        'manage_terms' => 'Manage Terms',
        'manage_sections' => 'Manage Sections',
    ],
    'Enrollment' => [
        'manage_enrollments' => 'Manage Enrollments',
    ],
    'Reporting' => [
        'view_reports' => 'View Reports',
        'export_data' => 'Export Data',
    ],
];

$roles = [
    ROLE_SUPER_ADMIN => ['name' => 'Super Admin', 'color' => '#ef4444', 'description' => 'Full system access', 'editable' => false],
    ROLE_FACULTY => ['name' => 'Faculty', 'color' => '#3b82f6', 'description' => 'Academic management', 'editable' => true],
    ROLE_STUDENT => ['name' => 'Student', 'color' => '#10b981', 'description' => 'Limited access', 'editable' => true],
];

$message = '';
$error = '';

// Ensure permissions table exists
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS `tblrole_permissions` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `role` varchar(50) NOT NULL,
        `permission` varchar(100) NOT NULL,
        `granted` tinyint(1) NOT NULL DEFAULT 0,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `role_permission` (`role`, `permission`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
} catch (Exception $e) {
    // Table might already exist
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();
    
    $roleToEdit = $_POST['role'] ?? '';
    
    if ($roleToEdit && isset($roles[$roleToEdit]) && $roles[$roleToEdit]['editable']) {
        try {
            // Get all permissions
            $allPermissions = [];
            foreach ($permissionCategories as $perms) {
                $allPermissions = array_merge($allPermissions, array_keys($perms));
            }
            
            // Update each permission
            foreach ($allPermissions as $perm) {
                $granted = isset($_POST['perm'][$perm]) ? 1 : 0;
                
                $stmt = $pdo->prepare("INSERT INTO tblrole_permissions (role, permission, granted) 
                    VALUES (:role, :perm, :granted) 
                    ON DUPLICATE KEY UPDATE granted = :granted2");
                $stmt->execute([
                    ':role' => $roleToEdit,
                    ':perm' => $perm,
                    ':granted' => $granted,
                    ':granted2' => $granted,
                ]);
            }
            
            logAudit($_SESSION['user_id'], 'update', 'tblrole_permissions', null, "Updated permissions for role: $roleToEdit");
            $message = "Permissions for " . $roles[$roleToEdit]['name'] . " updated successfully!";
            
            // Reload permissions
            $ROLE_PERMISSIONS = loadRolePermissions();
            
        } catch (Exception $e) {
            $error = "Error updating permissions: " . $e->getMessage();
        }
    }
}

// Check which role to edit
$editRole = $_GET['edit'] ?? null;

include __DIR__ . '/../src/header.php';
?>

<?php if ($message): ?>
<div class="success-box"><?= h($message) ?></div>
<?php endif; ?>

<?php if ($error): ?>
<div class="error-box"><?= h($error) ?></div>
<?php endif; ?>

<?php if ($editRole && isset($roles[$editRole]) && $roles[$editRole]['editable']): ?>
<!-- Edit Mode -->
<div style="margin-bottom: 16px;">
    <a href="permissions.php" class="btn secondary">← Back to Overview</a>
</div>

<form method="post">
    <?= csrfField() ?>
    <input type="hidden" name="role" value="<?= h($editRole) ?>">
    
    <div class="permission-edit-card" style="border-left: 4px solid <?= $roles[$editRole]['color'] ?>">
        <div class="permission-edit-header">
            <h3>Edit <?= h($roles[$editRole]['name']) ?> Permissions</h3>
            <p><?= h($roles[$editRole]['description']) ?></p>
        </div>
        
        <div class="permission-edit-body">
            <?php foreach ($permissionCategories as $category => $permissions): ?>
            <div class="permission-edit-category">
                <div class="permission-category-title"><?= h($category) ?></div>
                <div class="permission-checkboxes">
                    <?php foreach ($permissions as $permKey => $permLabel): ?>
                    <?php $isGranted = $ROLE_PERMISSIONS[$editRole][$permKey] ?? false; ?>
                    <label class="permission-checkbox">
                        <input type="checkbox" name="perm[<?= h($permKey) ?>]" <?= $isGranted ? 'checked' : '' ?>>
                        <span class="checkmark"></span>
                        <span class="label-text"><?= h($permLabel) ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="permission-edit-footer">
            <button type="submit" class="btn">Save Changes</button>
            <a href="permissions.php" class="btn secondary">Cancel</a>
        </div>
    </div>
</form>

<?php else: ?>
<!-- View Mode -->
<p class="text-muted mb-3">Manage what each role can access in the system. Click "Edit" to modify permissions.</p>

<div class="permission-grid">
    <?php foreach ($roles as $roleKey => $roleInfo): ?>
    <div class="permission-card">
        <div class="permission-card-header" style="border-left: 4px solid <?= $roleInfo['color'] ?>">
            <div style="flex:1">
                <h3><?= h($roleInfo['name']) ?></h3>
                <span class="permission-desc"><?= h($roleInfo['description']) ?></span>
            </div>
            <?php if ($roleInfo['editable']): ?>
            <a href="permissions.php?edit=<?= h($roleKey) ?>" class="btn ghost" style="padding:6px 12px;font-size:13px">Edit</a>
            <?php else: ?>
            <span style="color:var(--text-muted);font-size:12px">Protected</span>
            <?php endif; ?>
        </div>
        <div class="permission-card-body">
            <?php foreach ($permissionCategories as $category => $permissions): ?>
            <div class="permission-category">
                <div class="permission-category-title"><?= h($category) ?></div>
                <div class="permission-list">
                    <?php foreach ($permissions as $permKey => $permLabel): ?>
                    <?php $hasPermission = $ROLE_PERMISSIONS[$roleKey][$permKey] ?? false; ?>
                    <div class="permission-item <?= $hasPermission ? 'granted' : 'denied' ?>">
                        <span class="permission-icon"><?= $hasPermission ? '<i class="fas fa-check" style="color:green"></i>' : '<i class="fas fa-times" style="color:red"></i>' ?></span>
                        <span class="permission-label"><?= h($permLabel) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="info-box mt-4">
    <h4 class="mb-1">About Role Permissions</h4>
    <p class="text-muted">
        <strong>Super Admin</strong> permissions cannot be modified to ensure system security.
        You can customize <strong>Faculty</strong> and <strong>Student</strong> permissions as needed.
    </p>
</div>
<?php endif; ?>

<style>
.permission-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 24px;
}

.permission-card {
    background: var(--bg-secondary);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-color);
    overflow: hidden;
}

.permission-card-header {
    padding: 20px;
    background: var(--bg-tertiary);
    border-bottom: 1px solid var(--border-color);
    display: flex;
    align-items: center;
    gap: 16px;
}

.permission-card-header h3 {
    margin: 0 0 4px 0;
    font-size: 18px;
}

.permission-desc {
    color: var(--text-muted);
    font-size: 13px;
}

.permission-card-body {
    padding: 16px 20px;
}

.permission-category {
    margin-bottom: 16px;
}

.permission-category:last-child {
    margin-bottom: 0;
}

.permission-category-title {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-muted);
    margin-bottom: 8px;
    padding-bottom: 6px;
    border-bottom: 1px solid var(--border-color);
}

.permission-list {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.permission-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    padding: 6px 10px;
    border-radius: 6px;
}

.permission-item.granted {
    background: rgba(16, 185, 129, 0.1);
    color: #059669;
}

.permission-item.denied {
    background: rgba(239, 68, 68, 0.05);
    color: var(--text-muted);
}

.permission-icon {
    font-weight: 700;
    width: 16px;
    text-align: center;
}

.permission-item.granted .permission-icon {
    color: #10b981;
}

.permission-item.denied .permission-icon {
    color: #ef4444;
    opacity: 0.5;
}

/* Edit Mode Styles */
.permission-edit-card {
    background: var(--bg-secondary);
    border-radius: var(--radius-lg);
    border: 1px solid var(--border-color);
    overflow: hidden;
    max-width: 800px;
}

.permission-edit-header {
    padding: 24px;
    background: var(--bg-tertiary);
    border-bottom: 1px solid var(--border-color);
}

.permission-edit-header h3 {
    margin: 0 0 4px 0;
    font-size: 20px;
}

.permission-edit-header p {
    margin: 0;
    color: var(--text-muted);
    font-size: 14px;
}

.permission-edit-body {
    padding: 24px;
}

.permission-edit-category {
    margin-bottom: 24px;
}

.permission-edit-category:last-child {
    margin-bottom: 0;
}

.permission-checkboxes {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 12px;
}

.permission-checkbox {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    background: var(--bg-tertiary);
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
    font-weight: normal;
    text-transform: none;
    letter-spacing: normal;
}

.permission-checkbox:hover {
    background: var(--bg-primary);
}

.permission-checkbox input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: var(--primary);
}

.permission-checkbox .label-text {
    font-size: 14px;
    color: var(--text-primary);
}

.permission-edit-footer {
    padding: 20px 24px;
    background: var(--bg-tertiary);
    border-top: 1px solid var(--border-color);
    display: flex;
    gap: 12px;
}
</style>

<?php include __DIR__ . '/../src/footer.php'; ?>
