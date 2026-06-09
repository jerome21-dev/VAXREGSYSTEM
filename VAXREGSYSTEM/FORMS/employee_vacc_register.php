<?php
// Public employee vaccination self-registration form - EXACT login.php style
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Vaccination Registration</title>
    <link rel="stylesheet" href="../CSS/login.css">
    <link rel="stylesheet" href="../CSS/vacc_certificate.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Login-style centered modal container */
        .register-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            animation: fadeIn 0.3s ease-out;
        }

.register-modal {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.3);
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            max-height: 90vh;
            margin: 0 auto;
            position: relative;
            animation: slideUp 0.4s ease-out;
            overflow-y: auto;
        }

        .register-modal::-webkit-scrollbar {
            width: 6px;
        }

        .register-modal::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
        }

        .register-modal::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 10px;
        }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

        .register-logo {
            display: block;
            margin: 0 auto 1.5rem;
            max-width: 120px;
            height: auto;
        }

        .register-title {
            color: #ffffff;
            font-size: 1.8rem;
            text-align: center;
            margin-bottom: 1rem;
            font-weight: 300;
            letter-spacing: 1px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }

        .step-indicator {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin: 1.5rem 0 2rem;
        }

        .step {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: rgba(255,255,255,0.8);
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.3);
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .step.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: transparent;
            transform: scale(1.1);
        }

        .form-section {
            display: none;
            animation: slideUp 0.3s ease-out;
        }

        .form-section.active {
            display: block;
        }

        /* LOGIN FORM EXACT FIELD STYLES */
        .form-group {
            position: relative;
            margin-bottom: 1.8rem;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 1.6rem 1rem 0.8rem 1rem;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            color: #ffffff;
            font-size: 1rem;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            box-sizing: border-box;
        }

        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #4facfe;
            box-shadow: 0 0 20px rgba(79, 172, 254, 0.3);
            background: rgba(255, 255, 255, 0.12);
        }

        .form-group label {
            position: absolute;
            left: 1rem;
            top: 1.2rem;
            color: rgba(255, 255, 255, 0.7);
            font-size: 1rem;
            pointer-events: none;
            transition: all 0.3s ease;
            padding: 0 0.25rem;
        }

        .form-group input:focus ~ label,
        .form-group input:not(:placeholder-shown) ~ label,
        .form-group select:focus ~ label,
        .form-group select:not(:placeholder-shown) ~ label {
            top: 0.4rem;
            font-size: 0.85rem;
            color: #4facfe;
        }

        .section-title {
            color: #ffffff;
            font-size: 1.3rem;
            text-align: center;
            margin-bottom: 1.5rem;
            font-weight: 300;
            letter-spacing: 1px;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -0.5rem;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 2px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .form-row {
            display: flex;
            gap: 1rem;
        }

        .form-row > .form-group {
            flex: 1;
        }

        @media (max-width: 480px) {
            .form-row {
                flex-direction: column;
            }
        }

        .btn {
            width: 100%;
            padding: 1.1rem;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 1rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.6);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
        }

        .vaccine-select-container {
            position: relative;
        }

        .vaccine-list {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            max-height: 200px;
            overflow-y: auto;
            z-index: 1001;
            display: none;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }

        .vaccine-option {
            padding: 1rem;
            cursor: pointer;
            transition: background 0.2s ease;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            color: #333;
        }

        .vaccine-option:hover {
            background: rgba(102, 126, 234, 0.1);
        }

        .vaccine-option:last-child {
            border-bottom: none;
        }

        .error-message {
            background: rgba(248, 215, 218, 0.9);
            color: #721c24;
            padding: 1rem;
            border-radius: 12px;
            margin: 1rem 0;
            text-align: center;
            display: none;
        }

        .success-message {
            background: rgba(56, 219, 149, 0.9);
            color: #155724;
            padding: 1rem;
            border-radius: 12px;
            margin: 1rem 0;
            text-align: center;
            display: none;
        }

        .footer-note {
            text-align: center;
            padding: 2rem 1rem;
            color: rgba(255,255,255,0.7);
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .auto-filled {
            background: rgba(34, 197, 94, 0.1);
            border-color: #22c55e;
        }
    </style>
</head>
<body>
    <div class="register-backdrop">
        <div class="register-modal">

            <!-- Certificate modal (shown after successful registration) -->
            <div id="certificateBackdrop" class="certificate-backdrop">
                <div class="certificate-modal" role="dialog" aria-modal="true">
                    <div class="certificate-header">
                        <div class="title">
                            <h2>Vaccination Registration Proof</h2>
                            <p>Official confirmation of your submitted request</p>
                        </div>
                        <div class="cert-status-pill cert-status-pending" id="certificateStatusPill">
                            <span class="cert-status-dot"></span>
                            <span id="certificateStatusText">Pending</span>
                        </div>
                    </div>

                    <div class="certificate-body">
                        <div class="certificate-grid">
                            <div class="certificate-card">
                                <div class="certificate-label">Employee ID Number</div>
                                <div class="certificate-value" id="certificateEmpId">-</div>
                            </div>
                            <div class="certificate-card">
                                <div class="certificate-label">Full Name</div>
                                <div class="certificate-value" id="certificateFullName">-</div>
                            </div>
                            <div class="certificate-card">
                                <div class="certificate-label">Date of Vaccination</div>
                                <div class="certificate-value" id="certificateVaxDate">-</div>
                            </div>
                            <div class="certificate-card">
                                <div class="certificate-label">Vaccination Status</div>
                                <div class="certificate-value" id="certificateVaxStatus">Pending</div>

                            </div>
                        </div>
                    </div>

                    <div class="certificate-footer">
                        <button type="button" class="cert-btn cert-btn-secondary" onclick="window.closeCertificateModal()">Close</button>
                        <button type="button" class="cert-btn cert-btn-primary" onclick="window.printCertificate()">Print</button>
                    </div>

                    <script>
                        // Basic helpers (called from employee_vacc_register_functions.js)
                        window.closeCertificateModal = function() {
                            const el = document.getElementById('certificateBackdrop');
                            if (el) el.style.display = 'none';
                            window.location.reload();
                        };
                        window.printCertificate = function() {
                            try {
                                window.print();
                            } catch (e) {
                                alert('Print failed.');
                            }
                        };
                    </script>

                </div>
            </div>
            <img src="../ATTACHMENT/TGH logo Orig.png" alt="TGH Logo" class="register-logo">
<h1 class="register-title">Vaccination Registration</h1>

            <div class="step-indicator">
                <div class="step active">1</div>
                <div class="step">2</div>
                <div class="step">3</div>
            </div>

<form id="vaccRegisterForm" method="POST">
            <!-- Step 1: Employee Lookup -->
            <div id="step1" class="form-section active">
                <h2 class="section-title">Step 1 of 3: Verify Identity</h2>
                <div class="form-group">
                    <input type="text" id="emp_id" name="emp_id" placeholder=" " maxlength="20" required>
                    <label for="emp_id">Employee ID <span style="color:#ef4444;">*</span></label>
                </div>
                <div class="form-group">
                    <input type="text" id="lname" name="lname" placeholder=" " required>
                    <label for="lname">Last Name <span style="color:#ef4444;">*</span></label>
                </div>
<button type="button" class="btn btn-primary" id="lookupBtn" onclick="lookupEmployee()">
                    <i class="fas fa-search"></i> Find My Details
                </button>

                <button type="button" class="btn btn-secondary" onclick="window.openManualEmployeeRegister()" style="margin-top:-0.2rem;">
                    <i class="fas fa-user-plus"></i> I don't know my details (Manual Registration)
                </button>

            <div id="errorMsg" class="error-message"></div>
                <div id="successMsg" class="success-message" style="display: none;"></div>
            </div>


            <!-- Step 2: Employee Details -->
            <div id="step2" class="form-section">
                <h2 class="section-title">Step 2 of 3: Confirm Details</h2>
                <div class="form-group">
                    <input type="text" id="fname" name="fname" class="auto-filled" readonly placeholder=" ">
                    <label for="fname">First Name</label>
                </div>
                <div class="form-group">
                    <input type="text" id="mname" name="mname" placeholder=" ">
                    <label for="mname">Middle Name</label>
                </div>
                <div class="form-group">
                    <input type="date" id="birthday" name="birthday" class="auto-filled" placeholder=" ">
                    <label for="birthday">Birthday</label>
                </div>
                <div class="form-group">
                    <input type="tel" id="contact_no" name="contact_no" placeholder=" ">
                    <label for="contact_no">Contact Number</label>
                </div>
                <div class="form-group">
                    <input type="text" id="address" name="address" placeholder=" ">
                    <label for="address">Address</label>
                </div>
                <div class="form-group">
                    <input type="email" id="email" name="email" placeholder=" ">
                    <label for="email">Email</label>
                </div>
                <div class="form-group">
                    <input type="text" id="position" name="position" placeholder=" ">
                    <label for="position">Position</label>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <select id="emp_type" name="emp_type">
                            <option value="">Select Type</option>
                            <option value="Permanent">Permanent</option>
                            <option value="Contract of Service">Contract of Service</option>
                        </select>
                        <label for="emp_type">Employee Type</label>
                    </div>
                    <div class="form-group">
                        <input type="text" id="office_unit" name="office_unit" placeholder=" ">
                        <label for="office_unit">Office/Unit</label>
                    </div>
                </div>
                <button type="button" class="btn btn-secondary" onclick="goToStep1()">← Back</button>
                <button type="button" class="btn btn-primary" onclick="goToStep3()">
                    <i class="fas fa-arrow-right"></i> Next: Vaccine
                </button>
            </div>

            <!-- Step 3: Vaccine Selection -->
            <div id="step3" class="form-section">
                <h2 class="section-title">Step 3 of 3: Select Vaccine</h2>
                <div class="form-group">
                        <select id="vac_id" name="vac_id" class="form-control" required onchange="updateVaccineDisplay()">
                            <option value="">Select Type</option>
                        </select>
                        <label for="vac_id">Vaccine</label>
                    </div>
                
                <div class="form-group">
                    <input type="date" id="vax_date" name="vax_date" min="<?php echo date('Y-m-d'); ?>" placeholder=" ">
                    <label for="vax_date">Vaccination Date <span style="color:#ef4444;">*</span></label>
                </div>
                <button type="button" class="btn btn-secondary" onclick="goToStep2()">← Back</button>
                <button type="submit" class="btn btn-primary" form="vaccRegisterForm">
                    <i class="fas fa-check"></i> Register Vaccination
                </button>
            </div>
            </form>
    </div>

    <script>
        // Populate vaccine dropdown on load
        fetch('get_vaccines.php')
            .then(response => response.json())
            .then(data => {
                const select = document.getElementById('vac_id');
                if (select && Array.isArray(data)) {
                    data.filter(v => v.Status === 'Active').forEach(vaccine => {
                        const option = document.createElement('option');
                        option.value = vaccine.id;
                        option.textContent = `${vaccine['Vaccine Name']} (${vaccine['Lot No.']})`;
                        select.appendChild(option);
                    });
                }
            })
            .catch(error => console.error('Vaccine load failed:', error));
    </script>
    <script src="employee_vacc_register_functions.js"></script>
</body>
</html>

