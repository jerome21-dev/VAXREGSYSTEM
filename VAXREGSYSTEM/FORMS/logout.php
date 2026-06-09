<?php
session_start();

require_once '../CONNECTION/db.php';
require_once '../CONNECTION/log_helper.php';

// Log before destroying the session (log_helper uses emp_id from session)
try {
    if (isset($_SESSION['user_id'])) {
        log_transaction($pdo, 'User logout');
    }
} catch (Throwable $e) {
    // swallow
}

session_destroy();
header('Location: login.php');
exit;

