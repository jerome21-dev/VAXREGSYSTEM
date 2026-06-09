<?php
session_start();
header('Content-Type: application/json');
include '../CONNECTION/db.php';

try {
    $stmt = $pdo->query("SELECT vac_id as id, vaccine_name AS 'Vaccine Name', vac_lot AS 'Lot No.', vac_quantity AS 'Quantity', vac_unit AS 'Unit', vac_doses AS 'Doses per vial', expiry_date AS 'Expiry Date', vac_status AS 'Status' FROM vaccine ORDER BY vaccine_name, vac_lot");
    $vaccines = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($vaccines);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>

