<?php
require_once __DIR__ . '/../src/auth.php';
$canManage = hasPermission('manage_prerequisites');
$action = $_GET['action'] ?? 'list';

if($action==='list'){
    $stmt=$pdo->query('SELECT cp.*, c.course_code AS course_code, p.course_code AS prereq_code FROM tblcourse_prerequisites cp JOIN tblcourses c ON cp.course_id=c.course_id JOIN tblcourses p ON cp.prereq_course_id=p.course_id ORDER BY cp.course_id');
    $rows=$stmt->fetchAll(); include __DIR__ . '/../src/header.php'; 
    
    echo '<div class="action-bar">';
    echo '<div class="section-title"><h2><i class="fas fa-link"></i> Prerequisites</h2></div>';
    echo '<div class="action-group">';
    if ($canManage) echo '<a class="btn primary" href="prerequisites.php?action=add"><i class="fas fa-plus"></i> Add Prerequisite</a>';
    if (hasPermission('export_data')) {
        echo '<div class="action-group">';
        echo '<a class="btn" href="prerequisites.php?action=export&format=csv"><i class="fas fa-download"></i> CSV</a>';
        echo '<a class="btn" href="prerequisites.php?action=export&format=excel"><i class="fas fa-chart-bar"></i> Excel</a>';
        echo '<a class="btn" href="prerequisites.php?action=export&format=pdf"><i class="fas fa-file-pdf"></i> PDF</a>';
        echo '</div>';
    }
    echo '</div>';
    echo '</div>';
    echo '<div class="table-wrapper"><table class="interactive"><thead><tr><th>Course</th><th>Prerequisite</th><th style="width:120px">Actions</th></tr></thead><tbody>';
    foreach($rows as $r) {
        echo '<tr><td>'.h($r['course_code']).'</td><td>'.h($r['prereq_code']).'</td><td class="actions">';
        if ($canManage) {
            echo '<a class="btn danger" href="#" onclick="confirmDelete(\'prerequisites.php?action=delete&course_id='.h($r['course_id']).'&prereq_course_id='.h($r['prereq_course_id']).'&csrf_token='.h(generateCSRFToken()).'\')">Delete</a>';
        } else { echo '<span class="view-only">View only</span>'; }
        echo '</td></tr>';
    }
    echo '</tbody></table></div>'; include __DIR__ . '/../src/footer.php'; echo "<script>if(typeof initPage==='function'){ initPage('prerequisites'); }</script>"; exit;
}

if($action==='add'){
    requirePermission('manage_prerequisites');
    $courses=$pdo->query('SELECT * FROM tblcourses ORDER BY course_code')->fetchAll();
    if($_SERVER['REQUEST_METHOD']==='POST'){
        requireCSRF();
        $course_id=$_POST['course_id']; $prereq_course_id=$_POST['prereq_course_id'];
        $pdo->prepare('INSERT INTO tblcourse_prerequisites (course_id,prereq_course_id) VALUES (:c,:p)')->execute([':c'=>$course_id,':p'=>$prereq_course_id]); 
        logAudit($_SESSION['user_id'], 'create', 'tblcourse_prerequisites', null, "Added prerequisite: course $course_id requires $prereq_course_id");
        header('Location: prerequisites.php'); exit;
    }
    include __DIR__ . '/../src/header.php';
    echo '<h2>Add Prerequisite</h2>';
    echo '<form method="post">'.csrfField();
    echo '<div class="form-row"><label>Course</label><select name="course_id">'; foreach($courses as $c) echo '<option value="'.h($c['course_id']).'">'.h($c['course_code']).' - '.h($c['course_title']).'</option>'; echo '</select></div>';
    echo '<div class="form-row"><label>Prerequisite</label><select name="prereq_course_id">'; foreach($courses as $c) echo '<option value="'.h($c['course_id']).'">'.h($c['course_code']).' - '.h($c['course_title']).'</option>'; echo '</select></div>';
    echo '<div style="margin-top:8px"><button class="btn" type="submit">Save</button> <a class="btn secondary" href="prerequisites.php">Cancel</a></div>';
    echo '</form>'; include __DIR__ . '/../src/footer.php'; exit;
}

if($action==='delete'){
    requirePermission('manage_prerequisites');
    if (!validateCSRFToken($_GET['csrf_token'] ?? null)) die('Invalid CSRF token');
    $pdo->prepare('DELETE FROM tblcourse_prerequisites WHERE course_id=:c AND prereq_course_id=:p')->execute([':c'=>$_GET['course_id'],':p'=>$_GET['prereq_course_id']]); 
    logAudit($_SESSION['user_id'], 'delete', 'tblcourse_prerequisites', null, "Deleted prerequisite: course {$_GET['course_id']} no longer requires {$_GET['prereq_course_id']}");
    header('Location: prerequisites.php'); exit;
}

if($action==='export'){
    requirePermission('export_data');
    require_once __DIR__ . '/../src/exporter.php';
    $format = $_GET['format'] ?? 'csv';
    $stmt=$pdo->query('SELECT cp.*, c.course_code AS course_code, p.course_code AS prereq_code FROM tblcourse_prerequisites cp JOIN tblcourses c ON cp.course_id=c.course_id JOIN tblcourses p ON cp.prereq_course_id=p.course_id ORDER BY cp.course_id'); $rows=$stmt->fetchAll();
    $headers = ['course_id','course_code','prereq_course_id','prereq_code']; $data = [];
    foreach($rows as $r) $data[] = [$r['course_id'],$r['course_code'],$r['prereq_course_id'],$r['prereq_code']];
    if($format==='excel') export_excel_csv('prerequisites.xls',$headers,$data);
    if($format==='pdf') export_pdf('prerequisites.pdf','Prerequisites',$headers,$data);
    export_csv('prerequisites.csv',$headers,$data);
}
