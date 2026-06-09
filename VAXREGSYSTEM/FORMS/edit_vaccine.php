<?php
session_start();
header('Content-Type: application/json');
include '../CONNECTION/db.php';
require_once '../CONNECTION/log_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid method']);
    exit;
}

try {
    $id = (int)($_POST['id'] ?? 0);
    $vaccine_name = $_POST['vaccine_name'] ?? '';
    $vac_lot = $_POST['vac_lot'] ?? '';
    $vac_quantity = (int)($_POST['vac_quantity'] ?? 0);
    $vac_unit = $_POST['vac_unit'] ?? '';
    $vac_doses = (int)($_POST['vac_doses'] ?? 0);
    $expiry_date = $_POST['expiry_date'] ?? '';
    $vac_status = $_POST['vac_status'] ?? 'Active';

    if ($id <= 0 || empty($vaccine_name) || empty($vac_lot)) {
        echo json_encode(['success' => false, 'message' => 'Invalid ID or required fields']);
        exit;
    }

    $stmt = $pdo->prepare("UPDATE vaccine SET vaccine_name = ?, vac_lot = ?, vac_quantity = ?, vac_unit = ?, vac_doses = ?, expiry_date = ?, vac_status = ? WHERE vac_id = ?"); 
    $stmt->execute([$vaccine_name, $vac_lot, $vac_quantity, $vac_unit, $vac_doses, $expiry_date, $vac_status, $id]);

    if ($stmt->rowCount() === 0) {
        echo json_encode(['success' => false, 'message' => 'No vaccine found with that ID']);
        exit;
    }

    log_transaction($pdo, 'Vaccine updated: vac_id=' . (string)$id);

    echo json_encode(['success' => true, 'message' => 'Vaccine updated successfully']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'DB Error: ' . $e->getMessage()]);
}
?>



