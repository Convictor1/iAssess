<?php
// All modals for the owner dashboard
?>

<!-- ================================ -->
<!-- SIMPLE APPOINTMENT MODAL -->
<!-- ================================ -->
<div id="simpleAppointmentModal" class="modal">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h3>Schedule Appointment</h3>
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

                <script>
                    // Set minimum date to today to prevent selecting past dates
                    document.addEventListener('DOMContentLoaded', function() {
                        const dateInput = document.getElementById('simpleDate');
                        if (dateInput) {
                            const today = new Date();
                            const todayString = today.toISOString().split('T')[0];
                            dateInput.setAttribute('min', todayString);
                        }
                    });
                </script>

                <div class="form-group">
                    <label class="form-label">Available Time Slots</label>
                    <small class="text-muted d-block mb-2">
                        <i class="fas fa-info-circle"></i>
                        Appointments require 4-hour advance booking. Past times are not available.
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
<div id="addPropertyModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-plus"></i> Add New Property</h3>
            <button class="modal-close" onclick="closeModal('addPropertyModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label" for="newTaxDeclarationNo">Tax Declaration Number *</label>
                        <input type="text" class="form-control" id="newTaxDeclarationNo" placeholder="TD-YYYY-XXX"
                            required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label" for="newTitleNumber">Title Number</label>
                        <input type="text" class="form-control" id="newTitleNumber" placeholder="TCT-XXXXX">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Property Type *</label>
                        <select class="form-control" id="newPropertyType" required>
                            <option value="">Select Property Type</option>
                            <option value="residential">Residential</option>
                            <option value="commercial">Commercial</option>
                            <option value="industrial">Industrial</option>
                            <option value="agricultural">Agricultural</option>
                            <option value="institutional">Institutional</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Property Classification</label>
                        <input type="text" class="form-control" id="newPropertyClassification"
                            placeholder="e.g., Single Family Residence">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Unit No.</label>
                        <input type="text" class="form-control" id="newUnitNo" placeholder="Unit Number">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Lot No.</label>
                        <input type="text" class="form-control" id="newLotNo" placeholder="Lot Number">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Block No.</label>
                        <input type="text" class="form-control" id="newBlockNo" placeholder="Block Number">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Street *</label>
                        <input type="text" class="form-control" id="newStreet" placeholder="Street Address"
                            required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Barangay *</label>
                        <input type="text" class="form-control" id="newBarangay" placeholder="Barangay" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">City/Municipality</label>
                        <input type="text" class="form-control" id="newCityMunicipality"
                            placeholder="City/Municipality">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Province</label>
                        <input type="text" class="form-control" id="newProvince" placeholder="Province">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Zip Code</label>
                        <input type="text" class="form-control" id="newZipCode" placeholder="Zip Code">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Land Area (sq.m)</label>
                        <input type="number" class="form-control" id="newLandArea" placeholder="Land Area"
                            step="0.01">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Floor Area (sq.m)</label>
                        <input type="number" class="form-control" id="newFloorArea" placeholder="Floor Area"
                            step="0.01">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Year Constructed</label>
                        <input type="number" class="form-control" id="newYearConstructed" placeholder="YYYY"
                            min="1900" max="2025">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Property Boundaries</label>
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" class="form-control" id="newBoundariesNorth"
                            placeholder="North Boundary">
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control" id="newBoundariesSouth"
                            placeholder="South Boundary">
                    </div>
                </div>
                <div class="row" style="margin-top: 0.5rem;">
                    <div class="col-md-6">
                        <input type="text" class="form-control" id="newBoundariesEast" placeholder="East Boundary">
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control" id="newBoundariesWest" placeholder="West Boundary">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Additional Notes</label>
                <textarea class="form-control" id="newPropertyNotes" rows="3"
                    placeholder="Any additional information about the property"></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary btn-sm" onclick="closeModal('addPropertyModal')">Cancel</button>
            <button class="btn btn-primary btn-sm" onclick="savePropertyModal()">
                <i class="fas fa-save"></i> Save Property
            </button>
        </div>
    </div>
</div>
<!-- end of property modal -->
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


<script>

</script>
<style>
    /* Fix modal backdrop issues */
    .modal-backdrop {
        z-index: 1040;
    }

    .modal {
        z-index: 1050;
    }

    .modal.show .modal-dialog {
        z-index: 1060;
    }

    /* Ensure proper modal stacking */
    #deleteConfirmModal {
        z-index: 1070;
    }

    #deleteConfirmModal .modal-dialog {
        z-index: 1080;
    }

    /* Prevent body scroll issues */
    body.modal-open {
        overflow: hidden;
        padding-right: 0 !important;
    }

    .upload-drop-zone {
        border: 2px dashed #dee2e6;
        border-radius: 8px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background-color: #f8f9fa;
    }

    .upload-drop-zone:hover {
        border-color: #007bff;
        background-color: #e3f2fd;
    }

    .upload-drop-zone.dragover {
        border-color: #28a745;
        background-color: #d4edda;
    }

    .image-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
        max-height: 400px;
        overflow-y: auto;
    }

    .image-item {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease;
    }

    .image-item:hover {
        transform: scale(1.02);
    }

    .image-item img {
        width: 100%;
        height: 120px;
        object-fit: cover;
    }

    .image-controls {
        position: absolute;
        top: 5px;
        right: 5px;
        display: flex;
        gap: 5px;
    }

    .image-controls button {
        width: 25px;
        height: 25px;
        border: none;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        opacity: 0.8;
        transition: opacity 0.2s ease;
    }

    .image-controls button:hover {
        opacity: 1;
    }

    .image-status {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
        color: white;
        padding: 8px 5px 5px;
        font-size: 11px;
        text-align: center;
    }

    .property-info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .property-info-item:last-child {
        border-bottom: none;
    }

    .property-info-label {
        font-weight: 600;
        color: #666;
        font-size: 13px;
    }

    .property-info-value {
        font-size: 13px;
        color: #333;
    }

    .upload-progress {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: rgba(0, 0, 0, 0.1);
    }

    .upload-progress .progress-bar {
        height: 100%;
        background: linear-gradient(90deg, #007bff, #28a745);
        transition: width 0.3s ease;
    }

    /* ================================ */
    /* DARK THEME SUPPORT FOR MODALS */
    /* ================================ */

    [data-theme="dark"] .modal {
        background-color: rgba(0, 0, 0, 0.8);
    }

    [data-theme="dark"] .modal-content {
        background: var(--card-bg);
        color: var(--text-primary);
        border: 1px solid var(--border-color);
        box-shadow: var(--card-shadow);
    }

    [data-theme="dark"] .modal-header {
        background: var(--bg-secondary);
        color: var(--text-primary);
        border-bottom: 1px solid var(--border-color);
    }

    [data-theme="dark"] .modal-header h3,
    [data-theme="dark"] .modal-header h4,
    [data-theme="dark"] .modal-header h5 {
        color: var(--text-primary);
        margin: 0;
    }

    [data-theme="dark"] .modal-close {
        color: var(--text-muted);
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        padding: 4px;
    }

    [data-theme="dark"] .modal-close:hover {
        color: var(--text-primary);
        background: var(--bg-hover);
        border-radius: 4px;
    }

    [data-theme="dark"] .modal-body {
        background: var(--card-bg);
        color: var(--text-primary);
    }

    [data-theme="dark"] .modal-footer {
        background: var(--bg-secondary);
        border-top: 1px solid var(--border-color);
        padding: 16px;
    }

    /* Form controls in modals */
    [data-theme="dark"] .modal .form-control,
    [data-theme="dark"] .modal .form-select {
        background: var(--input-bg);
        color: var(--text-primary);
        border-color: var(--input-border);
    }

    [data-theme="dark"] .modal .form-control:focus,
    [data-theme="dark"] .modal .form-select:focus {
        background: var(--input-bg);
        color: var(--text-primary);
        border-color: var(--input-focus);
        box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25);
    }

    [data-theme="dark"] .modal .form-control::placeholder {
        color: var(--input-placeholder);
    }

    [data-theme="dark"] .modal .form-label {
        color: var(--text-secondary);
        font-weight: 500;
    }

    [data-theme="dark"] .modal .form-text {
        color: var(--text-muted);
    }

    /* Upload drop zone */
    [data-theme="dark"] .upload-drop-zone {
        border-color: var(--border-color);
        background-color: var(--bg-secondary);
        color: var(--text-primary);
    }

    [data-theme="dark"] .upload-drop-zone:hover {
        border-color: var(--primary-blue);
        background-color: var(--bg-hover);
    }

    [data-theme="dark"] .upload-drop-zone.dragover {
        border-color: var(--accent-green);
        background-color: var(--badge-success-bg);
        color: var(--badge-success-text);
    }

    /* Image grid and previews */
    [data-theme="dark"] .image-preview {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        color: var(--text-primary);
    }

    [data-theme="dark"] .image-preview:hover {
        border-color: var(--primary-blue);
        box-shadow: var(--card-shadow-hover);
    }

    [data-theme="dark"] .image-name {
        color: var(--text-primary);
    }

    [data-theme="dark"] .image-size {
        color: var(--text-muted);
    }

    /* Property info styling */
    [data-theme="dark"] .property-info-label {
        color: var(--text-secondary);
    }

    [data-theme="dark"] .property-info-value {
        color: var(--text-primary);
    }

    /* Upload progress */
    [data-theme="dark"] .upload-progress {
        background: var(--bg-secondary);
    }

    [data-theme="dark"] .upload-progress .progress-bar {
        background: linear-gradient(90deg, var(--primary-blue), var(--accent-green));
    }

    /* Alert styling in modals */
    [data-theme="dark"] .modal .alert {
        border-color: var(--border-color);
    }

    [data-theme="dark"] .modal .alert-info {
        background: var(--badge-info-bg);
        color: var(--badge-info-text);
        border-color: var(--badge-info-text);
    }

    [data-theme="dark"] .modal .alert-success {
        background: var(--badge-success-bg);
        color: var(--badge-success-text);
        border-color: var(--badge-success-text);
    }

    [data-theme="dark"] .modal .alert-warning {
        background: var(--badge-warning-bg);
        color: var(--badge-warning-text);
        border-color: var(--badge-warning-text);
    }

    [data-theme="dark"] .modal .alert-danger {
        background: var(--badge-danger-bg);
        color: var(--badge-danger-text);
        border-color: var(--badge-danger-text);
    }

    /* Badge styling in modals */
    [data-theme="dark"] .modal .badge {
        color: inherit;
    }

    [data-theme="dark"] .modal .badge.bg-success {
        background: var(--badge-success-bg) !important;
        color: var(--badge-success-text) !important;
    }

    [data-theme="dark"] .modal .badge.bg-warning {
        background: var(--badge-warning-bg) !important;
        color: var(--badge-warning-text) !important;
    }

    [data-theme="dark"] .modal .badge.bg-danger {
        background: var(--badge-danger-bg) !important;
        color: var(--badge-danger-text) !important;
    }

    [data-theme="dark"] .modal .badge.bg-info {
        background: var(--badge-info-bg) !important;
        color: var(--badge-info-text) !important;
    }

    [data-theme="dark"] .modal .badge.bg-primary {
        background: var(--primary-blue) !important;
        color: var(--btn-primary-text) !important;
    }

    /* Button styling in modals */
    [data-theme="dark"] .modal .btn-primary {
        background: var(--btn-primary-bg);
        border-color: var(--btn-primary-bg);
        color: var(--btn-primary-text);
    }

    [data-theme="dark"] .modal .btn-primary:hover {
        background: var(--btn-primary-hover);
        border-color: var(--btn-primary-hover);
    }

    [data-theme="dark"] .modal .btn-secondary {
        background: var(--btn-secondary-bg);
        border-color: var(--btn-secondary-bg);
        color: var(--btn-secondary-text);
    }

    [data-theme="dark"] .modal .btn-secondary:hover {
        background: var(--btn-secondary-hover);
        border-color: var(--btn-secondary-hover);
    }

    [data-theme="dark"] .modal .btn-success {
        background: var(--btn-success-bg);
        border-color: var(--btn-success-bg);
        color: var(--btn-success-text);
    }

    [data-theme="dark"] .modal .btn-success:hover {
        background: var(--btn-success-hover);
        border-color: var(--btn-success-hover);
    }

    [data-theme="dark"] .modal .btn-danger {
        background: var(--btn-danger-bg);
        border-color: var(--btn-danger-bg);
        color: var(--btn-danger-text);
    }

    [data-theme="dark"] .modal .btn-danger:hover {
        background: var(--btn-danger-hover);
        border-color: var(--btn-danger-hover);
    }

    [data-theme="dark"] .modal .btn-warning {
        background: var(--btn-warning-bg);
        border-color: var(--btn-warning-bg);
        color: var(--btn-warning-text);
    }

    [data-theme="dark"] .modal .btn-warning:hover {
        background: var(--btn-warning-hover);
        border-color: var(--btn-warning-hover);
    }

    /* Outline buttons in modals */
    [data-theme="dark"] .modal .btn-outline-primary {
        color: var(--primary-blue);
        border-color: var(--primary-blue);
    }

    [data-theme="dark"] .modal .btn-outline-primary:hover {
        background: var(--primary-blue);
        color: var(--btn-primary-text);
    }

    [data-theme="dark"] .modal .btn-outline-secondary {
        color: var(--text-secondary);
        border-color: var(--border-color);
    }

    [data-theme="dark"] .modal .btn-outline-secondary:hover {
        background: var(--btn-secondary-bg);
        color: var(--btn-secondary-text);
    }

    /* Time slots in appointment modal */
    [data-theme="dark"] .time-slots {
        background: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 16px;
    }

    [data-theme="dark"] .time-slot-btn {
        background: var(--card-bg);
        color: var(--text-primary);
        border: 1px solid var(--border-color);
        border-radius: 6px;
        padding: 8px 12px;
        margin: 4px;
        cursor: pointer;
    }

    [data-theme="dark"] .time-slot-btn:hover:not(.unavailable) {
        background: var(--primary-blue-light);
        color: var(--btn-primary-text);
        border-color: var(--primary-blue);
    }

    [data-theme="dark"] .time-slot-btn.selected {
        background: var(--primary-blue);
        color: var(--btn-primary-text);
        border-color: var(--primary-blue);
    }

    [data-theme="dark"] .time-slot-btn.unavailable {
        background: var(--badge-danger-bg);
        color: var(--badge-danger-text);
        cursor: not-allowed;
        opacity: 0.6;
    }

    /* Loading states */
    [data-theme="dark"] .modal .loading-spinner {
        color: var(--primary-blue);
    }

    [data-theme="dark"] .modal .loading-text {
        color: var(--text-muted);
    }

    /* Delete confirmation modal specific */
    [data-theme="dark"] #deleteConfirmModal .modal-content {
        border-color: var(--badge-danger-text);
    }

    [data-theme="dark"] #deleteConfirmModal .modal-header {
        background: var(--badge-danger-bg);
        color: var(--badge-danger-text);
        border-bottom-color: var(--badge-danger-text);
    }

    /* File input styling */
    [data-theme="dark"] .modal .form-control[type="file"] {
        background: var(--input-bg);
        color: var(--text-primary);
        border-color: var(--input-border);
    }

    [data-theme="dark"] .modal .form-control[type="file"]:focus {
        border-color: var(--input-focus);
    }

    /* Small text and help text */
    [data-theme="dark"] .modal .small,
    [data-theme="dark"] .modal small,
    [data-theme="dark"] .modal .text-muted {
        color: var(--text-muted) !important;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        [data-theme="dark"] .modal-content {
            margin: 5% auto;
            width: 95%;
            max-width: none;
        }

        [data-theme="dark"] .image-grid {
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 10px;
        }

        [data-theme="dark"] .time-slot-btn {
            padding: 6px 8px;
            font-size: 12px;
        }
    }
</style>