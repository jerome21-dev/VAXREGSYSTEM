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
$vaccine_name = $_POST['vaccine_name'] ?? '';
    $vac_lot = $_POST['vac_lot'] ?? '';
    $vac_quantity = (int)($_POST['vac_quantity'] ?? 0);
    $vac_unit = $_POST['vac_unit'] ?? '';
    $vac_doses = (int)($_POST['vac_doses'] ?? 0);
    $expiry_date = $_POST['expiry_date'] ?? '';
    $vac_status = $_POST['vac_status'] ?? 'Active';

    if (empty($vaccine_name) || empty($vac_lot)) {
        echo json_encode(['success' => false, 'message' => 'Vaccine name and lot no. required']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO vaccine (vaccine_name, vac_lot, vac_quantity, vac_unit, vac_doses, expiry_date, vac_status) VALUES (?, ?, ?, ?, ?, ?, ?)"); 
$stmt->execute([$vaccine_name, $vac_lot, $vac_quantity, $vac_unit, $vac_doses, $expiry_date, $vac_status]);

    log_transaction($pdo, 'Vaccine added: ' . (string)$vaccine_name . ' (lot ' . (string)$vac_lot . ')');

    echo json_encode(['success' => true, 'message' => 'Vaccine added successfully']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'DB Error: ' . $e->getMessage()]);
}
?>


