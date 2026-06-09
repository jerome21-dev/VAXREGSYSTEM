<?php
session_start();
?>
<link rel="stylesheet" href="../CSS/main.css">
<link rel="stylesheet" href="../CSS/employee.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
      <input type="file" id="importFile" accept=".csv,.xlsx,.xls" style="display:none;" onchange="window.handleImport(event)">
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
          <th>Office Unit</th>
          <th>Employment Status</th>

          <th style="text-align:center;">Actions</th>
        </tr>
      </thead>
      <tbody id="empTbody">
        <tr><td colspan="7" style="text-align:center;padding:2rem;color:#6c757d;">🔄 Loading employees...</td></tr>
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
    <div class="modal-body">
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
            <input type="text" name="birthday" class="form-control" placeholder="e.g. January 1, 1990" required>
          </div>
          <div class="form-group">
            <label>Contact No. <span style="color:#ef4444;">*</span></label>
            <input type="text" name="contact_no" class="form-control" placeholder="09XXXXXXXXX" required>
          </div>
        </div>
        <div class="form-group">
          <label>Address <span style="color:#ef4444;">*</span></label>
          <input type="text" name="address" class="form-control" required>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Email <span style="color:#ef4444;">*</span></label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Position <span style="color:#ef4444;">*</span></label>
            <input type="text" name="position" class="form-control" required>
          </div>
        </div>
        <div class="form-group">
          <label>Office / Unit <span style="color:#ef4444;">*</span></label>
          <input type="text" name="office_unit" class="form-control" required>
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
    <div class="modal-body">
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
            <input type="text" name="birthday" id="editBirthday" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Contact No. <span style="color:#ef4444;">*</span></label>
            <input type="text" name="contact_no" id="editContact" class="form-control" required>
          </div>
        </div>
        <div class="form-group">
          <label>Address <span style="color:#ef4444;">*</span></label>
            <input type="text" name="address" id="editAddress" class="form-control" required>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Email <span style="color:#ef4444;">*</span></label>
            <input type="email" name="email" id="editEmail" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Position <span style="color:#ef4444;">*</span></label>
            <input type="text" name="position" id="editPosition" class="form-control" required>
          </div>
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

<script>
(function() {
  let allEmployees = [];

  function getContainer() {
    return document.getElementById('contentWrapper') || document;
  }

  function getEl(id) {
    const container = getContainer();
    return container.getElementById ? container.getElementById(id) : container.querySelector('#' + id);
  }

  // Override global loadEmployees for this page context
  window.loadEmployees = async function(container) {
    const tbody = document.getElementById('empTbody') || document.querySelector('#empTbody');
    if (!tbody) {
      console.warn('loadEmployees: No tbody');
      return;
    }
    tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:2rem;color:#6c757d;">🔄 Loading DB...</td></tr>';

    try {
      const response = await fetch('/VAXREGSYSTEM/FORMS/get_employees.php');
      if (!response.ok) throw new Error('HTTP ' + response.status);
      const employees = await response.json();
      allEmployees = Array.isArray(employees) ? employees : [];

      if (employees.error) {
        tbody.innerHTML = '<tr><td colspan="7" style="color:#dc3545;padding:2rem;">❌ DB Error: ' + employees.error + '</td></tr>';
      } else {
        updateStats(allEmployees);
        renderTable(allEmployees, tbody);
      }

      const empCountDash = document.getElementById('empCountDashboard');
      if (empCountDash) empCountDash.textContent = allEmployees.length;
    } catch (error) {
      console.error('loadEmployees:', error);
      tbody.innerHTML = '<tr><td colspan="7" style="color:#dc3545;padding:2rem;">❌ Load failed: ' + error.message + '</td></tr>';
    }
  };

  function updateStats(employees) {
    const total = employees.length;
    const active = employees.filter(e => (e.Status || '').toLowerCase() === 'active').length;
    const statTotal = getEl('statTotal');
    const statActive = getEl('statActive');
    const statNew = getEl('statNew');
    if (statTotal) statTotal.textContent = total;
    if (statActive) statActive.textContent = active;
    if (statNew) statNew.textContent = '0';
  }

  function renderTable(employees, tbody) {
    if (!Array.isArray(employees) || employees.length === 0) {
      tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:2rem;color:#6c757d;">📭 No employees in database</td></tr>';
      return;
    }
    tbody.innerHTML = employees.map(emp => {
      return `
        <tr>
          <td>${escapeHtml(emp['ID No.'] || '')}</td>
          <td class="name-cell">${escapeHtml(emp.Name || '')}</td>
          <td title="${escapeHtml(emp.Address || '')}">${escapeHtml(truncate(emp.Address, 30))}</td>
          <td>${escapeHtml(emp.Birthday || '')}</td>
          <td class="position-cell">${escapeHtml(emp.Position || '')}</td>
          <td class="office-cell">${escapeHtml(emp.Office || '')}</td>

          <td style="text-align:center;">
            <div class="action-buttons" style="justify-content:center;">
              <button class="btn-action btn-edit" onclick="window.editEmployee('${escapeHtml(emp['ID No.'] || '')}')" title="Edit">
                <i class="fas fa-edit"></i>
              </button>
              <button class="btn-action btn-delete" onclick="window.deleteEmployee('${escapeHtml(emp['ID No.'] || '')}')" title="Delete">
                <i class="fas fa-trash"></i>
              </button>
            </div>
          </td>
        </tr>
      `;
    }).join('');
  }

  function escapeHtml(text) {
    if (!text) return '';
    return String(text)
      .replace(/&/g, '&amp;')
      .replace(/</g, '<')
      .replace(/>/g, '>')
      .replace(/"/g, '"')
      .replace(/'/g, '&#039;');
  }

  function truncate(str, len) {
    if (!str) return '';
    return str.length > len ? str.substring(0, len) + '...' : str;
  }

  window.searchEmployees = function(container) {
    const input = getEl(container, 'empSearch');
    const value = (input ? input.value : '').toLowerCase();
    const tbody = getEl(container, 'empTbody');
    if (!tbody) return;
    const rows = tbody.querySelectorAll('tr');
    rows.forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(value) ? '' : 'none';
    });
  };

  window.showAddModal = function() {
    const modal = getEl('addModal');
    if (modal) {
      modal.style.display = 'block';
      const form = getEl('addForm');
      if (form) form.reset();
    }
  };

  window.closeAddModal = function() {
    const modal = getEl('addModal');
    if (modal) {
      modal.style.display = 'none';
      const form = getEl('addForm');
      if (form) form.reset();
    }
  };

  window.showEditModal = function() {
    const modal = getEl('editModal');
    if (modal) modal.style.display = 'block';
  };

  window.closeEditModal = function() {
    const modal = getEl('editModal');
    if (modal) modal.style.display = 'none';
  };

  window.saveEmployee = async function() {
    const form = getEl('addForm');
    if (!form) return;
    const formData = new FormData(form);
    try {
      const response = await fetch('add_employee.php', { method: 'POST', body: formData });
      const result = await response.json();
      if (result.success) {
        alert('✅ ' + result.message);
        window.closeAddModal();
        window.loadEmployees(getContainer());
      } else {
        alert('❌ ' + result.message);
      }
    } catch (err) {
      alert('❌ Error: ' + err.message);
    }
  };

  window.updateEmployee = async function() {
    const form = getEl('editForm');
    if (!form) return;
    const formData = new FormData(form);
    try {
      const response = await fetch('edit_employee.php', { method: 'POST', body: formData });
      const result = await response.json();
      if (result.success) {
        alert('✅ ' + result.message);
        window.closeEditModal();
        window.loadEmployees(getContainer());
      } else {
        alert('❌ ' + result.message);
      }
    } catch (err) {
      alert('❌ Error: ' + err.message);
    }
  };

  window.editEmployee = async function(emp_id) {
    if (!emp_id) return;
    try {
      const response = await fetch('get_employees.php');
      const employees = await response.json();
      const emp = employees.find(e => e['ID No.'] === emp_id);
      if (!emp) {
        alert('Employee not found.');
        return;
      }
      document.getElementById('editOriginalId').value = emp['ID No.'] || '';
      document.getElementById('editEmpId').value = emp['ID No.'] || '';
      document.getElementById('editLname').value = emp.lname || '';
      document.getElementById('editEmpId').value = emp.fname || '';
      document.getElementById('editMname').value = emp.mname || '';
      document.getElementById('editEname').value = emp.ename || '';
      document.getElementById('editBirthday').value = emp.Birthday || '';
      document.getElementById('editAddress').value = emp.Address || '';
      document.getElementById('editContact').value = emp.Contact || '';
      document.getElementById('editEmail').value = emp.Email || '';
      document.getElementById('editPosition').value = emp.Position || '';
      document.getElementById('editOffice').value = emp.Office || '';
      document.getElementById('editStatus').value = emp.Status || 'Active';

      window.showEditModal();
    } catch (err) {
      alert('❌ Error loading employee: ' + err.message);
    }
  };

  window.deleteEmployee = async function(emp_id) {
    if (!emp_id || !confirm('Delete employee ' + emp_id + '? This action cannot be undone.')) return;
    try {
      const response = await fetch('delete_employee.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ emp_id })
      });
      const result = await response.json();
      if (result.success) {
        alert('✅ ' + result.message);
        window.loadEmployees(getContainer());
      } else {
        alert('❌ ' + result.message);
      }
    } catch (err) {
      alert('❌ Error: ' + err.message);
    }
  };

  window.handleImport = async function(event) {
    const file = event.target.files[0];
    if (!file) return;
    if (!confirm('Import employees from ' + file.name + '?')) return;
    const formData = new FormData();
    formData.append('excel_file', file);
    try {
      const response = await fetch('import_employee.php', { method: 'POST', body: formData });
      const result = await response.json();
      alert(result.success ? `✅ ${result.message}` : `❌ ${result.message}`);
      window.loadEmployees(getContainer());
    } catch (err) {
      alert('❌ Import error: ' + err.message);
    }
    event.target.value = '';
  };

  window.exportEmployees = function() {
    if (!allEmployees.length) {
      alert('No employees to export.');
      return;
    }
    const headers = ['ID No.', 'Name', 'Address', 'Birthday', 'Position', 'Office'];
    const rows = allEmployees.map(e => [
      e['ID No.'] || '', e.Name || '', e.Address || '', e.Birthday || '',
      e.Position || '', e.Office || ''
    ]);
    const csv = [headers, ...rows].map(r => r.map(field => '"' + String(field).replace(/"/g, '""') + '"').join(',')).join('\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'employees_export_' + new Date().toISOString().slice(0, 10) + '.csv';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
  };

  const searchInput = getEl('empSearch');
  if (searchInput) {
    let timeout;
    searchInput.addEventListener('input', function() {
      clearTimeout(timeout);
      timeout = setTimeout(() => window.searchEmployees(getContainer()), 300);
    });
  }

  setTimeout(() => window.loadEmployees(getContainer()), 50);
})();
</script>
