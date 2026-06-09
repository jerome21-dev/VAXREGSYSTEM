<!DOCTYPE html>
<html lang="en">
<?php
session_start();
include '../CONNECTION/db.php';

$message = '';
if ($_POST) {
    $email = trim($_POST['email']);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Invalid email address.';
    } else {
        // JOIN account a + employee e on emp_id, WHERE e.email = input
        $stmt = $pdo->prepare("
            SELECT employee.email 
            FROM employee
            JOIN account WHERE employee.emp_id = account.emp_id 
            AND employee.email = ?
        ");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user) {
            $reset_token = bin2hex(random_bytes(32));
            $stmt = $pdo->prepare("UPDATE account JOIN employee ON account.emp_id = employee.emp_id SET reset_token = ?  WHERE employee.email = ?");
            $stmt->execute([$reset_token, $user['email']]);
            
            
            // Email sending (placeholder - configure SMTP in production)
            $reset_link = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset.php?token=" . $reset_token;
            $subject = "TGHVMS Password Reset";
            $body = "Click to reset your password: " . $reset_link . "\n\nToken expires in 1 hour.";
            if (mail($email, $subject, $body)) {
                // Audit log (no session user)
                try {
                    require_once '../CONNECTION/log_helper.php';
                    log_transaction($pdo, 'Forgot password: reset link requested');
                } catch (Throwable $e) {
                    // swallow
                }

                $message = 'Reset link sent to your email! Check inbox/spam.';
            } else {
                $message = 'Failed to send email. Contact admin.';
            }
        } else {
            $message = 'Email not associated with any account.';
        }
    }
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TGH Vaccine Monitoring System - Reset Password</title>
    <link rel="stylesheet" href="../CSS/forgot.css">
</head>
<body>
    <div class="backdrop">
        <div class="forgot-modal">
            <img src="../ATTACHMENT/TGH logo Orig.png" alt="TGH Logo" class="login-logo">
            <h1>Reset Your Password</h1>
            <?php if ($message): ?>
                <div class="message"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <form id="forgotForm" method="POST" autocomplete="off">
                <div class="form-group">
                    <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" autocomplete="email" required placeholder=" ">
                    <label for="email">Email Address</label>
                </div>
                <button type="submit" class="btn btn-primary">Send Reset Password Link</button>
                <button type="button" class="btn btn-secondary" onclick="backToLogin()">Back to Login</button>
            </form>
        </div>
    </div>

    <script>
        function backToLogin() {
            window.location.href = 'login.php';
        }
    </script>
    <style>
        .message { 
            padding: 10px; 
            margin-bottom: 20px; 
            border-radius: 5px; 
            text-align: center; 
        }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
    </style>
</body>
</html>
