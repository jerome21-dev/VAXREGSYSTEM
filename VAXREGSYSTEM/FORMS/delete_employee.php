<?php
session_start();
header('Content-Type: application/json');
include '../CONNECTION/db.php';
require_once '../CONNECTION/log_helper.php';

$input = json_decode(file_get_contents('php://input'), true);
$emp_id = $input['emp_id'] ?? null;

if (empty($emp_id)) {
    echo json_encode(['success' => false, 'message' => 'Employee ID required.']);
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM employee WHERE emp_id = ?");
    $stmt->execute([$emp_id]);
    
    if ($stmt->rowCount() > 0) {
        log_transaction($pdo, 'Employee deleted: ' . (string)$emp_id);
        echo json_encode([
            'success' => true,
            'message' => 'Employee deleted successfully.'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Employee not found.']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>


