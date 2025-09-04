<section id="notifications-section" class="content-section">
                <div class="section-header">
                    <div class="section-actions">
                        <button class="btn btn-primary" onclick="markAllAsRead()">
                            <i class="fas fa-check-double me-2"></i>Mark All Read
                        </button>
                        <div class="search-box">
                            <input type="text" placeholder="Search notifications..." class="form-control">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>
                </div>
                <ul class="list-group">
                    <?php if (!empty($notifications)): ?>
                        <?php foreach ($notifications as $notif): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <?= esc($notif['message'] ?? '-') ?>
                                <span class="badge bg-primary rounded-pill">
                                    <?= esc($notif['created_at'] ?? '') ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item text-center">No notifications.</li>
                    <?php endif; ?>
                </ul>
            </section>