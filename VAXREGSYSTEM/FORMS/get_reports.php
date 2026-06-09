<?php
session_start();
header('Content-Type: application/json');
include '../CONNECTION/db.php';

try {
    $mode = $_GET['mode'] ?? '';
    
    if ($mode === 'employee_vaccs') {
        // Get all vaccinations for specific employee
        $emp_id = $_GET['emp_id'] ?? '';
        if (empty($emp_id)) {
            throw new Exception('emp_id required');
        }
        $stmt = $pdo->prepare("
            SELECT 
                v.vax_date AS date,
                vax.vaccine_name,
                v.vax_status AS status,
                v.remarks
            FROM vaccination v 
            JOIN vaccine vax ON v.vac_id = vax.vac_id 
            WHERE v.emp_id = ?
            ORDER BY v.vax_date DESC
        ");
        $stmt->execute([$emp_id]);
        $vaccs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($vaccs);
        exit;
    }
    
    if ($mode === 'vaccines') {
        $stmt = $pdo->query("SELECT DISTINCT vaccine_name FROM vaccine WHERE vac_status = 'Active' ORDER BY vaccine_name");
        $vaccines = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo json_encode($vaccines);
        exit;
    }
    
    // Default: ALL employees LEFT JOIN vaccinations (for filter/date/vaccine/search)
    $from_date = $_GET['from_date'] ?? '';
    $to_date = $_GET['to_date'] ?? '';
    $vaccine_filter = $_GET['vaccine_filter'] ?? '';
    $status_filter = $_GET['status_filter'] ?? 'all';
    $search = trim($_GET['search'] ?? '');
    
    $vax_conditions = [];
    $vax_params = [];
    
    if (!empty($from_date)) {
        $vax_conditions[] = "v.vax_date >= ?";
        $vax_params[] = $from_date;
    }
    if (!empty($to_date)) {
        $vax_conditions[] = "v.vax_date <= ?";
        $vax_params[] = $to_date;
    }
    if (!empty($vaccine_filter)) {
        $vax_conditions[] = "vax.vaccine_name = ?";
        $vax_params[] = $vaccine_filter;
    }
    
    $vax_where = !empty($vax_conditions) ? 'WHERE ' . implode(' AND ', $vax_conditions) : '';
    
    $having_clause = '';
    if ($status_filter === 'vaccinated') {
        $having_clause = "HAVING vaccinated_count > 0";
    } elseif ($status_filter === 'deferred') {
        $having_clause = "HAVING deferred_count > 0";
    }
    
    // Main query with search
    $search_conditions = [];
    $search_params = [];
    if (!empty($search)) {
        $like = '%' . $search . '%';
        $search_conditions[] = "(e.emp_id LIKE ? OR 
                                CONCAT(e.lname, ', ', e.fname, ' ', COALESCE(e.mname, ''), ' ', COALESCE(e.ename, '')) LIKE ? OR 
                                e.position LIKE ? OR 
                                e.office_unit LIKE ? OR
                                CONCAT(e.lname, e.fname) LIKE ?)";
        $search_param = $like;
        $search_params = [$search_param, $search_param, $search_param, $search_param, $search_param];
    }
    
    $search_where = !empty($search_conditions) ? 'WHERE ' . implode(' AND ', $search_conditions) : '';
    $all_params = array_merge($search_params, $vax_params);
    
    $sql = "
        SELECT 
            e.emp_id AS 'ID No.',
            CONCAT(e.lname, ', ', e.fname, ' ', COALESCE(e.mname, ''), ' ', COALESCE(e.ename, '')) AS Name,
            e.position AS Position,
            e.emp_type AS 'Employment Type',
            e.office_unit AS Office,
            SUM(CASE WHEN v.vax_status = 'Vaccinated' THEN 1 ELSE 0 END) AS vaccinated_count,
            SUM(CASE WHEN v.vax_status = 'Deferred' THEN 1 ELSE 0 END) AS deferred_count
        FROM employee e 
        {$search_where}
        LEFT JOIN vaccination v ON e.emp_id = v.emp_id 
            {$vax_where}
        LEFT JOIN vaccine vax ON v.vac_id = vax.vac_id
        WHERE 1=1
        GROUP BY e.emp_id, e.lname, e.fname, e.mname, e.ename, e.position, e.emp_type, e.office_unit
        {$having_clause}
        ORDER BY e.lname, e.fname
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($all_params);
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Summary stats
    $stats_sql = "
        SELECT 
            COUNT(DISTINCT e.emp_id) as total_employees,
            SUM(CASE WHEN v.vax_status = 'Vaccinated' THEN 1 ELSE 0 END) as total_vaccinated_records,
            SUM(CASE WHEN v.vax_status = 'Deferred' THEN 1 ELSE 0 END) as total_deferred_records,
            COUNT(v.vax_id) as grand_total_records
        FROM employee e 
        {$search_where}
        LEFT JOIN vaccination v ON e.emp_id = v.emp_id 
            {$vax_where}
        LEFT JOIN vaccine vax ON v.vac_id = vax.vac_id
    ";
    
    $stats_stmt = $pdo->prepare($stats_sql);
    $stats_stmt->execute($all_params);
    $summary_row = $stats_stmt->fetch(PDO::FETCH_ASSOC);
    
    $summary = [
        'total_employees' => $summary_row['total_employees'] ?? 0,
        'total_vaccinated_records' => $summary_row['total_vaccinated_records'] ?? 0,
        'total_deferred_records' => $summary_row['total_deferred_records'] ?? 0,
        'grand_total_records' => $summary_row['grand_total_records'] ?? 0
    ];
    
    echo json_encode([
        'employees' => $employees,
        'summary' => $summary
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>

