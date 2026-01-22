<?php
// public/audit.php - Audit Logs Viewer (Super Admin only)
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/pagination.php';
requirePermission('view_audit_logs');

$pagination = getPaginationParams();

$filterUser = $_GET['user'] ?? '';
$filterAction = $_GET['action_type'] ?? '';
$filterTable = $_GET['table'] ?? '';
$filterDate = $_GET['date'] ?? '';

// Build query
$where = [];
$params = [];

if ($filterUser) {
    $where[] = "(u.username LIKE :user OR u.full_name LIKE :user)";
    $params[':user'] = "%$filterUser%";
}
if ($filterAction) {
    $where[] = "l.action = :action";
    $params[':action'] = $filterAction;
}
if ($filterTable) {
    $where[] = "l.table_name = :table";
    $params[':table'] = $filterTable;
}
if ($filterDate) {
    $where[] = "DATE(l.created_at) = :date";
    $params[':date'] = $filterDate;
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Get total count
$countSql = "SELECT COUNT(*) FROM tblaudit_logs l LEFT JOIN tblusers u ON l.user_id = u.user_id $whereClause";
$stmt = $pdo->prepare($countSql);
$stmt->execute($params);
$totalItems = $stmt->fetchColumn();
$totalPages = getTotalPages($totalItems);

// Get logs with pagination
$sql = "SELECT l.*, u.username, u.full_name 
        FROM tblaudit_logs l 
        LEFT JOIN tblusers u ON l.user_id = u.user_id 
        $whereClause 
        ORDER BY l.created_at DESC 
        LIMIT {$pagination['limit']} OFFSET {$pagination['offset']}";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll();

// Get unique actions and tables for filters
$actions = $pdo->query("SELECT DISTINCT action FROM tblaudit_logs ORDER BY action")->fetchAll(PDO::FETCH_COLUMN);
$tables = $pdo->query("SELECT DISTINCT table_name FROM tblaudit_logs WHERE table_name IS NOT NULL ORDER BY table_name")->fetchAll(PDO::FETCH_COLUMN);

include __DIR__ . '/../src/header.php';
?>

<!-- Filters -->
<div class="filter-card">
    <form method="get" class="filter-form">
        <div class="filter-row">
            <div class="filter-item">
                <label>User</label>
                <input name="user" value="<?= h($filterUser) ?>" placeholder="Username or name">
            </div>
            <div class="filter-item">
                <label>Action</label>
                <select name="action_type">
                    <option value="">All Actions</option>
                    <?php foreach ($actions as $a): ?>
                        <option value="<?= h($a) ?>" <?= $filterAction === $a ? 'selected' : '' ?>><?= h($a) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-item">
                <label>Table</label>
                <select name="table">
                    <option value="">All Tables</option>
                    <?php foreach ($tables as $t): ?>
                        <option value="<?= h($t) ?>" <?= $filterTable === $t ? 'selected' : '' ?>><?= h($t) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-item">
                <label>Date</label>
                <input type="date" name="date" value="<?= h($filterDate) ?>">
            </div>
            <div class="filter-actions">
                <button class="btn" type="submit"><i class="fas fa-search"></i> Filter</button>
                <a class="btn secondary" href="audit.php">Clear</a>
            </div>
        </div>
    </form>
</div>

<p class="text-muted mb-2">Showing <?= count($logs) ?> of <?= number_format($totalItems) ?> entries</p>

<table class="interactive">
    <thead>
    <tr>
        <th>Time</th>
        <th>User</th>
        <th>Action</th>
        <th>Table</th>
        <th>Record</th>
        <th>Details</th>
        <th>IP</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($logs as $log): ?>
        <tr>
            <td style="white-space:nowrap;font-size:13px"><?= h($log['created_at']) ?></td>
            <td><?= $log['username'] ? h($log['username']) : '<span class="text-muted">System</span>' ?></td>
            <td>
                <?php
                $actionColors = [
                    'login' => 'success',
                    'logout' => 'secondary',
                    'create' => 'primary',
                    'update' => 'warning',
                    'delete' => 'danger',
                    'backup_create' => 'info',
                    'backup_restore' => 'info',
                ];
                $badgeClass = $actionColors[$log['action']] ?? 'secondary';
                ?>
                <span class="badge <?= $badgeClass ?>"><?= h($log['action']) ?></span>
            </td>
            <td><code class="table-code"><?= h($log['table_name'] ?? '-') ?></code></td>
            <td><?= $log['record_id'] ?? '-' ?></td>
            <td class="details-cell"><?= h($log['details'] ?? '-') ?></td>
            <td class="ip-cell"><?= h($log['ip_address'] ?? '-') ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?= renderPagination($pagination['page'], $totalPages) ?>
<div class="pagination-info">Showing <?= count($logs) ?> of <?= $totalItems ?> audit logs</div>

<?php include __DIR__ . '/../src/footer.php'; ?>
