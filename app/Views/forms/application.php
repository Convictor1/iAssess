<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iriga City Online Application Form</title>
    <!-- Multi-Step Transaction Form - Simple Design -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .back-button {
            position: fixed;
            top: 20px;
            left: 20px;
            background: #003366;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 51, 102, 0.3);
            z-index: 1000;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .back-button:hover {
            background: #004080;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 51, 102, 0.4);
        }

        .back-button:active {
            transform: translateY(0);
        }

        .main-content {
            padding: 80px 20px 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #003366;
        }

        .header h1 {
            color: #003366;
            margin: 0 0 10px 0;
            font-size: 28px;
        }

        .header p {
            color: #666;
            margin: 0;
            font-size: 16px;
        }

        .step {
            display: none;
            margin-bottom: 30px;
        }

        .step.active {
            display: block;
        }

        .step-title {
            color: #003366;
            font-size: 22px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }

        .form-control:focus {
            border-color: #003366;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 51, 102, 0.3);
        }

        .radio-group {
            margin: 15px 0;
        }

        .radio-option {
            margin-bottom: 15px;
            position: relative;
        }

        .radio-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .radio-option label {
            display: block;
            padding: 16px 20px;
            border: 2px solid #ddd;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-weight: normal;
            background: white;
            position: relative;
        }

        .radio-option label:hover {
            border-color: #003366;
            box-shadow: 0 2px 8px rgba(0, 51, 102, 0.1);
        }

        .radio-option input[type="radio"]:checked+label {
            border-color: #003366;
            background-color: #f0f8ff;
            box-shadow: 0 0 0 3px rgba(0, 51, 102, 0.1);
        }

        .radio-option input[type="radio"]:checked+label::before {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #003366;
            font-weight: bold;
            font-size: 18px;
        }

        .step-buttons {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: right;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-left: 10px;
            transition: background-color 0.3s ease;
        }

        .btn-primary {
            background-color: #003366;
            color: white;
        }

        .btn-primary:hover {
            background-color: #004080;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #545b62;
        }

        .btn-success {
            background-color: #28a745;
            color: white;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .error-msg {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
            display: none;
        }

        .table-container {
            border: 1px solid #ddd;
            border-radius: 4px;
            overflow: hidden;
            margin: 15px 0;
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
        }

        .custom-table th {
            background-color: #003366;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }

        .custom-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            vertical-align: middle;
        }

        .custom-table tr:hover {
            background-color: #f8f9fa;
        }

        .flex-row {
            display: flex;
            gap: 15px;
        }

        .flex-row>* {
            flex: 1;
        }

        .text-center {
            text-align: center;
        }

        .text-muted {
            color: #6c757d;
            font-size: 14px;
        }

        .mb-3 {
            margin-bottom: 15px;
        }

        .required {
            color: #dc3545;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 8px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            position: relative;
        }

        .modal-close {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 24px;
            cursor: pointer;
            color: #999;
        }

        .modal-close:hover {
            color: #333;
        }

        .modal-success-icon {
            font-size: 48px;
            color: #28a745;
            margin-bottom: 15px;
        }

        /* Simple card-style certification selection */
        .cert-card {
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 16px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
            background: white;
            position: relative;
            user-select: text;
            /* Allow text selection */
            -webkit-user-select: text;
            -moz-user-select: text;
            -ms-user-select: text;
        }

        .cert-card:hover {
            border-color: #003366;
            box-shadow: 0 1px 4px rgba(0, 51, 102, 0.1);
        }

        .cert-card.selected {
            border-color: #003366;
            background-color: #fafbff;
            box-shadow: 0 0 0 2px rgba(0, 51, 102, 0.1);
        }

        .cert-card .cert-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            font-size: 15px;
        }

        .cert-card .cert-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-top: 12px;
        }

        .cert-card .cert-price {
            font-weight: bold;
            color: #003366;
            font-size: 18px;
        }

        .cert-card .cert-copies {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: #666;
        }

        .cert-card .cert-copies input {
            width: 50px;
            height: 35px;
            padding: 4px;
            border: 1px solid #ccc;
            border-radius: 4px;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
        }

        .cert-card .cert-copies input:focus {
            border-color: #003366;
            outline: none;
        }

        .cert-card .cert-copies input:disabled {
            background-color: #f8f8f8;
            color: #aaa;
            border-color: #e0e0e0;
        }

        .cert-card .other-input {
            margin-top: 8px;
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        /* Hide the actual checkboxes */
        .certType {
            display: none;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .back-button {
                top: 15px;
                left: 15px;
                padding: 8px 16px;
                font-size: 13px;
            }

            .main-content {
                padding: 70px 15px 15px;
            }

            .container {
                margin: 10px;
                padding: 20px;
            }

            .flex-row {
                flex-direction: column;
            }

            .step-buttons {
                text-align: center;
            }

            .btn {
                margin: 5px;
                width: 100%;
                max-width: 200px;
            }
        }

        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .loading-overlay.show {
            display: flex;
        }

        .loading-content {
            background: white;
            padding: 40px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            max-width: 300px;
            width: 90%;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #003366;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px auto;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .loading-text {
            color: #333;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .loading-subtext {
            color: #666;
            font-size: 14px;
            line-height: 1.4;
        }

        /* Submit button loading state */
        .btn-loading {
            position: relative;
            color: transparent !important;
        }

        .btn-loading:after {
            content: "";
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin-left: -10px;
            margin-top: -10px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body>
    <!-- Back Button -->
    <a href="<?= base_url() ?>" class="back-button">
        ← Back to Home
    </a>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <div class="header">
                <h1>Online Application Form</h1>
                <p>Real Estate Assessment & Certification Services</p>
            </div>

            <form id="multiStepForm" method="post" action="<?= base_url('application/submit') ?>">
                <?= csrf_field() ?> <!-- Step 1: Select Transaction Type -->
                <div class="step active" id="step1">
                    <h2 class="step-title">Select Type of Transaction</h2>
                    <div class="radio-group">
                        <div class="radio-option">
                            <input type="radio" id="assessment" name="transactionType" value="Assessment">
                            <label for="assessment">Assessment Transaction</label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" id="certification" name="transactionType" value="Certification">
                            <label for="certification">Certifications</label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" id="noProperty" name="transactionType"
                                value="Certificate of No Property">
                            <label for="noProperty">Certificate of No Property</label>
                        </div>
                    </div>
                    <div class="step-buttons">
                        <button type="button" class="btn btn-primary" onclick="nextStep(1)">Continue</button>
                    </div>
                </div> <!-- Step 2: Sub-type or Certificate Selection (dynamic) -->
                <div class="step" id="step2">
                    <h2 class="step-title">Select Options</h2>
                    <div id="step2Content"></div>
                    <div class="step-buttons">
                        <button type="button" class="btn btn-secondary" onclick="prevStep(2)">Back</button>
                        <button type="button" class="btn btn-primary" onclick="nextStep(2)">Continue</button>
                    </div>
                </div> <!-- Step 3: Requirements (dynamic) -->
                <div class="step" id="step3">
                    <h2 class="step-title">Requirements</h2>
                    <div id="requirementsContent"></div>
                    <div class="step-buttons">
                        <button type="button" class="btn btn-secondary" onclick="prevStep(3)">Back</button>
                        <button type="button" class="btn btn-primary" onclick="nextStep(3)">Continue</button>
                    </div>
                </div>

                <!-- Step 4: Traceback or Special Information (dynamic) -->
                <div class="step" id="step4">
                    <h2 class="step-title">Additional Information</h2>
                    <div id="specialStepContent"></div>
                    <div class="step-buttons">
                        <button type="button" class="btn btn-secondary" onclick="prevStep(4)">Back</button>
                        <button type="button" class="btn btn-primary" onclick="nextStep(4)">Continue</button>
                    </div>
                </div> <!-- Step 5: Property Information -->
                <div class="step" id="step5">
                    <h2 class="step-title">Property Information</h2>
                    <p class="text-muted"><span class="required">*</span> Required Fields</p>

                    <div class="form-group">
                        <label for="owner_name">Owner's Name <span class="required">*</span></label>
                        <input type="text" class="form-control" id="owner_name" name="owner_name"
                            placeholder="Enter property owner's full name">
                        <div id="ownerNameError" class="error-msg"></div>
                    </div>

                    <div class="form-group">
                        <label for="tax_declaration_nos">Tax Declaration Number</label>
                        <div class="flex-row">
                            <input type="text" class="form-control" id="tax_declaration_nos" name="tax_declaration_nos"
                                placeholder="e.g., F-001-12345" maxlength="200">
                            <button type="button" id="addTaxDecBtn" class="btn btn-primary">Add</button>
                        </div>
                        <small class="text-muted">Maximum 200 characters. You can add multiple tax declaration
                            numbers.</small>
                        <div id="taxDecInputError" class="error-msg"></div>
                    </div>

                    <div class="table-container" style="max-height: 200px; overflow-y: auto;">
                        <table class="custom-table" id="taxDecTable">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">#</th>
                                    <th>Tax Declaration Number</th>
                                    <th style="width: 100px;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="taxDecTableBody">
                                <!-- Rows will be added dynamically -->
                            </tbody>
                        </table>
                        <div id="taxDecTableError" class="error-msg"></div>
                    </div>

                    <div class="form-group">
                        <label for="title_number">Title Number (T.C.T./C.C.T.)</label>
                        <input type="text" class="form-control" id="title_number" name="title_number"
                            placeholder="Enter title number">
                        <small class="text-muted">Required if Tax Declaration Number is not available. Use / as
                            separator for multiple titles.</small>
                        <div id="titleNoError" class="error-msg"></div>
                    </div>

                    <div class="flex-row">
                        <div class="form-group">
                            <label for="unit_no">Unit No.</label>
                            <input type="text" class="form-control" id="unit_no" name="unit_no"
                                placeholder="Unit number">
                            <small class="text-muted">For condo units only</small>
                        </div>
                        <div class="form-group">
                            <label for="lot_no">Lot No.</label>
                            <input type="text" class="form-control" id="lot_no" name="lot_no" placeholder="Lot number">
                        </div>
                        <div class="form-group">
                            <label for="block_no">Block No.</label>
                            <input type="text" class="form-control" id="block_no" name="block_no"
                                placeholder="Block number">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="street">Street Name</label>
                        <input type="text" class="form-control" id="street" name="street"
                            placeholder="Enter street name">
                    </div>

                    <div class="form-group">
                        <label for="location">Location <span class="required">*</span></label>
                        <input type="text" class="form-control" id="location" name="location"
                            placeholder="Enter property location">
                        <div id="locationError" class="error-msg"></div>
                    </div>
                    <div class="form-group">
                        <label for="barangay">Barangay <span class="required">*</span></label>
                        <select class="form-control" id="barangay" name="barangay">
                            <option value="">-- Select Barangay --</option>
                            <option value="ANTIPOLO">ANTIPOLO</option>
                            <option value="CRISTO REY">CRISTO REY</option>
                            <option value="DEL ROSARIO">DEL ROSARIO</option>
                            <option value="FRANCIA">FRANCIA</option>
                            <option value="LA ANUNCIACION">LA ANUNCIACION</option>
                            <option value="LA MEDALLA">LA MEDALLA</option>
                            <option value="LA PURISIMA">LA PURISIMA</option>
                            <option value="LA TRINIDAD">LA TRINIDAD</option>
                            <option value="NIÑO JESUS">NIÑO JESUS</option>
                            <option value="PERPETUAL HELP">PERPETUAL HELP</option>
                            <option value="SAGRADA">SAGRADA</option>
                            <option value="SALVACION">SALVACION</option>
                            <option value="SAN AGUSTIN">SAN AGUSTIN</option>
                            <option value="SAN ANDRES">SAN ANDRES</option>
                            <option value="SAN ANTONIO">SAN ANTONIO</option>
                            <option value="SAN FRANCISCO">SAN FRANCISCO</option>
                            <option value="SAN ISIDRO">SAN ISIDRO</option>
                            <option value="SAN JOSE">SAN JOSE</option>
                            <option value="SAN JUAN">SAN JUAN</option>
                            <option value="SAN MIGUEL">SAN MIGUEL</option>
                            <option value="SAN NICOLAS">SAN NICOLAS</option>
                            <option value="SAN PEDRO">SAN PEDRO</option>
                            <option value="SAN RAFAEL">SAN RAFAEL</option>
                            <option value="SAN RAMON">SAN RAMON</option>
                            <option value="SAN ROQUE">SAN ROQUE</option>
                            <option value="SAN VICENTE NORTE">SAN VICENTE NORTE</option>
                            <option value="SAN VICENTE SUR">SAN VICENTE SUR</option>
                            <option value="SANTIAGO">SANTIAGO</option>
                            <option value="STA. CRUZ NORTE">STA. CRUZ NORTE</option>
                            <option value="STA. CRUZ SUR">STA. CRUZ SUR</option>
                            <option value="STA. ELENA">STA. ELENA</option>
                            <option value="STA. ISABEL">STA. ISABEL</option>
                            <option value="STA. MARIA">STA. MARIA</option>
                            <option value="STA. TERESITA">STA. TERESITA</option>
                            <option value="STO. DOMINGO">STO. DOMINGO</option>
                            <option value="STO. NIÑO">STO. NIÑO</option>
                        </select>
                        <div id="barangayError" class="error-msg"></div>
                    </div>

                    <div class="step-buttons">
                        <button type="button" class="btn btn-secondary" onclick="prevStep(5)">Back</button>
                        <button type="button" class="btn btn-primary" onclick="validatePropertyInfo()">Continue</button>
                    </div>
                </div> <!-- Step 6: Requestor's Information -->
                <div class="step" id="step6">
                    <h2 class="step-title">Requestor Information</h2>
                    <p class="text-muted"><span class="required">*</span> Required Fields</p>

                    <div class="form-group">
                        <label for="requestor_name">Full Name <span class="required">*</span></label>
                        <input type="text" class="form-control" id="requestor_name" name="requestor_name"
                            placeholder="Enter your full name">
                        <div id="requestorNameError" class="error-msg"></div>
                    </div>

                    <div class="form-group">
                        <label for="requestor_address">Address <span class="required">*</span></label>
                        <input type="text" class="form-control" id="requestor_address" name="requestor_address"
                            placeholder="Enter your complete address">
                        <div id="requestorAddressError" class="error-msg"></div>
                    </div>

                    <div class="flex-row">
                        <div class="form-group">
                            <label for="contact_number">Contact Number <span class="required">*</span></label>
                            <input type="text" class="form-control" id="contact_number" name="contact_number"
                                placeholder="e.g., 09123456789">
                            <div id="requestorContactError" class="error-msg"></div>
                        </div>
                        <div class="form-group">
                            <label for="email_address">Email Address <span class="required">*</span></label>
                            <input type="email" class="form-control" id="email_address" name="email_address"
                                placeholder="your.email@example.com">
                            <div id="requestorEmailError" class="error-msg"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="purpose">Purpose <span class="required">*</span></label>
                        <input type="text" class="form-control" id="purpose" name="purpose"
                            placeholder="Specify the purpose of your request">
                        <div id="requestorPurposeError" class="error-msg"></div>
                    </div>

                    <div class="step-buttons">
                        <button type="button" class="btn btn-secondary" onclick="prevStep(6)">Back</button>
                        <button type="button" class="btn btn-primary"
                            onclick="validateRequestorInfo()">Continue</button>
                    </div>.
                </div> <!-- Step 7: Review & Submission -->
                <div class="step" id="step7">
                    <h2 class="step-title">Review & Submit</h2>
                    <p class="text-center text-muted mb-3">Please review your information before submitting</p>

                    <div class="table-container">
                        <div id="reviewContent" style="padding: 20px; background: #f8f9fa; border-radius: 4px;"></div>
                    </div>

                    <div class="text-center mb-3">
                        <p class="text-muted">
                            <strong>Important:</strong> Please ensure all information is accurate before submitting.
                            You will receive a confirmation email with your reference number and appointment details.
                        </p>
                    </div>

                    <div class="step-buttons">
                        <button type="button" class="btn btn-secondary" onclick="prevStep(7)">Back</button>
                        <button type="submit" id="submitBtn" class="btn btn-success">Submit Application</button>
                    </div>
                </div> <!-- Step 8: Property Verification Section (for Certificate of No Property) -->
                <div class="step" id="step8">
                    <h2 class="step-title">PROPERTY VERIFICATION SECTION</h2>
                    <div class="form-group">
                        <label for="noPropertyNames" style="font-weight: bold; color: #d00;">CERT. OF NO PROPERTY: NAME
                            TO BE SEARCHED *</label>
                        <p style="margin: 10px 0; color: #666;">Please type name/s to be searched/certified
                            below<br>(for multiple names please use <strong>;</strong> as separator)</p>
                        <textarea id="noPropertyNames" name="noPropertyNames" placeholder="Enter name/s here..."
                            style="width:100%;height:120px;padding:10px;border:1px solid #ddd;border-radius:4px;"></textarea>
                    </div>
                    <div class="step-buttons">
                        <button type="button" class="btn btn-secondary" onclick="prevStep(8)">Back</button>
                        <button type="button" class="btn btn-primary" onclick="nextStep(8)">Continue</button>
                    </div>
                </div>

                <!-- Step 9: Property Verification (for Certificate of No Property) -->
                <div class="step" id="step9">
                    <h2 class="step-title">Property Verification</h2>
                    <div class="alert alert-info"
                        style="background-color:#d1ecf1;border:1px solid #bee5eb;color:#0c5460;padding:15px;border-radius:4px;margin-bottom:20px;">
                        <strong>Property Verification Process:</strong><br>
                        The system will verify the provided property names against our records to confirm no ownership
                        exists under your name.
                    </div>
                    <div class="form-group">
                        <label>Verification Status:</label>
                        <div id="verificationResults"
                            style="padding:15px;background:#f8f9fa;border:1px solid #dee2e6;border-radius:4px;">
                            <p>Click "Verify Properties" to check the provided property names.</p>
                        </div>
                    </div>
                    <div class="step-buttons">
                        <button type="button" class="btn btn-secondary" onclick="prevStep(9)">Back</button>
                        <button type="button" class="btn btn-info" onclick="verifyProperties()">Verify
                            Properties</button>
                        <button type="button" class="btn btn-primary" onclick="nextStep(9)"
                            id="continueAfterVerification" style="display:none;">Continue</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Loading Overlay -->
        <div id="loading-overlay" class="loading-overlay">
            <div class="loading-content">
                <div class="loading-spinner"></div>
                <div class="loading-text">Submitting Application...</div>
                <div class="loading-subtext" style="display:none;"></div>
            </div>
        </div>

        <!-- Success Modal -->
        <div id="submissionModal" class="modal">
            <div class="modal-content">
                <span class="modal-close" onclick="closeSubmissionModal()">&times;</span>
                <h2 style="color: #28a745; margin-bottom: 20px;">Request Submitted Successfully!</h2>

                <div id="modalDetails" style="margin-bottom: 20px; font-size: 16px; color: #333;"></div>

                <div style="background: #f8f9fa; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                    <div style="margin-bottom: 10px;">
                        <strong>Reference Number:</strong>
                        <div id="modalRefNo"
                            style="font-family: monospace; font-size: 18px; font-weight: bold; color: #003366; margin-top: 5px;">
                        </div>
                    </div>
                    <div style="margin-bottom: 10px;">
                        <strong>Appointment Date:</strong>
                        <div id="modalSchedule" style="font-size: 16px; color: #333; margin-top: 5px;"></div>
                    </div>
                </div>

                <div style="background: #e3f2fd; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
                    <p style="margin: 0; color: #1976d2;">
                        📧 <strong>Check your email</strong> for detailed requirements and instructions.
                    </p>
                </div>

                <button onclick="closeSubmissionModal()" class="btn btn-success" style="width: 100%;">
                    Got it, thanks!
                </button>
            </div>
        </div>
        <script>
            let currentStep = 1;
            let formData = {};

            function showStep(step) {
                document.querySelectorAll('.step').forEach((el, idx) => {
                    el.classList.toggle('active', idx === step - 1);
                });
                currentStep = step;

                // Update required attributes based on current step
                updateRequiredAttributes(step);

                // Render dynamic content for steps
                if (step === 2) renderStep2();
                if (step === 3) renderRequirements();
                if (step === 4) renderSpecialStep();
                if (step === 7) renderReview();
            }

            function updateRequiredAttributes(step) {
                // First, remove required attribute from all form fields
                document.querySelectorAll('input, select, textarea').forEach(field => {
                    field.removeAttribute('required');
                });

                // Then add required attributes only to fields in the current active step
                if (step === 1) {
                    // Transaction type selection
                    document.querySelectorAll('input[name="transactionType"]').forEach(field => {
                        field.setAttribute('required', 'required');
                    });
                } else if (step === 5) {
                    // Property information step - only for Assessment and Certification
                    if (formData.transactionType === 'Assessment' || formData.transactionType === 'Certification') {
                        ['owner_name', 'location', 'barangay'].forEach(fieldId => {
                            const field = document.getElementById(fieldId);
                            if (field) field.setAttribute('required', 'required');
                        });
                    }
                } else if (step === 6) {
                    // Requestor information step - for all transaction types
                    ['requestor_name', 'requestor_address', 'contact_number', 'email_address', 'purpose'].forEach(fieldId => {
                        const field = document.getElementById(fieldId);
                        if (field) field.setAttribute('required', 'required');
                    });
                } else if (step === 8) {
                    // Property verification section - only for Certificate of No Property
                    if (formData.transactionType === 'Certificate of No Property') {
                        const field = document.getElementById('noPropertyNames');
                        if (field) field.setAttribute('required', 'required');
                    }
                }
            }

            function nextStep(step) {
                if (step === 1) {
                    const type = document.querySelector('input[name="transactionType"]:checked');
                    if (!type) {
                        showAdvancedNotification('Validation Error', 'Please select a transaction type.', 'warning', 5000);
                        return;
                    }
                    formData.transactionType = type.value;
                    if (type.value === 'Assessment' || type.value === 'Certification') showStep(2);
                    else if (type.value === 'Certificate of No Property') showStep(2);
                } else if (step === 2) {
                    if (formData.transactionType === 'Assessment') {
                        if (!formData.assessmentType) {
                            showAdvancedNotification('Validation Error', 'Select assessment type.', 'warning', 5000);
                            return;
                        }
                        showStep(3);
                    } else if (formData.transactionType === 'Certification') {
                        const checked = Array.from(document.querySelectorAll('.certType')).filter(cb => cb.checked);
                        let certTypes = [],
                            valid = true,
                            msg = '';
                        let hasAtLeastOne = false;
                        checked.forEach(cb => {
                            const card = cb.closest('.cert-card');
                            const numInput = card.querySelector('.certCopiesInput');
                            if (!numInput || numInput.disabled || !numInput.value || isNaN(numInput.value) || numInput.value < 1 || numInput.value > 10) {
                                valid = false;
                                msg = 'Please input a valid number of copies (1-10) for each selected certificate.';
                            }
                            if (cb.value === 'others') {
                                const otherDropdown = card.querySelector('.otherCertInput');
                                const customInput = card.querySelector('.customCertInput');

                                if (!otherDropdown.value) {
                                    valid = false;
                                    msg = 'Please select a certificate type from "Others" dropdown.';
                                } else if (otherDropdown.value === 'OTHER_CUSTOM') {
                                    if (!customInput.value.trim()) {
                                        valid = false;
                                        msg = 'Please specify the custom certificate type.';
                                    } else {
                                        certTypes.push(customInput.value.trim());
                                        hasAtLeastOne = true;
                                    }
                                } else {
                                    certTypes.push(otherDropdown.value);
                                    hasAtLeastOne = true;
                                }
                            } else {
                                certTypes.push(cb.value);
                                hasAtLeastOne = true;
                            }
                        });
                        if (!hasAtLeastOne) {
                            valid = false;
                            msg = 'Please select at least one certificate type.';
                        }
                        const errorMsg = document.getElementById('certErrorMsg');
                        if (!valid) {
                            errorMsg.textContent = msg;
                            errorMsg.style.display = 'block';
                            return;
                        } else {
                            errorMsg.style.display = 'none';
                        }
                        formData.certTypes = certTypes;
                        // If Traceback selected, go to special step, else requirements
                        if (certTypes.includes('traceback')) showStep(4);
                        else showStep(3);
                        return;
                    } else if (formData.transactionType === 'Certificate of No Property') {
                        showStep(3); // Go directly to requirements
                    }
                } else if (step === 3) {
                    if (formData.transactionType === 'Certificate of No Property') {
                        showStep(8); // Go to property verification for Certificate of No Property
                    } else {
                        showStep(5); // Go to property details for other transactions
                    }
                } else if (step === 4) {
                    if (formData.transactionType === 'Certification') showStep(3); // After Traceback, go to requirements
                } else if (step === 5) {
                    showStep(6);
                } else if (step === 6) {
                    showStep(7);
                } else if (step === 8) {
                    // Store the value from the textarea for Cert of No Property  
                    formData.noPropertyNames = document.getElementById('noPropertyNames').value.trim();
                    if (!formData.noPropertyNames) {
                        showAdvancedNotification('Validation Error', 'Please enter name/s to be searched.', 'warning', 5000);
                        return;
                    }
                    showStep(6); // Go to requestor info
                }
            }

            function prevStep(step) {
                if (step === 2) showStep(1);
                else if (step === 3) {
                    if (formData.transactionType === 'Assessment' || formData.transactionType === 'Certification') showStep(2);
                    else if (formData.transactionType === 'Certificate of No Property') showStep(2);
                } else if (step === 4) {
                    if (formData.transactionType === 'Certification') showStep(2);
                } else if (step === 5) {
                    if (formData.transactionType === 'Certificate of No Property') showStep(9);
                    else showStep(3);
                } else if (step === 6) {
                    if (formData.transactionType === 'Certificate of No Property') showStep(8);
                    else showStep(5);
                } else if (step === 7) showStep(6);
                else if (step === 8) showStep(3);
                else if (step === 9) showStep(8);
            }

            function renderStep2() {
                const c = document.getElementById('step2Content');
                if (formData.transactionType === 'Assessment') {
                    c.innerHTML = `<h3>Assessment Transaction Type</h3>
            <label><input type='radio' id='assess_new_house' name='assessmentType' value='new_house'> New Declaration (House/Building)</label><br>
            <label><input type='radio' id='assess_new_machinery' name='assessmentType' value='new_machinery'> New Declaration (Machineries)</label><br>
            <label><input type='radio' id='assess_transfer' name='assessmentType' value='transfer'> Transfer of Ownership</label><br>
            <label><input type='radio' id='assess_consolidation' name='assessmentType' value='consolidation'> Consolidation</label><br>
            <label><input type='radio' id='assess_segregation' name='assessmentType' value='segregation'> Segregation</label><br>
            <label><input type='radio' id='assess_reassessment' name='assessmentType' value='reassessment'> Re-Assessment</label><br>
            <label><input type='radio' id='assess_cancel' name='assessmentType' value='cancel'> Others: Cancellation</label><br>
            <label><input type='radio' id='assess_correction' name='assessmentType' value='correction'> Others: Correction</label><br>
            <label><input type='radio' id='assess_untagging' name='assessmentType' value='untagging'> Others: Untagging of Idle Land</label><br>
            <label><input type='radio' id='assess_undeclared' name='assessmentType' value='undeclared'> Others: Undeclared Land/Revision</label><br>`;
                    document.querySelectorAll('input[name="assessmentType"]').forEach(r => {
                        r.onclick = function () {
                            formData.assessmentType = this.value;
                        };
                    });
                } else if (formData.transactionType === 'Certificate of No Property') {
                    c.innerHTML = `            <div style="max-width: 600px; margin: 0 auto;">
                
                <div style="background: #f0f8ff; border: 1px solid #b3d9ff; border-radius: 8px; padding: 20px; margin-bottom: 25px;">
                    <h4 style="color: #003366; margin-top: 0; margin-bottom: 15px;">📋 What is this certificate?</h4>
                    <p style="margin: 0; line-height: 1.6; color: #333;">
                        This certificate verifies that a person <strong>has no real property holdings</strong> within Iriga City. 
                        It serves as an official document confirming the absence of any registered properties under the specified name(s).
                    </p>
                </div>

                <div style="background: #e8f5e8; border: 1px solid #4caf50; border-radius: 8px; padding: 20px; margin-bottom: 25px;">
                    <h4 style="color: #2e7d32; margin-top: 0; margin-bottom: 15px;">📅 Processing Information</h4>
                    <ul style="margin: 0; padding-left: 20px; line-height: 1.6; color: #333;">
                        <li><strong>Processing Time:</strong> 3-5 business days</li>
                        <li><strong>Validity:</strong> 6 months from date of issuance</li>
                        <li><strong>Available for:</strong> Individual applicants only</li>
                    </ul>
                </div>

                <div style="text-align: center; color: #666; font-style: italic;">
                    Click Continue to proceed with your application.
                </div>
            </div>`;
                } else if (formData.transactionType === 'Certification') {
                    c.innerHTML = `<h3 style='text-align:center;font-weight:bold;margin-bottom:30px;'>CERTIFICATIONS</h3>            <div style='max-width:700px;margin:0 auto;'>
                <div class='cert-card' data-value='tax_copy'>
                    <input type='checkbox' name='certType[]' class='certType' value='tax_copy'>
                    <div class='cert-title'>CERTIFIED TRUE COPY OF TAX DECLARATION</div>
                    <div class='cert-details'>
                        <div class='cert-price'>₱50</div>
                        <div class='cert-copies'>
                            <span>Copies:</span>
                            <input type='number' name='certCopies[tax_copy]' min='1' max='10' class='certCopiesInput' disabled>
                        </div>
                    </div>
                </div>
                
                <div class='cert-card' data-value='no_improvement'>
                    <input type='checkbox' name='certType[]' class='certType' value='no_improvement'>
                    <div class='cert-title'>CERTIFICATE OF NO IMPROVEMENT (Vacant Lot)</div>
                    <div class='cert-details'>
                        <div class='cert-price'>₱50</div>
                        <div class='cert-copies'>
                            <span>Copies:</span>
                            <input type='number' name='certCopies[no_improvement]' min='1' max='10' class='certCopiesInput' disabled>
                        </div>
                    </div>
                </div>
                
                <div class='cert-card' data-value='land_holdings'>
                    <input type='checkbox' name='certType[]' class='certType' value='land_holdings'>
                    <div class='cert-title'>CERTIFICATE OF LAND HOLDINGS</div>
                    <div class='cert-details'>
                        <div class='cert-price'>₱50</div>
                        <div class='cert-copies'>
                            <span>Copies:</span>
                            <input type='number' name='certCopies[land_holdings]' min='1' max='10' class='certCopiesInput' disabled>
                        </div>
                    </div>
                </div>
                
                <div class='cert-card' data-value='taxmap'>
                    <input type='checkbox' name='certType[]' class='certType' value='taxmap'>
                    <div class='cert-title'>TAXMAPPING VERIFICATION MAP</div>
                    <div class='cert-details'>
                        <div class='cert-price'>₱100</div>
                        <div class='cert-copies'>
                            <span>Copies:</span>
                            <input type='number' name='certCopies[taxmap]' min='1' max='10' class='certCopiesInput' disabled>
                        </div>
                    </div>
                </div>
                
                <div class='cert-card' data-value='traceback'>
                    <input type='checkbox' name='certType[]' class='certType' value='traceback'>
                    <div class='cert-title'>CERTIFIED TRUE COPY OF OLD T.D. (Traceback)</div>
                    <div class='cert-details'>
                        <div class='cert-price'>₱50</div>
                        <div class='cert-copies'>
                            <span>Copies:</span>
                            <input type='number' name='certCopies[traceback]' min='1' max='10' class='certCopiesInput' disabled>
                        </div>
                    </div>
                </div>
                  <div class='cert-card' data-value='others'>
                    <input type='checkbox' name='certType[]' class='certType' value='others'>
                    <div class='cert-title'>Others</div>
                    <select name='otherCertType' class='otherCertInput other-input' disabled>
                        <option value=''>-- Select Certificate Type --</option>
                        <option value='CERTIFICATE OF ASSESSED VALUE'>CERTIFICATE OF ASSESSED VALUE</option>
                        <option value='CERTIFICATE OF ZONAL VALUE'>CERTIFICATE OF ZONAL VALUE</option>
                        <option value='CERTIFICATE OF MARKET VALUE'>CERTIFICATE OF MARKET VALUE</option>
                        <option value='CERTIFICATE OF PROPERTY OWNERSHIP'>CERTIFICATE OF PROPERTY OWNERSHIP</option>
                        <option value='CERTIFICATE OF TAX EXEMPTION'>CERTIFICATE OF TAX EXEMPTION</option>
                        <option value='CERTIFICATE OF TAX DELINQUENCY'>CERTIFICATE OF TAX DELINQUENCY</option>
                        <option value='CERTIFICATE OF NO PENDING ASSESSMENT'>CERTIFICATE OF NO PENDING ASSESSMENT</option>
                        <option value='CERTIFICATE OF COMPLIANCE'>CERTIFICATE OF COMPLIANCE</option>
                        <option value='REAL PROPERTY TAX CLEARANCE'>REAL PROPERTY TAX CLEARANCE</option>
                        <option value='CERTIFIED COPY OF ASSESSMENT ROLL'>CERTIFIED COPY OF ASSESSMENT ROLL</option>
                        <option value='OTHER_CUSTOM'>Other (Please specify below)</option>
                    </select>
                    <input type='text' name='customCertDescription' class='customCertInput other-input' placeholder='Please specify if "Other" is selected' disabled style='margin-top: 8px; display: none;'>
                    <div class='cert-details'>
                        <div class='cert-price'>₱75</div>
                        <div class='cert-copies'>
                            <span>Copies:</span>
                            <input type='number' name='certCopies[others]' min='1' max='10' class='certCopiesInput' disabled>
                        </div>
                    </div>
                </div>
            </div>
            <div id='certErrorMsg' class='error-msg'></div>`; // Card click logic
                    document.querySelectorAll('.cert-card').forEach((card) => {
                        card.addEventListener('click', function (e) {
                            // Don't trigger if clicking on input fields or select
                            if (e.target.tagName === 'INPUT' || e.target.tagName === 'SELECT' || e.target.tagName === 'OPTION') return;

                            const checkbox = card.querySelector('.certType');
                            const numInput = card.querySelector('.certCopiesInput');
                            const otherInput = card.querySelector('.otherCertInput');
                            const customInput = card.querySelector('.customCertInput');

                            // Toggle checkbox
                            checkbox.checked = !checkbox.checked;

                            // Update card appearance
                            card.classList.toggle('selected', checkbox.checked);

                            // Enable/disable inputs
                            numInput.disabled = !checkbox.checked;
                            if (!checkbox.checked) numInput.value = '';

                            if (otherInput) {
                                otherInput.disabled = !checkbox.checked;
                                if (!checkbox.checked) {
                                    otherInput.value = '';
                                    if (customInput) {
                                        customInput.style.display = 'none';
                                        customInput.disabled = true;
                                        customInput.value = '';
                                    }
                                }
                            }
                        });
                    });

                    // Dropdown change logic for "Others"
                    document.querySelectorAll('.otherCertInput').forEach((dropdown) => {
                        dropdown.addEventListener('change', function () {
                            const card = dropdown.closest('.cert-card');
                            const customInput = card.querySelector('.customCertInput');

                            if (dropdown.value === 'OTHER_CUSTOM') {
                                customInput.style.display = 'block';
                                customInput.disabled = false;
                                customInput.focus();
                            } else {
                                customInput.style.display = 'none';
                                customInput.disabled = true;
                                customInput.value = '';
                            }
                        });
                    }); // Checkbox logic (keep existing functionality)
                    document.querySelectorAll('.certType').forEach((cb, idx) => {
                        cb.onchange = function () {
                            const card = cb.closest('.cert-card');
                            const numInput = card.querySelector('.certCopiesInput');
                            const otherInput = card.querySelector('.otherCertInput');
                            const customInput = card.querySelector('.customCertInput');

                            // Update card appearance
                            card.classList.toggle('selected', cb.checked);

                            if (numInput) {
                                numInput.disabled = !cb.checked;
                                if (!cb.checked) numInput.value = '';
                            }
                            if (cb.value === 'others' && otherInput) {
                                otherInput.disabled = !cb.checked;
                                if (!cb.checked) {
                                    otherInput.value = '';
                                    if (customInput) {
                                        customInput.style.display = 'none';
                                        customInput.disabled = true;
                                        customInput.value = '';
                                    }
                                }
                            }
                        };
                    }); // Store number of copies in formData.certCopies on input
                    if (!formData.certCopies) formData.certCopies = {};
                    document.querySelectorAll('.certCopiesInput').forEach((input, idx) => {
                        input.addEventListener('input', function () {
                            const card = input.closest('.cert-card');
                            const cb = card.querySelector('.certType');
                            if (cb && cb.checked) {
                                if (cb.value === 'others') {
                                    const otherDropdown = card.querySelector('.otherCertInput');
                                    const customInput = card.querySelector('.customCertInput');
                                    let key = 'others';

                                    if (otherDropdown && otherDropdown.value) {
                                        if (otherDropdown.value === 'OTHER_CUSTOM' && customInput && customInput.value) {
                                            key = customInput.value;
                                        } else if (otherDropdown.value !== 'OTHER_CUSTOM') {
                                            key = otherDropdown.value;
                                        }
                                    }
                                    formData.certCopies[key] = input.value;
                                } else {
                                    formData.certCopies[cb.value] = input.value;
                                }
                            }
                        });
                    });

                    // For 'Others' dropdown, update key in formData.certCopies when selection changes
                    document.querySelectorAll('.otherCertInput').forEach((dropdown, idx) => {
                        dropdown.addEventListener('change', function () {
                            const card = dropdown.closest('.cert-card');
                            const cb = card.querySelector('.certType');
                            const numInput = card.querySelector('.certCopiesInput');
                            const customInput = card.querySelector('.customCertInput');

                            if (cb && cb.checked && numInput.value) {
                                let key = 'others';
                                if (dropdown.value && dropdown.value !== 'OTHER_CUSTOM') {
                                    key = dropdown.value;
                                } else if (dropdown.value === 'OTHER_CUSTOM' && customInput && customInput.value) {
                                    key = customInput.value;
                                }
                                formData.certCopies[key] = numInput.value;
                            }
                        });
                    });

                    // For custom text input, update key when text changes
                    document.querySelectorAll('.customCertInput').forEach((input, idx) => {
                        input.addEventListener('input', function () {
                            const card = input.closest('.cert-card');
                            const cb = card.querySelector('.certType');
                            const numInput = card.querySelector('.certCopiesInput');

                            if (cb && cb.checked && numInput.value) {
                                formData.certCopies[input.value] = numInput.value;
                            }
                        });
                    });
                }
            }

            function renderRequirements() {
                const c = document.getElementById('requirementsContent');
                let html = '';
                const borderStyle = 'border:1px solid #bbb;padding:24px 32px 18px 32px;border-radius:8px;background:#fff;margin-bottom:16px;max-width:700px;margin-left:auto;margin-right:auto;';
                const titleStyle = 'font-size:1.2em;font-weight:bold;margin-bottom:10px;text-align:center;';
                const noteStyle = 'color:#d00;font-style:italic;font-weight:bold;';
                const linkStyle = 'color:#0056b3;text-decoration:underline;';
                if (formData.transactionType === 'Assessment') {
                    switch (formData.assessmentType) {
                        case 'new_house':
                            html = `<div style="${borderStyle}">
                        <div style='${titleStyle}'>REQUIREMENTS: NEW DECLARATION (HOUSE/BUILDING)</div>
                        <ul>
                            <li>BUILDING FLOOR PLAN (AS-BUILT PLAN)</li>
                            <li>BUILDING PERMIT</li>
                            <li>CERT. OF OCCUPANCY</li>
                            <li>CERT. OF COMPLETION</li>
                            <li>BILL OF MATERIALS</li>
                            <li>SPECIFICATIONS</li>
                            <li>PICTURE OF HOUSE OR BUILDING (Front, Sides, Rear, Interior View)</li>
                            <li>AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)</li>
                            <li>I.D. OF BOTH OWNER AND REQUESTOR</li>
                            <li>NOTARIZED SWORN STATEMENT OF THE OWNER (<a href="#" style="${linkStyle}">Download Sworn Statement</a>)</li>
                        </ul>
                        <div style='margin-top:10px;'>Please bring all necessary documents on your scheduled appointment date.<br>Incomplete documents will not be processed.</div>
                    </div>`;
                            break;
                        case 'new_machinery':
                            html = `<div style="${borderStyle}">
                        <div style='${titleStyle}'>REQUIREMENTS: NEW DECLARATION (MACHINERIES)</div>
                        <ul>
                            <li>DETAILED LISTINGS OF MACHINERIES (DULY CERTIFIED)</li>
                            <li>ORIGINAL ACQUISITION COST</li>
                            <li>DATE OF ACQQUISITION</li>
                            <li>DATE OF OPERATION</li>
                            <li>BILL OF LADING</li>
                            <li>AUTHORITY OF AFFIANT</li>
                            <li>PICTURE OF HOUSE OR BUILDING (Front, Sides, Rear, Interior View)</li>
                            <li>AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)</li>
                            <li>NOTARIZED SWORN STATEMENT OF THE OWNER (<a href="#" style="${linkStyle}">Download Sworn Statement</a>)</li>
                        </ul>
                        <div style='margin-top:10px;'>Please bring all necessary documents on your scheduled appointment date.<br>Incomplete documents will not be processed.</div>
                    </div>`;
                            break;
                        case 'transfer':
                            html = `<div style="${borderStyle}">
                        <div style='${titleStyle}'>REQUIREMENTS: TRANSFER OF OWNERSHIP</div>
                        <ul>
                            <li>COPY OF TRANSFER/CONDO. CERT. OF TITLE (TCT/CCT)</li>
                            <li>COPY OF O.R. FROM REGISTRY OF DEEDS INDICATING DATE OF RELEASE</li>
                            <li>DEED OF ABSOLUTE SALE/EXTRA JUDICIAL PARTITION/DEED OF DONATION/CERT. OF SALE</li>
                            <li>CERTIFICATE AUTHORIZING REGISTRATION (BIR)</li>
                            <li>LATEST REALTY TAX RECEIPT</li>
                            <li>TRANSFER TAX RECEIPT</li>
                            <li>PICTURE OF PROPERTY / FOR BUILDINGS (Front, Sides, Rear, Interior View)</li>
                            <li>AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)</li>
                            <li>I.D. OF BOTH OWNER AND REQUESTOR</li>
                            <li>NOTARIZED SWORN STATEMENT OF THE OWNER (<a href="#" style="${linkStyle}">Download Sworn Statement</a>)</li>
                        </ul>
                        <div style='margin-top:10px;'>Please bring all necessary documents on your scheduled appointment date.<br>Incomplete documents will not be processed.</div>
                    </div>`;
                            break;
                        case 'consolidation':
                            html = `<div style="${borderStyle}">
                        <div style='${titleStyle}'>REQUIREMENTS: CONSOLIDATION</div>
                        <ul>
                            <li>APPROVED CONSOLIDATION PLAN</li>
                            <li>COPY OF NEW TRANSFER CERT. OF TITLE (NEW TCT)</li>
                            <li>COPY OF PREVIOUS TRANSFER CERT. OF TITLE (PREVIOUS TCT'S)</li>
                            <li>AFFIDAVIT OF CONSOLIDATION</li>
                            <li>LATEST REALTY TAX RECEIPT</li>
                            <li>IF WITH HOUSE/BUILDING, PICTURE OF FRONT, SIDES AND INTERIOR</li>
                            <li>AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)</li>
                            <li>I.D. OF BOTH OWNER AND REQUESTOR</li>
                            <li>NOTARIZED SWORN STATEMENT OF THE OWNER (<a href="#" style="${linkStyle}">Download Sworn Statement</a>)</li>
                        </ul>
                        <div style='margin-top:10px;'>Please bring all necessary documents on your scheduled appointment date.<br>Incomplete documents will not be processed.</div>
                    </div>`;
                            break;
                        case 'segregation':
                            html = `<div style="${borderStyle}">
                        <div style='${titleStyle}'>REQUIREMENTS: SEGREGATION</div>
                        <ul>
                            <li>APPROVED SUBDIVISION PLAN</li>
                            <li>COPY OF NEW TRANSFER CERT. OF TITLE (NEW TCT)</li>
                            <li>COPY OF PREVIOUS TRANSFER CERT. OF TITLE (MOTHER TCT)</li>
                            <li>DEED OF PARTITION</li>
                            <li>LATEST REALTY TAX RECEIPT</li>
                            <li>IF WITH HOUSE/BUILDING, PICTURE OF FRONT, SIDES AND INTERIOR</li>
                            <li>AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)</li>
                            <li>I.D. OF BOTH OWNER AND REQUESTOR</li>
                            <li>NOTARIZED SWORN STATEMENT OF THE OWNER (<a href="#" style="${linkStyle}">Download Sworn Statement</a>)</li>
                        </ul>
                        <div style='margin-top:10px;'>Please bring all necessary documents on your scheduled appointment date.<br>Incomplete documents will not be processed.</div>
                    </div>`;
                            break;
                        case 'reassessment':
                            html = `<div style="${borderStyle}">
                        <div style='${titleStyle}'>REQUIREMENTS: RE-ASSESSMENT</div>
                        <ul>
                            <li>BUILDING FLOOR PLAN (AS-BUILT PLAN)</li>
                            <li>BUILDING PERMIT</li>
                            <li>CERT. OF OCCUPANCY</li>
                            <li>CERT. OF COMPLETION</li>
                            <li>PICTURE OF HOUSE OR BUILDING (Front, Sides, Rear, Interior View)</li>
                            <li>LATEST REALTY TAX RECEIPT</li>
                            <li>AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)</li>
                            <li>I.D. OF BOTH OWNER AND REQUESTOR</li>
                            <li>NOTARIZED SWORN STATEMENT OF THE OWNER (<a href="#" style="${linkStyle}">Download Sworn Statement</a>)</li>
                        </ul>
                        <div style='margin-top:10px;'>Please bring all necessary documents on your scheduled appointment date.<br>Incomplete documents will not be processed.</div>
                    </div>`;
                            break;
                        case 'cancel':
                            html = `<div style="${borderStyle}">
                        <div style='${titleStyle}'>REQUIREMENTS FOR OTHER TRANSACTIONS: CANCELLATION</div>
                        <ul>
                            <li>REQUEST LETTER STATING THE REASON OF CANCELLATION (eg. Demolished, Duplication, Machine Pull-out, etc)</li>
                            <li>PROOF OF CANCELLATION (such as Demolition Permit, Certification from Fire, Pull-out Order for machineries, etc.)</li>
                            <li>PICTURE OF THE PROPERTY</li>
                            <li>LATEST REALTY TAX RECEIPT</li>
                            <li>AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)</li>
                            <li>I.D. OF BOTH OWNER AND REQUESTOR</li>
                        </ul>
                    </div>`;
                            break;
                        case 'correction':
                            html = `<div style="${borderStyle}">
                        <div style='${titleStyle}'>REQUIREMENTS FOR OTHER TRANSACTIONS: CORRECTION</div>
                        <ul>
                            <li>Please bring all supporting documents that can be our reference for the correction and the LETTER stating the purpose of request.</li>
                        </ul>
                        <div style='margin-top:10px;'>IF YOU ARE NOT THE OWNER</div>
                        <ul>
                            <li>PHOTOCOPY OF VALID I.D. OF THE OWNER</li>
                            <li>AUTHORIZATION FROM THE OWNER</li>
                            <li>PHOTOCOPY OF VALID I.D. OF REQUESTOR</li>
                            <li><a href="#" style="${linkStyle}">Download Correction Form</a></li>
                        </ul>
                    </div>`;
                            break;
                        case 'untagging':
                            html = `<div style="${borderStyle}">
                        <div style='${titleStyle}'>REQUIREMENTS FOR OTHER TRANSACTIONS: UNTAGGING OF IDLE LANDS</div>
                        <ul>
                            <li>Accomplished Form of "Untagging of Idle Land" Attached herewith. <a href="#" style="${linkStyle}">Download Untagging Idle Land Form</a></li>
                            <li>Proof of non coverage from idle land tax as provided by the Local Government Code:
                                <ul>
                                    <li>Please provide photo that the property now has been covered by improvement/s (please attach building permit or tax declaration)</li>
                                </ul>
                            </li>
                            <li>Proof of exemption from the imposition of Idle Land tax as provided by the Local Government Code (force majeure/civil disturbance/calamity/legal or physical circumstance that prevents the owner from improving the property).</li>
                        </ul>
                    </div>`;
                            break;
                        case 'undeclared':
                            html = `<div style="${borderStyle}">
                        <div style='${titleStyle}'>REQUIREMENTS FOR OTHER TRANSACTIONS: UNDECLARED/REVISION</div>
                        <div style='font-style:italic;margin-bottom:8px;'>(INITIAL REQUIREMENTS)</div>
                        <div style='margin-bottom:10px;'>Please bring all supporting documents that can be our reference for the request and the letter stating the purpose of request.</div>
                        <ul>
                            <li>APPROVED SURVEY PLAN</li>
                            <li>CERTIFIED COPY OF TRANSFER CERT. OF TITLE (TCT)</li>
                            <li>CERTIFIED COPY OF TECHNICAL DESCRIPTION</li>
                            <li>IF WITH HOUSE/BUILDING, PICTURE OF FRONT, SIDES AND INTERIOR</li>
                            <li>AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)</li>
                            <li>I.D. OF BOTH OWNER AND REQUESTOR</li>
                            <li>NOTARIZED SWORN STATEMENT OF THE OWNER (<a href="#" style="${linkStyle}">Download Sworn Statement</a>)</li>
                            <li><span style='${noteStyle}'>* ADDITIONAL DOCUMENTS MAY BE REQUIRED UPON INITIAL REVIEW OF YOUR DOCUMENTS.</span></li>
                        </ul>
                    </div>`;
                            break;
                        default:
                            html = '';
                    }
                } else if (formData.transactionType === 'Certification') {
                    html = `<div style="${borderStyle}">
                <div style='${titleStyle}'>REQUIREMENTS: CERTIFICATES</div>
                <div style='margin-bottom:10px;'>Please bring the following upon release:</div>
                <ul>
                    <li>PHOTOCOPY OF VALID I.D. OF THE OWNER</li>
                    <li>AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)</li>
                    <li>PHOTOCOPY OF VALID I.D. OF REQUESTOR</li>
                    <li>OFFICIAL RECEIPT FOR FEES (To be paid at City Treasurer's Miscellaneous Division on the date of release)</li>
                </ul>`;
                    if (formData.certTypes && formData.certTypes.includes('traceback')) {
                        html += `<div style='font-weight:bold;margin-top:10px;'>Additional Requirements for TRACEBACK</div>
                <ul>
                    <li>Formal Letter of request stating the purpose and relationship to the owner</li>
                    <li>Death Certificate of Owner (if for extrajudicial settlement of estate tax)</li>
                </ul>`;
                    }
                    html += `</div>`;
                } else if (formData.transactionType === 'Certificate of No Property') {
                    html = `<div style="${borderStyle}">
                <div style='${titleStyle}'>REQUIREMENTS FOR NO PROPERTY</div>
                <div style='margin-bottom:10px;'>Please bring the following upon pick-up:</div>
                <ul>
                    <li>VALID I.D. OF REQUESTOR</li>
                    <li>FOR BANK OR COMPANY REQUESTS: Please bring request letter from the company with photocopy of valid I.D. of signatory</li>
                    <li>OFFICIAL RECEIPT FOR FEES (To be paid at City Treasurer's Miscellaneous Division on the date of release)</li>
                </ul>
            </div>`;
                }
                c.innerHTML = html;
            }

            function renderSpecialStep() {
                const c = document.getElementById('specialStepContent');
                if (formData.transactionType === 'Certification' && formData.certTypes && formData.certTypes.includes('traceback')) {
                    const currentYear = new Date().getFullYear();
                    c.innerHTML = `
            <div style="max-width:600px;margin:0 auto;padding:32px 24px 24px 24px;background:#fff;border-radius:10px;border:1px solid #ccc;">
                <h2 style="text-align:center;font-weight:bold;margin-bottom:24px;letter-spacing:1px;">TRACEBACK</h2>
                <div style="margin-bottom:18px;">
                    <span style="font-size:1.15em;font-weight:bold;">Specify Year</span><br>
                    <span style="font-size:0.98em;color:#444;">For Certified True Copy of TD</span><br>
                    <span style="font-size:0.92em;color:#888;">(Skipping this question will be assumed current)</span>
                </div>
                <div style="margin-bottom:18px;">
                    <label style="display:block;margin-bottom:8px;">
                        <input type="radio" name="tracebackYearOption" value="current" checked> Current
                    </label>
                    <label style="display:block;margin-bottom:8px;">
                        <input type="radio" name="tracebackYearOption" value="others"> Others:
                        <input type="number" id="tracebackYearInput" name="tracebackYear" placeholder="YYYY" min="1970" max="${currentYear}" style="margin-left:8px;width:90px;" disabled>
                    </label>
                    <div style="font-size:0.92em;color:#888;margin-left:28px;">Years only between ${currentYear}-1970</div>
                </div>
                <div class="step-buttons" style="text-align:right;">
                    <button type="button" onclick="prevStep(4)" style="background:#e53935;color:#fff;padding:8px 24px;border:none;border-radius:4px;">Back</button>
                    <button type="button" onclick="saveTracebackYearAndContinue()" style="background:#003366;color:#fff;padding:8px 24px;border:none;border-radius:4px;">Continue</button>
                </div>
            </div>
        `;
                    // Enable/disable year input
                    setTimeout(() => {
                        const radios = document.getElementsByName('tracebackYearOption');
                        const yearInput = document.getElementById('tracebackYearInput');
                        radios.forEach(radio => {
                            radio.onchange = function () {
                                if (this.value === 'others') {
                                    yearInput.disabled = false;
                                    yearInput.focus();
                                } else {
                                    yearInput.disabled = true;
                                    yearInput.value = '';
                                }
                            };
                        });
                    }, 0);
                }
            }

            function saveTracebackYearAndContinue() {
                const radios = document.getElementsByName('tracebackYearOption');
                let value = 'Current';
                let valid = true;
                let errorMsg = '';
                radios.forEach(radio => {
                    if (radio.checked) {
                        if (radio.value === 'others') {
                            const yearInput = document.getElementById('tracebackYearInput');
                            const year = parseInt(yearInput.value, 10);
                            if (!yearInput.value) {
                                valid = false;
                                errorMsg = 'Please enter a year.';
                            } else if (isNaN(year) || year < 1970 || year > 2024) {
                                valid = false;
                                errorMsg = 'Year must be between 1970 and 2024.';
                            } else {
                                value = yearInput.value;
                            }
                        }
                    }
                });
                // Show error if invalid
                let existingError = document.getElementById('tracebackYearError');
                if (!existingError) {
                    const label = document.querySelector('input#tracebackYearInput')?.parentElement;
                    if (label) {
                        const errDiv = document.createElement('div');
                        errDiv.id = 'tracebackYearError';
                        errDiv.style.color = '#d00';
                        errDiv.style.fontWeight = 'bold';
                        errDiv.style.marginTop = '4px';
                        label.appendChild(errDiv);
                    }
                    existingError = document.getElementById('tracebackYearError');
                }
                if (!valid) {
                    if (existingError) existingError.textContent = errorMsg;
                    return;
                } else {
                    if (existingError) existingError.textContent = '';
                }
                formData.tracebackYear = value;
                nextStep(4);
            }

            function renderReview() {
                const c = document.getElementById('reviewContent');
                let html = `
                <div style="max-width: 800px; margin: 0 auto; padding: 0;">
                    <div style="text-align: center; margin-bottom: 30px;">
                        <h3 style="color: #003366; margin: 0 0 8px 0; font-size: 24px;">
                            Review Your Application
                        </h3>
                        <p style="color: #666; margin: 0; font-size: 14px;">
                            Please verify all information is correct before submitting
                        </p>
                    </div>

                    <div style="display: grid; gap: 20px;">`;

                // Transaction Details Card
                html += `
                        <div style="border: 1px solid #ddd; border-radius: 6px; background: #fff;">
                            <div style="background: #f8f9fa; padding: 15px; border-bottom: 1px solid #ddd;">
                                <h4 style="margin: 0; font-size: 16px; color: #333;">Transaction Details</h4>
                            </div>
                            <div style="padding: 20px;">`;
                if (formData.transactionType) {
                    html += `
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #eee;">
                                    <span style="font-weight: 600; color: #555;">Transaction Type:</span>
                                    <span style="color: #003366; font-weight: 500;">${formData.transactionType}</span>
                                </div>`;
                }

                if (formData.transactionType === 'Assessment' && formData.assessmentType) {
                    const formattedType = formData.assessmentType.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                    html += `
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0;">
                                    <span style="font-weight: 600; color: #555;">Assessment Type:</span>
                                    <span style="color: #666;">${formattedType}</span>
                                </div>`;
                }

                html += `
                            </div>
                        </div>`; // Property Information (for Assessment and Certification)
                if (formData.transactionType === 'Assessment' || formData.transactionType === 'Certification') {
                    html += `
                        <div style="border: 1px solid #ddd; border-radius: 6px; background: #fff;">
                            <div style="background: #f8f9fa; padding: 15px; border-bottom: 1px solid #ddd;">
                                <h4 style="margin: 0; font-size: 16px; color: #333;">Property Information</h4>
                            </div>
                            <div style="padding: 20px;">`;

                    const propertyFields = [{
                        id: 'owner_name',
                        label: "Owner's Name"
                    },
                    {
                        id: 'title_number',
                        label: 'Title Number'
                    },
                    {
                        id: 'unit_no',
                        label: 'Unit No.'
                    },
                    {
                        id: 'lot_no',
                        label: 'Lot No.'
                    },
                    {
                        id: 'block_no',
                        label: 'Block No.'
                    },
                    {
                        id: 'street',
                        label: 'Street'
                    },
                    {
                        id: 'location',
                        label: 'Location'
                    },
                    {
                        id: 'barangay',
                        label: 'Barangay'
                    }
                    ];

                    propertyFields.forEach((field, index) => {
                        const element = document.getElementById(field.id);
                        if (element && element.value.trim()) {
                            const isLast = index === propertyFields.length - 1;
                            html += `
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; ${!isLast ? 'border-bottom: 1px solid #eee;' : ''}">
                                    <span style="font-weight: 600; color: #555;">${field.label}:</span>
                                    <span style="color: #333;">${element.value}</span>
                                </div>`;
                        }
                    });

                    // Tax Declaration Numbers
                    if (typeof taxDecList !== 'undefined' && taxDecList.length > 0) {
                        html += `
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-top: 1px solid #eee;">
                                    <span style="font-weight: 600; color: #555;">Tax Declaration Numbers:</span>
                                    <span style="color: #333;">${taxDecList.join(', ')}</span>
                                </div>`;
                    }

                    html += `
                            </div>
                        </div>`;
                }

                // Certification Transaction Review
                if (formData.transactionType === 'Certification' && formData.certTypes) {
                    html += `
                        <div style="border: 1px solid #ddd; border-radius: 6px; background: #fff;">
                            <div style="background: #f8f9fa; padding: 15px; border-bottom: 1px solid #ddd;">
                                <h4 style="margin: 0; font-size: 16px; color: #333;">Certificates Requested</h4>
                            </div>
                            <div style="padding: 20px;">`;

                    // Simple certificate table
                    html += `
                                <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
                                    <thead>
                                        <tr style="background: #f8f9fa;">
                                            <th style="padding: 10px; text-align: left; font-weight: 600; color: #333; border-bottom: 1px solid #ddd;">Certificate Type</th>
                                            <th style="padding: 10px; text-align: center; font-weight: 600; color: #333; border-bottom: 1px solid #ddd; width: 100px;">Copies</th>
                                            <th style="padding: 10px; text-align: right; font-weight: 600; color: #333; border-bottom: 1px solid #ddd; width: 80px;">Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>`;

                    let totalCopies = 0;
                    let totalPrice = 0;

                    formData.certTypes.forEach((cert, index) => {
                        let certLabel = cert;
                        let copies = '';
                        let pricePerCopy = 75; // Default for others

                        const certificatePrices = {
                            'tax_copy': 50,
                            'no_improvement': 50,
                            'land_holdings': 50,
                            'taxmap': 100,
                            'traceback': 50,
                            'others': 75
                        };

                        if (cert === 'others') {
                            // Handle "others" certificate
                            document.querySelectorAll('.certType').forEach(cb => {
                                if (cb.value === 'others' && cb.checked) {
                                    const card = cb.closest('.cert-card');
                                    const otherDropdown = card.querySelector('.otherCertInput');
                                    const customInput = card.querySelector('.customCertInput');

                                    if (otherDropdown && otherDropdown.value) {
                                        if (otherDropdown.value === 'OTHER_CUSTOM' && customInput && customInput.value) {
                                            certLabel = customInput.value;
                                        } else {
                                            certLabel = otherDropdown.value;
                                        }
                                    }
                                }
                            });

                            if (formData.certCopies && formData.certCopies[certLabel]) {
                                copies = formData.certCopies[certLabel];
                            } else if (formData.certCopies && formData.certCopies['others']) {
                                copies = formData.certCopies['others'];
                            }
                        } else {
                            if (formData.certCopies && formData.certCopies[cert]) {
                                copies = formData.certCopies[cert];
                            }
                            pricePerCopy = certificatePrices[cert] || 75;
                        }

                        const copiesNum = parseInt(copies, 10) || 0;
                        const lineTotal = pricePerCopy * copiesNum;
                        totalCopies += copiesNum;
                        totalPrice += lineTotal;

                        const formattedCertLabel = certLabel.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                        const isLast = index === formData.certTypes.length - 1;
                        html += `
                                            <tr style="border-bottom: ${!isLast ? '1px solid #eee' : 'none'};">
                                                <td style="padding: 10px; color: #333;">${formattedCertLabel}</td>
                                                <td style="padding: 10px; text-align: center; color: #666;">${copies}</td>
                                                <td style="padding: 10px; text-align: right; color: #333;">₱${lineTotal}</td>
                                            </tr>`;
                    });

                    html += `
                                        </tbody>
                                        <tfoot>
                                            <tr style="background: #f8f9fa; border-top: 1px solid #ddd;">
                                                <td style="padding: 12px 10px; font-weight: bold; color: #333;">TOTAL</td>
                                                <td style="padding: 12px 10px; text-align: center; font-weight: bold; color: #003366;">${totalCopies}</td>
                                                <td style="padding: 12px 10px; text-align: right; font-weight: bold; color: #003366;">₱${totalPrice}</td>
                                            </tr>
                                        </tfoot>
                                    </table>`;

                    // Traceback year if applicable
                    if (formData.certTypes.includes('traceback') && formData.tracebackYear) {
                        let tracebackYearDisplay = '';
                        if (formData.tracebackYear === 'Current') {
                            tracebackYearDisplay = String(new Date().getFullYear());
                        } else {
                            tracebackYearDisplay = formData.tracebackYear;
                        }
                        html += `
                                <div style="background: #f0f8ff; border: 1px solid #ddd; padding: 12px; border-radius: 4px; margin-top: 15px;">
                                    <span style="font-weight: 600; color: #333;">Traceback Year:</span>
                                    <span style="color: #666;">${tracebackYearDisplay}</span>
                                </div>`;
                    }

                    html += `
                            </div>
                        </div>`;
                } // Certificate of No Property Review
                else if (formData.transactionType === 'Certificate of No Property') {
                    html += `
                        <div style="border: 1px solid #ddd; border-radius: 6px; background: #fff;">
                            <div style="background: #f8f9fa; padding: 15px; border-bottom: 1px solid #ddd;">
                                <h4 style="margin: 0; font-size: 16px; color: #333;">Certificate of No Property</h4>
                            </div>
                            <div style="padding: 20px;">`;

                    html += `
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #eee;">
                                    <span style="font-weight: 600; color: #555;">Certificate Type:</span>
                                    <span style="color: #003366; font-weight: 500;">Certificate of No Property</span>
                                </div>`;

                    if (formData.noPropertyNames) {
                        const nameList = formData.noPropertyNames.split(/[;\n]/).map(name => name.trim()).filter(name => name);
                        html += `
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; padding: 10px 0; border-bottom: 1px solid #eee;">
                                    <span style="font-weight: 600; color: #555;">Name/s to be Searched:</span>
                                    <div style="text-align: right; max-width: 60%;">`;

                        nameList.forEach((name, index) => {
                            html += `<div style="color: #333; margin-bottom: ${index < nameList.length - 1 ? '4px' : '0'};">${name}</div>`;
                        });

                        html += `
                                    </div>
                                </div>`;
                    }

                    html += `
                                <div style="background: #fff9c4; border: 1px solid #f9c74f; padding: 12px; border-radius: 4px; margin-top: 15px;">
                                    <span style="font-weight: 600; color: #333;">Processing Fee: </span>
                                    <span style="color: #333; font-weight: bold;">₱100.00</span>
                                </div>`;

                    html += `
                            </div>
                        </div>`;
                }

                // Requestor Information (always shown)
                html += `
                        <div style="border: 1px solid #ddd; border-radius: 6px; background: #fff;">
                            <div style="background: #f8f9fa; padding: 15px; border-bottom: 1px solid #ddd;">
                                <h4 style="margin: 0; font-size: 16px; color: #333;">Requestor Information</h4>
                            </div>
                            <div style="padding: 20px;">`;

                const requestorFields = [{
                    id: 'requestor_name',
                    label: 'Full Name'
                },
                {
                    id: 'requestor_address',
                    label: 'Address'
                },
                {
                    id: 'contact_number',
                    label: 'Contact Number'
                },
                {
                    id: 'email_address',
                    label: 'Email Address'
                },
                {
                    id: 'purpose',
                    label: 'Purpose'
                }
                ];

                requestorFields.forEach((field, index) => {
                    const element = document.getElementById(field.id);
                    if (element && element.value.trim()) {
                        const isLast = index === requestorFields.length - 1;
                        html += `
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; ${!isLast ? 'border-bottom: 1px solid #eee;' : ''}">
                                    <span style="font-weight: 600; color: #555;">${field.label}:</span>
                                    <span style="color: #333; text-align: right; max-width: 60%;">${element.value}</span>
                                </div>`;
                    }
                });

                html += `
                            </div>
                        </div>`;

                // Simple Summary Notice
                html += `
                        <div style="background: #f0f8ff; border: 1px solid #4caf50; border-radius: 6px; padding: 20px; text-align: center;">
                            <h4 style="margin: 0 0 10px 0; color: #2e7d32; font-size: 16px;">Ready to Submit</h4>
                            <p style="color: #388e3c; margin: 0; font-size: 14px; line-height: 1.4;">
                                Please review all information above. Once submitted, you will receive a confirmation email with your reference number and appointment details.
                            </p>
                        </div>`;

                html += `
                    </div>
                </div>`;

                c.innerHTML = html;
            }

            // Add dynamic Tax Dec table logic
            let taxDecList = [];
            document.getElementById('addTaxDecBtn').onclick = function () {

                const input = document.getElementById('tax_declaration_nos');
                const val = input.value.trim();
                const error = document.getElementById('taxDecInputError');
                error.style.display = 'none';
                if (!val) {
                    error.textContent = 'Please enter a value.';
                    error.style.display = 'block';
                    return;
                }
                if (val.length > 200) {
                    error.textContent = 'Maximum 200 characters.';
                    error.style.display = 'block';
                    return;
                }
                if (taxDecList.includes(val.toUpperCase())) {
                    error.textContent = 'Duplicate entry.';
                    error.style.display = 'block';
                    return;
                }
                if (taxDecList.length >= 10) {
                    error.textContent = 'Maximum 10 entries allowed.';
                    error.style.display = 'block';
                    return;
                }
                taxDecList.push(val.toUpperCase());
                input.value = '';
                renderTaxDecTable();
            };

            function renderTaxDecTable() {
                const tbody = document.getElementById('taxDecTableBody');
                tbody.innerHTML = '';
                taxDecList.forEach((td, i) => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `<td style='text-align:center;'>${i + 1}</td><td>${td}</td><td><button type='button' onclick='removeTaxDec(${i})' style='background:#e53935;color:#fff;padding:4px 12px;border:none;border-radius:4px;'>Remove</button></td>`;
                    tbody.appendChild(tr);
                });
            }

            function removeTaxDec(idx) {
                taxDecList.splice(idx, 1);
                renderTaxDecTable();
            }

            function validatePropertyInfo() {
                let valid = true;

                function showError(id, msg) {
                    const e = document.getElementById(id);
                    e.textContent = msg;
                    e.style.display = 'block';
                }

                function clearError(id) {
                    const e = document.getElementById(id);
                    e.textContent = '';
                    e.style.display = 'none';
                }
                // Owner's Name
                const ownerName = document.getElementById('owner_name').value.trim();
                if (!ownerName) {
                    showError('ownerNameError', 'Required');
                    valid = false;
                } else {
                    clearError('ownerNameError');
                }
                // Tax Dec Table
                if (taxDecList.length === 0) {
                    showError('taxDecTableError', 'At least one Tax Declaration Number is required.');
                    valid = false;
                } else {
                    clearError('taxDecTableError');
                }
                // Title No
                const titleNo = document.getElementById('title_number').value.trim();
                if (!titleNo) {
                    showError('titleNoError', 'Required');
                    valid = false;
                } else {
                    clearError('titleNoError');
                }
                // Location
                const location = document.getElementById('location').value.trim();
                if (!location) {
                    showError('locationError', 'Required');
                    valid = false;
                } else {
                    clearError('locationError');
                }
                // Barangay
                const barangay = document.getElementById('barangay').value;
                if (!barangay) {
                    showError('barangayError', 'Required');
                    valid = false;
                } else {
                    clearError('barangayError');
                }
                if (valid) nextStep(5);
            }

            function validateRequestorInfo() {
                let valid = true;

                function showError(id, msg) {
                    const e = document.getElementById(id);
                    e.textContent = msg;
                    e.style.display = 'block';
                }

                function clearError(id) {
                    const e = document.getElementById(id);
                    e.textContent = '';
                    e.style.display = 'none';
                }
                // Name
                const name = document.getElementById('requestor_name').value.trim();
                if (!name) {
                    showError('requestorNameError', 'Required');
                    valid = false;
                } else {
                    clearError('requestorNameError');
                }
                // Address
                const address = document.getElementById('requestor_address').value.trim();
                if (!address) {
                    showError('requestorAddressError', 'Required');
                    valid = false;
                } else {
                    clearError('requestorAddressError');
                }
                // Contact
                const contact = document.getElementById('contact_number').value.trim();
                if (!contact || !/^\d{7,15}$/.test(contact)) {
                    showError('requestorContactError', 'Enter a valid contact number.');
                    valid = false;
                } else {
                    clearError('requestorContactError');
                }
                // Email
                const email = document.getElementById('email_address').value.trim();
                if (!email || !/^\S+@\S+\.\S+$/.test(email)) {
                    showError('requestorEmailError', 'Enter a valid email address.');
                    valid = false;
                } else {
                    clearError('requestorEmailError');
                }
                // Purpose
                const purpose = document.getElementById('purpose').value.trim();
                if (!purpose) {
                    showError('requestorPurposeError', 'Required');
                    valid = false;
                } else {
                    clearError('requestorPurposeError');
                }
                if (valid) nextStep(6);
            }

            function validateNoPropertyNames() {
                const names = document.getElementById('noPropertyNames').value.trim();
                const errorMsg = document.getElementById('noPropertyErrorMsg');
                if (!names) {
                    errorMsg.textContent = 'Please enter at least one name to be searched.';
                    errorMsg.style.display = 'block';
                    return;
                }
                errorMsg.style.display = 'none';
                nextStep(9); // Go to requestor info after property verification
            }

            function verifyProperties() {
                const names = document.getElementById('noPropertyNames').value.trim();
                const resultsDiv = document.getElementById('verificationResults');
                const continueBtn = document.getElementById('continueAfterVerification');

                if (!names) {
                    alert('Please enter property names first.');
                    return;
                }

                // Simulate verification process
                resultsDiv.innerHTML = '<p><strong>Verifying properties...</strong></p>';

                setTimeout(() => {
                    const nameList = names.split(/[,\n]/).map(name => name.trim()).filter(name => name);
                    let resultsHtml = '<h4>Verification Results:</h4><ul>';

                    nameList.forEach(name => {
                        // Simulate verification - in real implementation, this would check against database
                        resultsHtml += `<li><strong>${name}</strong>: <span style="color:green;">✓ No property ownership found</span></li>`;
                    });

                    resultsHtml += '</ul><p style="color:green;font-weight:bold;">✓ Verification Complete - No property ownership found for any of the provided names.</p>';
                    resultsDiv.innerHTML = resultsHtml;
                    continueBtn.style.display = 'inline-block';
                }, 2000); // 2 second delay to simulate verification process
            }

            // Utility: Go to any step programmatically (respects validation for property/requestor info)
            function goToStep(step) {
                if (step === 5) {
                    validatePropertyInfo();
                } else if (step === 6) {
                    validateRequestorInfo();
                } else {
                    showStep(step);
                }
            }

            // Removed utility: Start Certification of No Property Flow

            // Override form submit for AJAX
            const form = document.getElementById('multiStepForm');
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                let payload = {};
                // Assessment Transaction
                if (formData.transactionType === 'Assessment') {
                    payload = {
                        transaction_type: 'Assessment',
                        sub_transaction: formData.assessmentType || '',
                        owner_name: document.getElementById('owner_name').value,
                        tax_declaration_nos: (typeof taxDecList !== 'undefined' ? taxDecList.join(', ') : ''),
                        title_number: document.getElementById('title_number').value,
                        unit_no: document.getElementById('unit_no').value,
                        lot_no: document.getElementById('lot_no').value,
                        block_no: document.getElementById('block_no').value,
                        street: document.getElementById('street').value,
                        location: document.getElementById('location').value,
                        barangay: document.getElementById('barangay').value,
                        requestor_name: document.getElementById('requestor_name').value,
                        requestor_address: document.getElementById('requestor_address').value,
                        contact_number: document.getElementById('contact_number').value,
                        email_address: document.getElementById('email_address').value,
                        purpose: document.getElementById('purpose').value
                    };
                }
                // Certification Transaction
                else if (formData.transactionType === 'Certification') {
                    payload = {
                        transaction_type: 'Certification',
                        cert_types: formData.certTypes ? JSON.stringify(formData.certTypes) : '',
                        cert_copies: formData.certCopies ? JSON.stringify(formData.certCopies) : '',
                        traceback_year: formData.tracebackYear || '',
                        owner_name: document.getElementById('owner_name').value,
                        tax_declaration_nos: (typeof taxDecList !== 'undefined' ? taxDecList.join(', ') : ''),
                        title_number: document.getElementById('title_number').value,
                        unit_no: document.getElementById('unit_no').value,
                        lot_no: document.getElementById('lot_no').value,
                        block_no: document.getElementById('block_no').value,
                        street: document.getElementById('street').value,
                        location: document.getElementById('location').value,
                        barangay: document.getElementById('barangay').value,
                        requestor_name: document.getElementById('requestor_name').value,
                        requestor_address: document.getElementById('requestor_address').value,
                        contact_number: document.getElementById('contact_number').value,
                        email_address: document.getElementById('email_address').value,
                        purpose: document.getElementById('purpose').value
                    };
                } // Certificate of No Property Transaction
                else if (formData.transactionType === 'Certificate of No Property') {
                    // Ensure we capture the latest value from the textarea
                    const noPropertyNames = document.getElementById('noPropertyNames')?.value.trim() || formData.noPropertyNames || '';
                    payload = {
                        transaction_type: 'Certificate of No Property',
                        names_to_search: noPropertyNames,
                        requestor_name: document.getElementById('requestor_name').value,
                        requestor_address: document.getElementById('requestor_address').value,
                        contact_number: document.getElementById('contact_number').value,
                        email_address: document.getElementById('email_address').value,
                        purpose: document.getElementById('purpose').value
                    };
                }
                // Validate that we have a valid transaction type
                else {
                    alert('Invalid transaction type. Please select a valid transaction type.');
                    return;
                }

                // Add CSRF token to AJAX request
                const csrfToken = document.querySelector('input[name="csrf_test_name"]')?.value || '';

                // Validate that we have a payload before sending
                if (!payload.transaction_type) {
                    alert('Please complete all required fields before submitting.');
                    return;
                }

                // Add debugging logs to capture request details
                console.log('Payload:', payload);
                console.log('CSRF Token:', csrfToken);

                // Show loading overlay
                const loadingOverlay = document.getElementById('loading-overlay');
                const submitBtn = document.getElementById('submitBtn');

                loadingOverlay.classList.add('show');
                submitBtn.disabled = true;
                submitBtn.classList.add('btn-loading');
                submitBtn.textContent = 'Submitting...';

                fetch('<?= base_url('application/submit') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(payload)
                })
                    .then(response => {
                        console.log('Response Status:', response.status);
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    }).then(data => {
                        // Hide loading overlay and reset button
                        const loadingOverlay = document.getElementById('loading-overlay');
                        const submitBtn = document.getElementById('submitBtn');

                        loadingOverlay.classList.remove('show');
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('btn-loading');
                        submitBtn.textContent = 'Submit Application';

                        console.log('Response Data:', data);
                        if (data.success) {
                            showSubmissionModal(data);
                        } else {
                            alert(data.message || 'Submission failed. Please try again.');
                        }
                    }).catch(err => {
                        // Hide loading overlay and reset button
                        const loadingOverlay = document.getElementById('loading-overlay');
                        const submitBtn = document.getElementById('submitBtn');

                        loadingOverlay.classList.remove('show');
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('btn-loading');
                        submitBtn.textContent = 'Submit Application';

                        console.error('Fetch Error:', err);
                        alert('Submission failed. Please check your connection and try again.');
                    });
            });

            function showSubmissionModal(data) {
                // Fill modal with details using the new response format
                document.getElementById('modalRefNo').textContent = data.transaction_code || '';

                // Use appointment date from backend response or calculate
                const appointmentDate = data.data?.appointment_date || (() => {
                    const d = new Date();
                    let daysToAdd = 5; // 5 business days as per backend
                    let count = 0;
                    while (count < daysToAdd) {
                        d.setDate(d.getDate() + 1);
                        if (d.getDay() !== 0 && d.getDay() !== 6) count++;
                    }
                    return d.toLocaleDateString();
                })();

                document.getElementById('modalSchedule').textContent = appointmentDate;

                // Review details (summary) using new response format
                let html = '';
                if (data.data) {
                    html += '<div style="text-align:left;">';
                    html += '<p><strong>Transaction Type:</strong> ' + (data.data.transaction_type || '') + '</p>';
                    if (data.data.requestor_name) html += '<p><strong>Requestor:</strong> ' + data.data.requestor_name + '</p>';
                    html += '</div>';
                }
                document.getElementById('modalDetails').innerHTML = html; // Show modal with new class
                const modal = document.getElementById('submissionModal');
                modal.classList.add('show');
            }

            function closeSubmissionModal() {
                document.getElementById('submissionModal').style.display = 'none';
                window.location.reload();
            }

            // Initialize the form when page loads
            document.addEventListener('DOMContentLoaded', function () {
                // Start with step 1 and set up required attributes
                showStep(1);
            });
        </script>
    </div> <!-- End main-content -->
</body>

</html>