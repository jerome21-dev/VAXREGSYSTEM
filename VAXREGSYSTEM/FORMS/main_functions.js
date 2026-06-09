// NOTE: Do not cache PHP session values into JS here.
// The dashboard content is dynamically rendered when you click the sidebar,
// so we read the username from the DOM / session at render-time.

function getWelcomeName() {
    // Try to reuse the already-rendered welcome header from main.php / previous dashboard render
    // It may or may not be inside `.main-content` depending on how the page was swapped.
    const existing = document.querySelector('#contentWrapper h1') || document.querySelector('.main-content h1');

    if (existing) {
        const text = existing.textContent || '';
        // Expect: "Welcome to TGHVMS Dashboard, <name>!"
        const m = text.match(/Welcome to TGHVMS Dashboard,\s*(.*?)!/i);
        if (m && m[1]) return m[1].trim();
    }

    return 'User';
}



function handleLogout() {
    Swal.fire({
        title: 'Are you sure?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Logout'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'main.php?logout=1';
        }
    });
}

// Page loader
async function loadPageContent(page) {
    const contentWrapper = document.getElementById('contentWrapper');
    if (!contentWrapper) return;
    
    contentWrapper.innerHTML = '<div class="loading" style="padding:4rem;text-align:center;font-size:1.2rem;">Loading ' + page + '...</div>';
    
    if (page === 'account') {
        // Account is embedded inside main.php under #accountContainer
        // IMPORTANT: do NOT move DOM nodes around (appendChild). It breaks state when navigating away/back.
        const accountContainer = document.getElementById('accountContainer');
        if (!accountContainer) {
            contentWrapper.innerHTML = '<div style="padding:4rem;text-align:center;color:#dc3545;">Account container not found.</div>';
            return;
        }

        // Render a fresh copy of the embedded account markup
        const embedded = accountContainer.firstElementChild;
        if (!embedded) {
            contentWrapper.innerHTML = '<div style="padding:4rem;text-align:center;color:#dc3545;">Account markup not found.</div>';
            return;
        }

        contentWrapper.innerHTML = '';
        contentWrapper.appendChild(embedded.cloneNode(true));

        // restore default section visibility
        const sectionEdit = contentWrapper.querySelector('#sectionEditProfile');
        const sectionPass = contentWrapper.querySelector('#sectionChangePassword');
        if (sectionEdit && sectionPass) {
            sectionEdit.style.display = 'block';
            sectionPass.style.display = 'none';
        }

        // Re-wire toggle buttons (because we cloned the markup)
        const btnEditProfile = contentWrapper.querySelector('#btnEditProfile');
        const btnChangePassword = contentWrapper.querySelector('#btnChangePassword');
        if (btnEditProfile && btnChangePassword && sectionEdit && sectionPass) {
            btnEditProfile.addEventListener('click', () => {
                sectionEdit.style.display = 'block';
                sectionPass.style.display = 'none';
            });
            btnChangePassword.addEventListener('click', () => {
                sectionEdit.style.display = 'none';
                sectionPass.style.display = 'block';
            });
        }

        return;
    }

    if (page === 'dashboard') {
        // Always pull welcome name from server-side session to avoid stale/blank values
        let welcomeName = 'User';
        try {
            const resp = await fetch('get_welcome.php', { cache: 'no-store' });
            if (resp.ok) {
                const data = await resp.json();
                if (data && data.success && data.welcome_name) welcomeName = data.welcome_name;
            }
        } catch (e) {
            // ignore; fallback remains 'User'
        }

        contentWrapper.innerHTML = `
            <div class="dashboard-card">
                <h1>Welcome to TGHVMS Dashboard, ` + welcomeName + `!</h1>

                <div class="stats-grid">
                    <div class="stat-card">
                        <i class="fas fa-users"></i>
                        <div><h3 id="dashTotalEmployees">Loading...</h3><p>Total Employees</p></div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-syringe"></i>
                        <div><h3 id="dashTotalVaccines">Loading...</h3><p>Total Vaccines</p></div>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-chart-line"></i>
                        <div><h3 id="dashComplianceRate">Loading...</h3><p>Overall Compliance</p></div>
                    </div>
                </div>

                <div class="dashboard-vaccine-charts" style="margin-top:2rem;">
                    <h2 style="font-size:1.2rem;margin-bottom:1rem;">Per Vaccine Vaccinated vs Deferred</h2>
                    <div id="dashVaccineChartsGrid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.25rem;"></div>
                </div>
            </div>
        `;

        // Totals + compliance (overall) from get_reports.php
        try {
            fetch('get_dashboard_summary.php', { cache: 'no-store' })
                .then(r => r.json())
                .then(res => {
                    console.log('[DashboardSummary]', res);
                    if (!res || !res.success) return;
                    const s = res.summary || {};
                    const elEmp = document.getElementById('dashTotalEmployees');
                    const elVac = document.getElementById('dashTotalVaccines');
                    const elComp = document.getElementById('dashComplianceRate');
                    if (elEmp) elEmp.textContent = s.total_employees ?? 0;
                    if (elVac) elVac.textContent = s.total_vaccines ?? 0;


                    const den = (s.total_vaccinated_records ?? 0) + (s.total_deferred_records ?? 0);
                    const comp = den > 0 ? ((s.total_vaccinated_records / den) * 100) : 0;
                    if (elComp) elComp.textContent = comp.toFixed(2) + '%';
                });
        } catch (e) {}


        // Per-vaccine breakdown for charts + compliance rate
        try {
            fetch('get_dashboard_vaccine_stats.php', { cache: 'no-store' })
                .then(r => r.json())
                .then(res => {
                    if (!res || !res.success || !Array.isArray(res.vaccines)) return;
                    const grid = document.getElementById('dashVaccineChartsGrid');
                    if (!grid) return;

                    grid.innerHTML = '';

                    // Prepare per-vaccine cards (simple text + optional Chart.js if present)
                    res.vaccines.forEach(v => {
                        const name = v.vaccine_name || '';
                        const vaccinated = Number(v.vaccinated_count || 0);
                        const deferred = Number(v.deferred_count || 0);
                        const comp = Number(v.compliance_rate || 0);
                        const card = document.createElement('div');
                        card.className = 'dashboard-card';
                        card.style.padding = '1.25rem';

                        card.innerHTML = `
                            <h3 style="margin:0 0 .75rem 0; font-size:1rem;">${name}</h3>
                            <p style="margin:.25rem 0;">Compliance: <b>${comp}%</b></p>
                            <div style="display:flex; gap:1rem; align-items:center; margin-top:.75rem;">
                                <div style="flex:1;">
                                    <p style="margin:0;">Vaccinated: <b style="color:#22c55e;">${vaccinated}</b></p>
                                    <p style="margin:.35rem 0 0 0;">Deferred: <b style="color:#ef4444;">${deferred}</b></p>
                                </div>
                                <div style="flex:1; min-width:140px;">
                                    <canvas height="90" id="chart_${name.replace(/[^a-zA-Z0-9_]/g,'_')}"></canvas>
                                </div>
                            </div>
                        `;
                        grid.appendChild(card);

                        // Render chart if Chart.js is already available on page
                        if (window.Chart && window.Chart.Chart) {
                            const canvas = card.querySelector('canvas');
                            const ctx = canvas.getContext('2d');
                            // eslint-disable-next-line no-new
                            new window.Chart(ctx, {
                                type: 'bar',
                                data: {
                                    labels: ['Vaccinated', 'Deferred'],
                                    datasets: [{
                                        data: [vaccinated, deferred],
                                        backgroundColor: ['rgba(34,197,94,0.6)','rgba(239,68,68,0.6)'],
                                        borderColor: ['rgba(34,197,94,1)','rgba(239,68,68,1)'],
                                        borderWidth: 1
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    plugins: { legend: { display: false } },
                                    scales: {
                                        y: { beginAtZero: true }
                                    }
                                }
                            });
                        }
                    });
                });
        } catch (e) {}

        return;

    }

    try {
        const response = await fetch(page + '.php');
        if (response.ok) {
            contentWrapper.innerHTML = await response.text();
            // Employee auto-setup with search functionality
        if (page === 'employee') {
                setTimeout(() => {
                    if (typeof window.loadEmployees === 'function') {
                        window.loadEmployees(contentWrapper);
                    }
                    // Setup search functionality
                    setupEmployeeSearch(contentWrapper);
                }, 300);
            } else if (page === 'vaccine') {
                setTimeout(() => {
                    if (typeof window.initVaccinePage === 'function') {
                        window.initVaccinePage(contentWrapper);
                    }
                }, 300);
            } else if (page === 'monitoring') {
                // Preload monitoring_functions.js
                if (!window.initMonitoringPage) {
                    const script = document.createElement('script');
                    script.src = 'monitoring_functions.js';
                    script.onload = () => {
                        setTimeout(() => {
                            if (typeof window.initMonitoringPage === 'function') {
                                window.initMonitoringPage(contentWrapper);
                            } else {
                                console.warn('initMonitoringPage not available');
                            }
                        }, 100);
                    };
                    script.onerror = () => {
                        console.error('Failed to load monitoring_functions.js');
                    };
                    document.head.appendChild(script);
                } else {
                    // Already loaded
                    setTimeout(() => {
                        if (typeof window.initMonitoringPage === 'function') {
                            window.initMonitoringPage(contentWrapper);
                        }
                    }, 100);
                }
            } else if (page === 'reports') {
                // Full reports support with filtering
                const script = document.createElement('script');
                script.src = 'reports_init.js';
                script.onload = () => {
                    setTimeout(() => {
                        if (typeof window.initReportsPage === 'function') {
                            window.initReportsPage(contentWrapper);
                        }
                    }, 100);
                };
                script.onerror = () => {
                    console.error('Failed to load reports_init.js');
                };
                document.head.appendChild(script);
            }

        } else {
            contentWrapper.innerHTML = '<div style="padding:4rem;text-align:center;color:#dc3545;">Failed to load ' + page + '</div>';
        }
    } catch (e) {
        contentWrapper.innerHTML = '<div style="padding:4rem;text-align:center;color:#dc3545;">Error: ' + e.message + '</div>';
    }
}

// Navigation
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.nav-item:not(.logout-btn)').forEach(item => {
        item.addEventListener('click', async e => {
            e.preventDefault();
            document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
            item.classList.add('active');
            const page = item.dataset.page;
            await loadPageContent(page);
        });
    });
});

window.showAddModal = function(container = document.getElementById('contentWrapper')) {
    const addModal = container.querySelector('#addModal');
    if (addModal) {
        addModal.style.display = 'block';
        return;
    }
    // Fallback - reload employee to show modal
    loadPageContent('employee');
    setTimeout(() => window.showAddModal(container), 300);
};

window.closeAddModal = function(container = document.getElementById('contentWrapper')) {
    const addModal = container.querySelector('#addModal');
    if (addModal) {
        addModal.style.display = 'none';
    }
    const form = container.querySelector('#addForm');
    if (form) form.reset();
};

// Helper functions for container scope
window.getContainer = function() {
    return document.getElementById('contentWrapper') || document;
};

window.getEl = function(container, id) {
    return (container || document).querySelector('#' + id);
};

window.saveEmployee = async function(container = getContainer()) {
    const result = await Swal.fire({
        title: 'Save New Employee?',
        text: 'Create this employee in database?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Save',
        confirmButtonColor: '#4facfe'
    });
    if (!result.isConfirmed) return;
    
    const form = getEl(container, 'addForm');
    if (!form) {
        console.error('Form #addForm not found in container');
        return;
    }
    const formData = new FormData(form);
    try {
        const response = await fetch('add_employee.php', { method: 'POST', body: formData });
        const result2 = await response.json();
        if (result2.success) {
            Swal.fire('Success', result2.message, 'success');
            closeAddModal(container);
            if (typeof loadEmployees === 'function') loadEmployees(container);
        } else {
            Swal.fire('Error', result2.message, 'error');
        }
    } catch (err) {
        Swal.fire('Error', 'Network/DB Error: ' + err.message, 'error');
        console.error(err);
    }
};

// Edit Employee Modal functions
window.showEditModal = function(container = getContainer()) {
    const editModal = getEl(container, 'editModal');
    if (editModal) editModal.style.display = 'block';
};

window.closeEditModal = function(container = getContainer()) {
    const editModal = getEl(container, 'editModal');
    if (editModal) editModal.style.display = 'none';
    const form = getEl(container, 'editForm');
    if (form) form.reset();
};

window.editEmployee = async function(emp_id, container = getContainer()) {
    if (!emp_id) return alert('No employee ID');
    try {
        const response = await fetch('get_employees.php');
        const employees = await response.json();
        const emp = employees.find(e => (e['ID No.'] || e.emp_id) === emp_id);
        if (!emp) return alert('Employee not found');
        
        getEl(container, 'editOriginalId').value = emp['ID No.'] || emp.emp_id || '';
        getEl(container, 'editEmpId').value = emp['ID No.'] || emp.emp_id || '';
        getEl(container, 'editLname').value = emp.lname || emp['Last Name'] || '';
        getEl(container, 'editFname').value = emp.fname || emp['First Name'] || '';
        getEl(container, 'editMname').value = emp.mname || '';
        getEl(container, 'editEname').value = emp.ename || '';
        getEl(container, 'editBirthday').value = emp.birthday || emp.Birthday || '';
        getEl(container, 'editAddress').value = emp.address || emp.Address || '';
        getEl(container, 'editContact').value = emp.contact_no || emp.Contact || '';
        getEl(container, 'editEmail').value = emp.email || emp.Email || '';
        getEl(container, 'editPosition').value = emp.position || emp.Position || '';
        getEl(container, 'editEmpType').value = emp.emp_type || emp['Employment Type'] || 'Permanent';
        getEl(container, 'editOffice').value = emp.office_unit || emp['Office Unit'] || emp.Office || '';
        getEl(container, 'editStatus').value = emp.emp_status || emp.Status || 'Active';
        
        showEditModal(container);
    } catch (err) {
        alert('Error loading employee: ' + err.message);
    }
};

window.searchEmployees = function(container = document.getElementById('contentWrapper')) {
    const input = window.getEl(container, 'empSearch');
    const value = (input ? input.value : '').toLowerCase().trim();
    const tbody = window.getEl(container, 'empTbody');
    if (!tbody) return;
    
    const rows = tbody.querySelectorAll('tr');
    let visibleCount = 0;
    rows.forEach(row => {
        const rowText = row.textContent.toLowerCase();
        const matches = rowText.includes(value);
        row.style.display = matches ? '' : 'none';
        if (matches) visibleCount++;
    });
    
    // Optional: Update a counter for visible results
    console.log(`Found ${visibleCount} matching employees`);
};

function setupEmployeeSearch(container = document.getElementById('contentWrapper')) {
    const searchInput = window.getEl(container, 'empSearch');
    if (!searchInput) {
        console.warn('No search input found');
        return;
    }
    
    // Remove existing listeners if any
    const newInput = searchInput.cloneNode(true);
    searchInput.parentNode.replaceChild(newInput, searchInput);
    
    let timeout;
    newInput.addEventListener('input', function() {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            window.searchEmployees(container);
        }, 300); // Debounced real-time search
    });
    
    // Button click
    const searchButton = newInput.nextElementSibling?.querySelector('button[onclick="window.searchEmployees()"]');
    if (searchButton) {
        searchButton.onclick = () => window.searchEmployees(container);
    }
    
    console.log('Employee search setup complete');
}

window.updateEmployee = async function(container = getContainer()) {
    const form = getEl(container, 'editForm');
    if (!form) return console.error('Edit form not found');
    const formData = new FormData(form);
    try {
        const response = await fetch('edit_employee.php', { method: 'POST', body: formData });
        const result = await response.json();
        if (result.success) {
            Swal.fire('Success', result.message, 'success');
            window.closeEditModal(container);
            if (typeof window.loadEmployees === 'function') window.loadEmployees(container);
        } else {
            Swal.fire('Error', result.message, 'error');
        }
    } catch (err) {
        Swal.fire('Error', 'Network/DB Error: ' + err.message, 'error');
    }
};

