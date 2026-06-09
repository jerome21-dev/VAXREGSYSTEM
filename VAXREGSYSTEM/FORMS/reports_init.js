// Reports auto-init for main.php frame
(function() {
  'use strict';
  
  function initReports(container = document.getElementById('contentWrapper') || document) {
    console.log('Reports init called in container:', container);
    
    // Load vaccines first
    fetch('get_reports.php?mode=vaccines')
      .then(r => r.json())
      .then(vaccines => {
        const select = container.querySelector('#vaccineFilter');
        if (select && Array.isArray(vaccines)) {
          select.innerHTML = '<option value="">All Vaccines</option>' + 
            vaccines.map(v => `<option value="${v.replace(/"/g, '"')}">${v}</option>`).join('');
        }
      })
      .catch(e => console.error('Vaccines load failed:', e));
    
    // Load main data
    fetch('get_reports.php')
      .then(r => r.json())
      .then(data => {
        const tbody = container.querySelector('#reportsTbody');
        if (!tbody) {
          console.error('No #reportsTbody found');
          return;
        }
        
        const employees = Array.isArray(data.employees) ? data.employees : [];
        const summary = data.summary || {};
        
        // Update stats
        const stats = {
          statTotalEmployees: summary.total_employees || 0,
          statVaccinated: summary.total_vaccinated_records || 0,
          statDeferred: summary.total_deferred_records || 0,
          statGrandTotal: summary.grand_total_records || 0
        };
        Object.entries(stats).forEach(([id, val]) => {
          const el = container.querySelector('#' + id);
          if (el) el.textContent = val;
        });
        
        // Render table
        tbody.innerHTML = employees.map(emp => {
          const vacc = parseInt(emp.vaccinated_count || 0);
          const def = parseInt(emp.deferred_count || 0);
          const rowClass = (vacc + def) > 0 ? (vacc > 0 ? 'vaccinated-row' : 'deferred-row') : '';
          return `
            <tr class="${rowClass}">
              <td>${emp['ID No.'] || ''}</td>
              <td>${emp.Name || ''}</td>
              <td>${emp.Position || 'N/A'}</td>
              <td>${emp['Employment Type'] || 'N/A'}</td>
              <td>${emp.Office || 'N/A'}</td>
              <td><span class="vaccinated-badge">${vacc}</span><span class="deferred-badge">${def}</span></td>
              <td style="text-align:center;">
                <button class="btn-view-details" onclick="showEmpDetails('${emp['ID No.'] || ''}')" title="View details">
                  <i class="fas fa-eye"></i>
                </button>
              </td>
            </tr>
          `;
        }).join('') || '<tr><td colspan="7" style="text-align:center;padding:2rem;color:#6c757d;">No data</td></tr>';
      })
      .catch(e => {
        console.error('Reports load failed:', e);
        const tbody = container.querySelector('#reportsTbody');
        if (tbody) tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:2rem;color:#ff6b6b;">Load error</td></tr>';
      });
  }

  // Modal functions
  window.showEmpDetails = function(emp_id) {
    const modal = document.querySelector('#empDetailsModal');
    if (!modal) return console.warn('No modal');
    
    const tbody = modal.querySelector('#empDetailsTbody');
    const title = modal.querySelector('#empDetailsTitle');
    title.textContent = `Details - ${emp_id}`;
    
    fetch(`get_reports.php?mode=employee_vaccs&emp_id=${encodeURIComponent(emp_id)}`)
      .then(r => r.json())
      .then(vaccs => {
        tbody.innerHTML = vaccs.length ? vaccs.map(v => `
          <tr>
            <td>${v.date || 'N/A'}</td>
            <td>${v.vaccine_name || 'N/A'}</td>
            <td class="${v.status === 'Vaccinated' ? 'status-active' : 'status-deferred'}">${v.status}</td>
            <td>${v.remarks || ''}</td>
          </tr>
        `).join('') : '<tr><td colspan="4">No records</td></tr>';
        modal.style.display = 'block';
      })
      .catch(e => console.error('Details error:', e));
  };

  window.closeEmpDetails = function() {
    const modal = document.querySelector('#empDetailsModal');
    if (modal) modal.style.display = 'none';
  };

  // Expose for main.php
  window.initReportsPage = initReports;
  window.reportsReady = true;
  
  // Auto-init if reports content detected
  if (document.querySelector('#reportsTable')) {
    setTimeout(initReports, 100);
  }

  console.log('Reports init loaded');
})();