<?php

namespace App\Services;

class NotificationBroadcastService
{
    private $wsHost;
    private $wsPort;
    private $timeout;

    public function __construct()
    {
        $this->wsHost = 'localhost';
        $this->wsPort = 8082;
        $this->timeout = 5;
    }

    /**
     * Broadcast notification to WebSocket server
     */
    public function broadcastNotification($userId, $notification)
    {
        try {
            $payload = [
                'type' => 'broadcast_notification',
                'userId' => $userId,
                'notification' => $notification
            ];

            $this->sendToWebSocket($payload);
            return true;
        } catch (\Exception $e) {
            log_message('error', 'Failed to broadcast notification: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update notification count for user
     */
    public function updateNotificationCount($userId)
    {
        try {
            $payload = [
                'type' => 'update_count',
                'userId' => $userId
            ];

            $this->sendToWebSocket($payload);
            return true;
        } catch (\Exception $e) {
            log_message('error', 'Failed to update notification count: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send data to WebSocket server
     */
    private function sendToWebSocket($payload)
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => 'Content-Type: application/json',
                'content' => json_encode($payload),
                'timeout' => $this->timeout
            ]
        ]);

        // For now, we'll use a simple HTTP request to notify the WebSocket server
        // In production, you might want to use a proper WebSocket client library
        $url = "http://{$this->wsHost}:{$this->wsPort}/notify";

        $result = @file_get_contents($url, false, $context);

        if ($result === false) {
            throw new \Exception('Failed to connect to WebSocket server');
        }

        return $result;
    }

    /**
     * Alternative method using cURL
     */
    public function sendNotificationViaCurl($userId, $notification)
    {
        $url = "http://{$this->wsHost}:{$this->wsPort}/notify";

        $payload = [
            'type' => 'broadcast_notification',
            'userId' => $userId,
            'notification' => $notification
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen(json_encode($payload))
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);

        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($result === false || $httpCode !== 200) {
            throw new \Exception('Failed to send notification to WebSocket server');
        }

        return $result;
    }
}
