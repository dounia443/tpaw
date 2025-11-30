<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config.php';

try {
    $sql = "SELECT s.id, s.first_name, s.last_name, s.email,
                   COALESCE(a.S1,0) AS S1, COALESCE(a.S2,0) AS S2, COALESCE(a.S3,0) AS S3,
                   COALESCE(a.S4,0) AS S4, COALESCE(a.S5,0) AS S5, COALESCE(a.S6,0) AS S6,
                   COALESCE(a.P1,0) AS P1, COALESCE(a.P2,0) AS P2, COALESCE(a.P3,0) AS P3,
                   COALESCE(a.P4,0) AS P4, COALESCE(a.P5,0) AS P5, COALESCE(a.P6,0) AS P6
            FROM students s
            LEFT JOIN attendance_sessions a ON a.student_id = s.id
            ORDER BY s.id ASC";
    $stmt = $db->query($sql);
    $rows = $stmt->fetchAll();

    $result = array_map(function($r) {
        // compute AP present total (attendance)
        $ap = (int)$r['S1'] + (int)$r['S2'] + (int)$r['S3'] + (int)$r['S4'] + (int)$r['S5'] + (int)$r['S6'];
        $absent = 6 - $ap;
        // compute PA participation total
        $pa = (int)$r['P1'] + (int)$r['P2'] + (int)$r['P3'] + (int)$r['P4'] + (int)$r['P5'] + (int)$r['P6'];

        $r['AP_total'] = $ap;
        $r['Absent_total'] = $absent;
        $r['PA_total'] = $pa;

        // cast session & participation values to int
        for ($i = 1; $i <= 6; $i++) {
            $r["S{$i}"] = (int)$r["S{$i}"];
            $r["P{$i}"] = (int)$r["P{$i}"];
        }
        return $r;
    }, $rows);

    echo json_encode(['success' => true, 'students' => $result]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
}


