<!DOCTYPE html>
<html lang="en">
<?php
session_start();
include '../CONNECTION/db.php';

$message = '';
if ($_POST) {
    $idNumber = trim($_POST['idNumber']);
    $lastName = trim($_POST['lastName']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $accountType = $_POST['accountType'];

    $errors = [];
    if (empty($idNumber) || empty($lastName) || empty($username) || empty($password) || empty($accountType)) {
        $errors[] = 'All fields are required.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if ($_POST['password'] !== $_POST['confirmPassword']) {
        $errors[] = 'Passwords do not match.';
    }


    // Check duplicates
// Check duplicates
    $stmt = $pdo->prepare("SELECT emp_id FROM account WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        $errors[] = 'Email or username already exists.';
    }

    // Check if employee exists in employee table
    $stmt = $pdo->prepare("SELECT emp_id FROM employee WHERE emp_id = ? AND lname = ?");
    $stmt->execute([$idNumber, $lastName]);
    if (!$stmt->fetch()) {
        $errors[] = 'The ID Number and Last name are not found in employee list.';
    }

    if (empty($errors)) {
        // Debug: register success
        file_put_contents('../../debug_login.txt', date('Y-m-d H:i:s') . " [REGISTER] SUCCESS for username='$username', id='$idNumber'\n", FILE_APPEND | LOCK_EX);
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO account (emp_id, username, password, acc_type, acc_status) VALUES (?, ?, ?, ?, 'Pending')");
        if ($stmt->execute([$idNumber, $username, $hashedPassword, $accountType])) {
        // Debug: DB insert
        file_put_contents('../../debug_login.txt', date('Y-m-d H:i:s') . " [REGISTER] DB INSERT success for $username\n", FILE_APPEND | LOCK_EX);
            $message = 'Registration successful! <a href="login.php">Login here</a>';
        } else {
            $errors[] = 'Registration failed.';
        }
    }
    if (!empty($errors)) {
        $message = implode('<br>', $errors);
    }
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TGH Vaccine Monitoring System - Register</title>
    <link rel="stylesheet" href="../CSS/register.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="backdrop" id="backdrop">
        <div class="register-modal">
            <img src="../ATTACHMENT/TGH logo Orig.png" alt="TGH Logo" class="register-logo">
            <h1>TGH Vaccine Monitoring System</h1>
            <?php if ($message): ?>
                <div class="message <?php echo strpos($message, 'successful') !== false ? 'success' : 'error'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            <div class="frame-label">
                <h2>Register</h2>
            </div>
            <form id="registerForm" method="POST" autocomplete="off">
                <div class="form-container">
                    <div class="column-left">
                        <div class="form-group">
                            <input type="text" id="idNumber" name="idNumber" value="<?php echo isset($_POST['idNumber']) ? htmlspecialchars($_POST['idNumber']) : ''; ?>" autocomplete="off" required placeholder=" ">
                            <label for="idNumber">ID Number</label>
                        </div>
                        <div class="form-group">
                            <input type="text" id="lastName" name="lastName" value="<?php echo isset($_POST['lastName']) ? htmlspecialchars($_POST['lastName']) : ''; ?>" autocomplete="off" required placeholder=" ">
                            <label for="lastName">Last Name</label>
                        </div>
                        <div class="form-group">
                            <select id="accountType" name="accountType" required>
                                <option value="">Select Type</option>
                                <option value="Administrator" <?php echo isset($_POST['accountType']) && $_POST['accountType']=='Administrator' ? 'selected' : ''; ?>>Administrator</option>
                                <option value="Moderator" <?php echo isset($_POST['accountType']) && $_POST['accountType']=='Moderator' ? 'selected' : ''; ?>>Moderator</option>
                                <option value="Employee" <?php echo isset($_POST['accountType']) && $_POST['accountType']=='Employee' ? 'selected' : ''; ?>>Employee</option>
                            </select>
                            <label for="accountType">Account Type</label>
                        </div>
                    </div>
                    <div class="column-right">
                        <div class="form-group">
                            <input type="text" id="username" name="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" autocomplete="off" required placeholder=" ">
                            <label for="username">Username</label>
                        </div>

                        <div class="form-group">

                            <input type="password" id="password" name="password" autocomplete="new-password" required placeholder=" ">
                            <label for="password">Password</label>
                            <button type="button" class="password-toggle" id="togglePassword1" onclick="togglePass1()">👁️</button>
                        </div>
                        <div class="form-group">
                            <input type="password" id="confirmPassword" name="confirmPassword" autocomplete="new-password" required placeholder=" ">
                            <label for="confirmPassword">Confirm Password</label>
                            <button type="button" class="password-toggle" id="togglePassword2" onclick="togglePass2()">👁️</button>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Register</button>
                <button type="button" class="btn btn-secondary" onclick="backToLogin()">Back to Login</button>
            </form>
        </div>
    </div>

    <script>
        function togglePass1() {
            const passwordField = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePassword1');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleBtn.textContent = '🙈';
            } else {
                passwordField.type = 'password';
                toggleBtn.textContent = '👁️';
            }
        }

        function togglePass2() {
            const confirmField = document.getElementById('confirmPassword');
            const toggleBtn = document.getElementById('togglePassword2');
            if (confirmField.type === 'password') {
                confirmField.type = 'text';
                toggleBtn.textContent = '🙈';
            } else {
                confirmField.type = 'password';
                toggleBtn.textContent = '👁️';
            }
        }

        function backToLogin() {
            window.location.href = 'login.php';
        }

        // Client-side validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            if (password !== confirmPassword) {
                e.preventDefault();
                Swal.fire('Error', 'Passwords do not match!', 'error');
            }
        });
    </script>
    <style>
        .message { padding: 10px; margin-bottom: 20px; border-radius: 5px; text-align: center; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
    </style>
</body>
</html>
