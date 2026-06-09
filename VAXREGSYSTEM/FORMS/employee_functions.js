(function() {
  let allEmployees = [];

  function getContainer() {
    return document.getElementById('contentWrapper') || document;
  }

  function getEl(id) {
    const container = getContainer();
    return container.getElementById ? container.getElementById(id) : container.querySelector('#' + id);
  }

  window.loadEmployees = async function(container = getContainer()) {
    const tbody = getEl('empTbody');
    if (!tbody) {
      console.warn('loadEmployees: No empTbody found');
      return;
    }
tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;padding:2rem;color:#6c757d;">🔄 Loading DB...</td></tr>';

    try {
      const response = await fetch('get_employees.php');
      if (!response.ok) throw new Error('HTTP ' + response.status);
      const employees = await response.json();
      allEmployees = Array.isArray(employees) ? employees : [];

if (employees.error) {
        tbody.innerHTML = '<tr><td colspan="8" style="color:#dc3545;padding:2rem;">❌ DB Error: ' + employees.error + '</td></tr>';
        updateStats([]);
        return;
      }

      updateStats(allEmployees);
      renderTable(allEmployees, tbody);

      const empCountDash = document.getElementById('empCountDashboard');
      if (empCountDash) empCountDash.textContent = allEmployees.length;
    } catch (error) {
      console.error('loadEmployees:', error);
      tbody.innerHTML = '<tr><td colspan="8" style="color:#dc3545;padding:2rem;">❌ Load failed: ' + error.message + '</td></tr>';
      updateStats([]);
    }
  };

function updateStats(employees) {
    const total = employees.length;
    const permanent = employees.filter(e => (e['Employment Type'] || '') === 'Permanent').length;
    const contract = employees.filter(e => (e['Employment Type'] || '') === 'Contract of Service').length;
    const statTotal = getEl('statTotal');
    const statActive = getEl('statActive');
    const statNew = getEl('statNew');
    if (statTotal) statTotal.textContent = total;
    if (statActive) statActive.textContent = permanent;
    if (statNew) statNew.textContent = contract;
  }

function renderTable(employees, tbody) {
    if (!Array.isArray(employees) || employees.length === 0) {
      tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;padding:2rem;color:#6c757d;">📭 No employees in database</td></tr>'; 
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
          <td>${escapeHtml(emp['Employment Type'] || '')}</td>
          <td>${escapeHtml(emp['Office Unit'] || emp.Office || '')}</td>
          <td style="text-align:center;">
            <div class="action-buttons" style="justify-content:center;">
              <button class="btn-action btn-edit" onclick="window.editEmployee('${escapeHtml(emp['ID No.'] || '')}', getContainer())" title="Edit">
                <i class="fas fa-edit"></i>
              </button>
              <button class="btn-action btn-delete" onclick="window.deleteEmployee('${escapeHtml(emp['ID No.'] || '')}', getContainer())" title="Delete">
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

function formatDateForInput(dateStr) {
    if (!dateStr) return '';
    // Handle "January 1, 1990" -> "1990-01-01" or "1990-01-01" -> "1990-01-01"
    const date = new Date(dateStr);
    if (isNaN(date.getTime())) return '';
    return date.toISOString().split('T')[0]; // YYYY-MM-DD
  }



  window.showAddModal = function(container) {
    const modal = getEl(container, 'addModal');
    if (modal) modal.style.display = 'block';
    const form = getEl(container, 'addForm');
    if (form) form.reset();
  };

  window.closeAddModal = function(container) {
    const modal = getEl(container, 'addModal');
    if (modal) modal.style.display = 'none';
  };

  window.showEditModal = function(container) {
    const modal = getEl(container, 'editModal');
    if (modal) modal.style.display = 'block';
  };

  window.closeEditModal = function(container) {
    const modal = getEl(container, 'editModal');
    if (modal) modal.style.display = 'none';
  };

  window.saveEmployee = async function(container) {
    // Temporarily hide modal to ensure Swal appears on top
    const modal = getEl(container, 'addModal');
    if (modal) modal.style.display = 'none';
    
    const result = await Swal.fire({
      title: 'Save New Employee?',
      text: 'Create this employee in database?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Save',
      confirmButtonColor: '#4facfe',
      allowOutsideClick: true,
      allowEscapeKey: true
    });
    
    // Show modal again only if not confirmed (user cancelled)
    if (!result.isConfirmed) {
      if (modal) modal.style.display = 'block';
      return;
    }
    
    const form = getEl(container, 'addForm');
    if (!form) return;
    const formData = new FormData(form);
    // Convert date input to MM/DD/YYYY for backend
    const birthdayInput = form.querySelector('[name="birthday"]');
    if (birthdayInput && birthdayInput.value) {
      const date = new Date(birthdayInput.value);
      birthdayInput.value = date.toLocaleDateString('en-US'); // MM/DD/YYYY
    }
    try {
      const response = await fetch('add_employee.php', { method: 'POST', body: formData });
      const result2 = await response.json();
      if (result2.success) {
        Swal.fire('Success!', result2.message, 'success');
        window.closeAddModal(container);
        window.loadEmployees(container);
      } else {
        Swal.fire('Error!', result2.message, 'error');
      }
    } catch (err) {
      Swal.fire('Error', err.message, 'error');
    }
  };

  window.updateEmployee = async function(container) {
    const result = await Swal.fire({
      title: 'Update Employee?',
      text: 'Save changes to database?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Update',
      confirmButtonColor: '#4facfe'
    });
    if (!result.isConfirmed) return;
    
    const form = getEl(container, 'editForm');
    if (!form) return;
    const formData = new FormData(form);
    // Convert date input to MM/DD/YYYY for backend
    const birthdayInput = form.querySelector('[name="birthday"]');
    if (birthdayInput && birthdayInput.value) {
      const date = new Date(birthdayInput.value);
      birthdayInput.value = date.toLocaleDateString('en-US'); // MM/DD/YYYY
    }
    try {
      const response = await fetch('edit_employee.php', { method: 'POST', body: formData });
      const result2 = await response.json();
      if (result2.success) {
        Swal.fire('Success', result2.message, 'success');
        window.closeEditModal(container);
        window.loadEmployees(container);
      } else {
        Swal.fire('Error', result2.message, 'error');
      }
    } catch (err) {
      Swal.fire('Error', err.message, 'error');
    }
  };

  window.editEmployee = async function(emp_id, container) {
    if (!emp_id) return;
    try {
      const response = await fetch('get_employees.php');
      const employees = await response.json();
      const emp = employees.find(e => e['ID No.'] === emp_id);
      if (!emp) {
        Swal.fire('Error', 'Employee not found.', 'error');
        return;
      }
      getEl(container, 'editOriginalId').value = emp['ID No.'] || '';
      getEl(container, 'editEmpId').value = emp['ID No.'] || '';
      getEl(container, 'editLname').value = emp.lname || '';
      getEl(container, 'editFname').value = emp.fname || '';
      getEl(container, 'editMname').value = emp.mname || '';
      getEl(container, 'editEname').value = emp.ename || '';
      getEl(container, 'editBirthday').value = formatDateForInput(emp.Birthday || '');
      getEl(container, 'editAddress').value = emp.Address || '';
      getEl(container, 'editContact').value = emp.Contact || '';
      getEl(container, 'editEmail').value = emp.Email || '';
      getEl(container, 'editPosition').value = emp.Position || '';
      getEl(container, 'editEmpType').value = emp['Employment Type'] || 'Permanent';
      getEl(container, 'editOffice').value = emp.Office || '';
      getEl(container, 'editStatus').value = emp.Status || 'Active';

      window.showEditModal(container);
    } catch (err) {
      Swal.fire('Error', 'Error loading employee: ' + err.message, 'error');
    }
  };

  window.deleteEmployee = async function(emp_id, container) {
    if (!emp_id) return;
    const result = await Swal.fire({
      title: 'Delete employee?',
      text: emp_id,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Delete',
      confirmButtonColor: '#d33'
    });
    if (!result.isConfirmed) return;
    try {
      const response = await fetch('delete_employee.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({emp_id})
      });
      const res = await response.json();
      if (res.success) {
        Swal.fire('Deleted', '', 'success');
        window.loadEmployees(container);
      } else Swal.fire('Error', res.message, 'error');
    } catch (err) {
      Swal.fire('Error', err.message, 'error');
    }
  };

window.downloadTemplate = async function() {
    const result = await Swal.fire({
      title: 'Download Template?',
      text: 'Download employee import template CSV?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Download',
      confirmButtonColor: '#4facfe'
    });
    if (!result.isConfirmed) return;
    const csv = `emp_id,lname,fname,mname,ename,birthday,address,contact_no,email,position,office_unit,emp_type,emp_status
TGH-0001,Doe,John,,,1990-01-01,"123 Main St",09123456789,john@example.com,Nurse,"Office Unit",Permanent,Active`;
    const blob = new Blob([csv], {type: 'text/csv'});
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'employee_template.csv';
    a.click();
  };

  window.handleImport = async function(event, container) {
    const file = event.target.files[0];
    if (!file) return;
    const formData = new FormData();
    formData.append('excel_file', file);
    try {
      const r = await fetch('import_employee.php', {method: 'POST', body: formData});
      const result = await r.json();
      if (result.success) {
        Swal.fire('Success', result.message, 'success');
      } else {
        Swal.fire('Error', result.message, 'error');
      }
      window.loadEmployees(container);
    } catch (e) { 
      Swal.fire('Error', e.message, 'error'); 
    }
    event.target.value = '';
  };

window.exportEmployees = async function() {
    if (!allEmployees.length) {
      Swal.fire('No Data', 'No employees to export.', 'warning');
      return;
    }
    const result = await Swal.fire({
      title: 'Export Employees?',
      text: `Export ${allEmployees.length} employees to CSV?`,
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Export',
      confirmButtonColor: '#4facfe'
    });
    if (!result.isConfirmed) return;
    const headers = ['ID No.', 'Name', 'Address', 'Birthday', 'Position', 'Office Unit'];
    const rows = allEmployees.map(e => [e['ID No.']||'', e.Name||'', e.Address||'', e.Birthday||'', e.Position||'', e['Office Unit']||e.Office||'']);
    const csv = [headers, ...rows].map(r => r.map(f => `"${f.replace(/"/g,'""')}"`).join(',')).join('\n');
    const blob = new Blob([csv], {type: 'text/csv'});
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = `employees_${Date.now()}.csv`;
    a.click();
  };

window.initEmployeePage = function(container = getContainer()) {
    window.loadEmployees(container);
  };
})();

