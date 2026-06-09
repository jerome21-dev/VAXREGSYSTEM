<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0');
error_reporting(E_ALL);

include '../CONNECTION/db.php';
require_once '../CONNECTION/log_helper.php';


try {
    $data = $_POST;

    $required = ['emp_id', 'lname', 'fname', 'birthday', 'address', 'position', 'emp_type', 'office_unit', 'emp_status'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || trim((string)$data[$field]) === '') {
            throw new Exception(ucfirst(str_replace('_', ' ', $field)) . ' is required.');
        }
    }

    // Optional
    $contact_no = isset($data['contact_no']) ? trim((string)$data['contact_no']) : '';
    $email = isset($data['email']) ? trim((string)$data['email']) : '';
    $mname = isset($data['mname']) ? trim((string)$data['mname']) : '';
    $ename = isset($data['ename']) ? trim((string)$data['ename']) : '';

    $stmt = $pdo->prepare(
        "INSERT INTO employee (emp_id, lname, fname, mname, ename, birthday, address, contact_no, email, position, emp_type, office_unit, emp_status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        trim((string)$data['emp_id']),
        trim((string)$data['lname']),
        trim((string)$data['fname']),
        $mname !== '' ? $mname : null,
        $ename !== '' ? $ename : null,
        $data['birthday'],
        trim((string)$data['address']),
        $contact_no !== '' ? $contact_no : '',
        $email !== '' ? $email : '',
        trim((string)$data['position']),
        trim((string)$data['emp_type']),
        trim((string)$data['office_unit']),
        trim((string)$data['emp_status']),
    ]);

    log_transaction($pdo, 'Employee added (manual): ' . (string)$data['emp_id']);

    echo json_encode(['success' => true, 'message' => 'Employee added successfully.', 'emp_id' => $data['emp_id']]);

} catch (PDOException $e) {
    // Duplicate emp_id
    if ((string)$e->getCode() === '23000') {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Employee ID already exists.']);
        exit;
    }

    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

