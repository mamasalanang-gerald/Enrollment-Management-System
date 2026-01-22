<?php
require_once __DIR__ . '/../src/auth.php';
$canManage = hasPermission('manage_terms');
$action = $_GET['action'] ?? 'list';

if($action==='list'){
    require_once __DIR__ . '/../src/sorting.php';
    require_once __DIR__ . '/../src/pagination.php';
    $q=$_GET['q']??'';
    
    $allowed_sorts = ['term_id', 'term_code', 'start_date', 'end_date'];
    $sort_params = getSortParams('term_id', $allowed_sorts, $_GET);
    $sort = $sort_params['sort'];
    $order = $sort_params['order'];
    
    $pagination = getPaginationParams();
    
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM tblterms WHERE term_code LIKE :q");
    $countStmt->execute([':q'=>'%'.$q.'%']);
    $totalItems = $countStmt->fetchColumn();
    $totalPages = getTotalPages($totalItems);
    
    $stmt=$pdo->prepare("SELECT * FROM tblterms WHERE term_code LIKE :q ORDER BY $sort $order LIMIT :limit OFFSET :offset"); 
    $stmt->bindValue(':q', '%'.$q.'%', PDO::PARAM_STR);
    $stmt->bindValue(':limit', $pagination['limit'], PDO::PARAM_INT);
    $stmt->bindValue(':offset', $pagination['offset'], PDO::PARAM_INT);
    $stmt->execute();
    $rows=$stmt->fetchAll();
    include __DIR__ . '/../src/header.php'; 
    
    echo '<div class="action-bar">';
    echo '<div class="section-title"><h2><i class="fas fa-calendar"></i> Terms</h2></div>';
    echo '<div class="action-group">';
    if ($canManage) echo '<a class="btn primary" href="terms.php?action=add"><i class="fas fa-plus"></i> Add Term</a>';
    echo '<form class="inline" method="get" action="terms.php" style="display:flex;gap:8px">';
    echo '<input type="hidden" name="action" value="list">';
    echo '<input type="hidden" name="sort" value="'.h($sort).'">';
    echo '<input type="hidden" name="order" value="'.h($order).'">';
    echo '<input class="search-input" name="q" value="'.h($q).'" placeholder="Search terms..." style="flex:1;min-width:200px">';
    echo '<button class="btn secondary"><i class="fas fa-search"></i> Search</button>';
    echo '</form>';
    if (hasPermission('export_data')) {
        echo '<div class="action-group">';
        echo '<a class="btn" href="terms.php?action=export&format=csv&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-download"></i> CSV</a>';
        echo '<a class="btn" href="terms.php?action=export&format=excel&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-chart-bar"></i> Excel</a>';
        echo '<a class="btn" href="terms.php?action=export&format=pdf&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-file-pdf"></i> PDF</a>';
        echo '</div>';
    }
    echo '</div>';
    echo '</div>';
    
    echo '<table class="interactive"><thead><tr>';
    echo sortLink('ID', 'term_id', $sort, $order, $q, 'terms');
    echo sortLink('Code', 'term_code', $sort, $order, $q, 'terms');
    echo sortLink('Start', 'start_date', $sort, $order, $q, 'terms');
    echo sortLink('End', 'end_date', $sort, $order, $q, 'terms');
    echo '<th>Actions</th></tr></thead><tbody>';
    foreach($rows as $r){ 
        echo '<tr><td>'.h($r['term_id']).'</td><td>'.h($r['term_code']).'</td><td>'.h($r['start_date']).'</td><td>'.h($r['end_date']).'</td><td class="actions">';
        if ($canManage) {
            echo '<a class="btn ghost" href="terms.php?action=edit&id='.h($r['term_id']).'">Edit</a> ';
            echo '<a class="btn danger" href="#" onclick="confirmDelete(\'terms.php?action=delete&id='.h($r['term_id']).'&csrf_token='.h(generateCSRFToken()).'\')">Delete</a>';
        } else { echo '<span class="view-only">View only</span>'; }
        echo '</td></tr>'; 
    }
    echo '</tbody></table>';
    echo renderPagination($pagination['page'], $totalPages);
    echo '<div class="pagination-info">Showing ' . count($rows) . ' of ' . $totalItems . ' terms</div>';
    include __DIR__ . '/../src/footer.php'; echo "<script>if(typeof initPage==='function'){ initPage('terms'); }</script>"; exit;
}

if($action==='add' || $action==='edit'){
    requirePermission('manage_terms');
    $errors=[]; $id=$_GET['id']??null;
    if($_SERVER['REQUEST_METHOD']==='POST'){
        requireCSRF();
        $term_code=$_POST['term_code']??''; $start_date=$_POST['start_date']?:null; $end_date=$_POST['end_date']?:null; 
        if(!$term_code) $errors[]='Code required';
        if(empty($errors)){
            if($action==='add'){
                $pdo->prepare('INSERT INTO tblterms (term_code,start_date,end_date) VALUES (:c,:s,:e)')->execute([':c'=>$term_code,':s'=>$start_date,':e'=>$end_date]);
                logAudit($_SESSION['user_id'], 'create', 'tblterms', $pdo->lastInsertId(), "Created term: $term_code");
            } else {
                $pdo->prepare('UPDATE tblterms SET term_code=:c,start_date=:s,end_date=:e WHERE term_id=:id')->execute([':c'=>$term_code,':s'=>$start_date,':e'=>$end_date,':id'=>$id]);
                logAudit($_SESSION['user_id'], 'update', 'tblterms', $id, "Updated term: $term_code");
            }
            header('Location: terms.php'); exit;
        }
    } else { 
        if($action==='edit'){ $stmt=$pdo->prepare('SELECT * FROM tblterms WHERE term_id=:id'); $stmt->execute([':id'=>$id]); $row=$stmt->fetch(); $term_code=$row['term_code']; $start_date=$row['start_date']; $end_date=$row['end_date']; } 
        else { $term_code='';$start_date='';$end_date=''; } 
    }
    include __DIR__ . '/../src/header.php';
    echo '<h2>'.($action==='add'?'<i class="fas fa-plus"></i> Add New':'<i class="fas fa-edit"></i> Edit').' Term</h2>';
    if($errors) echo '<div class="error-box">'.implode('<br>',array_map('h',$errors)).'</div>';
    ?>
    <form method="post">
        <?= csrfField() ?>
        <div class="form-section">
            <div class="form-section-title"><i class="fas fa-calendar-alt"></i> Term Information</div>
            <div class="form-grid">
                <div class="form-row required full-width">
                    <label>Term Code</label>
                    <input name="term_code" value="<?= h($term_code) ?>" placeholder="e.g., 2025-1, Fall 2025" required>
                </div>
                <div class="form-row">
                    <label>Start Date</label>
                    <input type="date" name="start_date" value="<?= h($start_date) ?>">
                </div>
                <div class="form-row">
                    <label>End Date</label>
                    <input type="date" name="end_date" value="<?= h($end_date) ?>">
                </div>
            </div>
        </div>
        <div class="form-actions">
            <button class="btn" type="submit"><i class="fas fa-save"></i> Save Term</button>
            <a class="btn secondary" href="terms.php">Cancel</a>
        </div>
    </form>
    <?php
    include __DIR__ . '/../src/footer.php'; exit;
}

if($action==='delete'){ 
    requirePermission('manage_terms');
    if (!validateCSRFToken($_GET['csrf_token'] ?? null)) die('Invalid CSRF token');
    $id=$_GET['id']; 
    $pdo->prepare('DELETE FROM tblterms WHERE term_id=:id')->execute([':id'=>$id]); 
    logAudit($_SESSION['user_id'], 'delete', 'tblterms', $id, "Deleted term ID: $id");
    header('Location: terms.php'); exit; 
}

if($action==='export'){
    requirePermission('export_data');
    require_once __DIR__ . '/../src/exporter.php';
    $q=$_GET['q']??''; $sort = $_GET['sort'] ?? 'term_id'; $order = $_GET['order'] ?? 'desc'; $format = $_GET['format'] ?? 'csv';
    $allowed_sorts = ['term_id', 'term_code', 'start_date', 'end_date'];
    if (!in_array($sort, $allowed_sorts)) $sort = 'term_id';
    if (!in_array($order, ['asc', 'desc'])) $order = 'desc';
    $stmt=$pdo->prepare("SELECT * FROM tblterms WHERE term_code LIKE :q ORDER BY $sort $order"); 
    $stmt->execute([':q'=>'%'.$q.'%']); $rows=$stmt->fetchAll();
    $headers=['term_id','term_code','start_date','end_date']; $data=[]; 
    foreach($rows as $r) $data[] = [$r['term_id'],$r['term_code'],$r['start_date'],$r['end_date']];
    if($format==='excel') export_excel_csv('terms.xls',$headers,$data);
    if($format==='pdf') export_pdf('terms.pdf','Terms',$headers,$data);
    export_csv('terms.csv',$headers,$data);
}
