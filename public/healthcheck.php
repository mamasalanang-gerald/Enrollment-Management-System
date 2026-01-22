<?php
require __DIR__ . '/../src/auth.php';

// Require login to access healthcheck data
if (!isLoggedIn()) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Simple read-only healthcheck: list expected tables and counts
$expected = ['tbldepartments','tblprograms','tblstudents','tblinstructors','tblrooms','tblterms','tblcourses','tblcourse_prerequisites','tblsections','tblenrollments'];

// Map table names to dashboard keys
$dashboardKeys = [
    'tbldepartments' => 'departments',
    'tblprograms' => 'programs',
    'tblstudents' => 'students',
    'tblinstructors' => 'instructors',
    'tblrooms' => 'rooms',
    'tblterms' => 'terms',
    'tblcourses' => 'courses',
    'tblcourse_prerequisites' => 'prerequisites',
    'tblsections' => 'sections',
    'tblenrollments' => 'enrollments'
];

header('Content-Type: application/json');
$out = [];
$counts = [];

foreach($expected as $t){
    try{
        $stmt = $pdo->query("SELECT COUNT(*) AS c FROM $t");
        $c = $stmt->fetchColumn();
        $out[$t] = ['ok'=>true,'rows'=> intval($c)];
        
        // Also add to simplified counts for dashboard
        if (isset($dashboardKeys[$t])) {
            $counts[$dashboardKeys[$t]] = intval($c);
        }
    } catch(Exception $e){
        $out[$t] = ['ok'=>false,'error'=>$e->getMessage()];
    }
}

// Add simplified counts object for backward compatibility
$out['counts'] = $counts;

echo json_encode($out, JSON_PRETTY_PRINT);
