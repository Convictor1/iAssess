<!-- Documents Section -->
<section id="documents" class="content-section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center bg-transparent">
            <span class="text-dark fw-semibold"><i class="fas fa-folder-open"></i> Document Management</span>
            <div class="d-flex gap-2">
                <button class="btn btn-primary btn-sm" onclick="openModal('uploadDocumentModal')">
                    <i class="fas fa-cloud-upload-alt"></i> Upload Document
                </button>
            </div>
        </div>
        <div class="card-body">

            <h5 class="mb-3">Documents</h5>
            <!-- Toolbar like SharePoint -->
            <div class="d-flex align-items-center gap-2 flex-wrap mb-3">
                <button class="btn btn-sm btn-outline-primary" onclick="openModal('uploadDocumentModal')"><i
                        class="fas fa-upload"></i> Upload</button>
                <div class="btn-group">
                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="fas fa-download"></i> Download Forms
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="<?= base_url('download/sworn_statement') ?>" target="_blank">
                                Sworn Statement
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="<?= base_url('download/untagging_form') ?>" target="_blank">
                                Untagging of Idle Land
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Hidden bulk action buttons (appear when items are selected) -->
                <div id="bulkActionsBar" class="ms-2 d-none">
                    <div class="btn-group">
                        <button class="btn btn-sm btn-danger" onclick="bulkDeleteSelected()"><i
                                class="fas fa-trash"></i> Delete</button>
                        <button class="btn btn-sm btn-outline-primary" onclick="bulkDownloadSelected()"><i
                                class="fas fa-download"></i> Download</button>
                    </div>
                    <span class="ms-2 small text-muted" id="bulkCount"></span>
                </div>
                <div class="ms-auto">
                    <div class="input-group input-group-sm" style="width: 260px;">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" id="docSearchInput" class="form-control" placeholder="Find a file"
                            oninput="applyDocSearch()">
                    </div>
                </div>
            </div>

            <!-- Documents List -->
            <div class="table-responsive">
                <table class="table align-middle" id="docListTable">
                    <thead class="table-light">
                        <tr>
                            <th style="width:32px;"><input type="checkbox" onclick="toggleAllDocRows(this)"></th>
                            <th>Name</th>
                            <th>Document type</th>
                            <th>Owner</th>
                            <th>Audience</th>
                            <th>Modified by</th>
                            <th>Last modified</th>
                            <th style="width: 1%;"></th>
                        </tr>
                    </thead>
                    <tbody id="docTableBody">
                        <!-- Virtual folders from localStorage -->
                    </tbody>
                </table>
            </div>

            <script>
                // Virtual folders (client-side only)
                const VF_KEY = 'ia_vfolders';

                function getVFolders() {
                    try {
                        return JSON.parse(localStorage.getItem(VF_KEY)) || [];
                    } catch {
                        return [];
                    }
                }

                function setVFolders(v) {
                    localStorage.setItem(VF_KEY, JSON.stringify(v));
                }

                function createFolderPrompt() {
                    const name = prompt('Folder name');
                    if (!name) return;
                    const folders = getVFolders();
                    if (folders.some(f => f.name.toLowerCase() === name.toLowerCase())) {
                        notify('Folder already exists');
                        return;
                    }
                    folders.push({
                        name,
                        modified_at: new Date().toISOString()
                    });
                    setVFolders(folders);
                    renderDocTable();
                }

                function renameFolder(oldName, newName) {
                    const folders = getVFolders();
                    const f = folders.find(x => x.name === oldName);
                    if (!f) return;
                    f.name = newName;
                    f.modified_at = new Date().toISOString();
                    setVFolders(folders);
                }

                function deleteFolder(name) {
                    setVFolders(getVFolders().filter(x => x.name !== name));
                    renderDocTable();
                }


                // Search / selection
                function applyDocSearch() {
                    const q = (document.getElementById('docSearchInput')?.value || '').toLowerCase().trim();
                    document.querySelectorAll('#docTableBody tr').forEach(tr => {
                        const name = (tr.querySelector('[data-editable="name"]').textContent || '').toLowerCase();
                        tr.style.display = (!q || name.includes(q)) ? '' : 'none';
                    });
                }

                function toggleAllDocRows(master) {
                    document.querySelectorAll('#docTableBody input[type="checkbox"]').forEach(cb => {
                        cb.checked = master.checked;
                    });
                    selectionChanged();
                }

                function notify(msg, type = 'info') {
                    try {
                        if (window.showAdvancedNotification) {
                            showAdvancedNotification('Notification', msg, type, 4000);
                        } else if (window.showNotification) {
                            showNotification(msg, type);
                        } else {
                            showAdvancedNotification('Notification', msg, type, 4000);
                        }
                    } catch {
                        showAdvancedNotification('Notification', msg, type, 4000);
                    }
                }


                // Bulk actions - Refactored for better UX and maintainability
                function getSelectedIds() {
                    return Array.from(document.querySelectorAll('#docTableBody tr[data-kind="file"] input[type="checkbox"]:checked'))
                        .map(cb => cb.closest('tr').dataset.id)
                        .filter(id => id && id.trim() !== '');
                }

                function getSelectedDocuments() {
                    const selectedIds = getSelectedIds();
                    return (window.__documentsData || []).filter(doc => selectedIds.includes(String(doc.id)));
                }

                function selectionChanged() {
                    const ids = getSelectedIds();
                    const bar = document.getElementById('bulkActionsBar');
                    const count = document.getElementById('bulkCount');
                    if (!bar || !count) return;

                    if (ids.length > 0) {
                        bar.classList.remove('d-none');
                        count.textContent = `${ids.length} selected`;

                        // Enable/disable bulk actions based on selection
                        const downloadBtn = bar.querySelector('[onclick*="bulkDownloadSelected"]');
                        const deleteBtn = bar.querySelector('[onclick*="bulkDeleteSelected"]');
                        if (downloadBtn) downloadBtn.disabled = false;
                        if (deleteBtn) deleteBtn.disabled = false;
                    } else {
                        bar.classList.add('d-none');
                        count.textContent = '';
                    }
                }

                // Enhanced bulk delete with better confirmation and error handling
                async function bulkDeleteSelected() {
                    const selectedDocs = getSelectedDocuments();
                    if (!selectedDocs.length) {
                        notify('No documents selected for deletion', 'warning');
                        return;
                    }

                    // Enhanced confirmation dialog
                    const docNames = selectedDocs.slice(0, 3).map(doc => doc.document_name || doc.original_filename || 'Unnamed').join(', ');
                    const extraCount = selectedDocs.length > 3 ? ` and ${selectedDocs.length - 3} more` : '';
                    const confirmMessage = `Are you sure you want to delete ${selectedDocs.length} document(s)?\n\n${docNames}${extraCount}\n\nThis action cannot be undone.`;

                    if (!confirm(confirmMessage)) return;

                    // Show loading state
                    setBulkActionLoading(true, 'Deleting documents...');

                    try {
                        const results = await Promise.allSettled(
                            selectedDocs.map(doc => deleteDocumentById(doc.id))
                        );

                        const successful = results.filter(r => r.status === 'fulfilled' && r.value).length;
                        const failed = results.length - successful;

                        if (successful > 0) {
                            // Remove successful deletions from local data
                            const successfulIds = selectedDocs.slice(0, successful).map(doc => String(doc.id));
                            window.__documentsData = (window.__documentsData || []).filter(d =>
                                !successfulIds.includes(String(d.id))
                            );
                            renderDocTable();
                            selectionChanged();
                        }

                        // Show results
                        if (failed === 0) {
                            notify(`Successfully deleted ${successful} document(s)`, 'success');
                        } else if (successful === 0) {
                            notify(`Failed to delete ${failed} document(s)`, 'error');
                        } else {
                            notify(`Deleted ${successful} document(s), ${failed} failed`, 'warning');
                        }

                    } catch (error) {
                        showAdvancedNotification('Bulk Delete Error', 'An error occurred during bulk deletion. Please try again.', 'error', 5000);
                        notify('An error occurred during bulk deletion', 'error');
                    } finally {
                        setBulkActionLoading(false);
                    }
                }

                // Enhanced bulk download with better error handling and progress
                async function bulkDownloadSelected() {
                    const selectedIds = getSelectedIds();
                    if (!selectedIds.length) {
                        notify('No documents selected for download', 'warning');
                        return;
                    }

                    // Show loading state
                    setBulkActionLoading(true, `Preparing ${selectedIds.length} document(s) for download...`);

                    try {
                        const downloadData = await prepareBulkDownload(selectedIds);
                        await executeBulkDownload(downloadData);

                        // Show appropriate success message
                        if (selectedIds.length === 1) {
                            notify(`Successfully downloaded document`, 'success');
                        } else {
                            notify(`Successfully downloaded ${selectedIds.length} document(s)`, 'success');
                        }
                    } catch (error) {
                        showAdvancedNotification('Bulk Download Error', 'An error occurred during bulk download. Please try again.', 'error', 5000);
                        handleBulkDownloadError(error);
                    } finally {
                        setBulkActionLoading(false);
                    }
                }

                // Helper function to set loading state for bulk actions
                function setBulkActionLoading(isLoading, message = '') {
                    const bar = document.getElementById('bulkActionsBar');
                    const buttons = bar?.querySelectorAll('button') || [];

                    buttons.forEach(btn => {
                        btn.disabled = isLoading;
                        if (isLoading) {
                            btn.dataset.originalText = btn.innerHTML;
                            if (btn.onclick?.toString().includes('Download')) {
                                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Downloading...';
                            } else if (btn.onclick?.toString().includes('Delete')) {
                                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
                            }
                        } else {
                            btn.innerHTML = btn.dataset.originalText || btn.innerHTML;
                        }
                    });

                    if (message && isLoading) {
                        notify(message, 'info');
                    }
                }

                // Helper function to delete a single document
                async function deleteDocumentById(id) {
                    try {
                        // Use global delete function if available
                        if (typeof window.deleteDocument === 'function') {
                            return await window.deleteDocument(id);
                        }

                        const response = await fetch(`<?= base_url('owner/documents/delete/') ?>${id}`, {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            },
                            credentials: 'include'
                        });

                        if (response.status === 401) {
                            throw new Error('Authentication required');
                        }

                        return response.ok;
                    } catch (error) {
                        showAdvancedNotification('Delete Error', `Failed to delete document. Please try again.`, 'error', 5000);
                        return false;
                    }
                }

                // Helper function to prepare bulk download request
                async function prepareBulkDownload(ids) {
                    const formData = new FormData();
                    ids.forEach(id => formData.append('ids[]', id));
                    formData.append('ids', ids.join(','));

                    const headers = {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    };

                    try {
                        headers['X-CSRF-TOKEN'] = '<?= csrf_hash() ?>';
                    } catch (e) {
                        showAdvancedNotification('Authentication Warning', 'CSRF token not available. Please refresh the page.', 'warning', 5000);
                    }

                    const queryString = `?ids=${encodeURIComponent(ids.join(','))}`;
                    const url = `<?= base_url('owner/documents/bulk-download') ?>${queryString}`;

                    return {
                        formData,
                        headers,
                        url
                    };
                }

                // Helper function to execute bulk download
                async function executeBulkDownload({
                    formData,
                    headers,
                    url
                }) {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers,
                        body: formData,
                        credentials: 'include'
                    });

                    if (response.status === 401) {
                        // Handle authentication error
                        try {
                            const data = await response.json();
                            window.location.href = data.redirect || '<?= base_url('auth/login') ?>';
                        } catch {
                            window.location.href = '<?= base_url('auth/login') ?>';
                        }
                        throw new Error('Authentication required - redirecting to login');
                    }

                    if (!response.ok) {
                        let errorMessage = 'Download failed';
                        try {
                            const errorData = await response.json();
                            errorMessage = errorData.message || errorData.error || errorMessage;
                        } catch {
                            // If we can't parse JSON, use status text
                            errorMessage = response.statusText || errorMessage;
                        }
                        throw new Error(errorMessage);
                    }

                    // Check content type to determine if it's a ZIP or single file
                    const contentType = response.headers.get('content-type') || '';
                    const contentDisposition = response.headers.get('content-disposition') || '';

                    // Extract filename from Content-Disposition header
                    let filename = 'download';
                    const filenameMatch = contentDisposition.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/);
                    if (filenameMatch && filenameMatch[1]) {
                        filename = filenameMatch[1].replace(/['"]/g, '');
                    } else {
                        // Fallback filename based on content type
                        if (contentType.includes('application/zip')) {
                            const timestamp = new Date().toISOString().replace(/[:.]/g, '-');
                            filename = `documents_${timestamp}.zip`;
                        } else if (contentType.includes('application/pdf')) {
                            filename = `document_${Date.now()}.pdf`;
                        } else {
                            filename = `document_${Date.now()}`;
                        }
                    }

                    // Process the download
                    const blob = await response.blob();
                    const downloadUrl = URL.createObjectURL(blob);

                    // Create and trigger download
                    const downloadLink = document.createElement('a');
                    downloadLink.href = downloadUrl;
                    downloadLink.download = filename;
                    downloadLink.style.display = 'none';

                    document.body.appendChild(downloadLink);
                    downloadLink.click();
                    document.body.removeChild(downloadLink);

                    // Clean up object URL
                    setTimeout(() => URL.revokeObjectURL(downloadUrl), 1000);
                }

                // Helper function to handle download errors
                function handleBulkDownloadError(error) {
                    if (error.message.includes('Authentication required')) {
                        return; // Already handled redirect
                    }

                    if (error.message.includes('ZIP support')) {
                        notify('Server does not support ZIP downloads. Please contact administrator.', 'error');
                    } else if (error.message.includes('No document IDs')) {
                        notify('No valid documents selected for download', 'warning');
                    } else {
                        notify(`Download failed: ${error.message}`, 'error');
                    }
                }

                // Rendering
                function iconFor(doc) {
                    const mime = (doc.file_type || '').toLowerCase();
                    if (doc.kind === 'folder') return '<i class="far fa-folder"></i>';
                    if (mime.includes('pdf')) return '<i class="far fa-file-pdf text-danger"></i>';
                    if (mime.includes('image') || /(\.png|\.jpe?g|\.gif)$/i.test(doc.original_filename || '')) return '<i class="far fa-file-image text-info"></i>';
                    if (mime.includes('word') || /(\.docx?)$/i.test(doc.original_filename || '')) return '<i class="far fa-file-word text-primary"></i>';
                    if (mime.includes('excel') || /(\.xlsx?|\.csv)$/i.test(doc.original_filename || '')) return '<i class="far fa-file-excel text-success"></i>';
                    return '<i class="far fa-file"></i>';
                }

                function rowHtmlForFolder(f) {
                    const modified = new Date(f.modified_at || Date.now());
                    return `<tr data-kind="folder">
                                <td><input type="checkbox"></td>
                                <td>
                                    <span class="me-2">${iconFor({ kind: 'folder' })}</span>
                                    <span data-editable="name" data-old-value="${f.name}">${f.name}</span>
                                </td>
                                <td>Folder</td>
                                <td>You</td>
                                <td>Internal only</td>
                                <td>You</td>
                                <td>${modified.toLocaleString()}</td>
                                <td class="text-nowrap">
                                    <button class="btn btn-sm btn-outline-secondary" onclick="/* open folder */void(0)"><i class="fas fa-level-down-alt"></i></button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="if(confirm('Delete folder?')) deleteFolder('${f.name}')"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>`;
                }

                function rowHtmlForDoc(d) {
                    const statusBadge = (d.verification_status || 'pending') === 'verified' ? 'success' : ((d.verification_status || 'pending') === 'rejected' ? 'danger' : 'secondary');
                    return `<tr data-kind="file" data-id="${d.id}" data-doc-type="${d.document_type}">
                                <td><input type="checkbox"></td>
                                <td>
                                    <span class="me-2">${iconFor(d)}</span>
                                    <span title="${(d.original_filename || '').replace(/\"/g, '&quot;')}" data-editable="name" data-old-value="${(d.document_name || '').replace(/\"/g, '&quot;')}">${d.document_name || d.original_filename}</span>
                                    <span class="ms-2 badge bg-${statusBadge}">${d.verification_status || 'pending'}</span>
                                </td>
                                <td>${(d.document_type || '').replace(/_/g, ' ')}</td>
                                <td>You</td>
                                <td>Internal only</td>
                                <td>${d.verified_by ? 'Assessor' : 'You'}</td>
                                <td>${d.updated_at ? new Date(d.updated_at).toLocaleString() : (d.created_at ? new Date(d.created_at).toLocaleString() : '')}</td>
                                <td class="text-nowrap">
                                    <button class="btn btn-sm btn-outline-primary" title="View" onclick="viewDocument(${d.id})"><i class="fas fa-eye"></i></button>
                                    <button class="btn btn-sm btn-outline-secondary" title="Download" onclick="downloadDocument(${d.id})"><i class="fas fa-download"></i></button>
                                    <button class="btn btn-sm btn-outline-danger" title="Delete" onclick="deleteDocument(${d.id})"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>`;
                }

                function renderDocTable() {
                    const tbody = document.getElementById('docTableBody');
                    if (!tbody) return;
                    const rows = [];
                    getVFolders().sort((a, b) => a.name.localeCompare(b.name)).forEach(f => rows.push(rowHtmlForFolder(f)));
                    (window.__documentsData || []).forEach(d => rows.push(rowHtmlForDoc(d)));
                    tbody.innerHTML = rows.join('');
                    tbody.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.addEventListener('change', selectionChanged));
                    applyDocSearch();
                    selectionChanged();
                }
                // Data bootstrap and init
                window.__documentsData = <?php echo json_encode($documents ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
                document.addEventListener('DOMContentLoaded', renderDocTable);
            </script>

            <!-- Document Details Modal (Preview + Info) -->
            <div class="modal fade" id="documentDetailsModal" tabindex="-1" aria-labelledby="documentDetailsLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable" style="max-width: 95vw; width: 95vw;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="documentDetailsLabel">
                                <i class="fas fa-file me-2"></i>Document Details
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-lg-8">
                                    <div class="position-relative">
                                        <div id="docPreviewContainer"
                                            style="min-height:420px;border:1px solid var(--border-color,#dee2e6);border-radius:8px;overflow:hidden;background:#fff;display:flex;align-items:center;justify-content:center;">
                                            <div class="text-center text-muted">
                                                <div class="spinner-border text-primary mb-2" role="status"></div>
                                                <div>Loading preview...</div>
                                            </div>
                                        </div>
                                        <div class="btn-group position-absolute"
                                            style="top:10px;right:10px;z-index:10;">
                                            <button id="zoomOutBtn" class="btn btn-sm btn-outline-secondary"
                                                style="display:none;" title="Zoom Out">
                                                <i class="fas fa-search-minus"></i>
                                            </button>
                                            <button id="zoomResetBtn" class="btn btn-sm btn-outline-secondary"
                                                style="display:none;" title="Reset Zoom">
                                                <i class="fas fa-compress-arrows-alt"></i>
                                            </button>
                                            <button id="zoomInBtn" class="btn btn-sm btn-outline-secondary"
                                                style="display:none;" title="Zoom In">
                                                <i class="fas fa-search-plus"></i>
                                            </button>
                                            <button id="fullSizeBtn" class="btn btn-sm btn-outline-primary"
                                                style="display:none;" title="View Full Size">
                                                <i class="fas fa-expand"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body">
                                            <h6 class="mb-3"><i class="fas fa-info-circle text-primary me-2"></i>Info
                                            </h6>
                                            <div class="table-responsive">
                                                <table class="table table-sm align-middle mb-0">
                                                    <tbody id="docMetaTable">
                                                        <!-- populated in JS -->
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-grid gap-2 mt-3">
                                        <button id="docDownloadBtn" class="btn btn-primary btn-sm">
                                            <i class="fas fa-download me-1"></i>Download
                                        </button>
                                        <a id="docOpenRawBtn" class="btn btn-outline-secondary btn-sm" target="_blank">
                                            <i class="fas fa-external-link-alt me-1"></i>Open Raw
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <small class="text-muted me-auto" id="docHintText"></small>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DOCX offline preview (Mammoth.js) -->
            <script src="https://cdn.jsdelivr.net/npm/mammoth@1.6.0/mammoth.browser.min.js"></script>
            <script>
                // Expose routes for external JS with '/public' fallback when base_url lacks it
                (function () {
                    var base = '<?= rtrim(base_url(), '/') ?>';
                    var serve = '<?= base_url('owner/documents/serve/') ?>';
                    var download = '<?= base_url('owner/documents/download/') ?>';

                    function ensurePublic(url, path) {
                        try {
                            // Just return the original URL - don't add /public/
                            return url;
                        } catch (e) {
                            return url;
                        }
                    }

                    window.__docsRoutes = {
                        serveBase: serve,
                        downloadBase: download
                    };
                })();
            </script>
            <!-- Removed external owner-documents.js loader to prevent 404 console errors -->
            <!-- Minimal inline fallbacks if external JS fails to load -->
            <script>
                (function () {
                    var serveBase = '<?= base_url('owner/documents/serve/') ?>';
                    var downloadBase = '<?= base_url('owner/documents/download/') ?>';
                    if (typeof window.viewDocument !== 'function') {
                        window.viewDocument = function (id) {
                            try {
                                window.open(serveBase + id, '_blank');
                            } catch (e) { }
                        };
                    }
                    if (typeof window.downloadDocument !== 'function') {
                        window.downloadDocument = function (id) {
                            try {
                                window.open(downloadBase + id, '_blank');
                            } catch (e) { }
                        };
                    }
                })();
            </script>
        </div>
    </div>
</section>