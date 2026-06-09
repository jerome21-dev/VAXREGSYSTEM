(function() {
  let allMonitoringData = [];
  let allEmployees = [];
  let allVaccines = [];
  let currentFilter = 'all';

  function getContainer() {
    return document.getElementById('contentWrapper') || document;
  }

  function getEl(id) {
    const container = getContainer();
    return container.getElementById ? container.getElementById(id) : container.querySelector('#' + id);
  }

  function todayDate() {
    const today = new Date();
    return today.toISOString().split('T')[0];
  }

  async function loadEmployees() {
    try {
      const response = await fetch('get_employees.php');
      const data = await response.json();
      allEmployees = Array.isArray(data) ? data : [];
    } catch (error) {
      console.error('Failed to load employees:', error);
    }
  }

  async function loadVaccines() {
    try {
      const response = await fetch('get_vaccines.php');
      const data = await response.json();
      allVaccines = Array.isArray(data) ? data : [];
    } catch (error) {
      console.error('Failed to load vaccines:', error);
    }
  }

  function populateDatalists() {
    const empDatalist = getEl('empList');
    const vacDatalist = getEl('vacList');
    if (empDatalist) {
      empDatalist.innerHTML = allEmployees.map(emp => {
        const display = `${emp['ID No.']} - ${emp.Name || ''}`;
        return `<option value="${display}" data-id="${emp['ID No.'] || ''}">`;
      }).join('');
    }
    if (vacDatalist) {
      vacDatalist.innerHTML = allVaccines.map(vac => {
        const display = `${vac.id} - ${vac['Vaccine Name'] || ''}`;
        return `<option value="${display}" data-id="${vac.id || ''}">`;
      }).join('');
    }
  }

  function extractIdFromInput(input) {
    const datalist = input.list;
    if (!datalist) return '';
    const options = datalist.querySelectorAll('option');
    for (let option of options) {
      if (option.value === input.value) {
        return option.dataset.id || '';
      }
    }
    const match = input.value.match(/^([^-]+)\s*-\s*/);
    return match ? match[1].trim() : '';
  }

  window.showRegisterModal = function() {
    if (allEmployees.length === 0 || allVaccines.length === 0) {
      Swal.fire('Error', 'Employees or vaccines not loaded. Please refresh page.', 'error');
      return;
    }
    populateDatalists();
    const dateInput = getEl('dateInput');
    const statusInput = getEl('statusInput');
    if (dateInput) dateInput.value = todayDate();
    if (statusInput) statusInput.value = 'Pending';
    const modal = getEl('registerModal');
    if (modal) modal.style.display = 'block';
  };

  window.closeRegisterModal = function() {
    const modal = getEl('registerModal');
    if (modal) modal.style.display = 'none';
    const form = getEl('registerForm');
    if (form) form.reset();
    getEl('selectedEmpId').value = '';
    getEl('selectedVacId').value = '';
  };

  window.saveVaccinationRegistration = async function() {
    const empInput = getEl('empInput');
    const vacInput = getEl('vacInput');
    const empIdHidden = getEl('selectedEmpId');
    const vacIdHidden = getEl('selectedVacId');
    const dateInput = getEl('dateInput');
    const statusInput = getEl('statusInput');

    const emp_id = extractIdFromInput(empInput);
    const vac_id = extractIdFromInput(vacInput);
    const vax_date = dateInput.value;
    const vax_status = statusInput.value;

    if (!emp_id || !vac_id || !vax_date) {
      Swal.fire('Validation Error', 'Please select valid Employee and Vaccine (must match list exactly).', 'error');
      return;
    }

    // Find names from lists
    const emp = allEmployees.find(e => e['ID No.'] === emp_id);
    const vac = allVaccines.find(v => v.id == vac_id);
    const empName = emp ? emp.Name : emp_id;
    const vacName = vac ? vac['Vaccine Name'] : vac_id;

    const confirmResult = await Swal.fire({
      title: 'Confirm Registration?',
      html: `Register <strong>${emp_id}</strong> (<em>${empName}</em>) for <strong>${vac_id}</strong> (<em>${vacName}</em>) on <strong>${vax_date}</strong> as <strong>${vax_status}</strong>?`,
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Register',
      confirmButtonColor: '#4facfe'
    });

    if (!confirmResult.isConfirmed) return;

    const formData = new FormData();
    formData.append('emp_id', emp_id);
    formData.append('vac_id', vac_id);
    formData.append('vax_date', vax_date);
    formData.append('vax_status', vax_status);

    try {
      const response = await fetch('add_vaccination.php', { method: 'POST', body: formData });
      const res = await response.json();
      if (res.success) {
        Swal.fire('Success!', res.message, 'success');
        window.closeRegisterModal();
        await window.loadMonitoring();
      } else {
        Swal.fire('Error!', res.message, 'error');
      }
    } catch (error) {
      Swal.fire('Error!', 'Failed to save: ' + error.message, 'error');
    }
  };

  // Click outside to close modal
  document.addEventListener('click', function(event) {
    const modal = getEl('registerModal');
    if (event.target === modal) {
      window.closeRegisterModal();
    }
  });

  window.loadMonitoring = async function(container = getContainer()) {
    const tbody = getEl('monTbody');
    if (!tbody) {
      console.warn('loadMonitoring: No monTbody found');
      return;
    }
    tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:2rem;color:#6c757d;">🔄 Loading monitoring data...</td></tr>';

    try {
      const response = await fetch('get_monitoring.php');
      if (!response.ok) {
        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
      }
      const data = await response.json();
      if (data.error) {
        throw new Error(data.error);
      }
      allMonitoringData = Array.isArray(data) ? data : [];
      updateStats(allMonitoringData);
      renderTable(allMonitoringData, tbody);
    } catch (error) {
      console.error('Failed to load monitoring data:', error);
      tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:2rem;color:#ff6b6b;">❌ Error loading data: ' + error.message + '</td></tr>';
    }
  };

  function updateStats(data) {
    const total = data.length;
    const today = todayDate();
    const dosesToday = data.filter(item => item.vaccination_date === today && item.status === 'Vaccinated').length;
    const pending = data.filter(item => item.status === 'Pending').length;
    const vaccinated = data.filter(item => item.status === 'Vaccinated').length;
    const compliance = total > 0 ? Math.round((vaccinated / total) * 100) : 0;

    const statCompliance = getEl('statCompliance');
    const statDosesToday = getEl('statDosesToday');
    const statPendingAction = getEl('statPendingAction');
    
    if (statCompliance) statCompliance.textContent = compliance + '%';
    if (statDosesToday) statDosesToday.textContent = dosesToday;
    if (statPendingAction) statPendingAction.textContent = pending;
  }

  function renderTable(data, tbody) {
    if (!Array.isArray(data) || data.length === 0) {
      tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:2rem;color:#6c757d;">📭 No monitoring records found</td></tr>';
      return;
    }
    tbody.innerHTML = data.map(item => {
      const rowClass = item.status === 'Vaccinated' ? 'vaccinated-row' : item.status === 'Pending' ? 'pending-row' : item.status === 'Deferred' ? 'deferred-row' : '';
      const statusClass = item.status === 'Vaccinated' ? 'status-active' : item.status === 'Pending' ? 'status-warning' : 'status-deferred';
      return `
        <tr class="${rowClass}"> 
          <td>${item.no}</td>
          <td class="name-cell">${escapeHtml(item.employee_name)}</td>
          <td>${escapeHtml(item.vaccine_name)}</td>
          <td>${escapeHtml(item.vaccination_date || 'N/A')}</td>
          <td><span class="status-badge ${statusClass}">${escapeHtml(item.status)}</span></td>
          <td style="text-align:center;">
            <div class="action-buttons">
              <button class="btn-action btn-update" onclick="window.showUpdateModal('${item.no}')" title="Update Status">
                <i class="fas fa-sync-alt"></i>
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

  window.searchMonitoring = function() {
    const searchTerm = getEl('monSearch').value.toLowerCase().trim();
    let filtered = allMonitoringData;
    if (searchTerm) {
      filtered = allMonitoringData.filter(item =>
        item.employee_name.toLowerCase().includes(searchTerm) ||
        item.vaccine_name.toLowerCase().includes(searchTerm)
      );
    }
    if (currentFilter !== 'all') {
      filtered = filtered.filter(item => item.status.toLowerCase() === currentFilter);
    }
    const tbody = getEl('monTbody');
    renderTable(filtered, tbody);
    updateStats(filtered);
  };

  window.filterMonitoring = function(filterType) {
    currentFilter = filterType;
    document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
    getEl(`filter-${filterType}`).classList.add('active');
    
    let filtered = allMonitoringData;
    if (filterType !== 'all') {
      filtered = allMonitoringData.filter(item => item.status.toLowerCase() === filterType);
    }
    const tbody = getEl('monTbody');
    renderTable(filtered, tbody);
    updateStats(filtered);
  };

  window.toggleReasonField = function() {
    const statusSelect = getEl('updateStatus');
    const remarksField = getEl('updateRemarks');
    if (!statusSelect || !remarksField) return;

    if (statusSelect.value === 'Deferred') {
      remarksField.disabled = false;
      remarksField.required = true;
      remarksField.focus();
    } else {
      remarksField.disabled = true;
      remarksField.required = false;
      remarksField.value = '';
    }
  };

  window.showUpdateModal = function(vaxId) {
    console.log('showUpdateModal called with vaxId:', vaxId);
    console.log('allMonitoringData:', allMonitoringData);
    
    // Try both string and number comparison
    const record = allMonitoringData.find(item => String(item.no) === String(vaxId) || item.no == vaxId);
    console.log('Found record:', record);
    
    if (!record) {
      Swal.fire('Error', 'Record not found for ID: ' + vaxId, 'error');
      return;
    }

    getEl('updateVaxId').value = vaxId;
    getEl('updateIdNo').value = record.no;
    getEl('updateName').value = record.employee_name;
    getEl('updateVaccine').value = record.vaccine_name;
    getEl('updateDate').value = record.vaccination_date || 'N/A';

    const statusSelect = getEl('updateStatus');
    if (statusSelect) {
      statusSelect.value = record.status || 'Pending';
      window.toggleReasonField();
    }

    const modal = getEl('updateModal');
    if (modal) modal.style.display = 'block';
  };

  window.closeUpdateModal = function() {
    const modal = getEl('updateModal');
    if (modal) modal.style.display = 'none';
    const form = getEl('updateForm');
    if (form) {
      getEl('updateRemarks').value = '';
      window.toggleReasonField(); // Reset
    }
  };

  window.saveUpdateStatus = async function() {
    const vaxId = getEl('updateVaxId').value;
    const status = getEl('updateStatus').value;
    const remarks = getEl('updateRemarks').value.trim();

    if (!vaxId || !status) {
      Swal.fire('Error', 'Missing required fields', 'error');
      return;
    }

    if (status === 'Deferred' && !remarks) {
      Swal.fire('Validation Error', 'Reason is required for Deferred status', 'error');
      return;
    }

    const confirmResult = await Swal.fire({
      title: 'Confirm Update?',
      html: `Update status to <strong>${status}</strong>${status === 'Deferred' ? ` with reason: <em>${remarks}</em>` : ''}?`,
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Update',
      confirmButtonColor: '#4facfe'
    });

    if (!confirmResult.isConfirmed) return;

    const formData = new FormData();
    formData.append('vax_id', vaxId);
    formData.append('status', status);
    formData.append('remarks', remarks);

    try {
      const response = await fetch('update_status.php', { method: 'POST', body: formData });
      const res = await response.json();
      if (res.success) {
        Swal.fire('Success!', res.message, 'success');
        
        // Update local data
        const record = allMonitoringData.find(item => item.no === vaxId);
        if (record) {
          record.status = status;
        }
        
        // Reload fresh data from server to ensure table updates correctly
        await window.loadMonitoring();
        updateStats(allMonitoringData);
        
        window.closeUpdateModal();
      } else {
        Swal.fire('Error!', res.message, 'error');
      }
    } catch (error) {
      Swal.fire('Error!', 'Failed to update: ' + error.message, 'error');
    }
  };

  // Click outside to close update modal
  document.addEventListener('click', function(event) {
    const regModal = getEl('registerModal');
    if (event.target === regModal) {
      window.closeRegisterModal();
    }
    const updateModal = getEl('updateModal');
    if (event.target === updateModal) {
      window.closeUpdateModal();
    }
  });

  window.initMonitoringPage = async function(container = getContainer()) {
    await Promise.all([loadEmployees(), loadVaccines(), window.loadMonitoring(container)]);
    setTimeout(() => {
      if (window.initAutoFitColumns) {
        window.initAutoFitColumns('monTable');
      }
    }, 500);
  };
})();

