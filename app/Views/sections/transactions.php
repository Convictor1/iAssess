<?php
// Function to get requirements based on sub-transaction type
function getRequirementsBySubTransaction($subTransactionType, $transactionType, $transaction = null)
{
    $requirementsData = [
        'assessment' => [
            'new_house' => [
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
            'new_machinery' => [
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
            'transfer' => [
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
            'consolidation' => [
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
            'segregation' => [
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
            'reassessment' => [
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
            'cancellation' => [
                'REQUEST LETTER STATING THE REASON OF CANCELLATION (eg. Demolished, Duplication, Machine Pull-out, etc)',
                'PROOF OF CANCELLATION (such as Demolition Permit, Certification from Fire, Pull-out Order for machineries, etc.)',
                'PICTURE OF THE PROPERTY',
                'LATEST REALTY TAX RECEIPT',
                'AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)',
                'I.D. OF BOTH OWNER AND REQUESTOR'
            ],
            'correction' => [
                'Please bring all supporting documents that can be our reference for the correction and the LETTER stating the purpose of request.',
                'IF YOU ARE NOT THE OWNER',
                'PHOTOCOPY OF VALID I.D. OF THE OWNER',
                'AUTHORIZATION FROM THE OWNER',
                'PHOTOCOPY OF VALID I.D. OF REQUESTOR',
                'Download Correction Form'
            ],
            'untagging' => [
                'Accomplished Form of "Untagging of Idle Land" Attached herewith. Download Untagging Idle Land Form',
                'Proof of non coverage from idle land tax as provided by the Local Government Code:',
                'Please provide photo that the property now has been covered by improvement/s (please attach building permit or tax declaration)',
                'Proof of exemption from the imposition of Idle Land tax as provided by the Local Government Code (force majeure/civil disturbance/calamity/legal or physical circumstance that prevents the owner from improving the property).'
            ],
            'undeclared' => [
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
        ],
        'certification' => [
            'default' => [
                'PHOTOCOPY OF VALID I.D. OF THE OWNER',
                'AUTHORIZATION FROM THE OWNER (IF REQUESTOR IS NOT THE OWNER)',
                'PHOTOCOPY OF VALID I.D. OF REQUESTOR',
                'OFFICIAL RECEIPT FOR FEES (To be paid at City Treasurer\'s Miscellaneous Division on the date of release)'
            ],
            'traceback' => [
                'Formal Letter of request stating the purpose and relationship to the owner',
                'Death Certificate of Owner (if for extrajudicial settlement of estate tax)'
            ]
        ],
        'no_property' => [
            'default' => [
                'VALID I.D. OF REQUESTOR',
                'FOR BANK OR COMPANY REQUESTS: Please bring request letter from the company with photocopy of valid I.D. of signatory',
                'OFFICIAL RECEIPT FOR FEES (To be paid at City Treasurer\'s Miscellaneous Division on the date of release)'
            ]
        ]
    ];

    $transactionTypeLower = strtolower($transactionType ?? '');
    $subTransactionNormalized = strtolower(str_replace(' ', '_', $subTransactionType ?? ''));

    if ($transactionTypeLower === 'assessment' && isset($requirementsData['assessment'][$subTransactionNormalized])) {
        return $requirementsData['assessment'][$subTransactionNormalized];
    } elseif ($transactionTypeLower === 'certification') {
        $requirements = $requirementsData['certification']['default'];

        // Check if traceback requirements should be added
        if ($transaction && (!empty($transaction['traceback_year']) ||
            (!empty($transaction['cert_types']) && stripos($transaction['cert_types'], 'traceback') !== false))) {
            $requirements = array_merge($requirements, $requirementsData['certification']['traceback']);
        }

        return $requirements;
    } elseif (strtolower($subTransactionType) === 'no property' || $transactionTypeLower === 'no_property') {
        return $requirementsData['no_property']['default'];
    }

    // Try to match with display names if exact match not found
    if ($transactionTypeLower === 'assessment') {
        $displayNameMap = [
            'new declaration (house/building)' => 'new_house',
            'new declaration (machineries)' => 'new_machinery',
            'transfer of ownership' => 'transfer',
            'consolidation' => 'consolidation',
            'segregation' => 'segregation',
            're-assessment' => 'reassessment',
            'others: cancellation' => 'cancellation',
            'others: correction' => 'correction',
            'others: untagging of idle land' => 'untagging',
            'others: undeclared land/revision' => 'undeclared'
        ];

        $subTransactionLower = strtolower($subTransactionType);
        if (isset($displayNameMap[$subTransactionLower])) {
            $mappedKey = $displayNameMap[$subTransactionLower];
            if (isset($requirementsData['assessment'][$mappedKey])) {
                return $requirementsData['assessment'][$mappedKey];
            }
        }
    }

    return [];
}

// Function to get requirements title
function getRequirementsTitle($subTransactionType, $transactionType)
{
    $transactionTypeLower = strtolower($transactionType ?? '');

    $assessmentTypes = [
        'new_house' => 'New Declaration (House/Building)',
        'new_machinery' => 'New Declaration (Machineries)',
        'transfer' => 'Transfer of Ownership',
        'consolidation' => 'Consolidation',
        'segregation' => 'Segregation',
        'reassessment' => 'Re-Assessment',
        'cancellation' => 'Others: Cancellation',
        'correction' => 'Others: Correction',
        'untagging' => 'Others: Untagging of Idle Land',
        'undeclared' => 'Others: Undeclared Land/Revision'
    ];

    $subTransactionNormalized = strtolower(str_replace(' ', '_', $subTransactionType ?? ''));

    if ($transactionTypeLower === 'assessment' && isset($assessmentTypes[$subTransactionNormalized])) {
        return 'REQUIREMENTS: ' . strtoupper($assessmentTypes[$subTransactionNormalized]);
    } elseif ($transactionTypeLower === 'certification') {
        return 'REQUIREMENTS: CERTIFICATES';
    } elseif (strtolower($subTransactionType) === 'no property' || $transactionTypeLower === 'no_property') {
        return 'REQUIREMENTS FOR NO PROPERTY';
    }

    // If no exact match, try to format the sub transaction type nicely
    $formattedType = ucwords(str_replace('_', ' ', $subTransactionType));
    return 'REQUIREMENTS: ' . strtoupper($formattedType);
}
?>

<!-- ================================ -->
<!-- TRANSACTION DETAILS MODAL -->
<!-- ================================ -->
<div id="viewTransactionModal" class="modal">
    <div class="modal-content simple-modal">


        <div class="modal-body simple-body" id="transactionDetailsContent">
            <p class="loading-text">Loading transaction details...</p>
        </div>

        <div class="modal-footer simple-footer">
            <button class="btn-simple btn-close-text" onclick="closeModal('viewTransactionModal')">Close</button>
            <button class="btn-simple btn-edit" id="editTransactionBtn" style="display: none;"
                onclick="editCurrentTransaction()">Edit</button>
            <button class="btn-simple btn-cancel" id="cancelTransactionBtn" style="display: none;"
                onclick="cancelCurrentTransaction()">
                <i class="fas fa-times"></i> Cancel Transaction
            </button>
        </div>
    </div>
</div>

<!-- ================================ -->
<!-- CANCEL CONFIRMATION MODAL -->
<!-- ================================ -->
<div id="cancelConfirmationModal" class="modal">
    <div class="modal-content confirmation-modal">
        <div class="modal-header">
            <h4><i class="fas fa-exclamation-triangle text-warning"></i> Cancel Transaction</h4>
            <button class="close-btn" onclick="closeModal('cancelConfirmationModal')">×</button>
        </div>
        <div class="modal-body">
            <p class="confirmation-message">
                <strong>Are you sure you want to cancel this transaction?</strong>
            </p>
            <p class="text-muted">This action cannot be undone. The transaction will be permanently cancelled.</p>

            <div class="form-group mt-3">
                <label for="cancellationReason">Reason for cancellation (optional):</label>
                <textarea id="cancellationReason" class="form-control" rows="3"
                    placeholder="Enter the reason for cancelling this transaction..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-simple btn-close-text" onclick="closeModal('cancelConfirmationModal')">Keep Transaction</button>
            <button class="btn-simple btn-danger" onclick="confirmCancellation()">
                <i class="fas fa-times"></i> Yes, Cancel Transaction
            </button>
        </div>
    </div>
</div>

<!-- Hidden transaction detail templates for each transaction -->
<?php if (!empty($transactions)): ?>
    <?php foreach ($transactions as $transaction): ?>
        <div id="transactionDetails_<?= $transaction['id'] ?>" class="transaction-detail-template" style="display: none;">
            <?php
            $status = strtolower($transaction['status'] ?? 'pending');
            $priority = $transaction['priority'] ?? 'normal';
            $statusClass = 'status-' . $status;
            $priorityClass = 'priority-' . $priority;
            ?>
            <div class="simple-details">
                <!-- Transaction Header -->
                <div class="detail-header">
                    <h4><?= esc($transaction['transaction_code']) ?></h4>
                    <span class="status-label <?= $statusClass ?>"><?= ucfirst($status) ?></span>
                </div>

                <!-- Assigned To Information -->
                <?php if (!empty($transaction['assigned_to'])): ?>
                    <div class="assigned-info-header">
                        <div class="assigned-label">Assigned To:</div>
                        <div class="assigned-details">
                            <?php if (!empty($transaction['assessor_name'])): ?>
                                <div class="assessor-name"><?= esc($transaction['assessor_name']) ?></div>
                                <?php if (!empty($transaction['assessor_position'])): ?>
                                    <div class="assessor-position"><?= esc($transaction['assessor_position']) ?></div>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="assessor-name">Staff ID: <?= esc($transaction['assigned_to']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Transaction Information -->
                <div class="detail-section">
                    <h5>Transaction Information</h5>
                    <div class="detail-grid">
                        <div class="detail-row">
                            <span class="label">Type:</span>
                            <span class="value"><?= esc(str_replace('_', ' ', ucwords($transaction['sub_transaction'] ?? $transaction['transaction_type'] ?? 'N/A'))) ?></span>
                        </div>
                        <?php if (!empty($transaction['transaction_type'])): ?>
                            <div class="detail-row">
                                <span class="label">Category:</span>
                                <span class="value"><?= esc($transaction['transaction_type']) ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="detail-row">
                            <span class="label">Status:</span>
                            <span class="value"><?= ucfirst($status) ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="label">Created:</span>
                            <span class="value"><?= date('M d, Y g:i A', strtotime($transaction['created_at'])) ?></span>
                        </div>
                        <?php if (!empty($transaction['updated_at']) && $transaction['updated_at'] !== $transaction['created_at']): ?>
                            <div class="detail-row">
                                <span class="label">Updated:</span>
                                <span class="value"><?= date('M d, Y g:i A', strtotime($transaction['updated_at'])) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Property Information -->
                <?php if ($transaction['transaction_type'] !== 'Certification'): ?>
                    <div class="detail-section">
                        <h5>Property Information</h5>
                        <div class="detail-grid">
                            <div class="detail-row">
                                <span class="label">Owner Name:</span>
                                <span class="value"><?= esc($transaction['owner_name'] ?? 'N/A') ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Tax Declaration No:</span>
                                <span class="value"><?= esc($transaction['tax_declaration_nos'] ?? 'N/A') ?></span>
                            </div>
                            <?php if (!empty($transaction['title_number'])): ?>
                                <div class="detail-row">
                                    <span class="label">Title Number:</span>
                                    <span class="value"><?= esc($transaction['title_number']) ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($transaction['unit_no']) || !empty($transaction['lot_no']) || !empty($transaction['block_no']) || !empty($transaction['street'])): ?>
                                <!-- Property Details Table -->
                                <div class="property-table-container">
                                    <table class="property-table">
                                        <thead>
                                            <tr>
                                                <th>Unit</th>
                                                <th>Lot</th>
                                                <th>Block</th>
                                                <th>Street</th>
                                                <th>Location</th>
                                                <th>Barangay</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><?= esc($transaction['unit_no'] ?? 'dsa') ?></td>
                                                <td><?= esc($transaction['lot_no'] ?? 'dwdsad') ?></td>
                                                <td><?= esc($transaction['block_no'] ?? 'sad') ?></td>
                                                <td><?= esc($transaction['street'] ?? 'sadsa') ?></td>
                                                <td><?= esc($transaction['location'] ?? 'dsad') ?></td>
                                                <td><?= esc($transaction['barangay'] ?? 'SAN AGUSTIN') ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="detail-section">
                        <h5>Certification Information</h5>
                        <div class="detail-grid">
                            <?php if (!empty($transaction['names_to_search'])): ?>
                                <div class="detail-row">
                                    <span class="label">Names to Search:</span>
                                    <span class="value"><?= esc($transaction['names_to_search']) ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($transaction['cert_types'])): ?>
                                <div class="detail-row">
                                    <span class="label">Certificate Type:</span>
                                    <span class="value"><?= esc($transaction['cert_types']) ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($transaction['cert_copies'])): ?>
                                <div class="detail-row">
                                    <span class="label">Number of Copies:</span>
                                    <span class="value"><?= esc($transaction['cert_copies']) ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($transaction['traceback_year'])): ?>
                                <div class="detail-row">
                                    <span class="label">Traceback Year:</span>
                                    <span class="value"><?= esc($transaction['traceback_year']) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Service Details -->
                <div class="detail-section">
                    <h5>Service Details</h5>
                    <div class="detail-grid">
                        <?php if (!empty($transaction['requirements']) && $transaction['requirements'] !== 'Standard requirements as per service type'): ?>
                            <div class="detail-row">
                                <span class="label">Requirements:</span>
                                <span class="value"><?= esc($transaction['requirements']) ?></span>
                            </div>
                        <?php endif; ?>

                        <!-- Display Requirements Based on Sub Transaction Type -->
                        <?php if (!empty($transaction['sub_transaction'])): ?>
                            <?php
                            $subTransactionType = $transaction['sub_transaction'];
                            $transactionType = $transaction['transaction_type'];
                            $requirements = getRequirementsBySubTransaction($subTransactionType, $transactionType, $transaction);
                            if (!empty($requirements)): ?>
                                <table class="requirements-table">
                                    <thead>
                                        <tr>
                                            <th colspan="2" class="requirements-header">Detailed Requirements</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($requirements as $index => $requirement): ?>
                                            <tr>
                                                <td class="bullet-cell">•</td>
                                                <td class="requirement-text">
                                                    <?php
                                                    // Check if requirement contains downloadable content
                                                    $downloadPattern = '/\(Download ([^)]+)\)/i';
                                                    if (preg_match($downloadPattern, $requirement, $matches)) {
                                                        $baseRequirement = preg_replace($downloadPattern, '', $requirement);
                                                        $downloadText = $matches[1];
                                                        $downloadKey = strtolower(str_replace(' ', '_', $downloadText));

                                                        echo esc(trim($baseRequirement));
                                                        echo ' <button class="download-btn" onclick="downloadForm(\'' . $downloadKey . '\')" title="Click to download ' . esc($downloadText) . '">';
                                                        echo '<i class="fas fa-download"></i> Download ' . esc($downloadText);
                                                        echo '</button>';
                                                    } elseif (stripos($requirement, 'download') !== false && stripos($requirement, 'form') !== false) {
                                                        // Handle standalone download statements like "Download Correction Form"
                                                        $downloadKey = 'correction_form';
                                                        if (stripos($requirement, 'untagging') !== false) {
                                                            $downloadKey = 'untagging_form';
                                                        }

                                                        echo '<button class="download-btn full-width" onclick="downloadForm(\'' . $downloadKey . '\')" title="Click to download form">';
                                                        echo '<i class="fas fa-download"></i> ' . esc($requirement);
                                                        echo '</button>';
                                                    } elseif (stripos($requirement, 'Download Untagging Idle Land Form') !== false) {
                                                        // Handle specific "Download Untagging Idle Land Form" text within longer requirements
                                                        $baseText = str_ireplace('Download Untagging Idle Land Form', '', $requirement);
                                                        echo esc(trim($baseText));
                                                        if (!empty(trim($baseText))) {
                                                            echo ' ';
                                                        }
                                                        echo '<button class="download-btn" onclick="downloadForm(\'untagging_form\')" title="Click to download Untagging Idle Land Form">';
                                                        echo '<i class="fas fa-download"></i> Download Untagging Idle Land Form';
                                                        echo '</button>';
                                                    } else {
                                                        echo esc($requirement);
                                                    }
                                                    ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <div class="detail-row">
                                    <span class="label">Detailed Requirements:</span>
                                    <div class="value">
                                        <em>No specific requirements found for this transaction type.</em>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if (!empty($transaction['processed_at'])): ?>
                            <div class="detail-row">
                                <span class="label">Processed At:</span>
                                <span class="value"><?= date('M d, Y g:i A', strtotime($transaction['processed_at'])) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
<!-- ================================ -->
<!-- TRANSACTION EDIT MODAL -->
<!-- ================================ -->
<div id="editTransactionModal" class="modal">
    <div class="modal-content simple-modal">
        <div class="modal-header simple-header">
            <h3>Edit Transaction <small class="transaction-code-display" id="editModalTransactionCode" style="margin-left:8px; font-weight:400; opacity:.9;"></small></h3>
            <button class="close-btn" onclick="closeModal('editTransactionModal')">×</button>
        </div>

        <form id="editTransactionForm" onsubmit="event.preventDefault(); saveTransactionEdit();">
            <input type="hidden" id="editTransactionId">

            <div class="modal-body simple-body">
                <div class="simple-form">
                    <div class="form-group">
                        <label for="editRequestorName">Full Name *</label>
                        <input type="text" class="form-input" id="editRequestorName" name="requestor_name" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="editContactNumber">Contact Number *</label>
                            <input type="tel" class="form-input" id="editContactNumber" name="contact_number" required>
                        </div>
                        <div class="form-group">
                            <label for="editEmailAddress">Email Address</label>
                            <input type="email" class="form-input" id="editEmailAddress" name="email_address">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="editRequestorAddress">Address</label>
                        <input type="text" class="form-input" id="editRequestorAddress" name="requestor_address">
                    </div>

                    <div class="form-group">
                        <label for="editPurpose">Purpose</label>
                        <input type="text" class="form-input" id="editPurpose" name="purpose">
                    </div>

                    <div class="form-group">
                        <label for="editNotes">Notes</label>
                        <textarea class="form-input" id="editNotes" name="notes" rows="3"></textarea>
                    </div>
                </div>
            </div>

            <div class="modal-footer simple-footer">
                <button type="button" class="btn-simple btn-close"
                    onclick="closeModal('editTransactionModal')">Cancel</button>
                <button type="submit" class="btn-simple btn-save" id="saveTransactionBtn">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentTransactionId = null;

    // View Transaction Details (Refactored to use PHP-rendered content)
    function viewTransaction(transactionId) {
        console.log('Viewing transaction ID:', transactionId);

        // Get the pre-rendered transaction details
        const detailsElement = document.getElementById(`transactionDetails_${transactionId}`);
        const contentElement = document.getElementById('transactionDetailsContent');

        if (!detailsElement || !contentElement) {
            console.error('Transaction details not found for ID:', transactionId);
            if (typeof showAdvancedNotification === 'function') {
                showAdvancedNotification('Error', 'Transaction details not found', 'error');
            } else {
                alert('Transaction details not found');
            }
            return;
        }

        // Copy the content to the modal
        contentElement.innerHTML = detailsElement.innerHTML;
        currentTransactionId = transactionId;

        // Get transaction data to determine button visibility
        let status = null;

        // Try to find status from clickable row/card
        const transactionRow = document.querySelector(`tr[data-id="${transactionId}"]`);
        const transactionCard = document.querySelector(`div.transaction-card[data-id="${transactionId}"]`);

        if (transactionRow) {
            status = transactionRow.getAttribute('data-status');
        } else if (transactionCard) {
            status = transactionCard.getAttribute('data-status');
        }

        // Show/hide action buttons based on status
        const editBtn = document.getElementById('editTransactionBtn');
        const cancelBtn = document.getElementById('cancelTransactionBtn');

        if (editBtn && cancelBtn) {
            console.log('Transaction status:', status); // Debug log

            // Always show cancel button - users should be able to cancel anytime
            cancelBtn.style.display = 'inline-block';
            console.log('Cancel button always visible'); // Debug log

            // Edit button only for pending transactions
            if (status === 'pending') {
                editBtn.style.display = 'inline-block';
                console.log('Showing edit button'); // Debug log
            } else {
                editBtn.style.display = 'none';
                console.log('Hiding edit button for status:', status); // Debug log
            }
        }

        // Open the modal
        openModal('viewTransactionModal');
    }
    // Edit Current Transaction
    function editCurrentTransaction() {
        if (!currentTransactionId) return;

        showLoading();

        fetch(`<?= base_url('owner/transaction/view/') ?>${currentTransactionId}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();

                if (data.success) {
                    populateEditForm(data.transaction);
                    closeModal('viewTransactionModal');
                    openModal('editTransactionModal');
                } else {
                    showAdvancedNotification('Error', data.message, 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showAdvancedNotification('Error', 'Failed to load transaction for editing', 'error');
            });
    }

    // Populate Edit Form
    function populateEditForm(transaction) {
        // Set hidden transaction ID
        document.getElementById('editTransactionId').value = transaction.id;

        // Update edit modal header with transaction code
        const editTransactionCodeElement = document.getElementById('editModalTransactionCode');
        if (editTransactionCodeElement && transaction.transaction_code) {
            editTransactionCodeElement.textContent = transaction.transaction_code;
        }

        // Populate form fields
        document.getElementById('editRequestorName').value = transaction.requestor_name || '';
        document.getElementById('editContactNumber').value = transaction.contact_number || '';
        document.getElementById('editRequestorAddress').value = transaction.requestor_address || '';
        document.getElementById('editEmailAddress').value = transaction.email_address || '';
        document.getElementById('editPurpose').value = transaction.purpose || '';
        document.getElementById('editNotes').value = transaction.notes || '';

        // Clear any existing validation feedback
        clearFormValidation('editTransactionForm');
    }

    // Save Transaction Edit
    function saveTransactionEdit() {
        const form = document.getElementById('editTransactionForm');

        // Validate form
        if (!validateForm(form)) {
            showAdvancedNotification('Validation Error', 'Please correct the errors and try again', 'warning');
            return;
        }

        const formData = new FormData(form);
        const transactionId = document.getElementById('editTransactionId').value;

        // Convert FormData to regular object
        const updateData = {};
        for (let [key, value] of formData.entries()) {
            if (key !== 'editTransactionId') {
                updateData[key] = value.trim();
            }
        }

        // Disable submit button
        const submitBtn = document.getElementById('saveTransactionBtn');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

        fetch(`<?= base_url('owner/transaction/update/') ?>${transactionId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(updateData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAdvancedNotification('Success', 'Transaction updated successfully', 'success');
                    closeModal('editTransactionModal');

                    // Refresh the transaction list or specific transaction
                    if (typeof loadTransactions === 'function') {
                        loadTransactions();
                    } else {
                        location.reload(); // Fallback refresh
                    }
                } else {
                    showAdvancedNotification('Error', data.message, 'error');

                    // Show validation errors if any
                    if (data.errors) {
                        showFormErrors('editTransactionForm', data.errors);
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAdvancedNotification('Error', 'Failed to update transaction. Please try again.', 'error');
            })
            .finally(() => {
                // Re-enable submit button
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
    }

    // Form validation helper
    function validateForm(form) {
        let isValid = true;
        clearFormValidation(form.id);

        // Get required fields
        const requiredFields = form.querySelectorAll('[required]');

        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                showFieldError(field, 'This field is required');
                isValid = false;
            }
        });

        // Validate email if provided
        const emailField = form.querySelector('input[type="email"]');
        if (emailField && emailField.value.trim()) {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(emailField.value.trim())) {
                showFieldError(emailField, 'Please enter a valid email address');
                isValid = false;
            }
        }

        // Validate phone number
        const phoneField = form.querySelector('input[type="tel"]');
        if (phoneField && phoneField.value.trim()) {
            const phonePattern = /^[\+]?[\d\s\-\(\)]{10,}$/;
            if (!phonePattern.test(phoneField.value.trim())) {
                showFieldError(phoneField, 'Please enter a valid phone number');
                isValid = false;
            }
        }

        return isValid;
    }

    // Clear form validation
    function clearFormValidation(formId) {
        const form = document.getElementById(formId);
        if (!form) return;
        const feedbacks = form.querySelectorAll('.form-feedback');
        const fields = form.querySelectorAll('input, textarea, select');

        feedbacks.forEach(feedback => {
            feedback.textContent = '';
            feedback.classList.remove('error', 'success');
        });

        fields.forEach(field => {
            field.classList.remove('error', 'success');
        });
    }

    // Show field error
    function showFieldError(field, message) {
        if (!field) return;
        field.classList.add('error');
        let feedback = field.parentNode.querySelector('.form-feedback');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'form-feedback error';
            field.parentNode.appendChild(feedback);
        }
        feedback.textContent = message || 'This field is required';
        feedback.classList.add('error');
    }

    // Show form errors from server
    function showFormErrors(formId, errors) {
        const form = document.getElementById(formId);

        Object.keys(errors).forEach(fieldName => {
            const field = form.querySelector(`[name="${fieldName}"]`);
            if (field) {
                showFieldError(field, errors[fieldName]);
            }
        });
    }

    // Cancel Current Transaction - Show Confirmation Modal
    function cancelCurrentTransaction() {
        if (!currentTransactionId) {
            showAdvancedNotification('Error', 'No transaction selected', 'error');
            return;
        }

        // Clear previous reason
        document.getElementById('cancellationReason').value = '';

        // Show confirmation modal
        openModal('cancelConfirmationModal');
    }

    // Confirm Cancellation - Execute the actual cancellation
    function confirmCancellation() {
        if (!currentTransactionId) return;

        const reason = document.getElementById('cancellationReason').value.trim() || 'Cancelled by user';

        // Close confirmation modal first
        closeModal('cancelConfirmationModal');

        showLoading('Cancelling transaction...');

        fetch(`<?= base_url('owner/transaction/cancel/') ?>${currentTransactionId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    reason: reason
                })
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();

                if (data.success) {
                    showAdvancedNotification('Success', 'Transaction has been cancelled successfully', 'success');
                    closeModal('viewTransactionModal');
                    loadTransactions(); // Refresh transactions list
                } else {
                    showAdvancedNotification('Error', data.message || 'Failed to cancel transaction', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showAdvancedNotification('Error', 'Network error: Failed to cancel transaction', 'error');
            });
    }

    // Close modal function
    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'none';
        }
    }

    // Open modal function
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'block';
        }
    }
</script>
<!-- Transactions Section -->
<section id="transactions" class="content-section">
    <div class="card">

        <div class="card-body">
            <!-- Transaction Quick Actions -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="d-flex gap-3 flex-wrap">
                        <button class="btn btn-outline-primary btn-sm" onclick="showTransactionModal()">
                            <i class="fas fa-plus"></i> New Transaction
                        </button>

                    </div>
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control form-control-sm" id="transactionSearch"
                        placeholder="Search transactions..." onkeyup="filterTransactions()">
                </div>
            </div>

            <!-- Transaction Filters -->
            <div class="row g-2 align-items-end mb-3">
                <div class="col-md-3">
                    <label class="form-label small mb-1">Status</label>
                    <select id="transactionStatusFilter" class="form-select form-select-sm"
                        onchange="filterTransactions()">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Type</label>
                    <select id="transactionTypeFilter" class="form-select form-select-sm"
                        onchange="filterTransactions()">
                        <option value="">All Types</option>
                        <option value="assessment">Assessment</option>
                        <option value="certification">Certification</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Priority</label>
                    <select id="transactionPriorityFilter" class="form-select form-select-sm"
                        onchange="filterTransactions()">
                        <option value="">All Priorities</option>
                        <option value="normal">Normal</option>
                        <option value="high">High</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small mb-1">From</label>
                            <input type="date" id="transactionDateFrom" class="form-control form-control-sm"
                                onchange="filterTransactions()">
                        </div>
                        <div class="col-6">
                            <label class="form-label small mb-1">To</label>
                            <input type="date" id="transactionDateTo" class="form-control form-control-sm"
                                onchange="filterTransactions()">
                        </div>
                    </div>
                </div>
                <div class="col-12 d-flex justify-content-end mt-2">
                    <button class="btn btn-outline-secondary btn-sm" onclick="clearTransactionFilters()"><i
                            class="fas fa-eraser me-1"></i>Clear Filters</button>
                </div>
            </div>

            <!-- View Toggle Controls -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="fw-bold">Transaction List</div>
                <div class="view-toggle">
                    <button class="view-btn active" onclick="toggleTransactionView('list')" data-view="list">
                        <i class="fas fa-list"></i>
                    </button>
                    <button class="view-btn" onclick="toggleTransactionView('grid')" data-view="grid">
                        <i class="fas fa-th-large"></i>
                    </button>
                </div>
            </div>

            <!-- Transactions List -->
            <div id="transactionsTableView" class="table-responsive mt-4">
                <table class="table table-hover align-middle" id="transactionsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Transaction Code</th>
                            <th>Transaction Type</th>
                            <th>Sub Transaction</th>
                            <th>Owner Name</th>
                            <th>Location</th>
                            <th>Priority</th>
                            <th>Assessor</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($transactions)): ?>
                            <?php foreach ($transactions as $transaction): ?>
                                <?php
                                $status = strtolower($transaction['status'] ?? 'pending');
                                $priority = strtolower($transaction['priority'] ?? 'normal');
                                $statusBadge = [
                                    'pending' => 'warning',
                                    'processing' => 'info',
                                    'completed' => 'success',
                                    'cancelled' => 'danger',
                                    'rejected' => 'danger'
                                ][$status] ?? 'secondary';
                                $priorityBadge = [
                                    'low' => 'priority-low',
                                    'normal' => 'priority-normal',
                                    'high' => 'priority-high',
                                    'urgent' => 'priority-urgent'
                                ][$priority] ?? 'priority-low';
                                ?>
                                <tr class="transaction-row" data-id="<?= $transaction['id'] ?>" data-status="<?= $status ?>" data-priority="<?= $priority ?>"
                                    data-type="<?= strtolower($transaction['transaction_type'] ?? '') ?>"
                                    data-date="<?= date('Y-m-d', strtotime($transaction['created_at'])) ?>" style="cursor: pointer;">
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold"><?= esc($transaction['transaction_code']) ?></span>
                                            <div class="text-muted small">
                                                <?= date('M d, Y g:i A', strtotime($transaction['created_at'])) ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            <span class="badge bg-info text-white">
                                                <i
                                                    class="fas fa-<?= $transaction['transaction_type'] === 'Assessment' ? 'file-alt' : 'comments' ?> me-1"></i>
                                                <?= esc($transaction['transaction_type']) ?>
                                            </span>
                                            <span class="badge bg-<?= $statusBadge ?>">
                                                <?= ucfirst($status) ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if (!empty($transaction['sub_transaction'])): ?>
                                            <span class="text-primary fw-medium">
                                                <?= esc($transaction['sub_transaction']) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold"><?= esc($transaction['owner_name'] ?? 'N/A') ?></span>
                                            <?php if (!empty($transaction['requestor_name']) && $transaction['requestor_name'] !== $transaction['owner_name']): ?>
                                                <div class="text-muted small">
                                                    <i class="fas fa-user me-1"></i>Req: <?= esc($transaction['requestor_name']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <?php if (!empty($transaction['barangay'])): ?>
                                                <span class="fw-bold"><?= esc($transaction['barangay']) ?></span>
                                            <?php endif; ?>
                                            <?php if (!empty($transaction['location'])): ?>
                                                <div class="text-muted small"><?= esc($transaction['location']) ?></div>
                                            <?php endif; ?>
                                            <?php if (!empty($transaction['tax_declaration_nos'])): ?>
                                                <div class="text-muted smaller mt-1">
                                                    <i class="fas fa-home me-1"></i>TD:
                                                    <?= esc($transaction['tax_declaration_nos']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $priorityBadge ?> bg-opacity-75">
                                            <i class="fas fa-flag me-1"></i><?= ucfirst($priority) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if (!empty($transaction['assigned_to'])): ?>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-user-tie me-2 text-primary"></i>
                                                <span>
                                                    <?php if (!empty($transaction['assessor_name'])): ?>
                                                        <?= esc($transaction['assessor_name']) ?>
                                                    <?php else: ?>
                                                        Assessor #<?= esc($transaction['assigned_to']) ?>
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted"><i class="fas fa-user-clock me-1"></i>Unassigned</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-file-alt fa-2x text-primary mb-2"></i>
                                    <div class="fw-bold mb-2">No transactions found</div>
                                    <button class="btn btn-primary btn-sm" onclick="showTransactionModal()">
                                        <i class="fas fa-plus"></i> Create Your First Transaction
                                    </button>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Grid View (Initially Hidden) -->
            <div id="transactionsGridView" class="transactions-grid mt-4" style="display: none;">
                <?php if (!empty($transactions)): ?>
                    <?php foreach ($transactions as $transaction): ?>
                        <?php
                        $status = strtolower($transaction['status'] ?? 'pending');
                        $priority = strtolower($transaction['priority'] ?? 'normal');
                        $statusConfig = [
                            'pending' => ['class' => 'bg-warning text-dark', 'icon' => 'clock', 'text' => 'PENDING'],
                            'processing' => ['class' => 'bg-info text-dark', 'icon' => 'spinner', 'text' => 'PROCESSING'],
                            'completed' => ['class' => 'bg-success', 'icon' => 'check-circle', 'text' => 'COMPLETED'],
                            'cancelled' => ['class' => 'bg-danger', 'icon' => 'times-circle', 'text' => 'CANCELLED'],
                            'rejected' => ['class' => 'bg-danger', 'icon' => 'exclamation-triangle', 'text' => 'REJECTED']
                        ];
                        $priorityConfig = [
                            'normal' => ['class' => 'bg-secondary', 'icon' => 'minus', 'text' => 'NORMAL'],
                            'high' => ['class' => 'bg-warning text-dark', 'icon' => 'arrow-up', 'text' => 'HIGH'],
                            'urgent' => ['class' => 'bg-danger', 'icon' => 'exclamation', 'text' => 'URGENT']
                        ];
                        $config = $statusConfig[$status] ?? $statusConfig['pending'];
                        $prioConfig = $priorityConfig[$priority] ?? $priorityConfig['normal'];
                        ?>
                        <div class="card transaction-grid-card mb-3 transaction-card" data-id="<?= $transaction['id'] ?>" data-status="<?= $status ?>"
                            data-priority="<?= $priority ?>"
                            data-type="<?= strtolower($transaction['transaction_type'] ?? '') ?>"
                            data-date="<?= date('Y-m-d', strtotime($transaction['created_at'])) ?>" style="cursor: pointer;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title mb-1"><?= esc($transaction['transaction_code']) ?></h6>
                                    <span class="badge <?= $config['class'] ?>"><i
                                            class="fas fa-<?= $config['icon'] ?> me-1"></i><?= $config['text'] ?></span>
                                </div>
                                <p class="card-text text-muted small mb-2">
                                    <?= esc($transaction['owner_name'] ?? 'No owner specified') ?>
                                </p>

                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <small class="text-muted d-block"><i class="fas fa-layer-group me-1"></i>Type</small>
                                        <small><?= esc($transaction['transaction_type']) ?></small>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block"><i class="fas fa-list-alt me-1"></i>Sub Type</small>
                                        <small><?= !empty($transaction['sub_transaction']) ? esc($transaction['sub_transaction']) : 'N/A' ?></small>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block"><i
                                                class="fas fa-map-marker-alt me-1"></i>Location</small>
                                        <small><?= !empty($transaction['barangay']) ? esc($transaction['barangay']) : 'N/A' ?></small>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block"><i class="fas fa-user-tie me-1"></i>Assessor</small>
                                        <small>
                                            <?php if (!empty($transaction['assigned_to'])): ?>
                                                <?php if (!empty($transaction['assessor_name'])): ?>
                                                    <?= esc($transaction['assessor_name']) ?>
                                                <?php else: ?>
                                                    Assessor #<?= esc($transaction['assigned_to']) ?>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                Unassigned
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                </div>

                                <div class="d-flex gap-2 flex-wrap mb-2">
                                    <div class="d-flex flex-column gap-1">
                                        <span class="badge bg-info text-white">
                                            <i
                                                class="fas fa-<?= $transaction['transaction_type'] === 'Assessment' ? 'file-alt' : 'comments' ?> me-1"></i>
                                            <?= esc($transaction['transaction_type']) ?>
                                        </span>
                                        <span class="badge <?= $config['class'] ?>">
                                            <i class="fas fa-<?= $config['icon'] ?> me-1"></i><?= $config['text'] ?>
                                        </span>
                                    </div>
                                    <span class="badge <?= $prioConfig['class'] ?>">
                                        <i class="fas fa-<?= $prioConfig['icon'] ?> me-1"></i><?= $prioConfig['text'] ?>
                                    </span>
                                    <?php if (!empty($transaction['tax_declaration_nos'])): ?>
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-home me-1"></i>TD:
                                            <?= esc(substr($transaction['tax_declaration_nos'], 0, 10)) ?>...
                                        </span>
                                    <?php endif; ?>
                                    <?php if (!empty($transaction['sub_transaction'])): ?>
                                        <span class="text-primary fw-medium small">
                                            <?= esc($transaction['sub_transaction']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="small text-muted mb-2">
                                    <i class="fas fa-clock me-1"></i>Created:
                                    <?= date('M d, Y g:i A', strtotime($transaction['created_at'])) ?>
                                </div>

                                <!-- Actions removed; card is now clickable -->
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5">
                        <div class="empty-icon mb-2">
                            <i class="fas fa-file-alt fa-2x"></i>
                        </div>
                        <h4 class="mb-2">No Transactions Found</h4>
                        <p class="mb-3">You haven't submitted any transaction requests yet. Get started by creating your
                            first transaction.</p>
                        <button class="btn btn-primary" onclick="showTransactionModal()">
                            <i class="fas fa-plus"></i>
                            <span>Create Your First Transaction</span>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<style>
    /* ================================ */
    /* TRANSACTION MODAL STYLES */
    /* ================================ */

    /* Transaction Detail Templates - Hidden */
    .transaction-detail-template {
        display: none !important;
    }

    /* Simple Modal Structure */
    .simple-modal {
        max-width: 700px;
        background: white;
        border-radius: 8px;
        border: 1px solid #ddd;
    }

    /* Simple Header */
    .simple-header {
        background: #f8f9fa;
        padding: 20px;
        border-bottom: 1px solid #ddd;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .simple-header h3 {
        margin: 0;
        color: #333;
        font-size: 18px;
        font-weight: 600;
    }

    .close-btn {
        background: none;
        border: none;
        font-size: 24px;
        color: #666;
        cursor: pointer;
        padding: 0;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .close-btn:hover {
        color: #333;
    }

    /* Simple Body */
    .simple-body {
        padding: 20px;
        max-height: 500px;
        overflow-y: auto;
    }

    /* Simple Footer */
    .simple-footer {
        background: #f8f9fa;
        padding: 15px 20px;
        border-top: 1px solid #ddd;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    /* Confirmation Modal Styles */
    .confirmation-modal {
        max-width: 500px;
        width: 90%;
    }

    .confirmation-modal .modal-header {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
        color: white;
        padding: 15px 20px;
        border-radius: 8px 8px 0 0;
    }

    .confirmation-modal .modal-header h4 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
    }

    .confirmation-modal .modal-header .fa-exclamation-triangle {
        margin-right: 8px;
        font-size: 20px;
    }

    .confirmation-modal .modal-body {
        padding: 25px 20px;
    }

    .confirmation-modal .confirmation-message {
        font-size: 16px;
        margin-bottom: 10px;
        color: #333;
    }

    .confirmation-modal .text-muted {
        font-size: 14px;
        color: #666;
    }

    .confirmation-modal .form-group {
        margin-bottom: 0;
    }

    .confirmation-modal .form-group label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .confirmation-modal textarea {
        border: 2px solid #e1e5e9;
        border-radius: 6px;
        padding: 10px;
        font-size: 14px;
        resize: vertical;
        transition: border-color 0.2s ease;
    }

    .confirmation-modal textarea:focus {
        border-color: #007bff;
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
    }

    .confirmation-modal .modal-footer {
        padding: 15px 20px;
        border-top: 1px solid #e9ecef;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .btn-danger {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-danger:hover {
        background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
    }

    .btn-danger:active {
        transform: translateY(0);
    }

    /* Transaction Details */
    .simple-details {
        font-family: Arial, sans-serif;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #eee;
    }

    .detail-header h4 {
        margin: 0;
        color: #333;
        font-size: 16px;
        font-weight: 600;
    }

    /* Assigned Information Header */
    .assigned-info-header {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 12px 16px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .assigned-info-header .assigned-label {
        font-weight: 600;
        color: #495057;
        font-size: 13px;
        min-width: 80px;
    }

    .assigned-info-header .assigned-details {
        flex: 1;
    }

    .assigned-info-header .assessor-name {
        font-weight: 600;
        color: #212529;
        font-size: 14px;
        margin-bottom: 2px;
    }

    .assigned-info-header .assessor-position {
        font-size: 12px;
        color: #6c757d;
        font-style: italic;
    }

    .status-label {
        padding: 4px 12px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-processing {
        background: #cce5ff;
        color: #004085;
    }

    .status-completed {
        background: #d4edda;
        color: #155724;
    }

    .status-cancelled {
        background: #f8d7da;
        color: #721c24;
    }

    .detail-section {
        margin-bottom: 20px;
    }

    .detail-section h5 {
        color: #333;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 10px;
        padding-bottom: 5px;
        border-bottom: 1px solid #eee;
    }

    .detail-grid {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #f5f5f5;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-row .label {
        font-weight: 600;
        color: #666;
        min-width: 120px;
        font-size: 13px;
    }

    .detail-row .value {
        color: #333;
        text-align: right;
        font-size: 13px;
        flex: 1;
        margin-left: 20px;
    }

    /* Property Table */
    .property-table-container {
        margin: 15px 0;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .property-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        background: white;
    }

    .property-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .property-table th,
    .property-table td {
        padding: 12px 8px;
        text-align: center;
        border: 1px solid #e0e6ed;
        font-weight: 500;
    }

    .property-table th {
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 11px;
    }

    .property-table tbody tr {
        transition: background-color 0.2s ease;
    }

    .property-table tbody tr:hover {
        background-color: #f8f9ff;
    }

    .property-table tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .property-table tbody tr:nth-child(even):hover {
        background-color: #f0f0ff;
    }

    .property-table td {
        color: #333;
        font-weight: 500;
    }

    .prop-label {
        font-weight: 600;
        color: #666;
    }

    .prop-value {
        color: #333;
    }

    /* Simple Form */
    .simple-form {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-row {
        display: flex;
        gap: 15px;
    }

    .form-row .form-group {
        flex: 1;
    }

    .form-group label {
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
        font-size: 13px;
    }

    .form-input {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
    }

    .form-input:focus {
        outline: none;
        border-color: #007bff;
    }

    /* Simple Buttons */
    .btn-simple {
        padding: 8px 20px;
        border: none;
        border-radius: 3px;
        font-size: 15px;
        cursor: pointer;
        font-weight: 500;
        transition: background 0.2s;
        margin-left: 4px;
    }

    .btn-close {
        background: #e0e0e0;
        color: #222;
    }

    .btn-close:hover {
        background: #bdbdbd;
    }

    .btn-edit {
        background: #ffe082;
        color: #333;
    }

    .btn-edit:hover {
        background: #ffd54f;
    }

    .btn-cancel {
        background: #ef9a9a;
        color: #fff;
    }

    .btn-cancel:hover {
        background: #e57373;
    }

    .btn-save {
        background: #81c784;
        color: #fff;
    }

    .btn-save:hover {
        background: #66bb6a;
    }

    /* Loading Text */
    .loading-text {
        text-align: center;
        color: #666;
        font-style: italic;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .simple-modal {
            max-width: 95%;
            margin: 10px;
        }

        .form-row {
            flex-direction: column;
            gap: 15px;
        }

        .property-grid {
            grid-template-columns: 1fr;
        }

        .detail-row {
            flex-direction: column;
            gap: 5px;
        }

        .detail-row .value {
            text-align: left;
            margin-left: 0;
        }
    }

    /* Modal Headers */
    .transaction-modal-header,
    .edit-modal-header {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        padding: 1.5rem 2rem;
        border-bottom: none;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-title-section {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .modal-title-section h3 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .transaction-code-display,
    .edit-transaction-code {
        font-size: 0.875rem;
        opacity: 0.9;
        font-weight: 400;
    }

    .modal-close {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .modal-close:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.1);
    }

    /* Modal Bodies */
    .transaction-modal-body,
    .edit-modal-body {
        padding: 2rem;
        max-height: 70vh;
        overflow-y: auto;
    }

    /* Transaction Details Container */
    .transaction-details-container {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    /* Transaction Header Card */
    .transaction-header-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px solid #dee2e6;
    }

    .transaction-code-section {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
    }

    .transaction-code h4 {
        margin: 0;
        color: #343a40;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .transaction-badges {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .status-badge,
    .priority-badge {
        padding: 0.375rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Status Badge Colors */
    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-processing {
        background: #cce5ff;
        color: #004085;
    }

    .status-completed {
        background: #d4edda;
        color: #155724;
    }

    .status-cancelled {
        background: #f8d7da;
        color: #721c24;
    }

    .status-rejected {
        background: #f5c6cb;
        color: #721c24;
    }

    /* Priority Badge Colors */
    .priority-high {
        background: #f8d7da;
        color: #721c24;
    }

    .priority-urgent {
        background: #f5c6cb;
        color: #721c24;
    }

    .priority-normal {
        background: #d4edda;
        /* green background */
        color: #155724;
        /* dark green text */
    }

    .transaction-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #6c757d;
        font-size: 0.875rem;
    }

    .meta-item i {
        color: #007bff;
        width: 16px;
    }

    /* Transaction Info Grid */
    .transaction-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
    }

    /* Info Cards */
    .info-card {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .info-card-header {
        background: #f8f9fa;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e9ecef;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .info-card-header h5 {
        margin: 0;
        font-size: 1rem;
        font-weight: 600;
        color: #343a40;
    }

    .info-card-header i {
        color: #007bff;
        font-size: 1.1rem;
    }

    .info-card-body {
        padding: 1.5rem;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f1f3f4;
    }

    .info-row:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }

    .info-label {
        font-weight: 600;
        color: #6c757d;
        min-width: 100px;
        flex-shrink: 0;
        font-size: 0.875rem;
    }

    .info-value {
        color: #343a40;
        text-align: right;
        word-break: break-word;
        flex: 1;
        margin-left: 1rem;
    }

    .contact-link {
        color: #007bff;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        transition: color 0.3s ease;
    }

    .contact-link:hover {
        color: #0056b3;
        text-decoration: underline;
    }

    .notes-row {
        flex-direction: column;
        align-items: stretch;
    }

    .notes-row .info-label {
        margin-bottom: 0.5rem;
    }

    .notes-row .info-value {
        text-align: left;
        margin-left: 0;
    }

    .notes-content {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 8px;
        border-left: 4px solid #007bff;
        font-style: italic;
        line-height: 1.5;
    }

    /* Property Details Section */
    .property-details-section {
        margin: 1rem 0;
    }

    .property-details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 0.75rem;
        margin: 0.75rem 0;
    }

    .property-detail-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0.75rem;
        background: #f8f9fa;
        border-radius: 6px;
        border: 1px solid #e9ecef;
    }

    .property-detail-item .detail-label {
        font-weight: 600;
        color: #6c757d;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .property-detail-item .detail-value {
        color: #343a40;
        font-weight: 500;
    }

    /* Edit Form Styles */
    .edit-form-container {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .form-section {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        overflow: hidden;
    }

    .form-section-header {
        background: #f8f9fa;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e9ecef;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .form-section-header h4 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
        color: #343a40;
    }

    .form-section-header i {
        color: #007bff;
        font-size: 1.2rem;
    }

    .form-section-body {
        padding: 1.5rem;
    }

    .form-row {
        display: flex;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .form-row:last-child {
        margin-bottom: 0;
    }

    .form-group {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .form-group-half {
        flex: 0 0 calc(50% - 0.5rem);
    }

    .form-label {
        font-weight: 600;
        color: #343a40;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
    }

    .form-label.required::after {
        content: '*';
        color: #dc3545;
        margin-left: 0.25rem;
    }

    .form-label i {
        color: #6c757d;
        font-size: 0.875rem;
    }

    .form-control {
        padding: 0.75rem 1rem;
        border: 1px solid #ced4da;
        border-radius: 8px;
        font-size: 0.875rem;
        transition: all 0.3s ease;
        background: white;
    }

    .form-control:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
    }

    .form-control.error {
        border-color: #dc3545;
        box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
    }

    .form-control.success {
        border-color: #28a745;
        box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
    }

    .form-feedback {
        margin-top: 0.375rem;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .form-feedback.error {
        color: #dc3545;
    }

    .form-feedback.success {
        color: #28a745;
    }

    /* Modal Footers */
    .transaction-modal-footer,
    .edit-modal-footer {
        background: #f8f9fa;
        padding: 1.5rem 2rem;
        border-top: 1px solid #e9ecef;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-actions-left {
        display: flex;
        align-items: center;
    }

    .modal-actions-right {
        display: flex;
        gap: 0.75rem;
    }

    .transaction-status-indicator {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Button Styles */
    .btn {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        text-align: center;
    }

    .btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .btn-primary {
        background: #007bff;
        color: white;
    }

    .btn-primary:hover:not(:disabled) {
        background: #0056b3;
        transform: translateY(-1px);
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .btn-secondary:hover:not(:disabled) {
        background: #545b62;
        transform: translateY(-1px);
    }

    .btn-warning {
        background: #ffc107;
        color: #212529;
    }

    .btn-warning:hover:not(:disabled) {
        background: #e0a800;
        transform: translateY(-1px);
    }

    .btn-danger {
        background: #dc3545;
        color: white;
    }

    .btn-danger:hover:not(:disabled) {
        background: #c82333;
        transform: translateY(-1px);
    }

    /* Loading States */
    .loading-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 3rem;
        color: #6c757d;
    }

    .loading-spinner {
        width: 40px;
        height: 40px;
        border: 4px solid #e9ecef;
        border-top: 4px solid #007bff;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-bottom: 1rem;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    /* Responsive Design */
    @media (max-width: 768px) {

        .transaction-modal-content,
        .edit-modal-content {
            max-width: 95vw;
            margin: 1rem;
        }

        .transaction-info-grid {
            grid-template-columns: 1fr;
        }

        .form-row {
            flex-direction: column;
            gap: 0;
        }

        .form-group-half {
            flex: 1;
        }

        .transaction-code-section {
            flex-direction: column;
            gap: 1rem;
        }

        .modal-actions-right {
            flex-direction: column;
            width: 100%;
        }

        .transaction-modal-footer,
        .edit-modal-footer {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }
    }

    @media (max-width: 480px) {

        .transaction-modal-header,
        .edit-modal-header {
            padding: 1rem;
        }

        .transaction-modal-body,
        .edit-modal-body {
            padding: 1rem;
        }

        .transaction-modal-footer,
        .edit-modal-footer {
            padding: 1rem;
        }

        .transaction-header-card {
            padding: 1rem;
        }

        .info-card-body,
        .form-section-body {
            padding: 1rem;
        }
    }

    /* Requirements Detail Styles */
    .requirements-detail .value {
        text-align: left !important;
        margin-left: 0 !important;
    }

    /* Requirements Row - Special styling for requirements detail row */
    .requirements-row .requirements-value {
        text-align: left !important;
        margin-left: 0 !important;
    }

    /* Requirements Table - Table format with bullets and borders */
    .requirements-table {
        width: 100%;
        border-collapse: collapse;
        margin: 8px 0;
        font-size: 13px;
        text-align: left;
        border: 1px solid #e9ecef;
    }

    .requirements-table thead .requirements-header {
        background-color: #f8f9fa;
        color: #495057;
        font-weight: 600;
        font-size: 14px;
        padding: 12px 16px;
        text-align: left;
        border-bottom: 2px solid #dee2e6;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .requirements-table tbody tr {
        border-bottom: 1px solid #e9ecef;
        transition: background-color 0.2s ease;
    }

    .requirements-table tbody tr:hover {
        background-color: #f8f9fa;
    }

    .requirements-table tbody tr:hover .bullet-cell {
        background-color: #e9ecef;
    }

    .requirements-table tbody tr:hover .requirement-text {
        background-color: #f8f9fa;
    }

    .requirements-table tbody tr:last-child {
        border-bottom: none;
    }

    .requirements-table .bullet-cell {
        width: 20px;
        padding: 8px 12px 8px 16px;
        vertical-align: top;
        font-weight: bold;
        color: #666;
        border-right: 1px solid #e9ecef;
        text-align: center;
        background-color: #fafafa;
    }

    .requirements-table .requirement-text {
        padding: 8px 16px 8px 12px;
        line-height: 1.4;
        color: #333;
        vertical-align: top;
        background-color: #fff;
    }

    /* Download Button Styling */
    .download-btn {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        border: none;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-left: 8px;
        transition: all 0.2s ease;
        text-decoration: none;
        vertical-align: middle;
    }

    .download-btn:hover {
        background: linear-gradient(135deg, #0056b3 0%, #004085 100%);
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0, 123, 255, 0.3);
    }

    .download-btn:active {
        transform: translateY(0);
        box-shadow: 0 1px 2px rgba(0, 123, 255, 0.3);
    }

    .download-btn i {
        font-size: 10px;
    }

    /* Special styling for full-width download buttons */
    .requirement-text .download-btn.full-width {
        margin-left: 0;
        padding: 8px 12px;
        font-size: 12px;
        width: 100%;
        justify-content: center;
    }

    /* Notification animations */
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }

        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }

    /* Standard Requirements List - Keep for backward compatibility but not used */
    .standard-requirements-list {
        list-style: none;
        padding: 0;
        margin: 0;
        text-align: right;
    }

    .standard-requirements-list li {
        padding: 4px 0;
        margin: 0;
        font-size: 13px;
        line-height: 1.4;
        color: #333;
        border-bottom: 1px solid #f0f0f0;
        text-align: right;
    }

    .standard-requirements-list li:last-child {
        border-bottom: none;
    }

    /* Keep the old fancy requirements styling for backward compatibility but not used */
    .requirements-list {
        background: #f8f9fa;
        padding: 16px;
        border-radius: 8px;
        border-left: 4px solid #007bff;
        margin-top: 8px;
    }

    .requirements-list h6 {
        margin-bottom: 12px;
        font-size: 14px;
        font-weight: 600;
        color: #495057;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .requirements-checklist {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .requirements-checklist li {
        position: relative;
        padding: 8px 0 8px 30px;
        margin: 0;
        font-size: 13px;
        line-height: 1.5;
        color: #495057;
        border-bottom: 1px solid #e9ecef;
    }

    .requirements-checklist li:last-child {
        border-bottom: none;
    }

    .requirements-checklist li::before {
        content: "📋";
        position: absolute;
        left: 0;
        top: 8px;
        font-size: 14px;
    }

    .requirements-checklist li:hover {
        background-color: #ffffff;
        border-radius: 4px;
        margin: 0 -8px;
        padding: 8px 8px 8px 38px;
    }

    /* Special styling for requirements with downloads */
    .requirements-checklist li:has-text("Download") {
        font-weight: 500;
        color: #007bff;
    }

    .requirements-checklist li[title*="Download"]::before {
        content: "⬇️";
    }

    /* Initial Requirements highlighting */
    .requirements-checklist li:contains("INITIAL REQUIREMENTS") {
        font-weight: 600;
        color: #dc3545;
        background-color: #fff5f5;
        border-radius: 4px;
        padding: 12px 8px 12px 38px;
        margin: 8px -8px;
    }

    .requirements-checklist li:contains("INITIAL REQUIREMENTS")::before {
        content: "⚠️";
    }

    /* Additional documents notice */
    .requirements-checklist li:contains("ADDITIONAL DOCUMENTS") {
        font-style: italic;
        font-weight: 500;
        color: #6c757d;
    }

    .requirements-checklist li:contains("ADDITIONAL DOCUMENTS")::before {
        content: "ℹ️";
    }
</style>
<?php include APPPATH . 'Views/includes/transactionmodal.php'; ?>
<style>
    /* Transaction Detail Templates */
    .transaction-detail-template {
        display: none !important;
    }

    :root {
        --light-bg: #f8f9fa;
        --text-color: #495057;
    }

    .table thead th {
        font-size: 0.98rem;
        font-weight: 600;
        background: #f8f9fa;
        border-bottom: 2px solid #eaeaea;
    }

    .table td,
    .table th {
        vertical-align: middle;
        border-color: #eaeaea;
        padding: 12px 8px;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }

    .badge {
        font-size: 0.75rem;
        font-weight: 500;
        padding: 4px 8px;
        border-radius: 4px;
    }

    .badge .fas {
        font-size: 0.7rem;
    }

    .smaller {
        font-size: 0.8rem;
    }

    .empty-icon {
        color: #e6e6e6;
    }

    /* Grid View Styles */
    .transactions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 1rem;
    }

    .transaction-grid-card {
        border: 1px solid #eaeaea;
        transition: box-shadow 0.2s ease;
    }

    .transaction-grid-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    /* View Toggle Styles */
    .view-toggle {
        display: flex;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        overflow: hidden;
    }

    .view-btn {
        background: #fff;
        border: none;
        padding: 8px 12px;
        color: #6c757d;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .view-btn:hover {
        background: #f8f9fa;
        color: #495057;
    }

    .view-btn.active {
        background: #007bff;
        color: #fff;
    }

    .view-btn:not(:last-child) {
        border-right: 1px solid #dee2e6;
    }

    /* Button group styling to match appointment table */
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
        border-radius: 0.2rem;
    }

    .btn-group-sm .btn:first-child {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

    .btn-group-sm .btn:last-child {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }

    .btn-group-sm .btn:not(:first-child):not(:last-child) {
        border-radius: 0;
    }

    /* Filter button active states */
    .btn-outline-primary.active {
        background-color: #007bff;
        border-color: #007bff;
        color: #fff;
    }

    .btn-outline-secondary.active {
        background-color: #6c757d;
        border-color: #6c757d;
        color: #fff;
    }

    .btn-outline-info.active {
        background-color: #17a2b8;
        border-color: #17a2b8;
        color: #fff;
    }

    .btn-outline-success.active {
        background-color: #28a745;
        border-color: #28a745;
        color: #fff;
    }

    .btn-outline-danger.active {
        background-color: #dc3545;
        border-color: #dc3545;
        color: #fff;
    }

    @media (max-width: 768px) {
        .transactions-grid {
            grid-template-columns: 1fr;
        }

        .table td {
            padding: 8px 4px;
        }

        .badge {
            font-size: 0.7rem;
            padding: 3px 6px;
        }
    }

    /* Grid View Action Button Styles */
    .transactions-grid .btn-info {
        background-color: #17a2b8 !important;
        border-color: #17a2b8 !important;
        color: #fff !important;
    }

    .transactions-grid .btn-warning {
        background-color: #ffc107 !important;
        border-color: #ffc107 !important;
        color: #212529 !important;
    }

    .transactions-grid .btn-danger {
        background-color: #dc3545 !important;
        border-color: #dc3545 !important;
        color: #fff !important;
    }

    .transactions-grid .btn:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }

    /* Transaction Details Modal Styles */
    .transaction-details {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .transaction-header-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f8f9fa;
    }

    .transaction-header-info h4 {
        color: #2c3e50;
        font-weight: 600;
        margin: 0;
    }

    .status-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-pending {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeaa7;
    }

    .status-processing {
        background-color: #d1ecf1;
        color: #0c5460;
        border: 1px solid #bee5eb;
    }

    .status-completed {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .status-cancelled {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .status-rejected {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }

    .detail-section {
        background-color: #f8f9fa;
        padding: 1.5rem;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }

    .detail-section h5 {
        color: #495057;
        font-weight: 600;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .detail-section h5 i {
        color: #007bff;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 0.75rem 0;
        border-bottom: 1px solid #dee2e6;
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: #6c757d;
        min-width: 120px;
        flex-shrink: 0;
    }

    .detail-value {
        color: #495057;
        text-align: right;
        word-break: break-word;
    }

    /* Modal adjustments for transaction details */
    #viewTransactionModal .modal-content {
        border-radius: 12px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    #viewTransactionModal .modal-header {
        background-color: #007bff;
        color: white;
        border-radius: 12px 12px 0 0;
        padding: 1.5rem;
    }

    #viewTransactionModal .modal-header h4 {
        margin: 0;
        font-weight: 600;
    }

    #viewTransactionModal .modal-body {
        padding: 2rem;
        max-height: 60vh;
        overflow-y: auto;
    }

    #viewTransactionModal .modal-footer {
        background-color: #f8f9fa;
        border-radius: 0 0 12px 12px;
        padding: 1rem 2rem;
    }

    @media (max-width: 768px) {
        .details-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .detail-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.25rem;
        }

        .detail-value {
            text-align: left;
        }

        #viewTransactionModal .modal-body {
            padding: 1rem;
        }
    }
</style>

<script>
    // Transaction filtering
    function filterTransactions(statusShortcut = null) {
        const searchText = document.getElementById('transactionSearch')?.value?.toLowerCase() || '';
        const statusFilter = document.getElementById('transactionStatusFilter')?.value || '';
        const typeFilter = document.getElementById('transactionTypeFilter')?.value || '';
        const priorityFilter = document.getElementById('transactionPriorityFilter')?.value || '';
        const dateFrom = document.getElementById('transactionDateFrom')?.value || '';
        const dateTo = document.getElementById('transactionDateTo')?.value || '';

        const effectiveStatus = statusShortcut || statusFilter; // allow quick buttons to override

        const inDateRange = (dateStr) => {
            if (!dateFrom && !dateTo) return true;
            if (!dateStr) return false;
            const d = dateStr;
            if (dateFrom && d < dateFrom) return false;
            if (dateTo && d > dateTo) return false;
            return true;
        };

        // Filter table rows
        document.querySelectorAll('#transactionsTable tbody tr').forEach(row => {
            const rowStatus = row.getAttribute('data-status');
            const rowType = row.getAttribute('data-type');
            const rowPriority = row.getAttribute('data-priority');
            const rowDate = row.getAttribute('data-date'); // YYYY-MM-DD

            const matchesStatus = !effectiveStatus || rowStatus === effectiveStatus;
            const matchesType = !typeFilter || rowType === typeFilter;
            const matchesPriority = !priorityFilter || rowPriority === priorityFilter;
            const matchesDate = inDateRange(rowDate);
            const matchesSearch = !searchText || row.textContent.toLowerCase().includes(searchText);

            row.style.display = (matchesStatus && matchesType && matchesPriority && matchesDate && matchesSearch) ? '' : 'none';
        });

        // Filter grid view cards
        document.querySelectorAll('.transaction-grid-card').forEach(card => {
            const cardStatus = card.getAttribute('data-status');
            const cardType = card.getAttribute('data-type');
            const cardPriority = card.getAttribute('data-priority');
            const cardDate = card.getAttribute('data-date');

            const matchesStatus = !effectiveStatus || cardStatus === effectiveStatus;
            const matchesType = !typeFilter || cardType === typeFilter;
            const matchesPriority = !priorityFilter || cardPriority === priorityFilter;
            const matchesDate = inDateRange(cardDate);
            const matchesSearch = !searchText || card.textContent.toLowerCase().includes(searchText);

            card.style.display = (matchesStatus && matchesType && matchesPriority && matchesDate && matchesSearch) ? '' : 'none';
        });
    }

    function clearTransactionFilters() {
        const ids = ['transactionSearch', 'transactionStatusFilter', 'transactionTypeFilter', 'transactionPriorityFilter', 'transactionDateFrom', 'transactionDateTo'];
        ids.forEach(id => {
            const el = document.getElementById(id);
            if (!el) return;
            if (el.tagName === 'INPUT') el.value = '';
            else if (el.tagName === 'SELECT') el.value = '';
        });
        filterTransactions();
    }

    // Toggle transaction view
    function toggleTransactionView(viewType) {
        const tableView = document.getElementById('transactionsTableView');
        const gridView = document.getElementById('transactionsGridView');
        const listBtn = document.querySelector('#transactions [data-view="list"]');
        const gridBtn = document.querySelector('#transactions [data-view="grid"]');

        if (!tableView || !gridView || !listBtn || !gridBtn) {
            console.warn('Toggle view elements not found for transactions');
            return;
        }

        if (viewType === 'grid') {
            tableView.style.display = 'none';
            gridView.style.display = 'block';
            listBtn.classList.remove('active');
            gridBtn.classList.add('active');
            localStorage.setItem('transactionsView', 'grid');
        } else {
            tableView.style.display = 'block';
            gridView.style.display = 'none';
            gridBtn.classList.remove('active');
            listBtn.classList.add('active');
            localStorage.setItem('transactionsView', 'list');
        }
    }

    // Load saved view preference on page load
    document.addEventListener('DOMContentLoaded', function() {
        const savedView = localStorage.getItem('transactionsView');
        if (savedView === 'grid') {
            toggleTransactionView('grid');
        }

        // Make transaction rows and cards clickable to show fullscreen modal
        document.querySelectorAll('.transaction-row').forEach(function(row) {
            row.addEventListener('click', function() {
                showFullscreenTransactionModal(row.getAttribute('data-id'));
            });
        });

        document.querySelectorAll('.transaction-card').forEach(function(card) {
            card.addEventListener('click', function() {
                showFullscreenTransactionModal(card.getAttribute('data-id'));
            });
        });
    });

    function showFullscreenTransactionModal(transactionId) {
        // Set current transaction ID for CRUD operations
        currentTransactionId = transactionId;

        // Get the pre-rendered transaction details
        const detailsElement = document.getElementById(`transactionDetails_${transactionId}`);
        if (!detailsElement) {
            console.error('Transaction details not found for ID:', transactionId);
            return;
        }

        // Extract code for header
        const code = detailsElement.querySelector('.detail-header h4')?.textContent || 'Transaction Details';
        document.getElementById('fsTransactionCode').textContent = code;

        // Inject details into modal body
        document.getElementById('fsTransactionDetailsContent').innerHTML = detailsElement.innerHTML;

        // Get transaction status to show/hide CRUD buttons
        const transactionRow = document.querySelector(`[data-id="${transactionId}"]`);
        if (transactionRow) {
            const status = transactionRow.getAttribute('data-status');
            const editBtn = document.getElementById('editTransactionBtn');
            const cancelBtn = document.getElementById('cancelTransactionBtn');

            // Show edit and cancel buttons only for pending/processing transactions
            if (status === 'pending' || status === 'processing') {
                editBtn.style.display = 'inline-block';
                cancelBtn.style.display = 'inline-block';
            } else {
                editBtn.style.display = 'none';
                cancelBtn.style.display = 'none';
            }
        }

        // Show modal using existing modal functions
        document.getElementById('fullscreenTransactionModal').style.display = 'block';
        document.body.classList.add('modal-open');
    }

    function closeFullscreenTransactionModal() {
        document.getElementById('fullscreenTransactionModal').style.display = 'none';
        document.body.classList.remove('modal-open');
        currentTransactionId = null;
    }

    // Download form function
    function downloadForm(formKey) {
        // Define download URLs/links for different forms
        const downloadLinks = {
            'sworn_statement': {
                type: 'pdf',
                url: 'https://drive.google.com/file/d/1ebZkNYywnszdfAKq8TF9jCaeF3Pi9Htf/view?usp=sharing',
                filename: 'Sworn_Statement_Form.pdf',
                title: 'Sworn Statement Form'
            },
            'correction_form': {
                type: 'pdf',
                url: 'https://drive.google.com/file/d/1Rbvc3XFvJt4RJObTuRhoBMCy2pZ1K6xs/view?usp=sharing',
                filename: 'Correction_Form.pdf',
                title: 'Correction Form'
            },
            'untagging_form': {
                type: 'pdf',
                url: 'https://drive.google.com/file/d/1bjnGQPPt6dzQGP-xfshYXUWbohb6SfEf/view?usp=drive_link',
                filename: 'Untagging_Idle_Land_Form.pdf',
                title: 'Untagging of Idle Land Form'
            }
        };

        const formData = downloadLinks[formKey];
        if (!formData) {
            showNotification(`Form "${formKey}" not available for download`, 'warning');
            return;
        }

        // Convert Google Drive view link to direct download link
        let downloadUrl = formData.url;
        if (downloadUrl.includes('drive.google.com/file/d/')) {
            const fileId = downloadUrl.match(/\/d\/(.*?)\//)[1];
            downloadUrl = `https://drive.google.com/uc?export=download&id=${fileId}`;
        }

        // Create temporary link and trigger download
        const link = document.createElement('a');
        link.href = downloadUrl;
        link.download = formData.filename;
        link.target = '_blank';

        // Add to DOM temporarily and click
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        // Show success message
        showNotification(`Downloading ${formData.title}...`, 'success');
    }

    // Helper function to show notifications
    function showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `download-notification ${type}`;
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'}"></i>
            <span>${message}</span>
        `;

        // Add styles
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#d4edda' : type === 'warning' ? '#fff3cd' : '#d1ecf1'};
            color: ${type === 'success' ? '#155724' : type === 'warning' ? '#856404' : '#0c5460'};
            border: 1px solid ${type === 'success' ? '#c3e6cb' : type === 'warning' ? '#ffeaa7' : '#bee5eb'};
            padding: 12px 16px;
            border-radius: 4px;
            z-index: 10000;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            animation: slideIn 0.3s ease;
        `;

        // Add to page
        document.body.appendChild(notification);

        // Remove after 3 seconds
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => {
                if (notification.parentNode) {
                    document.body.removeChild(notification);
                }
            }, 300);
        }, 3000);
    }
</script>

<!-- Simple Transaction Details Modal -->
<div id="fullscreenTransactionModal" class="modal" style="display:none;">
    <div class="modal-content">
        <div class="modal-header">
            <h4 id="fsTransactionCode">Transaction Details</h4>
            <span class="close" onclick="closeFullscreenTransactionModal()">&times;</span>
        </div>
        <div class="modal-body" id="fsTransactionDetailsContent">
            <!-- Details will be injected here -->
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeFullscreenTransactionModal()">Close</button>
            <button class="btn btn-warning" id="editTransactionBtn" onclick="editCurrentTransaction()" style="display: none;">
                <i class="fas fa-edit"></i> Edit
            </button>
            <button class="btn btn-danger" id="cancelTransactionBtn" onclick="cancelCurrentTransaction()" style="display: none;">
                <i class="fas fa-ban"></i> Cancel
            </button>
        </div>
    </div>
</div>

<style>
    /* Simple Modal Styles matching transaction section */
    .modal {
        position: fixed;
        z-index: 1050;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-content {
        background-color: #fefefe;
        margin: 2% auto;
        border: 1px solid #888;
        border-radius: 8px;
        width: 90%;
        max-width: 800px;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
    }

    .modal-header {
        padding: 1rem 1.5rem;
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        border-radius: 8px 8px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h4 {
        margin: 0;
        color: #495057;
        font-weight: 600;
    }

    .modal-body {
        padding: 1.5rem;
        overflow-y: auto;
        flex: 1;
    }

    .modal-footer {
        padding: 1rem 1.5rem;
        background-color: #f8f9fa;
        border-top: 1px solid #dee2e6;
        border-radius: 0 0 8px 8px;
        display: flex;
        justify-content: flex-end;
        gap: 0.5rem;
    }

    .close {
        color: #aaa;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        line-height: 1;
    }

    .close:hover,
    .close:focus {
        color: #000;
        text-decoration: none;
    }

    .modal-open {
        overflow: hidden;
    }

    /* Transaction row hover effects */
    .transaction-row:hover {
        background-color: rgba(0, 123, 255, 0.05);
        cursor: pointer;
    }

    .transaction-card:hover {
        box-shadow: 0 4px 8px rgba(0, 123, 255, 0.15);
        border-color: #007bff;
        cursor: pointer;
    }

    @media (max-width: 768px) {
        .modal-content {
            width: 95%;
            margin: 5% auto;
        }

        .modal-header,
        .modal-body,
        .modal-footer {
            padding: 1rem;
        }
    }
</style>