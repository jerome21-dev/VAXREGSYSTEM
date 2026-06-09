<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0');
error_reporting(E_ALL);

include '../CONNECTION/db.php';

try {
    // Simple per-session increment counter (avoids cross-user collision)
    if (!isset($_SESSION['temp_emp_counter'])) {
        $_SESSION['temp_emp_counter'] = 0;
    }

    $_SESSION['temp_emp_counter']++;
    $n = (int)$_SESSION['temp_emp_counter'];

    $empId = sprintf('TTGH-%04d', $n);

    echo json_encode([
        'success' => true,
        'emp_id' => $empId,
        'counter' => $n,
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to generate temp ID: ' . $e->getMessage()]);
}

