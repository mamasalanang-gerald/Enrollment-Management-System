<?php
require_once __DIR__ . '/../src/auth.php';
$canManage = hasPermission('manage_departments');
$action = $_GET['action'] ?? 'list';

if($action === 'list'){
    require_once __DIR__ . '/../src/sorting.php';
    require_once __DIR__ . '/../src/pagination.php';
    $q = $_GET['q'] ?? '';
    
    $allowed_sorts = ['dept_id', 'dept_code', 'dept_name'];
    $sort_params = getSortParams('dept_id', $allowed_sorts, $_GET);
    $sort = $sort_params['sort'];
    $order = $sort_params['order'];
    
    $pagination = getPaginationParams();
    
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM tbldepartments WHERE dept_code LIKE :q OR dept_name LIKE :q");
    $countStmt->execute([':q'=>'%'.$q.'%']);
    $totalItems = $countStmt->fetchColumn();
    $totalPages = getTotalPages($totalItems);
    
    $stmt = $pdo->prepare("SELECT * FROM tbldepartments WHERE dept_code LIKE :q OR dept_name LIKE :q ORDER BY $sort $order LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':q', '%'.$q.'%', PDO::PARAM_STR);
    $stmt->bindValue(':limit', $pagination['limit'], PDO::PARAM_INT);
    $stmt->bindValue(':offset', $pagination['offset'], PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll();
    include __DIR__ . '/../src/header.php';
    
    echo '<div class="action-bar">';
    echo '<div class="section-title"><h2><i class="fas fa-building"></i> Departments</h2></div>';
    echo '<div class="action-group">';
    if ($canManage) echo '<a class="btn primary" href="departments.php?action=add"><i class="fas fa-plus"></i> Add Department</a>';
    echo '<form class="inline" method="get" action="departments.php" style="display:flex;gap:8px">';
    echo '<input type="hidden" name="action" value="list">';
    echo '<input type="hidden" name="sort" value="'.h($sort).'">';
    echo '<input type="hidden" name="order" value="'.h($order).'">';
    echo '<input class="search-input" name="q" value="'.h($q).'" placeholder="Search departments..." style="flex:1;min-width:200px">';
    echo '<button class="btn secondary"><i class="fas fa-search"></i> Search</button>';
    echo '</form>';
    if (hasPermission('export_data')) {
        echo '<div class="action-group">';
        echo '<a class="btn" href="departments.php?action=export&format=csv&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-download"></i> CSV</a>';
        echo '<a class="btn" href="departments.php?action=export&format=excel&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-chart-bar"></i> Excel</a>';
        echo '<a class="btn" href="departments.php?action=export&format=pdf&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-file-pdf"></i> PDF</a>';
        echo '</div>';
    }
    echo '</div>';
    echo '</div>';
    
    echo '<table class="interactive"><thead><tr>';
    echo sortLink('ID', 'dept_id', $sort, $order, $q, 'departments');
    echo sortLink('Code', 'dept_code', $sort, $order, $q, 'departments');
    echo sortLink('Name', 'dept_name', $sort, $order, $q, 'departments');
    echo '<th>Actions</th></tr></thead><tbody>';
    foreach($rows as $r){
        echo '<tr><td>'.h($r['dept_id']).'</td><td>'.h($r['dept_code']).'</td><td>'.h($r['dept_name']).'</td><td class="actions">';
        if ($canManage) {
            echo '<a class="btn ghost" href="departments.php?action=edit&id='.h($r['dept_id']).'">Edit</a>';
            echo ' <a class="btn danger" href="#" onclick="confirmDelete(\'departments.php?action=delete&id='.h($r['dept_id']).'&csrf_token='.h(generateCSRFToken()).'\')">Delete</a>';
        } else {
            echo '<span class="view-only">View only</span>';
        }
        echo '</td></tr>';
    }
    echo '</tbody></table>';
    echo renderPagination($pagination['page'], $totalPages);
    echo '<div class="pagination-info">Showing ' . count($rows) . ' of ' . $totalItems . ' departments</div>';
    include __DIR__ . '/../src/footer.php';
    echo "<script>if(typeof initPage==='function'){ initPage('departments'); }</script>";
    exit;
}

if($action === 'add' || $action === 'edit'){
    requirePermission('manage_departments');
    $errors = []; $id = $_GET['id'] ?? null;
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        requireCSRF();
        $dept_code = $_POST['dept_code'] ?? '';
        $dept_name = $_POST['dept_name'] ?? '';
        if(!$dept_code) $errors[] = 'Code required';
        if(!$dept_name) $errors[] = 'Name required';
        if(empty($errors)){
            if($action === 'add'){
                $pdo->prepare('INSERT INTO tbldepartments (dept_code,dept_name) VALUES (:c,:n)')->execute([':c'=>$dept_code,':n'=>$dept_name]);
                logAudit($_SESSION['user_id'], 'create', 'tbldepartments', $pdo->lastInsertId(), "Created department: $dept_code");
            } else {
                $pdo->prepare('UPDATE tbldepartments SET dept_code=:c,dept_name=:n WHERE dept_id=:id')->execute([':c'=>$dept_code,':n'=>$dept_name,':id'=>$id]);
                logAudit($_SESSION['user_id'], 'update', 'tbldepartments', $id, "Updated department: $dept_code");
            }
            header('Location: departments.php'); exit;
        }
    } else {
        if($action === 'edit'){
            $stmt = $pdo->prepare('SELECT * FROM tbldepartments WHERE dept_id=:id');
            $stmt->execute([':id'=>$id]);
            $row = $stmt->fetch();
            $dept_code = $row['dept_code']; $dept_name = $row['dept_name'];
        } else { $dept_code = ''; $dept_name = ''; }
    }
    include __DIR__ . '/../src/header.php';
    echo '<h2>'.($action==='add'?'<i class="fas fa-plus"></i> Add New':'<i class="fas fa-edit"></i> Edit').' Department</h2>';
    if($errors) echo '<div class="error-box">'.implode('<br>',array_map('h',$errors)).'</div>';
    ?>
    <form method="post">
        <?= csrfField() ?>
        <div class="form-section">
            <div class="form-section-title"><i class="fas fa-building"></i> Department Information</div>
            <div class="form-grid">
                <div class="form-row required">
                    <label>Department Code</label>
                    <input name="dept_code" value="<?= h($dept_code) ?>" placeholder="e.g., CS, IT, ENG" required>
                </div>
                <div class="form-row required">
                    <label>Department Name</label>
                    <input name="dept_name" value="<?= h($dept_name) ?>" placeholder="Computer Science" required>
                </div>
            </div>
        </div>
        <div class="form-actions">
            <button class="btn" type="submit"><i class="fas fa-save"></i> Save Department</button>
            <a class="btn secondary" href="departments.php">Cancel</a>
        </div>
    </form>
    <?php
    include __DIR__ . '/../src/footer.php';
    exit;
}

if($action === 'delete'){
    requirePermission('manage_departments');
    if (!validateCSRFToken($_GET['csrf_token'] ?? null)) die('Invalid CSRF token');
    $id = $_GET['id'];
    $pdo->prepare('DELETE FROM tbldepartments WHERE dept_id=:id')->execute([':id'=>$id]);
    logAudit($_SESSION['user_id'], 'delete', 'tbldepartments', $id, "Deleted department ID: $id");
    header('Location: departments.php'); exit;
}

if($action === 'export'){
    requirePermission('export_data');
    require_once __DIR__ . '/../src/exporter.php';
    $q = $_GET['q'] ?? ''; $sort = $_GET['sort'] ?? 'dept_id'; $order = $_GET['order'] ?? 'desc'; $format = $_GET['format'] ?? 'csv';
    $allowed_sorts = ['dept_id', 'dept_code', 'dept_name'];
    if (!in_array($sort, $allowed_sorts)) $sort = 'dept_id';
    if (!in_array($order, ['asc', 'desc'])) $order = 'desc';
    $stmt = $pdo->prepare("SELECT * FROM tbldepartments WHERE dept_code LIKE :q OR dept_name LIKE :q ORDER BY $sort $order");
    $stmt->execute([':q'=>'%'.$q.'%']);
    $rows = $stmt->fetchAll();
    $headers = ['dept_id','dept_code','dept_name']; $data = [];
    foreach($rows as $r) $data[] = [$r['dept_id'],$r['dept_code'],$r['dept_name']];
    if($format === 'excel') export_excel_csv('departments.xls', $headers, $data);
    if($format === 'pdf') export_pdf('departments.pdf', 'Departments', $headers, $data);
    export_csv('departments.csv', $headers, $data);
}
