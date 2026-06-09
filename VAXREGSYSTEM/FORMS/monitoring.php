<?php
session_start();
?>
<link rel="stylesheet" href="../CSS/main.css">
<link rel="stylesheet" href="../CSS/employee.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="monitoring_functions.js"></script>

<style>
#monTable .deferred-row {
  background-color: rgba(239, 68, 68, 0.15) !important;
}
#monTable .deferred-row:hover {
  background-color: rgba(239, 68, 68, 0.25) !important;
}
#monTable .vaccinated-row {
  background-color: rgba(34, 197, 94, 0.15) !important;
}
#monTable .vaccinated-row:hover {
  background-color: rgba(34, 197, 94, 0.25) !important;
}
#monTable .pending-row {
  background-color: rgba(251, 191, 36, 0.15) !important;
}
#monTable .pending-row:hover {
  background-color: rgba(251, 191, 36, 0.25) !important;
}
#monTable .status-active {
  background: rgba(34, 197, 94, 0.2) !important;
  color: #22c55e !important;
}
#monTable .status-warning {
  background: rgba(251, 191, 36, 0.2) !important;
  color: #d97706 !important;
}
#monTable .status-deferred {
  background: rgba(239, 68, 68, 0.2) !important;
  color: #ef4444 !important;
}
.btn-update {
  background: #4facfe !important;
  color: white !important;
  border: none;
  padding: 0.5rem;
  border-radius: 4px;
  cursor: pointer;
  font-size: 1rem;
}
.btn-update:hover {
  background: #3b9ad6 !important;
  transform: scale(1.05);
}
#updateModal .form-group textarea {
  resize: vertical;
  min-height: 80px;
}
</style>

<div class="monitoring-container employee-container">
  <div class="employee-header">
    <div style="display:flex;align-items:center;gap:1rem;">
      <i class="fas fa-chart-line" style="font-size:2rem;color:#4facfe;"></i>
      <h2>Monitoring Dashboard</h2>
    </div>
    <div class="header-actions">
      <div class="search-container">
        <input type="text" id="monSearch" placeholder="Search monitoring records...">
        <button class="btn btn-primary" onclick="window.searchMonitoring()"><i class="fas fa-search"></i></button>
      </div>
      <div class="filter-buttons">
        <button class="filter-btn active" onclick="window.filterMonitoring('all')" id="filter-all"><i class="fas fa-list"></i> All</button>
        <button class="filter-btn" onclick="window.filterMonitoring('pending')" id="filter-pending"><i class="fas fa-clock"></i> Pending</button>
        <button class="filter-btn" onclick="window.filterMonitoring('vaccinated')" id="filter-vaccinated"><i class="fas fa-check-circle"></i> Vaccinated</button>
        <button class="filter-btn" onclick="window.filterMonitoring('deferred')" id="filter-deferred"><i class="fas fa-pause"></i> Deferred</button>
      </div>
      <button class="btn btn-success" onclick="window.showRegisterModal()"><i class="fas fa-plus"></i> Register</button>
    </div>
  </div>

  <div class="stats-grid" style="margin-bottom:2rem;">
    <div class="stat-card">
      <i class="fas fa-percentage"></i>
      <div><h3 id="statCompliance">0%</h3><p>Compliance Rate</p></div>
    </div>
    <div class="stat-card">
      <i class="fas fa-calendar-day"></i>
      <div><h3 id="statDosesToday">0</h3><p>Doses Today</p></div>
    </div>
    <div class="stat-card">
      <i class="fas fa-exclamation-triangle"></i>
      <div><h3 id="statPendingAction">0</h3><p>Pending Action</p></div>
    </div>
  </div>

  <div class="table-container table-scroll">
    <table id="monTable">
      <thead>
        <tr>
          <th>ID No.</th>
          <th>Name</th>
          <th>Vaccine</th>
          <th>Date</th>
          <th>Status</th>
          <th style="text-align:center;">Actions</th>
        </tr>
      </thead>
      <tbody id="monTbody">
        <tr><td colspan="6" style="text-align:center;padding:2rem;color:#6c757d;">🔄 Loading monitoring data...</td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Register Vaccination Modal -->
<div id="registerModal" class="modal modal-wide">
  <div class="modal-content">
    <div class="modal-header">
      <h3><i class="fas fa-syringe"></i> Register Vaccination</h3>
      <span class="close" onclick="window.closeRegisterModal()">&times;</span>
    </div>
    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
      <form id="registerForm">
        <input type="hidden" id="selectedEmpId">
        <input type="hidden" id="selectedVacId">
        
        <div class="form-row">
          <div class="form-group">
            <label>Employee <span style="color:#ef4444;">*</span></label>
            <input type="text" id="empInput" list="empList" class="form-control" placeholder="Type ID No. or Name to search" required>
            <datalist id="empList"></datalist>
          </div>
          <div class="form-group">
            <label>Vaccine <span style="color:#ef4444;">*</span></label>
            <input type="text" id="vacInput" list="vacList" class="form-control" placeholder="Type Vaccine ID or Name" required>
            <datalist id="vacList"></datalist>
          </div>
        </div>
        
        <div class="form-row">
          <div class="form-group">
            <label>Date <span style="color:#ef4444;">*</span></label>
            <input type="date" id="dateInput" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Status</label>
            <input type="text" id="statusInput" class="form-control" value="Pending" readonly style="background:rgba(34,197,94,0.2); color:#22c55e;">
          </div>
        </div>
      </form>
    </div>
    <div class="modal-actions">
      <button type="button" class="btn" style="background:rgba(255,255,255,0.1);color:white;" onclick="window.closeRegisterModal()">Cancel</button>
      <button type="button" class="btn btn-success" onclick="window.saveVaccinationRegistration()"><i class="fas fa-save"></i> Register Vaccination</button>
    </div>
  </div>
</div>

<!-- Update Status Modal -->
<div id="updateModal" class="modal modal-wide">
  <div class="modal-content">
    <div class="modal-header">
      <h3><i class="fas fa-sync-alt"></i> Update Status</h3>
      <span class="close" onclick="window.closeUpdateModal()">&times;</span>
    </div>
    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
      <form id="updateForm">
        <input type="hidden" id="updateVaxId">
        <div class="form-row">
          <div class="form-group">
            <label>ID No.</label>
            <input type="text" id="updateIdNo" class="form-control" readonly>
          </div>
          <div class="form-group">
            <label>Name</label>
            <input type="text" id="updateName" class="form-control" readonly>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Vaccine</label>
            <input type="text" id="updateVaccine" class="form-control" readonly>
          </div>
          <div class="form-group">
            <label>Date</label>
            <input type="text" id="updateDate" class="form-control" readonly>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Status <span style="color:#ef4444;">*</span></label>
            <select id="updateStatus" class="form-control" required onchange="window.toggleReasonField()">
              <option value="Pending">Pending</option>
              <option value="Deferred">Deferred</option>
              <option value="Vaccinated">Vaccinated</option>
            </select>
          </div>
          <div class="form-group">
            <label>Reason (required for Deferred)</label>
            <textarea id="updateRemarks" class="form-control" rows="3" disabled placeholder="Enter deferral reason (e.g., medical condition, scheduling issue)..."></textarea>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-actions">
      <button type="button" class="btn" onclick="window.closeUpdateModal()">Cancel</button>
      <button type="button" class="btn btn-primary" onclick="window.saveUpdateStatus()"><i class="fas fa-save"></i> Update Status</button>
    </div>
  </div>
</div>

