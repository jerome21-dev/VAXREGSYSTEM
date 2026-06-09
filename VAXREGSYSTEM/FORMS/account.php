<?php
session_start();
include '../CONNECTION/db.php';

if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

$empId = $_SESSION['user_id'];
$message = ['type' => null, 'text' => null];

// Fetch account + employee data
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
$userRow = $stmt->fetch();

// In case session user_id doesn't map to an account
if (!$userRow) {
  $message = ['type' => 'error', 'text' => 'Account not found for the current session.'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
  $action = $_POST['action'];

  try {
    if ($action === 'update_profile') {
      // Update fields that exist in employee + account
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

      $message = ['type' => 'success', 'text' => 'Profile updated successfully.'];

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

      $message = ['type' => 'success', 'text' => 'Password changed successfully.'];
    }
  } catch (Exception $e) {
    $message = ['type' => 'error', 'text' => $e->getMessage()];
  }

  // Refresh user row after updates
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
  $userRow = $stmt->fetch();
}

?>
<link rel="stylesheet" href="../CSS/main.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
      <div><h3><?php echo htmlspecialchars($userRow['acc_type'] ?? ''); ?></h3><p>Role</p></div>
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

  <?php if ($message['type']): ?>
    <script>
      Swal.fire({
        icon: <?php echo json_encode($message['type'] === 'success' ? 'success' : 'error'); ?>,
        title: <?php echo json_encode($message['type'] === 'success' ? 'Success' : 'Error'); ?>,
        text: <?php echo json_encode($message['text']); ?>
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
              value="<?php echo htmlspecialchars($userRow['username'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label>Status (Employee) <span style="color:#ef4444;">*</span></label>
            <select name="emp_status" class="form-control" required>
              <?php $st = $userRow['emp_status'] ?? 'Active'; ?>
              <option value="Active" <?php echo ($st === 'Active' ? 'selected' : ''); ?>>Active</option>
              <option value="Inactive" <?php echo ($st === 'Inactive' ? 'selected' : ''); ?>>Inactive</option>
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Last Name <span style="color:#ef4444;">*</span></label>
            <input type="text" name="lname" class="form-control" required
              value="<?php echo htmlspecialchars($userRow['lname'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label>First Name <span style="color:#ef4444;">*</span></label>
            <input type="text" name="fname" class="form-control" required
              value="<?php echo htmlspecialchars($userRow['fname'] ?? ''); ?>">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Middle Name</label>
            <input type="text" name="mname" class="form-control"
              value="<?php echo htmlspecialchars($userRow['mname'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label>Extension Name</label>
            <input type="text" name="ename" class="form-control"
              value="<?php echo htmlspecialchars($userRow['ename'] ?? ''); ?>" placeholder="Jr., Sr., III">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Birthday <span style="color:#ef4444;">*</span></label>
            <input type="text" name="birthday" class="form-control" required
              value="<?php echo htmlspecialchars($userRow['birthday'] ?? ''); ?>" placeholder="January 1, 1990">
          </div>
          <div class="form-group">
            <label>Contact No.</label>
            <input type="text" name="contact_no" class="form-control"
              value="<?php echo htmlspecialchars($userRow['contact_no'] ?? ''); ?>" placeholder="09123456789">
          </div>
        </div>

        <div class="form-group">
          <label>Address <span style="color:#ef4444;">*</span></label>
          <input type="text" name="address" class="form-control" required
            value="<?php echo htmlspecialchars($userRow['address'] ?? ''); ?>">
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
              value="<?php echo htmlspecialchars($userRow['email'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label>Position <span style="color:#ef4444;">*</span></label>
            <input type="text" name="position" class="form-control" required
              value="<?php echo htmlspecialchars($userRow['position'] ?? ''); ?>">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Appointment Type <span style="color:#ef4444;">*</span></label>
            <select name="emp_type" class="form-control" required>
              <?php $type = $userRow['emp_type'] ?? ''; ?>
              <option value="" <?php echo ($type === '' ? 'selected' : ''); ?>>Select Type</option>
              <option value="Permanent" <?php echo ($type === 'Permanent' ? 'selected' : ''); ?>>Permanent</option>
              <option value="Contract of Service" <?php echo ($type === 'Contract of Service' ? 'selected' : ''); ?>>Contract of Service</option>
            </select>
          </div>
          <div class="form-group">
            <label>Office / Unit <span style="color:#ef4444;">*</span></label>
            <input type="text" name="office_unit" class="form-control" required
              value="<?php echo htmlspecialchars($userRow['office_unit'] ?? ''); ?>">
          </div>
        </div>

        <div class="modal-actions" style="justify-content:flex-end;margin-top:1.5rem;">
          <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save Profile</button>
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
          <button type="submit" class="btn btn-success"><i class="fas fa-lock"></i> Update Password</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  const btnEditProfile = document.getElementById('btnEditProfile');
  const btnChangePassword = document.getElementById('btnChangePassword');
  const sectionEdit = document.getElementById('sectionEditProfile');
  const sectionPass = document.getElementById('sectionChangePassword');

  function showEdit(){
    sectionEdit.style.display = 'block';
    sectionPass.style.display = 'none';
  }
  function showPass(){
    sectionEdit.style.display = 'none';
    sectionPass.style.display = 'block';
  }

  if (btnEditProfile) btnEditProfile.addEventListener('click', showEdit);
  if (btnChangePassword) btnChangePassword.addEventListener('click', showPass);

  // Optional: keep user on password section if they posted change_password successfully/unsuccessfully
  <?php if (isset($_POST['action']) && $_POST['action'] === 'change_password'): ?>
    showPass();
  <?php endif; ?>
</script>


