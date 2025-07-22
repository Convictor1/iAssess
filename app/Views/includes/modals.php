<?php
// All modals for the owner dashboard
?>

<!-- ================================ -->
<!-- MULTI-STEP TRANSACTION MODAL (Like Application.php) -->
<!-- ================================ -->
<div id="newTransactionModal" class="modal">
    <div class="modal-content" style="max-width: 900px; width: 95%;">
        <div class="modal-header">
            <h3><i class="fas fa-file-alt"></i> New Transaction Request</h3>
            <button class="modal-close" onclick="closeTransactionModal()">&times;</button>
        </div>
        <div class="modal-body">
            <!-- Progress Steps -->
            <div class="form-steps">
                <div class="step active" id="stepIndicator1">1. Transaction Type</div>
                <div class="step" id="stepIndicator2">2. Service Selection</div>
                <div class="step" id="stepIndicator3">3. Requirements</div>
                <div class="step" id="stepIndicator4">4. Property Info</div>
                <div class="step" id="stepIndicator5">5. Requestor Info</div>
                <div class="step" id="stepIndicator6">6. Review & Submit</div>
            </div>

            <form id="transactionForm">
                <?= csrf_field() ?>

                <!-- Step 1: Select Transaction Type -->
                <div id="transactionStep1" class="form-step active">
                    <h4 class="step-title">Select Type of Transaction</h4>
                    <p class="step-description">Choose the type of service you need</p>

                    <div class="transaction-types">
                        <div class="transaction-type-card" data-type="Assessment"
                            onclick="selectTransactionType('Assessment')">
                            <div class="type-icon">
                                <i class="fas fa-home"></i>
                            </div>
                            <div class="type-content">
                                <h5>Assessment Transaction</h5>
                                <p>Property assessment, transfer of ownership, building assessment, and related services
                                </p>
                            </div>
                        </div>

                        <div class="transaction-type-card" data-type="Certification"
                            onclick="selectTransactionType('Certification')">
                            <div class="type-icon">
                                <i class="fas fa-certificate"></i>
                            </div>
                            <div class="type-content">
                                <h5>Certification</h5>
                                <p>Various certificates including tax declaration copies, land certificates, and more
                                </p>
                            </div>
                        </div>

                        <div class="transaction-type-card" data-type="Certificate of No Property"
                            onclick="selectTransactionType('Certificate of No Property')">
                            <div class="type-icon">
                                <i class="fas fa-search"></i>
                            </div>
                            <div class="type-content">
                                <h5>Certificate of No Property</h5>
                                <p>Certificate stating that no property is declared under specific names</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Service Selection -->
                <div id="transactionStep2" class="form-step">
                    <h4 class="step-title">Select Specific Service</h4>
                    <p class="step-description">Choose the specific service you need</p>

                    <div id="serviceSelectionContent">
                        <!-- Dynamic content based on transaction type -->
                    </div>
                </div>

                <!-- Step 3: Requirements -->
                <div id="transactionStep3" class="form-step">
                    <h4 class="step-title">Service Requirements</h4>
                    <p class="step-description">Review the requirements for your selected service</p>

                    <div id="requirementsContent">
                        <!-- Dynamic requirements content -->
                    </div>
                </div>

                <!-- Step 4: Property Information -->
                <div id="transactionStep4" class="form-step">
                    <h4 class="step-title">Property Information</h4>
                    <p class="step-description">Provide details about the property</p>

                    <div id="propertyInfoContent">
                        <!-- Property info form will be shown here -->
                    </div>
                </div>

                <!-- Step 5: Requestor Information -->
                <div id="transactionStep5" class="form-step">
                    <h4 class="step-title">Requestor Information</h4>
                    <p class="step-description">Provide your contact details and purpose</p>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="requestor_name" id="requestorName"
                                    required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Contact Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" name="contact_number" id="contactNumber"
                                    placeholder="09XXXXXXXXX" pattern="09[0-9]{9}" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Complete Address <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="requestor_address" id="requestorAddress" rows="3" required
                            placeholder="Complete residential address"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email_address" id="emailAddress" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Purpose <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="purpose" id="purpose" rows="3" required
                            placeholder="State the purpose of this request"></textarea>
                    </div>
                </div>

                <!-- Step 6: Review & Submit -->
                <div id="transactionStep6" class="form-step">
                    <h4 class="step-title">Review Your Application</h4>
                    <p class="step-description">Please review your information before submitting</p>

                    <div id="reviewContent">
                        <!-- Review content will be populated here -->
                    </div>

                    <div class="form-group mt-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="confirmSubmission" required>
                            <label class="form-check-label" for="confirmSubmission">
                                I confirm that all information provided is accurate and complete
                            </label>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" id="prevBtn" onclick="prevTransactionStep()"
                style="display: none;">
                <i class="fas fa-arrow-left"></i> Previous
            </button>
            <button type="button" class="btn btn-primary" id="nextBtn" onclick="nextTransactionStep()">
                Next <i class="fas fa-arrow-right"></i>
            </button>
            <button type="button" class="btn btn-success" id="submitBtn" onclick="submitTransaction()"
                style="display: none;">
                <i class="fas fa-paper-plane"></i> Submit Application
            </button>
            <button type="button" class="btn btn-outline-secondary" onclick="closeTransactionModal()">Cancel</button>
        </div>
    </div>
</div>

<!-- ================================ -->
<!-- SIMPLE APPOINTMENT MODAL -->
<!-- ================================ -->
<div id="simpleAppointmentModal" class="modal">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h3><i class="fas fa-calendar-plus"></i> Schedule Appointment</h3>
            <button class="modal-close" onclick="closeModal('simpleAppointmentModal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="simpleAppointmentForm">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="simpleType">Appointment Type *</label>
                            <select class="form-control" id="simpleType" required>
                                <option value="">Select Type</option>
                                <option value="consultation">Consultation</option>
                                <option value="property_inspection">Property Inspection</option>
                                <option value="document_submission">Document Submission</option>
                                <option value="meeting">Meeting</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="simplePriority">Priority</label>
                            <select class="form-control" id="simplePriority">
                                <option value="normal">Normal</option>
                                <option value="urgent">Urgent</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="simpleTitle">Title/Subject *</label>
                    <input type="text" class="form-control" id="simpleTitle"
                        placeholder="Brief title for your appointment" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="simpleDescription">Description *</label>
                    <textarea class="form-control" id="simpleDescription" rows="3"
                        placeholder="Describe what you need help with" required></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="simpleProperty">Related Property (Optional)</label>
                    <select class="form-control" id="simpleProperty">
                        <option value="">Select Property (Optional)</option>
                    </select>
                    <small class="form-text text-muted">Select a property if this appointment is related to a
                        specific property</small>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="simpleDate">Preferred Date *</label>
                            <input type="date" class="form-control" id="simpleDate" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="simpleDuration">Duration (minutes)</label>
                            <select class="form-control" id="simpleDuration">
                                <option value="30">30 minutes</option>
                                <option value="60" selected>1 hour</option>
                                <option value="90">1.5 hours</option>
                                <option value="120">2 hours</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Available Time Slots</label>
                    <small class="text-muted d-block mb-2">
                        <i class="fas fa-info-circle"></i>
                        Appointments require 1-hour advance booking. Past times are not available.
                    </small>
                    <div id="simpleTimeSlots" class="time-slots-container">
                        <p class="text-muted mb-0">Please select a date first</p>
                    </div>
                </div>

                <div id="simpleSelectedSummary" class="selected-summary" style="display: none;">
                    <div class="summary-content">
                        <i class="fas fa-check-circle text-success"></i>
                        <span>Selected: <strong id="simpleSelectedText"></strong></span>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="simpleAssessor">Preferred Assessor</label>
                            <select class="form-control" id="simpleAssessor">
                                <option value="">Any Available</option>
                            </select>
                            <small class="form-text text-muted">Select your preferred assessor based on transaction
                                type</small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Reminder Settings</label>
                            <div class="reminder-options">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="reminderEmail" checked>
                                    <label class="form-check-label" for="reminderEmail">
                                        <i class="fas fa-envelope"></i> Email reminder (24 hours before)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="reminderSMS">
                                    <label class="form-check-label" for="reminderSMS">
                                        <i class="fas fa-sms"></i> SMS reminder (2 hours before)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="simpleLocation">Location</label>
                            <input type="text" class="form-control" id="simpleLocation"
                                placeholder="Meeting location (optional)">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="simpleNotes">Additional Notes</label>
                    <textarea class="form-control" id="simpleNotes" rows="2"
                        placeholder="Any additional information or special requests"></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" onclick="resetSimpleForm()">Reset Form</button>
            <button type="button" class="btn btn-secondary btn-sm"
                onclick="closeModal('simpleAppointmentModal')">Cancel</button>
            <button type="button" class="btn btn-primary btn-sm" id="simpleSubmitBtn"
                onclick="submitSimpleAppointment()" disabled>
                <i class="fas fa-check"></i> Schedule Appointment
            </button>
        </div>
    </div>
</div>

<!-- ================================ -->
<!-- TRANSACTION MODALS -->
<!-- ================================ -->
<!-- Transaction View Modal -->
<div id="viewTransactionModal" class="modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    Transaction Details
                </h4>
                <button class="modal-close" onclick="closeModal('viewTransactionModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div id="transactionViewContent">
                    <!-- Transaction details will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" onclick="closeModal('viewTransactionModal')">Close</button>
                <button class="btn btn-warning btn-sm" onclick="editTransactionFromView()">
                    <i class="fas fa-edit"></i> Edit
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Transaction Edit Modal -->
<div id="editTransactionModal" class="modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    <i class="fas fa-edit"></i> Edit Transaction
                </h4>
                <button class="modal-close" onclick="closeModal('editTransactionModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div id="editTransactionContent">
                    <!-- Edit form will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" onclick="closeModal('editTransactionModal')">Cancel</button>
                <button class="btn btn-primary btn-sm" onclick="saveTransactionEdit()">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Transaction Confirmation Modal -->
<div id="cancelTransactionModal" class="modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    <i class="fas fa-ban text-warning"></i> Cancel Transaction
                </h4>
                <button class="modal-close" onclick="closeModal('cancelTransactionModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong class="alert-warning">Warning:</strong> This action cannot be undone.
                </div>
                <p>Are you sure you want to cancel this transaction?</p>
                <div id="cancelTransactionInfo">
                    <!-- Transaction info will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary btn-sm" onclick="closeModal('cancelTransactionModal')">Keep</button>
                <button class="btn btn-warning btn-sm" onclick="confirmCancelTransaction()">
                    <i class="fas fa-ban"></i> Cancel Transaction
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ================================ -->
<!-- DOCUMENT MODALS -->
<!-- ================================ -->
<!-- Upload Document Modal -->
<div id="uploadDocumentModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-upload"></i> Upload Document</h3>
            <button class="modal-close" onclick="closeModal('uploadDocumentModal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="documentUploadForm" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Document Type *</label>
                            <select class="form-control" id="docType" required>
                                <option value="">Select Document Type</option>
                                <option value="tax_declaration">Tax Declaration</option>
                                <option value="title">Title</option>
                                <option value="survey_plan">Survey Plan</option>
                                <option value="id_document">ID Document</option>
                                <option value="authorization_letter">Authorization Letter</option>
                                <option value="other">Other</option>
                            </select>
                            <div class="invalid-feedback">Please select a document type</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Related Property</label>
                            <select class="form-control" id="relatedProperty">
                                <option value="">Select Property</option>
                            </select>
                            <div class="form-text text-muted">Optional: Link this document to a property
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group mt-3">
                    <label class="form-label">Document Name *</label>
                    <input type="text" class="form-control" id="docName" required
                        placeholder="Enter a descriptive name for this document">
                    <div class="invalid-feedback">Please enter a document name</div>
                </div>

                <div class="form-group mt-3">
                    <label class="form-label">Document File *</label>
                    <div class="custom-file-upload">
                        <input type="file" class="form-control" id="docFile" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                            required>
                        <div id="filePreview" class="mt-2 d-none">
                            <div class="selected-file d-flex align-items-center">
                                <i class="fas fa-file me-2"></i>
                                <span id="selectedFileName"></span>
                                <button type="button" class="btn btn-link text-danger" onclick="clearFileSelection()">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> Supported formats: PDF, DOC, DOCX, JPG, PNG
                            <br>
                            <i class="fas fa-exclamation-circle"></i> Maximum file size: 5MB
                        </small>
                    </div>
                </div>

                <div class="form-group mt-3">
                    <label class="form-label">Notes</label>
                    <textarea class="form-control" id="docNotes" rows="3"
                        placeholder="Add any additional information about this document"></textarea>
                </div>

                <div class="form-group mt-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="isPublic">
                        <label class="form-check-label" for="isPublic">
                            Make this document public
                        </label>
                    </div>
                    <small class="form-text text-muted">
                        Public documents can be viewed by assessors and administrators
                    </small>
                </div>

                <div class="alert alert-info mt-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="docConfirm" required>
                        <label class="form-check-label" for="docConfirm">
                            I confirm that this document is authentic, accurate, and I have the right to
                            upload it
                        </label>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModal('uploadDocumentModal')">
                <i class="fas fa-times"></i> Cancel
            </button>
            <button class="btn btn-primary" onclick="submitDocument()" id="uploadBtn" disabled>
                <i class="fas fa-upload"></i> Upload Document
            </button>
        </div>
    </div>
</div>

<!-- Document View Modal -->
<div id="viewDocumentModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-file-alt"></i> Document Details</h3>
            <button class="modal-close" onclick="closeModal('viewDocumentModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div id="documentDetails"></div>
            <div id="documentPreview" class="mt-3"></div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary btn-sm" onclick="closeModal('viewDocumentModal')">Close</button>
            <button class="btn btn-primary btn-sm" onclick="downloadDocument(currentDocumentId)">
                <i class="fas fa-download"></i> Download
            </button>
        </div>
    </div>
</div>

<!-- Edit/Resubmit Document Modal -->
<div id="editDocumentModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-edit"></i> Edit Document</h3>
            <button class="modal-close" onclick="closeModal('editDocumentModal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="editDocumentForm">
                <input type="hidden" id="editDocumentId">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Document Type *</label>
                            <select class="form-control" id="editDocType" required>
                                <option value="">Select Document Type</option>
                                <option value="tax_declaration">Tax Declaration</option>
                                <option value="title">Title</option>
                                <option value="survey_plan">Survey Plan</option>
                                <option value="id_document">ID Document</option>
                                <option value="authorization_letter">Authorization Letter</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Related Property</label>
                            <select class="form-control" id="editRelatedProperty">
                                <option value="">Select Property</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Document Name *</label>
                    <input type="text" class="form-control" id="editDocName" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Replace File (Optional)</label>
                    <input type="file" class="form-control" id="editDocFile" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    <small class="form-text text-muted">Leave empty to keep current file</small>
                </div>

                <div class="form-group">
                    <label class="form-label">Notes</label>
                    <textarea class="form-control" id="editDocNotes" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="editIsPublic">
                        <label class="form-check-label" for="editIsPublic">
                            Make this document public
                        </label>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModal('editDocumentModal')">Cancel</button>
            <button class="btn btn-primary" onclick="saveDocumentEdit()">
                <i class="fas fa-save"></i> Save Changes
            </button>
        </div>
    </div>
</div>

<!-- ================================ -->
<!-- APPOINTMENT DETAILS MODAL -->
<!-- ================================ -->
<div id="viewAppointmentModal" class="modal">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h4><i class="fas fa-calendar"></i> Appointment Details</h4>
            <button class="modal-close" onclick="closeModal('viewAppointmentModal')">&times;</button>
        </div>
        <div class="modal-body" id="appointmentDetailsContent">
            <!-- Details will be loaded here -->
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary btn-sm" onclick="closeModal('viewAppointmentModal')">Close</button>
        </div>
    </div>
</div>

<!-- ================================ -->
<!-- PROPERTY MANAGEMENT MODALS -->
<!-- ================================ -->

<!-- Add Property Modal -->
<div id="addPropertyModal" class="modal">
    <div class="modal-content compact-modal">
        <div class="modal-header compact-header">
            <h3><i class="fas fa-home"></i> Add New Property</h3>
            <button class="modal-close" onclick="closeModal('addPropertyModal')">&times;</button>
        </div>
        <div class="modal-body compact-body">
            <form id="addPropertyForm" novalidate>
                <?= csrf_field() ?>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Tax Declaration Number <span class="required">*</span></label>
                        <input type="text" name="tax_declaration_no" placeholder="Enter TD Number" required>
                        <div class="error-message" id="tdError">Please enter a valid TD number</div>
                    </div>

                    <div class="form-group">
                        <label>Property Address <span class="required">*</span></label>
                        <input type="text" name="address" placeholder="Street, Barangay" required>
                        <div class="error-message" id="addressError">Please enter the property address</div>
                    </div>

                    <div class="form-group">
                        <label>Property Type <span class="required">*</span></label>
                        <select name="property_type" required>
                            <option value="">Select Type</option>
                            <option value="residential">Residential</option>
                            <option value="commercial">Commercial</option>
                            <option value="industrial">Industrial</option>
                            <option value="agricultural">Agricultural</option>
                        </select>
                        <div class="error-message" id="typeError">Please select property type</div>
                    </div>

                    <div class="form-group">
                        <label>Market Value</label>
                        <input type="number" name="market_value" placeholder="Enter market value" step="0.01">
                    </div>
                </div>

                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="verify_ownership" required>
                        I verify that I am the owner or authorized representative of this property
                    </label>
                    <div class="error-message" id="verifyError">Please confirm ownership verification</div>
                </div>
            </form>
        </div>
        <div class="modal-footer compact-footer">
            <button type="button" class="btn btn-primary" onclick="submitAddProperty()">
                <i class="fas fa-plus"></i> Add Property
            </button>
            <button type="button" class="btn btn-outline-secondary"
                onclick="closeModal('addPropertyModal')">Cancel</button>
        </div>
    </div>
</div>

<!-- ================================ -->
<!-- PROFILE AND SETTINGS MODALS -->
<!-- ================================ -->

<!-- Edit Profile Modal -->
<div id="editProfileModal" class="modal">
    <div class="modal-content" style="max-width: 600px; width: 95%;">
        <div class="modal-header">
            <h3><i class="fas fa-user-edit"></i> Edit Profile</h3>
            <button class="modal-close" onclick="closeModal('editProfileModal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="editProfileForm">
                <div class="form-group">
                    <label class="form-label">Profile Picture</label>
                    <div class="profile-image-upload">
                        <input type="file" id="profileImageInput" name="profile_image" accept="image/*"
                            style="display: none;">
                        <div class="profile-image-preview" id="profileImagePreview"
                            onclick="document.getElementById('profileImageInput').click();">
                            <img id="currentProfileImage" src="<?= base_url('public/asset/img/default-avatar.png') ?>"
                                alt="Profile">
                            <div class="image-overlay">
                                <i class="fas fa-camera"></i>
                                <p>Change Photo</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">First Name *</label>
                            <input type="text" class="form-control" id="editFirstName" name="firstname" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Last Name *</label>
                            <input type="text" class="form-control" id="editLastName" name="lastname" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input type="email" class="form-control" id="editEmail" name="email" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" id="editPhone" name="phone" placeholder="+63 XXX XXX XXXX">
                </div>

                <div class="form-group">
                    <label class="form-label">Address</label>
                    <textarea class="form-control" id="editAddress" name="address" rows="3"
                        placeholder="Complete address"></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Bio</label>
                    <textarea class="form-control" id="editBio" name="bio" rows="3" placeholder="Tell us about yourself"
                        maxlength="500"></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" onclick="submitProfileUpdate()">
                <i class="fas fa-save"></i> Update Profile
            </button>
            <button type="button" class="btn btn-secondary" onclick="closeModal('editProfileModal')">Cancel</button>
        </div>
    </div>
</div>

<!-- Settings Modal -->
<div id="settingsModal" class="modal">
    <div class="modal-content" style="max-width: 700px; width: 95%;">
        <div class="modal-header">
            <h3><i class="fas fa-cog"></i> Settings</h3>
            <button class="modal-close" onclick="closeModal('settingsModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="settings-tabs">
                <div class="tab-nav">
                    <button class="tab-btn active" onclick="switchSettingsTab('general')">General</button>
                    <button class="tab-btn" onclick="switchSettingsTab('security')">Security</button>
                    <button class="tab-btn" onclick="switchSettingsTab('notifications')">Notifications</button>
                    <button class="tab-btn" onclick="switchSettingsTab('privacy')">Privacy</button>
                </div>

                <!-- General Settings -->
                <div id="generalSettings" class="tab-content active">
                    <h5>General Settings</h5>

                    <div class="setting-item">
                        <div class="setting-info">
                            <h6>Theme</h6>
                            <p>Choose your preferred theme</p>
                        </div>
                        <div class="setting-control">
                            <select class="form-control" id="themeSelect">
                                <option value="light">Light Mode</option>
                                <option value="dark">Dark Mode</option>
                                <option value="auto">Auto (System)</option>
                            </select>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div class="setting-info">
                            <h6>Language</h6>
                            <p>Select your preferred language</p>
                        </div>
                        <div class="setting-control">
                            <select class="form-control" id="languageSelect">
                                <option value="en">English</option>
                                <option value="fil">Filipino</option>
                            </select>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div class="setting-info">
                            <h6>Dashboard Layout</h6>
                            <p>Choose your dashboard view preference</p>
                        </div>
                        <div class="setting-control">
                            <select class="form-control" id="layoutSelect">
                                <option value="grid">Grid View</option>
                                <option value="list">List View</option>
                                <option value="compact">Compact View</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Security Settings -->
                <div id="securitySettings" class="tab-content">
                    <h5>Security Settings</h5>

                    <div class="setting-item">
                        <div class="setting-info">
                            <h6>Change Password</h6>
                            <p>Update your account password</p>
                        </div>
                        <div class="setting-control">
                            <button class="btn btn-outline-primary" onclick="openChangePasswordModal()">Change
                                Password</button>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div class="setting-info">
                            <h6>Two-Factor Authentication</h6>
                            <p>Add an extra layer of security to your account</p>
                        </div>
                        <div class="setting-control">
                            <label class="switch">
                                <input type="checkbox" id="twoFactorToggle">
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div class="setting-info">
                            <h6>Login Notifications</h6>
                            <p>Get notified when someone logs into your account</p>
                        </div>
                        <div class="setting-control">
                            <label class="switch">
                                <input type="checkbox" id="loginNotificationsToggle" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Notification Settings -->
                <div id="notificationSettings" class="tab-content">
                    <h5>Notification Preferences</h5>

                    <div class="setting-item">
                        <div class="setting-info">
                            <h6>Email Notifications</h6>
                            <p>Receive notifications via email</p>
                        </div>
                        <div class="setting-control">
                            <label class="switch">
                                <input type="checkbox" id="emailNotificationsToggle" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div class="setting-info">
                            <h6>Transaction Updates</h6>
                            <p>Get notified about transaction status changes</p>
                        </div>
                        <div class="setting-control">
                            <label class="switch">
                                <input type="checkbox" id="transactionNotificationsToggle" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div class="setting-info">
                            <h6>Appointment Reminders</h6>
                            <p>Receive reminders about upcoming appointments</p>
                        </div>
                        <div class="setting-control">
                            <label class="switch">
                                <input type="checkbox" id="appointmentNotificationsToggle" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Privacy Settings -->
                <div id="privacySettings" class="tab-content">
                    <h5>Privacy Settings</h5>

                    <div class="setting-item">
                        <div class="setting-info">
                            <h6>Profile Visibility</h6>
                            <p>Control who can see your profile information</p>
                        </div>
                        <div class="setting-control">
                            <select class="form-control" id="profileVisibilitySelect">
                                <option value="public">Public</option>
                                <option value="private">Private</option>
                                <option value="assessors_only">Assessors Only</option>
                            </select>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div class="setting-info">
                            <h6>Data Export</h6>
                            <p>Download your personal data</p>
                        </div>
                        <div class="setting-control">
                            <button class="btn btn-outline-primary" onclick="exportUserData()">Export Data</button>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div class="setting-info">
                            <h6>Account Deletion</h6>
                            <p>Permanently delete your account and all data</p>
                        </div>
                        <div class="setting-control">
                            <button class="btn btn-outline-danger" onclick="requestAccountDeletion()">Delete
                                Account</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" onclick="saveSettings()">
                <i class="fas fa-save"></i> Save Settings
            </button>
            <button type="button" class="btn btn-secondary" onclick="closeModal('settingsModal')">Cancel</button>
        </div>
    </div>
</div>

<!-- All Notifications Modal -->
<div id="allNotificationsModal" class="modal">
    <div class="modal-content" style="max-width: 800px; width: 95%;">
        <div class="modal-header">
            <h3><i class="fas fa-bell"></i> All Notifications</h3>
            <button class="modal-close" onclick="closeModal('allNotificationsModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="notifications-filter">
                <div class="filter-tabs">
                    <button class="filter-btn active" onclick="filterNotifications('all')">All</button>
                    <button class="filter-btn" onclick="filterNotifications('unread')">Unread</button>
                    <button class="filter-btn" onclick="filterNotifications('read')">Read</button>
                    <button class="filter-btn" onclick="filterNotifications('important')">Important</button>
                </div>
                <div class="filter-actions">
                    <button class="btn btn-sm btn-outline-primary" onclick="markAllNotificationsAsRead()">
                        <i class="fas fa-check-double"></i> Mark All Read
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="clearAllNotifications()">
                        <i class="fas fa-trash"></i> Clear All
                    </button>
                </div>
            </div>
            <div id="allNotificationsContent" class="notifications-list">
                <!-- Notifications will be loaded here -->
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('allNotificationsModal')">Close</button>
        </div>
    </div>
</div>