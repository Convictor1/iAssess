/*
  Owner Documents preview and actions
  - No direct DB access. Uses API routes injected via window.__docsRoutes by the PHP view:
      window.__docsRoutes = {
        serveBase: '.../owner/documents/serve/',
        downloadBase: '.../owner/documents/download/'
      }
  - Relies on window.__documentsData injected by the view for the current list of docs.
*/

(function () {
  'use strict';

  var routes = window.__docsRoutes || {};
  var baseServe = routes.serveBase || '';
  var baseDownload = routes.downloadBase || '';
  // Derive property view base from serveBase if available
  var propertyViewBase = '';
  try {
    if (baseServe) {
      // Example: .../owner/documents/serve/ -> .../owner/property/view/
      propertyViewBase = baseServe.replace(/documents\/serve\/?$/i, 'property/view/');
    }
    if (!propertyViewBase) propertyViewBase = 'owner/property/view/';
  } catch (e) {
    propertyViewBase = 'owner/property/view/';
  }

  // Debug: log documents array on load for testing (critical-path)
  if (document && document.addEventListener) {
    document.addEventListener('DOMContentLoaded', function () {
      try {
        console.log('[Docs] bootstrap __documentsData:', (window.__documentsData || []).map(function (d) {
          return { id: d.id, name: d.document_name || d.original_filename, type: d.file_type, path: d.file_path };
        }));
      } catch (e) {}
    });
  }

  function getDocById(id) {
    var list = window.__documentsData || [];
    for (var i = 0; i < list.length; i++) {
      if (String(list[i].id) === String(id)) return list[i];
    }
    return null;
  }

  // Minimal notification shim
  function notify(msg, type) {
    try {
      if (window.showAdvancedNotification) {
        window.showAdvancedNotification('Notification', msg, type || 'info', 4000);
      } else if (window.showNotification) {
        window.showNotification(msg, type || 'info');
      } else {
        console.log('[' + (type || 'info') + ']', msg);
      }
    } catch (e) {
      console.log('[' + (type || 'info') + ']', msg);
    }
  }

  // Public: Download document
  window.downloadDocument = function (id) {
    try {
      if (!baseDownload) {
        notify('Download route is not configured', 'error');
        return;
      }
      window.open(baseDownload + id, '_blank');
    } catch (e) {
      console.error(e);
    }
  };

  // Helpers for type detection
  function extOf(name) {
    name = name || '';
    var parts = name.split('.');
    if (parts.length > 1) return parts.pop().toLowerCase();
    return '';
  }

  function extFromPath(path) {
    path = path || '';
    var parts = path.split('.');
    if (parts.length > 1) return parts.pop().toLowerCase();
    return '';
  }

  function isImage(mime, name) {
    return (mime || '').indexOf('image/') === 0 || /\.(png|jpe?g|gif|webp)$/i.test(name || '');
  }
  function isPDF(mime, name) {
    return (mime || '').indexOf('pdf') !== -1 || /\.pdf$/i.test(name || '');
  }
  function isDocx(mime, name) {
    return (mime || '').indexOf('word') !== -1 || /\.docx$/i.test(name || '');
  }
  function isDoc(mime, name) {
    return /\.doc$/i.test(name || '');
  }
  function isSpreadsheet(mime, name) {
    return (mime || '').indexOf('excel') !== -1 || /\.(xlsx?|csv)$/i.test(name || '');
  }

  // Escaping and UI helpers
  function escapeHtml(s) {
    var map = {
      '&': '&amp;',
      '<': '<',
      '>': '>',
      '"': '"',
      "'": '&#039;'
    };
    return String(s || '').replace(/[&<>"']/g, function (m) { return map[m]; });
  }

  function setHint(text) {
    var el = document.getElementById('docHintText');
    if (el) el.textContent = text || '';
  }

  function setMeta(doc) {
    var tbody = document.getElementById('docMetaTable');
    if (!tbody) return;

    var name = doc.document_name || doc.original_filename || '';
    var typeText = (doc.document_type || (doc.file_type || '')).toString().replace(/_/g, ' ');
    var status = (doc.verification_status || 'pending').toLowerCase();
    var badge = status === 'verified' ? 'success' : (status === 'rejected' ? 'danger' : 'secondary');
    var fileSize = doc.file_size ? Number(doc.file_size) : null;
    var uploadedAt = doc.created_at || doc.updated_at || '';
    var notes = doc.notes || '';

    // Build Related Property row with disclosure arrow; details in a separate row
    var relatedCell = 'N/A';
    var summaryText = '';
    if (doc.property_id) {
      if (doc.property && (doc.property.tax_declaration_no || doc.property.street)) {
        var p = doc.property;
        summaryText = 'TD: ' + (p.tax_declaration_no || 'N/A') + ' • ' + ((p.street || '') + (p.barangay ? ', ' + p.barangay : ''));
      } else {
        summaryText = 'Show property details';
      }
      relatedCell =
        '<div id="docPropToggle" class="doc-prop-toggle" style="cursor:pointer;display:flex;align-items:center;gap:8px;">' +
          '<span id="docPropArrow" class="doc-prop-arrow" style="display:inline-block;transition:transform .2s;">›</span>' +
          '<span class="doc-prop-summary">' + escapeHtml(summaryText) + '</span>' +
        '</div>';
    }

    var rows = [];
    rows.push('<tr><th class="text-muted w-25">Name</th><td>' + escapeHtml(name) + '</td></tr>');
    rows.push('<tr><th class="text-muted">Type</th><td>' + escapeHtml(typeText) + '</td></tr>');
    rows.push('<tr><th class="text-muted">Status</th><td><span class="badge bg-' + badge + '">' + escapeHtml(status.toUpperCase()) + '</span></td></tr>');
    rows.push('<tr><th class="text-muted">Uploaded</th><td>' + escapeHtml(uploadedAt) + '</td></tr>');
    rows.push('<tr><th class="text-muted">File Size</th><td>' + (fileSize !== null ? (fileSize.toLocaleString() + ' B') : 'N/A') + '</td></tr>');
    rows.push('<tr><th class="text-muted">Related Property</th><td>' + relatedCell + '</td></tr>');
    rows.push('<tr id="docPropDetailsRow" style="display:none;"><td colspan="2"><div id="docPropDetails" class="mt-2"></div></td></tr>');
    if (notes) {
      rows.push('<tr><th class="text-muted">Notes</th><td>' + escapeHtml(notes) + '</td></tr>');
    }
    tbody.innerHTML = rows.join('');

    // Wire disclosure behavior
    try {
      if (doc.property_id) {
        var toggleEl = document.getElementById('docPropToggle');
        var detailsRow = document.getElementById('docPropDetailsRow');
        var arrowEl = document.getElementById('docPropArrow');
        var panel = document.getElementById('docPropDetails');
        var loaded = !!doc.property;

        // If we already have details, preload panel
        if (loaded && doc.property) {
          var pre = doc.property;
          panel.innerHTML =
            '<div class="card border-0 shadow-sm">' +
              '<div class="card-body p-2">' +
                '<div class="row g-2 small">' +
                  '<div class="col-12"><strong>Tax Declaration:</strong> ' + escapeHtml(pre.tax_declaration_no || 'N/A') + '</div>' +
                  (pre.title_number ? '<div class="col-12"><strong>Title No.:</strong> ' + escapeHtml(pre.title_number) + '</div>' : '') +
                  '<div class="col-12"><strong>Address:</strong> ' + escapeHtml(((pre.street || '') + (pre.barangay ? ', ' + pre.barangay : '') + (pre.city_municipality ? ', ' + pre.city_municipality : '') + (pre.province ? ', ' + pre.province : ''))) + '</div>' +
                  (pre.property_type ? '<div class="col-6"><strong>Type:</strong> ' + escapeHtml(pre.property_type) + '</div>' : '') +
                  (pre.property_classification ? '<div class="col-6"><strong>Classification:</strong> ' + escapeHtml(pre.property_classification) + '</div>' : '') +
                  (pre.land_area ? '<div class="col-6"><strong>Land Area:</strong> ' + escapeHtml(String(pre.land_area)) + ' sq.m</div>' : '') +
                  (pre.floor_area ? '<div class="col-6"><strong>Floor Area:</strong> ' + escapeHtml(String(pre.floor_area)) + ' sq.m</div>' : '') +
                '</div>' +
              '</div>' +
            '</div>';
        }

        if (toggleEl) {
          // Hover effect without extra CSS
          try {
            toggleEl.addEventListener('mouseenter', function () {
              toggleEl.style.background = 'rgba(0,0,0,0.04)';
            });
            toggleEl.addEventListener('mouseleave', function () {
              toggleEl.style.background = '';
            });
          } catch (e) {}
          toggleEl.addEventListener('click', async function () {
            var open = detailsRow && detailsRow.style.display !== 'none';
            if (open) {
              if (detailsRow) detailsRow.style.display = 'none';
              if (toggleEl) toggleEl.classList.remove('open');
              if (arrowEl) arrowEl.textContent = '›';
              return;
            }
            // Open
            if (detailsRow) detailsRow.style.display = '';
            if (toggleEl) toggleEl.classList.add('open');
            if (arrowEl) arrowEl.textContent = '▾';

            if (!loaded) {
              if (panel) panel.innerHTML = '<div class="text-muted small">Loading...</div>';
              try {
                var p = await fetchPropertyDetails(doc.property_id);
                if (p) {
                  try { doc.property = p; } catch (e) {}
                  if (panel) {
                    panel.innerHTML =
                      '<div class="card border-0 shadow-sm">' +
                        '<div class="card-body p-2">' +
                          '<div class="row g-2 small">' +
                            '<div class="col-12"><strong>Tax Declaration:</strong> ' + escapeHtml(p.tax_declaration_no || 'N/A') + '</div>' +
                            (p.title_number ? '<div class="col-12"><strong>Title No.:</strong> ' + escapeHtml(p.title_number) + '</div>' : '') +
                            '<div class="col-12"><strong>Address:</strong> ' + escapeHtml(((p.street || '') + (p.barangay ? ', ' + p.barangay : '') + (p.city_municipality ? ', ' + p.city_municipality : '') + (p.province ? ', ' + p.province : ''))) + '</div>' +
                            (p.property_type ? '<div class="col-6"><strong>Type:</strong> ' + escapeHtml(p.property_type) + '</div>' : '') +
                            (p.property_classification ? '<div class="col-6"><strong>Classification:</strong> ' + escapeHtml(p.property_classification) + '</div>' : '') +
                            (p.land_area ? '<div class="col-6"><strong>Land Area:</strong> ' + escapeHtml(String(p.land_area)) + ' sq.m</div>' : '') +
                            (p.floor_area ? '<div class="col-6"><strong>Floor Area:</strong> ' + escapeHtml(String(p.floor_area)) + ' sq.m</div>' : '') +
                          '</div>' +
                        '</div>' +
                      '</div>';
                  }
                  var sum = toggleEl.querySelector('.doc-prop-summary');
                  if (sum) sum.textContent = 'TD: ' + (p.tax_declaration_no || 'N/A') + ' • ' + ((p.street || '') + (p.barangay ? ', ' + p.barangay : ''));
                  loaded = true;
                } else {
                  if (panel) panel.innerHTML = '<div class="text-danger small">Unable to load property details.</div>';
                }
              } catch (e) {
                if (panel) panel.innerHTML = '<div class="text-danger small">Unable to load property details.</div>';
              }
            }
          });
        }
      }
    } catch (e) { /* no-op */ }
  }

  function renderImage(url) {
    var c = document.getElementById('docPreviewContainer');
    if (!c) return;
    c.innerHTML = '<img src="' + url + '" alt="preview" style="max-width:100%;max-height:100%;object-fit:contain;">';
  }

  // Hold current object URL to revoke on cleanup (prevents memory leaks)
  var __docsCurrentObjectUrl = null;

  async function renderPDF(url) {
    var c = document.getElementById('docPreviewContainer');
    if (!c) return;
    c.innerHTML = '<div class="text-center text-muted"><div class="spinner-border text-primary mb-2" role="status"></div><div>Loading PDF...</div></div>';

    try {
      // Fetch as blob so download-managers don’t intercept the navigation
      var res = await fetch(url, { credentials: 'include' });
      if (!res.ok) throw new Error('Failed to fetch PDF: ' + res.status);
      var blob = await res.blob();

      // Revoke previous preview URL if any
      try {
        if (__docsCurrentObjectUrl) URL.revokeObjectURL(__docsCurrentObjectUrl);
      } catch (e) {}

      // Create object URL and render via iframe
      var objectUrl = URL.createObjectURL(blob);
      __docsCurrentObjectUrl = objectUrl;

      c.innerHTML = '<iframe src="' + objectUrl + '#toolbar=1" style="width:100%;height:520px;border:0;" allow="fullscreen"></iframe>';
    } catch (e) {
      c.innerHTML = '<div class="text-center text-muted"><i class="far fa-file-pdf fa-2x mb-2"></i><p>Preview not available. Use Download to view.</p></div>';
    }
  }

  async function renderDocx(url) {
    var c = document.getElementById('docPreviewContainer');
    if (!c) return;
    c.innerHTML = '<div class="text-center text-muted"><div class="spinner-border text-primary mb-2" role="status"></div><div>Rendering DOCX...</div></div>';
    try {
      var res = await fetch(url, { credentials: 'include' });
      var buffer = await res.arrayBuffer();
      if (!window.mammoth || !window.mammoth.convertToHtml) {
        c.innerHTML = '<div class="text-center text-muted"><i class="fas fa-file-word fa-2x mb-2"></i><p>Preview not available (Mammoth.js missing). Use Download.</p></div>';
        return;
      }
      var result = await window.mammoth.convertToHtml({ arrayBuffer: buffer });
      c.innerHTML = '<div style="padding:16px;max-height:520px;overflow:auto;">' + result.value + '</div>';
      setHint('DOCX rendered via Mammoth.js. Formatting may differ from original.');
    } catch (e) {
      c.innerHTML = '<div class="text-center text-muted"><i class="fas fa-file-word fa-2x mb-2"></i><p>Preview not available. Use Download to view.</p></div>';
    }
  }

  function renderUnsupported() {
    var c = document.getElementById('docPreviewContainer');
    if (!c) return;
    c.innerHTML = '<div class="text-center text-muted"><i class="fas fa-file fa-2x mb-2"></i><p>Preview not available for this file type.</p></div>';
  }

  // Fetch related property details via API (owner/property/view/{id})
  async function fetchPropertyDetails(propertyId) {
    try {
      var url = propertyViewBase + String(propertyId);
      var res = await fetch(url, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
        credentials: 'include'
      });
      if (!res.ok) return null;
      var data = await res.json();
      if (data && (data.success || data.status === 'success')) {
        // Known payload formats: {success:true, property:{...}} or {property:{...}}
        return data.property || data.data || null;
      }
    } catch (e) {
      /* ignore */
    }
    return null;
  }

  async function detectByHead(url) {
    try {
      var res = await fetch(url, { method: 'HEAD', credentials: 'include' });
      var ct = (res.headers.get('Content-Type') || '').toLowerCase();
      if (ct.indexOf('pdf') !== -1) return 'pdf';
      if (ct.indexOf('image/') === 0) return 'image';
      if (ct.indexOf('word') !== -1 || ct.indexOf('officedocument.wordprocessingml') !== -1) return 'docx';
      if (ct.indexOf('sheet') !== -1 || ct.indexOf('excel') !== -1) return 'sheet';
    } catch (e) { /* ignore */ }
    return 'unknown';
  }

  // Public: View document (preview + modal)
  window.viewDocument = async function (id) {
    var doc = getDocById(id);
    if (!doc) {
      notify('Document not found', 'error');
      return;
    }
    if (!baseServe) {
      notify('Preview route is not configured', 'error');
      return;
    }

    var modalEl = document.getElementById('documentDetailsModal');
    if (!modalEl || typeof bootstrap === 'undefined' || !bootstrap.Modal) {
      notify('Preview modal not available', 'error');
      return;
    }
    var modal = bootstrap.Modal.getOrCreateInstance(modalEl);

    var preview = document.getElementById('docPreviewContainer');
    if (preview) {
      preview.innerHTML = '<div class="text-center text-muted"><div class="spinner-border text-primary mb-2" role="status"></div><div>Loading preview...</div></div>';
    }

    setMeta(doc);

    var url = baseServe + id;
    var name = doc.original_filename || doc.document_name || '';
    var mime = (doc.file_type || '').toLowerCase();
    var pathExt = extFromPath(doc.file_path || '');

    var dlBtn = document.getElementById('docDownloadBtn');
    var openRaw = document.getElementById('docOpenRawBtn');
    if (dlBtn) dlBtn.onclick = function () { window.downloadDocument(id); };
    if (openRaw) openRaw.href = url;

    // First pass detection from known fields
    var type = 'unknown';
    if (isImage(mime, name) || /^(png|jpe?g|gif|webp)$/i.test(pathExt)) type = 'image';
    else if (isPDF(mime, name) || pathExt === 'pdf') type = 'pdf';
    else if (isDocx(mime, name) || pathExt === 'docx') type = 'docx';
    else if (isDoc(mime, name) || pathExt === 'doc') type = 'doc';
    else if (isSpreadsheet(mime, name) || /^(xlsx?|csv)$/i.test(pathExt)) type = 'sheet';

    // If still unknown, try HEAD content-type
    if (type === 'unknown') {
      type = await detectByHead(url);
    }

    // Debug: log detection decision
    try { console.log('[Docs] viewDocument detection', { id: id, mime: mime, pathExt: pathExt, decided: type, url: url }); } catch (e) {}

    // Render based on detected type
    if (type === 'image') {
      renderImage(url);
      setHint('');
    } else if (type === 'pdf') {
      renderPDF(url);
      setHint('');
    } else if (type === 'docx') {
      await renderDocx(url);
    } else if (type === 'doc') {
      renderUnsupported();
      setHint('Legacy .doc preview not supported locally. Use Download.');
    } else if (type === 'sheet') {
      renderUnsupported();
      setHint('Spreadsheet preview not enabled. Use Download.');
    } else {
      renderUnsupported();
      setHint('Preview not available for this file type.');
    }

    modal.show();

    // Cleanup on close
    function onHide() {
      var c = document.getElementById('docPreviewContainer');
      if (c) c.innerHTML = '';
      setHint('');
      try {
        if (__docsCurrentObjectUrl) {
          URL.revokeObjectURL(__docsCurrentObjectUrl);
          __docsCurrentObjectUrl = null;
        }
      } catch (e) {}
      modalEl.removeEventListener('hidden.bs.modal', onHide);
    }
    modalEl.addEventListener('hidden.bs.modal', onHide);
  };
  // Expose handlers for delegator in includes/javascript.php
  try {
    window.ownerDocs = window.ownerDocs || {};
    window.ownerDocs.view = window.viewDocument;
    window.ownerDocs.download = window.downloadDocument;
  } catch (e) {}
})();
