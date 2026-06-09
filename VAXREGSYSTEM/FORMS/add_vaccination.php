<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
// Prevent accidental output from breaking JSON responses
ini_set('display_errors', '0');
error_reporting(E_ALL);
include '../CONNECTION/db.php';
require_once '../CONNECTION/log_helper.php';

try {
    $emp_id = $_POST['emp_id'] ?? '';
    $vac_id = $_POST['vac_id'] ?? '';
    $vax_date = $_POST['vax_date'] ?? '';
    $vax_status = $_POST['vax_status'] ?? 'Pending';

    if (empty($emp_id) || empty($vac_id) || empty($vax_date)) {
        throw new Exception('Employee ID, Vaccine ID, and Date are required.');
    }

    // Validate employee exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM employee WHERE emp_id = ?");
    $stmt->execute([$emp_id]);
    if ($stmt->fetchColumn() == 0) {
        throw new Exception('Employee ID not found.');
    }

    // Validate vaccine exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM vaccine WHERE vac_id = ?");
    $stmt->execute([$vac_id]);
    if ($stmt->fetchColumn() == 0) {
        throw new Exception('Vaccine ID not found.');
    }

    // Check for duplication (same emp + vac + date)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM vaccination WHERE emp_id = ? AND vac_id = ? AND vax_date = ?");
    $stmt->execute([$emp_id, $vac_id, $vax_date]);
    if ($stmt->fetchColumn() > 0) {
        throw new Exception('This employee is already registered for this vaccine on the same date.');
    }

// Insert new record
$stmt = $pdo->prepare("INSERT INTO vaccination (emp_id, vac_id, vax_date, vax_status) VALUES (?, ?, ?, ?)");
$stmt->execute([$emp_id, $vac_id, $vax_date, $vax_status]);

    log_transaction($pdo, 'Vaccination registered: emp_id=' . (string)$emp_id . ', vac_id=' . (string)$vac_id . ', date=' . (string)$vax_date);

    echo json_encode(['success' => true, 'message' => 'Vaccination record registered successfully as Pending.']);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage(),
    ]);
}
?>



