(function(){
  'use strict';

  document.addEventListener('DOMContentLoaded', () => {
    const checkbox = document.getElementById('useTempId');
    if (checkbox) checkbox.addEventListener('change', onTempIdToggle);

    const form = document.getElementById('manualEmployeeForm');
    if (form) form.addEventListener('submit', onManualSubmit);

    // keep emp_id editable state in sync
    if (checkbox) onTempIdToggle({ target: checkbox });
  });

  async function onTempIdToggle(e){
    const checked = !!e.target.checked;
    const empIdInput = document.getElementById('manual_emp_id');
    const empIdHidden = document.getElementById('manual_emp_id_hidden');

    if (!empIdInput || !empIdHidden) return;

    if (!checked){
      empIdInput.disabled = false;
      empIdInput.classList.remove('auto-filled');
      empIdHidden.value = '';
      return;
    }

    // Generate temp ID via backend (auto-increments per session + per checkbox click)
    empIdInput.disabled = true;
    empIdInput.classList.add('auto-filled');

    empIdInput.value = 'Generating...';
    try{
      const res = await fetch('generate_temp_emp_id.php', { method: 'POST' });
      const data = await res.json();
      if (!data.success) throw new Error(data.message || 'Temp ID generation failed');

      empIdInput.value = data.emp_id;
      empIdHidden.value = data.emp_id;
    }catch(err){
      empIdInput.value = '';
      empIdHidden.value = '';
      alert(err.message || 'Temp ID generation failed');
      if (checkbox = document.getElementById('useTempId')) checkbox.checked = false;
    }
  }

  async function onManualSubmit(e){
    e.preventDefault();

    const checkbox = document.getElementById('useTempId');
    const empIdInput = document.getElementById('manual_emp_id');
    const empIdHidden = document.getElementById('manual_emp_id_hidden');

    const payload = new FormData();

    // Collect required fields
    const requiredIds = [
      'manual_emp_status',
      'manual_lname',
      'manual_fname',
      'manual_birthday',
      'manual_address',
      'manual_position',
      'manual_emp_type',
      'manual_office_unit',
    ];

    for (const id of requiredIds) {
      const el = document.getElementById(id);
      payload.append(el.name, el.value);
    }

    // Optional fields
    const optionalIds = [
      'manual_contact_no',
      'manual_email',
      'manual_mname',
      'manual_ename'
    ];
    for (const id of optionalIds) {
      const el = document.getElementById(id);
      payload.append(el.name, el.value);
    }

    // Emp ID logic
    let empId = empIdInput?.value || '';
    if (checkbox && checkbox.checked) empId = empIdHidden?.value || '';
    payload.append('emp_id', empId);

    // Basic validation
    if (!empId) return Swal.fire({ icon:'error', title:'Missing Employee ID', text:'Please provide or generate an Employee ID.' });

    const confirm = await Swal.fire({
      icon: 'question',
      title: 'Confirm Registration',
      text: 'You are about to register this employee. Continue?',
      showCancelButton: true,
      confirmButtonText: 'Confirm',
      cancelButtonText: 'Cancel',
      reverseButtons: true
    });

    if (!confirm.isConfirmed) return;

    const submitBtn = document.getElementById('manualSaveBtn');
    const originalText = submitBtn ? submitBtn.innerHTML : '';
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    }

    try{
      const res = await fetch('add_employee_manual.php', { method:'POST', body: payload });
      const data = await res.json();

      if (!res.ok || !data.success) {
        throw new Error(data.message || 'Employee registration failed');
      }

      await Swal.fire({
        icon:'success',
        title:'Employee registered!',
        text: 'You can now go back to vaccination registration.',
        timer: 2500,
        showConfirmButton: false
      });

      // Redirect to vaccination registration
      window.location.href = 'employee_vacc_register.php';
    }catch(err){
      Swal.fire({ icon:'error', title:'Registration failed', text: err.message || 'Please try again.' });
    }finally{
      if (submitBtn){
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
      }
    }
  }
})();

