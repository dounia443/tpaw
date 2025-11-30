<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success'=>false,'error'=>'POST required']);
    exit;
}

// Accept JSON input
$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    // also accept form-encoded fallback
    $data = $_POST;
}

$id = isset($data['id']) ? trim($data['id']) : '';
$first_name = isset($data['first_name']) ? trim($data['first_name']) : '';
$last_name = isset($data['last_name']) ? trim($data['last_name']) : '';
$email = isset($data['email']) ? trim($data['email']) : '';

// validation: id numeric only
if ($id === '' || !ctype_digit($id)) {
    http_response_code(400);
    echo json_encode(['success'=>false,'error'=>'Student ID is required and must be numeric only.']);
    exit;
}
if ($first_name === '' || !preg_match('/^[A-Za-z\\-\\s]+$/', $first_name)) {
    http_response_code(400);
    echo json_encode(['success'=>false,'error'=>'First name required and must contain letters only.']);
    exit;
}
if ($last_name === '' || !preg_match('/^[A-Za-z\\-\\s]+$/', $last_name)) {
    http_response_code(400);
    echo json_encode(['success'=>false,'error'=>'Last name required and must contain letters only.']);
    exit;
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success'=>false,'error'=>'Valid email required.']);
    exit;
}

try {
    // check duplicate
    $stmt = $db->prepare("SELECT COUNT(*) FROM students WHERE id = ?");
    $stmt->execute([(int)$id]);
    if ($stmt->fetchColumn() > 0) {
        http_response_code(409);
        echo json_encode(['success'=>false,'error'=>'Student ID already exists.']);
        exit;
    }

    // insert student
    $insert = $db->prepare("INSERT INTO students (id, first_name, last_name, email) VALUES (?, ?, ?, ?)");
    $insert->execute([(int)$id, $first_name, $last_name, $email]);

    // init attendance_sessions row including P1..P6
    $init = $db->prepare("INSERT INTO attendance_sessions (student_id, S1,S2,S3,S4,S5,S6, P1,P2,P3,P4,P5,P6) VALUES (?,0,0,0,0,0,0, 0,0,0,0,0,0)");
    $init->execute([(int)$id]);

    echo json_encode(['success'=>true,'message'=>'Student added.']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
}
