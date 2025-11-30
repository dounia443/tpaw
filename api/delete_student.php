<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config.php';

$input = json_decode(file_get_contents('php://input'), true);
$id = isset($input['id']) ? trim($input['id']) : '';
if ($id === '' || !ctype_digit($id)) {
    http_response_code(400);
    echo json_encode(['success'=>false,'error'=>'Invalid id']); exit;
}

try {
    $stmt = $db->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([(int)$id]);
    echo json_encode(['success'=>true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
}
