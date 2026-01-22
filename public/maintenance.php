<?php
// public/maintenance.php - System Maintenance Module (Super Admin only)
require_once __DIR__ . '/../src/auth.php';
requirePermission('system_maintenance');

$action = $_GET['action'] ?? 'dashboard';

// Tables to check
$tables = [
    'tbldepartments', 'tblprograms', 'tblstudents', 'tblinstructors',
    'tblrooms', 'tblterms', 'tblcourses', 'tblcourse_prerequisites',
    'tblsections', 'tblenrollments', 'tblusers', 'tblaudit_logs', 'tblbackups',
    'tblrole_permissions'
];

function getTableStatus($pdo, $tables) {
    $status = [];
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM `$table`");
            $count = $stmt->fetchColumn();
            
            $stmt = $pdo->query("SHOW TABLE STATUS LIKE '$table'");
            $info = $stmt->fetch();
            
            $status[$table] = [
                'exists' => true,
                'rows' => $count,
                'size' => ($info['Data_length'] ?? 0) + ($info['Index_length'] ?? 0),
                'engine' => $info['Engine'] ?? 'Unknown',
                'collation' => $info['Collation'] ?? 'Unknown',
                'auto_increment' => $info['Auto_increment'] ?? null,
            ];
        } catch (Exception $e) {
            $status[$table] = ['exists' => false, 'error' => $e->getMessage()];
        }
    }
    return $status;
}

function optimizeTables($pdo, $tables) {
    $results = [];
    foreach ($tables as $table) {
        try {
            $pdo->query("OPTIMIZE TABLE `$table`");
            $results[$table] = ['success' => true];
        } catch (Exception $e) {
            $results[$table] = ['success' => false, 'error' => $e->getMessage()];
        }
    }
    return $results;
}

function repairTables($pdo, $tables) {
    $results = [];
    foreach ($tables as $table) {
        try {
            $pdo->query("REPAIR TABLE `$table`");
            $results[$table] = ['success' => true];
        } catch (Exception $e) {
            $results[$table] = ['success' => false, 'error' => $e->getMessage()];
        }
    }
    return $results;
}

function getSystemInfo() {
    return [
        'php_version' => PHP_VERSION,
        'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
        'document_root' => $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown',
        'max_upload' => ini_get('upload_max_filesize'),
        'max_post' => ini_get('post_max_size'),
        'memory_limit' => ini_get('memory_limit'),
        'max_execution' => ini_get('max_execution_time') . 's',
    ];
}

function getDatabaseInfo($pdo) {
    $version = $pdo->query("SELECT VERSION()")->fetchColumn();
    $size = $pdo->query("SELECT SUM(data_length + index_length) FROM information_schema.tables WHERE table_schema = DATABASE()")->fetchColumn();
    $dbName = $pdo->query("SELECT DATABASE()")->fetchColumn();
    
    return [
        'version' => $version,
        'name' => $dbName,
        'size' => $size,
    ];
}

// Handle actions
if ($action === 'optimize') {
    requireCSRF();
    $results = optimizeTables($pdo, $tables);
    $success = count(array_filter($results, fn($r) => $r['success']));
    logAudit($_SESSION['user_id'], 'optimize_tables', null, null, "Optimized $success tables");
    $_SESSION['flash'] = "Optimized $success/" . count($tables) . " tables";
    header('Location: maintenance.php');
    exit;
}

if ($action === 'repair') {
    requireCSRF();
    $results = repairTables($pdo, $tables);
    $success = count(array_filter($results, fn($r) => $r['success']));
    logAudit($_SESSION['user_id'], 'repair_tables', null, null, "Repaired $success tables");
    $_SESSION['flash'] = "Repaired $success/" . count($tables) . " tables";
    header('Location: maintenance.php');
    exit;
}

if ($action === 'clear_logs') {
    requireCSRF();
    $days = intval($_POST['days'] ?? 30);
    $stmt = $pdo->prepare("DELETE FROM tblaudit_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL :days DAY)");
    $stmt->execute([':days' => $days]);
    $deleted = $stmt->rowCount();
    logAudit($_SESSION['user_id'], 'clear_logs', 'tblaudit_logs', null, "Cleared $deleted logs older than $days days");
    $_SESSION['flash'] = "Deleted $deleted audit log entries older than $days days";
    header('Location: maintenance.php');
    exit;
}

// Get data for dashboard
$tableStatus = getTableStatus($pdo, $tables);
$systemInfo = getSystemInfo();
$dbInfo = getDatabaseInfo($pdo);
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

include __DIR__ . '/../src/header.php';
?>

<?php if ($flash): ?>
    <div class="alert success"><?= h($flash) ?></div>
<?php endif; ?>

<!-- System Status Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-server"></i></div>
        <div class="stat-value"><?= count(array_filter($tableStatus, fn($t) => $t['exists'])) ?>/<?= count($tables) ?></div>
        <div class="stat-label">Tables OK</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-database"></i></div>
        <div class="stat-value"><?= number_format($dbInfo['size'] / 1024 / 1024, 2) ?> MB</div>
        <div class="stat-label">Database Size</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-chart-bar"></i></div>
        <div class="stat-value"><?= array_sum(array_column(array_filter($tableStatus, fn($t) => $t['exists']), 'rows')) ?></div>
        <div class="stat-label">Total Records</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-database"></i></div>
        <div class="stat-value">PHP <?= PHP_MAJOR_VERSION ?>.<?= PHP_MINOR_VERSION ?></div>
        <div class="stat-label">PHP Version</div>
    </div>
</div>

<!-- Quick Actions -->
<div class="action-grid">
    <form method="post" action="maintenance.php?action=optimize" class="action-card">
        <?= csrfField() ?>
        <h4><i class="fas fa-bolt"></i> Optimize Tables</h4>
        <p>Defragment tables and reclaim unused space.</p>
        <button class="btn" type="submit">Run Optimization</button>
    </form>
    
    <form method="post" action="maintenance.php?action=repair" class="action-card">
        <?= csrfField() ?>
        <h4><i class="fas fa-hammer"></i> Repair Tables</h4>
        <p>Attempt to repair corrupted tables.</p>
        <button class="btn secondary" type="submit">Run Repair</button>
    </form>
    
    <form method="post" action="maintenance.php?action=clear_logs" class="action-card">
        <?= csrfField() ?>
        <h4><i class="fas fa-broom"></i> Clear Old Logs</h4>
        <p>Delete audit logs older than specified days.</p>
        <select name="days">
            <option value="7">Older than 7 days</option>
            <option value="30" selected>Older than 30 days</option>
            <option value="90">Older than 90 days</option>
        </select>
        <button class="btn danger" type="submit" onclick="return confirm('Delete old audit logs?')">Clear Logs</button>
    </form>
</div>

<!-- Table Status -->
<h3 class="mt-3 mb-2"><i class="fas fa-file-alt"></i> Table Status</h3>
<table class="interactive">
    <tr>
        <th>Table</th>
        <th>Status</th>
        <th>Rows</th>
        <th>Size</th>
        <th>Engine</th>
        <th>Auto Increment</th>
    </tr>
    <?php foreach ($tableStatus as $table => $info): ?>
        <tr>
            <td><code class="table-code"><?= h($table) ?></code></td>
            <td>
                <?php if ($info['exists']): ?>
                    <span class="status-ok"><i class="fas fa-check-circle"></i> OK</span>
                <?php else: ?>
                    <span class="status-error"><i class="fas fa-times-circle"></i> <?= h($info['error'] ?? 'Missing') ?></span>
                <?php endif; ?>
            </td>
            <td><?= $info['exists'] ? number_format($info['rows']) : '-' ?></td>
            <td><?= $info['exists'] ? number_format($info['size'] / 1024, 2) . ' KB' : '-' ?></td>
            <td><?= $info['exists'] ? h($info['engine']) : '-' ?></td>
            <td><?= $info['exists'] && $info['auto_increment'] ? number_format($info['auto_increment']) : '-' ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<!-- System Information -->
<h3 class="mt-3 mb-2"><i class="fas fa-info-circle"></i> System Information</h3>
<div class="info-grid">
    <div class="info-card">
        <div class="info-card-header"><i class="fas fa-desktop"></i> Server</div>
        <div class="info-card-body">
            <div class="info-row"><span class="info-label">PHP Version</span><span class="info-value"><?= h($systemInfo['php_version']) ?></span></div>
            <div class="info-row"><span class="info-label">Server Software</span><span class="info-value" style="font-size:12px"><?= h($systemInfo['server_software']) ?></span></div>
            <div class="info-row"><span class="info-label">Document Root</span><span class="info-value"><code class="table-code"><?= h($systemInfo['document_root']) ?></code></span></div>
            <div class="info-row"><span class="info-label">Max Upload Size</span><span class="info-value"><?= h($systemInfo['max_upload']) ?></span></div>
            <div class="info-row"><span class="info-label">Max POST Size</span><span class="info-value"><?= h($systemInfo['max_post']) ?></span></div>
            <div class="info-row"><span class="info-label">Memory Limit</span><span class="info-value"><?= h($systemInfo['memory_limit']) ?></span></div>
            <div class="info-row"><span class="info-label">Max Execution Time</span><span class="info-value"><?= h($systemInfo['max_execution']) ?></span></div>
        </div>
    </div>
    <div class="info-card">
        <div class="info-card-header"><i class="fas fa-database"></i> Database</div>
        <div class="info-card-body">
            <div class="info-row"><span class="info-label">MySQL Version</span><span class="info-value"><?= h($dbInfo['version']) ?></span></div>
            <div class="info-row"><span class="info-label">Database Name</span><span class="info-value"><code class="table-code"><?= h($dbInfo['name']) ?></code></span></div>
            <div class="info-row"><span class="info-label">Total Size</span><span class="info-value"><?= number_format($dbInfo['size'] / 1024 / 1024, 2) ?> MB</span></div>
            <div class="info-row"><span class="info-label">Total Tables</span><span class="info-value"><?= count($tables) ?></span></div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../src/footer.php'; ?>
