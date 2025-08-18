<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Report - <?= $transaction['transaction_code'] ?? 'N/A' ?></title>
    <style>
        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 0;
            }
        }

        body {
            font-family: Arial, sans-serif;
            line-height: 1.4;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: white;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #2c5aa0;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #2c5aa0;
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }

        .header h2 {
            color: #666;
            margin: 5px 0 0 0;
            font-size: 18px;
            font-weight: normal;
        }

        .info-section {
            margin-bottom: 25px;
            background: #f8f9fa;
            padding: 15px;
            border-left: 4px solid #2c5aa0;
        }

        .info-section h3 {
            margin: 0 0 15px 0;
            color: #2c5aa0;
            font-size: 16px;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 5px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .info-item {
            margin-bottom: 8px;
        }

        .info-label {
            font-weight: bold;
            color: #555;
            display: inline-block;
            width: 120px;
        }

        .info-value {
            color: #333;
        }

        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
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

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .priority-normal {
            background: #e2e3e5;
            color: #383d41;
        }

        .priority-high {
            background: #f5c6cb;
            color: #721c24;
        }

        .priority-urgent {
            background: #f8d7da;
            color: #721c24;
        }

        .documents-section {
            margin-top: 20px;
        }

        .documents-list {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }

        .document-item {
            padding: 10px 15px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .document-item:last-child {
            border-bottom: none;
        }

        .document-info {
            flex: 1;
        }

        .document-name {
            font-weight: bold;
            margin-bottom: 2px;
        }

        .document-meta {
            font-size: 12px;
            color: #666;
        }

        .history-section {
            margin-top: 25px;
        }

        .history-item {
            padding: 10px 15px;
            border-left: 3px solid #dee2e6;
            margin-bottom: 10px;
            background: #f8f9fa;
        }

        .history-action {
            font-weight: bold;
            color: #2c5aa0;
        }

        .history-time {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            font-size: 12px;
            color: #666;
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #2c5aa0;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            z-index: 1000;
        }

        .print-button:hover {
            background: #1e3d6f;
        }

        @media (max-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <button class="print-button no-print" onclick="window.print()">🖨️ Print / Save as PDF</button>

    <div class="header">
        <h1>Real Property Assessment Office</h1>
        <h2>Transaction Report</h2>
    </div>

    <!-- Transaction Information -->
    <div class="info-section">
        <h3>📋 Transaction Information</h3>
        <div class="info-grid">
            <div>
                <div class="info-item">
                    <span class="info-label">Transaction ID:</span>
                    <span class="info-value"><?= $transaction['transaction_code'] ?? 'N/A' ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Type:</span>
                    <span class="info-value"><?= $transaction['transaction_type'] ?? 'N/A' ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Sub-Type:</span>
                    <span class="info-value"><?= $transaction['sub_transaction'] ?? 'N/A' ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status:</span>
                    <span class="status-badge status-<?= strtolower($transaction['status'] ?? 'pending') ?>">
                        <?= ucfirst($transaction['status'] ?? 'Pending') ?>
                    </span>
                </div>
            </div>
            <div>
                <div class="info-item">
                    <span class="info-label">Priority:</span>
                    <span class="status-badge priority-<?= strtolower($transaction['priority'] ?? 'normal') ?>">
                        <?= ucfirst($transaction['priority'] ?? 'Normal') ?>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Created:</span>
                    <span class="info-value"><?= date('F j, Y g:i A', strtotime($transaction['created_at'])) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Updated:</span>
                    <span class="info-value"><?= date('F j, Y g:i A', strtotime($transaction['updated_at'])) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Expected Completion:</span>
                    <span class="info-value"><?= $transaction['expected_completion'] ? date('F j, Y', strtotime($transaction['expected_completion'])) : 'TBD' ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Property Owner Information -->
    <div class="info-section">
        <h3>👤 Property Owner Information</h3>
        <div class="info-grid">
            <div>
                <div class="info-item">
                    <span class="info-label">Name:</span>
                    <span class="info-value"><?= $transaction['owner_name'] ?? 'N/A' ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Email:</span>
                    <span class="info-value"><?= $transaction['owner_email'] ?? 'N/A' ?></span>
                </div>
            </div>
            <div>
                <div class="info-item">
                    <span class="info-label">Phone:</span>
                    <span class="info-value"><?= $transaction['owner_phone'] ?? 'N/A' ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Address:</span>
                    <span class="info-value"><?= $transaction['owner_address'] ?? 'N/A' ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Property Information -->
    <?php if (!empty($transaction['property_id'])): ?>
        <div class="info-section">
            <h3>🏠 Property Information</h3>
            <div class="info-grid">
                <div>
                    <div class="info-item">
                        <span class="info-label">Tax Declaration:</span>
                        <span class="info-value"><?= $transaction['tax_declaration_no'] ?? 'N/A' ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Title Number:</span>
                        <span class="info-value"><?= $transaction['title_number'] ?? 'N/A' ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Property Type:</span>
                        <span class="info-value"><?= $transaction['property_type'] ?? 'N/A' ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Classification:</span>
                        <span class="info-value"><?= $transaction['property_classification'] ?? 'N/A' ?></span>
                    </div>
                </div>
                <div>
                    <div class="info-item">
                        <span class="info-label">Unit/Lot/Block:</span>
                        <span class="info-value">
                            <?= trim(($transaction['unit_no'] ?? '') . ' ' . ($transaction['lot_no'] ?? '') . ' ' . ($transaction['block_no'] ?? '')) ?: 'N/A' ?>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Street:</span>
                        <span class="info-value"><?= $transaction['street'] ?? 'N/A' ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Barangay:</span>
                        <span class="info-value"><?= $transaction['barangay'] ?? 'N/A' ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">City/Municipality:</span>
                        <span class="info-value"><?= $transaction['city_municipality'] ?? 'N/A' ?></span>
                    </div>
                </div>
            </div>
            <?php if (!empty($transaction['full_address'])): ?>
                <div class="info-item" style="margin-top: 10px;">
                    <span class="info-label">Full Address:</span>
                    <span class="info-value"><?= $transaction['full_address'] ?></span>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Requestor Information -->
    <div class="info-section">
        <h3>📝 Request Information</h3>
        <div class="info-grid">
            <div>
                <div class="info-item">
                    <span class="info-label">Requestor Name:</span>
                    <span class="info-value"><?= $transaction['requestor_name'] ?? 'N/A' ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Contact Number:</span>
                    <span class="info-value"><?= $transaction['contact_number'] ?? 'N/A' ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Email:</span>
                    <span class="info-value"><?= $transaction['email_address'] ?? 'N/A' ?></span>
                </div>
            </div>
            <div>
                <div class="info-item">
                    <span class="info-label">Address:</span>
                    <span class="info-value"><?= $transaction['requestor_address'] ?? 'N/A' ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Purpose:</span>
                    <span class="info-value"><?= $transaction['purpose'] ?? 'N/A' ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Relationship:</span>
                    <span class="info-value"><?= $transaction['relationship'] ?? 'N/A' ?></span>
                </div>
            </div>
        </div>
        <?php if (!empty($transaction['notes'])): ?>
            <div class="info-item" style="margin-top: 10px;">
                <span class="info-label">Notes:</span>
                <span class="info-value"><?= nl2br(htmlspecialchars($transaction['notes'])) ?></span>
            </div>
        <?php endif; ?>
    </div>

    <!-- Assigned Assessor -->
    <div class="info-section">
        <h3>👨‍💼 Assigned Assessor</h3>
        <div class="info-grid">
            <div>
                <div class="info-item">
                    <span class="info-label">Name:</span>
                    <span class="info-value"><?= $transaction['assessor_name'] ?? 'Not Assigned' ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Position:</span>
                    <span class="info-value"><?= $transaction['assessor_position'] ?? 'N/A' ?></span>
                </div>
            </div>
            <div>
                <div class="info-item">
                    <span class="info-label">Department:</span>
                    <span class="info-value"><?= $transaction['assessor_department'] ?? 'N/A' ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Documents -->
    <?php if (!empty($documents)): ?>
        <div class="info-section documents-section">
            <h3>📎 Submitted Documents</h3>
            <div class="documents-list">
                <?php foreach ($documents as $document): ?>
                    <div class="document-item">
                        <div class="document-info">
                            <div class="document-name"><?= htmlspecialchars($document['original_name']) ?></div>
                            <div class="document-meta">
                                <?= ucfirst($document['document_type']) ?> •
                                <?= $document['file_size'] ? number_format($document['file_size'] / 1024, 1) . ' KB' : 'Unknown size' ?> •
                                <?= date('M j, Y', strtotime($document['created_at'])) ?>
                                <?php if ($document['verification_status']): ?>
                                    • Status: <span class="status-badge status-<?= strtolower($document['verification_status']) ?>">
                                        <?= ucfirst($document['verification_status']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Transaction History -->
    <?php if (!empty($history)): ?>
        <div class="info-section history-section">
            <h3>📅 Transaction History</h3>
            <?php foreach ($history as $item): ?>
                <div class="history-item">
                    <div class="history-action"><?= htmlspecialchars($item['action']) ?></div>
                    <div><?= htmlspecialchars($item['description']) ?></div>
                    <div class="history-time">
                        <?= date('F j, Y g:i A', strtotime($item['created_at'])) ?>
                        by <?= $item['user_name'] ?? 'System' ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="footer">
        <p>This is a computer-generated report from the Real Property Assessment Office.</p>
        <p>Generated on <?= date('F j, Y g:i A') ?> by <?= $assessor['firstname'] ?? '' ?> <?= $assessor['lastname'] ?? '' ?></p>
        <p>Transaction ID: <?= $transaction['transaction_code'] ?? 'N/A' ?></p>
    </div>

    <script>
        // Auto-print dialog can be triggered if needed
        // window.onload = function() { window.print(); }

        // Close window after printing (if opened in new tab)
        window.addEventListener('afterprint', function() {
            // Optional: close window after printing
            // window.close();
        });
    </script>
</body>

</html>