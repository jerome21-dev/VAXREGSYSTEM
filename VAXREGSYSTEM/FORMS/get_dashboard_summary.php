<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
include '../CONNECTION/db.php';

try {
    // Total employees
    $stmtEmp = $pdo->query("SELECT COUNT(DISTINCT emp_id) AS total_employees FROM employee WHERE emp_status='Active'");
    $empRow = $stmtEmp->fetch(PDO::FETCH_ASSOC);

    // Total vaccines (active)
    $stmtVac = $pdo->query("SELECT COUNT(*) AS total_vaccines FROM vaccine WHERE vac_status = 'Active'");
    $vacRow = $stmtVac->fetch(PDO::FETCH_ASSOC);

    // Vaccinated + deferred records (all-time)
    $stmtAgg = $pdo->query(
        "
        SELECT
            SUM(CASE WHEN v.vax_status = 'Vaccinated' THEN 1 ELSE 0 END) AS total_vaccinated_records,
            SUM(CASE WHEN v.vax_status = 'Deferred' THEN 1 ELSE 0 END) AS total_deferred_records
        FROM vaccination v
        "
    );
    $aggRow = $stmtAgg->fetch(PDO::FETCH_ASSOC);

    $totalEmployees = (int)($empRow['total_employees'] ?? 0);
    $totalVaccines = (int)($vacRow['total_vaccines'] ?? 0);
    $totalVaccinated = (int)($aggRow['total_vaccinated_records'] ?? 0);
    $totalDeferred = (int)($aggRow['total_deferred_records'] ?? 0);

    echo json_encode([
        'success' => true,
        'summary' => [
            'total_employees' => $totalEmployees,
            'total_vaccines' => $totalVaccines,
            'total_vaccinated_records' => $totalVaccinated,
            'total_deferred_records' => $totalDeferred
        ]
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

