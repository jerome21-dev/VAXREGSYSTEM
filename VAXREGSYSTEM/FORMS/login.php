<!DOCTYPE html>
<html lang="en">
<?php
session_start();
include '../CONNECTION/db.php';

$login_message = '';

// Debug: login.php accessed
file_put_contents(
    '../../debug_login.txt',
    date('Y-m-d H:i:s') . " [LOGIN] Page accessed. Is POST: " . ($_POST ? 'yes' : 'no') . "\n",
    FILE_APPEND | LOCK_EX
);

if ($_POST) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM account WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Block login if account is pending approval
        if (isset($user['acc_status']) && strtolower(trim((string)$user['acc_status'])) === 'pending') {
            $login_message = 'Your account is pending approval by the Administrator. Please wait for approval before logging in.';
            file_put_contents(
                '../../debug_login.txt',
                date('Y-m-d H:i:s') . " [LOGIN] BLOCKED pending account for username='$username'\n",
                FILE_APPEND | LOCK_EX
            );
        } else {
            // Debug: login success
            file_put_contents(
                '../../debug_login.txt',
                date('Y-m-d H:i:s') . " [LOGIN] SUCCESS for username='$username'. user_id={$user['acc_id']}, acc_type='{$user['acc_type']}'\n",
                FILE_APPEND | LOCK_EX
            );

            $_SESSION['user_id'] = $user['emp_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['accountType'] = $user['acc_type'];

            // Audit log
            try {
                require_once '../CONNECTION/log_helper.php';
                log_transaction($pdo, 'User login');
            } catch (Throwable $e) {
                // swallow
            }

            header('Location: main.php');
            exit;
        }
    } else {
        // Debug: login fail
        file_put_contents(
            '../../debug_login.txt',
            date('Y-m-d H:i:s') . " [LOGIN] FAIL for username='$username'\n",
            FILE_APPEND | LOCK_EX
        );
        $login_message = 'Invalid username/email or password.';
    }
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TGH Vaccine Monitoring System - Login</title>
    <link rel="stylesheet" href="../CSS/login.css">
</head>
<body>
    <div class="backdrop" id="backdrop">
        <div class="login-modal">
            <img src="../ATTACHMENT/TGH logo Orig.png" alt="TGH Logo" class="login-logo">
            <h1>TGH Vaccine Monitoring System</h1>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

            <?php if ($login_message): ?>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Account Pending',
                            text: <?php echo json_encode($login_message); ?>
                        });
                    });
                </script>
            <?php endif; ?>

            <form id="loginForm" method="POST" autocomplete="off">
                <div class="form-group">
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                        autocomplete="username"
                        required
                        placeholder=" "
                    >
                    <label for="username">Username or Email</label>
                </div>

                <div class="form-group">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        required
                        placeholder=" "
                    >
                    <label for="password">Password</label>
                    <button type="button" class="password-toggle" id="togglePassword" onclick="togglePass()">👁️</button>
                </div>

                <button type="submit" class="btn btn-primary">Login</button>
                <button type="button" class="btn btn-secondary" onclick="showRegister()">Register</button>
                <a href="forgot.php" class="forgot-password">Forgot Password?</a>
            </form>
        </div>
    </div>

    <script>
        function togglePass() {
            const passwordField = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePassword');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleBtn.textContent = '🙈';
            } else {
                passwordField.type = 'password';
                toggleBtn.textContent = '👁️';
            }
        }

        function showRegister() {
            window.location.href = 'register.php';
        }
    </script>

    <style>
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }
    </style>
</body>
</html>

