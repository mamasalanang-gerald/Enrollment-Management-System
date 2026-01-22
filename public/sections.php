<?php
require_once __DIR__ . '/../src/auth.php';
$canManage = hasPermission('manage_sections');
$action = $_GET['action'] ?? 'list';

if($action==='list'){
    require_once __DIR__ . '/../src/sorting.php';
    require_once __DIR__ . '/../src/pagination.php';
    $q = $_GET['q'] ?? '';
    
    $allowed_sorts = ['section_id', 'section_code', 'course_code', 'term_code', 'instructor_name', 'day_pattern', 'start_time', 'room_code', 'max_capacity'];
    $sort_params = getSortParams('section_id', $allowed_sorts, $_GET);
    $sort = $sort_params['sort'];
    $order = $sort_params['order'];
    
    $sort_field = 's.' . $sort;
    if ($sort === 'course_code') $sort_field = 'c.course_code';
    elseif ($sort === 'term_code') $sort_field = 't.term_code';
    elseif ($sort === 'instructor_name') $sort_field = 'i.last_name';
    elseif ($sort === 'room_code') $sort_field = 'r.room_code';
    
    $pagination = getPaginationParams();
    
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM tblsections s LEFT JOIN tblcourses c ON s.course_id=c.course_id WHERE c.course_code LIKE :q OR s.section_code LIKE :q");
    $countStmt->execute([':q' => '%'.$q.'%']);
    $totalItems = $countStmt->fetchColumn();
    $totalPages = getTotalPages($totalItems);
    
    $stmt = $pdo->prepare("SELECT s.*, c.course_code, t.term_code, i.last_name AS instructor_name, r.room_code FROM tblsections s LEFT JOIN tblcourses c ON s.course_id=c.course_id LEFT JOIN tblterms t ON s.term_id=t.term_id LEFT JOIN tblinstructors i ON s.instructor_id=i.instructor_id LEFT JOIN tblrooms r ON s.room_id=r.room_id WHERE c.course_code LIKE :q OR s.section_code LIKE :q ORDER BY $sort_field $order LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':q', '%'.$q.'%', PDO::PARAM_STR);
    $stmt->bindValue(':limit', $pagination['limit'], PDO::PARAM_INT);
    $stmt->bindValue(':offset', $pagination['offset'], PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll();
    include __DIR__ . '/../src/header.php';
    
    echo '<div class="action-bar">';
    echo '<div class="section-title"><h2><i class="fas fa-calendar-alt"></i> Sections</h2></div>';
    echo '<div class="action-group">';
    if ($canManage) echo '<a class="btn primary" href="sections.php?action=add"><i class="fas fa-plus"></i> Add Section</a>';
    echo '<form class="inline" method="get" action="sections.php" style="display:flex;gap:8px">';
    echo '<input type="hidden" name="action" value="list">';
    echo '<input type="hidden" name="sort" value="'.h($sort).'">';
    echo '<input type="hidden" name="order" value="'.h($order).'">';
    echo '<input class="search-input" name="q" value="'.h($q).'" placeholder="Search sections..." style="flex:1;min-width:200px">';
    echo '<button class="btn secondary"><i class="fas fa-search"></i> Search</button>';
    echo '</form>';
    if (hasPermission('export_data')) {
        echo '<div class="action-group">';
        echo '<a class="btn" href="sections.php?action=export&format=csv&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-download"></i> CSV</a>';
        echo '<a class="btn" href="sections.php?action=export&format=excel&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-chart-bar"></i> Excel</a>';
        echo '<a class="btn" href="sections.php?action=export&format=pdf&q='.urlencode($q).'&sort='.urlencode($sort).'&order='.urlencode($order).'"><i class="fas fa-file-pdf"></i> PDF</a>';
        echo '</div>';
    }
    echo '</div>';
    echo '</div>';
    
    echo '<div class="table-wrapper">';
    echo '<table class="interactive"><thead><tr>';
    echo sortLink('ID', 'section_id', $sort, $order, $q, 'sections');
    echo sortLink('Section', 'section_code', $sort, $order, $q, 'sections');
    echo sortLink('Course', 'course_code', $sort, $order, $q, 'sections');
    echo sortLink('Term', 'term_code', $sort, $order, $q, 'sections');
    echo sortLink('Instructor', 'instructor_name', $sort, $order, $q, 'sections');
    echo sortLink('Day', 'day_pattern', $sort, $order, $q, 'sections');
    echo sortLink('Time', 'start_time', $sort, $order, $q, 'sections');
    echo sortLink('Room', 'room_code', $sort, $order, $q, 'sections');
    echo sortLink('Max', 'max_capacity', $sort, $order, $q, 'sections');
    echo '<th>Actions</th></tr></thead><tbody>';
    foreach($rows as $r){ 
        echo '<tr><td>'.h($r['section_id']).'</td><td>'.h($r['section_code']).'</td><td>'.h($r['course_code']).'</td><td>'.h($r['term_code']).'</td><td>'.h($r['instructor_name']).'</td><td>'.h($r['day_pattern']).'</td><td>'.h($r['start_time']).' - '.h($r['end_time']).'</td><td>'.h($r['room_code']).'</td><td>'.h($r['max_capacity']).'</td><td class="actions">';
        if ($canManage) {
            echo '<a class="btn ghost" href="sections.php?action=edit&id='.h($r['section_id']).'">Edit</a> ';
            echo '<a class="btn danger" href="#" onclick="confirmDelete(\'sections.php?action=delete&id='.h($r['section_id']).'&csrf_token='.h(generateCSRFToken()).'\')">Delete</a> ';
        }
        if (hasPermission('manage_enrollments')) {
            echo '<a class="btn secondary" href="enrollments.php?action=bulk_grade&section_id='.h($r['section_id']).'"><i class="fas fa-pen"></i> Grades</a> ';
            echo '<a class="btn secondary" href="enrollments.php?action=bulk_status&section_id='.h($r['section_id']).'"><i class="fas fa-sync"></i> Status</a>';
        }
        if (!$canManage && !hasPermission('manage_enrollments')) { echo '<span class="view-only">View only</span>'; }
        echo '</td></tr>'; 
    }
    echo '</tbody></table>';
    echo '</div>'; // close table-wrapper
    echo renderPagination($pagination['page'], $totalPages);
    echo '<div class="pagination-info">Showing ' . count($rows) . ' of ' . $totalItems . ' sections</div>';
    include __DIR__ . '/../src/footer.php'; echo "<script>if(typeof initPage==='function'){ initPage('sections'); }</script>"; exit;
}

if($action==='add' || $action==='edit'){
    requirePermission('manage_sections');
    $errors=[]; $id=$_GET['id']??null; 
    $courses=$pdo->query('SELECT * FROM tblcourses ORDER BY course_code')->fetchAll(); 
    $terms=$pdo->query('SELECT * FROM tblterms ORDER BY term_code')->fetchAll(); 
    $instructors=$pdo->query('SELECT * FROM tblinstructors ORDER BY last_name')->fetchAll(); 
    $rooms=$pdo->query('SELECT * FROM tblrooms ORDER BY room_code')->fetchAll();
    
    if($_SERVER['REQUEST_METHOD']==='POST'){
        requireCSRF();
        $section_code=$_POST['section_code']??''; $course_id=$_POST['course_id']?:null; $term_id=$_POST['term_id']?:null; $instructor_id=$_POST['instructor_id']?:null; $day_pattern=$_POST['day_pattern']?:null; $start_time=$_POST['start_time']?:null; $end_time=$_POST['end_time']?:null; $room_id=$_POST['room_id']?:null; $max_capacity=$_POST['max_capacity']?:null;
        if(!$section_code) $errors[]='Section code required';
        if(empty($errors)){
            if($action==='add'){
                $pdo->prepare('INSERT INTO tblsections (section_code,course_id,term_id,instructor_id,day_pattern,start_time,end_time,room_id,max_capacity) VALUES (:sc,:cid,:tid,:iid,:dp,:st,:et,:rid,:mc)')->execute([':sc'=>$section_code,':cid'=>$course_id,':tid'=>$term_id,':iid'=>$instructor_id,':dp'=>$day_pattern,':st'=>$start_time,':et'=>$end_time,':rid'=>$room_id,':mc'=>$max_capacity]);
                logAudit($_SESSION['user_id'], 'create', 'tblsections', $pdo->lastInsertId(), "Created section: $section_code");
            } else {
                $pdo->prepare('UPDATE tblsections SET section_code=:sc,course_id=:cid,term_id=:tid,instructor_id=:iid,day_pattern=:dp,start_time=:st,end_time=:et,room_id=:rid,max_capacity=:mc WHERE section_id=:id')->execute([':sc'=>$section_code,':cid'=>$course_id,':tid'=>$term_id,':iid'=>$instructor_id,':dp'=>$day_pattern,':st'=>$start_time,':et'=>$end_time,':rid'=>$room_id,':mc'=>$max_capacity,':id'=>$id]);
                logAudit($_SESSION['user_id'], 'update', 'tblsections', $id, "Updated section: $section_code");
            }
            header('Location: sections.php'); exit;
        }
    } else { 
        if($action==='edit'){ $stmt=$pdo->prepare('SELECT * FROM tblsections WHERE section_id=:id'); $stmt->execute([':id'=>$id]); $row=$stmt->fetch(); $section_code=$row['section_code']; $course_id=$row['course_id']; $term_id=$row['term_id']; $instructor_id=$row['instructor_id']; $day_pattern=$row['day_pattern']; $start_time=$row['start_time']; $end_time=$row['end_time']; $room_id=$row['room_id']; $max_capacity=$row['max_capacity']; } 
        else { $section_code='';$course_id=null;$term_id=null;$instructor_id=null;$day_pattern='';$start_time='';$end_time='';$room_id=null;$max_capacity=''; } 
    }
    include __DIR__ . '/../src/header.php';
    echo '<h2>'.($action==='add'?'<i class="fas fa-plus"></i> Add New':'<i class="fas fa-edit"></i> Edit').' Section</h2>';
    if($errors) echo '<div class="error-box">'.implode('<br>',array_map('h',$errors)).'</div>';
    ?>
    <form method="post">
        <?= csrfField() ?>
        
        <div class="form-section">
            <div class="form-section-title"><i class="fas fa-clipboard"></i> Section Details</div>
            <div class="form-grid">
                <div class="form-row required">
                    <label>Section Code</label>
                    <input name="section_code" value="<?= h($section_code) ?>" placeholder="e.g., A, B, C" required>
                </div>
                <div class="form-row">
                    <label>Course</label>
                    <select name="course_id">
                        <option value="">Select Course</option>
                        <?php foreach($courses as $c): ?>
                            <option value="<?= h($c['course_id']) ?>" <?= $c['course_id']==$course_id?'selected':'' ?>><?= h($c['course_code']) ?> - <?= h($c['course_title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row">
                    <label>Term</label>
                    <select name="term_id">
                        <option value="">Select Term</option>
                        <?php foreach($terms as $t): ?>
                            <option value="<?= h($t['term_id']) ?>" <?= $t['term_id']==$term_id?'selected':'' ?>><?= h($t['term_code']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row">
                    <label>Instructor</label>
                    <select name="instructor_id">
                        <option value="">Select Instructor</option>
                        <?php foreach($instructors as $i): ?>
                            <option value="<?= h($i['instructor_id']) ?>" <?= $i['instructor_id']==$instructor_id?'selected':'' ?>><?= h($i['last_name']) ?>, <?= h($i['first_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="form-section">
            <div class="form-section-title"><i class="fas fa-clock"></i> Schedule</div>
            <div class="form-grid">
                <div class="form-row">
                    <label>Day Pattern</label>
                    <select name="day_pattern">
                        <option value="">Select Days</option>
                        <option value="MWF" <?= $day_pattern=='MWF'?'selected':'' ?>>Mon/Wed/Fri</option>
                        <option value="TTH" <?= $day_pattern=='TTH'?'selected':'' ?>>Tue/Thu</option>
                        <option value="MW" <?= $day_pattern=='MW'?'selected':'' ?>>Mon/Wed</option>
                        <option value="TF" <?= $day_pattern=='TF'?'selected':'' ?>>Tue/Fri</option>
                        <option value="SAT" <?= $day_pattern=='SAT'?'selected':'' ?>>Saturday</option>
                        <option value="SUN" <?= $day_pattern=='SUN'?'selected':'' ?>>Sunday</option>
                    </select>
                </div>
                <div class="form-row">
                    <label>Room</label>
                    <select name="room_id">
                        <option value="">Select Room</option>
                        <?php foreach($rooms as $r): ?>
                            <option value="<?= h($r['room_id']) ?>" <?= $r['room_id']==$room_id?'selected':'' ?>><?= h($r['room_code']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row">
                    <label>Start Time</label>
                    <input type="time" name="start_time" value="<?= h($start_time) ?>">
                </div>
                <div class="form-row">
                    <label>End Time</label>
                    <input type="time" name="end_time" value="<?= h($end_time) ?>">
                </div>
                <div class="form-row">
                    <label>Max Capacity</label>
                    <input type="number" name="max_capacity" value="<?= h($max_capacity) ?>" placeholder="40" min="1">
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button class="btn" type="submit"><i class="fas fa-save"></i> Save Section</button>
            <a class="btn secondary" href="sections.php">Cancel</a>
        </div>
    </form>
    <?php
    include __DIR__ . '/../src/footer.php'; exit;
}

if($action==='delete'){ 
    requirePermission('manage_sections');
    if (!validateCSRFToken($_GET['csrf_token'] ?? null)) die('Invalid CSRF token');
    $id=$_GET['id']; 
    $pdo->prepare('DELETE FROM tblsections WHERE section_id=:id')->execute([':id'=>$id]); 
    logAudit($_SESSION['user_id'], 'delete', 'tblsections', $id, "Deleted section ID: $id");
    header('Location: sections.php'); exit; 
}

if($action==='export'){
    requirePermission('export_data');
    require_once __DIR__ . '/../src/exporter.php';
    $q=$_GET['q']??''; $sort = $_GET['sort'] ?? 'section_id'; $order = $_GET['order'] ?? 'desc'; $format = $_GET['format'] ?? 'csv';
    $allowed_sorts = ['section_id', 'section_code', 'course_code', 'term_code', 'instructor_name', 'day_pattern', 'start_time', 'room_code', 'max_capacity'];
    if (!in_array($sort, $allowed_sorts)) $sort = 'section_id';
    if (!in_array($order, ['asc', 'desc'])) $order = 'desc';
    $sort_field = 's.' . $sort;
    if ($sort === 'course_code') $sort_field = 'c.course_code';
    elseif ($sort === 'term_code') $sort_field = 't.term_code';
    elseif ($sort === 'instructor_name') $sort_field = 'i.last_name';
    elseif ($sort === 'room_code') $sort_field = 'r.room_code';
    $stmt=$pdo->prepare("SELECT s.*, c.course_code, t.term_code, i.last_name AS instructor_name, r.room_code FROM tblsections s LEFT JOIN tblcourses c ON s.course_id=c.course_id LEFT JOIN tblterms t ON s.term_id=t.term_id LEFT JOIN tblinstructors i ON s.instructor_id=i.instructor_id LEFT JOIN tblrooms r ON s.room_id=r.room_id WHERE c.course_code LIKE :q OR s.section_code LIKE :q ORDER BY $sort_field $order"); 
    $stmt->execute([':q'=>'%'.$q.'%']); $rows=$stmt->fetchAll();
    $headers=['section_id','section_code','course_code','term_code','instructor_name','day_pattern','start_time','end_time','room_code','max_capacity']; $data=[]; 
    foreach($rows as $r) $data[] = [$r['section_id'],$r['section_code'],$r['course_code'],$r['term_code'],$r['instructor_name'],$r['day_pattern'],$r['start_time'],$r['end_time'],$r['room_code'],$r['max_capacity']];
    if($format==='excel') export_excel_csv('sections.xls',$headers,$data);
    if($format==='pdf') export_pdf('sections.pdf','Sections',$headers,$data);
    export_csv('sections.csv',$headers,$data);
}
