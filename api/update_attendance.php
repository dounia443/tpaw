<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success'=>false,'error'=>'POST required']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    $data = $_POST;
}

$student_id = isset($data['student_id']) ? trim($data['student_id']) : '';
$field = isset($data['field']) ? trim($data['field']) : ''; // allowed: S1..S6 or P1..P6
$value = isset($data['value']) ? intval($data['value']) : 0;

if ($student_id === '' || !ctype_digit($student_id)) {
    http_response_code(400);
    echo json_encode(['success'=>false,'error'=>'student_id required and must be numeric.']);
    exit;
}

$allowed = [];
for ($i=1;$i<=6;$i++) { $allowed[] = "S{$i}"; $allowed[] = "P{$i}"; }

if (!in_array($field, $allowed)) {
    http_response_code(400);
    echo json_encode(['success'=>false,'error'=>'Invalid field. Use S1..S6 or P1..P6.']);
    exit;
}

if (!in_array($value, [0,1])) {
    http_response_code(400);
    echo json_encode(['success'=>false,'error'=>'value must be 0 or 1.']);
    exit;
}

try {
    // ensure attendance row exists
    $stmt = $db->prepare("SELECT COUNT(*) FROM attendance_sessions WHERE student_id = ?");
    $stmt->execute([(int)$student_id]);
    if ($stmt->fetchColumn() == 0) {
        $initSql = "INSERT INTO attendance_sessions (student_id, S1,S2,S3,S4,S5,S6, P1,P2,P3,P4,P5,P6) VALUES (?,0,0,0,0,0,0, 0,0,0,0,0,0)";
        $db->prepare($initSql)->execute([(int)$student_id]);
    }

    // safe update by checking allowed field then executing prepared statement
    $sql = "UPDATE attendance_sessions SET {$field} = ? WHERE student_id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$value, (int)$student_id]);

    echo json_encode(['success'=>true,'message'=>'Updated']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
}
