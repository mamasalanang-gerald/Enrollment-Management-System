<?php
require_once __DIR__ . '/../src/auth.php';

// Students cannot access student records (privacy protection)
if (isStudent()) {
    http_response_code(403);
    die('<h1>Access Denied</h1><p>Students cannot access student records.</p><a href="index.php">Go Home</a>');
}

$canManage = hasPermission('manage_students');
$action = $_GET['action'] ?? 'list';

if($action === 'list'){
    require_once __DIR__ . '/../src/sorting.php';
    require_once __DIR__ . '/../src/pagination.php';
    $q = $_GET['q'] ?? '';
    
    // Setup sorting
    $allowed_sorts = ['student_id', 'student_no', 'last_name', 'first_name', 'email', 'program_name'];
    $sort_params = getSortParams('student_id', $allowed_sorts, $_GET);
    $sort = $sort_params['sort'];
    $order = $sort_params['order'];
    
    // Setup sort field for SQL using table aliases
    $alias_map = [
        'student_' => 's',
        'program_' => 'p'
    ];
    $sort_field = getSortField($sort, $alias_map);
    
    // Get pagination params
    $pagination = getPaginationParams();
    
    // Get total count
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM tblstudents s WHERE s.student_no LIKE :q OR s.last_name LIKE :q OR s.first_name LIKE :q");
    $countStmt->execute([':q'=>'%'.$q.'%']);
    $totalItems = $countStmt->fetchColumn();
    $totalPages = getTotalPages($totalItems);
    
    $stmt = $pdo->prepare("SELECT s.*, p.program_name FROM tblstudents s LEFT JOIN tblprograms p ON s.program_id=p.program_id WHERE s.student_no LIKE :q OR s.last_name LIKE :q OR s.first_name LIKE :q ORDER BY $sort_field $order LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':q', '%'.$q.'%', PDO::PARAM_STR);
    $stmt->bindValue(':limit', $pagination['limit'], PDO::PARAM_INT);
    $stmt->bindValue(':offset', $pagination['offset'], PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll();
    include __DIR__ . '/../src/header.php';
    
    echo '<div class="action-bar">';
    echo '<div class="section-title"><h2><i class="fas fa-users"></i> Students</h2></div>';
    echo '<div class="action-group">';
    if ($canManage) echo '<a class="btn primary" href="students.php?action=add"><i class="fas fa-plus"></i> Add Student</a>';
    echo '<form class="inline" method="get" action="students.php" style="display:flex;gap:8px">';
    echo '<input type="hidden" name="action" value="list">';
    echo '<input type="hidden" name="sort" value="'.h($sort).'">';
    echo '<input type="hidden" name="order" value="'.h($order).'">';
    echo '<input class="search-input" name="q" value="'.h($q).'" placeholder="Search students..." style="flex:1;min-width:200px">';
    echo '<button class="btn secondary"><i class="fas fa-search"></i> Search</button>';
    echo '</form>';
    if (hasPermission('export_data')) {
        echo '<div class="action-group">';
        echo '<a class="btn" href="students.php?action=export&format=csv&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"<i class="fas fa-download"></i> CSV</a>';
        echo '<a class="btn" href="students.php?action=export&format=excel&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"<i class="fas fa-chart-bar"></i> Excel</a>';
        echo '<a class="btn" href="students.php?action=export&format=pdf&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"<i class="fas fa-file"></i> PDF</a>';
        echo '</div>';
    }
    echo '</div>';
    echo '</div>';
    
    echo '<div class="table-wrapper"><table class="interactive"><thead><tr>';
    echo sortLink('ID', 'student_id', $sort, $order, $q, 'students');
    echo sortLink('Student No', 'student_no', $sort, $order, $q, 'students');
    echo sortLink('Name', 'last_name', $sort, $order, $q, 'students');
    echo sortLink('Email', 'email', $sort, $order, $q, 'students');
    echo sortLink('Program', 'program_name', $sort, $order, $q, 'students');
    echo '<th style="width:120px">Actions</th>';
    echo '</tr></thead><tbody>';
    foreach($rows as $r){
        echo '<tr>';
        echo '<td>'.h($r['student_id']).'</td>';
        echo '<td><strong>'.h($r['student_no']).'</strong></td>';
        echo '<td>'.h($r['last_name']).', '.h($r['first_name']).'</td>';
        echo '<td style="font-size:13px;color:var(--text-muted)">'.h($r['email']).'</td>';
        echo '<td><span class="badge primary">'.h($r['program_name']).'</span></td>';
        echo '<td class="actions" style="display:flex;gap:6px">';
        if ($canManage) {
            echo '<a class="btn ghost" style="font-size:11px;padding:6px 10px" href="students.php?action=edit&id='.h($r['student_id']).'">Edit</a>';
            echo '<a class="btn danger" style="font-size:11px;padding:6px 10px" href="#" onclick="confirmDelete(\'students.php?action=delete&id='.h($r['student_id']).'&csrf_token='.h(generateCSRFToken()).'\')">Delete</a>';
        } else {
            echo '<span class="view-only">View</span>';
        }
        echo '</td>';
        echo '</tr>';
    }
    echo '</tbody></table></div>';
    echo renderPagination($pagination['page'], $totalPages);
    echo '<div class="pagination-info"><i class="fas fa-chart-bar"></i> Showing <strong>' . count($rows) . '</strong> of <strong>' . $totalItems . '</strong> students</div>';
    include __DIR__ . '/../src/footer.php';
    echo "<script>if(typeof initPage==='function'){ initPage('students'); }</script>";
    exit;
}

if($action === 'add' || $action === 'edit'){
    requirePermission('manage_students');
    $errors = [];
    $id = $_GET['id'] ?? null;
    $programs = $pdo->query('SELECT * FROM tblprograms ORDER BY program_name')->fetchAll();
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        requireCSRF();
        $student_no = $_POST['student_no'] ?? '';
        $last_name = $_POST['last_name'] ?? '';
        $first_name = $_POST['first_name'] ?? '';
        $email = $_POST['email'] ?: null;
        $gender = $_POST['gender'] ?? null;
        $birthdate = $_POST['birthdate'] ?: null;
        $year_level = $_POST['year_level'] ?: null;
        $program_id = $_POST['program_id'] ?: null;
        if(!$student_no) $errors[]='Student no required';
        if(!$last_name) $errors[]='Last name required';
        if(!$first_name) $errors[]='First name required';
        if(!$gender) $errors[]='Gender required';
        if(empty($errors)){
            if($action==='add'){
                $stmt = $pdo->prepare('INSERT INTO tblstudents (student_no,last_name,first_name,email,gender,birthdate,year_level,program_id) VALUES (:no,:ln,:fn,:em,:g,:bd,:yl,:pid)');
                $stmt->execute([':no'=>$student_no,':ln'=>$last_name,':fn'=>$first_name,':em'=>$email,':g'=>$gender,':bd'=>$birthdate,':yl'=>$year_level,':pid'=>$program_id]);
                logAudit($_SESSION['user_id'], 'create', 'tblstudents', $pdo->lastInsertId(), "Created student: $student_no");
            } else {
                $stmt = $pdo->prepare('UPDATE tblstudents SET student_no=:no,last_name=:ln,first_name=:fn,email=:em,gender=:g,birthdate=:bd,year_level=:yl,program_id=:pid WHERE student_id=:id');
                $stmt->execute([':no'=>$student_no,':ln'=>$last_name,':fn'=>$first_name,':em'=>$email,':g'=>$gender,':bd'=>$birthdate,':yl'=>$year_level,':pid'=>$program_id,':id'=>$id]);
                logAudit($_SESSION['user_id'], 'update', 'tblstudents', $id, "Updated student: $student_no");
            }
            header('Location: students.php'); exit;
        }
    } else {
        if($action==='edit'){
            $stmt=$pdo->prepare('SELECT * FROM tblstudents WHERE student_id=:id');
            $stmt->execute([':id'=>$id]);
            $row=$stmt->fetch();
            $student_no=$row['student_no'];$last_name=$row['last_name'];$first_name=$row['first_name'];$email=$row['email'];$gender=$row['gender'];$birthdate=$row['birthdate'];$year_level=$row['year_level'];$program_id=$row['program_id'];
        } else { $student_no='';$last_name='';$first_name='';$email='';$gender='';$birthdate='';$year_level='';$program_id=null; }
    }
    include __DIR__ . '/../src/header.php';
    echo '<div class="action-bar" style="margin-bottom:20px">';
    echo '<div class="section-title"><h2>'.($action==='add'?'<i class="fas fa-plus"></i> Add New':'<i class="fas fa-edit"></i> Edit').' Student</h2></div>';
    echo '</div>';
    if($errors) echo '<div class="message error"><i class="fas fa-times-circle"></i> '.implode('<br>',array_map('h',$errors)).'</div>';
    ?>
    <form method="post">
        <?= csrfField() ?>
        
        <div class="form-section">
            <div class="form-section-title"><i class="fas fa-file-alt"></i> Basic Information</div>
            <div class="form-grid">
                <div class="form-row required">
                    <label>Student No</label>
                    <input name="student_no" value="<?= h($student_no) ?>" placeholder="e.g., 2024-0001" required>
                </div>
                <div class="form-row">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= h($email) ?>" placeholder="student@email.com">
                </div>
                <div class="form-row required">
                    <label>Last Name</label>
                    <input name="last_name" value="<?= h($last_name) ?>" placeholder="Dela Cruz" required>
                </div>
                <div class="form-row required">
                    <label>First Name</label>
                    <input name="first_name" value="<?= h($first_name) ?>" placeholder="Juan" required>
                </div>
            </div>
        </div>
        
        <div class="form-section">
            <div class="form-section-title"><i class="fas fa-user"></i> Personal Details</div>
            <div class="form-grid">
                <div class="form-row required">
                    <label>Gender</label>
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male" <?= $gender=='Male'?'selected':'' ?>>Male</option>
                        <option value="Female" <?= $gender=='Female'?'selected':'' ?>>Female</option>
                    </select>
                </div>
                <div class="form-row">
                    <label>Birthdate</label>
                    <input type="date" name="birthdate" value="<?= h($birthdate) ?>">
                </div>
            </div>
        </div>
        
        <div class="form-section">
            <div class="form-section-title"><i class="fas fa-graduation-cap"></i> Academic Information</div>
            <div class="form-grid">
                <div class="form-row">
                    <label>Year Level</label>
                    <select name="year_level">
                        <option value="">Select Year</option>
                        <option value="1" <?= $year_level=='1'?'selected':'' ?>>1st Year</option>
                        <option value="2" <?= $year_level=='2'?'selected':'' ?>>2nd Year</option>
                        <option value="3" <?= $year_level=='3'?'selected':'' ?>>3rd Year</option>
                        <option value="4" <?= $year_level=='4'?'selected':'' ?>>4th Year</option>
                    </select>
                </div>
                <div class="form-row">
                    <label>Program</label>
                    <select name="program_id">
                        <option value="">Select Program</option>
                        <?php foreach($programs as $p): ?>
                            <option value="<?= h($p['program_id']) ?>" <?= $p['program_id']==$program_id?'selected':'' ?>><?= h($p['program_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button class="btn" type="submit"><i class="fas fa-save"></i> Save Student</button>
            <a class="btn secondary" href="students.php">Cancel</a>
        </div>
    </form>
    <?php
    include __DIR__ . '/../src/footer.php';
    exit;
}

if($action==='delete'){
    requirePermission('manage_students');
    if (!validateCSRFToken($_GET['csrf_token'] ?? null)) {
        die('Invalid CSRF token');
    }
    $id=$_GET['id']; 
    $pdo->prepare('DELETE FROM tblstudents WHERE student_id=:id')->execute([':id'=>$id]); 
    logAudit($_SESSION['user_id'], 'delete', 'tblstudents', $id, "Deleted student ID: $id");
    header('Location: students.php'); 
    exit;
}

if($action==='export'){
    requirePermission('export_data');
    require_once __DIR__ . '/../src/exporter.php';
    $q = $_GET['q'] ?? '';
    $sort = $_GET['sort'] ?? 'student_id';
    $order = $_GET['order'] ?? 'desc';
    $format = $_GET['format'] ?? 'csv';
    
    // Validate sort column
    $allowed_sorts = ['student_id', 'student_no', 'last_name', 'first_name', 'email', 'program_name'];
    if (!in_array($sort, $allowed_sorts)) {
        $sort = 'student_id';
    }
    
    // Validate order
    $allowed_orders = ['asc', 'desc'];
    if (!in_array($order, $allowed_orders)) {
        $order = 'desc';
    }
    
    // Handle sorting for joined table columns
    $sort_field = $sort;
    if ($sort === 'program_name') {
        $sort_field = 'p.program_name';
    } elseif (strpos($sort, 'student_') === false) {
        $sort_field = 's.' . $sort;
    }
    
    $stmt = $pdo->prepare("SELECT s.*, p.program_name FROM tblstudents s LEFT JOIN tblprograms p ON s.program_id=p.program_id WHERE s.student_no LIKE :q OR s.last_name LIKE :q OR s.first_name LIKE :q ORDER BY $sort_field $order");
    $stmt->execute([':q'=>'%'.$q.'%']); 
    $rows=$stmt->fetchAll();
    $headers = ['student_id','student_no','last_name','first_name','email','gender','birthdate','year_level','program_name'];
    $data = [];
    foreach($rows as $r) $data[] = [$r['student_id'],$r['student_no'],$r['last_name'],$r['first_name'],$r['email'],$r['gender'],$r['birthdate'],$r['year_level'],$r['program_name']];
    if($format === 'excel') export_excel_csv('students.xls',$headers,$data);
    if($format === 'pdf') export_pdf('students.pdf','Students',$headers,$data);
    export_csv('students.csv',$headers,$data);
}

