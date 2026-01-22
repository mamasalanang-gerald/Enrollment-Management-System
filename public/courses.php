<?php
require_once __DIR__ . '/../src/auth.php';
$canManage = hasPermission('manage_courses');
$action = $_GET['action'] ?? 'list';

if($action==='list'){
    require_once __DIR__ . '/../src/sorting.php';
    require_once __DIR__ . '/../src/pagination.php';
    $q=$_GET['q']??'';
    
    $allowed_sorts = ['course_id', 'course_code', 'course_title', 'units', 'dept_name'];
    $sort_params = getSortParams('course_id', $allowed_sorts, $_GET);
    $sort = $sort_params['sort'];
    $order = $sort_params['order'];
    
    // Handle sorting for joined table columns
    $sort_field = $sort;
    if ($sort === 'dept_name') {
        $sort_field = 'd.dept_name';
    } elseif (strpos($sort, 'course_') === false) {
        $sort_field = 'c.' . $sort;
    }
    
    // Get pagination params
    $pagination = getPaginationParams();
    
    // Get total count
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM tblcourses c WHERE c.course_code LIKE :q OR c.course_title LIKE :q");
    $countStmt->execute([':q'=>'%'.$q.'%']);
    $totalItems = $countStmt->fetchColumn();
    $totalPages = getTotalPages($totalItems);
    
    $stmt=$pdo->prepare("SELECT c.*, d.dept_name FROM tblcourses c LEFT JOIN tbldepartments d ON c.dept_id=d.dept_id WHERE c.course_code LIKE :q OR c.course_title LIKE :q ORDER BY $sort_field $order LIMIT :limit OFFSET :offset"); 
    $stmt->bindValue(':q', '%'.$q.'%', PDO::PARAM_STR);
    $stmt->bindValue(':limit', $pagination['limit'], PDO::PARAM_INT);
    $stmt->bindValue(':offset', $pagination['offset'], PDO::PARAM_INT);
    $stmt->execute();
    $rows=$stmt->fetchAll();
    include __DIR__ . '/../src/header.php'; 
    
    echo '<div class="action-bar">';
    echo '<div class="section-title"><h2><i class="fas fa-book"></i> Courses</h2></div>';
    echo '<div class="action-group">';
    if ($canManage) echo '<a class="btn primary" href="courses.php?action=add"><i class="fas fa-plus"></i> Add Course</a>';
    echo '<form class="inline" method="get" action="courses.php" style="display:flex;gap:8px">';
    echo '<input type="hidden" name="action" value="list">';
    echo '<input type="hidden" name="sort" value="'.h($sort).'">';
    echo '<input type="hidden" name="order" value="'.h($order).'">';
    echo '<input class="search-input" name="q" value="'.h($q).'" placeholder="Search courses..." style="flex:1;min-width:200px">';
    echo '<button class="btn secondary"><i class="fas fa-search"></i> Search</button>';
    echo '</form>';
    if (hasPermission('export_data')) {
        echo '<div class="action-group">';
        echo '<a class="btn" href="courses.php?action=export&format=csv&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-download"></i> CSV</a>';
        echo '<a class="btn" href="courses.php?action=export&format=excel&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-chart-bar"></i> Excel</a>';
        echo '<a class="btn" href="courses.php?action=export&format=pdf&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-file-pdf"></i> PDF</a>';
        echo '</div>';
    }
    echo '</div>';
    echo '</div>';
    
    echo '<table class="interactive"><thead><tr>';
    echo sortLink('ID', 'course_id', $sort, $order, $q, 'courses');
    echo sortLink('Code', 'course_code', $sort, $order, $q, 'courses');
    echo sortLink('Title', 'course_title', $sort, $order, $q, 'courses');
    echo sortLink('Units', 'units', $sort, $order, $q, 'courses');
    echo sortLink('Dept', 'dept_name', $sort, $order, $q, 'courses');
    echo '<th>Actions</th>';
    echo '</tr></thead><tbody>';
    foreach($rows as $r){ 
        echo '<tr><td>'.h($r['course_id']).'</td><td>'.h($r['course_code']).'</td><td>'.h($r['course_title']).'</td><td>'.h($r['units']).'</td><td>'.h($r['dept_name']).'</td><td class="actions">';
        if ($canManage) {
            echo '<a class="btn ghost" href="courses.php?action=edit&id='.h($r['course_id']).'">Edit</a> ';
            echo '<a class="btn danger" href="#" onclick="confirmDelete(\'courses.php?action=delete&id='.h($r['course_id']).'&csrf_token='.h(generateCSRFToken()).'\')">Delete</a>';
        } else { echo '<span class="view-only">View only</span>'; }
        echo '</td></tr>'; 
    }
    echo '</tbody></table>';
    echo renderPagination($pagination['page'], $totalPages);
    echo '<div class="pagination-info">Showing ' . count($rows) . ' of ' . $totalItems . ' courses</div>';
    include __DIR__ . '/../src/footer.php'; echo "<script>if(typeof initPage==='function'){ initPage('courses'); }</script>"; exit;
}

if($action==='add' || $action==='edit'){
    requirePermission('manage_courses');
    $errors=[]; $id=$_GET['id']??null; $deps=$pdo->query('SELECT * FROM tbldepartments ORDER BY dept_name')->fetchAll();
    if($_SERVER['REQUEST_METHOD']==='POST'){
        requireCSRF();
        $course_code=$_POST['course_code']??''; $course_title=$_POST['course_title']??''; $units=$_POST['units']?:null; $lecture_hours=$_POST['lecture_hours']?:null; $lab_hours=$_POST['lab_hours']?:null; $dept_id=$_POST['dept_id']?:null;
        if(!$course_code) $errors[]='Code required'; if(!$course_title) $errors[]='Title required';
        if(empty($errors)){
            if($action==='add'){
                $pdo->prepare('INSERT INTO tblcourses (course_code,course_title,units,lecture_hours,lab_hours,dept_id) VALUES (:c,:t,:u,:lh,:lab,:d)')->execute([':c'=>$course_code,':t'=>$course_title,':u'=>$units,':lh'=>$lecture_hours,':lab'=>$lab_hours,':d'=>$dept_id]);
                logAudit($_SESSION['user_id'], 'create', 'tblcourses', $pdo->lastInsertId(), "Created course: $course_code");
            } else {
                $pdo->prepare('UPDATE tblcourses SET course_code=:c,course_title=:t,units=:u,lecture_hours=:lh,lab_hours=:lab,dept_id=:d WHERE course_id=:id')->execute([':c'=>$course_code,':t'=>$course_title,':u'=>$units,':lh'=>$lecture_hours,':lab'=>$lab_hours,':d'=>$dept_id,':id'=>$id]);
                logAudit($_SESSION['user_id'], 'update', 'tblcourses', $id, "Updated course: $course_code");
            }
            header('Location: courses.php'); exit;
        }
    } else { if($action==='edit'){ $stmt=$pdo->prepare('SELECT * FROM tblcourses WHERE course_id=:id'); $stmt->execute([':id'=>$id]); $row=$stmt->fetch(); $course_code=$row['course_code']; $course_title=$row['course_title']; $units=$row['units']; $lecture_hours=$row['lecture_hours']; $lab_hours=$row['lab_hours']; $dept_id=$row['dept_id']; } else { $course_code='';$course_title='';$units='';$lecture_hours='';$lab_hours='';$dept_id=null; } }
    include __DIR__ . '/../src/header.php';
    echo '<h2>'.($action==='add'?'<i class="fas fa-plus"></i> Add New':'<i class="fas fa-edit"></i> Edit').' Course</h2>';
    if($errors) echo '<div class="error-box">'.implode('<br>',array_map('h',$errors)).'</div>';
    ?>
    <form method="post">
        <?= csrfField() ?>
        
        <div class="form-section">
            <div class="form-section-title"><i class="fas fa-book-open"></i> Course Information</div>
            <div class="form-grid">
                <div class="form-row required">
                    <label>Course Code</label>
                    <input name="course_code" value="<?= h($course_code) ?>" placeholder="e.g., CS101" required>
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
                    <label>Course Title</label>
                    <input name="course_title" value="<?= h($course_title) ?>" placeholder="Introduction to Programming" required>
                </div>
            </div>
        </div>
        
        <div class="form-section">
            <div class="form-section-title"><i class="fas fa-history"></i> Hours & Units</div>
            <div class="form-grid">
                <div class="form-row">
                    <label>Units</label>
                    <input type="number" name="units" value="<?= h($units) ?>" placeholder="3" min="0" max="12">
                </div>
                <div class="form-row">
                    <label>Lecture Hours</label>
                    <input type="number" name="lecture_hours" value="<?= h($lecture_hours) ?>" placeholder="3" min="0">
                </div>
                <div class="form-row">
                    <label>Lab Hours</label>
                    <input type="number" name="lab_hours" value="<?= h($lab_hours) ?>" placeholder="0" min="0">
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button class="btn" type="submit"><i class="fas fa-save"></i> Save Course</button>
            <a class="btn secondary" href="courses.php">Cancel</a>
        </div>
    </form>
    <?php
    include __DIR__ . '/../src/footer.php'; exit;
}

if($action==='delete'){ 
    requirePermission('manage_courses');
    if (!validateCSRFToken($_GET['csrf_token'] ?? null)) die('Invalid CSRF token');
    $id=$_GET['id']; 
    $pdo->prepare('DELETE FROM tblcourses WHERE course_id=:id')->execute([':id'=>$id]); 
    logAudit($_SESSION['user_id'], 'delete', 'tblcourses', $id, "Deleted course ID: $id");
    header('Location: courses.php'); exit; 
}

if($action==='export'){
    requirePermission('export_data');
    require_once __DIR__ . '/../src/exporter.php';
    $q=$_GET['q']??''; 
    $sort = $_GET['sort'] ?? 'course_id';
    $order = $_GET['order'] ?? 'desc';
    $format = $_GET['format'] ?? 'csv';
    
    // Validate sort column
    $allowed_sorts = ['course_id', 'course_code', 'course_title', 'units', 'dept_name'];
    if (!in_array($sort, $allowed_sorts)) {
        $sort = 'course_id';
    }
    
    // Validate order
    $allowed_orders = ['asc', 'desc'];
    if (!in_array($order, $allowed_orders)) {
        $order = 'desc';
    }
    
    // Handle sorting for joined table columns
    $sort_field = $sort;
    if ($sort === 'dept_name') {
        $sort_field = 'd.dept_name';
    } elseif (strpos($sort, 'course_') === false) {
        $sort_field = 'c.' . $sort;
    }
    
    $stmt=$pdo->prepare("SELECT c.*, d.dept_name FROM tblcourses c LEFT JOIN tbldepartments d ON c.dept_id=d.dept_id WHERE c.course_code LIKE :q OR c.course_title LIKE :q ORDER BY $sort_field $order"); 
    $stmt->execute([':q'=>'%'.$q.'%']); 
    $rows=$stmt->fetchAll();
    $headers=['course_id','course_code','course_title','units','lecture_hours','lab_hours','dept_name']; $data=[]; foreach($rows as $r) $data[] = [$r['course_id'],$r['course_code'],$r['course_title'],$r['units'],$r['lecture_hours'],$r['lab_hours'],$r['dept_name']];
    if($format==='excel') export_excel_csv('courses.xls',$headers,$data);
    if($format==='pdf') export_pdf('courses.pdf','Courses',$headers,$data);
    export_csv('courses.csv',$headers,$data);
}
