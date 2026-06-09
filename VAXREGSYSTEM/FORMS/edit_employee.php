<?php
session_start();
header('Content-Type: application/json');
include '../CONNECTION/db.php';
require_once '../CONNECTION/log_helper.php';

$data = $_POST;

if (empty($data['original_emp_id'])) {
    echo json_encode(['success' => false, 'message' => 'Original Employee ID is required.']);
    exit;
}

// Required fields for employee update (self-registration allows optional email/contact)
$required = ['emp_id', 'lname', 'fname', 'birthday', 'address', 'position', 'emp_type', 'office_unit', 'emp_status'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        echo json_encode(['success' => false, 'message' => ucfirst($field) . ' is required.']);
        exit;
    }
}

// Normalize optional fields: keep them blank when empty (so they are stored as "" in DB)
$data['contact_no'] = isset($data['contact_no']) ? trim((string)$data['contact_no']) : '';
$data['email'] = isset($data['email']) ? trim((string)$data['email']) : '';

try {
    $stmt = $pdo->prepare(
        "UPDATE employee SET
            emp_id = ?,
            lname = ?,
            fname = ?,
            mname = ?,
            ename = ?,
            birthday = ?,
            address = ?,
            contact_no = ?,
            email = ?,
            position = ?,
            emp_type = ?,
            office_unit = ?,
            emp_status = ?
        WHERE emp_id = ?"
    );

    $stmt->execute([
        $data['emp_id'],
        $data['lname'],
        $data['fname'],
        $data['mname'] ?? null,
        $data['ename'] ?? null,
        $data['birthday'],
        $data['address'],
        $data['contact_no'],
        $data['email'],
        $data['position'],
        $data['emp_type'],
        $data['office_unit'],
        $data['emp_status'],
        $data['original_emp_id']
    ]);

    log_transaction($pdo, 'Employee updated: ' . (string)($data['original_emp_id'] ?? ''));

    echo json_encode(['success' => true, 'message' => 'Employee updated successfully.']);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo json_encode(['success' => false, 'message' => 'Employee ID already exists.']);
    } else {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>



