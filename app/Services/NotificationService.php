<?php

namespace App\Services;

use App\Models\NotificationModel;

class NotificationService
{
    protected $notificationModel;
    protected $broadcastService;

    public function __construct()
    {
        $this->notificationModel = new NotificationModel();
        $this->broadcastService = new NotificationBroadcastService();
    }

    /**
     * Create meaningful notifications for important events
     */
    public function createNotification($userId, $type, $title, $message, $relatedType = null, $relatedId = null, $priority = 'normal')
    {
        $notificationData = [
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'related_type' => $relatedType,
            'related_id' => $relatedId,
            'priority' => $priority,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $notificationId = $this->notificationModel->insert($notificationData);

        if ($notificationId) {
            $notificationData['id'] = $notificationId;

            // Broadcast via WebSocket
            $this->broadcastService->broadcastNotification($userId, $notificationData);

            return $notificationId;
        }

        return false;
    }

    /**
     * Document verification approved
     */
    public function documentVerified($userId, $documentName, $documentId)
    {
        return $this->createNotification(
            $userId,
            'document_verification',
            'Document Verified Successfully',
            "Your document '{$documentName}' has been verified and approved by the assessor. This document is now valid for your property assessment.",
            'document',
            $documentId,
            'normal'
        );
    }

    /**
     * Document verification rejected
     */
    public function documentRejected($userId, $documentName, $documentId, $reason)
    {
        return $this->createNotification(
            $userId,
            'document_verification',
            'Document Rejected - Action Required',
            "Your document '{$documentName}' was rejected by the assessor. Reason: {$reason}. Please upload a new document or contact support for assistance.",
            'document',
            $documentId,
            'high'
        );
    }

    /**
     * Transaction status updated
     */
    public function transactionStatusUpdated($userId, $transactionCode, $status, $transactionId)
    {
        $statusMessages = [
            'pending' => 'is pending review',
            'processing' => 'is being processed',
            'approved' => 'has been approved',
            'rejected' => 'has been rejected',
            'completed' => 'has been completed',
            'cancelled' => 'has been cancelled'
        ];

        $statusText = $statusMessages[$status] ?? 'status has been updated';
        $priority = in_array($status, ['rejected', 'cancelled']) ? 'high' : 'normal';

        return $this->createNotification(
            $userId,
            'transaction_update',
            'Transaction Status Updated',
            "Your transaction {$transactionCode} {$statusText}. You can view the details in your transaction history.",
            'transaction',
            $transactionId,
            $priority
        );
    }

    /**
     * Assessment completed
     */
    public function assessmentCompleted($userId, $propertyAddress, $assessedValue, $assessmentId)
    {
        return $this->createNotification(
            $userId,
            'assessment_completed',
            'Property Assessment Completed',
            "Your property at {$propertyAddress} has been assessed. Assessed value: ₱" . number_format($assessedValue, 2) . ". You can view the full assessment report.",
            'assessment',
            $assessmentId,
            'normal'
        );
    }

    /**
     * Appointment scheduled
     */
    public function appointmentScheduled($userId, $appointmentDate, $appointmentTime, $appointmentId)
    {
        $formattedDate = date('F j, Y', strtotime($appointmentDate));
        $formattedTime = date('g:i A', strtotime($appointmentTime));

        return $this->createNotification(
            $userId,
            'appointment_scheduled',
            'Appointment Scheduled',
            "Your property assessment appointment has been scheduled for {$formattedDate} at {$formattedTime}. Please prepare your property and required documents.",
            'appointment',
            $appointmentId,
            'normal'
        );
    }

    /**
     * Appointment cancelled
     */
    public function appointmentCancelled($userId, $appointmentDate, $appointmentTime, $appointmentId, $reason = null)
    {
        $formattedDate = date('F j, Y', strtotime($appointmentDate));
        $formattedTime = date('g:i A', strtotime($appointmentTime));
        $reasonText = $reason ? " Reason: {$reason}." : "";

        return $this->createNotification(
            $userId,
            'appointment_cancelled',
            'Appointment Cancelled',
            "Your appointment scheduled for {$formattedDate} at {$formattedTime} has been cancelled.{$reasonText} Please schedule a new appointment if needed.",
            'appointment',
            $appointmentId,
            'high'
        );
    }

    /**
     * Payment required
     */
    public function paymentRequired($userId, $amount, $transactionCode, $transactionId)
    {
        return $this->createNotification(
            $userId,
            'payment_required',
            'Payment Required',
            "Payment of ₱" . number_format($amount, 2) . " is required for your transaction {$transactionCode}. Please complete the payment to proceed.",
            'transaction',
            $transactionId,
            'high'
        );
    }

    /**
     * Payment received
     */
    public function paymentReceived($userId, $amount, $transactionCode, $transactionId)
    {
        return $this->createNotification(
            $userId,
            'payment_received',
            'Payment Received',
            "Your payment of ₱" . number_format($amount, 2) . " for transaction {$transactionCode} has been received and processed.",
            'transaction',
            $transactionId,
            'normal'
        );
    }

    /**
     * System maintenance notice
     */
    public function systemMaintenance($userId, $maintenanceDate, $duration)
    {
        return $this->createNotification(
            $userId,
            'system_maintenance',
            'Scheduled System Maintenance',
            "System maintenance is scheduled for {$maintenanceDate} and will last approximately {$duration}. The system may be temporarily unavailable during this time.",
            null,
            null,
            'normal'
        );
    }

    /**
     * Important announcement
     */
    public function announcement($userId, $title, $message, $priority = 'normal')
    {
        return $this->createNotification(
            $userId,
            'announcement',
            $title,
            $message,
            null,
            null,
            $priority
        );
    }
}
