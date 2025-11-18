<?php
/**
 * Refactored Chat System for Owner Dashboard
 * This replaces the large inline JavaScript in owner.php
 */
?>

<!-- Chat System Module -->
<script src="<?= base_url('public/asset/js/modules/chat-system.js') ?>"></script>

<script>
    // Chat System Configuration and Initialization
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize Chat System
        window.chatSystem = new ChatSystem({
            baseUrl: '<?= base_url('owner/chat') ?>',
            userId: <?= $this->session->get('user_id') ?>,
            userRole: 'owner'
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

    // Legacy assessor functions (for new conversation modal)
    let assessors = [];

    async function loadAssessors() {
        try {
            const response = await fetch('<?= base_url('owner/chat/assessors') ?>', {
                headers: { 'Accept': 'application/json' }
            });
            const data = await response.json();

            if (data.success) {
                assessors = data.assessors || [];
                updateAssessorsList();
            }
        } catch (error) {
            console.error('Failed to load assessors:', error);
        }
    }

    function updateAssessorsList() {
        const container = document.getElementById('assessorsListSidebar');
        if (!container) return;

        if (assessors.length === 0) {
            container.innerHTML = '<div class="text-center py-3"><p class="text-muted">No assessors available</p></div>';
            return;
        }

        container.innerHTML = assessors.map(assessor => `
        <div class="assessor-item" onclick="startConversationWithAssessor(${assessor.user_id}, '${escapeHtml(assessor.firstname + ' ' + assessor.lastname)}', ${JSON.stringify(assessor).replace(/"/g, '&quot;')})">
            <div class="assessor-avatar">
                ${(assessor.firstname?.[0] || '') + (assessor.lastname?.[0] || '')}
            </div>
            <div class="assessor-info">
                <div class="assessor-name">${escapeHtml(assessor.firstname + ' ' + assessor.lastname)}</div>
                <div class="assessor-position">${escapeHtml(assessor.position || 'Assessor')}</div>
                <div class="assessor-department">${escapeHtml(assessor.department || 'Assessment Department')}</div>
            </div>
            <div class="assessor-status">
                <div class="status-indicator" title="Online"></div>
            </div>
        </div>
    `).join('');
    }

    function startConversationWithAssessor(assessorId, assessorName, assessorData) {
        // Populate the new conversation modal
        document.getElementById('assessorSelectSidebar').value = assessorId;
        document.getElementById('conversationSubjectSidebar').value = `Chat with ${assessorName}`;

        // Show the modal
        const modal = new bootstrap.Modal(document.getElementById('newConversationModalSidebar'));
        modal.show();
    }

    // Search functionality
    function searchAssessors() {
        const searchInput = document.getElementById('assessorSearchSidebar');
        const searchTerm = searchInput.value.toLowerCase();
        const assessorItems = document.querySelectorAll('.assessor-item');

        assessorItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            item.style.display = text.includes(searchTerm) ? 'flex' : 'none';
        });
    }

    // New conversation form handling
    async function createNewConversation() {
        const assessorId = document.getElementById('assessorSelectSidebar').value;
        const subject = document.getElementById('conversationSubjectSidebar').value.trim();

        if (!assessorId || !subject) {
            showNotification('Please select an assessor and enter a subject', 'error');
            return;
        }

        try {
            const response = await fetch('<?= base_url('owner/chat/conversations') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    assessor_id: assessorId,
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
                document.getElementById('assessorSelectSidebar').value = '';
                document.getElementById('conversationSubjectSidebar').value = '';
            } else {
                showNotification('Failed to create conversation: ' + (data.message || 'Unknown error'), 'error');
            }
        } catch (error) {
            console.error('Failed to create conversation:', error);
            showNotification('Failed to create conversation: ' + error.message, 'error');
        }
    }

    // Initialize assessors when modal is shown
    document.getElementById('newConversationModalSidebar').addEventListener('show.bs.modal', function () {
        loadAssessors();
    });

    // Auto-refresh conversations every 30 seconds
    setInterval(() => {
        if (chatSystem) {
            chatSystem.loadConversations();
        }
    }, 30000);
</script>