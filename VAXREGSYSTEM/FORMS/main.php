<!DOCTYPE html>
<html lang="en">
<?php
session_start();
include '../CONNECTION/db.php';

// Debug: main.php accessed
file_put_contents('../../debug_login.txt', date('Y-m-d H:i:s') . " [MAIN] Page accessed. Session keys: " . (isset($_SESSION) && is_array($_SESSION) ? implode(', ', array_keys($_SESSION)) : 'empty/none') . "\n", FILE_APPEND | LOCK_EX);

// Session check
if (!isset($_SESSION['user_id'])) {
    file_put_contents('../../debug_login.txt', date('Y-m-d H:i:s') . " [MAIN] No 'user_id' in session, redirecting to login.php\n", FILE_APPEND | LOCK_EX);
    header('Location: login.php');
    exit;
}

// Logout handler
if (isset($_GET['logout'])) {
    require_once '../CONNECTION/db.php';
    require_once '../CONNECTION/log_helper.php';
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
}


// Debug session
file_put_contents('../../debug_login.txt', date('Y-m-d H:i:s') . " [MAIN] Session OK. user_id=" . ($_SESSION['user_id'] ?? 'MISSING') . "\n", FILE_APPEND | LOCK_EX);
$welcome_name = $_SESSION['username'] ?? 'User';
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TGHVMS Dashboard</title>
    <link rel="stylesheet" href="../CSS/main.css">
    <link rel="stylesheet" href="../CSS/employee.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/PapaParse/5.4.1/papaparse.min.js"></script>
<script src="employee_functions.js"></script>
<script src="vaccine_functions.js"></script>
    <script src="main_functions.js"></script>

</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div style="display: flex; flex-direction: column; align-items: center; gap: 1rem;">
                <img src="../ATTACHMENT/TGH logo Orig.png" alt="TGH Logo" class="logo">
                <div class="title">
                    <span class="full-title">TGH Vaccine Monitoring System</span>
                </div>
            </div>
        </div>
        <nav class="sidebar-nav">
            <ul>
<li><a href="#" class="nav-item active" data-page="dashboard" id="nav_dashboard"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
                <li><a href="#" class="nav-item" data-page="employee"><i class="fas fa-user"></i><span>Employee</span></a></li>
                <li><a href="#" class="nav-item" data-page="vaccine"><i class="fas fa-syringe"></i><span>Vaccine</span></a></li>
                <li><a href="#" class="nav-item" data-page="monitoring"><i class="fas fa-chart-line"></i><span>Monitoring</span></a></li>
                <li><a href="#" class="nav-item" data-page="reports"><i class="fas fa-file-alt"></i><span>Reports</span></a></li>
                <li><a href="#" class="nav-item" data-page="account"><i class="fas fa-cog"></i><span>Manage Account</span></a></li>
                <li><a href="#" class="nav-item" data-page="log"><i class="fas fa-list"></i><span>System Log</span></a></li>
                <li><a href="main.php?logout=1" class="nav-item logout-btn"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
            </ul>
        </nav>
    </div>
    
    <div class="main-content">
        <div class="content-wrapper" id="contentWrapper">
            <div class="dashboard-card">
                <h1>Welcome to TGHVMS Dashboard, <?php echo htmlspecialchars($welcome_name); ?></h1>
                <p>Click sidebar items to navigate. Employee management fully DB connected.</p>
                <div class="stats-grid">
                    <div class="stat-card">
                        <i class="fas fa-users"></i>
                        <div><h3 id="empCountDashboard">Loading...</h3><p>Employees (Live DB)</p></div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-syringe"></i>
                        <div><h3>2,500</h3><p>Vaccines</p></div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-chart-line"></i>
                        <div><h3>98%</h3><p>Compliance</p></div>
                    </div>
                </div>
            </div>
</div>
    </div>

    <!-- Manage Account Section (embedded into main frame) -->
    <?php
    // ACCOUNT FRAME (moved from account.php into main.php)
    $accountMessage = ['type' => null, 'text' => null];

    // Only handle POST actions when user posts from the account section
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
        $action = $_POST['action'];

        try {
            $empId = $_SESSION['user_id'];

            if ($action === 'update_profile') {
                $username = trim($_POST['username'] ?? '');
                $lname    = trim($_POST['lname'] ?? '');
                $fname    = trim($_POST['fname'] ?? '');
                $mname    = trim($_POST['mname'] ?? '');
                $ename    = trim($_POST['ename'] ?? '');
                $birthday = trim($_POST['birthday'] ?? '');
                $address  = trim($_POST['address'] ?? '');
                $contactNo = trim($_POST['contact_no'] ?? '');
                $email    = trim($_POST['email'] ?? '');
                $position = trim($_POST['position'] ?? '');
                $officeUnit = trim($_POST['office_unit'] ?? '');
                $empType  = trim($_POST['emp_type'] ?? '');
                $empStatus = trim($_POST['emp_status'] ?? '');

                if ($username === '' || $lname === '' || $fname === '' || $birthday === '' || $address === '' || $position === '' || $officeUnit === '' || $empType === '' || $empStatus === '') {
                    throw new Exception('Please complete all required fields.');
                }

                // Username update in account
                $stmt = $pdo->prepare("UPDATE account SET username = ? WHERE emp_id = ?");
                $stmt->execute([$username, $empId]);

                // Employee update
                $stmt = $pdo->prepare(
                    "UPDATE employee SET
                        lname = ?, fname = ?, mname = ?, ename = ?, birthday = ?,
                        address = ?, contact_no = ?, email = ?, position = ?,
                        emp_type = ?, office_unit = ?, emp_status = ?
                     WHERE emp_id = ?"
                );

                $stmt->execute([
                    $lname, $fname, $mname, $ename, $birthday,
                    $address, $contactNo, $email, $position,
                    $empType, $officeUnit, $empStatus,
                    $empId
                ]);

                $accountMessage = ['type' => 'success', 'text' => 'Profile updated successfully.'];

            } elseif ($action === 'change_password') {
                $currentPassword = $_POST['current_password'] ?? '';
                $newPassword     = $_POST['new_password'] ?? '';
                $confirmPassword = $_POST['confirm_password'] ?? '';

                if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
                    throw new Exception('All password fields are required.');
                }
                if (strlen($newPassword) < 8) {
                    throw new Exception('New password must be at least 8 characters.');
                }
                if ($newPassword !== $confirmPassword) {
                    throw new Exception('New password and confirmation do not match.');
                }

                $stmt = $pdo->prepare("SELECT password FROM account WHERE emp_id = ? LIMIT 1");
                $stmt->execute([$empId]);
                $acc = $stmt->fetch();

                if (!$acc) {
                    throw new Exception('Account not found.');
                }

                if (!password_verify($currentPassword, $acc['password'])) {
                    throw new Exception('Current password is incorrect.');
                }

                $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE account SET password = ? WHERE emp_id = ?");
                $stmt->execute([$hashed, $empId]);

                $accountMessage = ['type' => 'success', 'text' => 'Password changed successfully.'];
            }
        } catch (Exception $e) {
            $accountMessage = ['type' => 'error', 'text' => $e->getMessage()];
        }
    }

    // Fetch account + employee row for rendering
    $empId = $_SESSION['user_id'];
    $accountUserRow = null;

    $stmt = $pdo->prepare(
        "SELECT a.emp_id, a.username, a.acc_type, a.acc_status,
                e.lname, e.fname, e.mname, e.ename,
                e.birthday, e.address, e.contact_no, e.email,
                e.position, e.emp_type, e.office_unit, e.emp_status
           FROM account a
           JOIN employee e ON a.emp_id = e.emp_id
          WHERE a.emp_id = ?"
    );

    $stmt->execute([$empId]);
    $accountUserRow = $stmt->fetch();

    if (!$accountUserRow) {
        $accountUserRow = [
            'acc_type' => '',
            'username' => '',
            'emp_status' => 'Active',
            'lname' => '',
            'fname' => '',
            'mname' => '',
            'ename' => '',
            'birthday' => '',
            'contact_no' => '',
            'address' => '',
            'email' => '',
            'position' => '',
            'emp_type' => '',
            'office_unit' => '',
            'emp_status' => 'Active'
        ];
        $accountMessage = ['type' => 'error', 'text' => 'Account not found for the current session.'];
    }
    ?>

    <div id="accountContainer" style="display:none;">
      <div class="employee-container">
        <div class="employee-header">
          <div style="display:flex;align-items:center;gap:1rem;">
            <i class="fas fa-cog" style="font-size:2rem;color:#4facfe;"></i>
            <h2>Manage Account</h2>
          </div>
          <div class="header-actions">
            <button type="button" class="btn btn-primary" id="btnEditProfile"><i class="fas fa-edit"></i> Edit Profile</button>
            <button type="button" class="btn btn-success" id="btnChangePassword"><i class="fas fa-key"></i> Change Password</button>
          </div>
        </div>

        <div class="stats-grid" style="margin-bottom:2rem;">
          <div class="stat-card">
            <i class="fas fa-user-circle"></i>
            <div><h3><?php echo htmlspecialchars($accountUserRow['acc_type'] ?? ''); ?></h3><p>Role</p></div>
          </div>
          <div class="stat-card">
            <i class="fas fa-calendar-alt"></i>
            <div><h3>-</h3><p>Join Days</p></div>
          </div>
          <div class="stat-card">
            <i class="fas fa-bell"></i>
            <div><h3>-</h3><p>Notifications</p></div>
          </div>
        </div>

        <?php if (!empty($accountMessage['type'])): ?>
          <script>
            Swal.fire({
              icon: <?php echo json_encode($accountMessage['type'] === 'success' ? 'success' : 'error'); ?>,
              title: <?php echo json_encode($accountMessage['type'] === 'success' ? 'Success' : 'Error'); ?>,
              text: <?php echo json_encode($accountMessage['text']); ?>
            });
          </script>
        <?php endif; ?>

        <div class="dashboard-card" style="padding:2.2rem;">
          <div id="sectionEditProfile">
            <h1 style="font-size:1.6rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:.75rem;">
              <i class="fas fa-edit" style="color:#4facfe;"></i> Edit Profile
            </h1>

            <form method="POST" class="account-form">
              <input type="hidden" name="action" value="update_profile">

              <div class="form-row">
                <div class="form-group">
                  <label>Username <span style="color:#ef4444;">*</span></label>
                  <input type="text" name="username" class="form-control" required
                    value="<?php echo htmlspecialchars($accountUserRow['username'] ?? ''); ?>">
                </div>
                <div class="form-group">
                  <label>Status (Employee) <span style="color:#ef4444;">*</span></label>
                  <select name="emp_status" class="form-control" required>
                    <?php $st = $accountUserRow['emp_status'] ?? 'Active'; ?>
                    <option value="Active" <?php echo ($st === 'Active' ? 'selected' : ''); ?>>Active</option>
                    <option value="Inactive" <?php echo ($st === 'Inactive' ? 'selected' : ''); ?>>Inactive</option>
                  </select>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label>Last Name <span style="color:#ef4444;">*</span></label>
                  <input type="text" name="lname" class="form-control" required
                    value="<?php echo htmlspecialchars($accountUserRow['lname'] ?? ''); ?>">
                </div>
                <div class="form-group">
                  <label>First Name <span style="color:#ef4444;">*</span></label>
                  <input type="text" name="fname" class="form-control" required
                    value="<?php echo htmlspecialchars($accountUserRow['fname'] ?? ''); ?>">
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label>Middle Name</label>
                  <input type="text" name="mname" class="form-control"
                    value="<?php echo htmlspecialchars($accountUserRow['mname'] ?? ''); ?>">
                </div>
                <div class="form-group">
                  <label>Extension Name</label>
                  <input type="text" name="ename" class="form-control"
                    value="<?php echo htmlspecialchars($accountUserRow['ename'] ?? ''); ?>" placeholder="Jr., Sr., III">
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label>Birthday <span style="color:#ef4444;">*</span></label>
                  <input type="text" name="birthday" class="form-control" required
                    value="<?php echo htmlspecialchars($accountUserRow['birthday'] ?? ''); ?>" placeholder="January 1, 1990">
                </div>
                <div class="form-group">
                  <label>Contact No.</label>
                  <input type="text" name="contact_no" class="form-control"
                    value="<?php echo htmlspecialchars($accountUserRow['contact_no'] ?? ''); ?>" placeholder="09123456789">
                </div>
              </div>

              <div class="form-group">
                <label>Address <span style="color:#ef4444;">*</span></label>
                <input type="text" name="address" class="form-control" required
                  value="<?php echo htmlspecialchars($accountUserRow['address'] ?? ''); ?>">
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label>Email</label>
                  <input type="email" name="email" class="form-control"
                    value="<?php echo htmlspecialchars($accountUserRow['email'] ?? ''); ?>">
                </div>
                <div class="form-group">
                  <label>Position <span style="color:#ef4444;">*</span></label>
                  <input type="text" name="position" class="form-control" required
                    value="<?php echo htmlspecialchars($accountUserRow['position'] ?? ''); ?>">
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label>Appointment Type <span style="color:#ef4444;">*</span></label>
                  <select name="emp_type" class="form-control" required>
                    <?php $type = $accountUserRow['emp_type'] ?? ''; ?>
                    <option value="" <?php echo ($type === '' ? 'selected' : ''); ?>>Select Type</option>
                    <option value="Permanent" <?php echo ($type === 'Permanent' ? 'selected' : ''); ?>>Permanent</option>
                    <option value="Contract of Service" <?php echo ($type === 'Contract of Service' ? 'selected' : ''); ?>>Contract of Service</option>
                  </select>
                </div>
                <div class="form-group">
                  <label>Office / Unit <span style="color:#ef4444;">*</span></label>
                  <input type="text" name="office_unit" class="form-control" required
                    value="<?php echo htmlspecialchars($accountUserRow['office_unit'] ?? ''); ?>">
                </div>
              </div>

              <div class="modal-actions" style="justify-content:flex-end;margin-top:1.5rem;">
                <button type="submit" class="btn btn-success" id="saveProfileBtn"><i class="fas fa-save"></i> Save Profile</button>
              </div>
            </form>
          </div>

          <div id="sectionChangePassword" style="display:none;">
            <h1 style="font-size:1.6rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:.75rem;">
              <i class="fas fa-key" style="color:#f59e0b;"></i> Change Password
            </h1>

            <form method="POST" class="account-form">
              <input type="hidden" name="action" value="change_password">

              <div class="form-group">
                <label>Current Password <span style="color:#ef4444;">*</span></label>
                <input type="password" name="current_password" class="form-control" required>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label>New Password <span style="color:#ef4444;">*</span></label>
                  <input type="password" name="new_password" class="form-control" required>
                </div>
                <div class="form-group">
                  <label>Confirm New Password <span style="color:#ef4444;">*</span></label>
                  <input type="password" name="confirm_password" class="form-control" required>
                </div>
              </div>

              <div class="modal-actions" style="justify-content:flex-end;margin-top:1.5rem;">
                <button type="submit" class="btn btn-success" id="changePasswordBtn"><i class="fas fa-lock"></i> Update Password</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <script>
      // Ensure Dashboard is shown/active on page load after login
      (function(){
        const init = function(){
          try{
            const nav = document.querySelector('.nav-item[data-page="dashboard"]');
            if(nav) nav.classList.add('active');
            // If the JS router is available, render dashboard view
            if(typeof window.loadPageContent === 'function'){
              window.loadPageContent('dashboard');
            }
          }catch(e){}
        };
        if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
        else init();
      })();
    </script>

    <script>
      // Account toggle handlers (inside main)
      (function(){
        function wire(){
          const btnEditProfile = document.getElementById('btnEditProfile');
          const btnChangePassword = document.getElementById('btnChangePassword');
          const sectionEdit = document.getElementById('sectionEditProfile');
          const sectionPass = document.getElementById('sectionChangePassword');
          if(!btnEditProfile || !btnChangePassword || !sectionEdit || !sectionPass) return;

          function showEdit(){
            sectionEdit.style.display = 'block';
            sectionPass.style.display = 'none';
          }
          function showPass(){
            sectionEdit.style.display = 'none';
            sectionPass.style.display = 'block';
          }

          btnEditProfile.addEventListener('click', showEdit);
          btnChangePassword.addEventListener('click', showPass);

          <?php if (isset($_POST['action']) && $_POST['action'] === 'change_password'): ?>
            showPass();
          <?php endif; ?>
        }
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', wire);
        else wire();
      })();
    </script>

    <script>
      // Confirmation dialogs before submitting account forms
      window.confirmSaveProfile = function(){
        return Swal.fire({
          title: 'Save changes?',
          text: 'Your profile information will be updated.',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes, save',
          cancelButtonText: 'Cancel'
        }).then((result) => {
          return result.isConfirmed;
        });
      };

      window.confirmChangePassword = function(){
        return Swal.fire({
          title: 'Update password?',
          text: 'Your password will be changed.',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes, update',
          cancelButtonText: 'Cancel'
        }).then((result) => {
          return result.isConfirmed;
        });
      };

      (function(){
        const saveBtn = document.getElementById('saveProfileBtn');
        const passBtn = document.getElementById('changePasswordBtn');
        if(saveBtn){
          saveBtn.addEventListener('click', function(e){
            e.preventDefault();
            window.confirmSaveProfile().then((ok)=>{
              if(ok){
                saveBtn.closest('form').submit();
              }
            });
          });
        }
        if(passBtn){
          passBtn.addEventListener('click', function(e){
            e.preventDefault();
            window.confirmChangePassword().then((ok)=>{
              if(ok){
                passBtn.closest('form').submit();
              }
            });
          });
        }
      })();
    </script>

    <!-- Edit Employee Modal embedded in main.php -->
    <!-- Edit Employee Modal - Embedded in main.php -->
<div id="editModal" class="modal modal-wide" style="display:none;">
  <div class="modal-content">
    <div class="modal-header">
      <h3><i class="fas fa-edit"></i> Edit Employee</h3>
      <span class="close" onclick="window.closeEditModal()">&times;</span>
    </div>
    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
      <form id="editForm">
        <input type="hidden" name="original_emp_id" id="editOriginalId">
        <div class="form-row">
          <div class="form-group">
            <label>Employee ID <span style="color:#ef4444;">*</span></label>
            <input type="text" name="emp_id" id="editEmpId" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Status <span style="color:#ef4444;">*</span></label>
            <select name="emp_status" id="editStatus" class="form-control" required>
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Last Name <span style="color:#ef4444;">*</span></label>
            <input type="text" name="lname" id="editLname" class="form-control" required>
          </div>
          <div class="form-group">
            <label>First Name <span style="color:#ef4444;">*</span></label>
            <input type="text" name="fname" id="editFname" class="form-control" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Middle Name</label>
            <input type="text" name="mname" id="editMname" class="form-control">
          </div>
          <div class="form-group">
            <label>Extension Name</label>
            <input type="text" name="ename" id="editEname" class="form-control" placeholder="Jr., Sr., III">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Birthday <span style="color:#ef4444;">*</span></label>
            <input type="text" name="birthday" id="editBirthday" class="form-control" placeholder="January 1, 1990" required>
          </div>
          <div class="form-group">
            <label>Contact No.</label>
            <input type="text" name="contact_no" id="editContact" class="form-control" placeholder="09123456789">
          </div>
        </div>
        <div class="form-group">
          <label>Address <span style="color:#ef4444;">*</span></label>
          <input type="text" name="address" id="editAddress" class="form-control" required>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" id="editEmail" class="form-control">
          </div>
          <div class="form-group">
            <label>Position <span style="color:#ef4444;">*</span></label>
            <input type="text" name="position" id="editPosition" class="form-control" required>
          </div>
        </div>
        <div class="form-group">
          <label>Appointment Type <span style="color:#ef4444;">*</span></label>
          <select name="emp_type" id="editEmpType" class="form-control" required>
            <option value="">Select Type</option>
            <option value="Permanent">Permanent</option>
            <option value="Contract of Service">Contract of Service</option>
          </select>
        </div>
        <div class="form-group">
          <label>Office / Unit <span style="color:#ef4444;">*</span></label>
          <input type="text" name="office_unit" id="editOffice" class="form-control" required>
        </div>
      </form>
    </div>
    <div class="modal-actions">
      <button type="button" class="btn" onclick="window.closeEditModal()" style="background:rgba(255,255,255,0.1);color:white;">Cancel</button>
      <button type="button" class="btn btn-success" onclick="window.updateEmployee()"><i class="fas fa-save"></i> Update Employee</button>
    </div>
  </div>
</div>
</body>
</html>
           