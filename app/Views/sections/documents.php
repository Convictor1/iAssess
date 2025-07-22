<!-- Documents Section -->
<section id="documents" class="content-section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-folder-open"></i> Document Management</span>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-outline-info" onclick="showDocumentStats()" title="View Statistics">
                    <i class="fas fa-chart-bar"></i>
                </button>
                <button class="btn btn-sm btn-outline-secondary" onclick="toggleDocumentView()" title="Toggle View">
                    <i class="fas fa-th-large" id="viewToggleIcon"></i>
                </button>
                <button class="btn btn-sm btn-outline-warning" onclick="bulkDocumentActions()" title="Bulk Actions">
                    <i class="fas fa-tasks"></i>
                </button>
                <button class="btn btn-primary btn-sm" onclick="openModal('uploadDocumentModal')">
                    <i class="fas fa-cloud-upload-alt"></i> Upload Document
                </button>
            </div>
        </div>
        <div class="card-body">
            <!-- Document Statistics Summary -->
            <div class="document-stats-summary mb-4"
                style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 12px; padding: 1.5rem; border: 1px solid #dee2e6;">
                <div class="row text-center">
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-icon"
                                style="background: linear-gradient(135deg, #17a2b8, #138496); color: white; width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.5rem; font-size: 1.2rem;">
                                <i class="fas fa-files"></i>
                            </div>
                            <div class="stat-number"
                                style="font-size: 1.5rem; font-weight: bold; color: #333; margin-bottom: 0.25rem;">
                                <?= count($documents ?? []) ?>
                            </div>
                            <div class="stat-label"
                                style="font-size: 0.875rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px;">
                                Total</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-icon"
                                style="background: linear-gradient(135deg, #28a745, #20c997); color: white; width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.5rem; font-size: 1.2rem;">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="stat-number"
                                style="font-size: 1.5rem; font-weight: bold; color: #333; margin-bottom: 0.25rem;">
                                <?= count(array_filter($documents ?? [], function ($d) {
                                    return $d['verification_status'] === 'verified';
                                })) ?>
                            </div>
                            <div class="stat-label"
                                style="font-size: 0.875rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px;">
                                Verified</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-icon"
                                style="background: linear-gradient(135deg, #ffc107, #e0a800); color: white; width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.5rem; font-size: 1.2rem;">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="stat-number"
                                style="font-size: 1.5rem; font-weight: bold; color: #333; margin-bottom: 0.25rem;">
                                <?= count(array_filter($documents ?? [], function ($d) {
                                    return $d['verification_status'] === 'pending';
                                })) ?>
                            </div>
                            <div class="stat-label"
                                style="font-size: 0.875rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px;">
                                Pending</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-icon"
                                style="background: linear-gradient(135deg, #dc3545, #c82333); color: white; width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.5rem; font-size: 1.2rem;">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="stat-number"
                                style="font-size: 1.5rem; font-weight: bold; color: #333; margin-bottom: 0.25rem;">
                                <?= count(array_filter($documents ?? [], function ($d) {
                                    return in_array($d['verification_status'], ['rejected', 'expired']);
                                })) ?>
                            </div>
                            <div class="stat-label"
                                style="font-size: 0.875rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px;">
                                Issues</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enhanced Search and Filter Bar -->
            <div class="search-filter-container mb-4"
                style="background: #f8f9fa; border-radius: 12px; padding: 1.5rem; border: 1px solid #e9ecef;">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text" style="background: #e9ecef; border: 1px solid #ced4da;">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control" id="documentSearch"
                                placeholder="Search by name, type, or notes..." onkeyup="filterDocuments()"
                                style="border-left: none;">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select class="form-control" id="documentTypeFilter" onchange="filterDocuments()"
                            style="border-radius: 6px;">
                            <option value="">All Types</option>
                            <option value="tax_declaration">Tax Declaration</option>
                            <option value="title">Title</option>
                            <option value="survey_plan">Survey Plan</option>
                            <option value="id_document">ID Document</option>
                            <option value="authorization_letter">Authorization</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-control" id="statusFilter" onchange="filterDocuments()"
                            style="border-radius: 6px;">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="verified">Verified</option>
                            <option value="rejected">Rejected</option>
                            <option value="expired">Expired</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-control" id="sortBy" onchange="sortDocuments()" style="border-radius: 6px;">
                            <option value="newest">Newest First</option>
                            <option value="oldest">Oldest First</option>
                            <option value="name">Name A-Z</option>
                            <option value="type">Type</option>
                            <option value="size">File Size</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-outline-secondary w-100" onclick="clearDocumentFilters()"
                            style="border-radius: 6px;">
                            <i class="fas fa-eraser me-1"></i> Clear
                        </button>
                    </div>
                </div>
            </div>

            <!-- Documents Grid/List View -->
            <div id="documentsContainer" class="documents-grid">
                <?php if (!empty($documents)): ?>
                    <?php foreach ($documents as $doc): ?>
                        <div class="document-item modern-document-card" data-type="<?= esc($doc['document_type']) ?>"
                            data-status="<?= esc($doc['verification_status']) ?>"
                            data-created="<?= strtotime($doc['created_at']) ?>" data-size="<?= $doc['file_size'] ?>"
                            data-name="<?= esc($doc['document_name']) ?>"
                            style="background: white; border-radius: 16px; border: 1px solid #e9ecef; box-shadow: 0 2px 8px rgba(0,0,0,0.1); overflow: hidden; transition: all 0.3s ease; margin-bottom: 1.5rem; position: relative;">

                            <!-- Document Header with improved design -->
                            <div class="document-header"
                                style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 1.25rem; border-bottom: 1px solid #dee2e6; position: relative;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="document-icon-container"
                                        style="background: white; border-radius: 12px; padding: 1rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                        <?php
                                        $iconClass = 'fa-file';
                                        $iconColor = '#6c757d';
                                        switch ($doc['file_type']) {
                                            case 'application/pdf':
                                                $iconClass = 'fa-file-pdf';
                                                $iconColor = '#dc3545';
                                                break;
                                            case 'image/jpeg':
                                            case 'image/png':
                                                $iconClass = 'fa-file-image';
                                                $iconColor = '#17a2b8';
                                                break;
                                            case 'application/msword':
                                            case 'application/vnd.openxmlformats-officedocument.wordprocessingml.document':
                                                $iconClass = 'fa-file-word';
                                                $iconColor = '#007bff';
                                                break;
                                            case 'application/vnd.ms-excel':
                                            case 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet':
                                                $iconClass = 'fa-file-excel';
                                                $iconColor = '#28a745';
                                                break;
                                        }
                                        ?>
                                        <i class="fas <?= $iconClass ?> fa-2x" style="color: <?= $iconColor ?>;"></i>
                                    </div>

                                    <div class="verification-badge-modern">
                                        <?php
                                        $statusIcon = 'fa-clock';
                                        $statusColor = '#ffc107';
                                        $statusBg = '#fff3cd';
                                        $statusText = 'Pending';
                                        switch ($doc['verification_status']) {
                                            case 'verified':
                                                $statusIcon = 'fa-check-circle';
                                                $statusColor = '#28a745';
                                                $statusBg = '#d4edda';
                                                $statusText = 'Verified';
                                                break;
                                            case 'rejected':
                                                $statusIcon = 'fa-times-circle';
                                                $statusColor = '#dc3545';
                                                $statusBg = '#f8d7da';
                                                $statusText = 'Rejected';
                                                break;
                                            case 'expired':
                                                $statusIcon = 'fa-exclamation-circle';
                                                $statusColor = '#6c757d';
                                                $statusBg = '#e2e3e5';
                                                $statusText = 'Expired';
                                                break;
                                        }
                                        ?>
                                        <div class="status-badge"
                                            style="background: <?= $statusBg ?>; color: <?= $statusColor ?>; padding: 0.5rem 1rem; border-radius: 20px; display: flex; align-items: center; gap: 0.5rem; font-weight: 600; font-size: 0.875rem;">
                                            <i class="fas <?= $statusIcon ?>"></i>
                                            <span><?= $statusText ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Document Info Section -->
                            <div class="document-info" style="padding: 1.5rem;">
                                <h6 class="document-name"
                                    style="font-size: 1.1rem; font-weight: 600; color: #333; margin-bottom: 0.75rem; line-height: 1.4;"
                                    title="<?= esc($doc['original_filename']) ?>">
                                    <?= esc($doc['document_name']) ?>
                                </h6>

                                <div class="document-type-modern" style="margin-bottom: 1rem;">
                                    <span class="type-badge"
                                        style="background: linear-gradient(135deg, #007bff, #0056b3); color: white; padding: 0.375rem 0.75rem; border-radius: 8px; font-size: 0.875rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px;">
                                        <?= ucwords(str_replace('_', ' ', $doc['document_type'])) ?>
                                    </span>
                                </div>

                                <div class="document-meta-modern"
                                    style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                                    <div class="meta-item"
                                        style="display: flex; align-items: center; gap: 0.5rem; color: #6c757d; font-size: 0.875rem;">
                                        <div
                                            style="background: #f8f9fa; border-radius: 6px; padding: 0.375rem; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-hdd" style="color: #007bff;"></i>
                                        </div>
                                        <span><?= formatBytes($doc['file_size']) ?></span>
                                    </div>
                                    <div class="meta-item"
                                        style="display: flex; align-items: center; gap: 0.5rem; color: #6c757d; font-size: 0.875rem;">
                                        <div
                                            style="background: #f8f9fa; border-radius: 6px; padding: 0.375rem; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-calendar-alt" style="color: #28a745;"></i>
                                        </div>
                                        <span><?= formatDate($doc['created_at']) ?></span>
                                    </div>
                                </div>

                                <?php if (!empty($doc['notes'])): ?>
                                    <div class="document-notes-modern"
                                        style="background: #f8f9fa; border-left: 4px solid #007bff; padding: 0.75rem; border-radius: 0 8px 8px 0; margin-bottom: 1rem;">
                                        <div style="display: flex; align-items: flex-start; gap: 0.5rem;">
                                            <i class="fas fa-sticky-note" style="color: #007bff; margin-top: 0.125rem;"></i>
                                            <small style="color: #495057; line-height: 1.4;"><?= esc($doc['notes']) ?></small>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- Enhanced Action Buttons -->
                                <div class="document-actions-modern" style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                                    <button class="btn btn-sm" onclick="viewDocument(<?= $doc['id'] ?>)"
                                        title="View Document Details"
                                        style="background: linear-gradient(135deg, #17a2b8, #138496); color: white; border: none; border-radius: 8px; padding: 0.5rem 1rem; display: flex; align-items: center; gap: 0.375rem; font-weight: 500; transition: all 0.3s ease;">
                                        <i class="fas fa-eye"></i>
                                        <span>View</span>
                                    </button>
                                    <button class="btn btn-sm" onclick="downloadDocument(<?= $doc['id'] ?>)"
                                        title="Download Document"
                                        style="background: linear-gradient(135deg, #6c757d, #545b62); color: white; border: none; border-radius: 8px; padding: 0.5rem 1rem; display: flex; align-items: center; gap: 0.375rem; font-weight: 500; transition: all 0.3s ease;">
                                        <i class="fas fa-download"></i>
                                        <span>Download</span>
                                    </button>
                                    <?php if ($doc['verification_status'] === 'pending'): ?>
                                        <button class="btn btn-sm" onclick="editDocument(<?= $doc['id'] ?>)"
                                            title="Edit Document Details"
                                            style="background: linear-gradient(135deg, #ffc107, #e0a800); color: #212529; border: none; border-radius: 8px; padding: 0.5rem 1rem; display: flex; align-items: center; gap: 0.375rem; font-weight: 500; transition: all 0.3s ease;">
                                            <i class="fas fa-edit"></i>
                                            <span>Edit</span>
                                        </button>
                                    <?php endif; ?>
                                    <?php if (in_array($doc['verification_status'], ['rejected', 'expired'])): ?>
                                        <button class="btn btn-sm" onclick="resubmitDocument(<?= $doc['id'] ?>)"
                                            title="Resubmit Document"
                                            style="background: linear-gradient(135deg, #28a745, #20c997); color: white; border: none; border-radius: 8px; padding: 0.5rem 1rem; display: flex; align-items: center; gap: 0.375rem; font-weight: 500; transition: all 0.3s ease;">
                                            <i class="fas fa-redo"></i>
                                            <span>Resubmit</span>
                                        </button>
                                    <?php endif; ?>
                                    <button class="btn btn-sm" onclick="deleteDocument(<?= $doc['id'] ?>)"
                                        title="Delete Document"
                                        style="background: linear-gradient(135deg, #dc3545, #c82333); color: white; border: none; border-radius: 8px; padding: 0.5rem 1rem; display: flex; align-items: center; gap: 0.375rem; font-weight: 500; transition: all 0.3s ease;">
                                        <i class="fas fa-trash"></i>
                                        <span>Delete</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Hover Effect Enhancement -->
                            <div class="hover-overlay"
                                style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgba(0,123,255,0.1), rgba(40,167,69,0.1)); opacity: 0; transition: opacity 0.3s ease; pointer-events: none; border-radius: 16px;">
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state-modern"
                        style="text-align: center; padding: 4rem 2rem; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 16px; border: 2px dashed #ced4da;">
                        <div class="empty-icon"
                            style="background: linear-gradient(135deg, #007bff, #0056b3); color: white; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; box-shadow: 0 4px 12px rgba(0,123,255,0.3);">
                            <i class="fas fa-cloud-upload-alt fa-2x"></i>
                        </div>
                        <h5 style="color: #333; font-weight: 600; margin-bottom: 1rem;">No Documents
                            Yet</h5>
                        <p class="text-muted"
                            style="margin-bottom: 2rem; max-width: 400px; margin-left: auto; margin-right: auto; line-height: 1.6;">
                            Start by uploading your property-related documents for verification.
                            Organize all
                            your important files in one secure place.</p>
                        <button class="btn btn-primary btn-lg" onclick="openModal('uploadDocumentModal')"
                            style="background: linear-gradient(135deg, #007bff, #0056b3); border: none; border-radius: 12px; padding: 1rem 2rem; font-weight: 600; box-shadow: 0 4px 12px rgba(0,123,255,0.3); transition: all 0.3s ease;">
                            <i class="fas fa-cloud-upload-alt me-2"></i> Upload Your First Document
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>