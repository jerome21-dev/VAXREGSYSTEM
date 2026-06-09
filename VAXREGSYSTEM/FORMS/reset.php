<!DOCTYPE html>
<html lang="en">
<?php
session_start();
include '../CONNECTION/db.php';

if (!isset($_GET['token'])) {
    die('Invalid token.');
}

$token = $_GET['token'];
$message = '';

if ($_POST) {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (strlen($password) < 6) {
        $message = 'Password must be at least 6 characters.';
        $message_class = 'error';
    } elseif ($password !== $confirm_password) {
        $message = 'Passwords do not match.';
        $message_class = 'error';
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE account SET password = ?, reset_token = NULL WHERE reset_token = ?");
    if ($stmt->execute([$hashed_password, $token])) {
            // Log password reset event (no session user at this point)
            try {
                require_once '../CONNECTION/log_helper.php';
                // best effort: if session exists log_transaction can map acc_no
                // otherwise it safely no-ops.
                log_transaction($pdo, 'Password reset');
            } catch (Throwable $e) {
                // swallow
            }
            $message = 'Password reset successful! <a href="login.php">Login now</a>';
            $message_class = 'success';
        } else {
            $message = 'Reset failed. Try again.';
            $message_class = 'error';
        }
    }
}

// Validate token
$stmt = $pdo->prepare("SELECT id FROM account WHERE reset_token = ?");
$stmt->execute([$token]);
if (!$stmt->fetch()) {
    die('Invalid or expired token.');
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - TGHVMS</title>
    <link rel="stylesheet" href="../CSS/reset.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="backdrop">
        <div class="reset-modal">
            <img src="../ATTACHMENT/TGH logo Orig.png" alt="TGH Logo" class="reset-logo">
            <h1>Reset Your Password</h1>
            <?php if ($message): ?>
                <div class="message <?php echo $message_class ?? ''; ?>"><?php echo $message; ?></div>
                <?php if (strpos($message, 'successful') !== false): ?>
                    <a href="login.php" class="back-link">Back to Login</a>
                <?php endif; ?>
            <?php else: ?>
            <form id="resetForm" method="POST" autocomplete="off">
                <div class="form-group">
                    <input type="password" id="newPassword" name="password" autocomplete="new-password" required placeholder=" ">
                    <label for="newPassword">New Password</label>
                    <button type="button" class="password-toggle" id="togglePassword1" onclick="togglePassword1()">👁️</button>
                </div>
                <div class="form-group">
                    <input type="password" id="confirmPassword" name="confirm_password" autocomplete="new-password" required placeholder=" ">
                    <label for="confirmPassword">Confirm Password</label>
                    <button type="button" class="password-toggle" id="togglePassword2" onclick="togglePassword2()">👁️</button>
                </div>
                <button type="submit" class="btn btn-primary">Reset Password</button>
            </form>
            <a href="login.php" class="back-link">Back to Login</a>
            <?php endif; ?>
        </div>
    </div>

    <script src="reset.js"></script>
    <style>
        .backdrop {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 2rem;
        }
    </style>
</body>
</html>
