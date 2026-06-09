<?php
session_start();
header('Content-Type: application/json');
include '../CONNECTION/db.php';
require_once '../CONNECTION/log_helper.php';

$vax_id = $_POST['vax_id'] ?? '';
$status = $_POST['status'] ?? '';
$remarks = $_POST['remarks'] ?? '';

if (empty($vax_id) || !in_array($status, ['Deferred', 'Vaccinated', 'Pending'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE vaccination SET vax_status = ?, remarks = ? WHERE vax_id = ?");
    $stmt->execute([$status, $remarks, $vax_id]);
    
    if ($stmt->rowCount() === 0) {
        echo json_encode(['success' => false, 'message' => 'Record not found']);
    } else {
        log_transaction($pdo, 'Vaccination status updated: vax_id=' . (string)$vax_id . ' -> ' . (string)$status);
        echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Update failed: ' . $e->getMessage()]);
}
?>



