(function() {
    'use strict';

    let currentEmployee = null;
    let vaccines = [];
    let allVaccines = [];

    document.addEventListener('DOMContentLoaded', init);

    function init() {
        bindEvents();
        loadVaccines();
        updateStep(1);
    }

    function bindEvents() {
        const lookupBtn = document.getElementById('lookupBtn');
        if (lookupBtn) lookupBtn.addEventListener('click', handleLookup);

        window.lookupEmployee = handleLookup;

        document.getElementById('emp_id').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') handleLookup();
        });
        document.getElementById('lname').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') handleLookup();
        });

        document.getElementById('vaccRegisterForm').addEventListener('submit', handleSubmit);
    }

    async function loadVaccines() {
        try {
            const response = await fetch('get_vaccines.php');
            const data = await response.json();
            if (data.error) throw new Error(data.error);
            allVaccines = data;
            vaccines = data.filter(v => v['Status'] === 'Active');
        } catch (error) {
            showError('Failed to load vaccines: ' + error.message);
        }
    }

    async function handleLookup() {
        const empId = document.getElementById('emp_id').value.trim();
        const lname = document.getElementById('lname').value.trim();

        if (!empId || !lname) {
            showError('Please enter both Employee ID and Last Name.');
            return;
        }

        const btn = document.getElementById('lookupBtn');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Searching...';
        hideError();

        try {
            const formData = new FormData();
            formData.append('emp_id', empId);
            formData.append('lname', lname);

            const response = await fetch('get_employee_by_id_lname.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();

            if (result.success) {
                currentEmployee = result.employee;
                populateEmployeeFields();

                const step1 = document.getElementById('step1') || document.getElementById('step1Content');
                const step2 = document.getElementById('step2') || document.getElementById('step2Content');
                if (step1) step1.style.display = 'none';
                if (step2) step2.style.display = 'block';
                if (step2) step2.scrollIntoView({ behavior: 'smooth' });

                updateStep(2);
            } else {
                showError(result.message);
            }
        } catch (error) {
            showError('Lookup failed: ' + error.message);
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    }

    function populateEmployeeFields() {
        const fields = [
            'emp_id',
            'fname',
            'mname',
            'birthday',
            'address',
            'contact_no',
            'email',
            'position',
            'emp_type',
            'office_unit'
        ];

        fields.forEach(field => {
            const el = document.getElementById(field);
            if (el && currentEmployee[field]) {
                el.value = currentEmployee[field];
                el.classList.add('auto-filled');
            }
        });

        document.getElementById('lname')?.classList.add('auto-filled');
    }

    window.goToStep1 = function() {
        document.querySelectorAll('.form-section').forEach(s => (s.style.display = 'none'));
        document.getElementById('step1').style.display = 'block';
        updateStep(1);
    };

    window.goToStep2 = function() {
        document.querySelectorAll('.form-section').forEach(s => (s.style.display = 'none'));
        document.getElementById('step2').style.display = 'block';
        updateStep(2);
    };

    window.goToStep3 = function() {
        // Collect updated employee data before submitting
        const fields = ['fname', 'mname', 'birthday', 'address', 'contact_no', 'email', 'position', 'emp_type', 'office_unit'];
        fields.forEach(field => {
            const el = document.getElementById(field);
            if (el && el.value !== '') {
                currentEmployee[field] = el.value;
            }
        });

        document.querySelectorAll('.form-section').forEach(s => (s.style.display = 'none'));
        document.getElementById('step3').style.display = 'block';
        updateStep(3);
        document.getElementById('step3').scrollIntoView({ behavior: 'smooth' });
    };

    async function updateEmployeeRecord() {
        if (!currentEmployee || !currentEmployee.emp_id) {
            throw new Error('Employee details not loaded. Please lookup employee first.');
        }

        const payload = {
            original_emp_id: currentEmployee.emp_id,
            emp_id: currentEmployee.emp_id,
            lname: currentEmployee.lname,
            fname: currentEmployee.fname,
            mname: currentEmployee.mname || '',
            birthday: currentEmployee.birthday,
            address: currentEmployee.address,
            // Optional fields - allow blank and store as ""
            contact_no: currentEmployee.contact_no ?? '',
            email: currentEmployee.email ?? '',
            position: currentEmployee.position,
            emp_type: currentEmployee.emp_type,
            office_unit: currentEmployee.office_unit,
            // Register page does not include emp_status input, so keep existing (or default Active)
            emp_status: currentEmployee.emp_status || 'Active'
        };

        // Validate required fields client-side (server will validate too)
        const requiredKeys = ['emp_id', 'lname', 'fname', 'birthday', 'address', 'position', 'emp_type', 'office_unit'];
        const missing = requiredKeys.filter(k => payload[k] === undefined || payload[k] === null || payload[k] === '');
        if (missing.length) {
            throw new Error('Missing employee fields: ' + missing.join(', '));
        }

        // Ensure optional fields always exist as strings
        payload.contact_no = (payload.contact_no ?? '').toString();
        payload.email = (payload.email ?? '').toString();

        const formData = new FormData();
        Object.keys(payload).forEach(k => formData.append(k, payload[k]));

        const response = await fetch('edit_employee.php', {
            method: 'POST',
            body: formData
        });

        let result;
        try {
            result = await response.json();
        } catch (e) {
            throw new Error('Server returned an unexpected response while updating employee.');
        }

        if (!response.ok || !result || !result.success) {
            throw new Error(result?.message || 'Failed to update employee.');
        }

        return result;
    }

    async function handleSubmit(e) {
        e.preventDefault();

        const vacId = document.getElementById('vac_id').value;
        const vaxDate = document.getElementById('vax_date').value;

        if (!vacId || !vaxDate) {
            showError('Please select a vaccine and vaccination date.');
            return;
        }

        const formData = new FormData(e.target);

        // Backward compatibility: keep any previous employee payload
        Object.keys(currentEmployee || {}).forEach(key => {
            formData.append('employee[' + key + ']', currentEmployee[key]);
        });

        const btn = e.target.querySelector('.btn');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Registering...';

        try {
            const vacIdText = document.getElementById('vac_id')?.selectedOptions?.[0]?.textContent || 'this vaccine';
            const confirmation = await Swal.fire({
                icon: 'question',
                title: 'Confirm Registration',
                html: `You are about to register <b>${vacIdText}</b> for <b>${vaxDate}</b>.`,
                showCancelButton: true,
                confirmButtonText: 'Confirm',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            });

            if (!confirmation.isConfirmed) {
                btn.disabled = false;
                btn.innerHTML = originalText;
                return;
            }

            // 1) Update employee first (so employee table is updated on registration click)
            await updateEmployeeRecord();

            // 2) Insert vaccination record
            const response = await fetch('add_vaccination.php', {
                method: 'POST',
                body: formData
            });

            let result;
            try {
                result = await response.json();
            } catch (err) {
                showError('Server returned an unexpected response. Please try again.');
                return;
            }

            if (response.ok && result && result.success) {
                showSuccess(result.message);

                // certificate (best-effort UI)
                try {
                    const certEmpIdEl = document.getElementById('certificateEmpId');
                    const certFullNameEl = document.getElementById('certificateFullName');
                    const certVaxDateEl = document.getElementById('certificateVaxDate');
                    const certVaxStatusEl = document.getElementById('certificateVaxStatus');
                    const statusPill = document.getElementById('certificateStatusPill');

                    const empId = currentEmployee?.emp_id || document.getElementById('emp_id')?.value || '-';
                    const fname = currentEmployee?.fname || document.getElementById('fname')?.value || '';
                    const mname = currentEmployee?.mname || document.getElementById('mname')?.value || '';
                    const lname = document.getElementById('lname')?.value || currentEmployee?.lname || '';
                    const fullName = [fname, mname, lname].filter(Boolean).join(' ').trim();

                    const vaxDate = document.getElementById('vax_date')?.value || '-';

                    const vacSelect = document.getElementById('vac_id');
                    const vacOptionText = vacSelect?.selectedOptions?.[0]?.textContent || '';

                    const vaxStatus = 'Pending';
                    const vaxText = `${vaxStatus}${vacOptionText ? ' - ' + vacOptionText : ''}`;

                    if (certEmpIdEl) certEmpIdEl.textContent = empId;
                    if (certFullNameEl) certFullNameEl.textContent = fullName || '-';
                    if (certVaxDateEl) certVaxDateEl.textContent = vaxDate;
                    if (certVaxStatusEl) certVaxStatusEl.textContent = vaxText;

                    const certStatusText = document.getElementById('certificateStatusText');
                    if (certStatusText) certStatusText.textContent = vaxStatus;

                    if (statusPill) {
                        statusPill.classList.remove('cert-status-pending', 'cert-status-success', 'cert-status-failed');
                        statusPill.classList.add('cert-status-pending');
                    }

                    const backdrop = document.getElementById('certificateBackdrop');
                    if (backdrop) backdrop.style.display = 'flex';
                } catch (err) {
                    // UI best-effort
                }

                document.getElementById('vaccRegisterForm').reset();
                currentEmployee = null;
                updateStep(1);
            } else {
                showError(result?.message || 'Registration failed.');
            }
        } catch (error) {
            showError('Registration failed: ' + error.message);
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    }

    function updateStep(activeStep) {
        document.querySelectorAll('.step').forEach((step, index) => {
            step.className = 'step';
            if (index + 1 < activeStep) {
                step.classList.add('complete');
            } else if (index + 1 === activeStep) {
                step.classList.add('active');
            }
        });
    }

    window.updateStep = updateStep;

    function showError(message) {
        const errorEl = document.getElementById('errorMsg');
        if (errorEl) {
            errorEl.textContent = message;
            errorEl.style.display = 'block';
            errorEl.scrollIntoView({ behavior: 'smooth' });
        }

        Swal.fire({
            icon: 'error',
            title: 'Registration Failed',
            text: message || 'Please try again.',
            confirmButtonText: 'OK'
        });
    }

    function hideError() {
        const errorEl = document.getElementById('errorMsg');
        if (errorEl) errorEl.style.display = 'none';
    }

    function showSuccess(message) {
        const successEl = document.getElementById('successMsg');
        if (successEl) {
            successEl.textContent = message;
            successEl.style.display = 'block';
        }

        Swal.fire({
            icon: 'success',
            title: 'Registration Successful!',
            text: 'Your vaccination request is now Pending. Check with admin for updates.',
            confirmButtonText: 'Done',
            timer: 5000
        });
    }

    // Legacy global functions that may be called from inline onclicks
    window.goToStep3 = window.goToStep3;
    window.goToStep2 = window.goToStep2;
    window.goToStep1 = window.goToStep1;

    window.openManualEmployeeRegister = function() {
        window.location.href = 'employee_manual_register.php';
    };

})();


