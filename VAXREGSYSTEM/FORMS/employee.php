<?php
session_start();
?>
<link rel="stylesheet" href="../CSS/main.css">
<link rel="stylesheet" href="../CSS/employee.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="employee_functions.js"></script>
<div class="employee-container">
  <div class="employee-header">
    <div style="display:flex;align-items:center;gap:1rem;">
      <i class="fas fa-user" style="font-size:2rem;color:#4facfe;"></i>
      <h2>Employee Management</h2>
    </div>
    <div class="header-actions">
      <div class="search-container">
        <input type="text" id="empSearch" placeholder="Search employees...">
        <button class="btn btn-primary" onclick="window.searchEmployees()"><i class="fas fa-search"></i></button>
      </div>
      <button class="btn btn-success" onclick="window.showAddModal()"><i class="fas fa-plus"></i> Add Employee</button>
      <button class="btn btn-info" onclick="window.downloadTemplate()"><i class="fas fa-file-download"></i> Template</button>
      <button class="btn btn-warning" onclick="document.getElementById('importFile').click()"><i class="fas fa-file-import"></i> Import</button>
      <input type="file" id="importFile" accept=".csv" style="display:none;" onchange="window.handleImport(event)">
      <button class="btn btn-export" onclick="window.exportEmployees()"><i class="fas fa-file-export"></i> Export</button>
    </div>
  </div>

  <div class="stats-grid" style="margin-bottom:2rem;">
    <div class="stat-card">
      <i class="fas fa-users"></i>
      <div><h3 id="statTotal">0</h3><p>Total Employees</p></div>
    </div>
    <div class="stat-card">
      <i class="fas fa-user-check"></i>
      <div><h3 id="statActive">0</h3><p>Permanent Staff</p></div>
    </div>
    <div class="stat-card">
      <i class="fas fa-user-plus"></i>
      <div><h3 id="statNew">0</h3><p>Contract of Service</p></div>
    </div>
  </div>

  <div class="table-container table-scroll">
    <table id="empTable">
      <thead>
        <tr>
          <th>ID No.</th>
          <th>Name</th>
          <th>Address</th>
          <th>Birthday</th>
          <th>Position</th>
          <th>Employment Status</th>
          <th>Office Unit</th>
          <th style="text-align:center;">Actions</th>
        </tr>
      </thead>
      <tbody id="empTbody">
        <tr><td colspan="8" style="text-align:center;padding:2rem;color:#6c757d;">🔄 Loading employees...</td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Employee Modal -->
<div id="addModal" class="modal modal-wide">
  <div class="modal-content">
    <div class="modal-header">
      <h3><i class="fas fa-user-plus"></i> Add Employee</h3>
      <span class="close" onclick="window.closeAddModal()">&times;</span>
    </div>
    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
      <form id="addForm">
        <div class="form-row">
          <div class="form-group">
            <label>Employee ID <span style="color:#ef4444;">*</span></label>
            <input type="text" name="emp_id" class="form-control" placeholder="e.g. TGH-0001" required>
          </div>
          <div class="form-group">
            <label>Status <span style="color:#ef4444;">*</span></label>
            <select name="emp_status" class="form-control" required>
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Last Name <span style="color:#ef4444;">*</span></label>
            <input type="text" name="lname" class="form-control" required>
          </div>
          <div class="form-group">
            <label>First Name <span style="color:#ef4444;">*</span></label>
            <input type="text" name="fname" class="form-control" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Middle Name</label>
            <input type="text" name="mname" class="form-control">
          </div>
          <div class="form-group">
            <label>Extension Name</label>
            <input type="text" name="ename" class="form-control" placeholder="Jr., Sr., III">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Birthday <span style="color:#ef4444;">*</span></label>
            <input type="date" name="birthday" class="form-control date-picker" max="<?php echo date('Y-m-d'); ?>" required>
          </div>
          <div class="form-group">
            <label>Contact No.</label>
            <input type="text" name="contact_no" class="form-control" placeholder="09XXXXXXXXX">
          </div>
        </div>
        <div class="form-group">
          <label>Address <span style="color:#ef4444;">*</span></label>
          <input type="text" name="address" class="form-control" required>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
          </div>
          <div class="form-group">
            <label>Position <span style="color:#ef4444;">*</span></label>
            <input type="text" name="position" class="form-control" required>
          </div>
        </div>
        <div class="form-group">
          <label>Appointment Type <span style="color:#ef4444;">*</span></label>
          <select name="emp_type" id="empType" class="form-control" required>
            <option value="">Select Type</option>
            <option value="Permanent">Permanent</option>
            <option value="Contract of Service">Contract of Service</option>
          </select>
        </div>
        <div class="form-group">
          <label>Office / Unit</label>
          <input type="text" name="office_unit" class="form-control">
        </div>
      </form>
    </div>
    <div class="modal-actions">
      <button type="button" class="btn" style="background:rgba(255,255,255,0.1);color:white;" onclick="window.closeAddModal()">Cancel</button>
      <button type="button" class="btn btn-success" onclick="window.saveEmployee()"><i class="fas fa-save"></i> Save Employee</button>
    </div>
  </div>
</div>

<!-- Edit Employee Modal -->
<div id="editModal" class="modal modal-wide">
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
            <input type="date" name="birthday" id="editBirthday" class="form-control date-picker" max="<?php echo date('Y-m-d'); ?>" required>
          </div>
          <div class="form-group">
            <label>Contact No.</label>
            <input type="text" name="contact_no" id="editContact" class="form-control">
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
      <button type="button" class="btn" style="background:rgba(255,255,255,0.1);color:white;" onclick="window.closeEditModal()">Cancel</button>
      <button type="button" class="btn btn-success" onclick="window.updateEmployee()"><i class="fas fa-save"></i> Update Employee</button>
    </div>
  </div>
</div>
