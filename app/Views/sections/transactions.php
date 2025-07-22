<!-- Transactions Section -->
<section id="transactions" class="content-section">
    <div class="transactions-container">
        <div class="transactions-header">
            <div class="header-content">
                <div class="header-title">
                    <div class="title-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="title-text">
                        <h2>Transactions</h2>
                        <p class="subtitle">Manage your property assessment requests and applications</p>
                    </div>
                </div>
                <button class="btn-primary-modern" onclick="openModal('newTransactionModal')">
                    <i class="fas fa-plus"></i>
                    <span>New Transaction</span>
                </button>
            </div>
        </div>

        <!-- Transaction Controls -->
        <div class="transactions-controls">
            <div class="filter-tabs">
                <button class="filter-tab active" onclick="filterTransactions(null)" data-filter="all">
                    <i class="fas fa-list"></i>
                    <span>All Transactions</span>
                </button>
                <button class="filter-tab" onclick="filterTransactions('pending')" data-filter="pending">
                    <i class="fas fa-clock"></i>
                    <span>Pending</span>
                </button>
                <button class="filter-tab" onclick="filterTransactions('processing')" data-filter="processing">
                    <i class="fas fa-spinner"></i>
                    <span>Processing</span>
                </button>
                <button class="filter-tab" onclick="filterTransactions('completed')" data-filter="completed">
                    <i class="fas fa-check-circle"></i>
                    <span>Completed</span>
                </button>
            </div>

            <div class="controls-right">
                <!-- View Toggle -->
                <div class="view-toggle">
                    <button class="view-btn active" onclick="toggleTransactionView('list')" data-view="list">
                        <i class="fas fa-list"></i>
                    </button>
                    <button class="view-btn" onclick="toggleTransactionView('grid')" data-view="grid">
                        <i class="fas fa-th-large"></i>
                    </button>
                </div>

                <!-- Search -->
                <div class="search-container">
                    <div class="search-input-wrapper">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" class="search-input" id="transactionSearch"
                            placeholder="Search transactions..." onkeyup="filterTransactions()">
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaction Stats -->
        <div class="transaction-stats">
            <div class="stat-card stat-pending">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">
                        <?php
                        $pendingCount = 0;
                        if (!empty($transactions)) {
                            foreach ($transactions as $t) {
                                if (strtolower($t['status']) === 'pending')
                                    $pendingCount++;
                            }
                        }
                        echo $pendingCount;
                        ?>
                    </div>
                    <div class="stat-label">Pending</div>
                </div>
            </div>

            <div class="stat-card stat-processing">
                <div class="stat-icon">
                    <i class="fas fa-spinner"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">
                        <?php
                        $processingCount = 0;
                        if (!empty($transactions)) {
                            foreach ($transactions as $t) {
                                if (strtolower($t['status']) === 'processing')
                                    $processingCount++;
                            }
                        }
                        echo $processingCount;
                        ?>
                    </div>
                    <div class="stat-label">Processing</div>
                </div>
            </div>

            <div class="stat-card stat-completed">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">
                        <?php
                        $completedCount = 0;
                        if (!empty($transactions)) {
                            foreach ($transactions as $t) {
                                if (strtolower($t['status']) === 'completed')
                                    $completedCount++;
                            }
                        }
                        echo $completedCount;
                        ?>
                    </div>
                    <div class="stat-label">Completed</div>
                </div>
            </div>

            <div class="stat-card stat-total">
                <div class="stat-icon">
                    <i class="fas fa-list"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">
                        <?= !empty($transactions) ? count($transactions) : 0 ?>
                    </div>
                    <div class="stat-label">Total</div>
                </div>
            </div>
        </div>

        <!-- Transactions List -->
        <div class="transactions-list" id="transactionsTable">
            <?php if (!empty($transactions)): ?>
                <?php foreach ($transactions as $transaction): ?>
                    <?php
                    $status = strtolower($transaction['status'] ?? 'pending');
                    $priority = strtolower($transaction['priority'] ?? 'normal');
                    $statusConfig = [
                        'pending' => ['class' => 'status-pending', 'icon' => 'clock', 'text' => 'Pending'],
                        'processing' => ['class' => 'status-processing', 'icon' => 'spinner', 'text' => 'Processing'],
                        'completed' => ['class' => 'status-completed', 'icon' => 'check-circle', 'text' => 'Completed'],
                        'cancelled' => ['class' => 'status-cancelled', 'icon' => 'times-circle', 'text' => 'Cancelled'],
                        'rejected' => ['class' => 'status-rejected', 'icon' => 'exclamation-triangle', 'text' => 'Rejected']
                    ];
                    $priorityConfig = [
                        'normal' => ['class' => 'priority-normal', 'icon' => 'minus', 'text' => 'Normal'],
                        'high' => ['class' => 'priority-high', 'icon' => 'arrow-up', 'text' => 'High'],
                        'urgent' => ['class' => 'priority-urgent', 'icon' => 'exclamation', 'text' => 'Urgent']
                    ];
                    $config = $statusConfig[$status] ?? $statusConfig['pending'];
                    $prioConfig = $priorityConfig[$priority] ?? $priorityConfig['normal'];
                    ?>
                    <div class="transaction-card" data-status="<?= $status ?>" data-priority="<?= $priority ?>">
                        <div class="transaction-content">
                            <div class="transaction-header">
                                <div class="transaction-main">
                                    <div class="transaction-code-row">
                                        <h5 class="transaction-code">#<?= esc($transaction['transaction_code']) ?></h5>
                                        <div class="transaction-badges">
                                            <span class="status-badge <?= $config['class'] ?>">
                                                <i class="fas fa-<?= $config['icon'] ?>"></i>
                                                <?= $config['text'] ?>
                                            </span>
                                            <span class="priority-badge <?= $prioConfig['class'] ?>">
                                                <i class="fas fa-<?= $prioConfig['icon'] ?>"></i>
                                                <?= $prioConfig['text'] ?>
                                            </span>
                                        </div>
                                    </div>
                                    <p class="transaction-type"><?= ucfirst(esc($transaction['transaction_type'])) ?>
                                        <?php if (!empty($transaction['sub_type'])): ?>
                                            <span class="sub-type">-
                                                <?= ucfirst(str_replace('_', ' ', esc($transaction['sub_type']))) ?></span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                            </div>

                            <div class="transaction-details">
                                <div class="detail-item">
                                    <i class="fas fa-home detail-icon"></i>
                                    <div class="detail-content">
                                        <span class="detail-label">Property</span>
                                        <span
                                            class="detail-value"><?= esc($transaction['tax_declaration_no'] ?? 'N/A') ?></span>
                                    </div>
                                </div>

                                <div class="detail-item">
                                    <i class="fas fa-user detail-icon"></i>
                                    <div class="detail-content">
                                        <span class="detail-label">Requestor</span>
                                        <span class="detail-value"><?= esc($transaction['requestor_name'] ?? 'N/A') ?></span>
                                    </div>
                                </div>

                                <div class="detail-item">
                                    <i class="fas fa-calendar-alt detail-icon"></i>
                                    <div class="detail-content">
                                        <span class="detail-label">Created</span>
                                        <span
                                            class="detail-value"><?= date('M d, Y', strtotime($transaction['created_at'])) ?></span>
                                    </div>
                                </div>

                                <?php if (!empty($transaction['purpose'])): ?>
                                    <div class="detail-item detail-purpose">
                                        <i class="fas fa-align-left detail-icon"></i>
                                        <div class="detail-content">
                                            <span class="detail-label">Purpose</span>
                                            <span
                                                class="detail-value"><?= esc(substr($transaction['purpose'], 0, 100)) ?><?= strlen($transaction['purpose']) > 100 ? '...' : '' ?></span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="transaction-actions">
                            <button class="action-btn view-btn" title="View Details"
                                onclick="viewTransaction('<?= $transaction['id'] ?>')">
                                <i class="fas fa-eye"></i>
                                <span>View</span>
                            </button>
                            <?php if ($status === 'pending' || $status === 'processing'): ?>
                                <button class="action-btn edit-btn" title="Edit Transaction"
                                    onclick="editTransaction('<?= $transaction['id'] ?>')">
                                    <i class="fas fa-edit"></i>
                                    <span>Edit</span>
                                </button>
                                <button class="action-btn cancel-btn" title="Cancel Transaction"
                                    onclick="cancelTransaction('<?= $transaction['id'] ?>')">
                                    <i class="fas fa-ban"></i>
                                    <span>Cancel</span>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-transactions">
                    <div class="empty-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h4>No Transactions Found</h4>
                    <p>You haven't submitted any transaction requests yet. Get started by creating your first transaction.
                    </p>
                    <button class="btn-primary-modern" onclick="openModal('newTransactionModal')">
                        <i class="fas fa-plus"></i>
                        <span>Create Your First Transaction</span>
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>