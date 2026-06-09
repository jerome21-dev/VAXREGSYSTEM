<?php
session_start();
header('Content-Type: application/json');
include '../CONNECTION/db.php';
require_once '../CONNECTION/log_helper.php';

$data = $_POST;

$required = ['emp_id', 'lname', 'fname', 'birthday', 'address', 'contact_no', 'email', 'position', 'emp_type', 'office_unit', 'emp_status'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        echo json_encode(['success' => false, 'message' => ucfirst($field) . ' is required.']);
        exit;
    }
}

try {
    $stmt = $pdo->prepare("INSERT INTO employee (emp_id, lname, fname, mname, ename, birthday, address, contact_no, email, position, emp_type, office_unit, emp_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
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
        $data['emp_status']
    ]);

    // Audit log
    log_transaction($pdo, 'Employee added: ' . (string)$data['emp_id']);

    echo json_encode(['success' => true, 'message' => 'Employee added successfully.']);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo json_encode(['success' => false, 'message' => 'Employee ID already exists.']);
    } else {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>



