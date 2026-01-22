<?php
require_once __DIR__ . '/../src/auth.php';
$canManage = hasPermission('manage_rooms');
$action = $_GET['action'] ?? 'list';

if($action==='list'){
    require_once __DIR__ . '/../src/sorting.php';
    require_once __DIR__ . '/../src/pagination.php';
    $q=$_GET['q']??'';
    
    $allowed_sorts = ['room_id', 'room_code', 'building', 'capacity'];
    $sort_params = getSortParams('room_id', $allowed_sorts, $_GET);
    $sort = $sort_params['sort'];
    $order = $sort_params['order'];
    
    $pagination = getPaginationParams();
    
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM tblrooms WHERE room_code LIKE :q OR building LIKE :q");
    $countStmt->execute([':q'=>'%'.$q.'%']);
    $totalItems = $countStmt->fetchColumn();
    $totalPages = getTotalPages($totalItems);
    
    $stmt=$pdo->prepare("SELECT * FROM tblrooms WHERE room_code LIKE :q OR building LIKE :q ORDER BY $sort $order LIMIT :limit OFFSET :offset"); 
    $stmt->bindValue(':q', '%'.$q.'%', PDO::PARAM_STR);
    $stmt->bindValue(':limit', $pagination['limit'], PDO::PARAM_INT);
    $stmt->bindValue(':offset', $pagination['offset'], PDO::PARAM_INT);
    $stmt->execute();
    $rows=$stmt->fetchAll();
    include __DIR__ . '/../src/header.php';
    
    echo '<div class="action-bar">';
    echo '<div class="section-title"><h2><i class="fas fa-landmark"></i> Rooms</h2></div>';
    echo '<div class="action-group">';
    if ($canManage) echo '<a class="btn primary" href="rooms.php?action=add"><i class="fas fa-plus"></i> Add Room</a>';
    echo '<form class="inline" method="get" action="rooms.php" style="display:flex;gap:8px">';
    echo '<input type="hidden" name="action" value="list">';
    echo '<input type="hidden" name="sort" value="'.h($sort).'">';
    echo '<input type="hidden" name="order" value="'.h($order).'">';
    echo '<input class="search-input" name="q" value="'.h($q).'" placeholder="Search rooms..." style="flex:1;min-width:200px">';
    echo '<button class="btn secondary"><i class="fas fa-search"></i> Search</button>';
    echo '</form>';
    if (hasPermission('export_data')) {
        echo '<div class="action-group">';
        echo '<a class="btn" href="rooms.php?action=export&format=csv&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-download"></i> CSV</a>';
        echo '<a class="btn" href="rooms.php?action=export&format=excel&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-chart-bar"></i> Excel</a>';
        echo '<a class="btn" href="rooms.php?action=export&format=pdf&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-file-pdf"></i> PDF</a>';
        echo '</div>';
    }
    echo '</div>';
    echo '</div>';
    
    echo '<table class="interactive"><thead><tr>';
    echo sortLink('ID', 'room_id', $sort, $order, $q, 'rooms');
    echo sortLink('Code', 'room_code', $sort, $order, $q, 'rooms');
    echo sortLink('Building', 'building', $sort, $order, $q, 'rooms');
    echo sortLink('Capacity', 'capacity', $sort, $order, $q, 'rooms');
    echo '<th>Actions</th></tr></thead><tbody>';
    foreach($rows as $r){ 
        echo '<tr><td>'.h($r['room_id']).'</td><td>'.h($r['room_code']).'</td><td>'.h($r['building']).'</td><td>'.h($r['capacity']).'</td><td class="actions">';
        if ($canManage) {
            echo '<a class="btn ghost" href="rooms.php?action=edit&id='.h($r['room_id']).'">Edit</a> ';
            echo '<a class="btn danger" href="#" onclick="confirmDelete(\'rooms.php?action=delete&id='.h($r['room_id']).'&csrf_token='.h(generateCSRFToken()).'\')">Delete</a>';
        } else { echo '<span class="view-only">View only</span>'; }
        echo '</td></tr>'; 
    }
    echo '</tbody></table>';
    echo renderPagination($pagination['page'], $totalPages);
    echo '<div class="pagination-info">Showing ' . count($rows) . ' of ' . $totalItems . ' rooms</div>';
    include __DIR__ . '/../src/footer.php'; echo "<script>if(typeof initPage==='function'){ initPage('rooms'); }</script>"; exit;
}

if($action==='add' || $action==='edit'){
    requirePermission('manage_rooms');
    $errors=[]; $id=$_GET['id']??null;
    if($_SERVER['REQUEST_METHOD']==='POST'){
        requireCSRF();
        $room_code=$_POST['room_code']??''; $building=$_POST['building']?:null; $capacity=$_POST['capacity']?:null;
        if(!$room_code) $errors[]='Code required';
        if(empty($errors)){
            if($action==='add'){
                $pdo->prepare('INSERT INTO tblrooms (room_code,building,capacity) VALUES (:c,:b,:cap)')->execute([':c'=>$room_code,':b'=>$building,':cap'=>$capacity]);
                logAudit($_SESSION['user_id'], 'create', 'tblrooms', $pdo->lastInsertId(), "Created room: $room_code");
            } else {
                $pdo->prepare('UPDATE tblrooms SET room_code=:c,building=:b,capacity=:cap WHERE room_id=:id')->execute([':c'=>$room_code,':b'=>$building,':cap'=>$capacity,':id'=>$id]);
                logAudit($_SESSION['user_id'], 'update', 'tblrooms', $id, "Updated room: $room_code");
            }
            header('Location: rooms.php'); exit;
        }
    } else { 
        if($action==='edit'){ $stmt=$pdo->prepare('SELECT * FROM tblrooms WHERE room_id=:id'); $stmt->execute([':id'=>$id]); $row=$stmt->fetch(); $room_code=$row['room_code']; $building=$row['building']; $capacity=$row['capacity']; } 
        else {$room_code='';$building='';$capacity='';} 
    }
    include __DIR__ . '/../src/header.php';
    echo '<h2>'.($action==='add'?'<i class="fas fa-plus"></i> Add New':'<i class="fas fa-edit"></i> Edit').' Room</h2>';
    if($errors) echo '<div class="error-box">'.implode('<br>',array_map('h',$errors)).'</div>';
    ?>
    <form method="post">
        <?= csrfField() ?>
        <div class="form-section">
            <div class="form-section-title"><i class="fas fa-school"></i> Room Information</div>
            <div class="form-grid">
                <div class="form-row required">
                    <label>Room Code</label>
                    <input name="room_code" value="<?= h($room_code) ?>" placeholder="e.g., R101, LAB1" required>
                </div>
                <div class="form-row">
                    <label>Building</label>
                    <input name="building" value="<?= h($building) ?>" placeholder="Main Building">
                </div>
                <div class="form-row">
                    <label>Capacity</label>
                    <input type="number" name="capacity" value="<?= h($capacity) ?>" placeholder="40" min="1">
                </div>
            </div>
        </div>
        <div class="form-actions">
            <button class="btn" type="submit"><i class="fas fa-save"></i> Save Room</button>
            <a class="btn secondary" href="rooms.php">Cancel</a>
        </div>
    </form>
    <?php
    include __DIR__ . '/../src/footer.php'; exit;
}

if($action==='delete'){ 
    requirePermission('manage_rooms');
    if (!validateCSRFToken($_GET['csrf_token'] ?? null)) die('Invalid CSRF token');
    $id=$_GET['id']; 
    $pdo->prepare('DELETE FROM tblrooms WHERE room_id=:id')->execute([':id'=>$id]); 
    logAudit($_SESSION['user_id'], 'delete', 'tblrooms', $id, "Deleted room ID: $id");
    header('Location: rooms.php'); exit; 
}

if($action==='export'){
    requirePermission('export_data');
    require_once __DIR__ . '/../src/exporter.php';
    $q=$_GET['q']??''; $sort = $_GET['sort'] ?? 'room_id'; $order = $_GET['order'] ?? 'desc'; $format = $_GET['format'] ?? 'csv';
    $allowed_sorts = ['room_id', 'room_code', 'building', 'capacity'];
    if (!in_array($sort, $allowed_sorts)) $sort = 'room_id';
    if (!in_array($order, ['asc', 'desc'])) $order = 'desc';
    $stmt=$pdo->prepare("SELECT * FROM tblrooms WHERE room_code LIKE :q OR building LIKE :q ORDER BY $sort $order"); 
    $stmt->execute([':q'=>'%'.$q.'%']); $rows=$stmt->fetchAll();
    $headers=['room_id','room_code','building','capacity']; $data=[]; 
    foreach($rows as $r) $data[] = [$r['room_id'],$r['room_code'],$r['building'],$r['capacity']];
    if($format==='excel') export_excel_csv('rooms.xls',$headers,$data);
    if($format==='pdf') export_pdf('rooms.pdf','Rooms',$headers,$data);
    export_csv('rooms.csv',$headers,$data);
}
