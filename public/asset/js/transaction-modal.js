// Multi-Step Transaction Modal JavaScript (Following Application.php)
let currentTransactionStep = 1;
let transactionFormData = {
    transaction_type: '',
    sub_transaction: '',
    owner_name: '',
    tax_declaration_nos: '',
    title_number: '',
    unit_no: '',
    lot_no: '',
    block_no: '',
    street: '',
    location: '',
    barangay: '',
    cert_types: '',
    cert_copies: '',
    traceback_year: '',
    names_to_search: '',
    requestor_name: '',
    requestor_address: '',
    contact_number: '',
    email_address: '',
    purpose: '',
    requirements: ''
};

// Service definitions matching your database
const assessorServices = {
    Assessment: [
        { id: 'transfer_ownership', name: 'Transfer of Ownership', description: 'Transfer property ownership to new owner' },
        { id: 'assessment_building', name: 'Assessment of Building', description: 'Assessment of newly constructed buildings' },
        { id: 'annotation_levy', name: 'Annotation of Levy/Attachment', description: 'Reflect levy/attachment on tax declaration' },
        { id: 'cancellation_levy', name: 'Cancellation of Levy/Attachment', description: 'Cancel levy/attachment on tax declaration' },
        { id: 'cancellation_building', name: 'Cancellation of Building', description: 'Cancel tax declaration of real property-building' },
        { id: 'new_house', name: 'New Declaration (House/Building)', description: 'New property declaration for house or building' },
        { id: 'new_machinery', name: 'New Declaration (Machineries)', description: 'New property declaration for machineries' },
        { id: 'consolidation', name: 'Consolidation', description: 'Combine multiple properties into one' },
        { id: 'segregation', name: 'Segregation', description: 'Divide property into multiple lots' }
    ],
    Certification: [
        { id: 'cert_landholding', name: 'Certificate of Landholding', description: 'Information about property ownership' },
        { id: 'cert_land_improvements', name: 'Certificate of Land with Improvements', description: 'Certifies building/machinery on land' },
        { id: 'cert_latest_existing', name: 'Certificate of Latest and Existing Tax Declaration', description: 'Latest tax declaration certificate' },
        { id: 'cert_no_improvement', name: 'Certificate of No Improvement', description: 'Certifies no building on the lot' },
        { id: 'certified_copy_tax', name: 'Certified True Copy of Tax Declaration', description: 'Official copy of tax declaration' },
        { id: 'history_trace', name: 'History Trace Tax Declaration', description: 'Chronological order of tax declaration' }
    ],
    'Certificate of No Property': [
        { id: 'cert_no_property', name: 'Certificate of No Real Property', description: 'Certifies no property declared in specified names' }
    ]
};

// Initialize transaction modal
function initTransactionModal() {
    currentTransactionStep = 1;
    transactionFormData = {
        transaction_type: '',
        sub_transaction: '',
        owner_name: '',
        tax_declaration_nos: '',
        title_number: '',
        unit_no: '',
        lot_no: '',
        block_no: '',
        street: '',
        location: '',
        barangay: '',
        cert_types: '',
        cert_copies: '',
        traceback_year: '',
        names_to_search: '',
        requestor_name: '',
        requestor_address: '',
        contact_number: '',
        email_address: '',
        purpose: '',
        requirements: ''
    };
    showTransactionStep(1);
    clearAllActiveCards();
}

// Select transaction type
function selectTransactionType(type) {
    transactionFormData.transaction_type = type;
    
    // Update UI
    document.querySelectorAll('.transaction-type-card').forEach(card => {
        card.classList.remove('active');
    });
    document.querySelector(`[data-type="${type}"]`).classList.add('active');
    
    // Enable next button
    document.getElementById('nextBtn').disabled = false;
}

// Show specific step
function showTransactionStep(step) {
    // Hide all steps
    document.querySelectorAll('.form-step').forEach(s => s.classList.remove('active'));
    document.querySelectorAll('.step').forEach(s => s.classList.remove('active', 'completed'));
    
    // Show current step
    document.getElementById(`transactionStep${step}`).classList.add('active');
    document.getElementById(`stepIndicator${step}`).classList.add('active');
    
    // Mark previous steps as completed
    for (let i = 1; i < step; i++) {
        document.getElementById(`stepIndicator${i}`).classList.add('completed');
    }
    
    // Update buttons
    updateTransactionButtons(step);
    currentTransactionStep = step;
}

// Update button visibility and state
function updateTransactionButtons(step) {
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');
    
    prevBtn.style.display = step > 1 ? 'inline-block' : 'none';
    nextBtn.style.display = step < 6 ? 'inline-block' : 'none';
    submitBtn.style.display = step === 6 ? 'inline-block' : 'none';
    
    // Disable next button initially for each step
    if (step < 6) {
        nextBtn.disabled = !validateCurrentStep();
    }
}

// Navigate to next step
function nextTransactionStep() {
    if (!validateCurrentStep()) {
        return;
    }
    
    // Collect data from current step
    collectStepData();
    
    // Prepare next step content
    if (currentTransactionStep === 1) {
        populateServiceSelection();
    } else if (currentTransactionStep === 2) {
        populateRequirements();
    } else if (currentTransactionStep === 3) {
        setupPropertyInfo();
    } else if (currentTransactionStep === 4) {
        // Property info is ready
    } else if (currentTransactionStep === 5) {
        generateReviewContent();
    }
    
    showTransactionStep(currentTransactionStep + 1);
}

// Navigate to previous step
function prevTransactionStep() {
    if (currentTransactionStep > 1) {
        showTransactionStep(currentTransactionStep - 1);
    }
}

// Validate current step
function validateCurrentStep() {
    switch (currentTransactionStep) {
        case 1:
            return transactionFormData.transaction_type !== '';
        case 2:
            return transactionFormData.sub_transaction !== '';
        case 3:
            return true; // Requirements is just informational
        case 4:
            return validatePropertyInfo();
        case 5:
            return validateRequestorInfo();
        case 6:
            return document.getElementById('confirmSubmission').checked;
        default:
            return true;
    }
}

// Collect data from current step
function collectStepData() {
    switch (currentTransactionStep) {
        case 4:
            collectPropertyData();
            break;
        case 5:
            collectRequestorData();
            break;
    }
}

// Populate service selection based on transaction type
function populateServiceSelection() {
    const services = assessorServices[transactionFormData.transaction_type] || [];
    const content = document.getElementById('serviceSelectionContent');
    
    if (transactionFormData.transaction_type === 'Certification') {
        content.innerHTML = `
            <div class="certification-grid">
                ${services.map(service => `
                    <div class="cert-card" onclick="selectCertification('${service.id}')">
                        <div class="cert-content">
                            <h6>${service.name}</h6>
                            <p>${service.description}</p>
                            <div class="cert-details">
                                <span class="cert-fee">₱200</span>
                                <div class="cert-copies">
                                    <label>Copies:</label>
                                    <input type="number" class="form-control" id="copies_${service.id}" min="1" max="10" value="1" onclick="event.stopPropagation()">
                                </div>
                            </div>
                        </div>
                        <input type="checkbox" class="cert-checkbox" id="cert_${service.id}" value="${service.id}" onchange="toggleCertification('${service.id}')">
                    </div>
                `).join('')}
                
                <div class="form-group mt-3" id="tracebackSection" style="display: none;">
                    <label class="form-label">Traceback Year (for History Trace)</label>
                    <input type="number" class="form-control" id="tracebackYear" min="1900" max="${new Date().getFullYear()}" placeholder="Enter year">
                </div>
                
                <div class="total-calculation" id="certificationTotal" style="display: none;">
                    <h6>Total: ₱<span id="totalAmount">0</span></h6>
                </div>
            </div>
        `;
    } else if (transactionFormData.transaction_type === 'Certificate of No Property') {
        content.innerHTML = `
            <div class="no-property-info">
                <div class="info-card">
                    <h5>Certificate of No Property</h5>
                    <p>This certificate confirms that no real property is declared under the specified names within Iriga City.</p>
                    
                    <div class="form-group">
                        <label class="form-label">Names to Search <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="namesToSearch" rows="4" 
                                placeholder="Enter the names to search (one per line or separated by semicolons)" required></textarea>
                        <small class="form-text text-muted">
                            Enter the full names of persons to be searched. You can enter multiple names.
                        </small>
                    </div>
                    
                    <div class="processing-info">
                        <h6>Processing Information</h6>
                        <ul>
                            <li>Processing Fee: ₱200.00</li>
                            <li>Processing Time: 15 minutes</li>
                            <li>Valid ID required upon pickup</li>
                        </ul>
                    </div>
                </div>
            </div>
        `;
        
        // Auto-select the service
        transactionFormData.sub_transaction = 'cert_no_property';
    } else {
        // Assessment services
        content.innerHTML = `
            <div class="service-options">
                ${services.map(service => `
                    <div class="service-option" onclick="selectAssessmentType('${service.id}')">
                        <input type="radio" name="assessment_type" value="${service.id}" id="assessment_${service.id}">
                        <div class="option-content">
                            <h6>${service.name}</h6>
                            <p>${service.description}</p>
                        </div>
                    </div>
                `).join('')}
            </div>
        `;
    }
}

// Select assessment type
function selectAssessmentType(type) {
    transactionFormData.sub_transaction = type;
    
    // Update radio selection
    document.getElementById(`assessment_${type}`).checked = true;
    
    // Update UI
    document.querySelectorAll('.service-option').forEach(opt => opt.classList.remove('selected'));
    event.currentTarget.classList.add('selected');
    
    // Enable next button
    document.getElementById('nextBtn').disabled = false;
}

// Select certification
function selectCertification(certId) {
    const checkbox = document.getElementById(`cert_${certId}`);
    checkbox.checked = !checkbox.checked;
    toggleCertification(certId);
}

// Toggle certification selection
function toggleCertification(certId) {
    const checkbox = document.getElementById(`cert_${certId}`);
    const card = checkbox.closest('.cert-card');
    const copiesInput = document.getElementById(`copies_${certId}`);
    
    if (checkbox.checked) {
        card.classList.add('selected');
        copiesInput.disabled = false;
        
        // Show traceback section if history trace is selected
        if (certId === 'history_trace') {
            document.getElementById('tracebackSection').style.display = 'block';
        }
    } else {
        card.classList.remove('selected');
        copiesInput.disabled = true;
        copiesInput.value = 1;
        
        // Hide traceback section if history trace is deselected
        if (certId === 'history_trace') {
            document.getElementById('tracebackSection').style.display = 'none';
        }
    }
    
    calculateCertificationTotal();
    updateCertificationData();
}

// Calculate certification total
function calculateCertificationTotal() {
    let total = 0;
    const checkboxes = document.querySelectorAll('.cert-checkbox:checked');
    
    checkboxes.forEach(checkbox => {
        const certId = checkbox.value;
        const copies = parseInt(document.getElementById(`copies_${certId}`).value) || 1;
        total += copies * 200; // ₱200 per certificate
    });
    
    document.getElementById('totalAmount').textContent = total;
    document.getElementById('certificationTotal').style.display = checkboxes.length > 0 ? 'block' : 'none';
    
    // Enable/disable next button
    document.getElementById('nextBtn').disabled = checkboxes.length === 0;
}

// Update certification data
function updateCertificationData() {
    const selectedCerts = [];
    const copies = {};
    
    document.querySelectorAll('.cert-checkbox:checked').forEach(checkbox => {
        const certId = checkbox.value;
        const certName = checkbox.closest('.cert-card').querySelector('h6').textContent;
        selectedCerts.push(certName);
        copies[certId] = parseInt(document.getElementById(`copies_${certId}`).value) || 1;
    });
    
    transactionFormData.cert_types = selectedCerts.join(', ');
    transactionFormData.cert_copies = JSON.stringify(copies);
    transactionFormData.sub_transaction = Object.keys(copies).join(',');
}

// Populate requirements
function populateRequirements() {
    const content = document.getElementById('requirementsContent');
    const requirements = getServiceRequirements();
    
    content.innerHTML = `
        <div class="requirements-section">
            <h6>Required Documents and Information</h6>
            <div class="requirements-list">
                ${requirements.map(req => `<div class="requirement-item"><i class="fas fa-check-circle"></i> ${req}</div>`).join('')}
            </div>
            
            <div class="fee-info">
                <strong>Processing Fee:</strong> ${getProcessingFee()}<br>
                <strong>Processing Time:</strong> ${getProcessingTime()}
            </div>
        </div>
        
        <div class="form-group mt-3">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="acceptRequirements" required>
                <label class="form-check-label" for="acceptRequirements">
                    I understand and will provide the required documents
                </label>
            </div>
        </div>
    `;
}

// Setup property information step
function setupPropertyInfo() {
    const content = document.getElementById('propertyInfoContent');
    
    if (transactionFormData.transaction_type === 'Certificate of No Property') {
        content.innerHTML = `
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                No property information needed for Certificate of No Property.
                The names to search were already provided in the previous step.
            </div>
        `;
        return;
    }
    
    content.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Property Owner Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="ownerName" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Tax Declaration Number</label>
                    <input type="text" class="form-control" id="taxDeclarationNo" placeholder="Enter TD Number">
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Title Number</label>
                    <input type="text" class="form-control" id="titleNumber" placeholder="Enter Title Number">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Unit No.</label>
                    <input type="text" class="form-control" id="unitNo" placeholder="Unit Number">
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Lot No.</label>
                    <input type="text" class="form-control" id="lotNo" placeholder="Lot Number">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Block No.</label>
                    <input type="text" class="form-control" id="blockNo" placeholder="Block Number">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Street</label>
                    <input type="text" class="form-control" id="street" placeholder="Street Name">
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Location/Sitio <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="location" required placeholder="Location or Sitio">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Barangay <span class="text-danger">*</span></label>
                    <select class="form-control" id="barangay" required>
                        <option value="">Select Barangay</option>
                        <option value="SAN FRANCISCO">San Francisco</option>
                        <option value="SAN ANDRES">San Andres</option>
                        <option value="SAN ISIDRO">San Isidro</option>
                        <option value="SAN NICOLAS">San Nicolas</option>
                        <option value="SAN ROQUE">San Roque</option>
                        <option value="ANTIPOLO">Antipolo</option>
                        <option value="BAGUMBAYAN">Bagumbayan</option>
                        <option value="CALVARIO">Calvario</option>
                        <option value="CATALOTOAN">Catalotoan</option>
                        <option value="CONCEPCION GRANDE">Concepcion Grande</option>
                        <option value="CONCEPCION PEQUEÑA">Concepcion Pequeña</option>
                        <option value="CRISTO REY">Cristo Rey</option>
                        <option value="LA MILAGROSA">La Milagrosa</option>
                        <option value="SAGRADA">Sagrada</option>
                        <option value="SAN AGUSTIN">San Agustin</option>
                        <option value="SAN JOSE">San Jose</option>
                        <option value="SAN MIGUEL">San Miguel</option>
                        <option value="SAN PEDRO">San Pedro</option>
                        <option value="SAN RAFAEL">San Rafael</option>
                        <option value="SAN VICENTE">San Vicente</option>
                        <option value="SANTA CRUZ">Santa Cruz</option>
                        <option value="SANTA ELENA">Santa Elena</option>
                        <option value="SANTA TERESITA">Santa Teresita</option>
                        <option value="SANTO DOMINGO">Santo Domingo</option>
                        <option value="SANTO NIÑO">Santo Niño</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="alert alert-warning mt-3">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Note:</strong> Either Tax Declaration Number or Title Number is required.
        </div>
    `;
}

// Validate property information
function validatePropertyInfo() {
    if (transactionFormData.transaction_type === 'Certificate of No Property') {
        return true;
    }
    
    const ownerName = document.getElementById('ownerName')?.value.trim();
    const location = document.getElementById('location')?.value.trim();
    const barangay = document.getElementById('barangay')?.value;
    const taxDecNo = document.getElementById('taxDeclarationNo')?.value.trim();
    const titleNo = document.getElementById('titleNumber')?.value.trim();
    
    return ownerName && location && barangay && (taxDecNo || titleNo);
}

// Validate requestor information
function validateRequestorInfo() {
    const name = document.getElementById('requestorName')?.value.trim();
    const address = document.getElementById('requestorAddress')?.value.trim();
    const contact = document.getElementById('contactNumber')?.value.trim();
    const email = document.getElementById('emailAddress')?.value.trim();
    const purpose = document.getElementById('purpose')?.value.trim();
    
    // Validate contact number format
    const phoneRegex = /^09[0-9]{9}$/;
    
    return name && address && contact && email && purpose && phoneRegex.test(contact);
}

// Collect property data
function collectPropertyData() {
    if (transactionFormData.transaction_type === 'Certificate of No Property') {
        transactionFormData.names_to_search = document.getElementById('namesToSearch')?.value.trim() || '';
        return;
    }
    
    transactionFormData.owner_name = document.getElementById('ownerName')?.value.trim() || '';
    transactionFormData.tax_declaration_nos = document.getElementById('taxDeclarationNo')?.value.trim() || '';
    transactionFormData.title_number = document.getElementById('titleNumber')?.value.trim() || '';
    transactionFormData.unit_no = document.getElementById('unitNo')?.value.trim() || '';
    transactionFormData.lot_no = document.getElementById('lotNo')?.value.trim() || '';
    transactionFormData.block_no = document.getElementById('blockNo')?.value.trim() || '';
    transactionFormData.street = document.getElementById('street')?.value.trim() || '';
    transactionFormData.location = document.getElementById('location')?.value.trim() || '';
    transactionFormData.barangay = document.getElementById('barangay')?.value || '';
    transactionFormData.traceback_year = document.getElementById('tracebackYear')?.value || '';
}

// Collect requestor data
function collectRequestorData() {
    transactionFormData.requestor_name = document.getElementById('requestorName')?.value.trim() || '';
    transactionFormData.requestor_address = document.getElementById('requestorAddress')?.value.trim() || '';
    transactionFormData.contact_number = document.getElementById('contactNumber')?.value.trim() || '';
    transactionFormData.email_address = document.getElementById('emailAddress')?.value.trim() || '';
    transactionFormData.purpose = document.getElementById('purpose')?.value.trim() || '';
}

// Generate review content
function generateReviewContent() {
    const reviewContent = document.getElementById('reviewContent');
    
    let html = `
        <div class="review-sections">
            <div class="review-section">
                <h6>Transaction Information</h6>
                <div class="review-item">
                    <span class="label">Transaction Type:</span>
                    <span class="value">${transactionFormData.transaction_type}</span>
                </div>
                <div class="review-item">
                    <span class="label">Service:</span>
                    <span class="value">${getServiceName()}</span>
                </div>
    `;
    
    if (transactionFormData.transaction_type !== 'Certificate of No Property') {
        html += `
                <div class="review-item">
                    <span class="label">Property Owner:</span>
                    <span class="value">${transactionFormData.owner_name}</span>
                </div>
                <div class="review-item">
                    <span class="label">Location:</span>
                    <span class="value">${transactionFormData.location}, ${transactionFormData.barangay}</span>
                </div>
        `;
        
        if (transactionFormData.tax_declaration_nos) {
            html += `
                <div class="review-item">
                    <span class="label">Tax Declaration No.:</span>
                    <span class="value">${transactionFormData.tax_declaration_nos}</span>
                </div>
            `;
        }
        
        if (transactionFormData.title_number) {
            html += `
                <div class="review-item">
                    <span class="label">Title Number:</span>
                    <span class="value">${transactionFormData.title_number}</span>
                </div>
            `;
        }
    } else {
        html += `
                <div class="review-item">
                    <span class="label">Names to Search:</span>
                    <span class="value">${transactionFormData.names_to_search}</span>
                </div>
        `;
    }
    
    html += `
            </div>
            
            <div class="review-section">
                <h6>Requestor Information</h6>
                <div class="review-item">
                    <span class="label">Name:</span>
                    <span class="value">${transactionFormData.requestor_name}</span>
                </div>
                <div class="review-item">
                    <span class="label">Address:</span>
                    <span class="value">${transactionFormData.requestor_address}</span>
                </div>
                <div class="review-item">
                    <span class="label">Contact:</span>
                    <span class="value">${transactionFormData.contact_number}</span>
                </div>
                <div class="review-item">
                    <span class="label">Email:</span>
                    <span class="value">${transactionFormData.email_address}</span>
                </div>
                <div class="review-item">
                    <span class="label">Purpose:</span>
                    <span class="value">${transactionFormData.purpose}</span>
                </div>
            </div>
        </div>
    `;
    
    reviewContent.innerHTML = html;
}

// Submit transaction
function submitTransaction() {
    if (!validateCurrentStep()) {
        return;
    }
    
    // Final data collection
    collectStepData();
    
    // Prepare form data
    const formData = new FormData();
    formData.append(document.querySelector('input[name="csrf_token_name"]').name, 
                   document.querySelector('input[name="csrf_token_name"]').value);
    
    // Add all transaction data
    Object.keys(transactionFormData).forEach(key => {
        formData.append(key, transactionFormData[key]);
    });
    
    // Show loading
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
    submitBtn.disabled = true;
    
    // Submit to server
    fetch('owner/transactions/create', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Transaction submitted successfully!', 'success');
            closeTransactionModal();
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            showNotification(data.message || 'Error submitting transaction', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error submitting transaction', 'error');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

// Helper functions
function getServiceRequirements() {
    // Return requirements based on selected service
    return [
        'Valid identification documents',
        'Property documents and certificates',
        'Authorization letter (if applicable)',
        'Recent property photos (if applicable)',
        'Notarized sworn statement (if applicable)'
    ];
}

function getProcessingFee() {
    if (transactionFormData.transaction_type === 'Assessment') {
        return '₱100.00 - ₱300.00';
    }
    return '₱200.00';
}

function getProcessingTime() {
    if (transactionFormData.sub_transaction === 'history_trace') {
        return '5 days';
    }
    return '15 minutes - 8 hours';
}

function getServiceName() {
    const allServices = [
        ...assessorServices.Assessment,
        ...assessorServices.Certification,
        ...assessorServices['Certificate of No Property']
    ];
    
    const service = allServices.find(s => s.id === transactionFormData.sub_transaction);
    return service ? service.name : transactionFormData.sub_transaction;
}

function clearAllActiveCards() {
    document.querySelectorAll('.transaction-type-card, .service-option, .cert-card').forEach(card => {
        card.classList.remove('active', 'selected');
    });
}

function closeTransactionModal() {
    document.getElementById('newTransactionModal').style.display = 'none';
    initTransactionModal();
}

// Initialize when DOM loads
document.addEventListener('DOMContentLoaded', function() {
    // initTransactionModal();
}); 

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = message;
    document.body.appendChild(notification);
}

function closeNotification() {
    const notification = document.querySelector('.notification');
}