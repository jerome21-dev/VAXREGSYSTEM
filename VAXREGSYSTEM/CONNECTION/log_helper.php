<?php
// Centralized helper to write audit/system logs.
// Intentionally resilient: logging failures must NOT break main operations.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function log_transaction(PDO $pdo, string $activity, ?int $acc_no = null): void
{
    // activity: short description of what happened
    // acc_no: account.acc_no of the logged-in user
    if ($activity === '') {
        $activity = 'Activity';
    }

    // Derive acc_no from current session if not provided
    if ($acc_no === null) {
        // Most of your app stores $_SESSION['user_id'] as emp_id.
        // We map emp_id -> account.acc_no.
        $empId = $_SESSION['user_id'] ?? null;
        if (!empty($empId)) {
            try {
                $stmt = $pdo->prepare('SELECT acc_no FROM account WHERE emp_id = ? LIMIT 1');
                $stmt->execute([$empId]);
                $acc_no = $stmt->fetchColumn();
            } catch (Throwable $e) {
                $acc_no = null;
            }
        }
    }

    // If we still can't resolve acc_no, do not write (schema requires NOT NULL)
    if (empty($acc_no)) {
        return;
    }

    try {
        $stmt = $pdo->prepare('INSERT INTO log (acc_no, activity) VALUES (?, ?)');
        $stmt->execute([$acc_no, $activity]);
    } catch (Throwable $e) {
        // swallow
    }
}

