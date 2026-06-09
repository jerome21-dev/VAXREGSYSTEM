<?php
session_start();
?>
<link rel="stylesheet" href="../CSS/main.css">
<link rel="stylesheet" href="../CSS/employee.css">
<link rel="stylesheet" href="../CSS/vaccine.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="vaccine_functions.js"></script>

<div class="employee-container">
<div class="employee-header">
    <div style="display:flex;align-items:center;gap:1rem;">
      <i class="fas fa-syringe" style="font-size:2rem;color:#4facfe;"></i>
      <h2>Vaccine Inventory</h2>
    </div>
    <div class="header-actions">
      <div class="search-container">
        <input type="text" id="vaccineSearch" placeholder="Search vaccines...">
        <button class="btn btn-primary" onclick="window.searchVaccines()"><i class="fas fa-search"></i></button>
      </div>
      <button class="btn btn-success" onclick="window.showVaccineAddModal()"><i class="fas fa-plus"></i> Add Vaccine</button>
    </div>
  </div>

  <div class="stats-grid" style="margin-bottom:2rem;">
    <div class="stat-card">
      <i class="fas fa-vials"></i>
      <div><h3 id="statTotalVaccines">0</h3><p>Total Vaccines</p></div>
    </div>
    <div class="stat-card">
      <i class="fas fa-exclamation-triangle"></i>
      <div><h3 id="statLowStock">0</h3><p>Low Stock</p></div>
    </div>
    <div class="stat-card">
      <i class="fas fa-clock"></i>
      <div><h3 id="statExpiring">0</h3><p>Expiring Soon</p></div>
    </div>
  </div>

  <div class="table-container table-scroll">
    <table id="vaccineTable">
      <thead>
        <tr>
          <th>Vaccine Name</th>
          <th>Lot No.</th>
          <th>Quantity</th>
          <th>Unit</th>
          <th>Doses per vial</th>
          <th>Expiry Date</th>
          <th style="text-align:center;">Actions</th>
        </tr>
      </thead>
      <tbody id="vaccineTbody">
        <tr><td colspan="7" style="text-align:center;padding:2rem;color:#6c757d;">🔄 Loading vaccines...</td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Vaccine Add Modal -->
<div id="vaccineAddModal" class="modal modal-wide">
  <div class="modal-content">
    <div class="modal-header">
      <h3><i class="fas fa-plus"></i> Add Vaccine</h3>
      <span class="close" onclick="window.closeVaccineAddModal()">&times;</span>
    </div>
    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
      <form id="vaccineAddForm">
        <div class="form-row">
          <div class="form-group">
            <label>Vaccine Name <span style="color:#ef4444;">*</span></label>
            <input type="text" name="vaccine_name" id="addVaccineName" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Lot No. <span style="color:#ef4444;">*</span></label>
            <input type="text" name="vac_lot" id="addLotNo" class="form-control" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Quantity <span style="color:#ef4444;">*</span></label>
            <input type="number" name="vac_quantity" id="addQuantity" class="form-control" min="0" required>
          </div>
          <div class="form-group">
            <label>Unit <span style="color:#ef4444;">*</span></label>
            <input type="text" name="vac_unit" id="addUnit" class="form-control" placeholder="e.g. doses, vials" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Doses per vial <span style="color:#ef4444;">*</span></label>
            <input type="number" name="vac_doses" id="addDoses" class="form-control" min="1" required>
          </div>
            <div class="form-group">
              <label>Status</label>
              <select name="vac_status" id="addStatus" class="form-control">
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
              </select>
            </div>
          <div class="form-group">
            <label>Expiry Date</label>
            <input type="date" name="expiry_date" id="addExpiry" class="form-control date-picker">
          </div>
        </div>
      </form>
    </div>
    <div class="modal-actions">
      <button type="button" class="btn" style="background:rgba(255,255,255,0.1);color:white;" onclick="window.closeVaccineAddModal()">Cancel</button>
      <button type="button" class="btn btn-success" onclick="window.saveVaccine()"><i class="fas fa-save"></i> Add Vaccine</button>
    </div>
  </div>
</div>

<!-- Vaccine Edit Modal -->
<div id="vaccineEditModal" class="modal modal-wide">
  <div class="modal-content">
    <div class="modal-header">
      <h3><i class="fas fa-edit"></i> Edit Vaccine</h3>
      <span class="close" onclick="window.closeVaccineEditModal()">&times;</span>
    </div>
    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
      <form id="vaccineEditForm">
        <input type="hidden" name="id" id="vaccineEditId">
        <div class="form-row">
          <div class="form-group">
            <label>Vaccine Name <span style="color:#ef4444;">*</span></label>
            <input type="text" name="vaccine_name" id="vaccineEditVaccineName" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Lot No. <span style="color:#ef4444;">*</span></label>
            <input type="text" name="vac_lot" id="vaccineEditLotNo" class="form-control" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Quantity <span style="color:#ef4444;">*</span></label>
            <input type="number" name="vac_quantity" id="vaccineEditQuantity" class="form-control" min="0" required>
          </div>
          <div class="form-group">
            <label>Unit <span style="color:#ef4444;">*</span></label>
            <input type="text" name="vac_unit" id="vaccineEditUnit" class="form-control" placeholder="e.g. doses, vials" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Doses per vial <span style="color:#ef4444;">*</span></label>
            <input type="number" name="vac_doses" id="vaccineEditDoses" class="form-control" min="1" required>
          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="vac_status" id="vaccineEditStatus" class="form-control">
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
            </select>
          </div>
          <div class="form-group">
            <label>Expiry Date</label>
            <input type="date" name="expiry_date" id="vaccineEditExpiry" class="form-control date-picker">
          </div>
        </div>
      </form>
    </div>
    <div class="modal-actions">
      <button type="button" class="btn" style="background:rgba(255,255,255,0.1);color:white;" onclick="window.closeVaccineEditModal()">Cancel</button>
      <button type="button" class="btn btn-success" onclick="window.updateVaccine()"><i class="fas fa-save"></i> Update Vaccine</button>
    </div>
  </div>
</div>

<script>
  // Auto-init on page load
  document.addEventListener('DOMContentLoaded', function() {
    window.initVaccinePage();
  });
</script>
