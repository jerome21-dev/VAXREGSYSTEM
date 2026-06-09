(function() {
  let allVaccines = [];

  function getContainer() {
    return document.getElementById('contentWrapper') || document;
  }

  function getEl(id) {
    const container = getContainer();
    return container.getElementById ? container.getElementById(id) : container.querySelector('#' + id);
  }

  window.loadVaccines = async function(container = getContainer()) {
    const tbody = getEl('vaccineTbody');
    if (!tbody) {
      console.warn('loadVaccines: No vaccineTbody found');
      return;
    }
    tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:2rem;color:#6c757d;">🔄 Loading vaccines...</td></tr>';

    try {
      const response = await fetch('get_vaccines.php');
      if (!response.ok) throw new Error('HTTP ' + response.status);
      const vaccines = await response.json();
      allVaccines = Array.isArray(vaccines) ? vaccines : [];

      if (vaccines.error) {
        tbody.innerHTML = '<tr><td colspan="7" style="color:#dc3545;padding:2rem;">❌ DB Error: ' + vaccines.error + '</td></tr>';
        updateStats([]);
        return;
      }

      updateStats(allVaccines);
      renderTable(allVaccines, tbody);
    } catch (error) {
      console.error('loadVaccines:', error);
      tbody.innerHTML = '<tr><td colspan="7" style="color:#dc3545;padding:2rem;">❌ Load failed: ' + error.message + '</td></tr>';
      updateStats([]);
    }
  };

  function updateStats(vaccines) {
    const total = vaccines.length;
    const lowStock = vaccines.filter(v => parseFloat(v.Quantity || 0) < 10).length;
    const expiringSoon = vaccines.filter(v => {
      if (!v['Expiry Date']) return false;
      const expiry = new Date(v['Expiry Date']);
      const now = new Date();
      now.setDate(now.getDate() + 30);
      return expiry <= now;
    }).length;

    const statTotal = getEl('statTotalVaccines');
    const statLow = getEl('statLowStock');
    const statExpiring = getEl('statExpiring');
    if (statTotal) statTotal.textContent = total;
    if (statLow) statLow.textContent = lowStock;
    if (statExpiring) statExpiring.textContent = expiringSoon;
  }

  function renderTable(vaccines, tbody) {
    if (!Array.isArray(vaccines) || vaccines.length === 0) {
      tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:2rem;color:#6c757d;">📭 No vaccines in database</td></tr>';
      return;
    }
    tbody.innerHTML = vaccines.map(vaccine => {
      const qty = parseFloat(vaccine.Quantity || 0);
      const lowStock = qty < 10;
      const expiry = vaccine['Expiry Date'] ? new Date(vaccine['Expiry Date']) : null;
      const expiringSoon = expiry && expiry <= new Date(Date.now() + 30 * 24 * 60 * 60 * 1000);
      return `
        <tr>
          <td>${escapeHtml(vaccine['Vaccine Name'] || '')}</td>
          <td>${escapeHtml(vaccine['Lot No.'] || '')}</td>
          <td ${lowStock ? 'class="low-stock"' : ''}>${escapeHtml(vaccine.Quantity || '0')}</td>
          <td>${escapeHtml(vaccine.Unit || '')}</td>
          <td>${escapeHtml(vaccine['Doses per vial'] || '')}</td>
          <td ${expiringSoon ? 'class="expiring-soon"' : ''}>${escapeHtml(vaccine['Expiry Date'] || '')}</td>
          <td style="text-align:center;">
            <div class="action-buttons">
              <button class="btn-action btn-edit" onclick="window.editVaccine('${escapeHtml(vaccine.id || '')}')" title="Edit">
                <i class="fas fa-edit"></i>
              </button>
              <button class="btn-action btn-delete" onclick="window.deleteVaccine('${escapeHtml(vaccine.id || '')}')" title="Delete">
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
    return String(text).replace(/&/g, '&amp;').replace(/</g, '<').replace(/>/g, '>').replace(/"/g, '"').replace(/'/g, '&#039;');
  }

  function formatDateForInput(dateStr) {
    if (!dateStr) return '';
    const date = new Date(dateStr);
    if (isNaN(date.getTime())) return '';
    return date.toISOString().split('T')[0];
  }

  window.searchVaccines = function() {
    const query = getEl('vaccineSearch').value.toLowerCase();
    const filtered = allVaccines.filter(v => 
      (v['Vaccine Name'] || '').toLowerCase().includes(query) ||
      (v['Lot No.'] || '').toLowerCase().includes(query) ||
      (v['Status'] || '').toLowerCase().includes(query) ||
      (v['Expiry Date'] || '').toLowerCase().includes(query)
    );
    renderTable(filtered, getEl('vaccineTbody'));
  };

  window.showVaccineAddModal = function() {
    const modal = getEl('vaccineAddModal');
    if (modal) modal.style.display = 'block';
    const form = getEl('vaccineAddForm');
    if (form) form.reset();
  };

  window.closeVaccineAddModal = function() {
    const modal = getEl('vaccineAddModal');
    if (modal) modal.style.display = 'none';
  };

  window.showVaccineEditModal = function() {
    const modal = getEl('vaccineEditModal');
    if (modal) modal.style.display = 'block';
  };

  window.closeVaccineEditModal = function() {
    const modal = getEl('vaccineEditModal');
    if (modal) modal.style.display = 'none';
  };

  window.saveVaccine = async function() {
    const modal = getEl('vaccineAddModal');
    if (modal) modal.style.display = 'none';
    
    const result = await Swal.fire({
      title: 'Add New Vaccine?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Add',
      confirmButtonColor: '#4facfe',
      allowOutsideClick: true,
      allowEscapeKey: true
    });
    
    if (!result.isConfirmed) {
      if (modal) modal.style.display = 'block';
      return;
    }

    const form = getEl('vaccineAddForm');
    if (!form) return;
    const formData = new FormData(form);
    try {
      const response = await fetch('add_vaccine.php', { method: 'POST', body: formData });
      const res = await response.json();
      if (res.success) {
        Swal.fire('Success!', res.message, 'success');
        window.closeVaccineAddModal();
        window.loadVaccines();
      } else {
        Swal.fire('Error!', res.message, 'error');
      }
    } catch (err) {
      Swal.fire('Error!', err.message, 'error');
    }
  };

  window.updateVaccine = async function() {
    const modal = getEl('vaccineEditModal');
    if (modal) modal.style.display = 'none';
    
    const result = await Swal.fire({
      title: 'Update Vaccine?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Update',
      confirmButtonColor: '#4facfe',
      allowOutsideClick: true,
      allowEscapeKey: true
    });
    
    if (!result.isConfirmed) {
      if (modal) modal.style.display = 'block';
      return;
    }

    const form = getEl('vaccineEditForm');
    if (!form) return;
    const formData = new FormData(form);
    try {
      const response = await fetch('edit_vaccine.php', { method: 'POST', body: formData });
      const res = await response.json();
      if (res.success) {
        Swal.fire('Success!', res.message, 'success');
        window.closeVaccineEditModal();
        window.loadVaccines();
      } else {
        Swal.fire('Error!', res.message, 'error');
      }
    } catch (err) {
      Swal.fire('Error!', err.message, 'error');
    }
  };

  window.editVaccine = async function(id) {
    if (!id) return;
    try {
      const response = await fetch('get_vaccines.php');
      const vaccines = await response.json();
      const vaccine = vaccines.find(v => v.id == id);
      if (!vaccine) {
        Swal.fire('Error', 'Vaccine not found.', 'error');
        return;
      }
      getEl('vaccineEditId').value = vaccine.id || '';
      getEl('vaccineEditVaccineName').value = vaccine['Vaccine Name'] || '';
      getEl('vaccineEditLotNo').value = vaccine['Lot No.'] || '';
      getEl('vaccineEditQuantity').value = vaccine.Quantity || '';
      getEl('vaccineEditUnit').value = vaccine.Unit || '';
      getEl('vaccineEditDoses').value = vaccine['Doses per vial'] || '';
      getEl('vaccineEditStatus').value = vaccine.Status || 'Active';
      getEl('vaccineEditExpiry').value = formatDateForInput(vaccine['Expiry Date'] || ''); 
      window.showVaccineEditModal();
    } catch (err) {
      Swal.fire('Error', 'Error loading vaccine: ' + err.message, 'error');
    }
  };

  window.deleteVaccine = async function(id) {
    if (!id) return;
    const result = await Swal.fire({
      title: 'Delete Vaccine?',
      text: `ID: ${id}`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Delete',
      confirmButtonColor: '#d33'
    });
    if (!result.isConfirmed) return;
    try {
      const response = await fetch('delete_vaccine.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({id})
      });
      const res = await response.json();
      if (res.success) {
        Swal.fire('Deleted', '', 'success');
        window.loadVaccines();
      } else {
        Swal.fire('Error', res.message, 'error');
      }
    } catch (err) {
      Swal.fire('Error', err.message, 'error');
    }
  };

  window.initVaccinePage = function(container = getContainer()) {
    window.loadVaccines(container);
    const searchInput = getEl('vaccineSearch');
    if (searchInput) {
      searchInput.addEventListener('input', window.searchVaccines);
    }
  };

 
})();
