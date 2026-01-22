<?php
require_once __DIR__ . '/../src/auth.php';
$canManage = hasPermission('manage_instructors');
$action = $_GET['action'] ?? 'list';

if($action==='list'){
    require_once __DIR__ . '/../src/sorting.php';
    require_once __DIR__ . '/../src/pagination.php';
    $q=$_GET['q']??'';
    
    $allowed_sorts = ['instructor_id', 'last_name', 'first_name', 'email', 'dept_name'];
    $sort_params = getSortParams('instructor_id', $allowed_sorts, $_GET);
    $sort = $sort_params['sort'];
    $order = $sort_params['order'];
    
    $sort_field = $sort === 'dept_name' ? 'd.dept_name' : (strpos($sort, 'instructor_') === false ? 'i.'.$sort : $sort);
    
    $pagination = getPaginationParams();
    
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM tblinstructors i WHERE i.last_name LIKE :q OR i.first_name LIKE :q");
    $countStmt->execute([':q'=>'%'.$q.'%']);
    $totalItems = $countStmt->fetchColumn();
    $totalPages = getTotalPages($totalItems);
    
    $stmt=$pdo->prepare("SELECT i.*, d.dept_name FROM tblinstructors i LEFT JOIN tbldepartments d ON i.dept_id=d.dept_id WHERE i.last_name LIKE :q OR i.first_name LIKE :q ORDER BY $sort_field $order LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':q', '%'.$q.'%', PDO::PARAM_STR);
    $stmt->bindValue(':limit', $pagination['limit'], PDO::PARAM_INT);
    $stmt->bindValue(':offset', $pagination['offset'], PDO::PARAM_INT);
    $stmt->execute();
    $rows=$stmt->fetchAll();
    include __DIR__ . '/../src/header.php'; 
    
    echo '<div class="action-bar">';
    echo '<div class="section-title"><h2><i class="fas fa-chalkboard-user"></i> Instructors</h2></div>';
    echo '<div class="action-group">';
    if ($canManage) echo '<a class="btn primary" href="instructors.php?action=add"><i class="fas fa-plus"></i> Add Instructor</a>';
    echo '<form class="inline" method="get" action="instructors.php" style="display:flex;gap:8px">';
    echo '<input type="hidden" name="action" value="list">';
    echo '<input type="hidden" name="sort" value="'.h($sort).'">';
    echo '<input type="hidden" name="order" value="'.h($order).'">';
    echo '<input class="search-input" name="q" value="'.h($q).'" placeholder="Search instructors..." style="flex:1;min-width:200px">';
    echo '<button class="btn secondary"><i class="fas fa-search"></i> Search</button>';
    echo '</form>';
    if (hasPermission('export_data')) {
        echo '<div class="action-group">';
        echo '<a class="btn" href="instructors.php?action=export&format=csv&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-download"></i> CSV</a>';
        echo '<a class="btn" href="instructors.php?action=export&format=excel&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-chart-bar"></i> Excel</a>';
        echo '<a class="btn" href="instructors.php?action=export&format=pdf&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-file-pdf"></i> PDF</a>';
        echo '</div>';
    }
    echo '</div>';
    echo '</div>';
    
    echo '<div class="table-wrapper"><table class="interactive"><thead><tr>';
    echo sortLink('ID', 'instructor_id', $sort, $order, $q, 'instructors');
    echo sortLink('Name', 'last_name', $sort, $order, $q, 'instructors');
    echo sortLink('Email', 'email', $sort, $order, $q, 'instructors');
    echo sortLink('Department', 'dept_name', $sort, $order, $q, 'instructors');
    echo '<th style="width:120px">Actions</th></tr></thead><tbody>';
    foreach($rows as $r){ 
        echo '<tr><td>'.h($r['instructor_id']).'</td><td><strong>'.h($r['last_name']).', '.h($r['first_name']).'</strong></td><td style="font-size:13px;color:var(--text-muted)">'.h($r['email']).'</td><td><span class="badge primary">'.h($r['dept_name']).'</span></td><td class="actions" style="display:flex;gap:6px">';
        if ($canManage) {
            echo '<a class="btn ghost" style="font-size:11px;padding:6px 10px" href="instructors.php?action=edit&id='.h($r['instructor_id']).'">Edit</a>';
            echo '<a class="btn danger" style="font-size:11px;padding:6px 10px" href="#" onclick="confirmDelete(\'instructors.php?action=delete&id='.h($r['instructor_id']).'&csrf_token='.h(generateCSRFToken()).'\')">Delete</a>';
        } else { echo '<span class="view-only">View</span>'; }
        echo '</td></tr>'; 
    }
    echo '</tbody></table></div>';
    echo renderPagination($pagination['page'], $totalPages);
    echo '<div class="pagination-info"><i class="fas fa-chart-bar"></i> Showing <strong>' . count($rows) . '</strong> of <strong>' . $totalItems . '</strong> instructors</div>';
    include __DIR__ . '/../src/footer.php'; echo "<script>if(typeof initPage==='function'){ initPage('instructors'); }</script>"; exit;
}

if($action==='add' || $action==='edit'){
    requirePermission('manage_instructors');
    $errors=[]; $id=$_GET['id']??null; $deps=$pdo->query('SELECT * FROM tbldepartments ORDER BY dept_name')->fetchAll();
    if($_SERVER['REQUEST_METHOD']==='POST'){
        requireCSRF();
        $last_name=$_POST['last_name']??''; $first_name=$_POST['first_name']??''; $email=$_POST['email']?:null; $dept_id=$_POST['dept_id']?:null;
        if(!$last_name) $errors[]='Last name required'; if(!$first_name) $errors[]='First name required';
        if(empty($errors)){
            if($action==='add'){
                $pdo->prepare('INSERT INTO tblinstructors (last_name,first_name,email,dept_id) VALUES (:ln,:fn,:em,:d)')->execute([':ln'=>$last_name,':fn'=>$first_name,':em'=>$email,':d'=>$dept_id]);
                logAudit($_SESSION['user_id'], 'create', 'tblinstructors', $pdo->lastInsertId(), "Created instructor: $last_name, $first_name");
            } else {
                $pdo->prepare('UPDATE tblinstructors SET last_name=:ln,first_name=:fn,email=:em,dept_id=:d WHERE instructor_id=:id')->execute([':ln'=>$last_name,':fn'=>$first_name,':em'=>$email,':d'=>$dept_id,':id'=>$id]);
                logAudit($_SESSION['user_id'], 'update', 'tblinstructors', $id, "Updated instructor: $last_name, $first_name");
            }
            header('Location: instructors.php'); exit;
        }
    } else {
        if($action==='edit'){ $stmt=$pdo->prepare('SELECT * FROM tblinstructors WHERE instructor_id=:id'); $stmt->execute([':id'=>$id]); $row=$stmt->fetch(); $last_name=$row['last_name']; $first_name=$row['first_name']; $email=$row['email']; $dept_id=$row['dept_id']; }
        else { $last_name=''; $first_name=''; $email=''; $dept_id=null; }
    }
    include __DIR__ . '/../src/header.php';
    echo '<h2>'.($action==='add'?'<i class="fas fa-plus"></i> Add New':'<i class="fas fa-edit"></i> Edit').' Instructor</h2>';
    if($errors) echo '<div class="error-box">'.implode('<br>',array_map('h',$errors)).'</div>';
    ?>
    <form method="post">
        <?= csrfField() ?>
        <div class="form-section">
            <div class="form-section-title"><i class="fas fa-chalkboard-user"></i> Instructor Information</div>
            <div class="form-grid">
                <div class="form-row required">
                    <label>Last Name</label>
                    <input name="last_name" value="<?= h($last_name) ?>" placeholder="Dela Cruz" required>
                </div>
                <div class="form-row required">
                    <label>First Name</label>
                    <input name="first_name" value="<?= h($first_name) ?>" placeholder="Juan" required>
                </div>
                <div class="form-row">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= h($email) ?>" placeholder="instructor@school.edu">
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
            </div>
        </div>
        <div class="form-actions">
            <button class="btn" type="submit"><i class="fas fa-save"></i> Save Instructor</button>
            <a class="btn secondary" href="instructors.php">Cancel</a>
        </div>
    </form>
    <?php
    include __DIR__ . '/../src/footer.php'; exit;
}

if($action==='delete'){ 
    requirePermission('manage_instructors');
    if (!validateCSRFToken($_GET['csrf_token'] ?? null)) die('Invalid CSRF token');
    $id=$_GET['id']; 
    $pdo->prepare('DELETE FROM tblinstructors WHERE instructor_id=:id')->execute([':id'=>$id]); 
    logAudit($_SESSION['user_id'], 'delete', 'tblinstructors', $id, "Deleted instructor ID: $id");
    header('Location: instructors.php'); exit; 
}

if($action==='export'){
    requirePermission('export_data');
    require_once __DIR__ . '/../src/exporter.php';
    $q=$_GET['q']??''; $sort = $_GET['sort'] ?? 'instructor_id'; $order = $_GET['order'] ?? 'desc'; $format = $_GET['format'] ?? 'csv';
    $allowed_sorts = ['instructor_id', 'last_name', 'first_name', 'email', 'dept_name'];
    if (!in_array($sort, $allowed_sorts)) $sort = 'instructor_id';
    if (!in_array($order, ['asc', 'desc'])) $order = 'desc';
    $sort_field = $sort === 'dept_name' ? 'd.dept_name' : (strpos($sort, 'instructor_') === false ? 'i.'.$sort : $sort);
    $stmt=$pdo->prepare("SELECT i.*, d.dept_name FROM tblinstructors i LEFT JOIN tbldepartments d ON i.dept_id=d.dept_id WHERE i.last_name LIKE :q OR i.first_name LIKE :q ORDER BY $sort_field $order"); 
    $stmt->execute([':q'=>'%'.$q.'%']); $rows=$stmt->fetchAll();
    $headers = ['instructor_id','last_name','first_name','email','dept_name']; $data = [];
    foreach($rows as $r) $data[] = [$r['instructor_id'],$r['last_name'],$r['first_name'],$r['email'],$r['dept_name']];
    if($format === 'excel') export_excel_csv('instructors.xls',$headers,$data);
    if($format === 'pdf') export_pdf('instructors.pdf','Instructors',$headers,$data);
    export_csv('instructors.csv',$headers,$data);
}
