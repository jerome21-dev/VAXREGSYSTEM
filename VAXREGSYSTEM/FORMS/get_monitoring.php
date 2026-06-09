<?php
session_start();
header('Content-Type: application/json');
include '../CONNECTION/db.php';

try {
    $stmt = $pdo->query("
        SELECT 
            v.vax_id AS no,
            CONCAT(e.lname, ', ', e.fname, ' ', COALESCE(e.mname, ''), ' ', COALESCE(e.ename, '')) AS employee_name,
            vax.vaccine_name,
            v.vax_date AS vaccination_date,
            v.vax_status AS status
        FROM vaccination v 
        JOIN employee e ON v.emp_id = e.emp_id 
        JOIN vaccine vax ON v.vac_id = vax.vac_id 
        ORDER BY v.vax_date DESC, e.lname, e.fname
    ");
    $monitoringData = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($monitoringData);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database query failed: ' . $e->getMessage()]);
}
?>

