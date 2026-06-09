<?php
session_start();
header('Content-Type: application/json');
include '../CONNECTION/db.php';

if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'No file uploaded or upload error.']);
    exit;
}

$file = $_FILES['excel_file']['tmp_name'];
$handle = fopen($file, 'r');
if (!$handle) {
    echo json_encode(['success' => false, 'message' => 'Could not open file.']);
    exit;
}

$headers = fgetcsv($handle, 0, ',');
if (!$headers) {
    echo json_encode(['success' => false, 'message' => 'Empty or invalid CSV file.']);
    exit;
}

$headers = array_map(function($h) { return trim(strtolower($h)); }, $headers);
$expected_keys = ['emp_id', 'lname', 'fname', 'mname', 'ename', 'birthday', 'address', 'contact_no', 'email', 'position', 'office_unit', 'emp_type', 'emp_status'];

$header_map = array_flip($headers);
$missing = array_diff($expected_keys, array_keys($header_map));
if ($missing) {
    echo json_encode(['success' => false, 'message' => 'Missing required headers: ' . implode(', ', $missing)]);
    exit;
}

$inserted = 0;
$failed = 0;

$stmt = $pdo->prepare("INSERT INTO employee (emp_id, lname, fname, mname, ename, birthday, address, contact_no, email, position, office_unit, emp_type, emp_status) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE lname=VALUES(lname), fname=VALUES(fname), mname=VALUES(mname), ename=VALUES(ename), 
birthday=VALUES(birthday), address=VALUES(address), contact_no=VALUES(contact_no), email=VALUES(email), position=VALUES(position), office_unit=VALUES(office_unit), emp_status=VALUES(emp_status)");

function parseBirthday($birthday_str) {
    $formats = ['Y-m-d', 'm/d/Y', 'm-d-Y', 'Y.m.d', 'F j, Y', 'n/j/Y'];
    foreach ($formats as $format) {
        $date = DateTime::createFromFormat($format, $birthday_str);
        if ($date && $date->format($format) === $birthday_str) {
            return $date->format('Y-m-d');
        }
    }
    return null;
}

$skipped = 0;
$invalid_email = 0;
$invalid_date = 0;
$db_errors = 0;

while (($row = fgetcsv($handle, 0, ',')) !== false) {
    if (empty($row)) continue;
    
    $data = [];
    foreach ($expected_keys as $key) {
        $data[$key] = isset($header_map[$key]) ? trim($row[$header_map[$key]] ?? '') : '';
    }
    
    if (empty($data['emp_id']) || empty(trim($data['lname'])) || empty(trim($data['fname']))) {
        $skipped++;
        continue;
    }
    
    
    $birthday = parseBirthday($data['birthday']);
    if (empty($data['birthday']) || !$birthday) {
        $invalid_date++;
        continue;
    }
    
    try {
        $stmt->execute([
            $data['emp_id'],
            trim($data['lname']),
            trim($data['fname']),
            trim($data['mname']) ?: null,
            trim($data['ename']) ?: null,
            $birthday,
            trim($data['address']),
            trim($data['contact_no']) ?: null,
            trim($data['email']) ?: null,
            trim($data['position']),
            trim($data['office_unit']) ?: null,
            trim($data['emp_type']),
            $data['emp_status'] ?: 'Active'
        ]);
        $inserted++;
    } catch (PDOException $e) {
        error_log("Import DB error for emp_id {$data['emp_id']}: " . $e->getMessage());
        $db_errors++;
    }
}

fclose($handle);
echo json_encode([
    'success' => true, 
    'inserted' => $inserted, 
    'skipped' => $skipped, 
    'invalid_email' => $invalid_email,
    'invalid_date' => $invalid_date,
    'db_errors' => $db_errors,
    'message' => "Imported $inserted, skipped $skipped (invalid $invalid_email email/$invalid_date dates), DB errors $db_errors"
]);
?>

