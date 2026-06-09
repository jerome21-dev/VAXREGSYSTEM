<?php
session_start();
header('Content-Type: application/json');
include '../CONNECTION/db.php';

try {
$stmt = $pdo->query("SELECT DISTINCT emp_id AS 'ID No.', lname, fname, mname, ename, 
CONCAT(lname, ', ', fname, ' ', COALESCE(mname, ''), ' ', COALESCE(ename, '')) AS Name, 
address AS Address, birthday AS Birthday, position AS Position, emp_type AS 'Employment Type',
 office_unit AS Office, contact_no AS Contact, email AS Email, emp_status AS Status FROM employee
  WHERE emp_status='Active' ORDER BY lname, fname");
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($employees);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>

