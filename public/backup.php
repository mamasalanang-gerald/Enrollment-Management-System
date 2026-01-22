<?php
// public/backup.php - Backup & Restore Module (Super Admin only)
require_once __DIR__ . '/../src/auth.php';
requirePermission('backup_restore');

$action = $_GET['action'] ?? 'list';
$backupDir = __DIR__ . '/../backups';

// Ensure backup directory exists
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

// Tables to backup
$tables = [
    'tbldepartments', 'tblprograms', 'tblstudents', 'tblinstructors',
    'tblrooms', 'tblterms', 'tblcourses', 'tblcourse_prerequisites',
    'tblsections', 'tblenrollments', 'tblusers', 'tblaudit_logs', 'tblbackups',
    'tblrole_permissions'
];

function getBackupFiles($dir) {
    $files = [];
    if (is_dir($dir)) {
        foreach (glob($dir . '/*.sql') as $file) {
            $files[] = [
                'filename' => basename($file),
                'path' => $file,
                'size' => filesize($file),
                'modified' => filemtime($file),
            ];
        }
        usort($files, fn($a, $b) => $b['modified'] - $a['modified']);
    }
    return $files;
}

function validateBackupFile($filepath) {
    if (!file_exists($filepath)) return ['valid' => false, 'error' => 'File not found'];
    
    $content = file_get_contents($filepath, false, null, 0, 5000);
    
    // Check for SQL backup markers
    if (strpos($content, '-- Enrollment Management System Backup') === false && 
        strpos($content, '-- DB Enrollment Backup') === false) {
        return ['valid' => false, 'error' => 'Not a valid backup file'];
    }
    
    // Extract metadata
    preg_match('/-- Generated: (.+)/', $content, $dateMatch);
    preg_match('/-- Tables: (.+)/', $content, $tablesMatch);
    
    return [
        'valid' => true,
        'date' => $dateMatch[1] ?? 'Unknown',
        'tables' => $tablesMatch[1] ?? 'Unknown',
    ];
}

function createBackup($pdo, $tables, $backupDir, $userId) {
    $timestamp = date('Y-m-d_H-i-s');
    $filename = "backup_{$timestamp}.sql";
    $filepath = $backupDir . '/' . $filename;
    
    $sql = "-- Enrollment Management System Backup\n";
    $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
    $sql .= "-- Tables: " . implode(', ', $tables) . "\n\n";
    $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
    
    foreach ($tables as $table) {
        try {
            // Get create table statement
            $stmt = $pdo->query("SHOW CREATE TABLE `$table`");
            $row = $stmt->fetch(PDO::FETCH_NUM);
            if ($row) {
                $sql .= "-- Table: $table\n";
                $sql .= "DROP TABLE IF EXISTS `$table`;\n";
                $sql .= $row[1] . ";\n\n";
                
                // Get data
                $data = $pdo->query("SELECT * FROM `$table`")->fetchAll(PDO::FETCH_ASSOC);
                if ($data) {
                    foreach ($data as $record) {
                        $columns = array_keys($record);
                        $values = array_map(function($v) use ($pdo) {
                            return $v === null ? 'NULL' : $pdo->quote($v);
                        }, array_values($record));
                        $sql .= "INSERT INTO `$table` (`" . implode('`, `', $columns) . "`) VALUES (" . implode(', ', $values) . ");\n";
                    }
                    $sql .= "\n";
                }
            }
        } catch (Exception $e) {
            // Table might not exist, skip it
        }
    }
    
    $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
    
    file_put_contents($filepath, $sql);
    
    // Log backup in database
    $stmt = $pdo->prepare('INSERT INTO tblbackups (filename, file_size, tables_included, created_by) VALUES (:f, :s, :t, :u)');
    $stmt->execute([
        ':f' => $filename,
        ':s' => filesize($filepath),
        ':t' => implode(', ', $tables),
        ':u' => $userId
    ]);
    
    logAudit($userId, 'backup_create', 'tblbackups', $pdo->lastInsertId(), "Created backup: $filename");
    
    return ['success' => true, 'filename' => $filename, 'size' => filesize($filepath)];
}

function restoreBackup($pdo, $filepath, $userId) {
    $validation = validateBackupFile($filepath);
    if (!$validation['valid']) {
        return ['success' => false, 'error' => $validation['error']];
    }
    
    $sql = file_get_contents($filepath);
    
    try {
        $pdo->exec($sql);
        logAudit($userId, 'backup_restore', 'tblbackups', null, "Restored from: " . basename($filepath));
        return ['success' => true];
    } catch (Exception $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// Handle actions
if ($action === 'create') {
    requireCSRF();
    $result = createBackup($pdo, $tables, $backupDir, $_SESSION['user_id']);
    $_SESSION['flash'] = $result['success'] 
        ? "Backup created: {$result['filename']} (" . number_format($result['size'] / 1024, 2) . " KB)"
        : "Backup failed";
    header('Location: backup.php');
    exit;
}

if ($action === 'restore' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();
    
    // Handle file upload or existing file selection
    if (!empty($_FILES['backup_file']['tmp_name'])) {
        $uploadedFile = $backupDir . '/uploaded_' . time() . '.sql';
        move_uploaded_file($_FILES['backup_file']['tmp_name'], $uploadedFile);
        $filepath = $uploadedFile;
    } else {
        $filename = $_POST['existing_file'] ?? '';
        $filepath = $backupDir . '/' . basename($filename);
    }
    
    $result = restoreBackup($pdo, $filepath, $_SESSION['user_id']);
    $_SESSION['flash'] = $result['success'] 
        ? "Database restored successfully!"
        : "Restore failed: " . $result['error'];
    header('Location: backup.php');
    exit;
}

if ($action === 'download') {
    $filename = basename($_GET['file'] ?? '');
    $filepath = $backupDir . '/' . $filename;
    if (file_exists($filepath)) {
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    }
    header('Location: backup.php');
    exit;
}

if ($action === 'delete') {
    if (!validateCSRFToken($_GET['csrf_token'] ?? null)) {
        die('Invalid CSRF token');
    }
    $filename = basename($_GET['file'] ?? '');
    $filepath = $backupDir . '/' . $filename;
    if (file_exists($filepath)) {
        unlink($filepath);
        logAudit($_SESSION['user_id'], 'backup_delete', 'tblbackups', null, "Deleted backup: $filename");
        $_SESSION['flash'] = "Backup deleted: $filename";
    }
    header('Location: backup.php');
    exit;
}

if ($action === 'validate') {
    header('Content-Type: application/json');
    $filename = basename($_GET['file'] ?? '');
    $filepath = $backupDir . '/' . $filename;
    echo json_encode(validateBackupFile($filepath));
    exit;
}

// List view
$backupFiles = getBackupFiles($backupDir);
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

include __DIR__ . '/../src/header.php';
?>

<?php if ($flash): ?>
    <div class="alert success"><?= h($flash) ?></div>
<?php endif; ?>

<div class="admin-grid">
    <!-- Create Backup -->
    <div class="admin-card">
        <h3><i class="fas fa-save"></i> Create Backup</h3>
        <p>Create a full database backup including all tables and data.</p>
        <form method="post" action="backup.php?action=create">
            <?= csrfField() ?>
            <button class="btn" type="submit" onclick="return confirm('Create a new backup?')">Create Backup Now</button>
        </form>
    </div>
    
    <!-- Restore from Upload -->
    <div class="admin-card">
        <h3><i class="fas fa-download"></i> Restore from File</h3>
        <p>Upload a backup file to restore the database.</p>
        <form method="post" action="backup.php?action=restore" enctype="multipart/form-data">
            <?= csrfField() ?>
            <div class="file-input-wrapper">
                <input type="file" name="backup_file" accept=".sql">
            </div>
            <button class="btn danger" type="submit" onclick="return confirm('This will OVERWRITE all current data. Are you sure?')">Upload & Restore</button>
        </form>
    </div>
</div>

<!-- Existing Backups -->
<h3 class="mb-2"><i class="fas fa-folder"></i> Available Backups</h3>
<?php if (empty($backupFiles)): ?>
    <div class="admin-card">
        <p style="text-align:center;margin:0">No backup files found. Create your first backup above.</p>
    </div>
<?php else: ?>
    <table class="interactive">
        <tr>
            <th>Filename</th>
            <th>Size</th>
            <th>Created</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($backupFiles as $file): ?>
            <?php $validation = validateBackupFile($file['path']); ?>
            <tr>
                <td><code class="table-code"><?= h($file['filename']) ?></code></td>
                <td><?= number_format($file['size'] / 1024, 2) ?> KB</td>
                <td><?= date('Y-m-d H:i:s', $file['modified']) ?></td>
                <td>
                    <?php if ($validation['valid']): ?>
                        <span class="status-ok"><i class="fas fa-check-circle"></i> Valid</span>
                    <?php else: ?>
                        <span class="status-error"><i class="fas fa-times-circle"></i> <?= h($validation['error']) ?></span>
                    <?php endif; ?>
                </td>
                <td class="actions">
                    <a class="btn ghost" href="backup.php?action=download&file=<?= urlencode($file['filename']) ?>">Download</a>
                    <?php if ($validation['valid']): ?>
                        <form method="post" action="backup.php?action=restore" style="display:inline">
                            <?= csrfField() ?>
                            <input type="hidden" name="existing_file" value="<?= h($file['filename']) ?>">
                            <button class="btn secondary" type="submit" onclick="return confirm('Restore from this backup? This will OVERWRITE all current data.')">Restore</button>
                        </form>
                    <?php endif; ?>
                    <a class="btn danger" href="backup.php?action=delete&file=<?= urlencode($file['filename']) ?>&csrf_token=<?= h(generateCSRFToken()) ?>" onclick="return confirm('Delete this backup file?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<div class="warning-box">
    <h4><i class="fas fa-exclamation-triangle"></i> Important Notes</h4>
    <ul>
        <li>Restoring a backup will <strong>overwrite all current data</strong></li>
        <li>Always create a backup before restoring from another file</li>
        <li>Backup files are stored in the <code>/backups</code> directory</li>
        <li>For migration to a fresh system, upload the backup file and click Restore</li>
    </ul>
</div>

<?php include __DIR__ . '/../src/footer.php'; ?>
