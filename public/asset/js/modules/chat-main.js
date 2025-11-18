(() => {
  const state = {
    conversations: [],
    currentId: null,
    messages: [],
    participants: {},
    hasMore: true,
    loadingMore: false,
    currentUser: null,
  };

  const $convos = document.getElementById('chatConversations');
  const $messages = document.getElementById('chatMessages');
  const $title = document.getElementById('chatHeaderTitle');
  const $subtitle = document.getElementById('chatHeaderSubtitle');
  const $avatar = document.getElementById('chatHeaderAvatar');
  const $markRead = document.getElementById('btnMarkRead');
  const $sendForm = document.getElementById('chatSendForm');
  const $input = document.getElementById('chatMessageInput');
  const $file = document.getElementById('chatFileInput');
  const $sendBtn = document.getElementById('chatSendBtn');
  const $refresh = document.getElementById('btnRefreshConversations');
  const $search = document.getElementById('chatSearchInput');
  const $loadingMore = document.getElementById('chatLoadingMore');
  const $newConversationBtn = document.getElementById('btnStartConversation');
  const $newConversationModal = document.getElementById('newConversationModal');
  const $ownerSelect = document.getElementById('ownerSelect');
  const $conversationSubject = document.getElementById('conversationSubject');
  const $contextType = document.getElementById('contextType');
  const $createConversationBtn = document.getElementById('createConversationBtn');

  const api = (path, opts = {}) => fetch(`${window.CHAT_BASE}/chat/${path}`, {
    credentials: 'same-origin',
    headers: { 'Accept': 'application/json' },
    ...opts
  }).then(r => r.json());

  const getUserAvatar = (user, size = 32) => {
    if (user?.profile_picture) {
      return `<img src="${escapeHtml(user.profile_picture)}" alt="${escapeHtml(user.firstname || 'User')}" style="width: ${size}px; height: ${size}px; border-radius: 50%; object-fit: cover;">`;
    }
    const initials = (user?.firstname?.[0] || '') + (user?.lastname?.[0] || '');
    return `<div style="width: ${size}px; height: ${size}px; border-radius: 50%; background: linear-gradient(135deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: ${size * 0.4}px;">${initials || '?'}</div>`;
  };

  const loadConversations = async () => {
    const json = await api('conversations');
    if (!json?.success) return;
    state.conversations = json.conversations || [];
    renderConversations(state.conversations);
  };

  const renderConversations = (items) => {
    $convos.innerHTML = '';
    items.forEach(c => {
      const a = document.createElement('a');
      a.href = 'javascript:void(0)';
      a.className = 'list-group-item list-group-item-action d-flex align-items-center';
      a.dataset.id = c.id;
      
      const avatar = getUserAvatar(c.participant, 40);
      const lastMessage = c.last_message ? escapeHtml(c.last_message.body?.substring(0, 50) || '') : 'No messages yet';
      const time = c.last_message_at ? formatTime(c.last_message_at) : '';
      
      a.innerHTML = `
        <div class="me-2">${avatar}</div>
        <div class="flex-grow-1">
          <div class="d-flex w-100 justify-content-between">
            <h6 class="mb-1 text-truncate">${escapeHtml(c.subject || 'Conversation #' + c.id)}</h6>
            <small class="text-muted">${time}</small>
          </div>
          <p class="mb-1 small text-muted text-truncate">${lastMessage}</p>
        </div>
        ${c.unread_count > 0 ? `<span class="badge bg-primary rounded-pill">${c.unread_count}</span>` : ''}
      `;
      
      a.addEventListener('click', () => openConversation(c.id, c.subject, c.participant));
      $convos.appendChild(a);
    });
  };

  const openConversation = async (id, subject, participant) => {
    state.currentId = id;
    state.messages = [];
    state.hasMore = true;
    state.loadingMore = false;
    
    $title.textContent = subject || `Conversation #${id}`;
    $subtitle.textContent = participant ? `${participant.firstname} ${participant.lastname}` : 'Chat participant';
    $avatar.innerHTML = getUserAvatar(participant, 32);
    $input.disabled = false; 
    $sendBtn.disabled = false; 
    $markRead.disabled = false;
    
    await loadMessages();
    $messages.scrollTop = $messages.scrollHeight;
  };

  const loadMessages = async (loadMore = false) => {
    if (!state.currentId || state.loadingMore) return;
    
    state.loadingMore = true;
    if (loadMore) $loadingMore.style.display = 'block';
    
    const offset = loadMore ? state.messages.length : 0;
    const json = await api(`conversations/${state.currentId}/messages?offset=${offset}&limit=20`);
    
    if (!json?.success) {
      state.loadingMore = false;
      if (loadMore) $loadingMore.style.display = 'none';
      return;
    }
    
    const newMessages = json.messages || [];
    if (loadMore) {
      state.messages = [...newMessages, ...state.messages];
    } else {
      state.messages = newMessages;
    }
    
    state.hasMore = newMessages.length === 20;
    state.loadingMore = false;
    if (loadMore) $loadingMore.style.display = 'none';
    
    renderMessages();
    if (!loadMore) $messages.scrollTop = $messages.scrollHeight;
  };

  const renderMessages = () => {
    $messages.innerHTML = state.messages.map(m => renderMessage(m)).join('');
  };

  const renderMessage = (m) => {
    const mine = String(m.sender_id) === String(window.USER_ID || '');
    const sender = state.participants[m.sender_id] || { firstname: 'User', lastname: '' };
    const time = formatTime(m.created_at);
    const avatar = getUserAvatar(sender, 28);
    
    let content = '';
    if (m.type === 'text') {
      content = escapeHtml(m.body || '');
    } else if (m.type === 'image') {
      content = `<div class="message-image"><img src="${escapeHtml(m.attachment_url)}" alt="Image" class="img-fluid rounded" style="max-width: 200px; max-height: 200px; cursor: pointer;" onclick="showImageModal('${escapeHtml(m.attachment_url)}')"></div>`;
    } else if (m.type === 'file') {
      const fileName = m.body || 'File';
      const fileSize = m.attachment_size ? ` (${formatFileSize(m.attachment_size)})` : '';
      content = `<div class="message-file d-flex align-items-center p-2 bg-light rounded"><i class="fas fa-file me-2"></i><a href="${escapeHtml(m.attachment_url)}" target="_blank" class="text-decoration-none">${escapeHtml(fileName)}${fileSize}</a></div>`;
    }
    
    const readStatus = getReadStatus(m);
    
    return `
      <div class="message-item ${mine ? 'sent' : 'received'} mb-3" data-message-id="${m.id}">
        <div class="d-flex ${mine ? 'justify-content-end' : 'justify-content-start'}">
          ${!mine ? `<div class="me-2">${avatar}</div>` : ''}
          <div class="message-content">
            <div class="message-bubble ${mine ? 'bg-primary text-white' : 'bg-white border'} rounded p-2" style="max-width: 300px;">
              ${content}
              <div class="d-flex justify-content-between align-items-center mt-1">
                <small class="message-time opacity-75">${time}</small>
                ${mine ? `<div class="read-status ms-2">${readStatus}</div>` : ''}
              </div>
            </div>
          </div>
          ${mine ? `<div class="ms-2">${avatar}</div>` : ''}
        </div>
      </div>
    `;
  };

  const getReadStatus = (message) => {
    // This would need to be populated from the API response
    if (message.read_by && message.read_by.length > 0) {
      return '<i class="fas fa-check-double text-info" title="Read"></i>';
    } else if (message.delivered) {
      return '<i class="fas fa-check-double" title="Delivered"></i>';
    } else {
      return '<i class="fas fa-check" title="Sent"></i>';
    }
  };

  const formatTime = (timeStr) => {
    if (!timeStr) return '';
    const date = new Date(timeStr);
    const now = new Date();
    const diff = now - date;
    
    if (diff < 60000) return 'Just now';
    if (diff < 3600000) return `${Math.floor(diff / 60000)}m ago`;
    if (diff < 86400000) return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    return date.toLocaleDateString();
  };

  const formatFileSize = (bytes) => {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
  };

  const escapeHtml = (s) => (s || '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;','\'':'&#39;'}[c]));

  // Message sending
  $sendForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!state.currentId) return;
    const body = $input.value.trim();
    if (!body) return;
    
    const form = new URLSearchParams();
    form.append('body', body);
    form.append('type', 'text');
    
    const json = await api(`conversations/${state.currentId}/messages`, { method: 'POST', body: form });
    if (json?.success) {
      $input.value = '';
      await loadMessages();
      scrollToBottom();
    }
  });

  // Keyboard shortcuts
  $input?.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      $sendForm?.dispatchEvent(new Event('submit'));
    }
  });

  // Auto-scroll to bottom
  const scrollToBottom = () => {
    if ($messages) {
      $messages.scrollTop = $messages.scrollHeight;
    }
  };

  // Auto-scroll when new messages arrive
  const originalLoadMessages = loadMessages;
  loadMessages = async (loadMore = false) => {
    await originalLoadMessages(loadMore);
    if (!loadMore) {
      scrollToBottom();
    }
  };

  // File upload
  $file?.addEventListener('change', async () => {
    if (!state.currentId || !$file.files?.length) return;
    await uploadFile($file.files[0]);
  });

  // Drag & drop functionality
  const setupDragDrop = () => {
    if (!$messages) return;
    
    $messages.addEventListener('dragover', (e) => {
      e.preventDefault();
      $messages.style.backgroundColor = 'rgba(0, 123, 255, 0.1)';
    });
    
    $messages.addEventListener('dragleave', (e) => {
      e.preventDefault();
      $messages.style.backgroundColor = '';
    });
    
    $messages.addEventListener('drop', async (e) => {
      e.preventDefault();
      $messages.style.backgroundColor = '';
      
      if (!state.currentId) return;
      
      const files = Array.from(e.dataTransfer.files);
      for (const file of files) {
        await uploadFile(file);
      }
    });
  };

  // Upload file helper
  const uploadFile = async (file) => {
    if (!state.currentId) return;
    
    const fd = new FormData();
    fd.append('conversation_id', state.currentId);
    fd.append('file', file);
    
    const json = await fetch(`${window.CHAT_BASE}/chat/upload`, {
      method: 'POST',
      body: fd,
      credentials: 'same-origin',
      headers: { 'Accept': 'application/json' }
    }).then(r => r.json());
    
    if (json?.success) {
      $file.value = '';
      await loadMessages();
      scrollToBottom();
    }
  };

  // Setup drag & drop on initialization
  setupDragDrop();

  // Mark as read
  $markRead?.addEventListener('click', async () => {
    if (!state.currentId) return;
    
    const lastMessage = state.messages[state.messages.length - 1];
    if (lastMessage) {
      const form = new URLSearchParams();
      form.append('last_message_id', lastMessage.id);
      await api(`conversations/${state.currentId}/read`, { method: 'POST', body: form });
    }
  });

  // Infinite scroll
  $messages?.addEventListener('scroll', () => {
    if ($messages.scrollTop === 0 && state.hasMore && !state.loadingMore) {
      loadMessages(true);
    }
  });

  // Refresh conversations
  $refresh?.addEventListener('click', loadConversations);

  // Search conversations
  $search?.addEventListener('input', async (e) => {
    const q = e.target.value.trim();
    if (!q) { 
      renderConversations(state.conversations); 
      return; 
    }
    
    const json = await api(`search?q=${encodeURIComponent(q)}`);
    if (json?.success) {
      const convIds = new Set(json.results.map(r => r.conversation_id));
      const subset = state.conversations.filter(c => convIds.has(String(c.id)) || convIds.has(Number(c.id)));
      renderConversations(subset);
    }
  });

  // New conversation modal (assessor only)
  $newConversationBtn?.addEventListener('click', async () => {
    if ($newConversationModal) {
      // Load owners for the dropdown
      if (window.CHAT_ROLE === 'assessor') {
        try {
          const json = await api('owners');
          if (json?.success && $ownerSelect) {
            $ownerSelect.innerHTML = '<option value="">Choose an owner...</option>';
            json.owners.forEach(owner => {
              const option = document.createElement('option');
              option.value = owner.user_id;
              option.textContent = `${owner.firstname} ${owner.lastname} (${owner.email})`;
              $ownerSelect.appendChild(option);
            });
          }
        } catch (e) {
          console.error('Failed to load owners:', e);
        }
      }
      
      const modal = new bootstrap.Modal($newConversationModal);
      modal.show();
    }
  });

  $createConversationBtn?.addEventListener('click', async () => {
    const ownerId = $ownerSelect?.value;
    const subject = $conversationSubject?.value;
    const contextType = $contextType?.value;
    
    if (!ownerId || !subject) return;
    
    const form = new URLSearchParams();
    form.append('owner_id', ownerId);
    form.append('subject', subject);
    form.append('context_type', contextType);
    
    const json = await api('conversations', { method: 'POST', body: form });
    if (json?.success) {
      const modal = bootstrap.Modal.getInstance($newConversationModal);
      modal?.hide();
      await loadConversations();
      openConversation(json.conversation_id, subject);
    }
  });

  // Image modal for preview
  window.showImageModal = (src) => {
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Image Preview</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body text-center">
            <img src="${src}" class="img-fluid" alt="Preview">
          </div>
        </div>
      </div>
    `;
    document.body.appendChild(modal);
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    modal.addEventListener('hidden.bs.modal', () => modal.remove());
  };

  // Initialize
  loadConversations();
  
  // Handle deep-link opening specific conversation
  const urlParams = new URLSearchParams(window.location.search);
  const openConversationId = urlParams.get('open');
  if (openConversationId) {
    // Find the conversation and open it
    setTimeout(() => {
      const conversation = state.conversations.find(c => c.id == openConversationId);
      if (conversation) {
        openConversation(conversation.id, conversation.subject, conversation.participant);
      }
    }, 1000); // Wait for conversations to load
  }
})();