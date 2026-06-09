<?php
session_start();
?>
<link rel="stylesheet" href="../CSS/main.css">
<link rel="stylesheet" href="../CSS/employee.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="reports_init.js"></script>
<script>
  // Fallback if main.php frame
  if (typeof initReportsPage !== 'function') {
    document.addEventListener('DOMContentLoaded', () => initReportsPage());
  }
</script>
<script src="monitoring_functions.js"></script>

<style>
#reportsTable .vaccinated-row { background-color: rgba(34, 197, 94, 0.15) !important; }
#reportsTable .vaccinated-row:hover { background-color: rgba(34, 197, 94, 0.25) !important; }
#reportsTable .deferred-row { background-color: rgba(239, 68, 68, 0.15) !important; }
#reportsTable .deferred-row:hover { background-color: rgba(239, 68, 68, 0.25) !important; }
#reportsTable .deferred-row:hover { background-color: rgba(239, 68, 68, 0.25) !important; }
.vaccinated-badge { background: rgba(34,197,94,0.2); color: #22c55e; padding: 0.25rem 0.5rem; border-radius: 12px; font-size: 0.85rem; }
.deferred-badge { background: rgba(239,68,68,0.2); color: #ef4444; padding: 0.25rem 0.5rem; margin-left: 0.5rem; border-radius: 12px; font-size: 0.85rem; }
.btn-view-details { background: #10b981; color: white; border: none; padding: 0.5rem; border-radius: 4px; cursor: pointer; font-size: 1rem; }
.btn-view-details:hover { background: #059669; transform: scale(1.05); }
#empDetailsModal table { font-size: 0.9rem; }
.status-active { background: rgba(34,197,94,0.2) !important; color: #22c55e !important; }
.status-warning { background: rgba(251,191,36,0.2) !important; color: #d97706 !important; }
.status-deferred { background: rgba(239,68,68,0.2) !important; color: #ef4444 !important; }
.date-filter-group { display: flex; gap: 1rem; align-items: end; flex-wrap: wrap; }
.date-filter-group .form-group { min-width: 180px; }
</style>

<div class="reports-container employee-container">
  <div class="employee-header">
    <div style="display:flex;align-items:center;gap:1rem;">
      <i class="fas fa-file-alt" style="font-size:2rem;color:#4facfe;"></i>
      <h2>Vaccination Reports</h2>
    </div>
    <div class="header-actions">
      <div class="search-container">
        <input type="text" id="reportsSearch" placeholder="Search employees...">
        <button class="btn btn-primary" onclick="window.searchReportsEmployees()"><i class="fas fa-search"></i></button>
      </div>

      <button class="btn btn-success" onclick="window.exportReportsCSV()"><i class="fas fa-download"></i> Export CSV</button>
    </div>
  </div>



  <div class="stats-grid" style="margin-bottom:2rem;">
    <div class="stat-card">
      <i class="fas fa-users"></i>
      <div><h3 id="statTotalEmployees">0</h3><p>Total Employees</p></div>
    </div>
    <div class="stat-card">
      <i class="fas fa-check-circle"></i>
      <div><h3 id="statVaccinated">0</h3><p>Vaccinated Records</p></div>
    </div>
    <div class="stat-card">
      <i class="fas fa-pause"></i>
      <div><h3 id="statDeferred">0</h3><p>Deferred Records</p></div>
    </div>
    <div class="stat-card">
      <i class="fas fa-chart-bar"></i>
      <div><h3 id="statGrandTotal">0</h3><p>Total Records</p></div>
    </div>
  </div>

  <div class="table-container table-scroll">
    <table id="reportsTable">
      <thead>
        <tr>
          <th>ID No.</th>
          <th>Name</th>
          <th>Position</th>
          <th>Employment Type</th>
          <th>Office</th>
          <th>Vax Received</th>
          <th style="text-align:center;width:80px;">Details</th>
        </tr>
      </thead>
      <tbody id="reportsTbody">
        <tr><td colspan="7" style="text-align:center;padding:2rem;color:#6c757d;">🔄 Loading reports...</td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Employee Details Modal -->
<div id="empDetailsModal" class="modal modal-wide">
  <div class="modal-content">
    <div class="modal-header">
      <h3 id="empDetailsTitle"><i class="fas fa-eye"></i> Vaccination History</h3>
      <span class="close" onclick="window.closeEmpDetails()">&times;</span>
    </div>
    <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
      <div class="table-container">
        <table id="subreportsTable">
          <thead>
            <tr>
              <th>Date</th>
              <th>Vaccine</th>
              <th>Status</th>
              <th>Remarks</th>
            </tr>
          </thead>
          <tbody id="empDetailsTbody">
            <tr><td colspan="4">Loading...</td></tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="modal-actions">
      <button type="button" class="btn btn-primary" onclick="window.closeEmpDetails()">
        <i class="fas fa-times"></i> Close
      </button>
    </div>
  </div>
</div>

<script>
  // Auto-init when DOM ready
  document.addEventListener('DOMContentLoaded', function() {
    window.initReports();
  });
</script>

