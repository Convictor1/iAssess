<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ConversationModel;
use App\Models\MessageModel;
use App\Models\ReadReceiptModel;
use App\Models\ConversationParticipantModel;
use App\Services\ReadReceiptService;
use App\Services\ChatErrorHandler;

/**
 * Debug Chat Controller
 * Provides debugging tools for read/unread message functionality
 */
class DebugChatController extends BaseController
{
    protected $conversationModel;
    protected $messageModel;
    protected $readReceiptModel;
    protected $participantModel;
    protected $readReceiptService;

    public function __construct()
    {
        $this->conversationModel = new ConversationModel();
        $this->messageModel = new MessageModel();
        $this->readReceiptModel = new ReadReceiptModel();
        $this->participantModel = new ConversationParticipantModel();
        $this->readReceiptService = new ReadReceiptService();
    }

    /**
     * Debug dashboard - Main debugging interface
     */
    public function index()
    {
        // Only allow in development environment
        $environment = defined('ENVIRONMENT') ? ENVIRONMENT : 'production';
        if ($environment !== 'development') {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Debug tools only available in development environment. Current environment: ' . $environment
            ]);
        }

        $data = [
            'title' => 'Chat System Debug Dashboard',
            'conversations' => $this->getConversationStats(),
            'users' => $this->getUserStats(),
            'recent_activity' => $this->getRecentActivity()
        ];

        return view('debug/chat_debug', $data);
    }

    /**
     * Debug specific conversation
     */
    public function conversation($conversationId = null)
    {
        $environment = defined('ENVIRONMENT') ? ENVIRONMENT : 'production';
        if ($environment !== 'development') {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Debug tools only available in development environment. Current environment: ' . $environment
            ]);
        }

        if (!$conversationId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Conversation ID required'
            ]);
        }

        $data = [
            'conversation' => $this->getConversationDetails($conversationId),
            'messages' => $this->getConversationMessages($conversationId),
            'participants' => $this->getConversationParticipants($conversationId),
            'read_receipts' => $this->getConversationReadReceipts($conversationId),
            'unread_analysis' => $this->analyzeUnreadMessages($conversationId)
        ];

        return $this->response->setJSON([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Debug user's read status across all conversations
     */
    public function user($userId = null)
    {
        if (ENVIRONMENT !== 'development') {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Debug tools only available in development environment'
            ]);
        }

        if (!$userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User ID required'
            ]);
        }

        $data = [
            'user' => $this->getUserDetails($userId),
            'conversations' => $this->getUserConversations($userId),
            'total_unread' => $this->readReceiptService->getTotalUnreadCount($userId),
            'read_receipts' => $this->getUserReadReceipts($userId),
            'unread_breakdown' => $this->getUserUnreadBreakdown($userId)
        ];

        return $this->response->setJSON([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Test read receipt operations
     */
    public function testReadReceipts($conversationId = null, $userId = null)
    {
        if (ENVIRONMENT !== 'development') {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Debug tools only available in development environment'
            ]);
        }

        if (!$conversationId || !$userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Conversation ID and User ID required'
            ]);
        }

        $results = [];

        // Test 1: Get initial unread count
        $initialUnread = $this->readReceiptService->getUnreadCount($conversationId, $userId);
        $results['initial_unread_count'] = $initialUnread;

        // Test 2: Mark as read
        $markReadResult = $this->readReceiptService->markConversationAsRead($conversationId, $userId);
        $results['mark_as_read_success'] = $markReadResult;

        $afterReadUnread = $this->readReceiptService->getUnreadCount($conversationId, $userId);
        $results['unread_count_after_read'] = $afterReadUnread;

        // Test 3: Mark as unread
        $markUnreadResult = $this->readReceiptService->markConversationAsUnread($conversationId, $userId);
        $results['mark_as_unread_success'] = $markUnreadResult;

        $afterUnreadUnread = $this->readReceiptService->getUnreadCount($conversationId, $userId);
        $results['unread_count_after_unread'] = $afterUnreadUnread;

        // Test 4: Verify consistency
        $results['consistency_check'] = $this->verifyReadReceiptConsistency($conversationId, $userId);

        return $this->response->setJSON([
            'success' => true,
            'conversation_id' => $conversationId,
            'user_id' => $userId,
            'test_results' => $results
        ]);
    }

    /**
     * Debug WebSocket connection and messages
     */
    public function websocket($userId = null)
    {
        $environment = defined('ENVIRONMENT') ? ENVIRONMENT : 'production';
        if ($environment !== 'development') {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Debug tools only available in development environment. Current environment: ' . $environment
            ]);
        }

        $data = [
            'websocket_status' => $this->checkWebSocketStatus(),
            'recent_messages' => $this->getRecentWebSocketMessages($userId),
            'connection_logs' => $this->getWebSocketLogs($userId),
            'message_queue' => $this->getMessageQueueStatus()
        ];

        return $this->response->setJSON([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Generate debug report
     */
    public function report()
    {
        if (ENVIRONMENT !== 'development') {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Debug tools only available in development environment'
            ]);
        }

        $report = [
            'timestamp' => date('Y-m-d H:i:s'),
            'environment' => ENVIRONMENT,
            'database_status' => $this->checkDatabaseStatus(),
            'chat_tables_status' => $this->checkChatTablesStatus(),
            'read_receipt_analysis' => $this->analyzeReadReceipts(),
            'conversation_stats' => $this->getConversationStats(),
            'user_stats' => $this->getUserStats(),
            'performance_metrics' => $this->getPerformanceMetrics(),
            'error_logs' => $this->getRecentErrorLogs()
        ];

        return $this->response->setJSON([
            'success' => true,
            'report' => $report
        ]);
    }

    /**
     * Clear debug data (for testing)
     */
    public function clearDebugData()
    {
        if (ENVIRONMENT !== 'development') {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Debug tools only available in development environment'
            ]);
        }

        try {
            // Clear old read receipts (older than 30 days)
            $deletedReceipts = $this->readReceiptService->cleanupOldReceipts(30);

            // Clear old debug logs
            $this->clearOldDebugLogs();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Debug data cleared successfully',
                'deleted_receipts' => $deletedReceipts
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to clear debug data: ' . $e->getMessage()
            ]);
        }
    }

    // Private helper methods

    private function getConversationStats()
    {
        try {
            $totalConversations = $this->conversationModel->countAll();
            $totalMessages = $this->messageModel->countAll();
            $totalReadReceipts = $this->readReceiptModel->countAll();

            $recentConversations = $this->conversationModel
                ->orderBy('created_at', 'DESC')
                ->limit(5)
                ->findAll();

            return [
                'total_conversations' => $totalConversations,
                'total_messages' => $totalMessages,
                'total_read_receipts' => $totalReadReceipts,
                'recent_conversations' => $recentConversations
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function getUserStats()
    {
        try {
            $db = \Config\Database::connect();

            $query = "
                SELECT 
                    role,
                    COUNT(*) as count,
                    COUNT(CASE WHEN status = 'active' THEN 1 END) as active_count
                FROM users 
                GROUP BY role
            ";

            $result = $db->query($query);
            $roleStats = $result->getResultArray();

            $activeUsers = $db->table('users')
                ->where('status', 'active')
                ->countAllResults();

            return [
                'role_statistics' => $roleStats,
                'total_active_users' => $activeUsers
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function getRecentActivity()
    {
        try {
            $db = \Config\Database::connect();

            $query = "
                SELECT 
                    'message' as type,
                    m.id,
                    m.created_at,
                    m.conversation_id,
                    m.sender_id,
                    u.firstname,
                    u.lastname,
                    u.role
                FROM messages m
                JOIN users u ON m.sender_id = u.user_id
                WHERE m.created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)
                ORDER BY m.created_at DESC
                LIMIT 10
            ";

            $result = $db->query($query);
            return $result->getResultArray();
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function getConversationDetails($conversationId)
    {
        try {
            return $this->conversationModel->find($conversationId);
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function getConversationMessages($conversationId)
    {
        try {
            return $this->messageModel
                ->where('conversation_id', $conversationId)
                ->orderBy('created_at', 'ASC')
                ->findAll();
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function getConversationParticipants($conversationId)
    {
        try {
            $db = \Config\Database::connect();

            $query = "
                SELECT 
                    cp.*,
                    u.firstname,
                    u.lastname,
                    u.role,
                    u.status
                FROM conversation_participants cp
                JOIN users u ON cp.user_id = u.user_id
                WHERE cp.conversation_id = ?
            ";

            $result = $db->query($query, [$conversationId]);
            return $result->getResultArray();
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function getConversationReadReceipts($conversationId)
    {
        try {
            $db = \Config\Database::connect();

            $query = "
                SELECT 
                    r.*,
                    u.firstname,
                    u.lastname,
                    u.role,
                    m.created_at as message_created_at
                FROM message_read_receipts r
                JOIN messages m ON r.message_id = m.id
                JOIN users u ON r.user_id = u.user_id
                WHERE m.conversation_id = ?
                ORDER BY r.read_at DESC
            ";

            $result = $db->query($query, [$conversationId]);
            return $result->getResultArray();
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function analyzeUnreadMessages($conversationId)
    {
        try {
            $db = \Config\Database::connect();

            // Get all participants
            $participants = $this->getConversationParticipants($conversationId);
            $analysis = [];

            foreach ($participants as $participant) {
                $userId = $participant['user_id'];
                $unreadCount = $this->readReceiptService->getUnreadCount($conversationId, $userId);

                // Get unread messages details
                $query = "
                    SELECT 
                        m.id,
                        m.sender_id,
                        m.body,
                        m.created_at,
                        sender.firstname as sender_firstname,
                        sender.lastname as sender_lastname
                    FROM messages m
                    JOIN users sender ON m.sender_id = sender.user_id
                    LEFT JOIN message_read_receipts r ON m.id = r.message_id AND r.user_id = ?
                    WHERE m.conversation_id = ?
                    AND m.sender_id != ?
                    AND r.id IS NULL
                    ORDER BY m.created_at DESC
                ";

                $result = $db->query($query, [$userId, $conversationId, $userId]);
                $unreadMessages = $result->getResultArray();

                $analysis[] = [
                    'user_id' => $userId,
                    'user_name' => $participant['firstname'] . ' ' . $participant['lastname'],
                    'user_role' => $participant['role'],
                    'unread_count' => $unreadCount,
                    'unread_messages' => $unreadMessages
                ];
            }

            return $analysis;
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function getUserDetails($userId)
    {
        try {
            $db = \Config\Database::connect();

            $query = "
                SELECT 
                    u.*,
                    COUNT(DISTINCT cp.conversation_id) as total_conversations,
                    COUNT(DISTINCT m.id) as total_messages_sent,
                    COUNT(DISTINCT r.id) as total_read_receipts
                FROM users u
                LEFT JOIN conversation_participants cp ON u.user_id = cp.user_id
                LEFT JOIN messages m ON u.user_id = m.sender_id
                LEFT JOIN message_read_receipts r ON u.user_id = r.user_id
                WHERE u.user_id = ?
                GROUP BY u.user_id
            ";

            $result = $db->query($query, [$userId]);
            return $result->getRow();
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function getUserConversations($userId)
    {
        try {
            $db = \Config\Database::connect();

            $query = "
                SELECT 
                    c.*,
                    cp.role as participant_role,
                    cp.joined_at,
                    COUNT(DISTINCT m.id) as total_messages,
                    MAX(m.created_at) as last_message_at,
                    (SELECT COUNT(*) FROM messages m2 
                     LEFT JOIN message_read_receipts r ON m2.id = r.message_id AND r.user_id = ?
                     WHERE m2.conversation_id = c.id 
                     AND r.id IS NULL 
                     AND m2.sender_id != ?) as unread_count
                FROM conversations c
                JOIN conversation_participants cp ON c.id = cp.conversation_id
                LEFT JOIN messages m ON c.id = m.conversation_id
                WHERE cp.user_id = ?
                GROUP BY c.id
                ORDER BY last_message_at DESC
            ";

            $result = $db->query($query, [$userId, $userId, $userId]);
            return $result->getResultArray();
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function getUserReadReceipts($userId)
    {
        try {
            return $this->readReceiptModel
                ->select('r.*, m.conversation_id, m.created_at as message_created_at')
                ->from('message_read_receipts r')
                ->join('messages m', 'r.message_id = m.id')
                ->where('r.user_id', $userId)
                ->orderBy('r.read_at', 'DESC')
                ->limit(50)
                ->findAll();
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function getUserUnreadBreakdown($userId)
    {
        try {
            $db = \Config\Database::connect();

            $query = "
                SELECT 
                    c.id as conversation_id,
                    c.subject,
                    COUNT(*) as unread_count,
                    MIN(m.created_at) as oldest_unread,
                    MAX(m.created_at) as newest_unread
                FROM conversations c
                JOIN conversation_participants cp ON c.id = cp.conversation_id
                JOIN messages m ON c.id = m.conversation_id
                LEFT JOIN message_read_receipts r ON m.id = r.message_id AND r.user_id = ?
                WHERE cp.user_id = ?
                AND m.sender_id != ?
                AND r.id IS NULL
                GROUP BY c.id
                ORDER BY newest_unread DESC
            ";

            $result = $db->query($query, [$userId, $userId, $userId]);
            return $result->getResultArray();
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function verifyReadReceiptConsistency($conversationId, $userId)
    {
        try {
            $db = \Config\Database::connect();

            // Count messages sent by others
            $query1 = "
                SELECT COUNT(*) as total_messages
                FROM messages 
                WHERE conversation_id = ? AND sender_id != ?
            ";
            $result1 = $db->query($query1, [$conversationId, $userId]);
            $totalMessages = $result1->getRow()->total_messages;

            // Count read receipts
            $query2 = "
                SELECT COUNT(*) as read_receipts
                FROM message_read_receipts r
                JOIN messages m ON r.message_id = m.id
                WHERE m.conversation_id = ? AND r.user_id = ?
            ";
            $result2 = $db->query($query2, [$conversationId, $userId]);
            $readReceipts = $result2->getRow()->read_receipts;

            // Count unread messages
            $unreadCount = $this->readReceiptService->getUnreadCount($conversationId, $userId);

            return [
                'total_messages_from_others' => $totalMessages,
                'read_receipts' => $readReceipts,
                'unread_count' => $unreadCount,
                'consistency_check' => ($totalMessages === $readReceipts + $unreadCount),
                'formula' => "Total Messages = Read Receipts + Unread Count"
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function checkWebSocketStatus()
    {
        // This would check WebSocket server status
        return [
            'server_running' => $this->isWebSocketServerRunning(),
            'port' => 8082,
            'last_check' => date('Y-m-d H:i:s')
        ];
    }

    private function isWebSocketServerRunning()
    {
        try {
            $connection = @fsockopen('localhost', 8082, $errno, $errstr, 5);
            if ($connection) {
                fclose($connection);
                return true;
            }
            return false;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function getRecentWebSocketMessages($userId = null)
    {
        // This would get recent WebSocket messages from logs
        return [
            'message' => 'WebSocket message logging not implemented yet'
        ];
    }

    private function getWebSocketLogs($userId = null)
    {
        // This would get WebSocket connection logs
        return [
            'message' => 'WebSocket logging not implemented yet'
        ];
    }

    private function getMessageQueueStatus()
    {
        // This would check message queue status
        return [
            'message' => 'Message queue status not implemented yet'
        ];
    }

    private function checkDatabaseStatus()
    {
        try {
            $db = \Config\Database::connect();
            $result = $db->query("SELECT 1");
            return [
                'status' => 'connected',
                'last_check' => date('Y-m-d H:i:s')
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'error' => $e->getMessage(),
                'last_check' => date('Y-m-d H:i:s')
            ];
        }
    }

    private function checkChatTablesStatus()
    {
        $tables = ['conversations', 'conversation_participants', 'messages', 'message_attachments', 'message_read_receipts'];
        $status = [];

        foreach ($tables as $table) {
            try {
                $db = \Config\Database::connect();
                $result = $db->query("SELECT COUNT(*) as count FROM {$table}");
                $status[$table] = [
                    'exists' => true,
                    'record_count' => $result->getRow()->count
                ];
            } catch (\Exception $e) {
                $status[$table] = [
                    'exists' => false,
                    'error' => $e->getMessage()
                ];
            }
        }

        return $status;
    }

    private function analyzeReadReceipts()
    {
        try {
            $db = \Config\Database::connect();

            $query = "
                SELECT 
                    COUNT(*) as total_receipts,
                    COUNT(DISTINCT message_id) as unique_messages,
                    COUNT(DISTINCT user_id) as unique_users,
                    MIN(read_at) as oldest_receipt,
                    MAX(read_at) as newest_receipt
                FROM message_read_receipts
            ";

            $result = $db->query($query);
            return $result->getRow();
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function getPerformanceMetrics()
    {
        return [
            'message' => 'Performance metrics collection not implemented yet'
        ];
    }

    private function getRecentErrorLogs()
    {
        try {
            $logFile = WRITEPATH . 'logs/log-' . date('Y-m-d') . '.php';
            if (file_exists($logFile)) {
                $logs = file_get_contents($logFile);
                // Parse and return recent chat-related errors
                return [
                    'log_file_exists' => true,
                    'recent_errors' => 'Error log parsing not implemented yet'
                ];
            }
            return [
                'log_file_exists' => false,
                'message' => 'No log file found for today'
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    private function clearOldDebugLogs()
    {
        // Clear old debug logs
        return true;
    }
}
