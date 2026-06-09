<?php
// Mobile-friendly manual employee registration frame (launched from employee_vacc_register.php)
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manual Employee Registration</title>
  <link rel="stylesheet" href="../CSS/login.css">
  <link rel="stylesheet" href="../CSS/register.css">
  <link rel="stylesheet" href="../CSS/vacc_certificate.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>
  <div class="register-backdrop">
    <div class="register-modal">
      <img src="../ATTACHMENT/TGH logo Orig.png" alt="TGH Logo" class="login-logo" style="max-width:120px;">
      <div class="register-title"><i class="fas fa-user-plus" style="margin-right:.5rem;color:#4facfe;"></i>Manual Employee Registration</div>

      <form id="manualEmployeeForm">
        <div class="form-group" style="margin-bottom:1.1rem;">
          <input type="text" id="manual_emp_id" name="emp_id" class="" placeholder=" " required>
          <label for="manual_emp_id">Employee ID <span style="color:#ef4444;">*</span></label>
        </div>

        <div class="checkbox-row">
          <input type="checkbox" id="useTempId" name="useTempId">
          <label for="useTempId" style="position:static;color:rgba(255,255,255,.9);font-size:.95rem;pointer-events:auto;">I don't know my ID (generate Temporary ID)</label>
        </div>
        <input type="hidden" id="manual_emp_id_hidden" name="temp_emp_id_hidden" value="">

        <input type="hidden" name="emp_status" id="manual_emp_status" value="Active">

        <div class="form-group">
          <input type="text" id="manual_lname" name="lname" placeholder=" " required>
          <label for="manual_lname">Last Name <span style="color:#ef4444;">*</span></label>
        </div>

        <div class="form-group">
          <input type="text" id="manual_fname" name="fname" placeholder=" " required>
          <label for="manual_fname">First Name <span style="color:#ef4444;">*</span></label>
        </div>

        <div class="form-group">
          <input type="text" id="manual_mname" name="mname" placeholder=" ">
          <label for="manual_mname">Middle Name</label>
        </div>

        <div class="form-group">
          <input type="text" id="manual_ename" name="ename" placeholder=" ">
          <label for="manual_ename">Extension Name</label>
        </div>

        <div class="form-group">
          <input type="date" id="manual_birthday" name="birthday" max="<?php echo date('Y-m-d'); ?>" required>
          <label for="manual_birthday">Birthday <span style="color:#ef4444;">*</span></label>
        </div>

        <div class="form-group">
          <input type="text" id="manual_address" name="address" placeholder=" " required>
          <label for="manual_address">Address <span style="color:#ef4444;">*</span></label>
        </div>

        <div class="form-group">
          <input type="text" id="manual_contact_no" name="contact_no" placeholder=" ">
          <label for="manual_contact_no">Contact Number</label>
        </div>

        <div class="form-group">
          <input type="email" id="manual_email" name="email" placeholder=" ">
          <label for="manual_email">Email</label>
        </div>

        <div class="form-group">
          <input type="text" id="manual_position" name="position" placeholder=" " required>
          <label for="manual_position">Position <span style="color:#ef4444;">*</span></label>
        </div>

        <div class="form-group">
          <select id="manual_emp_type" name="emp_type" required>
            <option value="">Select Type</option>
            <option value="Permanent">Permanent</option>
            <option value="Contract of Service">Contract of Service</option>
          </select>
          <label for="manual_emp_type">Employee Type <span style="color:#ef4444;">*</span></label>
        </div>

        <div class="form-group">
          <input type="text" id="manual_office_unit" name="office_unit" placeholder=" " required>
          <label for="manual_office_unit">Office / Unit <span style="color:#ef4444;">*</span></label>
        </div>

        <button type="submit" id="manualSaveBtn" class="btn btn-primary" style="margin-top:1rem;">
          <i class="fas fa-check"></i> Register Employee
        </button>

        <button type="button" class="btn btn-secondary" onclick="window.location.href='employee_vacc_register.php'" style="margin-top:0;">
          <i class="fas fa-arrow-left"></i> Back to Vaccination
        </button>
      </form>
    </div>
  </div>

  <script src="employee_manual_register.js"></script>
</body>
</html>

