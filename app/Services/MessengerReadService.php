<?php

namespace App\Services;

use App\Models\MessageModel;
use App\Models\ReadReceiptModel;
use App\Models\ConversationModel;
use App\Models\ConversationParticipantModel;

/**
 * Messenger-style Read Service
 * Handles read/unread status like modern messaging apps
 */
class MessengerReadService
{
    protected $messageModel;
    protected $readReceiptModel;
    protected $conversationModel;
    protected $participantModel;

    public function __construct()
    {
        $this->messageModel = new MessageModel();
        $this->readReceiptModel = new ReadReceiptModel();
        $this->conversationModel = new ConversationModel();
        $this->participantModel = new ConversationParticipantModel();
    }

    /**
     * Mark conversation as read (Messenger-style)
     * Updates last_read_message_id and creates read receipts
     */
    public function markConversationAsRead(int $conversationId, int $userId): bool
    {
        try {
            // Get the latest message in the conversation
            $latestMessage = $this->messageModel
                ->where('conversation_id', $conversationId)
                ->where('is_deleted', 0)
                ->orderBy('created_at', 'DESC')
                ->first();

            if (!$latestMessage) {
                return true; // No messages to mark as read
            }

            // Update last_read_message_id in conversation_participants
            $this->participantModel->updateLastReadMessage(
                $conversationId,
                $userId,
                $latestMessage['id']
            );

            // Get all unread messages for this user in this conversation
            $unreadMessages = $this->getUnreadMessages($conversationId, $userId);

            if (!empty($unreadMessages)) {
                // Create read receipts for all unread messages
                $this->readReceiptModel->markMessagesAsRead(
                    array_column($unreadMessages, 'id'),
                    $userId
                );

                // Update message status to 'read' for messages sent by others
                foreach ($unreadMessages as $message) {
                    if ($message['sender_id'] != $userId) {
                        $this->messageModel->markAsRead($message['id']);
                    }
                }
            }

            // Update conversation unread count
            $this->updateConversationUnreadCount($conversationId);

            return true;

        } catch (\Exception $e) {
            log_message('error', 'Mark conversation as read error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get unread messages for a user in a conversation
     */
    public function getUnreadMessages(int $conversationId, int $userId): array
    {
        return $this->messageModel
            ->select('messages.*')
            ->join('message_read_receipts r', 'messages.id = r.message_id AND r.user_id = ' . $userId, 'left')
            ->where('messages.conversation_id', $conversationId)
            ->where('messages.sender_id !=', $userId)
            ->where('messages.is_deleted', 0)
            ->where('r.id IS NULL')
            ->findAll();
    }

    /**
     * Get unread count for a conversation
     */
    public function getUnreadCount(int $conversationId, int $userId): int
    {
        $result = $this->messageModel
            ->select('COUNT(*) as unread_count')
            ->join('message_read_receipts r', 'messages.id = r.message_id AND r.user_id = ' . $userId, 'left')
            ->where('messages.conversation_id', $conversationId)
            ->where('messages.sender_id !=', $userId)
            ->where('messages.is_deleted', 0)
            ->where('r.id IS NULL')
            ->get()
            ->getRow();

        return (int) ($result->unread_count ?? 0);
    }

    /**
     * Get total unread count for a user across all conversations
     */
    public function getTotalUnreadCount(int $userId): int
    {
        $result = $this->messageModel
            ->select('COUNT(*) as total_unread')
            ->join('message_read_receipts r', 'messages.id = r.message_id AND r.user_id = ' . $userId, 'left')
            ->join('conversation_participants cp', 'messages.conversation_id = cp.conversation_id')
            ->where('cp.user_id', $userId)
            ->where('messages.sender_id !=', $userId)
            ->where('messages.is_deleted', 0)
            ->where('r.id IS NULL')
            ->get()
            ->getRow();

        return (int) ($result->total_unread ?? 0);
    }

    /**
     * Update conversation unread count (cached for performance)
     */
    public function updateConversationUnreadCount(int $conversationId): void
    {
        // Get all participants
        $participants = $this->participantModel->where('conversation_id', $conversationId)->findAll();

        foreach ($participants as $participant) {
            $unreadCount = $this->getUnreadCount($conversationId, $participant['user_id']);

            // Update the cached unread count in conversations table
            $this->conversationModel
                ->where('id', $conversationId)
                ->set('unread_count', $unreadCount)
                ->update();
        }
    }

    /**
     * Mark message as delivered (when recipient is online)
     */
    public function markMessageAsDelivered(int $messageId): bool
    {
        return $this->messageModel->markAsDelivered($messageId);
    }

    /**
     * Get message read status for display
     */
    public function getMessageReadStatus(int $messageId, int $senderId): array
    {
        $message = $this->messageModel->find($messageId);
        if (!$message) {
            return ['status' => 'unknown', 'read_by' => []];
        }

        // Get all participants except sender
        $participants = $this->participantModel
            ->where('conversation_id', $message['conversation_id'])
            ->where('user_id !=', $senderId)
            ->findAll();

        $readBy = [];
        foreach ($participants as $participant) {
            if ($this->readReceiptModel->isMessageRead($messageId, $participant['user_id'])) {
                $readBy[] = $participant['user_id'];
            }
        }

        $status = 'sent';
        if ($message['status'] === 'delivered') {
            $status = 'delivered';
        } elseif ($message['status'] === 'read' || !empty($readBy)) {
            $status = 'read';
        }

        return [
            'status' => $status,
            'read_by' => $readBy,
            'total_recipients' => count($participants)
        ];
    }

    /**
     * Get conversations with unread counts (optimized)
     */
    public function getConversationsWithUnreadCounts(int $userId, int $limit = 50, int $offset = 0): array
    {
        return $this->conversationModel->getUserConversations($userId, $limit, $offset);
    }
}
