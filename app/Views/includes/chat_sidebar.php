<!-- Chat Sidebar Dropdown for Assessor -->
<div class="chat-sidebar-dropdown chat-sidebar-assessor" id="chatSidebarDropdown">
    <div class="chat-sidebar-header">
        <div class="d-flex align-items-center justify-content-between">
            <h6 class="mb-0">
                <i class="fas fa-comment-dots me-2"></i>Chat with Property Owners
            </h6>
            <div class="chat-sidebar-actions">
                <button class="btn btn-sm btn-outline-primary" id="newConversationBtn" title="New Conversation">
                    <i class="fas fa-plus"></i>
                </button>
                <button class="btn btn-sm btn-outline-secondary" id="refreshChatBtn" title="Refresh">
                    <i class="fas fa-sync-alt"></i>
                </button>
                <button class="btn btn-sm btn-outline-secondary" id="closeChatSidebarBtn" title="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <!-- Search -->
        <div class="chat-search-sidebar mt-3">
            <div class="input-group input-group-sm">
                <span class="input-group-text">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" class="form-control" id="conversationSearchSidebar"
                    placeholder="Search conversations...">
            </div>
        </div>
    </div>

    <div class="chat-sidebar-content">
        <!-- Conversations List -->
        <div class="chat-conversations-sidebar" id="conversationsListSidebar">
            <div class="text-center py-3">
                <div class="spinner-border spinner-border-sm text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="text-muted small mt-2">Loading conversations...</p>
            </div>
        </div>

        <!-- Selected Conversation Messages -->
        <div class="chat-messages-sidebar" id="chatMessagesSidebar" style="display: none;">
            <div class="chat-messages-header">
                <button class="btn btn-sm btn-outline-secondary" id="backToConversationsBtn">
                    <i class="fas fa-arrow-left me-1"></i>Back
                </button>
                <div class="conversation-title" id="conversationTitleSidebar">Conversation</div>
                <button class="btn btn-sm btn-outline-info" id="conversationInfoBtn" title="Conversation Details">
                    <i class="fas fa-info-circle"></i>
                </button>
            </div>

            <div class="chat-messages-content" id="chatMessagesContentSidebar">
                <div class="text-center py-4">
                    <i class="fas fa-comment-dots fa-2x text-muted mb-2"></i>
                    <p class="text-muted">Select a conversation to view messages</p>
                </div>
                <button class="scroll-to-bottom-btn" id="scrollToBottomBtn" title="Scroll to bottom">
                    <i class="fas fa-arrow-down"></i>
                </button>
            </div>

            <div class="chat-input-sidebar" id="chatInputSidebar" style="display: none;">
                <div class="input-group input-group-sm">
                    <textarea class="form-control" id="messageInputSidebar" placeholder="Type your message..."
                        rows="1"></textarea>
                    <button class="btn btn-outline-secondary" type="button" id="attachBtnSidebar" title="Attach File">
                        <i class="fas fa-paperclip"></i>
                    </button>
                    <button class="btn btn-primary" type="button" id="sendBtnSidebar" title="Send Message">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
                <input type="file" id="fileInputSidebar" style="display: none;" multiple>
            </div>
        </div>
    </div>
</div>

<!-- New Conversation Modal (for assessors) -->
<div class="modal fade" id="newConversationModalSidebar" tabindex="-1"
    aria-labelledby="newConversationModalSidebarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="newConversationModalSidebarLabel">
                    <i class="fas fa-plus-circle me-2"></i>Start New Conversation
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="ownerSelectSidebar" class="form-label">Select Property Owner:</label>
                    <select class="form-select" id="ownerSelectSidebar">
                        <option value="">Choose an owner...</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="conversationSubjectSidebar" class="form-label">Subject:</label>
                    <input type="text" class="form-control" id="conversationSubjectSidebar"
                        placeholder="Enter conversation subject...">
                </div>
                <div class="mb-3">
                    <label for="contextTypeSidebar" class="form-label">Context:</label>
                    <select class="form-select" id="contextTypeSidebar">
                        <option value="general">General Inquiry</option>
                        <option value="transaction">Transaction Related</option>
                        <option value="appointment">Appointment Related</option>
                        <option value="property">Property Related</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="initialMessageSidebar" class="form-label">Initial Message:</label>
                    <textarea class="form-control" id="initialMessageSidebar" rows="3"
                        placeholder="Type your initial message..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="createConversationBtnSidebar">Start
                    Conversation</button>
            </div>
        </div>
    </div>
</div>

<!-- Conversation Details Modal -->
<div class="modal fade" id="conversationDetailsModal" tabindex="-1" aria-labelledby="conversationDetailsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="conversationDetailsModalLabel">
                    <i class="fas fa-info-circle me-2"></i>Conversation Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">Conversation Information</h6>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Subject:</label>
                            <p id="conversationSubject" class="form-control-plaintext"></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Context:</label>
                            <p id="conversationContext" class="form-control-plaintext"></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Created:</label>
                            <p id="conversationCreated" class="form-control-plaintext"></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Last Activity:</label>
                            <p id="conversationLastActivity" class="form-control-plaintext"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">Property Owner Information</h6>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Owner:</label>
                            <p id="conversationOwner" class="form-control-plaintext"></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email:</label>
                            <p id="conversationEmail" class="form-control-plaintext"></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Phone:</label>
                            <p id="conversationPhone" class="form-control-plaintext"></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Address:</label>
                            <p id="conversationAddress" class="form-control-plaintext"></p>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-12">
                        <h6 class="text-muted mb-3">Statistics</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-light rounded">
                                    <h4 class="text-primary mb-1" id="totalMessages">0</h4>
                                    <small class="text-muted">Total Messages</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-light rounded">
                                    <h4 class="text-success mb-1" id="totalAttachments">0</h4>
                                    <small class="text-muted">Attachments</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3 bg-light rounded">
                                    <h4 class="text-warning mb-1" id="unreadMessages">0</h4>
                                    <small class="text-muted">Unread</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger" id="deleteConversationBtn">
                    <i class="fas fa-trash me-1"></i>Delete Conversation
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden File Input -->
<input type="file" id="fileInputSidebar" style="display: none;" multiple accept=".pdf,.doc,.docx,.jpeg,.jpg,.png">