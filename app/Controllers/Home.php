<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ApplicationModel;
use CodeIgniter\Email\Email;
use App\Controllers\Assessor;

class Home extends BaseController
{
    protected $applicationModel;

    public function __construct()
    {
        $this->applicationModel = new ApplicationModel();
    }
    /**
     * Dashboard API proxies to reuse Assessor logic from the main controller
     */
    public function getDashboardData()
    {
        $assessor = new Assessor();
        return $assessor->getDashboardData();
    }
    public function getMetrics()
    {
        $assessor = new Assessor();
        return $assessor->getMetrics();
    }
    public function getRecentActivity()
    {
        $assessor = new Assessor();
        return $assessor->getRecentActivity();
    }
    public function index(): string
    {
        $session = session();
        $data = [];

        // Pass user data if logged in
        if ($session->get('isLoggedIn')) {
            $data['isLoggedIn'] = true;
            $data['user'] = [
                'id' => $session->get('user_id'),
                'name' => $session->get('first_name') . ' ' . $session->get('last_name'),
                'email' => $session->get('email'),
                'role' => $session->get('role')
            ];
        } else {
            $data['isLoggedIn'] = false;
        }

        return view('home', $data);
    }

    /**
     * Track application status and send email notification to property owner
     * Only requires transaction code - email is retrieved from database
     */
    public function track()
    {
        // Only allow POST requests
        if (!$this->request->isAJAX() || $this->request->getMethod() !== 'POST') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request method'
            ]);
        }

        try {
            // Get input data
            $transactionNumber = $this->request->getPost('transactionNumber');

            // Validate inputs
            if (empty($transactionNumber)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction number is required.'
                ]);
            }

            // Find application by transaction code
            $application = $this->applicationModel->where('transaction_code', $transactionNumber)->first();

            if (!$application) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Application not found. Please check your transaction number.'
                ]);
            }

            // Use the email address from the database
            $ownerEmail = $application['email_address'];

            // Validate that we have a valid email in the database
            if (empty($ownerEmail) || !filter_var($ownerEmail, FILTER_VALIDATE_EMAIL)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid email address in application records. Please contact the office.'
                ]);
            }

            // Generate status HTML
            $statusHtml = $this->generateStatusHtml($application);

            // Send email notification
            $emailSent = $this->sendStatusEmail($application, $ownerEmail);

            return $this->response->setJSON([
                'success' => true,
                'statusHtml' => $statusHtml,
                'emailSent' => $emailSent,
                'message' => 'Application status retrieved and email notification sent successfully.'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Track application error: ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while tracking your application. Please try again later.'
            ]);
        }
    }

    /**
     * Generate HTML for application status display
     */
    private function generateStatusHtml($application): string
    {
        $statusBadge = $this->getStatusBadge($application['status']);
        $statusDescription = $this->getStatusDescription($application['status']);

        $html = '<div class="row">';

        // Basic Information
        $html .= '<div class="col-md-6">';
        $html .= '<h6 class="text-primary mb-3"><i class="fas fa-info-circle me-2"></i>Application Details</h6>';
        $html .= '<div class="mb-2"><strong>Transaction Code:</strong> <code>' . htmlspecialchars($application['transaction_code']) . '</code></div>';
        $html .= '<div class="mb-2"><strong>Transaction Type:</strong> ' . htmlspecialchars($application['transaction_type']) . '</div>';
        $html .= '<div class="mb-2"><strong>Submitted:</strong> ' . date('F j, Y g:i A', strtotime($application['created_at'])) . '</div>';
        $html .= '<div class="mb-2"><strong>Requestor:</strong> ' . htmlspecialchars($application['requestor_name']) . '</div>';
        if (!empty($application['owner_name'])) {
            $html .= '<div class="mb-2"><strong>Property Owner:</strong> ' . htmlspecialchars($application['owner_name']) . '</div>';
        }
        $html .= '</div>';

        // Status Information
        $html .= '<div class="col-md-6">';
        $html .= '<h6 class="text-primary mb-3"><i class="fas fa-clipboard-check me-2"></i>Status Information</h6>';
        $html .= '<div class="mb-3"><strong>Current Status:</strong> ' . $statusBadge . '</div>';
        $html .= '<div class="mb-2">' . $statusDescription . '</div>';

        if (!empty($application['processed_at'])) {
            $html .= '<div class="mb-2"><strong>Last Updated:</strong> ' . date('F j, Y g:i A', strtotime($application['processed_at'])) . '</div>';
        }

        if (!empty($application['remarks'])) {
            $html .= '<div class="mb-2"><strong>Remarks:</strong> ' . htmlspecialchars($application['remarks']) . '</div>';
        }
        $html .= '</div>';

        $html .= '</div>';

        // Progress Timeline
        $html .= '<hr class="my-4">';
        $html .= '<h6 class="text-primary mb-3"><i class="fas fa-tasks me-2"></i>Application Progress</h6>';
        $html .= $this->generateProgressTimeline($application);

        return $html;
    }

    /**
     * Get status badge HTML
     */
    private function getStatusBadge($status): string
    {
        $badges = [
            'pending' => '<span class="badge bg-warning text-dark">Pending Review</span>',
            'processing' => '<span class="badge bg-info">Processing</span>',
            'approved' => '<span class="badge bg-success">Approved</span>',
            'completed' => '<span class="badge bg-success">Completed</span>',
            'rejected' => '<span class="badge bg-danger">Rejected</span>',
            'on_hold' => '<span class="badge bg-secondary">On Hold</span>',
            'cancelled' => '<span class="badge bg-dark">Cancelled</span>'
        ];

        return $badges[$status] ?? '<span class="badge bg-light text-dark">Unknown</span>';
    }

    /**
     * Get status description
     */
    private function getStatusDescription($status): string
    {
        $descriptions = [
            'pending' => 'Your application has been submitted and is waiting for initial review by our staff.',
            'processing' => 'Your application is currently being processed. Documents are being verified and assessed.',
            'approved' => 'Your application has been approved and is ready for completion.',
            'completed' => 'Your application has been completed successfully. You may collect your documents.',
            'rejected' => 'Your application has been rejected. Please check the remarks for details.',
            'on_hold' => 'Your application is on hold. Additional information or documents may be required.',
            'cancelled' => 'Your application has been cancelled.'
        ];

        return $descriptions[$status] ?? 'Status information not available.';
    }

    /**
     * Generate progress timeline HTML
     */
    private function generateProgressTimeline($application): string
    {
        $statuses = ['pending', 'processing', 'approved', 'completed'];
        $currentStatus = $application['status'];
        $currentIndex = array_search($currentStatus, $statuses);

        // Handle case where status is not in our predefined timeline
        if ($currentIndex === false) {
            $currentIndex = -1; // No status matches
        }

        $html = '<div class="progress-timeline">';

        foreach ($statuses as $index => $status) {
            $isActive = $index <= $currentIndex;
            $isCurrent = $status === $currentStatus;

            $html .= '<div class="timeline-item ' . ($isActive ? 'active' : '') . ' ' . ($isCurrent ? 'current' : '') . '">';
            $html .= '<div class="timeline-marker">';
            $html .= $isActive ? '<i class="fas fa-check"></i>' : '<i class="fas fa-circle"></i>';
            $html .= '</div>';
            $html .= '<div class="timeline-content">';
            $html .= '<h6>' . ucfirst(str_replace('_', ' ', $status)) . '</h6>';
            $html .= '</div>';
            $html .= '</div>';
        }

        $html .= '</div>';

        // Add CSS for timeline
        $html .= '<style>
            .progress-timeline {
                display: flex;
                justify-content: space-between;
                position: relative;
                margin: 20px 0;
            }
            .progress-timeline::before {
                content: "";
                position: absolute;
                top: 15px;
                left: 0;
                right: 0;
                height: 2px;
                background: #e9ecef;
                z-index: 1;
            }
            .timeline-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                position: relative;
                z-index: 2;
            }
            .timeline-marker {
                width: 30px;
                height: 30px;
                border-radius: 50%;
                background: #e9ecef;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 10px;
                border: 2px solid #e9ecef;
            }
            .timeline-item.active .timeline-marker {
                background: var(--brand-primary);
                border-color: var(--brand-primary);
                color: white;
            }
            .timeline-item.current .timeline-marker {
                background: var(--brand-success);
                border-color: var(--brand-success);
                color: white;
                animation: pulse 2s infinite;
            }
            .timeline-content h6 {
                font-size: 12px;
                text-align: center;
                margin: 0;
                color: #6c757d;
            }
            .timeline-item.active .timeline-content h6 {
                color: var(--brand-primary);
                font-weight: 600;
            }
            @keyframes pulse {
                0% { box-shadow: 0 0 0 0 rgba(28, 200, 138, 0.7); }
                70% { box-shadow: 0 0 0 10px rgba(28, 200, 138, 0); }
                100% { box-shadow: 0 0 0 0 rgba(28, 200, 138, 0); }
            }
        </style>';

        return $html;
    }

    /**
     * Send status email notification to property owner
     */
    private function sendStatusEmail($application, $ownerEmail): bool
    {
        try {
            $email = \Config\Services::email();

            // Configure email settings - use fallback for environment variables
            $fromEmail = env('app.emailFromEmail') ?: 'noreply@irigacity.gov.ph';
            $fromName = env('app.emailFromName') ?: "Iriga City Assessor's Office";

            // Email content
            $subject = 'Application Status Update - ' . $application['transaction_code'];
            $message = $this->generateStatusEmailHtml($application);

            $email->setFrom($fromEmail, $fromName);
            $email->setTo($ownerEmail);
            $email->setSubject($subject);
            $email->setMessage($message);

            $result = $email->send();

            if (!$result) {
                log_message('error', 'Email sending failed: ' . $email->printDebugger());
            }

            return $result;
        } catch (\Exception $e) {
            log_message('error', 'Email sending error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate HTML email template for status notification
     */
    private function generateStatusEmailHtml($application): string
    {
        $statusBadge = $this->getStatusBadge($application['status']);
        $statusDescription = $this->getStatusDescription($application['status']);

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Application Status Update</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #4e73df; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { background: #f8f9fc; padding: 30px; border: 1px solid #e3e6f0; }
                .footer { background: #5a5c69; color: white; padding: 15px; text-align: center; border-radius: 0 0 8px 8px; font-size: 12px; }
                .info-box { background: white; border: 1px solid #d1d3e2; border-radius: 6px; padding: 20px; margin: 20px 0; }
                .status-badge { display: inline-block; padding: 8px 16px; border-radius: 20px; font-weight: bold; }
                .btn { display: inline-block; padding: 12px 24px; background: #4e73df; color: white; text-decoration: none; border-radius: 6px; margin: 10px 0; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h2>iAssess - Iriga City</h2>
                    <p>Application Status Update</p>
                </div>
                
                <div class="content">
                    <h3>Dear ' . htmlspecialchars($application['requestor_name']) . ',</h3>
                    
                    <p>We are writing to provide you with an update on your application with transaction number <strong>' . htmlspecialchars($application['transaction_code']) . '</strong>.</p>
                    
                    <div class="info-box">
                        <h4>📋 Application Details</h4>
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr style="border-bottom: 1px solid #e3e6f0;">
                                <td style="padding: 8px 0; font-weight: bold;">Transaction Code:</td>
                                <td style="padding: 8px 0;">' . htmlspecialchars($application['transaction_code']) . '</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #e3e6f0;">
                                <td style="padding: 8px 0; font-weight: bold;">Transaction Type:</td>
                                <td style="padding: 8px 0;">' . htmlspecialchars($application['transaction_type']) . '</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #e3e6f0;">
                                <td style="padding: 8px 0; font-weight: bold;">Submitted:</td>
                                <td style="padding: 8px 0;">' . date('F j, Y g:i A', strtotime($application['created_at'])) . '</td>
                            </tr>
                            <tr>
                                <td style="padding: 8px 0; font-weight: bold;">Current Status:</td>
                                <td style="padding: 8px 0;">' . strip_tags($statusBadge) . '</td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="info-box">
                        <h4>📊 Status Information</h4>
                        <p><strong>Status:</strong> ' . strip_tags($statusBadge) . '</p>
                        <p>' . $statusDescription . '</p>';

        if (!empty($application['remarks'])) {
            $html .= '<p><strong>Remarks:</strong> ' . htmlspecialchars($application['remarks']) . '</p>';
        }

        $html .= '
                    </div>
                    
                    <div style="text-align: center; margin: 30px 0;">
                        <a href="' . base_url() . '" class="btn">🌐 Visit iAssess Portal</a>
                    </div>
                    
                    <p style="color: #5a5c69; font-size: 14px;">
                        📞 <strong>Need Help?</strong><br>
                        Contact us at: (054) 299-0000<br>
                        Email: info@irigacity.gov.ph<br>
                        Office Hours: Monday to Friday, 8:00 AM - 4:00 PM
                    </p>
                </div>
                
                <div class="footer">
                    <p>© ' . date('Y') . ' City Government of Iriga. All rights reserved.</p>
                    <p>This is an automated message. Please do not reply to this email.</p>
                </div>
            </div>
        </body>
        </html>';

        return $html;
    }
}
