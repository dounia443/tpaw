<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config.php';

try {
    $sql = "SELECT s.id, s.first_name, s.last_name,
                   COALESCE(a.S1,0) AS S1, COALESCE(a.S2,0) AS S2, COALESCE(a.S3,0) AS S3,
                   COALESCE(a.S4,0) AS S4, COALESCE(a.S5,0) AS S5, COALESCE(a.S6,0) AS S6
            FROM students s
            LEFT JOIN attendance_sessions a ON a.student_id = s.id
            ORDER BY s.id ASC";
    $stmt = $db->query($sql);
    $rows = $stmt->fetchAll();

    $report = [];
    $tot_present = 0;
    $tot_absent = 0;
    foreach ($rows as $r) {
        $present = (int)$r['S1'] + (int)$r['S2'] + (int)$r['S3'] + (int)$r['S4'] + (int)$r['S5'] + (int)$r['S6'];
        $absent = 6 - $present;
        $report[] = ['id'=>$r['id'], 'name'=>$r['first_name'].' '.$r['last_name'], 'present'=>$present, 'absent'=>$absent];
        $tot_present += $present;
        $tot_absent += $absent;
    }

    echo json_encode(['success'=>true,'report'=>$report,'tot_present'=>$tot_present,'tot_absent'=>$tot_absent]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
}
