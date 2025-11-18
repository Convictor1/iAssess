/**
 * Chat System Module
 * Centralized chat functionality for both Owner and Assessor dashboards
 */

class ChatSystem {
    constructor(config) {
        this.config = {
            baseUrl: config.baseUrl,
            userId: config.userId,
            userRole: config.userRole,
            ...config
        };
        
        this.state = {
            conversations: [],
            currentConversationId: null,
            currentParticipant: null,
            participants: [],
            hasMore: true,
            loadingMore: false,
            isConnected: false
        };
        
        this.observers = new Map();
        this.init();
    }

    /**
     * Initialize the chat system
     */
    init() {
        this.bindEvents();
        this.setupWebSocket();
        this.updateUnreadBadge(); // Initialize badge on load
        console.log('Chat system initialized for', this.config.userRole);
    }

    /**
     * Bind DOM events
     */
    bindEvents() {
        // Chat sidebar toggle
        const toggleBtn = document.getElementById('toggleChatSidebar');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => this.toggleSidebar());
        }

        // New conversation button
        const newConvBtn = document.getElementById('newConversationBtn');
        if (newConvBtn) {
            newConvBtn.addEventListener('click', () => this.showNewConversationModal());
        }

        // Refresh button
        const refreshBtn = document.getElementById('refreshChatBtn');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', () => this.loadConversations());
        }

        // Close button
        const closeBtn = document.getElementById('closeChatSidebarBtn');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => this.closeSidebar());
        }

        // Back to conversations
        const backBtn = document.getElementById('backToConversationsBtn');
        if (backBtn) {
            backBtn.addEventListener('click', () => this.backToConversations());
        }

        // Send message form
        const sendForm = document.getElementById('chatSendForm');
        if (sendForm) {
            sendForm.addEventListener('submit', (e) => this.handleSendMessage(e));
        }

        // Search input
        const searchInput = document.getElementById('conversationSearchSidebar');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => this.handleSearch(e));
        }
    }

    /**
     * Setup WebSocket connection
     */
    setupWebSocket() {
        if (typeof WebSocket === 'undefined') {
            console.warn('WebSocket not supported');
            return;
        }

        try {
            this.ws = new WebSocket(`ws://localhost:8082`);
            
            this.ws.onopen = () => {
                console.log('WebSocket connected');
                this.state.isConnected = true;
                this.authenticate();
            };

            this.ws.onmessage = (event) => {
                this.handleWebSocketMessage(JSON.parse(event.data));
            };

            this.ws.onclose = () => {
                console.log('WebSocket disconnected');
                this.state.isConnected = false;
                // Attempt to reconnect after 5 seconds
                setTimeout(() => this.setupWebSocket(), 5000);
            };

            this.ws.onerror = (error) => {
                console.error('WebSocket error:', error);
            };
        } catch (error) {
            console.error('Failed to setup WebSocket:', error);
        }
    }

    /**
     * Authenticate with WebSocket server
     */
    authenticate() {
        if (this.ws && this.ws.readyState === WebSocket.OPEN) {
            this.ws.send(JSON.stringify({
                type: 'authenticate',
                userId: this.config.userId,
                role: this.config.userRole
            }));
        }
    }

    /**
     * Handle WebSocket messages
     */
    handleWebSocketMessage(message) {
        console.log('WebSocket message received:', message.type, message);

        switch (message.type) {
            case 'connected':
                console.log('✅ WebSocket server connected');
                break;

            case 'authenticated':
                console.log('✅ WebSocket authentication successful for user:', message.userId);
                break;

            case 'new_chat_message':
                console.log('💬 New chat message received:', message.message);
                this.loadConversations();
                break;

            case 'chat_message_count_update':
                console.log('📊 Chat message count updated:', message.count);
                this.updateMessagesBadge(message.count);
                break;

            case 'pong':
                console.log('🏓 WebSocket ping response received');
                break;

            default:
                console.log('❓ Unknown WebSocket message type:', message.type, message);
        }
    }

    /**
     * Toggle chat sidebar
     */
    toggleSidebar() {
        const sidebar = document.getElementById('chatSidebarDropdown');
        if (sidebar) {
            sidebar.classList.toggle('show');
            if (sidebar.classList.contains('show')) {
                this.loadConversations();
                this.loadParticipants();
            }
        }
    }

    /**
     * Close chat sidebar
     */
    closeSidebar() {
        const sidebar = document.getElementById('chatSidebarDropdown');
        if (sidebar) {
            sidebar.classList.remove('show');
        }
    }

    /**
     * Load conversations
     */
    async loadConversations() {
        try {
            const response = await fetch(`${this.config.baseUrl}/chat/conversations`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await response.json();

            if (data.success) {
                this.state.conversations = data.conversations || [];
                this.updateConversationsList();
                this.updateUnreadBadge();
            } else {
                console.error('Failed to load conversations:', data.message);
            }
        } catch (error) {
            console.error('Failed to load conversations:', error);
        }
    }

    /**
     * Update conversations list in UI
     */
    updateConversationsList() {
        const container = document.getElementById('conversationsListSidebar');
        if (!container) return;

        if (this.state.conversations.length === 0) {
            container.innerHTML = `
                <div class="text-center py-3">
                    <i class="fas fa-comment-dots text-muted mb-2" style="font-size: 2rem;"></i>
                    <p class="text-muted">No conversations yet</p>
                </div>
            `;
            return;
        }

        container.innerHTML = this.state.conversations.map(conv => this.renderConversationItem(conv)).join('');
    }

    /**
     * Render individual conversation item
     */
    renderConversationItem(conv) {
        const displayName = this.getConversationDisplayName(conv);
        const participant = conv.participant || {};
        const unreadCount = conv.unread_count || 0;
        const unreadClass = unreadCount > 0 ? 'unread' : '';
        const unreadBadge = unreadCount > 0 ? `<span class="unread-badge-sidebar">${unreadCount}</span>` : '';
        
        return `
            <div class="conversation-item-sidebar ${unreadClass}" 
                 data-conversation-id="${conv.id}" 
                 onclick="chatSystem.openConversation(${conv.id}, '${this.escapeHtml(displayName)}', ${JSON.stringify(participant).replace(/"/g, '&quot;')})">
                <div class="conversation-avatar-sidebar">
                    ${this.getInitials(participant)}
                </div>
                <div class="conversation-info-sidebar">
                    <div class="conversation-name-sidebar">${this.escapeHtml(displayName)}</div>
                    <div class="conversation-last-message-sidebar">
                        ${conv.last_message ? this.escapeHtml(conv.last_message.substring(0, 50)) : 'No messages yet'}
                    </div>
                    ${this.renderParticipantInfo(participant)}
                </div>
                <div class="conversation-meta-sidebar">
                    <div class="conversation-time-sidebar">${this.formatTime(conv.last_message_at)}</div>
                    ${unreadBadge}
                </div>
            </div>
        `;
    }

    /**
     * Get conversation display name
     */
    getConversationDisplayName(conv) {
        if (conv.subject) return conv.subject;
        if (conv.participant) {
            return `${conv.participant.firstname || ''} ${conv.participant.lastname || ''}`.trim();
        }
        return `Conversation #${conv.id}`;
    }

    /**
     * Get participant avatar (profile picture or initials fallback)
     */
    getInitials(participant) {
        if (!participant) return '<div class="avatar-fallback">?</div>';
        
        // Check if participant has profile picture
        if (participant.profile_picture) {
            const profileUrl = `${this.config.baseUrl}/uploads/profile_pictures/${participant.profile_picture}`;
            return `<img src="${profileUrl}" alt="${participant.firstname} ${participant.lastname}" class="avatar-image" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="avatar-fallback" style="display: none;">${this.getInitialsFallback(participant)}</div>`;
        }
        
        // Fallback to initials
        return `<div class="avatar-fallback">${this.getInitialsFallback(participant)}</div>`;
    }

    /**
     * Get initials fallback for avatar
     */
    getInitialsFallback(participant) {
        if (!participant) return '?';
        const first = participant.firstname ? participant.firstname[0] : '';
        const last = participant.lastname ? participant.lastname[0] : '';
        return first + last;
    }

    /**
     * Render participant info
     */
    renderParticipantInfo(participant) {
        if (!participant || (!participant.firstname && !participant.lastname)) return '';
        const name = `${participant.firstname || ''} ${participant.lastname || ''}`.trim();
        return `<div class="conversation-participant-sidebar text-muted small">with ${this.escapeHtml(name)}</div>`;
    }

    /**
     * Open specific conversation
     */
    openConversation(conversationId, subject, participant) {
        this.state.currentConversationId = conversationId;
        this.state.currentParticipant = participant;

        // Show chat messages area
        this.showChatArea();
        this.updateConversationTitle(subject, participant);
        this.loadConversationMessages(conversationId);
    }

    /**
     * Show chat area and hide conversations list
     */
    showChatArea() {
        const conversationsList = document.getElementById('conversationsListSidebar');
        const chatMessages = document.getElementById('chatMessagesSidebar');
        const chatInput = document.getElementById('chatInputSidebar');

        if (conversationsList) conversationsList.style.display = 'none';
        if (chatMessages) chatMessages.style.display = 'flex';
        if (chatInput) chatInput.style.display = 'block';
    }

    /**
     * Update conversation title
     */
    updateConversationTitle(subject, participant) {
        const titleElement = document.getElementById('conversationTitleSidebar');
        if (!titleElement) return;

        let title = subject;
        if (participant && participant.firstname && participant.lastname) {
            const participantName = `${participant.firstname} ${participant.lastname}`.trim();
            if (!subject.includes(participantName)) {
                title = `${subject} - ${participantName}`;
            }
        }
        titleElement.textContent = title;
    }

    /**
     * Load messages for a conversation
     */
    async loadConversationMessages(conversationId, page = 1, append = false) {
        try {
            const response = await fetch(
                `${this.config.baseUrl}/chat/conversations/${conversationId}/messages?page=${page}&per_page=20`,
                { headers: { 'Accept': 'application/json' } }
            );
            const data = await response.json();

            if (data.success) {
                this.displayMessages(data.messages || [], data.pagination || {}, append);
                // Refresh conversations list
                this.loadConversations();
            } else {
                console.error('Failed to load messages:', data.message);
                this.showNotification('Failed to load messages: ' + (data.message || 'Unknown error'), 'error');
            }
        } catch (error) {
            console.error('Failed to load messages:', error);
            this.showNotification('Failed to load messages: ' + error.message, 'error');
        }
    }

    /**
     * Display messages in chat area
     */
    displayMessages(messages, pagination = {}, append = false) {
        const container = document.getElementById('chatMessagesContentSidebar');
        if (!container) return;

        if (!append) {
            container.innerHTML = '';
        }

        if (messages.length === 0) {
            container.innerHTML = `
                <div class="text-center py-4">
                    <i class="fas fa-comment-slash text-muted mb-2" style="font-size: 2rem;"></i>
                    <p class="text-muted">No messages yet</p>
                </div>
            `;
            return;
        }

        const messagesHtml = messages.map(message => this.renderMessage(message)).join('');
        container.innerHTML += messagesHtml;

        if (!append) {
            this.scrollToBottom();
        }
    }

    /**
     * Render individual message
     */
    renderMessage(message) {
        const isOwn = message.sender_id == this.config.userId;
        const time = this.formatTime(message.created_at);
        const attachments = this.renderAttachments(message.attachments || []);

        return `
            <div class="message-item ${isOwn ? 'sent' : 'received'}">
                <div class="message-bubble">
                    <div class="message-content">${this.escapeHtml(message.body || '')}</div>
                    ${attachments}
                    <div class="message-time">${time}</div>
                </div>
            </div>
        `;
    }

    /**
     * Render message attachments
     */
    renderAttachments(attachments) {
        if (!attachments || attachments.length === 0) return '';

        return attachments.map(attachment => `
            <div class="attachment-preview">
                <i class="fas fa-paperclip attachment-icon"></i>
                <div class="attachment-info">
                    <div class="attachment-name">${this.escapeHtml(attachment.original_name || 'File')}</div>
                    <div class="attachment-size">${this.formatFileSize(attachment.size || 0)}</div>
                </div>
                <a href="${attachment.url}" class="attachment-download" download>
                    <i class="fas fa-download"></i>
                </a>
            </div>
        `).join('');
    }




    /**
     * Add context menu to conversations
     * Note: Right-click functionality removed as per requirements
     */

    /**
     * Back to conversations list
     */
    backToConversations() {
        const conversationsList = document.getElementById('conversationsListSidebar');
        const chatMessages = document.getElementById('chatMessagesSidebar');
        const chatInput = document.getElementById('chatInputSidebar');

        if (conversationsList) conversationsList.style.display = 'block';
        if (chatMessages) chatMessages.style.display = 'none';
        if (chatInput) chatInput.style.display = 'none';

        this.state.currentConversationId = null;
        this.state.currentParticipant = null;
    }

    /**
     * Handle send message form
     */
    handleSendMessage(event) {
        event.preventDefault();
        if (!this.state.currentConversationId) return;

        const input = document.getElementById('chatMessageInput');
        const fileInput = document.getElementById('chatFileInput');
        
        if (fileInput.files.length > 0) {
            this.sendMessageWithFiles();
        } else {
            this.sendTextMessage(input.value.trim());
        }
        
        input.value = '';
        fileInput.value = '';
    }

    /**
     * Send text message
     */
    async sendTextMessage(message) {
        if (!message || !this.state.currentConversationId) return;

        try {
            const response = await fetch(
                `${this.config.baseUrl}/chat/conversations/${this.state.currentConversationId}/messages`,
                {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ body: message, type: 'text' })
                }
            );

            const data = await response.json();
            if (data.success) {
                this.loadConversationMessages(this.state.currentConversationId);
                this.loadConversations(); // Refresh conversations
            } else {
                this.showNotification('Failed to send message: ' + (data.message || 'Unknown error'), 'error');
            }
        } catch (error) {
            console.error('Failed to send message:', error);
            this.showNotification('Failed to send message: ' + error.message, 'error');
        }
    }

    /**
     * Send message with files
     */
    async sendMessageWithFiles() {
        if (!this.state.currentConversationId) return;

        const fileInput = document.getElementById('chatFileInput');
        const formData = new FormData();
        
        for (let file of fileInput.files) {
            formData.append('files[]', file);
        }
        formData.append('conversation_id', this.state.currentConversationId);

        try {
            const response = await fetch(`${this.config.baseUrl}/chat/upload`, {
                method: 'POST',
                body: formData
            });

            const data = await response.json();
            if (data.success) {
                this.loadConversationMessages(this.state.currentConversationId);
                this.loadConversations();
            } else {
                this.showNotification('Failed to send files: ' + (data.message || 'Unknown error'), 'error');
            }
        } catch (error) {
            console.error('Failed to send files:', error);
            this.showNotification('Failed to send files: ' + error.message, 'error');
        }
    }

    /**
     * Handle search input
     */
    handleSearch(event) {
        const query = event.target.value.toLowerCase();
        const conversations = document.querySelectorAll('.conversation-item-sidebar');
        
        conversations.forEach(conv => {
            const text = conv.textContent.toLowerCase();
            conv.style.display = text.includes(query) ? 'flex' : 'none';
        });
    }


    /**
     * Load participants (for new conversation modal)
     */
    async loadParticipants() {
        try {
            const response = await fetch(`${this.config.baseUrl}/chat/${this.config.userRole === 'owner' ? 'assessors' : 'owners'}`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await response.json();

            if (data.success) {
                this.state.participants = data.participants || [];
                this.updateParticipantsSelect();
            }
        } catch (error) {
            console.error('Failed to load participants:', error);
        }
    }

    /**
     * Update participants select dropdown
     */
    updateParticipantsSelect() {
        const select = document.getElementById(`${this.config.userRole === 'owner' ? 'assessor' : 'owner'}SelectSidebar`);
        if (!select) return;

        select.innerHTML = '<option value="">Choose a participant...</option>';
        this.state.participants.forEach(participant => {
            const option = document.createElement('option');
            option.value = participant.user_id;
            option.textContent = `${participant.firstname} ${participant.lastname}`.trim();
            select.appendChild(option);
        });
    }

    /**
     * Show new conversation modal
     */
    showNewConversationModal() {
        const modal = document.getElementById('newConversationModalSidebar');
        if (modal) {
            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
        }
    }

    /**
     * Scroll to bottom of messages
     */
    scrollToBottom() {
        const container = document.getElementById('chatMessagesContentSidebar');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    }

    /**
     * Show notification
     */
    showNotification(message, type = 'info') {
        // This would integrate with your existing notification system
        console.log(`Notification [${type}]:`, message);
    }

    /**
     * Format time
     */
    formatTime(dateString) {
        if (!dateString) return '';
        const date = new Date(dateString);
        return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    /**
     * Format file size
     */
    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    /**
     * Escape HTML
     */
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    /**
     * Update unread badge in main UI (throttled to prevent excessive API calls)
     */
    async updateUnreadBadge() {
        // Throttle badge updates to prevent excessive API calls
        const now = Date.now();
        if (this.lastBadgeUpdate && (now - this.lastBadgeUpdate) < 5000) {
            return; // Skip update if less than 5 seconds since last update
        }
        this.lastBadgeUpdate = now;
        try {
            // Updating unread badge
            const response = await fetch(`${this.config.baseUrl}/chat/unread-count`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await response.json();

            // Unread count response

            if (data.success) {
                const unreadCount = data.unread_count || 0;
                const badge = document.getElementById('messagesUnreadBadge');
                // Badge element and unread count
                
                if (badge) {
                    if (unreadCount > 0) {
                        badge.textContent = unreadCount;
                        badge.classList.remove('visually-hidden');
                        // Badge shown with count
                    } else {
                        badge.classList.add('visually-hidden');
                        // Badge hidden
                    }
                } else {
                    console.error('❌ Badge element not found!');
                }
            }
        } catch (error) {
            console.error('❌ Failed to update unread badge:', error);
        }
    }

    /**
     * Mark conversation as read
     */
    async markAsRead(conversationId) {
        try {
            const response = await fetch(`${this.config.baseUrl}/chat/conversations/${conversationId}/read`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });

            if (response.ok) {
                // Update UI immediately
                const conversationElement = document.querySelector(`[data-conversation-id="${conversationId}"]`);
                if (conversationElement) {
                    conversationElement.classList.remove('unread');
                    const badge = conversationElement.querySelector('.unread-badge-sidebar');
                    if (badge) {
                        badge.remove();
                    }
                }
                
                // Refresh conversations and update badge
                this.loadConversations();
            }
        } catch (error) {
            console.error('Failed to mark as read:', error);
        }
    }

    /**
     * Cleanup resources
     */
    destroy() {
        if (this.ws) {
            this.ws.close();
        }
        this.observers.forEach(observer => observer.disconnect());
        this.observers.clear();
    }
}

// Export for use in other modules
window.ChatSystem = ChatSystem;
