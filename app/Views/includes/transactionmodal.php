<!-- ================================ -->
<!-- MULTI-STEP TRANSACTION MODAL -->
<!-- ================================ -->

<style>
    /* Enhanced Loading Overlay (from application form) */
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
        z-index: 10000;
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

    /* Full-screen overrides for the transaction modal */
    #newTransactionModal.transac-modal {
        align-items: stretch;
    }

    #newTransactionModal .transac-modal-content {
        width: 100%;
        max-width: 100%;
        height: 100vh;
        max-height: 100vh;
        margin: 0;
        border-radius: 0;
        box-shadow: none;
    }

    #newTransactionModal .transac-modal-body {
        max-height: calc(100vh - 140px);
        overflow-y: auto;
        padding: 20px;
        background: #fff;
    }

    @media (max-width: 576px) {
        #newTransactionModal .transac-modal-content {
            width: 100%;
            height: 100vh;
            margin: 0;
            max-width: 100%;
            max-height: 100vh;
        }

        #newTransactionModal .transac-modal-body {
            max-height: calc(100vh - 130px);
            padding: 16px;
        }
    }

    /* Enhanced Button Loading State */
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

    /* Clickable Certificate Card Styles */
    .cert-card {
        cursor: pointer;
        transition: all 0.2s ease;
        border: 2px solid #e9ecef;
        position: relative;
        padding: 16px;
        border-radius: 8px;
        background: white;
    }

    .cert-card::before {
        content: "Click to select";
        position: absolute;
        top: 8px;
        right: 8px;
        font-size: 10px;
        color: #6c757d;
        opacity: 0.7;
        transition: opacity 0.2s ease;
    }

    .cert-card:hover::before {
        opacity: 1;
        color: #007bff;
    }

    .cert-card:hover {
        border-color: #007bff;
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.15);
        transform: translateY(-2px);
    }

    .cert-card input[type="checkbox"]:checked+.cert-title {
        color: #007bff;
        font-weight: 600;
    }

    .cert-card input[type="checkbox"]:checked~.cert-details .cert-price {
        color: #28a745;
        font-weight: 600;
    }

    .cert-card.selected {
        border-color: #007bff;
        background-color: #f8f9ff;
    }

    .cert-card .cert-title {
        font-weight: 500;
        transition: color 0.2s ease;
    }

    .cert-card .cert-details {
        margin-top: 8px;
    }

    .cert-card .cert-price {
        font-size: 1.1em;
        font-weight: 600;
        color: #28a745;
        transition: color 0.2s ease;
    }

    .cert-card .cert-copies {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 8px;
    }

    .cert-card .cert-copies input {
        width: 60px;
        text-align: center;
    }

    .cert-card .others-selection,
    .cert-card .traceback-year {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #e9ecef;
    }

    .cert-card .others-selection select,
    .cert-card .traceback-year select,
    .cert-card .others-selection input,
    .cert-card .traceback-year input {
        margin-top: 8px;
    }

    /* Download Button Styles */
    .download-btn {
        background: transparent;
        color: #007bff;
        border: none;
        padding: 8px 16px;
        border-radius: 4px;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-left: 8px;
        text-decoration: none;
        font-weight: 500;
    }

    .download-btn:hover {
        background: rgba(0, 123, 255, 0.1);
        color: #0056b3;
        text-decoration: underline;
        transform: translateY(-1px);
    }

    .download-btn:active {
        transform: translateY(0);
        background: rgba(0, 123, 255, 0.2);
    }

    .download-btn i {
        font-size: 12px;
    }
</style>

<div id="newTransactionModal" class="transac-modal">
    <div class="transac-modal-content">
        <button class="transac-modal-close-btn" onclick="closeTransactionModal()">&times;</button>

        <div class="transac-modal-body">
            <form id="transactionApplicationForm">
                <!-- Step 1: Select Transaction Type -->
                <div class="transaction-step active" id="selectTransactionType">
                    <div class="step-header">
                        <h4><i class="fas fa-list-ul"></i> Select Type of Transaction</h4>
                        <p class="text-muted">Choose the service you need</p>
                    </div>

                    <div class="transaction-options">
                        <div class="transaction-card" onclick="selectTransaction('assessment')">
                            <div class="card-icon">
                                <i class="fas fa-home"></i>
                            </div>
                            <div class="card-content">
                                <h5>Assessment Transaction</h5>
                                <p>Property assessment services including new declarations, transfers, and more</p>
                            </div>
                            <div class="card-arrow">
                                <i class="fas fa-chevron-right"></i>
                            </div>
                        </div>

                        <div class="transaction-card" onclick="selectTransaction('certification')">
                            <div class="card-icon">
                                <i class="fas fa-certificate"></i>
                            </div>
                            <div class="card-content">
                                <h5>Certifications</h5>
                                <p>Various property certificates and tax declarations</p>
                            </div>
                            <div class="card-arrow">
                                <i class="fas fa-chevron-right"></i>
                            </div>
                        </div>

                        <div class="transaction-card" onclick="selectTransaction('no_property')">
                            <div class="card-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="card-content">
                                <h5>Certificate of No Property</h5>
                                <p>Certification that a person has no registered property</p>
                            </div>
                            <div class="card-arrow">
                                <i class="fas fa-chevron-right"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dynamic Steps Container -->
                <div id="dynamicStepsContainer"></div>
            </form>
        </div>

        <div class="transac-modal-footer">
            <div id="stepIndicator"></div>
            <div class="footer-right-buttons">
                <button type="button" class="btn btn-secondary" id="backBtn" onclick="goBack()" style="display:none;">
                    <i class="fas fa-arrow-left"></i> Back
                </button>
                <button type="button" class="btn btn-primary" id="continueBtn" onclick="continueStep()" disabled>
                    <i class="fas fa-arrow-right"></i> Continue
                </button>
                <button type="button" class="btn btn-success" id="submitBtn" onclick="submitApplication()"
                    style="display:none;">
                    <i class="fas fa-paper-plane"></i> Submit Application
                </button>
            </div>
        </div>

        <!-- Inline Success Overlay inside the transaction modal -->
        <div id="transactionInlineSuccess"
            style="display:none; position:absolute; inset:0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
            <div
                style="background:#fff; border-radius:8px; box-shadow:0 10px 30px rgba(0,0,0,.2); padding:24px; width:90%; max-width:480px; text-align:center; position:relative;">
                <button type="button" onclick="closeInlineSuccessModal()" aria-label="Close"
                    style="position:absolute; right:12px; top:10px; border:0; background:transparent; font-size:22px; line-height:1; cursor:pointer;">&times;</button>
                <h2 style="color:#28a745; margin-bottom:16px;">Request Submitted Successfully!</h2>
                <div style="margin-bottom:12px; font-size:14px; color:#333;">
                    <strong>Requestor:</strong>
                    <span id="inlineSuccessRequestor" style="margin-left:6px;"></span>
                </div>
                <div style="background:#f8f9fa; padding:12px; border-radius:6px; margin-bottom:16px;">
                    <div style="margin-bottom:8px;">
                        <strong>Transaction Code:</strong>
                        <div id="inlineSuccessCode"
                            style="font-family:monospace; font-size:18px; font-weight:700; color:#003366; margin-top:4px;">
                        </div>
                    </div>
                </div>
                <div class="text-muted" style="font-size:13px;">You will receive a confirmation email with details.
                </div>
                <div style="margin-top:16px;">
                    <button type="button" class="btn btn-success" onclick="closeInlineSuccessModal()">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay (reused from application form styles) -->
<div id="transactionLoadingOverlay" class="loading-overlay">
    <div class="loading-content">
        <div class="loading-spinner"></div>
        <div class="loading-text" id="transactionLoadingText">Processing...</div>
        <div class="loading-subtext" id="transactionLoadingSubtext" style="display:none;"></div>
    </div>
</div>

<!-- Success Modal (reused style from application form) -->
<div id="transactionSuccessModal" class="modal">
    <div class="modal-content">
        <span class="tm-modal-close" onclick="closeTransactionSuccessModal()">&times;</span>
        <h2 style="color: #28a745; margin-bottom: 20px;">Request Submitted Successfully!</h2>

        <div id="transactionModalDetails" style="margin-bottom: 20px; font-size: 16px; color: #333;"></div>

        <div style="background: #f8f9fa; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
            <div style="margin-bottom: 10px;">
                <strong>Reference Number:</strong>
                <div id="transactionModalRefNo"
                    style="font-family: monospace; font-size: 18px; font-weight: bold; color: #003366; margin-top: 5px;">
                </div>
            </div>
            <div style="margin-bottom: 10px;">
                <strong>Appointment Date:</strong>
                <div id="transactionModalSchedule" style="font-size: 16px; color: #333; margin-top: 5px;"></div>
            </div>
        </div>

        <div style="background: #e3f2fd; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
            <p style="margin: 0; color: #1976d2;">
                📧 <strong>Check your email</strong> for detailed requirements and instructions.
            </p>
        </div>

        <button type="button" class="btn btn-success" style="width: 100%;" onclick="closeTransactionSuccessModal()">Got
            it, thanks!</button>
    </div>
</div>

<script>
    // Application State Management
    let transactionApp = {
        currentStep: 1,
        totalSteps: 1,
        selectedTransaction: null,
        formData: {
            assessment: {
                type: null,
                propertyInfo: {},
                requestorInfo: {}
            },
            certification: {
                selectedCertificates: [],
                tracebackYear: null,
                propertyInfo: {},
                requestorInfo: {}
            },
            noProperty: {
                namesToSearch: '',
                requestorInfo: {}
            }
        }
    };

    // Downloadable Forms Configuration
    const FORM_TYPES = {
        SWORN_STATEMENT: 'sworn_statement',
        CORRECTION_FORM: 'correction_form',
        UNTAGGING_FORM: 'untagging_form'
    };

    // Download Links Configuration
    const DOWNLOAD_FORMS = {
        [FORM_TYPES.SWORN_STATEMENT]: {
            type: 'pdf',
            url: 'https://drive.google.com/file/d/1ebZkNYywnszdfAKq8TF9jCaeF3Pi9Htf/view?usp=sharing',
            filename: 'Sworn_Statement_Form.pdf',
            title: 'Sworn Statement Form',
            keyPattern: /Download Sworn Statement/i
        },
        [FORM_TYPES.CORRECTION_FORM]: {
            type: 'pdf',
            url: 'https://drive.google.com/file/d/1Rbvc3XFvJt4RJObTuRhoBMCy2pZ1K6xs/view?usp=sharing',
            filename: 'Correction_Form.pdf',
            title: 'Correction Form',
            keyPattern: /^Download Correction Form$/i
        },
        [FORM_TYPES.UNTAGGING_FORM]: {
            type: 'pdf',
            url: 'https://drive.google.com/file/d/1bjnGQPPt6dzQGP-xfshYXUWbohb6SfEf/view?usp=drive_link',
            filename: 'Untagging_Idle_Land_Form.pdf',
            title: 'Untagging of Idle Land Form',
            keyPattern: /Download Untagging Idle Land Form/i
        }
    };

    // Assessment Types Configuration
    const assessmentTypes = [{
            value: 'new_house',
            label: 'New Declaration (House/Building)',
            icon: 'fas fa-home'
        },
        {
            value: 'new_machinery',
            label: 'New Declaration (Machineries)',
            icon: 'fas fa-cogs'
        },
        {
            value: 'transfer',
            label: 'Transfer of Ownership',
            icon: 'fas fa-exchange-alt'
        },
        {
            value: 'consolidation',
            label: 'Consolidation',
            icon: 'fas fa-compress-arrows-alt'
        },
        {
            value: 'segregation',
            label: 'Segregation',
            icon: 'fas fa-expand-arrows-alt'
        },
        {
            value: 'reassessment',
            label: 'Re-Assessment',
            icon: 'fas fa-redo'
        },
        {
            value: 'cancellation',
            label: 'Others: Cancellation',
            icon: 'fas fa-times-circle'
        },
        {
            value: 'correction',
            label: 'Others: Correction',
            icon: 'fas fa-edit'
        },
        {
            value: 'untagging',
            label: 'Others: Untagging of Idle Land',
            icon: 'fas fa-tag'
        },
        {
            value: 'undeclared',
            label: 'Others: Undeclared Land/Revision',
            icon: 'fas fa-file-plus'
        }
    ];

    // Certification Types Configuration
    const certificationTypes = [{
            value: 'tax_declaration',
            label: 'CERTIFIED TRUE COPY OF TAX DECLARATION',
            price: 50
        },
        {
            value: 'no_improvement',
            label: 'CERTIFICATE OF NO IMPROVEMENT (Vacant Lot)',
            price: 50
        },
        {
            value: 'land_holdings',
            label: 'CERTIFICATE OF LAND HOLDINGS',
            price: 50
        },
        {
            value: 'tax_mapping',
            label: 'TAXMAPPING VERIFICATION MAP',
            price: 100
        },
        {
            value: 'old_td_traceback',
            label: 'CERTIFIED TRUE COPY OF OLD T.D. (Traceback)',
            price: 50
        },
        {
            value: 'others',
            label: 'Others',
            price: 75
        }
    ];

    // Other Certificate Options
    const otherCertOptions = [
        'CERTIFICATE OF ASSESSED VALUE',
        'CERTIFICATE OF ZONAL VALUE',
        'CERTIFICATE OF MARKET VALUE',
        'CERTIFICATE OF PROPERTY OWNERSHIP',
        'CERTIFICATE OF TAX EXEMPTION',
        'CERTIFICATE OF TAX DELINQUENCY',
        'CERTIFICATE OF NO PENDING ASSESSMENT',
        'CERTIFICATE OF COMPLIANCE',
        'REAL PROPERTY TAX CLEARANCE',
        'CERTIFIED COPY OF ASSESSMENT ROLL',
        'OTHER_CUSTOM'
    ];

    // Requirements Configuration
    const requirementsData = {
        assessment: {
            new_house: [
                'BUILDING FLOOR PLAN (AS-BUILT PLAN)',
                'BUILDING PERMIT',
                'CERT. OF OCCUPANCY',
                'CERT. OF COMPLETION',
                'BILL OF MATERIALS',
                'SPECIFICATIONS',
                'PICTURE OF HOUSE OR BUILDING (Front, Sides, Rear, Interior View)',
                'AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)',
                'I.D. OF BOTH OWNER AND REQUESTOR',
                'NOTARIZED SWORN STATEMENT OF THE OWNER (Download Sworn Statement)'
            ],
            new_machinery: [
                'DETAILED LISTINGS OF MACHINERIES (DULY CERTIFIED)',
                'ORIGINAL ACQUISITION COST',
                'DATE OF ACQQUISITION',
                'DATE OF OPERATION',
                'BILL OF LADING',
                'AUTHORITY OF AFFIANT',
                'PICTURE OF HOUSE OR BUILDING (Front, Sides, Rear, Interior View)',
                'AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)',
                'NOTARIZED SWORN STATEMENT OF THE OWNER (Download Sworn Statement)'
            ],
            transfer: [
                'COPY OF TRANSFER/CONDO. CERT. OF TITLE (TCT/CCT)',
                'COPY OF O.R. FROM REGISTRY OF DEEDS INDICATING DATE OF RELEASE',
                'DEED OF ABSOLUTE SALE/EXTRA JUDICIAL PARTITION/DEED OF DONATION/CERT. OF SALE',
                'CERTIFICATE AUTHORIZING REGISTRATION (BIR)',
                'LATEST REALTY TAX RECEIPT',
                'TRANSFER TAX RECEIPT',
                'PICTURE OF PROPERTY / FOR BUILDINGS (Front, Sides, Rear, Interior View)',
                'AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)',
                'I.D. OF BOTH OWNER AND REQUESTOR',
                'NOTARIZED SWORN STATEMENT OF THE OWNER (Download Sworn Statement)'
            ],
            consolidation: [
                'APPROVED CONSOLIDATION PLAN',
                'COPY OF NEW TRANSFER CERT. OF TITLE (NEW TCT)',
                'COPY OF PREVIOUS TRANSFER CERT. OF TITLE (PREVIOUS TCT\'S)',
                'AFFIDAVIT OF CONSOLIDATION',
                'LATEST REALTY TAX RECEIPT',
                'IF WITH HOUSE/BUILDING, PICTURE OF FRONT, SIDES AND INTERIOR',
                'AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)',
                'I.D. OF BOTH OWNER AND REQUESTOR',
                'NOTARIZED SWORN STATEMENT OF THE OWNER (Download Sworn Statement)'
            ],
            segregation: [
                'APPROVED SUBDIVISION PLAN',
                'COPY OF NEW TRANSFER CERT. OF TITLE (NEW TCT)',
                'COPY OF PREVIOUS TRANSFER CERT. OF TITLE (MOTHER TCT)',
                'DEED OF PARTITION',
                'LATEST REALTY TAX RECEIPT',
                'IF WITH HOUSE/BUILDING, PICTURE OF FRONT, SIDES AND INTERIOR',
                'AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)',
                'I.D. OF BOTH OWNER AND REQUESTOR',
                'NOTARIZED SWORN STATEMENT OF THE OWNER (Download Sworn Statement)'
            ],
            reassessment: [
                'BUILDING FLOOR PLAN (AS-BUILT PLAN)',
                'BUILDING PERMIT',
                'CERT. OF OCCUPANCY',
                'CERT. OF COMPLETION',
                'PICTURE OF HOUSE OR BUILDING (Front, Sides, Rear, Interior View)',
                'LATEST REALTY TAX RECEIPT',
                'AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)',
                'I.D. OF BOTH OWNER AND REQUESTOR',
                'NOTARIZED SWORN STATEMENT OF THE OWNER (Download Sworn Statement)'
            ],
            cancellation: [
                'REQUEST LETTER STATING THE REASON OF CANCELLATION (eg. Demolished, Duplication, Machine Pull-out, etc)',
                'PROOF OF CANCELLATION (such as Demolition Permit, Certification from Fire, Pull-out Order for machineries, etc.)',
                'PICTURE OF THE PROPERTY',
                'LATEST REALTY TAX RECEIPT',
                'AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)',
                'I.D. OF BOTH OWNER AND REQUESTOR'
            ],
            correction: [
                'Please bring all supporting documents that can be our reference for the correction and the LETTER stating the purpose of request.',
                'IF YOU ARE NOT THE OWNER',
                'PHOTOCOPY OF VALID I.D. OF THE OWNER',
                'AUTHORIZATION FROM THE OWNER',
                'PHOTOCOPY OF VALID I.D. OF REQUESTOR',
                'Download Correction Form'
            ],
            untagging: [
                'Accomplished Form of "Untagging of Idle Land" Attached herewith. Download Untagging Idle Land Form',
                'Proof of non coverage from idle land tax as provided by the Local Government Code:',
                'Please provide photo that the property now has been covered by improvement/s (please attach building permit or tax declaration)',
                'Proof of exemption from the imposition of Idle Land tax as provided by the Local Government Code (force majeure/civil disturbance/calamity/legal or physical circumstance that prevents the owner from improving the property).'
            ],
            undeclared: [
                '(INITIAL REQUIREMENTS)',
                'Please bring all supporting documents that can be our reference for the request and the letter stating the purpose of request.',
                'APPROVED SURVEY PLAN',
                'CERTIFIED COPY OF TRANSFER CERT. OF TITLE (TCT)',
                'CERTIFIED COPY OF TECHNICAL DESCRIPTION',
                'IF WITH HOUSE/BUILDING, PICTURE OF FRONT, SIDES AND INTERIOR',
                'AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)',
                'I.D. OF BOTH OWNER AND REQUESTOR',
                'NOTARIZED SWORN STATEMENT OF THE OWNER (Download Sworn Statement)',
                '* ADDITIONAL DOCUMENTS MAY BE REQUIRED UPON INITIAL REVIEW OF YOUR DOCUMENTS.'
            ]
        },
        certification: [
            'PHOTOCOPY OF VALID I.D. OF THE OWNER',
            'AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)',
            'PHOTOCOPY OF VALID I.D. OF REQUESTOR',
            'OFFICIAL RECEIPT FOR FEES (To be paid at City Treasurer\'s Miscellaneous Division on the date of release)'
        ],
        certificationTraceback: [
            'Formal Letter of request stating the purpose and relationship to the owner',
            'Death Certificate of Owner (if for extrajudicial settlement of estate tax)'
        ],
        noProperty: [
            'VALID I.D. OF REQUESTOR',
            'FOR BANK OR COMPANY REQUESTS: Please bring request letter from the company with photocopy of valid I.D. of signatory',
            'OFFICIAL RECEIPT FOR FEES (To be paid at City Treasurer\'s Miscellaneous Division on the date of release)'
        ]
    };

    // Main Functions
    function selectTransaction(type) {
        // Remove previous selections
        document.querySelectorAll('.transaction-card').forEach(card => {
            card.classList.remove('selected');
        });

        // Add selection to clicked card
        event.currentTarget.classList.add('selected');

        transactionApp.selectedTransaction = type;
        document.getElementById('continueBtn').disabled = false;

        // Update total steps based on transaction type
        switch (type) {
            case 'assessment':
                transactionApp.totalSteps = 6; // Select Type → Assessment Type → Requirements → Property Info → Requestor Info → Review
                break;
            case 'certification':
                transactionApp.totalSteps = 6; // Select Type → Certificates → Requirements → Property Info → Requestor Info → Review
                break;
            case 'no_property':
                transactionApp.totalSteps = 5; // Select Type → Requirements → Name Search → Requestor Info → Review
                break;
        }
    }

    async function continueStep() {
        if (transactionApp.currentStep === 1) {
            await showNextStep();
        } else {
            // Validate current step and proceed
            if (validateCurrentStep()) {
                await showNextStep();
            }
        }
    }

    async function showNextStep() {
        transactionApp.currentStep++;

        // Hide select transaction type
        document.getElementById('selectTransactionType').style.display = 'none';

        // Show back button
        document.getElementById('backBtn').style.display = 'inline-block';

        // Generate next step based on transaction type and current step
        const container = document.getElementById('dynamicStepsContainer');

        switch (transactionApp.selectedTransaction) {
            case 'assessment':
                await showAssessmentStep();
                break;
            case 'certification':
                await showCertificationStep();
                break;
            case 'no_property':
                await showNoPropertyStep();
                break;
        }

        updateStepIndicator();
    }

    async function showAssessmentStep() {
        const container = document.getElementById('dynamicStepsContainer');

        switch (transactionApp.currentStep) {
            case 2: // Assessment Type Selection
                container.innerHTML = generateAssessmentTypeSelection();
                break;
            case 3: // Requirements
                container.innerHTML = generateRequirementsStep('assessment');
                break;
            case 4: // Property Information
                container.innerHTML = generatePropertyInfoForm();
                break;
            case 5: // Requestor Information
                container.innerHTML = await generateRequestorInfoForm();
                // Auto-fill requestor information with user data
                setTimeout(() => loadAndFillUserData(), 10);
                break;
            case 6: // Review & Submit
                container.innerHTML = generateReviewStep();
                document.getElementById('continueBtn').style.display = 'none';
                document.getElementById('submitBtn').style.display = 'inline-block';
                break;
        }
    }

    async function showCertificationStep() {
        const container = document.getElementById('dynamicStepsContainer');

        switch (transactionApp.currentStep) {
            case 2: // Certificate Selection
                container.innerHTML = generateCertificateSelection();
                break;
            case 3: // Requirements
                container.innerHTML = generateRequirementsStep('certification');
                break;
            case 4: // Property Information
                container.innerHTML = generatePropertyInfoForm();
                break;
            case 5: // Requestor Information
                container.innerHTML = await generateRequestorInfoForm();
                // Auto-fill requestor information with user data
                setTimeout(() => loadAndFillUserData(), 100);
                break;
            case 6: // Review & Submit
                container.innerHTML = generateReviewStep();
                document.getElementById('continueBtn').style.display = 'none';
                document.getElementById('submitBtn').style.display = 'inline-block';
                break;
        }
    }

    async function showNoPropertyStep() {
        const container = document.getElementById('dynamicStepsContainer');

        switch (transactionApp.currentStep) {
            case 2: // Requirements
                container.innerHTML = generateRequirementsStep('no_property');
                break;
            case 3: // Name Search
                container.innerHTML = generateNameSearchForm();
                break;
            case 4: // Requestor Information
                container.innerHTML = await generateRequestorInfoForm();
                // Auto-fill requestor information with user data
                setTimeout(() => loadAndFillUserData(), 100);
                break;
            case 5: // Review & Submit
                container.innerHTML = generateReviewStep();
                document.getElementById('continueBtn').style.display = 'none';
                document.getElementById('submitBtn').style.display = 'inline-block';
                break;
        }
    }

    function generateAssessmentTypeSelection() {
        return `
        <div class="transaction-step active">
            <div class="step-header">
                <h4><i class="fas fa-home"></i> Select Options</h4>
                <p class="text-muted">Assessment Transaction Type</p>
            </div>
            
            <div class="assessment-options">
                ${assessmentTypes.map(type => `
                    <div class="option-card" onclick="selectAssessmentType('${type.value}')">
                        <i class="${type.icon}"></i>
                        <span>${type.label}</span>
                    </div>
                `).join('')}
            </div>
        </div>
    `;
    }

    function generateCertificateSelection() {
        return `
        <div class="transaction-step active">
            <div class="step-header">
                <h4><i class="fas fa-certificate"></i> Select Options</h4>
                <p class="text-muted">CERTIFICATIONS</p>
            </div>
            
            <div class="certification-options">
                ${certificationTypes.map(cert => `
                    <div class="cert-card" onclick="toggleCertificateCard(this, '${cert.value}')">
                        <input type="checkbox" name="certificates" value="${cert.value}" onchange="toggleCertificate(this)" onclick="event.stopPropagation()">
                        <div class="cert-title">${cert.label}</div>
                        <div class="cert-details">
                            <div class="cert-price">₱${cert.price}</div>
                            <div class="cert-copies">
                                <span>Copies:</span>
                                <input type="number" class="certCopiesInput" min="1" max="10" value="1" disabled onclick="event.stopPropagation()">
                            </div>
                        </div>
                        ${cert.value === 'others' ? `
                            <div class="others-selection" style="display: none;">
                                <select name="otherCertType" class="form-control" disabled onclick="event.stopPropagation()">
                                    <option value="">-- Select Certificate Type --</option>
                                    ${otherCertOptions.map(opt =>
            opt === 'OTHER_CUSTOM' ?
                `<option value="${opt}">Other (Please specify below)</option>` :
                `<option value="${opt}">${opt}</option>`
        ).join('')}
                                </select>
                                <input type="text" class="form-control other-input" placeholder="Please specify if 'Other' is selected" disabled style="display: none;" onclick="event.stopPropagation()">
                            </div>
                        ` : ''}
                        ${cert.value === 'old_td_traceback' ? `
                            <div class="traceback-year" style="display: none;">
                                <label>Specify Year</label>
                                <select class="form-control" onclick="event.stopPropagation()">
                                    <option value="current">Current: 2025</option>
                                    <option value="other">Others: [YYYY]</option>
                                </select>
                                <input type="number" class="form-control" placeholder="Enter year (1970-2025)" min="1970" max="2025" style="display: none;" onclick="event.stopPropagation()">
                            </div>
                        ` : ''}
                    </div>
                `).join('')}
            </div>
            
            <div class="certification-total">
                <strong>Total: ₱<span id="certificationTotalAmount">0</span></strong>
            </div>
        </div>
    `;
    }

    function generateRequirementsStep(transactionType) {
        let requirements = [];
        let title = '';

        if (transactionType === 'assessment') {
            const assessmentType = transactionApp.formData.assessment.type;
            requirements = requirementsData.assessment[assessmentType] || [];
            title = `REQUIREMENTS: ${assessmentTypes.find(t => t.value === assessmentType)?.label.toUpperCase() || 'ASSESSMENT'}`;
        } else if (transactionType === 'certification') {
            requirements = requirementsData.certification;
            title = 'REQUIREMENTS: CERTIFICATES';

            // Add traceback requirements if applicable
            const hasTraceback = transactionApp.formData.certification.selectedCertificates.some(cert =>
                cert.value === 'old_td_traceback'
            );
            if (hasTraceback) {
                requirements = [...requirements, ...requirementsData.certificationTraceback];
            }
        } else if (transactionType === 'no_property') {
            requirements = requirementsData.noProperty;
            title = 'REQUIREMENTS FOR NO PROPERTY';
        }

        return `
        <div class="transaction-step active">
            <div class="step-header">
                <h4><i class="fas fa-list-check"></i> Requirements</h4>
            </div>
            
            <div class="requirements-content">
                <div class="requirements-box">
                    <h5>${title}</h5>
                    ${transactionType === 'certification' ? '<p style="margin-bottom: 10px;">Please bring the following upon release:</p>' : ''}
                    
                    <div class="table-container" style="margin: 10px 0;">
                        <table class="custom-table" style="font-size: 14px;">
                            <tbody>
                                ${requirements.map((req, index) => {
                                    let requirementText = req;
                                    let downloadButton = '';
                                    
                                    // Check each form type to see if this requirement matches
                                    for (const [formKey, formConfig] of Object.entries(DOWNLOAD_FORMS)) {
                                        if (formConfig.keyPattern.test(req)) {
                                            // Handle sworn statement with parentheses
                                            if (formKey === FORM_TYPES.SWORN_STATEMENT) {
                                                requirementText = req.replace(/\s*\(Download Sworn Statement\)/i, '').trim();
                                                downloadButton = `<button class="download-btn" style="padding: 4px 8px; font-size: 12px;" onclick="downloadForm('${formKey}')" title="Click to download ${formConfig.title}">
                                                    <i class="fas fa-download"></i> Download Sworn Statement
                                                </button>`;
                                            }
                                            // Handle correction form (standalone)
                                            else if (formKey === FORM_TYPES.CORRECTION_FORM) {
                                                requirementText = 'Correction Form';
                                                downloadButton = `<button class="download-btn" style="padding: 4px 8px; font-size: 12px;" onclick="downloadForm('${formKey}')" title="Click to download ${formConfig.title}">
                                                    <i class="fas fa-download"></i> Download Correction Form
                                                </button>`;
                                            }
                                            // Handle untagging form (embedded in text)
                                            else if (formKey === FORM_TYPES.UNTAGGING_FORM) {
                                                requirementText = req.replace(/Download Untagging Idle Land Form/i, '').trim();
                                                downloadButton = `<button class="download-btn" style="padding: 4px 8px; font-size: 12px;" onclick="downloadForm('${formKey}')" title="Click to download ${formConfig.title}">
                                                    <i class="fas fa-download"></i> Download Untagging Form
                                                </button>`;
                                            }
                                            break;
                                        }
                                    }
                                    
                                    let rows = `<tr style="line-height: 1.3;">
                                        <td style="width: 20px; padding: 8px 4px; vertical-align: top;"><span style="color: #003366; font-weight: bold;">•</span></td>
                                        <td style="padding: 8px; vertical-align: top;" colspan="2">${requirementText}</td>
                                    </tr>`;
                                    
                                    // Add download button row if there's a download button
                                    if (downloadButton) {
                                        rows += `<tr style="line-height: 1.2;">
                                            <td style="width: 20px; padding: 2px 4px;"></td>
                                            <td style="padding: 4px 8px;" colspan="2">${downloadButton}</td>
                                        </tr>`;
                                    }
                                    
                                    return rows;
                                }).join('')}
                            </tbody>
                        </table>
                    </div>
                    ${transactionType !== 'certification' ? `
                        <p><strong>Please bring all necessary documents on your scheduled appointment date.</strong></p>
                        <p><strong>Incomplete documents will not be processed.</strong></p>
                    ` : ''}
                </div>
            </div>
        </div>
    `;
    }

    function generatePropertyInfoForm() {
        return `
        <div class="transaction-step active">
            <div class="step-header">
                <h4>Property Information</h4>
                <p class="text-muted">* Required Fields</p>
            </div>
            
            <div class="property-form">
                <div class="form-group">
                    <label for="ownerName">Owner's Name <span class="required">*</span></label>
                    <input type="text" id="ownerName" name="ownerName" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="taxDeclarationNumber">Tax Declaration Number</label>
                    <div class="tax-declaration-input">
                        <input type="text" id="taxDeclarationInput" class="form-control" placeholder="e.g., F-001-12345">
                        <button type="button" class="btn" onclick="addTaxDeclaration()">Add</button>
                    </div>
                    <small class="form-text">Maximum 200 characters. You can add multiple tax declaration numbers.</small>
                    
                    <div class="tax-declaration-list">
                        <div class="table-container" id="taxDeclarationTable" style="display: none;">
                            <table class="custom-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Tax Declaration Number</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="taxDeclarationTableBody">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="titleNumber">Title Number (T.C.T./C.C.T.)</label>
                    <input type="text" id="titleNumber" name="titleNumber" class="form-control">
                    <small class="form-text">Required if Tax Declaration Number is not available. Use / as separator for multiple titles.</small>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="unitNumber">Unit No.</label>
                            <input type="text" id="unitNumber" name="unitNumber" class="form-control">
                            <small class="form-text">For condo units only</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="lotNumber">Lot No.</label>
                            <input type="text" id="lotNumber" name="lotNumber" class="form-control">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="blockNumber">Block No.</label>
                            <input type="text" id="blockNumber" name="blockNumber" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="streetName">Street Name</label>
                            <input type="text" id="streetName" name="streetName" class="form-control">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="location">Location <span class="required">*</span></label>
                            <input type="text" id="location" name="location" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="barangay">Barangay <span class="required">*</span></label>
                            <select id="barangay" name="barangay" class="form-control" required>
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    }

    async function generateRequestorInfoForm() {
        // Load assessors for the dropdown
        console.log('generateRequestorInfoForm called, loading assessors...');
        const assessors = await loadAssessors();
        console.log('Loaded assessors:', assessors);
        console.log('Number of assessors:', assessors.length);

        // Create the basic form HTML first
        const formHTML = `
        <div class="transaction-step active">
            <div class="step-header">
                <h4><i class="fas fa-user"></i> Requestor Information</h4>
                <p class="text-muted">* Required Fields</p>
            </div>
            
            <div class="requestor-form">
                <div class="form-group">
                    <label for="requestorName">Full Name <span class="required">*</span></label>
                    <input type="text" id="modalRequestorName" name="requestorName" class="form-control" placeholder="Enter your full name" required>
                </div>
                
                <div class="form-group">
                    <label for="requestorAddress">Address <span class="required">*</span></label>
                    <input type="text" id="modalRequestorAddress" name="requestorAddress" class="form-control" placeholder="Enter your complete address" required>
                </div>
                
                <div class="form-group">
                    <label for="requestorContact">Contact Number <span class="required">*</span></label>
                    <input type="tel" id="modalContactNumber" name="requestorContact" class="form-control" placeholder="e.g., 09123456789" required>
                </div>
                
                <div class="form-group">
                    <label for="requestorEmail">Email Address <span class="required">*</span></label>
                    <input type="email" id="modalEmailAddress" name="requestorEmail" class="form-control" placeholder="your.email@example.com" required>
                </div>
                
                <div class="form-group">
                    <label for="assignedAssessor">Preferred Assessor (Optional)</label>
                    <select id="assignedAssessor" name="assignedAssessor" class="form-control">
                        <option value="">Auto-assign to available assessor</option>
                    </select>
                    <small class="form-text">
                        Leave blank for automatic assignment (${assessors.length} total assessors available)
                    </small>
                </div>
                
                <div class="form-group">
                    <label for="requestorPurpose">Purpose <span class="required">*</span></label>
                    <textarea id="requestorPurpose" name="requestorPurpose" class="form-control" placeholder="Specify the purpose of your request" rows="3" required></textarea>
                </div>
            </div>
        </div>
    `;

        // Use setTimeout to populate the dropdown after DOM is created (matching appointment pattern)
        setTimeout(() => {
            const select = document.getElementById('assignedAssessor');
            if (select && assessors.length > 0) {
                console.log('Populating assessor dropdown...');

                // Clear existing options except default
                select.innerHTML = '<option value="">Auto-assign to available assessor</option>';

                // Separate preferred and other assessors
                const preferredAssessors = assessors.filter(a => a.is_preferred === true || a.is_preferred === 1 || a.is_preferred === '1');
                const otherAssessors = assessors.filter(a => !preferredAssessors.includes(a));

                console.log('Preferred assessors:', preferredAssessors);
                console.log('Other assessors:', otherAssessors);

                // Add preferred assessors group
                if (preferredAssessors.length > 0) {
                    const preferredGroup = document.createElement('optgroup');
                    preferredGroup.label = 'Recommended for this transaction type';

                    preferredAssessors.forEach(assessor => {
                        const option = document.createElement('option');
                        option.value = assessor.id;
                        option.textContent = `✓ ${assessor.firstname} ${assessor.lastname} - ${assessor.department || 'N/A'}`;
                        option.setAttribute('data-department', assessor.department || '');
                        option.setAttribute('data-position', assessor.position || '');
                        preferredGroup.appendChild(option);
                    });

                    select.appendChild(preferredGroup);
                }

                // Add other assessors group
                if (otherAssessors.length > 0) {
                    const otherGroup = document.createElement('optgroup');
                    otherGroup.label = 'Other available assessors';

                    otherAssessors.forEach(assessor => {
                        const option = document.createElement('option');
                        option.value = assessor.id;
                        option.textContent = `${assessor.firstname} ${assessor.lastname} - ${assessor.department || 'N/A'}`;
                        option.setAttribute('data-department', assessor.department || '');
                        option.setAttribute('data-position', assessor.position || '');
                        otherGroup.appendChild(option);
                    });

                    select.appendChild(otherGroup);
                }

                // If no separation worked, add all assessors
                if (preferredAssessors.length === 0 && otherAssessors.length === 0) {
                    console.log('No preferred/other separation, adding all assessors...');
                    const allGroup = document.createElement('optgroup');
                    allGroup.label = 'Available assessors';

                    assessors.forEach(assessor => {
                        const option = document.createElement('option');
                        option.value = assessor.id;
                        option.textContent = `${assessor.firstname} ${assessor.lastname} - ${assessor.department || 'N/A'}`;
                        option.setAttribute('data-department', assessor.department || '');
                        option.setAttribute('data-position', assessor.position || '');
                        allGroup.appendChild(option);
                    });

                    select.appendChild(allGroup);
                }

                console.log('Assessor dropdown populated with', select.options.length - 1, 'assessors');

                // Update the help text
                const helpText = select.nextElementSibling;
                if (helpText && helpText.classList.contains('form-text')) {
                    helpText.innerHTML = `
                         ${preferredAssessors.length > 0 ?
                            `✓ ${preferredAssessors.length} recommended assessors shown first. ` :
                            ''
                        }
                         Leave blank for automatic assignment (${assessors.length} total assessors available)
                     `;
                }
            } else {
                console.log('No select element found or no assessors to populate');
            }
        }, 100);

        return formHTML;
    }

    function generateNameSearchForm() {
        return `
        <div class="transaction-step active">
            <div class="step-header">
                <h4><i class="fas fa-search"></i> PROPERTY VERIFICATION SECTION</h4>
                <p class="text-muted">CERT. OF NO PROPERTY: NAME TO BE SEARCHED</p>
            </div>
            
            <div class="name-search-section">
                <div class="form-group">
                    <label for="namesToSearch">Please type name/s to be searched/certified below <span class="required">*</span></label>
                    <textarea id="namesToSearch" name="namesToSearch" class="form-control" placeholder="Enter name/s here..." rows="4" required></textarea>
                    <small class="form-text">(for multiple names please use ; as separator)</small>
                </div>
            </div>
        </div>
    `;
    }

    function generateReviewStep() {
        // Ensure all current data is stored before generating review
        storeCurrentStepData();

        const transactionType = transactionApp.selectedTransaction;
        let reviewContent = '';

        if (transactionType === 'assessment') {
            reviewContent = generateAssessmentReview();
        } else if (transactionType === 'certification') {
            reviewContent = generateCertificationReview();
        } else if (transactionType === 'no_property') {
            reviewContent = generateNoPropertyReview();
        }

        return `
        <div class="transaction-step active">
            <div class="step-header">
                <h4><i class="fas fa-eye"></i> Review & Submit</h4>
                <p class="text-muted">Please review your information before submitting</p>
            </div>
            
            <div class="review-content">
                <div class="review-section">
                    <h5>Review Your Application</h5>
                    <p>Please verify all information is correct before submitting</p>
                    
                    ${reviewContent}
                    
                    <div class="ready-submit">
                        <h4><i class="fas fa-check-circle"></i> Ready to Submit</h4>
                        <p>Please review all information above. Once submitted, you will receive a confirmation email with your reference number and appointment details.</p>
                        <p><strong>Important:</strong> Please ensure all information is accurate before submitting. You will receive a confirmation email with your reference number and appointment details.</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    }

    function generateAssessmentReview() {
        const assessmentData = transactionApp.formData.assessment;
        const assessmentTypeLabel = assessmentTypes.find(t => t.value === assessmentData.type)?.label || '';

        return `
        <div class="review-group">
            <h6>Transaction Details</h6>
            <div class="review-item">
                <strong>Transaction Type:</strong>
                <span>Assessment</span>
            </div>
            <div class="review-item">
                <strong>Assessment Type:</strong>
                <span>${assessmentTypeLabel}</span>
            </div>
        </div>
        
        <div class="review-group">
            <h6>Property Information</h6>
            <div class="review-item">
                <strong>Owner's Name:</strong>
                <span>${assessmentData.propertyInfo.ownerName || ''}</span>
            </div>
             ${assessmentData.propertyInfo.taxDeclarations && assessmentData.propertyInfo.taxDeclarations.length > 0 ? `
                <div class="review-item">
                    <strong>Tax Declaration Numbers:</strong>
                    <div>${assessmentData.propertyInfo.taxDeclarations.join(', ')}</div>
                </div>
            ` : ''}
            <div class="review-item">
                <strong>Title Number:</strong>
                <span>${assessmentData.propertyInfo.titleNumber || ''}</span>
            </div>
            <div class="review-item">
                <strong>Unit No.:</strong>
                <span>${assessmentData.propertyInfo.unitNumber || ''}</span>
            </div>
            <div class="review-item">
                <strong>Lot No.:</strong>
                <span>${assessmentData.propertyInfo.lotNumber || ''}</span>
            </div>
            <div class="review-item">
                <strong>Block No.:</strong>
                <span>${assessmentData.propertyInfo.blockNumber || ''}</span>
            </div>
            <div class="review-item">
                <strong>Street:</strong>
                <span>${assessmentData.propertyInfo.streetName || ''}</span>
            </div>
            <div class="review-item">
                <strong>Location:</strong>
                <span>${assessmentData.propertyInfo.location || ''}</span>
            </div>
            <div class="review-item">
                <strong>Barangay:</strong>
                <span>${assessmentData.propertyInfo.barangay || ''}</span>
            </div>
            
        </div>
        
        <div class="review-group">
            <h6>Requestor Information</h6>
            <div class="review-item">
                <strong>Full Name:</strong>
                <span>${assessmentData.requestorInfo.name || ''}</span>
            </div>
            <div class="review-item">
                <strong>Address:</strong>
                <span>${assessmentData.requestorInfo.address || ''}</span>
            </div>
            <div class="review-item">
                <strong>Contact Number:</strong>
                <span>${assessmentData.requestorInfo.contact || ''}</span>
            </div>
            <div class="review-item">
                <strong>Email Address:</strong>
                <span>${assessmentData.requestorInfo.email || ''}</span>
            </div>
            <div class="review-item">
                <strong>Purpose:</strong>
                <span>${assessmentData.requestorInfo.purpose || ''}</span>
            </div>
        </div>
    `;
    }

    function generateCertificationReview() {
        const certificationData = transactionApp.formData.certification;
        const totalPrice = certificationData.selectedCertificates.reduce((sum, cert) => sum + (cert.price * cert.copies), 0);

        return `
        <div class="review-group">
            <h6>Transaction Details</h6>
            <div class="review-item">
                <strong>Transaction Type:</strong>
                <span>Certification</span>
            </div>
        </div>
        
        <div class="review-group">
            <h6>Property Information</h6>
            <div class="review-item">
                <strong>Owner's Name:</strong>
                <span>${certificationData.propertyInfo.ownerName || ''}</span>
            </div>
            <div class="review-item">
                <strong>Title Number:</strong>
                <span>${certificationData.propertyInfo.titleNumber || ''}</span>
            </div>
            <div class="review-item">
                <strong>Unit No.:</strong>
                <span>${certificationData.propertyInfo.unitNumber || ''}</span>
            </div>
            <div class="review-item">
                <strong>Lot No.:</strong>
                <span>${certificationData.propertyInfo.lotNumber || ''}</span>
            </div>
            <div class="review-item">
                <strong>Block No.:</strong>
                <span>${certificationData.propertyInfo.blockNumber || ''}</span>
            </div>
            <div class="review-item">
                <strong>Street:</strong>
                <span>${certificationData.propertyInfo.streetName || ''}</span>
            </div>
            <div class="review-item">
                <strong>Location:</strong>
                <span>${certificationData.propertyInfo.location || ''}</span>
            </div>
            <div class="review-item">
                <strong>Barangay:</strong>
                <span>${certificationData.propertyInfo.barangay || ''}</span>
            </div>
            ${certificationData.propertyInfo.taxDeclarations && certificationData.propertyInfo.taxDeclarations.length > 0 ? `
                <div class="review-item">
                    <strong>Tax Declaration Numbers:</strong>
                    <div>${certificationData.propertyInfo.taxDeclarations.join(', ')}</div>
                </div>
            ` : ''}
        </div>
        
        <div class="review-group">
            <h6>Certificates Requested</h6>
            <div class="table-container">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Certificate Type</th>
                            <th>Copies</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${certificationData.selectedCertificates.map(cert => `
                            <tr>
                                <td>${cert.label}</td>
                                <td>${cert.copies}</td>
                                <td>₱${cert.price * cert.copies}</td>
                            </tr>
                        `).join('')}
                        <tr class="table-primary">
                            <td><strong>TOTAL</strong></td>
                            <td><strong>${certificationData.selectedCertificates.reduce((sum, cert) => sum + cert.copies, 0)}</strong></td>
                            <td><strong>₱${totalPrice}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="review-group">
            <h6>Requestor Information</h6>
            <div class="review-item">
                <strong>Full Name:</strong>
                <span>${certificationData.requestorInfo.name || ''}</span>
            </div>
            <div class="review-item">
                <strong>Address:</strong>
                <span>${certificationData.requestorInfo.address || ''}</span>
            </div>
            <div class="review-item">
                <strong>Contact Number:</strong>
                <span>${certificationData.requestorInfo.contact || ''}</span>
            </div>
            <div class="review-item">
                <strong>Email Address:</strong>
                <span>${certificationData.requestorInfo.email || ''}</span>
            </div>
            <div class="review-item">
                <strong>Purpose:</strong>
                <span>${certificationData.requestorInfo.purpose || ''}</span>
            </div>
        </div>
    `;
    }

    function generateNoPropertyReview() {
        const noPropertyData = transactionApp.formData.noProperty;

        return `
        <div class="review-group">
            <h6>Transaction Details</h6>
            <div class="review-item">
                <strong>Transaction Type:</strong>
                <span>Certificate of No Property</span>
            </div>
        </div>
        
        <div class="review-group">
            <h6>Certificate of No Property</h6>
            <div class="review-item">
                <strong>Certificate Type:</strong>
                <span>Certificate of No Property</span>
            </div>
            <div class="review-item">
                <strong>Name/s to be Searched:</strong>
                <span>${noPropertyData.namesToSearch || ''}</span>
            </div>
            <div class="review-item">
                <strong>Processing Fee:</strong>
                <span>₱100.00</span>
            </div>
        </div>
        
        <div class="review-group">
            <h6>Requestor Information</h6>
            <div class="review-item">
                <strong>Full Name:</strong>
                <span>${noPropertyData.requestorInfo.name || ''}</span>
            </div>
            <div class="review-item">
                <strong>Address:</strong>
                <span>${noPropertyData.requestorInfo.address || ''}</span>
            </div>
            <div class="review-item">
                <strong>Contact Number:</strong>
                <span>${noPropertyData.requestorInfo.contact || ''}</span>
            </div>
            <div class="review-item">
                <strong>Email Address:</strong>
                <span>${noPropertyData.requestorInfo.email || ''}</span>
            </div>
            <div class="review-item">
                <strong>Purpose:</strong>
                <span>${noPropertyData.requestorInfo.purpose || ''}</span>
            </div>
        </div>
    `;
    }

    // Utility Functions
    function selectAssessmentType(type) {
        // Remove previous selections
        document.querySelectorAll('.option-card').forEach(card => {
            card.classList.remove('selected');
        });

        // Add selection to clicked card
        event.currentTarget.classList.add('selected');

        transactionApp.formData.assessment.type = type;
        document.getElementById('continueBtn').disabled = false;
    }

    function toggleCertificateCard(certCard, certValue) {
        const checkbox = certCard.querySelector('input[name="certificates"]');
        if (checkbox) {
            checkbox.checked = !checkbox.checked;
            toggleCertificate(checkbox);
        }
    }

    function toggleCertificate(checkbox) {
        const certCard = checkbox.closest('.cert-card');
        const copiesInput = certCard.querySelector('.certCopiesInput');
        const othersSelection = certCard.querySelector('.others-selection');
        const tracebackYear = certCard.querySelector('.traceback-year');

        if (checkbox.checked) {
            certCard.classList.add('selected');
            copiesInput.disabled = false;
            if (othersSelection) {
                othersSelection.style.display = 'block';
                othersSelection.querySelector('select').disabled = false;
            }
            if (tracebackYear) {
                tracebackYear.style.display = 'block';
            }
        } else {
            certCard.classList.remove('selected');
            copiesInput.disabled = true;
            copiesInput.value = 1;
            if (othersSelection) {
                othersSelection.style.display = 'none';
                othersSelection.querySelector('select').disabled = true;
                othersSelection.querySelector('select').value = '';
                const otherInput = othersSelection.querySelector('.other-input');
                if (otherInput) {
                    otherInput.style.display = 'none';
                    otherInput.value = '';
                }
            }
            if (tracebackYear) {
                tracebackYear.style.display = 'none';
            }
        }

        updateCertificationTotal();
        updateContinueButton();
    }

    function updateCertificationTotal() {
        let total = 0;
        document.querySelectorAll('input[name="certificates"]:checked').forEach(checkbox => {
            const certCard = checkbox.closest('.cert-card');
            const copies = parseInt(certCard.querySelector('.certCopiesInput').value) || 1;
            const cert = certificationTypes.find(c => c.value === checkbox.value);
            if (cert) {
                total += cert.price * copies;
            }
        });

        const totalElement = document.getElementById('certificationTotalAmount');
        if (totalElement) {
            totalElement.textContent = total;
        }
    }

    function updateContinueButton() {
        const selectedCertificates = document.querySelectorAll('input[name="certificates"]:checked');
        document.getElementById('continueBtn').disabled = selectedCertificates.length === 0;
    }

    function addTaxDeclaration() {
        const input = document.getElementById('taxDeclarationInput');
        const value = input.value.trim();

        if (!value) {
            showAdvancedNotification('Please enter a tax declaration number.', 'warning');
            return;
        }

        const table = document.getElementById('taxDeclarationTable');
        const tbody = document.getElementById('taxDeclarationTableBody');

        // Show table if first entry
        if (tbody.children.length === 0) {
            table.style.display = 'block';
        }

        const row = tbody.insertRow();
        row.innerHTML = `
        <td>${tbody.children.length}</td>
        <td>${value}</td>
        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeTaxDeclaration(this)">Remove</button></td>
    `;

        input.value = '';
    }

    function removeTaxDeclaration(button) {
        const row = button.closest('tr');
        const tbody = document.getElementById('taxDeclarationTableBody');
        const table = document.getElementById('taxDeclarationTable');

        row.remove();

        // Hide table if no entries
        if (tbody.children.length === 0) {
            table.style.display = 'none';
        } else {
            // Renumber rows
            Array.from(tbody.children).forEach((row, index) => {
                row.cells[0].textContent = index + 1;
            });
        }
    }

    function validateCurrentStep() {
        const currentStepElement = document.querySelector('.transaction-step.active');
        if (!currentStepElement) return true;

        // Get all required inputs in current step
        const requiredInputs = currentStepElement.querySelectorAll('input[required], select[required], textarea[required]');
        let isValid = true;

        requiredInputs.forEach(input => {
            if (!input.value.trim()) {
                input.classList.add('error');
                isValid = false;
            } else {
                input.classList.remove('error');
            }
        });

        // Additional validation based on step
        if (transactionApp.selectedTransaction === 'certification' && transactionApp.currentStep === 2) {
            const selectedCertificates = document.querySelectorAll('input[name="certificates"]:checked');
            if (selectedCertificates.length === 0) {
                showAdvancedNotification('Please select at least one certificate.', 'warning');
                return false;
            }

            // Store selected certificates
            transactionApp.formData.certification.selectedCertificates = [];
            selectedCertificates.forEach(checkbox => {
                const certCard = checkbox.closest('.cert-card');
                const copies = parseInt(certCard.querySelector('.certCopiesInput').value) || 1;
                const cert = certificationTypes.find(c => c.value === checkbox.value);

                if (cert) {
                    let label = cert.label;
                    if (cert.value === 'others') {
                        const otherSelect = certCard.querySelector('select[name="otherCertType"]');
                        if (otherSelect.value === 'OTHER_CUSTOM') {
                            const customInput = certCard.querySelector('.other-input');
                            label = customInput.value.trim() || 'Other';
                        } else {
                            label = otherSelect.value || 'Other';
                        }
                    }

                    transactionApp.formData.certification.selectedCertificates.push({
                        value: cert.value,
                        label: label,
                        price: cert.price,
                        copies: copies
                    });
                }
            });
        }

        if (!isValid) {
            showAdvancedNotification('Please fill in all required fields.', 'warning');
            return false;
        }

        // Store form data based on current step
        storeCurrentStepData();

        return true;
    }

    function storeCurrentStepData() {
        const transactionType = transactionApp.selectedTransaction;

        // Store property information (step 4 for assessment/certification, step 3 for no_property)
        if (transactionApp.currentStep === 4 || (transactionType === 'no_property' && transactionApp.currentStep === 3)) {
            if (transactionType === 'no_property') {
                transactionApp.formData.noProperty.namesToSearch = document.getElementById('namesToSearch')?.value || '';
            } else {
                const propertyInfo = {
                    ownerName: document.getElementById('ownerName')?.value || '',
                    titleNumber: document.getElementById('titleNumber')?.value || '',
                    unitNumber: document.getElementById('unitNumber')?.value || '',
                    lotNumber: document.getElementById('lotNumber')?.value || '',
                    blockNumber: document.getElementById('blockNumber')?.value || '',
                    streetName: document.getElementById('streetName')?.value || '',
                    location: document.getElementById('location')?.value || '',
                    barangay: document.getElementById('barangay')?.value || '',
                    taxDeclarations: []
                };

                // Get tax declarations from table
                const tbody = document.getElementById('taxDeclarationTableBody');
                if (tbody) {
                    Array.from(tbody.children).forEach(row => {
                        propertyInfo.taxDeclarations.push(row.cells[1].textContent);
                    });
                }

                if (transactionType === 'assessment') {
                    transactionApp.formData.assessment.propertyInfo = propertyInfo;
                } else if (transactionType === 'certification') {
                    transactionApp.formData.certification.propertyInfo = propertyInfo;
                }
            }
        }

        // Store requestor information (step 5 for assessment/certification, step 4 for no_property)
        if (transactionApp.currentStep === 5 || (transactionType === 'no_property' && transactionApp.currentStep === 4)) {
            const requestorInfo = {
                name: document.getElementById('modalRequestorName')?.value || '',
                address: document.getElementById('modalRequestorAddress')?.value || '',
                contact: document.getElementById('modalContactNumber')?.value || '',
                email: document.getElementById('modalEmailAddress')?.value || '',
                purpose: document.getElementById('requestorPurpose')?.value || '',
                assignedTo: document.getElementById('assignedAssessor')?.value || ''
            };

            if (transactionType === 'assessment') {
                transactionApp.formData.assessment.requestorInfo = requestorInfo;
            } else if (transactionType === 'certification') {
                transactionApp.formData.certification.requestorInfo = requestorInfo;
            } else if (transactionType === 'no_property') {
                transactionApp.formData.noProperty.requestorInfo = requestorInfo;
            }
        }

        // Also try to store property info if we're on a later step (for review generation)
        if ((transactionApp.currentStep >= 5 && transactionType !== 'no_property') ||
            (transactionApp.currentStep >= 4 && transactionType === 'no_property')) {

            // Try to get property info if elements still exist
            const ownerNameEl = document.getElementById('ownerName');
            if (!ownerNameEl && transactionType !== 'no_property') {
                // Elements don't exist, data should already be stored
                return;
            }

            if (transactionType === 'no_property') {
                const namesToSearchEl = document.getElementById('namesToSearch');
                if (namesToSearchEl) {
                    transactionApp.formData.noProperty.namesToSearch = namesToSearchEl.value || '';
                }
            } else if (ownerNameEl) {
                const propertyInfo = {
                    ownerName: document.getElementById('ownerName')?.value || '',
                    titleNumber: document.getElementById('titleNumber')?.value || '',
                    unitNumber: document.getElementById('unitNumber')?.value || '',
                    lotNumber: document.getElementById('lotNumber')?.value || '',
                    blockNumber: document.getElementById('blockNumber')?.value || '',
                    streetName: document.getElementById('streetName')?.value || '',
                    location: document.getElementById('location')?.value || '',
                    barangay: document.getElementById('barangay')?.value || '',
                    taxDeclarations: []
                };

                // Get tax declarations from table
                const tbody = document.getElementById('taxDeclarationTableBody');
                if (tbody) {
                    Array.from(tbody.children).forEach(row => {
                        propertyInfo.taxDeclarations.push(row.cells[1].textContent);
                    });
                }

                if (transactionType === 'assessment') {
                    transactionApp.formData.assessment.propertyInfo = propertyInfo;
                } else if (transactionType === 'certification') {
                    transactionApp.formData.certification.propertyInfo = propertyInfo;
                }
            }
        }
    }

    async function goBack() {
        if (transactionApp.currentStep > 1) {
            transactionApp.currentStep--;

            if (transactionApp.currentStep === 1) {
                // Back to transaction type selection
                document.getElementById('selectTransactionType').style.display = 'block';
                document.getElementById('dynamicStepsContainer').innerHTML = '';
                document.getElementById('backBtn').style.display = 'none';
                document.getElementById('continueBtn').style.display = 'inline-block';
                document.getElementById('submitBtn').style.display = 'none';
                document.getElementById('continueBtn').disabled = !transactionApp.selectedTransaction;
            } else {
                // Go to previous step
                switch (transactionApp.selectedTransaction) {
                    case 'assessment':
                        await showAssessmentStep();
                        break;
                    case 'certification':
                        await showCertificationStep();
                        break;
                    case 'no_property':
                        await showNoPropertyStep();
                        break;
                }

                document.getElementById('continueBtn').style.display = 'inline-block';
                document.getElementById('submitBtn').style.display = 'none';
            }

            updateStepIndicator();
        }
    }

    function updateStepIndicator() {
        const indicator = document.getElementById('stepIndicator');
        if (transactionApp.totalSteps > 1) {
            indicator.innerHTML = `Step ${transactionApp.currentStep} of ${transactionApp.totalSteps}`;
        } else {
            indicator.innerHTML = '';
        }
    }

    function submitApplication() {
        // Validate all data before submission
        storeCurrentStepData();

        // Prepare data for submission based on transaction type
        const submitData = prepareSubmissionData();

        // Show loading state - enhanced like application form
        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn.innerHTML;

        // Show loading overlay
        showLoadingOverlay('Submitting your transaction...', 'Please wait while we process your application.');

        // Update button with loading state
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
        submitBtn.disabled = true;
        submitBtn.classList.add('btn-loading');

        fetch('<?= base_url('owner/transaction/create') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(submitData)
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                // Hide loading overlay
                hideLoadingOverlay();

                if (data.success) {
                    // Inline success inside the transaction modal
                    try {
                        const reqName = submitData?.requestor_name || transactionApp?.formData?.assessment?.requestorInfo?.name || '';
                        document.getElementById('inlineSuccessRequestor').textContent = reqName;
                        document.getElementById('inlineSuccessCode').textContent = data.transaction_code || '';
                        const inline = document.getElementById('transactionInlineSuccess');
                        if (inline) inline.style.display = 'flex';
                    } catch (e) {
                        // fallback to previous modal if something goes wrong
                        showTransactionSuccessModal(data);
                    }
                } else {
                    // Show error with better styling
                    showErrorMessage(data.message || 'Failed to submit application. Please try again.');
                }
            })
            .catch(error => {
                console.error('Submission error:', error);
                // Hide loading overlay
                hideLoadingOverlay();
                // Show error with better styling
                showErrorMessage('An error occurred while submitting your application. Please check your connection and try again.');
            })
            .finally(() => {
                // Restore button state
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                submitBtn.classList.remove('btn-loading');
            });
    }

    function prepareSubmissionData() {
        const transactionType = transactionApp.selectedTransaction;
        let submitData = {};

        switch (transactionType) {
            case 'assessment':
                const assessmentData = transactionApp.formData.assessment;
                const assessmentTypeLabel = assessmentTypes.find(t => t.value === assessmentData.type)?.label || '';

                submitData = {
                    transaction_type: 'Assessment',
                    sub_transaction: assessmentTypeLabel,
                    owner_name: assessmentData.propertyInfo?.ownerName || '',
                    tax_declaration_nos: assessmentData.propertyInfo?.taxDeclarations ? assessmentData.propertyInfo.taxDeclarations.join(', ') : '',
                    title_number: assessmentData.propertyInfo?.titleNumber || '',
                    unit_no: assessmentData.propertyInfo?.unitNumber || '',
                    lot_no: assessmentData.propertyInfo?.lotNumber || '',
                    block_no: assessmentData.propertyInfo?.blockNumber || '',
                    street: assessmentData.propertyInfo?.streetName || '',
                    location: assessmentData.propertyInfo?.location || '',
                    barangay: assessmentData.propertyInfo?.barangay || '',
                    requestor_name: assessmentData.requestorInfo?.name || '',
                    requestor_address: assessmentData.requestorInfo?.address || '',
                    contact_number: assessmentData.requestorInfo?.contact || '',
                    email_address: assessmentData.requestorInfo?.email || '',
                    purpose: assessmentData.requestorInfo?.purpose || '',
                    assigned_to: assessmentData.requestorInfo?.assignedTo || ''
                };
                break;

            case 'certification':
                const certificationData = transactionApp.formData.certification;
                const certificatesList = certificationData.selectedCertificates?.map(cert =>
                    `${cert.label} (${cert.copies} ${cert.copies > 1 ? 'copies' : 'copy'} - ₱${cert.price * cert.copies})`
                ).join('; ') || '';

                submitData = {
                    transaction_type: 'Certification',
                    sub_transaction: certificatesList,
                    owner_name: certificationData.propertyInfo?.ownerName || '',
                    tax_declaration_nos: certificationData.propertyInfo?.taxDeclarations ? certificationData.propertyInfo.taxDeclarations.join(', ') : '',
                    title_number: certificationData.propertyInfo?.titleNumber || '',
                    unit_no: certificationData.propertyInfo?.unitNumber || '',
                    lot_no: certificationData.propertyInfo?.lotNumber || '',
                    block_no: certificationData.propertyInfo?.blockNumber || '',
                    street: certificationData.propertyInfo?.streetName || '',
                    location: certificationData.propertyInfo?.location || '',
                    barangay: certificationData.propertyInfo?.barangay || '',
                    requestor_name: certificationData.requestorInfo?.name || '',
                    requestor_address: certificationData.requestorInfo?.address || '',
                    contact_number: certificationData.requestorInfo?.contact || '',
                    email_address: certificationData.requestorInfo?.email || '',
                    purpose: certificationData.requestorInfo?.purpose || '',
                    assigned_to: certificationData.requestorInfo?.assignedTo || ''
                };
                break;

            case 'no_property':
                const noPropertyData = transactionApp.formData.noProperty;

                submitData = {
                    transaction_type: 'Certificate of No Property',
                    sub_transaction: 'Certificate of No Property',
                    names_to_search: noPropertyData.namesToSearch || '',
                    requestor_name: noPropertyData.requestorInfo?.name || '',
                    requestor_address: noPropertyData.requestorInfo?.address || '',
                    contact_number: noPropertyData.requestorInfo?.contact || '',
                    email_address: noPropertyData.requestorInfo?.email || '',
                    purpose: noPropertyData.requestorInfo?.purpose || '',
                    assigned_to: noPropertyData.requestorInfo?.assignedTo || ''
                };
                break;
        }

        // Clean up the data to ensure no undefined or null values
        const cleanedSubmitData = {};
        Object.keys(submitData).forEach(key => {
            let value = submitData[key];

            // Special handling for assigned_to field - keep null/empty as null for database
            if (key === 'assigned_to') {
                cleanedSubmitData[key] = (value && value !== '') ? value : null;
                return;
            }

            // Convert undefined/null to empty string for other fields
            if (value === undefined || value === null) {
                value = '';
            }

            // Ensure all values are strings
            cleanedSubmitData[String(key)] = String(value);
        });

        console.log('Cleaned submit data:', cleanedSubmitData);
        return cleanedSubmitData;
    } // Load and fill user data in requestor information form
    function loadAndFillUserData() {
        // Try to get user data from session or make an API call
        // For now, we'll leave the fields empty for manual entry
        // This function can be enhanced to auto-fill user data if available
        console.log('Loading user data for auto-fill...');
    }

    function closeTransactionModal() {
        document.getElementById('newTransactionModal').style.display = 'none';

        // Reset application state
        transactionApp = {
            currentStep: 1,
            totalSteps: 1,
            selectedTransaction: null,
            formData: {
                assessment: {
                    type: null,
                    propertyInfo: {},
                    requestorInfo: {}
                },
                certification: {
                    selectedCertificates: [],
                    tracebackYear: null,
                    propertyInfo: {},
                    requestorInfo: {}
                },
                noProperty: {
                    namesToSearch: '',
                    requestorInfo: {}
                }
            }
        };

        // Reset UI
        document.getElementById('selectTransactionType').style.display = 'block';
        document.getElementById('dynamicStepsContainer').innerHTML = '';
        document.getElementById('backBtn').style.display = 'none';
        document.getElementById('continueBtn').style.display = 'inline-block';
        document.getElementById('submitBtn').style.display = 'none';
        document.getElementById('continueBtn').disabled = true;
        document.getElementById('stepIndicator').innerHTML = '';

        // Clear selections
        document.querySelectorAll('.transaction-card').forEach(card => {
            card.classList.remove('selected');
        });
    }

    // Initialize modal when document is ready
    document.addEventListener('DOMContentLoaded', function() {
        // Add event listeners for modal functionality
        const modal = document.getElementById('newTransactionModal');
        if (modal) {
            // Prevent closing the modal when clicking outside of its content
            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    // Do nothing to keep the modal open (static backdrop behavior)
                }
            });
        }

        // Add event delegation for dynamically created elements
        document.addEventListener('change', function(event) {
            // Handle certificate copies input changes
            if (event.target.classList.contains('certCopiesInput')) {
                updateCertificationTotal();
            }

            // Handle "Others" certificate type selection
            if (event.target.name === 'otherCertType') {
                const otherInput = event.target.parentElement.querySelector('.other-input');
                if (event.target.value === 'OTHER_CUSTOM') {
                    otherInput.style.display = 'block';
                    otherInput.disabled = false;
                } else {
                    otherInput.style.display = 'none';
                    otherInput.disabled = true;
                    otherInput.value = '';
                }
            }

            // Handle traceback year selection
            if (event.target.closest('.traceback-year') && event.target.tagName === 'SELECT') {
                const yearInput = event.target.nextElementSibling;
                if (event.target.value === 'other') {
                    yearInput.style.display = 'block';
                } else {
                    yearInput.style.display = 'none';
                    yearInput.value = '';
                }
            }
        });
    });

    // Show the transaction modal and reset state
    function showTransactionModal() {
        document.getElementById('newTransactionModal').style.display = 'flex';
        resetTransactionModal();
    }

    // Reset the transaction modal to initial state
    function resetTransactionModal() {
        // Reset application state
        transactionApp = {
            currentStep: 1,
            totalSteps: 1,
            selectedTransaction: null,
            formData: {
                assessment: {
                    type: null,
                    propertyInfo: {},
                    requestorInfo: {}
                },
                certification: {
                    selectedCertificates: [],
                    tracebackYear: null,
                    propertyInfo: {},
                    requestorInfo: {}
                },
                noProperty: {
                    namesToSearch: '',
                    requestorInfo: {}
                }
            }
        };

        // Reset UI
        document.getElementById('selectTransactionType').style.display = 'block';
        document.getElementById('dynamicStepsContainer').innerHTML = '';
        document.getElementById('backBtn').style.display = 'none';
        document.getElementById('continueBtn').style.display = 'inline-block';
        document.getElementById('submitBtn').style.display = 'none';
        document.getElementById('continueBtn').disabled = true;
        document.getElementById('stepIndicator').innerHTML = '';

        // Clear selections
        document.querySelectorAll('.transaction-card').forEach(card => {
            card.classList.remove('selected');
        });
    }

    // Load assessors for assignment dropdown
    async function loadAssessors() {
        try {
            console.log('Loading assessors from API...');

            // Get current transaction type and sub-transaction
            const transactionType = transactionApp.selectedTransaction;
            let params = '';

            if (transactionType) {
                let apiTransactionType = '';
                switch (transactionType) {
                    case 'assessment':
                        apiTransactionType = 'Assessment';
                        // Include sub-transaction type if available
                        const assessmentType = transactionApp.formData.assessment?.type;
                        if (assessmentType) {
                            params += `&sub_transaction=${encodeURIComponent(assessmentType)}`;
                        }
                        break;
                    case 'certification':
                        apiTransactionType = 'Certification';
                        break;
                    case 'no_property':
                        apiTransactionType = 'Certificate of No Property';
                        break;
                }

                if (apiTransactionType) {
                    params = `?transaction_type=${encodeURIComponent(apiTransactionType)}${params}`;
                }
            }

            const apiUrl = `<?= base_url('owner/assessors/list') ?>${params}`;
            console.log('API URL:', apiUrl);

            const response = await fetch(apiUrl, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin'
            });

            console.log('Response status:', response.status);

            if (response.ok) {
                const data = await response.json();
                console.log('API response data:', data);

                if (data && data.success && data.assessors && Array.isArray(data.assessors)) {
                    console.log('Found', data.assessors.length, 'assessors');
                    console.log('Recommended department:', data.recommended_department);

                    // Return the assessors array directly (matching appointment modal pattern)
                    return data.assessors;
                } else {
                    console.log('No assessors found in response or invalid format');
                    return [];
                }
            } else {
                console.error('API request failed with status:', response.status);
                return [];
            }
        } catch (error) {
            console.error('Error loading assessors:', error);
        }
        return [];
    } // Enhanced functions matching application form style
    function showLoadingOverlay(title, subtitle) {
        const overlay = document.getElementById('transactionLoadingOverlay');
        if (overlay) {
            document.getElementById('transactionLoadingText').textContent = title;
            document.getElementById('transactionLoadingSubtext').textContent = subtitle;
            overlay.classList.add('show');
        }
    }

    function hideLoadingOverlay() {
        const overlay = document.getElementById('transactionLoadingOverlay');
        if (overlay) {
            overlay.classList.remove('show');
        }
    }

    function showTransactionSuccessModal(data) {
        // Try to use advanced notification first if available
        if (typeof showAdvancedNotification === 'function') {
            const successMessage = ` Transaction submitted successfully!\n\n` +
                //  ` Transaction Code: ${data.transaction_code || 'N/A'}\n` +
                //  ` Type: ${data.data?.transaction_type || 'N/A'}\n` +
                //  ` Requestor: ${data.data?.requestor_name || 'N/A'}\n\n` +
                //  ` Your request has been received and is being processed.\n` +
                //  ` Track your transaction status in your dashboard.`;

                showAdvancedNotification(successMessage, 'success', 8000);

            // Close modal after showing notification
            setTimeout(() => {
                closeTransactionModal();
                // Refresh transactions if function exists
                if (typeof loadTransactions === 'function') {
                    loadTransactions();
                }
            }, 1500);

            return;
        }

        // Fallback to original modal if advanced notification is not available
        // Calculate appointment date (5 business days)
        const appointmentDate = data.data?.appointment_date || (() => {
            // Use local timezone for date calculations
            const d = new Date();
            let daysToAdd = 5;
            let count = 0;
            while (count < daysToAdd) {
                d.setDate(d.getDate() + 1);
                if (d.getDay() !== 0 && d.getDay() !== 6) count++;
            }
            // Format date for Philippines locale
            return d.toLocaleDateString('en-PH', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                timeZone: 'Asia/Manila'
            });
        })();

        // Fill modal content
        document.getElementById('transactionModalRefNo').textContent = data.transaction_code || '';
        document.getElementById('transactionModalSchedule').textContent = appointmentDate;

        // Create summary details
        let html = '';
        if (data.data) {
            html += '<div style="text-align:left; margin-top: 15px;">';
            html += '<p><strong>Transaction Type:</strong> ' + (data.data.transaction_type || '') + '</p>';
            if (data.data.requestor_name) html += '<p><strong>Requestor:</strong> ' + data.data.requestor_name + '</p>';
            if (data.data.owner_name) html += '<p><strong>Property Owner:</strong> ' + data.data.owner_name + '</p>';
            html += '</div>';
        }
        document.getElementById('transactionModalDetails').innerHTML = html;

        // Show success modal
        document.getElementById('transactionSuccessModal').classList.add('show');
    }

    function showErrorMessage(message) {
        showAdvancedNotification(message, 'error');
    }

    function closeTransactionSuccessModal() {
        document.getElementById('transactionSuccessModal').classList.remove('show');
        closeTransactionModal();

        // Refresh the transactions table if function exists
        if (typeof loadTransactions === 'function') {
            loadTransactions();
        }
    }

    // Note: closeTransactionModal that resets state is defined earlier. Avoid redefining to prevent conflicts.

    // Inline success modal close helper
    function closeInlineSuccessModal() {
        const inline = document.getElementById('transactionInlineSuccess');
        if (inline) inline.style.display = 'none';
        closeTransactionModal();
        if (typeof loadTransactions === 'function') {
            loadTransactions();
        }
    }

    // Download form function
    function downloadForm(formKey) {
        const formData = DOWNLOAD_FORMS[formKey];
        if (!formData) {
            console.error('Form not found:', formKey);
            if (typeof showAdvancedNotification === 'function') {
                showAdvancedNotification('Download form not found. Please contact support.', 'error');
            }
            return;
        }

        try {
            let downloadUrl = formData.url;

            // Convert Google Drive sharing link to direct download
            if (downloadUrl.includes('drive.google.com/file/d/')) {
                const fileId = downloadUrl.split('/d/')[1].split('/')[0];
                downloadUrl = `https://drive.google.com/uc?export=download&id=${fileId}`;
            }

            // Create and trigger download
            const link = document.createElement('a');
            link.href = downloadUrl;
            link.download = formData.filename;
            link.target = '_blank';
            link.style.display = 'none';
            document.body.appendChild(link);
            link.click();
            
            // Clean up
            setTimeout(() => {
                document.body.removeChild(link);
            }, 100);
            
            // Show success notification
            if (typeof showAdvancedNotification === 'function') {
                showAdvancedNotification(`Downloading ${formData.title}...`, 'success', 3000);
            }
            
            // Log download action
            console.log(`Downloaded form: ${formData.title} (${formKey})`);
            
        } catch (error) {
            console.error('Download error:', error);
            if (typeof showAdvancedNotification === 'function') {
                showAdvancedNotification('Download failed. Please try again or contact support.', 'error');
            }
        }
    }

    // Helper function to get form data by key
    function getFormData(formKey) {
        return DOWNLOAD_FORMS[formKey] || null;
    }

    // Helper function to check if a requirement has a downloadable form
    function hasDownloadableForm(requirementText) {
        return Object.values(DOWNLOAD_FORMS).some(form => 
            form.keyPattern.test(requirementText)
        );
    }
</script>