<?php
// Mock data for the Request Detail modal (Assessment / Certification / No Property) do not delete this file

$mockRequest = [
    'id' => 9999,
    'transaction_code' => 'TXN-2025-000123',
    'transaction_type' => 'Assessment', // Assessment | Certification | Certificate of No Property
    'sub_transaction' => 'Transfer of Ownership',
    'status' => 'pending',
    'priority' => 'normal',
    'created_at' => date('Y-m-d H:i:s'),
    'requestor' => [
        'name' => 'Juan Dela Cruz',
        'email' => 'juan.delacruz@example.com',
        'phone' => '+63 912 345 6789',
        'address' => 'Brgy. San Jose, Iriga City',
        'purpose' => 'Transfer of ownership after sale',
    ],
    'property' => [
        'owner_name' => 'Maria Santos',
        'tax_declaration_nos' => 'F-001-12345, F-001-98765',
        'title_number' => 'TCT-123456',
        'unit_no' => '',
        'lot_no' => '12',
        'block_no' => '5',
        'street' => 'Sta. Elena Street',
        'location' => 'San Jose',
        'barangay' => 'SAN JOSE',
    ],
    'requirements' => [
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
    'assigned_to' => [
        'id' => 21,
        'name' => 'Engr. Roberto Cruz',
        'department' => 'Assessor Office',
        'position' => 'Assessment Officer',
    ],
    'remarks' => '',
];
?>

<div id="requestDetailModal" class="req-modal" aria-hidden="true">
    <div class="req-modal__dialog">
        <div class="req-modal__header">
            <div class="req-modal__title">
                <span class="req-modal__code"><?= esc($mockRequest['transaction_code']) ?></span>
                <span class="req-modal__badges">
                    <span class="badge badge--type"><?= esc($mockRequest['transaction_type']) ?></span>
                    <span
                        class="badge badge--status badge--<?= esc($mockRequest['status']) ?>"><?= esc(ucfirst($mockRequest['status'])) ?></span>
                    <span
                        class="badge badge--priority badge--<?= esc($mockRequest['priority']) ?>"><?= esc(ucfirst($mockRequest['priority'])) ?></span>
                </span>
            </div>
            <button type="button" class="req-modal__close" data-req-close title="Close">×</button>
        </div>

        <div class="req-modal__tabs">
            <button type="button" class="req-tab req-tab--active" data-req-tab="assessment">Assessment</button>
            <button type="button" class="req-tab" data-req-tab="certification">Certification</button>
            <button type="button" class="req-tab" data-req-tab="no_property">No Property</button>
        </div>

        <div class="req-modal__body">
            <div class="req-tabpanel req-tabpanel--active" data-req-panel="assessment">
                <div class="req-grid">
                    <section class="req-card">
                        <h4 class="req-card__title">Transaction</h4>
                        <div class="req-info">
                            <div class="req-info__row">
                                <span>Type</span><strong><?= esc($mockRequest['transaction_type']) ?></strong>
                            </div>
                            <div class="req-info__row"><span>Sub
                                    Type</span><strong><?= esc($mockRequest['sub_transaction']) ?></strong></div>
                            <div class="req-info__row">
                                <span>Created</span><strong><?= date('M d, Y g:i A', strtotime($mockRequest['created_at'])) ?></strong>
                            </div>
                        </div>
                    </section>

                    <section class="req-card">
                        <h4 class="req-card__title">Requestor</h4>
                        <div class="req-info">
                            <div class="req-info__row">
                                <span>Name</span><strong><?= esc($mockRequest['requestor']['name']) ?></strong>
                            </div>
                            <div class="req-info__row">
                                <span>Email</span><strong><?= esc($mockRequest['requestor']['email']) ?></strong>
                            </div>
                            <div class="req-info__row">
                                <span>Phone</span><strong><?= esc($mockRequest['requestor']['phone']) ?></strong>
                            </div>
                            <div class="req-info__row">
                                <span>Address</span><strong><?= esc($mockRequest['requestor']['address']) ?></strong>
                            </div>
                            <div class="req-info__row">
                                <span>Purpose</span><strong><?= esc($mockRequest['requestor']['purpose']) ?></strong>
                            </div>
                        </div>
                    </section>

                    <section class="req-card req-card--span2">
                        <h4 class="req-card__title">Property Information</h4>
                        <div class="req-grid req-grid--2">
                            <div class="req-info">
                                <div class="req-info__row">
                                    <span>Owner</span><strong><?= esc($mockRequest['property']['owner_name']) ?></strong>
                                </div>
                                <div class="req-info__row"><span>TD
                                        Nos.</span><strong><?= esc($mockRequest['property']['tax_declaration_nos']) ?></strong>
                                </div>
                                <div class="req-info__row"><span>Title
                                        No.</span><strong><?= esc($mockRequest['property']['title_number']) ?></strong>
                                </div>
                            </div>
                            <div class="req-info">
                                <div class="req-info__row">
                                    <span>Unit</span><strong><?= esc($mockRequest['property']['unit_no'] ?: '-') ?></strong>
                                </div>
                                <div class="req-info__row"><span>Lot /
                                        Block</span><strong><?= esc($mockRequest['property']['lot_no']) ?>/<?= esc($mockRequest['property']['block_no']) ?></strong>
                                </div>
                                <div class="req-info__row">
                                    <span>Street</span><strong><?= esc($mockRequest['property']['street']) ?></strong>
                                </div>
                                <div class="req-info__row">
                                    <span>Location</span><strong><?= esc($mockRequest['property']['location']) ?></strong>
                                </div>
                                <div class="req-info__row">
                                    <span>Barangay</span><strong><?= esc($mockRequest['property']['barangay']) ?></strong>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="req-card req-card--span2">
                        <h4 class="req-card__title">Requirements (per Sub Type)</h4>
                        <ul class="req-list">
                            <?php foreach ($mockRequest['requirements'] as $req): ?>
                                <li><?= esc($req) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </section>

                    <section class="req-card">
                        <h4 class="req-card__title">Assignment</h4>
                        <div class="req-info">
                            <div class="req-info__row">
                                <span>Assessor</span><strong><?= esc($mockRequest['assigned_to']['name']) ?></strong>
                            </div>
                            <div class="req-info__row">
                                <span>Department</span><strong><?= esc($mockRequest['assigned_to']['department']) ?></strong>
                            </div>
                            <div class="req-info__row">
                                <span>Position</span><strong><?= esc($mockRequest['assigned_to']['position']) ?></strong>
                            </div>
                        </div>
                    </section>
                </div>
            </div>

            <div class="req-tabpanel" data-req-panel="certification">
                <div class="req-empty">Mock: Certification request details will appear here.</div>
            </div>

            <div class="req-tabpanel" data-req-panel="no_property">
                <div class="req-empty">Mock: Certificate of No Property request details will appear here.</div>
            </div>
        </div>

        <div class="req-modal__footer">
            <div class="req-actions-left">
                <button type="button" class="btn btn--secondary" data-req-close>Close</button>
            </div>
            <div class="req-actions-right">
                <button type="button" class="btn btn--danger">Reject</button>
                <button type="button" class="btn btn--primary">Mark Processing</button>
                <button type="button" class="btn btn--success">Complete</button>
            </div>
        </div>
    </div>
</div>