<?php
require_once __DIR__ . '/../src/auth.php';
$canManage = hasPermission('manage_programs');
$action = $_GET['action'] ?? 'list';

if($action === 'list'){
    require_once __DIR__ . '/../src/sorting.php';
    require_once __DIR__ . '/../src/pagination.php';
    $q = $_GET['q'] ?? '';
    
    $allowed_sorts = ['program_id', 'program_code', 'program_name', 'dept_name'];
    $sort_params = getSortParams('program_id', $allowed_sorts, $_GET);
    $sort = $sort_params['sort'];
    $order = $sort_params['order'];
    
    $sort_field = $sort === 'dept_name' ? 'd.dept_name' : (strpos($sort, 'program_') === false ? 'p.'.$sort : $sort);
    
    $pagination = getPaginationParams();
    
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM tblprograms p WHERE p.program_code LIKE :q OR p.program_name LIKE :q");
    $countStmt->execute([':q'=>'%'.$q.'%']);
    $totalItems = $countStmt->fetchColumn();
    $totalPages = getTotalPages($totalItems);
    
    $stmt = $pdo->prepare("SELECT p.*, d.dept_name FROM tblprograms p LEFT JOIN tbldepartments d ON p.dept_id=d.dept_id WHERE p.program_code LIKE :q OR p.program_name LIKE :q ORDER BY $sort_field $order LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':q', '%'.$q.'%', PDO::PARAM_STR);
    $stmt->bindValue(':limit', $pagination['limit'], PDO::PARAM_INT);
    $stmt->bindValue(':offset', $pagination['offset'], PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll();
    include __DIR__ . '/../src/header.php';
    
    echo '<div class="action-bar">';
    echo '<div class="section-title"><h2><i class="fas fa-graduation-cap"></i> Programs</h2></div>';
    echo '<div class="action-group">';
    if ($canManage) echo '<a class="btn primary" href="programs.php?action=add"><i class="fas fa-plus"></i> Add Program</a>';
    echo '<form class="inline" method="get" action="programs.php" style="display:flex;gap:8px">';
    echo '<input type="hidden" name="action" value="list">';
    echo '<input type="hidden" name="sort" value="'.h($sort).'">';
    echo '<input type="hidden" name="order" value="'.h($order).'">';
    echo '<input class="search-input" name="q" value="'.h($q).'" placeholder="Search programs..." style="flex:1;min-width:200px">';
    echo '<button class="btn secondary"><i class="fas fa-search"></i> Search</button>';
    echo '</form>';
    if (hasPermission('export_data')) {
        echo '<div class="action-group">';
        echo '<a class="btn" href="programs.php?action=export&format=csv&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-download"></i> CSV</a>';
        echo '<a class="btn" href="programs.php?action=export&format=excel&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-chart-bar"></i> Excel</a>';
        echo '<a class="btn" href="programs.php?action=export&format=pdf&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-file-pdf"></i> PDF</a>';
        echo '</div>';
    }
    echo '</div>';
    echo '</div>';
    
    echo '<table class="interactive"><thead><tr>';
    echo sortLink('ID', 'program_id', $sort, $order, $q, 'programs');
    echo sortLink('Code', 'program_code', $sort, $order, $q, 'programs');
    echo sortLink('Name', 'program_name', $sort, $order, $q, 'programs');
    echo sortLink('Department', 'dept_name', $sort, $order, $q, 'programs');
    echo '<th>Actions</th></tr></thead><tbody>';
    foreach($rows as $r){
        echo '<tr><td>'.h($r['program_id']).'</td><td>'.h($r['program_code']).'</td><td>'.h($r['program_name']).'</td><td>'.h($r['dept_name']).'</td><td class="actions">';
        if ($canManage) {
            echo '<a class="btn ghost" href="programs.php?action=edit&id='.h($r['program_id']).'">Edit</a>';
            echo ' <a class="btn danger" href="#" onclick="confirmDelete(\'programs.php?action=delete&id='.h($r['program_id']).'&csrf_token='.h(generateCSRFToken()).'\')">Delete</a>';
        } else { echo '<span class="view-only">View only</span>'; }
        echo '</td></tr>';
    }
    echo '</tbody></table>';
    echo renderPagination($pagination['page'], $totalPages);
    echo '<div class="pagination-info">Showing ' . count($rows) . ' of ' . $totalItems . ' programs</div>';
    include __DIR__ . '/../src/footer.php';
    echo "<script>if(typeof initPage==='function'){ initPage('programs'); }</script>";
    exit;
}

if($action === 'add' || $action === 'edit'){
    requirePermission('manage_programs');
    $errors = []; $id = $_GET['id'] ?? null;
    $deps = $pdo->query('SELECT * FROM tbldepartments ORDER BY dept_name')->fetchAll();
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        requireCSRF();
        $program_code = $_POST['program_code'] ?? ''; $program_name = $_POST['program_name'] ?? ''; $dept_id = $_POST['dept_id'] ?: null;
        if(!$program_code) $errors[] = 'Code required';
        if(!$program_name) $errors[] = 'Name required';
        if(empty($errors)){
            if($action === 'add'){
                $pdo->prepare('INSERT INTO tblprograms (program_code,program_name,dept_id) VALUES (:c,:n,:d)')->execute([':c'=>$program_code,':n'=>$program_name,':d'=>$dept_id]);
                logAudit($_SESSION['user_id'], 'create', 'tblprograms', $pdo->lastInsertId(), "Created program: $program_code");
            } else {
                $pdo->prepare('UPDATE tblprograms SET program_code=:c,program_name=:n,dept_id=:d WHERE program_id=:id')->execute([':c'=>$program_code,':n'=>$program_name,':d'=>$dept_id,':id'=>$id]);
                logAudit($_SESSION['user_id'], 'update', 'tblprograms', $id, "Updated program: $program_code");
            }
            header('Location: programs.php'); exit;
        }
    } else {
        if($action === 'edit'){
            $stmt = $pdo->prepare('SELECT * FROM tblprograms WHERE program_id=:id'); $stmt->execute([':id'=>$id]); $row = $stmt->fetch();
            $program_code = $row['program_code']; $program_name = $row['program_name']; $dept_id = $row['dept_id'];
        } else { $program_code=''; $program_name=''; $dept_id=null; }
    }
    include __DIR__ . '/../src/header.php';
    echo '<h2>'.($action==='add'?'<i class="fas fa-plus"></i> Add New':'<i class="fas fa-edit"></i> Edit').' Program</h2>';
    if($errors) echo '<div class="error-box">'.implode('<br>',array_map('h',$errors)).'</div>';
    ?>
    <form method="post">
        <?= csrfField() ?>
        <div class="form-section">
            <div class="form-section-title"><i class="fas fa-book"></i> Program Information</div>
            <div class="form-grid">
                <div class="form-row required">
                    <label>Program Code</label>
                    <input name="program_code" value="<?= h($program_code) ?>" placeholder="e.g., BSCS, BSIT" required>
                </div>
                <div class="form-row">
                    <label>Department</label>
                    <select name="dept_id">
                        <option value="">Select Department</option>
                        <?php foreach($deps as $d): ?>
                            <option value="<?= h($d['dept_id']) ?>" <?= $d['dept_id']==$dept_id?'selected':'' ?>><?= h($d['dept_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row required full-width">
                    <label>Program Name</label>
                    <input name="program_name" value="<?= h($program_name) ?>" placeholder="Bachelor of Science in Computer Science" required>
                </div>
            </div>
        </div>
        <div class="form-actions">
            <button class="btn" type="submit"><i class="fas fa-save"></i> Save Program</button>
            <a class="btn secondary" href="programs.php">Cancel</a>
        </div>
    </form>
    <?php
    include __DIR__ . '/../src/footer.php'; exit;
}

if($action === 'delete'){
    requirePermission('manage_programs');
    if (!validateCSRFToken($_GET['csrf_token'] ?? null)) die('Invalid CSRF token');
    $id = $_GET['id'];
    $pdo->prepare('DELETE FROM tblprograms WHERE program_id=:id')->execute([':id'=>$id]);
    logAudit($_SESSION['user_id'], 'delete', 'tblprograms', $id, "Deleted program ID: $id");
    header('Location: programs.php'); exit;
}

if($action === 'export'){
    requirePermission('export_data');
    require_once __DIR__ . '/../src/exporter.php';
    $q = $_GET['q'] ?? ''; $sort = $_GET['sort'] ?? 'program_id'; $order = $_GET['order'] ?? 'desc'; $format = $_GET['format'] ?? 'csv';
    $allowed_sorts = ['program_id', 'program_code', 'program_name', 'dept_name'];
    if (!in_array($sort, $allowed_sorts)) $sort = 'program_id';
    if (!in_array($order, ['asc', 'desc'])) $order = 'desc';
    $sort_field = $sort === 'dept_name' ? 'd.dept_name' : (strpos($sort, 'program_') === false ? 'p.'.$sort : $sort);
    $stmt = $pdo->prepare("SELECT p.*, d.dept_name FROM tblprograms p LEFT JOIN tbldepartments d ON p.dept_id=d.dept_id WHERE p.program_code LIKE :q OR p.program_name LIKE :q ORDER BY $sort_field $order");
    $stmt->execute([':q'=>'%'.$q.'%']); $rows = $stmt->fetchAll();
    $headers = ['program_id','program_code','program_name','dept_name']; $data = [];
    foreach($rows as $r) $data[] = [$r['program_id'],$r['program_code'],$r['program_name'],$r['dept_name']];
    if($format === 'excel') export_excel_csv('programs.xls', $headers, $data);
    if($format === 'pdf') export_pdf('programs.pdf', 'Programs', $headers, $data);
    export_csv('programs.csv', $headers, $data);
}
