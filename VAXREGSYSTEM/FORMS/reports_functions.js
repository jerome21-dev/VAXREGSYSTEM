// Reports Functions - Employee Vaccination Reports
// Patterns reused from monitoring_functions.js and employee_functions.js

let allReportsEmployees = [];
let currentSearchTerm = '';


const getEl = (id) => document.getElementById(id);

// Initialize on page load
window.initReports = async function() {
  try {
    await loadVaccines();
    populateDateFilters();
    await loadReportsEmployees();
    setupEventListeners();
  } catch (error) {
    console.error('Init error:', error);
    getEl('reportsTbody').innerHTML = 
      '<tr><td colspan="7" style="color:#dc3545;padding:2rem;">❌ Failed to initialize reports</td></tr>';
  }
};

async function loadVaccines() {
  try {
    const response = await fetch('get_reports.php?mode=vaccines');
    const vaccines = await response.json();
    const select = getEl('vaccineFilter');
    if (select && Array.isArray(vaccines)) {
      select.innerHTML = '<option value="">All Vaccines</option>' + 
        vaccines.map(v => `<option value="${escapeHtml(v)}">${escapeHtml(v)}</option>`).join('');
    }
  } catch (error) {
    console.error('Load vaccines error:', error);
  }
}

function populateDateFilters() {
  const today = new Date().toISOString().split('T')[0];
  const fromDateEl = getEl('reportsFromDate');
  const toDateEl = getEl('reportsToDate');
  if (fromDateEl) fromDateEl.value = '';
  if (toDateEl) toDateEl.value = '';
}

async function loadReportsEmployees(search = '') {
  const tbody = getEl('reportsTbody');
  const url = new URL('get_reports.php', window.location.pathname);
  if (search) url.searchParams.set('search', search);
  
  try {
    tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:2rem;color:#6c757d;">🔄 Loading...</td></tr>';
    const response = await fetch(url);
    if (!response.ok) throw new Error(`HTTP ${response.status}`);
    const data = await response.json();
    
    allReportsEmployees = Array.isArray(data.employees) ? data.employees : [];
    updateReportsStats(data.summary || {});
    
    renderReportsTable(allReportsEmployees, tbody);
    
  } catch (error) {
    console.error('Load error:', error);
    tbody.innerHTML = '<tr><td colspan="7" style="color:#dc757d;padding:2rem;">❌ Load failed: ' + error.message + '</td></tr>';
  }
}



function renderReportsTable(employees, tbody) {
  if (!Array.isArray(employees) || employees.length === 0) {
    tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:2rem;color:#6c757d;">📭 No employees matching criteria</td></tr>';
    return;
  }
  
  tbody.innerHTML = employees.map(emp => {
    const vaccCount = parseInt(emp.vaccinated_count || 0);
    const defCount = parseInt(emp.deferred_count || 0);
    const rowClass = (vaccCount + defCount) === 0 ? '' : vaccCount > 0 ? 'vaccinated-row' : 'deferred-row';
    
    return `
      <tr class="${rowClass}">
        <td>${escapeHtml(emp['ID No.'] || '')}</td>
        <td>${escapeHtml(emp.Name || '')}</td>
        <td>${escapeHtml(emp.Position || 'N/A')}</td>
        <td>${escapeHtml(emp['Employment Type'] || 'N/A')}</td>
        <td>${escapeHtml(emp.Office || 'N/A')}</td>
        <td>
          <span class="badge vaccinated-badge">${vaccCount}</span>
          <span class="badge deferred-badge">${defCount}</span>
        </td>
        <td style="text-align:center;">
          <button class="btn-action btn-view-details" onclick="window.showEmpDetails('${escapeHtml(emp['ID No.'] || '')}')" title="View vaccination details">
            <i class="fas fa-eye"></i>
          </button>
        </td>
      </tr>
    `;
  }).join('');
}

function updateReportsStats(summary) {
  getEl('statTotalEmployees').textContent = summary.total_employees || 0;
  getEl('statVaccinated').textContent = summary.total_vaccinated_records || 0;
  getEl('statDeferred').textContent = summary.total_deferred_records || 0;
  getEl('statGrandTotal').textContent = summary.grand_total_records || 0;
}

window.searchReportsEmployees = function() {
  const searchTerm = getEl('reportsSearch')?.value.trim() || '';
  loadReportsEmployees(searchTerm);
};

window.loadReportsEmployees = loadReportsEmployees; // Global access


window.showEmpDetails = async function(emp_id) {
  const modal = getEl('empDetailsModal');
  const detailsTbody = getEl('empDetailsTbody');
  const detailsTitle = getEl('empDetailsTitle');
  
  if (!modal) return;
  
  try {
    detailsTitle.textContent = `Vaccination History - ${escapeHtml(emp_id)}`;
    const response = await fetch(`get_reports.php?mode=employee_vaccs&emp_id=${encodeURIComponent(emp_id)}`);
    const vaccs = await response.json();
    
    if (!Array.isArray(vaccs) || vaccs.length === 0) {
      detailsTbody.innerHTML = '<tr><td colspan="4" style="padding:2rem;text-align:center;color:#6c757d;">No vaccination records found</td></tr>';
    } else {
      detailsTbody.innerHTML = vaccs.map(v => {
        const statusClass = v.status === 'Vaccinated' ? 'status-active' : 
                           v.status === 'Deferred' ? 'status-deferred' : 'status-warning';
        return `
          <tr>
            <td>${escapeHtml(v.date || 'N/A')}</td>
            <td>${escapeHtml(v.vaccine_name || '')}</td>
            <td><span class="status-badge ${statusClass}">${escapeHtml(v.status)}</span></td>
            <td>${escapeHtml(v.remarks || '')}</td>
          </tr>
        `;
      }).join('');
    }
    
    modal.style.display = 'block';
  } catch (error) {
    console.error('Load details error:', error);
    detailsTbody.innerHTML = '<tr><td colspan="4" style="color:#dc3545;padding:2rem;">Error loading details</td></tr>';
    modal.style.display = 'block';
  }
};

window.closeEmpDetails = function() {
  getEl('empDetailsModal').style.display = 'none';
};

window.exportReportsCSV = function() {
  if (allReportsEmployees.length === 0) {
    alert('No data to export');
    return;
  }
  
  let csv = 'ID No.,Name,Position,Employment Type,Office,Vaccinated Count,Deferred Count\n';
  allReportsEmployees.forEach(emp => {
    csv += `"${(emp['ID No.'] || '').replace(/"/g, '""')}",`;
    csv += `"${(emp.Name || '').replace(/"/g, '""')}",`;
    csv += `"${(emp.Position || '').replace(/"/g, '""')}",`;
    csv += `"${(emp['Employment Type'] || '').replace(/"/g, '""')}",`;
    csv += `"${(emp.Office || '').replace(/"/g, '""')}",`;
    csv += `${emp.vaccinated_count || 0},`;
    csv += `${emp.deferred_count || 0}\n`;
  });
  
  const blob = new Blob([csv], { type: 'text/csv' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = `vaccination_report_${new Date().toISOString().split('T')[0]}.csv`;
  a.click();
  URL.revokeObjectURL(url);
};

function setupEventListeners() {
  // Search on enter
  const searchEl = getEl('reportsSearch');
  if (searchEl) {
    searchEl.addEventListener('keypress', (e) => {
      if (e.key === 'Enter') window.searchReportsEmployees();
    });
  }
}


function escapeHtml(text) {
  const map = { '&': '&amp;', '<': '<', '>': '>', '"': '"', "'": '&#039;' };
  return text?.replace(/[&<>"']/g, m => map[m]) || '';
}

// Modal close on outside click
document.addEventListener('click', function(event) {
  const modal = getEl('empDetailsModal');
  if (event.target === modal) {
    modal.style.display = 'none';
  }
});

