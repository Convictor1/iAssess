<?php
// Request Detail modal - renders real data using PHP and dynamic HTML
?>

<div id="requestDetailModal" class="req-modal" aria-hidden="true">
    <div class="req-modal__dialog">
        <div class="req-modal__header">
            <div class="req-modal__title">
                <span class="req-modal__code" id="modalTransactionCode">Loading...</span>
                <span class="req-modal__badges">
                    <span class="badge badge--type" id="modalType">Loading...</span>
                    <span class="badge badge--status" id="modalStatus">Loading...</span>
                    <span class="badge badge--priority" id="modalPriority">Loading...</span>
                </span>
            </div>
            <button type="button" class="req-modal__close" data-req-close title="Close">×</button>
        </div>

        <div class="req-modal__tabs">
            <button type="button" class="req-tab req-tab--active" data-req-tab="assessment">Assessment</button>
            <button type="button" class="req-tab" data-req-tab="requirements">Requirements</button>
        </div>

        <div class="req-modal__body">
            <div class="req-tabpanel req-tabpanel--active" data-req-panel="assessment">
                <div id="assessmentContent">
                    <div class="req-empty">Loading transaction details...</div>
                </div>
            </div>

            <div class="req-tabpanel" data-req-panel="requirements">
                <div id="requirementsContent">
                    <div class="req-empty">Loading requirements...</div>
                </div>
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

<!-- Template for rendering transaction details -->
<script type="text/template" id="transactionDetailTemplate">
    <div class="req-grid">
        <section class="req-card">
            <h4 class="req-card__title">Transaction</h4>
            <div class="req-info">
                <div class="req-info__row">
                    <span>Type</span><strong>{{transaction_type}}</strong>
                </div>
                <div class="req-info__row">
                    <span>Sub Type</span><strong>{{sub_transaction}}</strong>
                </div>
                <div class="req-info__row">
                    <span>Created</span><strong>{{created_at_formatted}}</strong>
                </div>
            </div>
        </section>

        <section class="req-card">
            <h4 class="req-card__title">Requestor</h4>
            <div class="req-info">
                <div class="req-info__row">
                    <span>Name</span><strong>{{requestor_name}}</strong>
                </div>
                <div class="req-info__row">
                    <span>Email</span><strong>{{owner_email}}</strong>
                </div>
                <div class="req-info__row">
                    <span>Phone</span><strong>{{owner_phone}}</strong>
                </div>
                <div class="req-info__row">
                    <span>Address</span><strong>{{requestor_address}}</strong>
                </div>
                <div class="req-info__row">
                    <span>Purpose</span><strong>{{purpose}}</strong>
                </div>
            </div>
        </section>

        <section class="req-card">
            <h4 class="req-card__title">Assignment</h4>
            <div class="req-info">
                <div class="req-info__row">
                    <span>Assessor</span><strong>{{assessor_name}}</strong>
                </div>
                <div class="req-info__row">
                    <span>Department</span><strong>Assessor Office</strong>
                </div>
                <div class="req-info__row">
                    <span>Position</span><strong>Assessment Officer</strong>
                </div>
            </div>
        </section>

        <section class="req-card req-card--span2">
            <table class="req-table req-table--horizontal">
                <thead>
                    <tr>
                        <th>OWNER</th>
                        <th>TD NOS</th>
                        <th>TITLE NO</th>
                        <th>UNIT</th>
                        <th>LOT</th>
                        <th>BLOCK</th>
                        <th>STREET</th>
                        <th>LOCATION</th>
                        <th>BARANGAY</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{owner_name}}</td>
                        <td>{{tax_declaration_nos}}</td>
                        <td>{{title_number}}</td>
                        <td>{{unit_no}}</td>
                        <td>{{lot_no}}</td>
                        <td>{{block_no}}</td>
                        <td>{{street}}</td>
                        <td>{{location}}</td>
                        <td>{{barangay}}</td>
                    </tr>
                </tbody>
            </table>
        </section>
    </div>
</script>