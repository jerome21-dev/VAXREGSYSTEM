<?php
session_start();
header('Content-Type: application/json');
include '../CONNECTION/db.php';

try {
    $emp_id = $_POST['emp_id'] ?? '';
    $lname = $_POST['lname'] ?? '';

    if (empty($emp_id) || empty($lname)) {
        throw new Exception('Employee ID and Last Name are required.');
    }

    $stmt = $pdo->prepare("SELECT emp_id, lname, fname, mname, ename, birthday, address, contact_no, email, position, emp_type, office_unit, emp_status 
                          FROM employee WHERE emp_id = ? AND UPPER(lname) = UPPER(?) LIMIT 1");
    $stmt->execute([$emp_id, $lname]);
    $employee = $stmt->fetch();

    if (!$employee) {
        throw new Exception('No matching employee found. Please check Employee ID and Last Name.');
    }

    // Format birthday for input
    if ($employee['birthday']) {
        $employee['birthday'] = date('Y-m-d', strtotime($employee['birthday']));
    }

    echo json_encode(['success' => true, 'employee' => $employee]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>

