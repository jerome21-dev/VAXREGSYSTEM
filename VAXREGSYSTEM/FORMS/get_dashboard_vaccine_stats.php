<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
include '../CONNECTION/db.php';

try {
    // Count vaccinated/deferred records per vaccine (active vaccines)
    $stmt = $pdo->query(
        "
        SELECT 
            vax.vaccine_name AS vaccine_name,
            SUM(CASE WHEN v.vax_status = 'Vaccinated' THEN 1 ELSE 0 END) AS vaccinated_count,
            SUM(CASE WHEN v.vax_status = 'Deferred' THEN 1 ELSE 0 END) AS deferred_count,
            COUNT(v.vax_id) AS total_records
        FROM vaccine vax
        LEFT JOIN vaccination v ON v.vac_id = vax.vac_id
            AND (v.vax_status = 'Vaccinated' OR v.vax_status = 'Deferred')
        WHERE vax.vac_status = 'Active'
        GROUP BY vax.vaccine_name
        ORDER BY vax.vaccine_name
        "
    );

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // For compliance rate per vaccine: vaccinated / (vaccinated + deferred)
    $data = array_map(function($r) {
        $vaccinated = (int)($r['vaccinated_count'] ?? 0);
        $deferred = (int)($r['deferred_count'] ?? 0);
        $den = $vaccinated + $deferred;
        $compliance = $den > 0 ? round(($vaccinated / $den) * 100, 2) : 0;
        return [
            'vaccine_name' => $r['vaccine_name'] ?? '',
            'vaccinated_count' => $vaccinated,
            'deferred_count' => $deferred,
            'compliance_rate' => $compliance
        ];
    }, $rows);

    echo json_encode(['success' => true, 'vaccines' => $data]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

