<?php
/**
 * Refactored Chat System for Assessor Dashboard
 * This replaces the large inline JavaScript in assessor.php
 */
?>

<!-- Chat System Module -->
<script src="<?= base_url('public/asset/js/modules/chat-system.js') ?>"></script>

<script>
    // Chat System Configuration and Initialization
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize Chat System
        window.chatSystem = new ChatSystem({
            baseUrl: '<?= base_url('assessor/chat') ?>',
            userId: <?= $this->session->get('user_id') ?>,
            userRole: 'assessor'
        });

        // Legacy function compatibility - redirect to new system
        window.loadChatConversations = () => chatSystem.loadConversations();
        window.openChatConversation = (id, subject, participant) => chatSystem.openConversation(id, subject, participant);
        window.markAsRead = (id) => chatSystem.markAsRead(id);
        window.markAsUnread = (id) => chatSystem.markAsUnread(id);

        // Load initial data
        chatSystem.loadConversations();
        chatSystem.loadParticipants();
    });

    // Legacy notification system integration
    function showNotification(message, type = 'info') {
        // Integrate with existing notification system
        if (typeof window.showNotification === 'function') {
            window.showNotification(message, type);
        } else {
            console.log(`Notification [${type}]:`, message);
        }
    }

    // Legacy utility functions
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function formatTime(dateString) {
        if (!dateString) return '';
        const date = new Date(dateString);
        return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    // Legacy owner functions (for new conversation modal)
    let owners = [];

    async function loadOwners() {
        try {
            const response = await fetch('<?= base_url('assessor/chat/owners') ?>', {
                headers: { 'Accept': 'application/json' }
            });
            const data = await response.json();

            if (data.success) {
                owners = data.owners || [];
                updateOwnersList();
            }
        } catch (error) {
            console.error('Failed to load owners:', error);
        }
    }

    function updateOwnersList() {
        const container = document.getElementById('ownersListSidebar');
        if (!container) return;

        if (owners.length === 0) {
            container.innerHTML = '<div class="text-center py-3"><p class="text-muted">No owners available</p></div>';
            return;
        }

        container.innerHTML = owners.map(owner => `
        <div class="owner-item" onclick="startConversationWithOwner(${owner.user_id}, '${escapeHtml(owner.firstname + ' ' + owner.lastname)}', ${JSON.stringify(owner).replace(/"/g, '&quot;')})">
            <div class="owner-avatar">
                ${(owner.firstname?.[0] || '') + (owner.lastname?.[0] || '')}
            </div>
            <div class="owner-info">
                <div class="owner-name">${escapeHtml(owner.firstname + ' ' + owner.lastname)}</div>
                <div class="owner-email">${escapeHtml(owner.email || '')}</div>
                <div class="owner-phone">${escapeHtml(owner.phone || '')}</div>
            </div>
            <div class="owner-status">
                <div class="status-indicator" title="Online"></div>
            </div>
        </div>
    `).join('');
    }

    function startConversationWithOwner(ownerId, ownerName, ownerData) {
        // Populate the new conversation modal
        document.getElementById('ownerSelectSidebar').value = ownerId;
        document.getElementById('conversationSubjectSidebar').value = `Chat with ${ownerName}`;

        // Show the modal
        const modal = new bootstrap.Modal(document.getElementById('newConversationModalSidebar'));
        modal.show();
    }

    // Search functionality
    function searchOwners() {
        const searchInput = document.getElementById('ownerSearchSidebar');
        const searchTerm = searchInput.value.toLowerCase();
        const ownerItems = document.querySelectorAll('.owner-item');

        ownerItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            item.style.display = text.includes(searchTerm) ? 'flex' : 'none';
        });
    }

    // New conversation form handling
    async function createNewConversation() {
        const ownerId = document.getElementById('ownerSelectSidebar').value;
        const subject = document.getElementById('conversationSubjectSidebar').value.trim();

        if (!ownerId || !subject) {
            showNotification('Please select an owner and enter a subject', 'error');
            return;
        }

        try {
            const response = await fetch('<?= base_url('assessor/chat/conversations') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    owner_id: ownerId,
                    subject: subject
                })
            });

            const data = await response.json();
            if (data.success) {
                showNotification('Conversation created successfully', 'success');
                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('newConversationModalSidebar'));
                modal.hide();

                // Refresh conversations
                chatSystem.loadConversations();

                // Clear form
                document.getElementById('ownerSelectSidebar').value = '';
                document.getElementById('conversationSubjectSidebar').value = '';
            } else {
                showNotification('Failed to create conversation: ' + (data.message || 'Unknown error'), 'error');
            }
        } catch (error) {
            console.error('Failed to create conversation:', error);
            showNotification('Failed to create conversation: ' + error.message, 'error');
        }
    }

    // Initialize owners when modal is shown
    document.getElementById('newConversationModalSidebar').addEventListener('show.bs.modal', function () {
        loadOwners();
    });

    // Auto-refresh conversations every 30 seconds
    setInterval(() => {
        if (chatSystem) {
            chatSystem.loadConversations();
        }
    }, 30000);
</script>