<?php

namespace App\Controllers;

use App\Models\ConversationModel;
use App\Models\ConversationParticipantModel;
use App\Models\MessageModel;
use App\Models\MessageAttachmentModel;
use App\Services\MessengerReadService;

class AssessorChatController extends BaseController
{
    protected $session;
    protected $conversationModel;
    protected $participantModel;
    protected $messageModel;
    protected $attachmentModel;
    protected $messengerReadService;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->conversationModel = new ConversationModel();
        $this->participantModel = new ConversationParticipantModel();
        $this->messageModel = new MessageModel();
        $this->attachmentModel = new MessageAttachmentModel();
        $this->messengerReadService = new MessengerReadService();
    }

    private function requireAssessor()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }
        return null;
    }

    public function conversations()
    {
        if ($resp = $this->requireAssessor())
            return $resp;
        $userId = (int) $this->session->get('user_id');
        $items = $this->conversationModel->getUserActiveConversations($userId, 100, 0);

        // Add participant information for each conversation
        foreach ($items as &$item) {

            $participants = $this->conversationModel->getParticipants($item['id']);
            foreach ($participants as $p) {
                if ($p['user_id'] != $userId) {
                    // Get user info for the other participant (using secure method)
                    $userModel = new \App\Models\UserModel();
                    $user = $userModel->getSafeUserData($p['user_id']);
                    $item['participant'] = $user;
                    break;
                }
            }
        }

        return $this->response->setJSON(['success' => true, 'conversations' => $items]);
    }

    /**
     * Mark conversation as read
     */
    public function markRead($conversationId)
    {
        if ($resp = $this->requireAssessor())
            return $resp;

        $userId = (int) $this->session->get('user_id');

        // Check if user is participant
        $isParticipant = $this->participantModel
            ->where('conversation_id', (int) $conversationId)
            ->where('user_id', $userId)
            ->first();

        if (!$isParticipant) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Forbidden']);
        }

        $success = $this->messengerReadService->markConversationAsRead((int) $conversationId, $userId);

        if ($success) {
            return $this->response->setJSON(['success' => true, 'message' => 'Conversation marked as read']);
        } else {
            return $this->response->setStatusCode(500)->setJSON(['success' => false, 'message' => 'Failed to mark as read']);
        }
    }

    /**
     * Get unread count for all conversations
     */
    public function getUnreadCount()
    {
        if ($resp = $this->requireAssessor())
            return $resp;

        $userId = (int) $this->session->get('user_id');
        $unreadCount = $this->messengerReadService->getTotalUnreadCount($userId);

        return $this->response->setJSON(['success' => true, 'unread_count' => $unreadCount]);
    }

    public function createConversation()
    {
        if ($resp = $this->requireAssessor())
            return $resp;
        $userId = (int) $this->session->get('user_id');

        // Handle both JSON and form data
        $jsonData = $this->request->getJSON(true) ?: [];
        $subject = $this->request->getPost('subject') ?: $jsonData['subject'] ?? null;
        $contextType = $this->request->getPost('context_type') ?: $jsonData['context_type'] ?? 'general';
        $contextId = $this->request->getPost('context_id') ?: $jsonData['context_id'] ?? null;
        $ownerId = (int) ($this->request->getPost('owner_id') ?: $jsonData['owner_id'] ?? 0);
        $initialMessage = $this->request->getPost('initial_message') ?: $jsonData['initial_message'] ?? '';

        if (!$subject) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Subject is required']);
        }

        try {
            $conversationId = $this->conversationModel->createConversation([
                'subject' => $subject,
                'context_type' => $contextType,
                'context_id' => $contextId ?: null,
            ]);
            $this->participantModel->addParticipant($conversationId, $userId, 'assessor');
            if ($ownerId) {
                $this->participantModel->addParticipant($conversationId, $ownerId, 'owner');
            }

            // Send initial message if provided
            if ($initialMessage && trim($initialMessage) !== '') {
                $this->messageModel->sendMessage($conversationId, $userId, trim($initialMessage), 'text');
            }

            return $this->response->setJSON(['success' => true, 'conversation_id' => $conversationId]);
        } catch (\Exception $e) {
            log_message('error', 'Error creating conversation: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON(['success' => false, 'message' => 'Failed to create conversation']);
        }
    }

    public function messages($conversationId)
    {
        if ($resp = $this->requireAssessor())
            return $resp;
        $userId = (int) $this->session->get('user_id');

        // Check if conversation exists
        $conversation = $this->conversationModel->find((int) $conversationId);
        if (!$conversation) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Conversation not found']);
        }

        $isParticipant = $this->participantModel
            ->where('conversation_id', (int) $conversationId)
            ->where('user_id', $userId)
            ->first();
        if (!$isParticipant) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Forbidden']);
        }

        // Get pagination parameters
        $page = (int) $this->request->getGet('page') ?: 1;
        $perPage = (int) $this->request->getGet('per_page') ?: 20;

        // Validate pagination parameters
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage)); // Limit to 100 messages per page

        $result = $this->messageModel->getConversationMessagesWithPagination((int) $conversationId, $page, $perPage);

        // Mark conversation as read (Messenger-style)
        $this->messengerReadService->markConversationAsRead((int) $conversationId, $userId);

        return $this->response->setJSON([
            'success' => true,
            'messages' => $result['messages'],
            'pagination' => $result['pagination']
        ]);
    }

    public function sendMessage($conversationId)
    {
        if ($resp = $this->requireAssessor())
            return $resp;
        $userId = (int) $this->session->get('user_id');

        // Rate limiting check
        if ($this->isRateLimited($userId, 'send_message')) {
            return $this->response->setStatusCode(429)->setJSON(['success' => false, 'message' => 'Rate limit exceeded. Please wait before sending another message.']);
        }

        // Validate conversation ID
        if (!is_numeric($conversationId) || $conversationId <= 0) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Invalid conversation ID']);
        }

        $isParticipant = $this->participantModel
            ->where('conversation_id', (int) $conversationId)
            ->where('user_id', $userId)
            ->first();
        if (!$isParticipant) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Forbidden']);
        }

        // Handle both JSON and form data
        $body = $this->request->getPost('body') ?: $this->request->getJSON(true)['body'] ?? null;
        $type = $this->request->getPost('type') ?: $this->request->getJSON(true)['type'] ?? 'text';

        if (!$body || trim($body) === '') {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Message body is required']);
        }

        // Validate message length
        if (strlen(trim($body)) > 1000) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Message too long. Maximum 1000 characters allowed.']);
        }

        try {
            $messageId = $this->messageModel->sendMessage((int) $conversationId, $userId, trim($body), $type);
            return $this->response->setJSON(['success' => true, 'message_id' => $messageId]);
        } catch (\Exception $e) {
            log_message('error', 'Failed to send message: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON(['success' => false, 'message' => 'Internal server error']);
        }
    }


    public function upload()
    {
        if ($resp = $this->requireAssessor())
            return $resp;
        $userId = (int) $this->session->get('user_id');
        $conversationId = (int) $this->request->getPost('conversation_id');
        $messageText = $this->request->getPost('body'); // Optional text message

        // Validate conversation ID
        if (!$conversationId) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Conversation ID is required']);
        }

        $isParticipant = $this->participantModel
            ->where('conversation_id', $conversationId)
            ->where('user_id', $userId)
            ->first();
        if (!$isParticipant) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Forbidden']);
        }

        // Handle multiple files
        $files = $this->request->getFiles();
        $uploadedFiles = [];
        $messageIds = [];
        $errors = [];

        if (isset($files['files']) && is_array($files['files'])) {
            // Multiple files uploaded
            foreach ($files['files'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $result = $this->processFile($file, $conversationId, $userId, $messageText);
                    $uploadedFiles[] = $result;
                    if ($result['success'] && $result['message_id']) {
                        $messageIds[] = $result['message_id'];
                    } else {
                        $errors[] = $result['error'] ?? 'Unknown error processing file';
                    }
                } else {
                    $errors[] = 'Invalid file: ' . $file->getErrorString();
                }
            }
        } elseif (isset($files['file']) && $files['file']->isValid()) {
            // Single file uploaded (backward compatibility)
            $result = $this->processFile($files['file'], $conversationId, $userId, $messageText);
            $uploadedFiles[] = $result;
            if ($result['success'] && $result['message_id']) {
                $messageIds[] = $result['message_id'];
            } else {
                $errors[] = $result['error'] ?? 'Unknown error processing file';
            }
        } else {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'No valid files uploaded']);
        }

        if (empty($uploadedFiles)) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'No files were processed']);
        }

        // Check if any files were successfully uploaded
        $successfulUploads = array_filter($uploadedFiles, function ($file) {
            return $file['success'] ?? false;
        });

        if (empty($successfulUploads)) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'No files were successfully uploaded',
                'errors' => $errors
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message_ids' => $messageIds,
            'uploaded_files' => $uploadedFiles,
            'errors' => $errors
        ]);
    }

    private function processFile($file, $conversationId, $userId, $messageText = null)
    {
        try {
            // Get file information BEFORE moving the file
            $mimeType = $file->getMimeType();
            $fileSize = $file->getSize();
            $originalName = $file->getClientName();

            // Validate file
            if (!$file->isValid()) {
                return ['success' => false, 'error' => 'Invalid file: ' . $file->getErrorString()];
            }

            if ($file->hasMoved()) {
                return ['success' => false, 'error' => 'File has already been moved'];
            }

            // Validate file type - only allow docs, pdf, jpeg, and png
            $allowedTypes = [
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'image/jpeg',
                'image/png'
            ];

            if (!in_array($mimeType, $allowedTypes)) {
                return ['success' => false, 'error' => 'File type not allowed. Only PDF, DOC, DOCX, JPEG, and PNG files are permitted.'];
            }

            $safeName = $file->getRandomName();
            $baseUploadDir = FCPATH . 'uploads';
            $chatUploadDir = $baseUploadDir . DIRECTORY_SEPARATOR . 'chat';
            $targetDir = $chatUploadDir . DIRECTORY_SEPARATOR . $conversationId;

            // Ensure base uploads directory exists
            if (!is_dir($baseUploadDir)) {
                if (!@mkdir($baseUploadDir, 0775, true)) {
                    return ['success' => false, 'error' => 'Failed to create base upload directory'];
                }
            }

            // Ensure chat uploads directory exists
            if (!is_dir($chatUploadDir)) {
                if (!@mkdir($chatUploadDir, 0775, true)) {
                    return ['success' => false, 'error' => 'Failed to create chat upload directory'];
                }
            }

            // Ensure conversation-specific directory exists
            if (!is_dir($targetDir)) {
                if (!@mkdir($targetDir, 0775, true)) {
                    return ['success' => false, 'error' => 'Failed to create conversation upload directory'];
                }
            }

            if (!$file->move($targetDir, $safeName)) {
                return ['success' => false, 'error' => 'Failed to move file to upload directory'];
            }

            // Determine message type and content
            $isImage = $mimeType && str_starts_with($mimeType, 'image/');
            $messageType = $isImage ? 'image' : 'file';

            // Create message content
            $messageContent = $messageText ?
                $messageText . "\n\n📎 " . $originalName :
                "📎 " . $originalName;

            $messageId = $this->messageModel->sendMessage($conversationId, $userId, $messageContent, $messageType);

            // Add attachment record
            $attachmentId = $this->attachmentModel->insert([
                'message_id' => $messageId,
                'url' => base_url('uploads/chat/' . $conversationId . '/' . $safeName),
                'storage_path' => 'public/uploads/chat/' . $conversationId . '/' . $safeName,
                'mime' => $mimeType,
                'size' => $fileSize,
                'original_name' => $originalName,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            if (!$attachmentId) {
                return ['success' => false, 'error' => 'Failed to create attachment record'];
            }

            return [
                'success' => true,
                'message_id' => $messageId,
                'filename' => $originalName,
                'url' => base_url('uploads/chat/' . $conversationId . '/' . $safeName)
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'error' => 'File processing error: ' . $e->getMessage()];
        }
    }

    public function search()
    {
        if ($resp = $this->requireAssessor())
            return $resp;
        $userId = (int) $this->session->get('user_id');
        $q = trim((string) $this->request->getGet('q'));
        if ($q === '') {
            return $this->response->setJSON(['success' => true, 'results' => []]);
        }
        $results = $this->messageModel
            ->select('messages.*, conversations.context_type, conversations.context_id')
            ->join('conversations', 'conversations.id = messages.conversation_id')
            ->join('conversation_participants cp', 'cp.conversation_id = messages.conversation_id')
            ->where('cp.user_id', $userId)
            ->like('messages.body', $q)
            ->orderBy('messages.created_at', 'DESC')
            ->limit(50)
            ->findAll();
        return $this->response->setJSON(['success' => true, 'results' => $results]);
    }

    public function getOwners()
    {
        if ($resp = $this->requireAssessor())
            return $resp;

        $userModel = new \App\Models\UserModel();
        $owners = $userModel->where('role', 'owner')
            ->where('status', 'active')
            ->select('user_id, firstname, lastname, email')
            ->findAll();

        return $this->response->setJSON(['success' => true, 'owners' => $owners]);
    }

    public function getConversationDetails($conversationId)
    {
        if ($resp = $this->requireAssessor())
            return $resp;

        $userId = (int) $this->session->get('user_id');

        // Validate conversation ID
        if (!is_numeric($conversationId) || $conversationId <= 0) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Invalid conversation ID']);
        }

        // Check if conversation exists first
        $conversation = $this->conversationModel->find((int) $conversationId);
        if (!$conversation) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Conversation not found']);
        }

        // Check if user is participant
        $isParticipant = $this->participantModel
            ->where('conversation_id', (int) $conversationId)
            ->where('user_id', $userId)
            ->first();

        if (!$isParticipant) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Forbidden']);
        }

        // Get participant information
        $participants = $this->conversationModel->getParticipants((int) $conversationId);
        $ownerInfo = null;
        foreach ($participants as $p) {
            if ($p['user_id'] != $userId) {
                $userModel = new \App\Models\UserModel();
                $ownerInfo = $userModel->getSafeUserData($p['user_id']);
                break;
            }
        }

        // Get message statistics
        $totalMessages = $this->messageModel->where('conversation_id', (int) $conversationId)->countAllResults();
        $totalAttachments = $this->attachmentModel->join('messages', 'messages.id = message_attachments.message_id')
            ->where('messages.conversation_id', (int) $conversationId)
            ->countAllResults();

        return $this->response->setJSON([
            'success' => true,
            'conversation' => $conversation,
            'owner' => $ownerInfo,
            'statistics' => [
                'total_messages' => $totalMessages,
                'total_attachments' => $totalAttachments
            ]
        ]);
    }

    public function deleteConversation($conversationId)
    {
        if ($resp = $this->requireAssessor())
            return $resp;

        $userId = (int) $this->session->get('user_id');

        // Check if user is participant
        $isParticipant = $this->participantModel
            ->where('conversation_id', (int) $conversationId)
            ->where('user_id', $userId)
            ->first();

        if (!$isParticipant) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Forbidden']);
        }

        try {
            // Get all messages in this conversation
            $messages = $this->messageModel->where('conversation_id', (int) $conversationId)->findAll();

            // Delete all attachments
            foreach ($messages as $message) {
                $attachments = $this->attachmentModel->where('message_id', $message['id'])->findAll();
                foreach ($attachments as $attachment) {
                    // Delete physical file
                    $filePath = FCPATH . str_replace(base_url(), '', $attachment['url']);
                    if (file_exists($filePath)) {
                        @unlink($filePath);
                    }
                }
                // Delete attachment records
                $this->attachmentModel->where('message_id', $message['id'])->delete();
            }


            // Delete messages
            $this->messageModel->where('conversation_id', (int) $conversationId)->delete();

            // Delete participants
            $this->participantModel->where('conversation_id', (int) $conversationId)->delete();

            // Delete conversation
            $this->conversationModel->delete((int) $conversationId);

            return $this->response->setJSON(['success' => true, 'message' => 'Conversation deleted successfully']);

        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON(['success' => false, 'message' => 'Failed to delete conversation: ' . $e->getMessage()]);
        }
    }

    private function isRateLimited($userId, $action)
    {
        $cache = \Config\Services::cache();
        $key = "rate_limit_{$action}_{$userId}";
        $current = $cache->get($key);

        if ($current === null) {
            $cache->save($key, 1, 60); // 1 minute window
            return false;
        }

        if ($current >= 10) { // 10 messages per minute
            return true;
        }

        $cache->increment($key);
        return false;
    }


    /**
     * Archive a conversation
     */
    public function archiveConversation($conversationId)
    {
        if ($resp = $this->requireAssessor())
            return $resp;

        $userId = (int) $this->session->get('user_id');
        $success = $this->conversationModel->archiveConversation((int) $conversationId, $userId);

        if ($success) {
            return $this->response->setJSON(['success' => true, 'message' => 'Conversation archived successfully']);
        } else {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Failed to archive conversation']);
        }
    }

    /**
     * Unarchive a conversation
     */
    public function unarchiveConversation($conversationId)
    {
        if ($resp = $this->requireAssessor())
            return $resp;

        $userId = (int) $this->session->get('user_id');
        $success = $this->conversationModel->unarchiveConversation((int) $conversationId, $userId);

        if ($success) {
            return $this->response->setJSON(['success' => true, 'message' => 'Conversation unarchived successfully']);
        } else {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Failed to unarchive conversation']);
        }
    }

    /**
     * Get archived conversations
     */
    public function archivedConversations()
    {
        if ($resp = $this->requireAssessor())
            return $resp;

        $userId = (int) $this->session->get('user_id');
        $items = $this->conversationModel->getUserArchivedConversations($userId, 100, 0);

        // Add participant information for each conversation
        foreach ($items as &$item) {
            $participants = $this->conversationModel->getParticipants($item['id']);
            foreach ($participants as $p) {
                if ($p['user_id'] != $userId) {
                    $userModel = new \App\Models\UserModel();
                    $user = $userModel->getSafeUserData($p['user_id']);
                    $item['participant'] = $user;
                    break;
                }
            }
        }

        return $this->response->setJSON(['success' => true, 'conversations' => $items]);
    }

    /**
     * Soft delete a message
     */
    public function deleteMessage($messageId)
    {
        if ($resp = $this->requireAssessor())
            return $resp;

        $userId = (int) $this->session->get('user_id');
        $success = $this->messageModel->softDeleteMessage((int) $messageId, $userId);

        if ($success) {
            return $this->response->setJSON(['success' => true, 'message' => 'Message deleted successfully']);
        } else {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Failed to delete message']);
        }
    }
}


