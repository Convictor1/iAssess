<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\TransactionModel;
use App\Models\DocumentModel;
use App\Models\NotificationModel;
use App\Models\ConversationModel;
use App\Models\ConversationParticipantModel;
use App\Models\MessageModel;
use App\Models\MessageAttachmentModel;
use App\Services\MessengerReadService;
use CodeIgniter\Controller;

class MobileAuth extends BaseController
{
    protected $helpers = ['form'];
    protected $userModel;
    protected $transactionModel;
    protected $documentModel;
    protected $notificationModel;
    protected $conversationModel;
    protected $participantModel;
    protected $messageModel;
    protected $attachmentModel;
    protected $messengerReadService;
    protected $session;
    protected $validation;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->transactionModel = new TransactionModel();
        $this->documentModel = new DocumentModel();
        $this->notificationModel = new NotificationModel();
        $this->conversationModel = new ConversationModel();
        $this->participantModel = new ConversationParticipantModel();
        $this->messageModel = new MessageModel();
        $this->attachmentModel = new MessageAttachmentModel();
        $this->messengerReadService = new MessengerReadService();
        $this->session = session();
        $this->validation = \Config\Services::validation();
    }

    /**
     * Set CORS headers for mobile API requests
     */
    private function setCorsHeaders()
    {
        // Only set headers if not already sent
        $response = \Config\Services::response();

        // Don't set if headers already exist (from .htaccess)
        // Just return to avoid duplicates
        return;
    }

    /**
     * Handle preflight OPTIONS requests
     */
    public function options()
    {
        $this->setCorsHeaders();
        return $this->response->setStatusCode(200);
    }

    /**
     * Mobile login endpoint
     */
    public function login()
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        helper(['form']);

        // Get JSON data
        $json = $this->request->getJSON(true);
        if (!$json) {
            log_message('warning', 'Mobile login failed: Invalid request format');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request format'
            ])->setStatusCode(400);
        }

        $email = $json['email'] ?? '';
        $password = $json['password'] ?? '';

        // Log login attempt
        log_message('info', "Mobile login attempt: {$email} from IP: " . $this->request->getIPAddress());

        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required'
        ];

        $this->validation->setRules($rules);

        if (!$this->validation->run($json)) {
            log_message('warning', "Mobile login failed - Validation error for {$email}");
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validation->getErrors()
            ])->setStatusCode(400);
        }

        $user = $this->userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            // Set session
            $this->session->set([
                'logged_in' => true,
                'user_id' => $user['user_id'],
                'role' => $user['role']
            ]);

            // Log successful login
            log_message('info', "Mobile login successful: User {$user['user_id']} ({$email}) from IP: " . $this->request->getIPAddress());

            // Build profile picture URL if exists
            $profilePictureUrl = null;
            if (!empty($user['profile_picture'])) {
                $profilePictureUrl = base_url('uploads/profile_pictures/' . $user['profile_picture']);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Login successful!',
                'user' => [
                    'user_id' => $user['user_id'],
                    'email' => $user['email'],
                    'firstname' => $user['firstname'],
                    'lastname' => $user['lastname'],
                    'phone' => $user['phone'] ?? '',
                    'role' => $user['role'],
                    'profile_picture' => $profilePictureUrl
                ]
            ])->setStatusCode(200);
        }

        // Log failed login attempt
        log_message('warning', "Mobile login failed - Invalid credentials for {$email} from IP: " . $this->request->getIPAddress());

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Invalid email or password'
        ])->setStatusCode(401);
    }

    /**
     * Mobile registration endpoint
     */
    public function register()
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        helper(['form']);

        // Get JSON data
        $json = $this->request->getJSON(true);
        if (!$json) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request format'
            ])->setStatusCode(400);
        }

        $validationRules = [
            'firstname' => 'required|min_length[2]|max_length[50]',
            'lastname' => 'required|min_length[2]|max_length[50]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'phone' => 'required|numeric|min_length[10]|max_length[15]',
            'password' => 'required|min_length[6]'
        ];

        $this->validation->setRules($validationRules);

        if (!$this->validation->run($json)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validation->getErrors()
            ])->setStatusCode(400);
        }

        $data = [
            'firstname' => $json['firstname'],
            'lastname' => $json['lastname'],
            'email' => $json['email'],
            'phone' => $json['phone'],
            'password' => password_hash($json['password'], PASSWORD_BCRYPT),
            'role' => 'owner', // Default role for mobile users
        ];

        $userId = $this->userModel->insert($data);

        if ($userId) {
            // Log successful registration
            log_message('info', "Mobile registration successful: User {$userId} ({$data['email']}) from IP: " . $this->request->getIPAddress());

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Registration successful! You can now log in.',
                'user_id' => $userId
            ])->setStatusCode(201);
        }

        // Log registration failure
        log_message('error', "Mobile registration failed for {$data['email']} from IP: " . $this->request->getIPAddress());

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Registration failed. Please try again.'
        ])->setStatusCode(500);
    }

    /**
     * Mobile logout endpoint
     */
    public function logout()
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        // Get user info before destroying session
        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');

        // Log logout activity
        if ($userId) {
            log_message('info', "Mobile logout: User {$userId} (Role: {$userRole}) from IP: " . $this->request->getIPAddress());
        } else {
            log_message('info', "Mobile logout: Anonymous user from IP: " . $this->request->getIPAddress());
        }

        $this->session->destroy();

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Logged out successfully'
        ])->setStatusCode(200);
    }

    /**
     * Mobile get user profile endpoint
     */
    public function profile()
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        // For mobile, allow either session or explicit user_id in JSON
        $userId = null;
        if ($this->session->get('logged_in')) {
            $userId = (int)$this->session->get('user_id');
        } else {
            // Accept user_id in JSON body for mobile where PHP session may not exist
            $json = $this->request->getJSON(true) ?: [];
            if (isset($json['user_id'])) {
                $candidateId = (int)$json['user_id'];
                if ($candidateId > 0) {
                    $userId = $candidateId;
                }
            }
        }

        if (!$userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ])->setStatusCode(401);
        }

        $user = $this->userModel->find($userId);

        if ($user) {
            unset($user['password']); // Remove password from response

            // Build profile picture absolute URL when filename is stored
            if (!empty($user['profile_picture']) && strpos($user['profile_picture'], 'http') !== 0) {
                $user['profile_picture'] = base_url('uploads/profile_pictures/' . ltrim($user['profile_picture'], '/'));
            }

            // Normalize keys often required by mobile UI
            $user['display_name'] = trim(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? '')) ?: ($user['email'] ?? '');

            return $this->response->setJSON([
                'success' => true,
                'user' => $user
            ])->setStatusCode(200);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'User not found'
        ])->setStatusCode(404);
    }

    /**
     * Mobile update profile endpoint
     */
    public function updateProfile()
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        helper(['form']);

        // Get JSON data
        $json = $this->request->getJSON(true);
        if (!$json) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request format'
            ])->setStatusCode(400);
        }

        // Get user_id from session or JSON for mobile compatibility
        $userId = null;
        if ($this->session->get('logged_in')) {
            $userId = $this->session->get('user_id');
        } elseif (isset($json['user_id'])) {
            $jsonUserId = (int)$json['user_id'];
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            }
        }

        if (!$userId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
        }

        $validationRules = [
            'firstname' => 'permit_empty|min_length[2]|max_length[50]',
            'lastname' => 'permit_empty|min_length[2]|max_length[50]',
            'phone' => 'permit_empty|numeric|min_length[10]|max_length[15]'
        ];

        $this->validation->setRules($validationRules);

        if (!$this->validation->run($json)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validation->getErrors()
            ])->setStatusCode(400);
        }

        $updateData = [];
        if (isset($json['firstname'])) $updateData['firstname'] = $json['firstname'];
        if (isset($json['lastname'])) $updateData['lastname'] = $json['lastname'];
        if (isset($json['phone'])) $updateData['phone'] = $json['phone'];
        if (isset($json['alt_phone'])) $updateData['alt_phone'] = $json['alt_phone'];

        $this->userModel->update($userId, $updateData);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Profile updated successfully'
        ])->setStatusCode(200);
    }

    /**
     * Mobile upload profile picture endpoint
     */
    public function uploadProfilePicture()
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');

        // Accept either session auth or explicit user_id for mobile (from JSON or POST data)
        if (!$this->session->get('logged_in')) {
            // Try to get user_id from JSON first
            $json = $this->request->getJSON(true) ?: [];
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;

            // If not in JSON, try POST data (for multipart/form-data)
            if (!$jsonUserId) {
                $jsonUserId = (int)$this->request->getPost('user_id');
            }

            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        if (!$userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ])->setStatusCode(401);
        }

        try {
            $file = $this->request->getFile('profile_picture');
            if (!$file || !$file->isValid()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No valid file uploaded'
                ])->setStatusCode(400);
            }

            // Validate file type (only PNG and JPEG)
            $allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];
            if (!in_array($file->getMimeType(), $allowedTypes)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Only PNG and JPEG files are allowed'
                ])->setStatusCode(400);
            }

            // Validate file size (5MB max)
            $maxSize = 5 * 1024 * 1024; // 5MB
            if ($file->getSize() > $maxSize) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'File size must be less than 5MB'
                ])->setStatusCode(400);
            }

            // Create upload directory if it doesn't exist
            $uploadPath = FCPATH . 'uploads/profile_pictures/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // Generate unique filename
            $extension = $file->getExtension();
            $filename = 'profile_' . $userId . '_' . time() . '.' . $extension;

            // Remove old profile picture if exists
            $user = $this->userModel->find($userId);
            if (!empty($user['profile_picture'])) {
                $oldFile = $uploadPath . $user['profile_picture'];
                if (file_exists($oldFile)) {
                    unlink($oldFile);
                }
            }

            // Move uploaded file
            if ($file->move($uploadPath, $filename)) {
                // Update user record
                $updateData = ['profile_picture' => $filename];
                $this->userModel->update($userId, $updateData);

                // Build profile picture URL
                $profilePictureUrl = base_url('uploads/profile_pictures/' . $filename);

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Profile picture uploaded successfully',
                    'filename' => $filename,
                    'profile_picture' => $profilePictureUrl,
                    'url' => $profilePictureUrl
                ])->setStatusCode(200);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to save uploaded file'
                ])->setStatusCode(500);
            }
        } catch (\Exception $e) {
            log_message('error', 'Profile picture upload error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Mobile change password endpoint
     */
    public function changePassword()
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ])->setStatusCode(401);
        }

        helper(['form']);

        // Get JSON data
        $json = $this->request->getJSON(true);
        if (!$json) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request format'
            ])->setStatusCode(400);
        }

        $userId = $this->session->get('user_id');
        $user = $this->userModel->find($userId);

        if (!$user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User not found'
            ])->setStatusCode(404);
        }

        // Verify current password
        if (!isset($json['current_password']) || !password_verify($json['current_password'], $user['password'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Current password is incorrect'
            ])->setStatusCode(400);
        }

        // Validate new password
        $validationRules = [
            'new_password' => 'required|min_length[6]'
        ];

        $this->validation->setRules($validationRules);

        if (!$this->validation->run($json)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validation->getErrors()
            ])->setStatusCode(400);
        }

        // Update password
        $this->userModel->update($userId, [
            'password' => password_hash($json['new_password'], PASSWORD_BCRYPT)
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Password changed successfully'
        ])->setStatusCode(200);
    }

    /**
     * Mobile submit transaction endpoint
     */
    public function submitTransaction()
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ])->setStatusCode(401);
        }

        helper(['form']);

        // Get JSON data
        $json = $this->request->getJSON(true);
        if (!$json) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request format'
            ])->setStatusCode(400);
        }

        $userId = $this->session->get('user_id');

        try {
            // Generate transaction code
            $transactionCode = $this->transactionModel->generateTransactionCode();

            // Prepare transaction data
            $transactionData = [
                'user_id' => $userId,
                'transaction_code' => $transactionCode,
                'transaction_type' => $json['transaction_type'] ?? null,
                'sub_transaction' => $json['sub_transaction'] ?? null,
                'owner_name' => $json['owner_name'] ?? null,
                'tax_declaration_nos' => isset($json['tax_declaration_nos']) ? json_encode($json['tax_declaration_nos']) : null,
                'title_number' => $json['title_number'] ?? null,
                'unit_no' => $json['unit_no'] ?? null,
                'lot_no' => $json['lot_no'] ?? null,
                'block_no' => $json['block_no'] ?? null,
                'street' => $json['street'] ?? null,
                'location' => $json['location'] ?? null,
                'barangay' => $json['barangay'] ?? null,
                'cert_types' => isset($json['cert_types']) ? json_encode($json['cert_types']) : null,
                'cert_copies' => isset($json['cert_copies']) ? json_encode($json['cert_copies']) : null,
                'traceback_year' => $json['traceback_year'] ?? null,
                'names_to_search' => $json['names_to_search'] ?? null,
                'requestor_name' => $json['requestor_name'] ?? null,
                'requestor_address' => $json['requestor_address'] ?? null,
                'contact_number' => $json['contact_number'] ?? null,
                'email_address' => $json['email_address'] ?? null,
                'purpose' => $json['purpose'] ?? null,
                'status' => 'pending',
                'priority' => $json['priority'] ?? 'normal',
                'ip_address' => $this->request->getIPAddress(),
                'user_agent' => $this->request->getUserAgent()->getAgentString()
            ];

            // Assign assessor based on preference or auto-assign
            $assignedAssessor = null;

            // Check if preferred assessor is specified
            $preferredAssessorName = $json['preferred_assessor'] ?? '';

            if (!empty($preferredAssessorName)) {
                // Try to find assessor by name
                // Parse the name to separate firstname and lastname
                $nameParts = explode(' ', trim($preferredAssessorName), 2);
                $firstnameSearch = $nameParts[0] ?? '';
                $lastnameSearch = $nameParts[1] ?? '';
                
                $builder = $this->userModel
                    ->where('role', 'assessor')
                    ->where('status', 'active');
                
                if (!empty($lastnameSearch)) {
                    // Full name provided: match both firstname and lastname
                    $builder->groupStart()
                        ->where('firstname', $firstnameSearch)
                        ->where('lastname', $lastnameSearch)
                        ->groupEnd();
                } else {
                    // Only firstname provided: match firstname only
                    $builder->where('firstname', $firstnameSearch);
                }
                
                $preferredAssessor = $builder->first();

                if ($preferredAssessor) {
                    $assignedAssessor = $preferredAssessor['user_id'];
                    log_message('info', "Preferred assessor matched: {$preferredAssessorName} -> user_id: {$assignedAssessor}");
                } else {
                    log_message('warning', "Preferred assessor not found: {$preferredAssessorName}");
                }
            }

            // If no preferred assessor found or none specified, auto-assign
            if (!$assignedAssessor) {
                // Get available assessors (users with role 'assessor')
                $availableAssessors = $this->userModel
                    ->where('role', 'assessor')
                    ->where('status', 'active')
                    ->findAll();

                // Auto-assign to first available assessor with least pending transactions
                if (!empty($availableAssessors)) {
                    // Find assessor with least pending transactions
                    $minPendingCount = PHP_INT_MAX;
                    foreach ($availableAssessors as $assessor) {
                        $pendingCount = $this->transactionModel
                            ->where('assigned_to', $assessor['user_id'])
                            ->where('status', 'pending')
                            ->countAllResults();

                        if ($pendingCount < $minPendingCount) {
                            $minPendingCount = $pendingCount;
                            $assignedAssessor = $assessor['user_id'];
                        }
                    }
                }
            }

            // Set assigned assessor if found
            if ($assignedAssessor) {
                $transactionData['assigned_to'] = $assignedAssessor;
            }

            // Insert transaction
            if (!$this->transactionModel->insert($transactionData)) {
                $errors = $this->transactionModel->errors();
                log_message('error', 'Transaction insert failed: ' . json_encode($errors));
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $errors
                ])->setStatusCode(400);
            }

            // Send email notification (non-blocking)
            $this->handleEmailNotification($transactionData);

            // Log transaction submission
            if ($assignedAssessor) {
                log_message('info', "Mobile transaction submitted by user {$userId}: {$transactionCode}. Auto-assigned to assessor {$assignedAssessor}");
            } else {
                log_message('info', "Mobile transaction submitted by user {$userId}: {$transactionCode}. No assessor auto-assigned.");
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Transaction submitted successfully',
                'transaction_code' => $transactionCode
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Error submitting mobile transaction: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error submitting transaction: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Mobile get transactions list endpoint
     */
    public function getTransactions()
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ])->setStatusCode(401);
        }

        $userId = $this->session->get('user_id');

        try {
            $transactions = $this->transactionModel
                ->select('transactions.*, 
                         CONCAT(assessors.firstname, " ", assessors.lastname) as assessor_name,
                         assessors.position as assessor_position,
                         assessors.department as assessor_department')
                ->join('users as assessors', 'assessors.user_id = transactions.assigned_to', 'left')
                ->where('transactions.user_id', $userId)
                ->orderBy('transactions.created_at', 'DESC')
                ->findAll();

            return $this->response->setJSON([
                'success' => true,
                'data' => $transactions
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching mobile transactions: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching transactions: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Mobile get transaction details endpoint
     */
    public function getTransactionDetails($id)
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ])->setStatusCode(401);
        }

        $userId = $this->session->get('user_id');

        try {
            $transaction = $this->transactionModel
                ->select('transactions.*, 
                         CONCAT(assessors.firstname, " ", assessors.lastname) as assessor_name,  
                         assessors.position as assessor_position,  
                         assessors.department as assessor_department')
                ->join('users as assessors', 'assessors.user_id = transactions.assigned_to', 'left')
                ->where('transactions.id', $id)
                ->where('transactions.user_id', $userId)
                ->first();

            if (!$transaction) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction not found'
                ])->setStatusCode(404);
            }

            return $this->response->setJSON([
                'success' => true,
                'transaction' => $transaction
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching mobile transaction details: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching transaction details: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Mobile cancel transaction endpoint
     */
    public function cancelTransaction($id)
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ])->setStatusCode(401);
        }

        $userId = $this->session->get('user_id');

        try {
            // Get transaction
            $transaction = $this->transactionModel
                ->where('id', $id)
                ->where('user_id', $userId)
                ->first();

            if (!$transaction) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction not found'
                ])->setStatusCode(404);
            }

            // Check if transaction can be cancelled
            if ($transaction['status'] === 'completed') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Cannot cancel completed transaction'
                ])->setStatusCode(400);
            }

            if ($transaction['status'] === 'cancelled') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction already cancelled'
                ])->setStatusCode(400);
            }

            // Get JSON data for reason
            $json = $this->request->getJSON(true);
            $cancellationReason = $json['reason'] ?? 'Cancelled by user';

            // Update transaction
            $this->transactionModel->update($id, [
                'status' => 'cancelled',
                'cancellation_reason' => $cancellationReason,
                'cancelled_at' => date('Y-m-d H:i:s'),
                'cancelled_by' => $userId
            ]);

            // Log cancellation
            log_message('info', "Mobile transaction cancelled: ID {$id} by user {$userId}. Reason: {$cancellationReason}");

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Transaction cancelled successfully',
                'transaction' => $this->transactionModel->find($id)
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Error cancelling mobile transaction: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error cancelling transaction: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Mobile confirm transaction endpoint (for requestors to confirm completion)
     */
    public function confirmTransaction($id)
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ])->setStatusCode(401);
        }

        $userId = $this->session->get('user_id');

        try {
            // Get transaction
            $transaction = $this->transactionModel
                ->where('id', $id)
                ->where('user_id', $userId)
                ->first();

            if (!$transaction) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction not found'
                ])->setStatusCode(404);
            }

            // Check if transaction can be confirmed
            if ($transaction['status'] !== 'completed') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Transaction must be completed before confirmation'
                ])->setStatusCode(400);
            }

            // Get JSON data for confirmation reason
            $json = $this->request->getJSON(true);
            $confirmationReason = $json['reason'] ?? 'Confirmed by user';

            // Update transaction
            $this->transactionModel->update($id, [
                'confirmed_at' => date('Y-m-d H:i:s'),
                'confirmed_by' => $userId,
                'confirmation_reason' => $confirmationReason
            ]);

            // Log confirmation
            log_message('info', "Mobile transaction confirmed: ID {$id} by user {$userId}. Reason: {$confirmationReason}");

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Transaction confirmed successfully',
                'transaction' => $this->transactionModel->find($id)
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Error confirming mobile transaction: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error confirming transaction: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Mobile get list of active assessors (preferred assessor choices)
     */
    public function getAssessors()
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ])->setStatusCode(401);
        }

        try {
            $assessors = $this->userModel
                ->select('user_id, firstname, lastname, email, position, department, status')
                ->where('role', 'assessor')
                ->where('status', 'active')
                ->orderBy('firstname', 'ASC')
                ->findAll();


            // Format assessor names with department/position
            foreach ($assessors as &$assessor) {
                $assessor['display_name'] = $assessor['firstname'] . ' ' . $assessor['lastname'];
                if (!empty($assessor['position']) || !empty($assessor['department'])) {
                    $assessor['display_name'] .= ' - ' . trim($assessor['position'] . ' ' . $assessor['department']);
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => $assessors
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching assessors: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching assessors: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Return appointments for the logged-in user (or provided user_id)
     * Uses created_at and business-day logic to compute suggested appointment date
     */
    public function getAppointments()
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');

        // Accept either session auth or explicit user_id for mobile
        $json = $this->request->getJSON(true) ?: [];
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            // Get actual appointments from appointments table with full details
            $appointmentModel = new \App\Models\AppointmentModel();
            $appointments = $appointmentModel
                ->select('appointments.*,   
                         CONCAT(assessors.firstname, " ", assessors.lastname) as assessor_name,  
                         assessors.position as assessor_position,  
                         assessors.department as assessor_department,  
                         properties.tax_declaration_no,  
                         properties.title_number,  
                         properties.property_type,  
                         properties.property_classification,  
                         properties.unit_no,  
                         properties.lot_no,  
                         properties.block_no,  
                         properties.street,  
                         properties.barangay,  
                         properties.city_municipality,  
                         properties.full_address')
                ->join('users as assessors', 'assessors.user_id = appointments.assigned_to', 'left')
                ->join('properties', 'properties.id = appointments.property_id', 'left')
                ->where('appointments.user_id', $userId)
                ->orderBy('appointments.appointment_date', 'ASC')
                ->orderBy('appointments.appointment_time', 'ASC')
                ->findAll();

            return $this->response->setJSON([
                'success' => true,
                'data' => $appointments
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching appointments: ' . $e->getMessage());
        }
    }

    /**
     * Create a new appointment
     */
    public function createAppointment()
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $json = $this->request->getJSON(true);
        $userId = $this->session->get('user_id');

        if (!$userId && isset($json['user_id'])) {
            $userId = $json['user_id'];
            $userModel = new \App\Models\UserModel();
            $user = $userModel->find($userId);
            if (!$user || $user['status'] !== 'active') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid or inactive user ID provided'
                ])->setStatusCode(401);
            }
        }

        if (!$userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ])->setStatusCode(401);
        }

        try {
            // Validate required fields
            $requiredFields = ['title', 'appointment_type', 'appointment_date', 'appointment_time'];
            foreach ($requiredFields as $field) {
                if (empty($json[$field])) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => "Field '$field' is required"
                    ])->setStatusCode(400);
                }
            }

            $appointmentModel = new \App\Models\AppointmentModel();

            // Check availability
            if (!$appointmentModel->checkAvailability($json['appointment_date'], $json['appointment_time'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Selected time slot is not available'
                ])->setStatusCode(400);
            }

            // Prepare appointment data
            $appointmentData = [
                'user_id' => $userId,
                'appointment_type' => $json['appointment_type'],
                'appointment_date' => $json['appointment_date'],
                'appointment_time' => $json['appointment_time'],
                'duration_minutes' => $json['duration_minutes'] ?? 60,
                'title' => $json['title'],
                'description' => $json['description'] ?? '',
                'location' => $json['location'] ?? '',
                'status' => 'pending',
                'priority' => $json['priority'] ?? 'normal',
                'notes' => $json['notes'] ?? ''
            ];

            $appointmentId = $appointmentModel->insert($appointmentData);

            if ($appointmentId) {
                log_message('info', "Mobile appointment created by user {$userId}: {$appointmentId}");
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Appointment scheduled successfully',
                    'data' => ['appointment_id' => $appointmentId]
                ])->setStatusCode(200);
            } else {
                $errors = $appointmentModel->errors();
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create appointment',
                    'errors' => $errors
                ])->setStatusCode(400);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error creating appointment: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error creating appointment: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Get available time slots for a specific date
     */
    public function getTimeSlots()
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $date = $this->request->getGet('date');
        if (!$date) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Date parameter is required'
            ])->setStatusCode(400);
        }

        try {
            $appointmentModel = new \App\Models\AppointmentModel();
            $timeSlots = $appointmentModel->getAvailableTimeSlots($date);

            return $this->response->setJSON([
                'success' => true,
                'data' => $timeSlots
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching time slots: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching time slots: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Update appointment status
     */
    public function updateAppointmentStatus($id)
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $json = $this->request->getJSON(true);
        $userId = $this->session->get('user_id');

        if (!$userId && isset($json['user_id'])) {
            $userId = $json['user_id'];
            $userModel = new \App\Models\UserModel();
            $user = $userModel->find($userId);
            if (!$user || $user['status'] !== 'active') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid or inactive user ID provided'
                ])->setStatusCode(401);
            }
        }

        if (!$userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ])->setStatusCode(401);
        }

        try {
            $appointmentModel = new \App\Models\AppointmentModel();

            // Verify appointment belongs to user
            $appointment = $appointmentModel->find($id);
            if (!$appointment || $appointment['user_id'] != $userId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Appointment not found'
                ])->setStatusCode(404);
            }

            $status = $json['status'] ?? '';
            $notes = $json['notes'] ?? '';
            $reason = $json['reason'] ?? '';
            $newDate = $json['new_date'] ?? '';
            $newTime = $json['new_time'] ?? '';

            if (empty($status)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Status is required'
                ])->setStatusCode(400);
            }

            $updated = false;
            switch ($status) {
                case 'cancelled':
                    if (empty($reason)) {
                        return $this->response->setJSON([
                            'success' => false,
                            'message' => 'Cancellation reason is required'
                        ])->setStatusCode(400);
                    }
                    $updated = $appointmentModel->cancelAppointment($id, $reason);
                    break;
                case 'rescheduled':
                    if (empty($reason)) {
                        return $this->response->setJSON([
                            'success' => false,
                            'message' => 'Reschedule reason is required'
                        ])->setStatusCode(400);
                    }
                    if (empty($newDate) || empty($newTime)) {
                        return $this->response->setJSON([
                            'success' => false,
                            'message' => 'New date and time are required for rescheduling'
                        ])->setStatusCode(400);
                    }
                    $updated = $appointmentModel->rescheduleAppointment($id, $newDate, $newTime, $reason);
                    break;
                case 'completed':
                    $updated = $appointmentModel->completeAppointment($id, $notes);
                    break;
                default:
                    $updated = $appointmentModel->updateAppointmentStatus($id, $status, $notes);
                    break;
            }

            if ($updated) {
                log_message('info', "Mobile appointment {$id} status updated to {$status} by user {$userId}");
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Appointment status updated successfully'
                ])->setStatusCode(200);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update appointment status'
                ])->setStatusCode(500);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error updating appointment status: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error updating appointment status: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Get appointment options (types, priorities, etc.)
     */
    public function getAppointmentOptions()
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        try {
            $appointmentModel = new \App\Models\AppointmentModel();

            // Get appointment types from validation rules
            $appointmentTypes = [
                'consultation' => 'Consultation',
                'document_submission' => 'Document Submission',
                'property_inspection' => 'Property Inspection',
                'meeting' => 'Meeting',
                'other' => 'Other'
            ];

            // Get priority levels
            $priorities = [
                'low' => 'Low',
                'normal' => 'Normal',
                'high' => 'High',
                'urgent' => 'Urgent'
            ];

            // Get status options
            $statuses = [
                'pending' => 'Pending',
                'confirmed' => 'Confirmed',
                'rescheduled' => 'Rescheduled',
                'completed' => 'Completed',
                'cancelled' => 'Cancelled',
                'no_show' => 'No Show'
            ];

            // Get duration options
            $durations = [
                '30' => '30 minutes',
                '60' => '1 hour',
                '90' => '1.5 hours',
                '120' => '2 hours'
            ];

            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'appointment_types' => $appointmentTypes,
                    'priorities' => $priorities,
                    'statuses' => $statuses,
                    'durations' => $durations
                ]
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching appointment options: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching appointment options: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Handle email notification without blocking submission
     */
    private function handleEmailNotification(array $transactionData): void
    {
        try {
            $this->sendEmailNotification($transactionData);
            log_message('info', "Email notification sent successfully for: {$transactionData['transaction_code']}");
        } catch (\Exception $e) {
            // Email failure should not block submission
            log_message('error', "Email notification failed for {$transactionData['transaction_code']}: " . $e->getMessage());
        }
    }

    /**
     * Enhanced email notification with better formatting and error handling
     */
    private function sendEmailNotification($transactionData)
    {
        try {
            $email = \Config\Services::email();

            // Configure email settings
            $fromEmail = getenv('app.emailFromEmail') ?: 'noreply@irigacity.gov.ph';
            $fromName = getenv('app.emailFromName') ?: "Iriga City Assessor's Office";

            $email->setFrom($fromEmail, $fromName);
            $email->setTo($transactionData['email_address']);
            $email->setSubject('Transaction Received - ' . $transactionData['transaction_code']);

            // Calculate appointment date
            $appointmentDate = $this->calculateAppointmentDate();

            // Build message based on transaction type
            $message = $this->buildEmailMessage($transactionData, $appointmentDate);
            $email->setMessage($message);

            if (!$email->send()) {
                throw new \Exception('Email send failed: ' . $email->printDebugger());
            }

            log_message('info', 'Email notification sent successfully to: ' . $transactionData['email_address']);
        } catch (\Exception $e) {
            log_message('error', 'Email notification failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Calculate appointment date (5 business days from now)
     * Office Hours: Monday to Friday, 8:00 AM - 4:00 PM
     * Excludes weekends and holidays
     */
    private function calculateAppointmentDate(): string
    {
        $date = new \DateTime();
        $businessDays = 0;

        while ($businessDays < 5) {
            $date->add(new \DateInterval('P1D'));

            // Skip weekends (Saturday = 6, Sunday = 7)
            $dayOfWeek = (int)$date->format('N');
            if ($dayOfWeek >= 6) {
                continue; // Skip Saturday and Sunday
            }

            // Skip holidays
            if ($this->isHoliday($date)) {
                continue; // Skip holidays
            }

            $businessDays++;
        }

        return $date->format('n/j/Y') . ' (Monday-Friday, 8:00 AM - 4:00 PM)';
    }

    /**
     * Check if a given date is a holiday in Iriga City
     */
    private function isHoliday(\DateTime $date): bool
    {
        $year = (int)$date->format('Y');
        $monthDay = $date->format('m-d');

        // Fixed holidays in the Philippines
        $fixedHolidays = [
            '01-01', // New Year's Day
            '04-09', // Araw ng Kagitingan (Day of Valor)
            '05-01', // Labor Day
            '06-12', // Independence Day
            '08-21', // Ninoy Aquino Day
            '08-30', // National Heroes Day (last Monday of August)
            '11-01', // All Saints' Day
            '11-30', // Bonifacio Day
            '12-25', // Christmas Day
            '12-30', // Rizal Day
            '12-31', // New Year's Eve
        ];

        // Check fixed holidays
        if (in_array($monthDay, $fixedHolidays)) {
            return true;
        }

        // Special holidays that may vary by year
        // Add Iriga City Charter Day and other local holidays
        $irigaHolidays = [
            '02-17', // Iriga City Charter Day (February 17 - please verify this date)
        ];

        if (in_array($monthDay, $irigaHolidays)) {
            return true;
        }

        // Check for moveable holidays (Easter-related)
        $easterDate = $this->getEasterDate($year);
        $holidayDate = $date->format('Y-m-d');

        // Maundy Thursday (1 day before Good Friday)
        $maundyThursday = clone $easterDate;
        $maundyThursday->sub(new \DateInterval('P3D'));

        // Good Friday (2 days before Easter)
        $goodFriday = clone $easterDate;
        $goodFriday->sub(new \DateInterval('P2D'));

        // Black Saturday (1 day before Easter)
        $blackSaturday = clone $easterDate;
        $blackSaturday->sub(new \DateInterval('P1D'));

        $easterHolidays = [
            $maundyThursday->format('Y-m-d'),
            $goodFriday->format('Y-m-d'),
            $blackSaturday->format('Y-m-d'),
            $easterDate->format('Y-m-d'), // Easter Sunday
        ];

        if (in_array($holidayDate, $easterHolidays)) {
            return true;
        }

        // Check for National Heroes Day (last Monday of August)
        if ($date->format('m') === '08') {
            $lastMonday = new \DateTime("last monday of august $year");
            if ($date->format('Y-m-d') === $lastMonday->format('Y-m-d')) {
                return true;
            }
        }

        return false;
    }

    /**
     * Calculate Easter date for a given year
     */
    private function getEasterDate(int $year): \DateTime
    {
        // Using the algorithm to calculate Easter date
        if (function_exists('easter_date')) {
            $easter = easter_date($year);
            return new \DateTime(date('Y-m-d', $easter));
        } else {
            // Manual Easter calculation (Gregorian calendar)
            $a = $year % 19;
            $b = intval($year / 100);
            $c = $year % 100;
            $d = intval($b / 4);
            $e = $b % 4;
            $f = intval(($b + 8) / 25);
            $g = intval(($b - $f + 1) / 3);
            $h = (19 * $a + $b - $d - $g + 15) % 30;
            $i = intval($c / 4);
            $k = $c % 4;
            $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
            $m = intval(($a + 11 * $h + 22 * $l) / 451);
            $month = intval(($h + $l - 7 * $m + 114) / 31);
            $day = (($h + $l - 7 * $m + 114) % 31) + 1;

            return new \DateTime(sprintf('%04d-%02d-%02d', $year, $month, $day));
        }
    }

    /**
     * Build email message based on transaction type and flow
     */
    private function buildEmailMessage(array $transactionData, string $appointmentDate): string
    {
        $transactionType = $transactionData['transaction_type'] ?? 'Transaction';
        $transactionCode = $transactionData['transaction_code'];
        $requestorName = $transactionData['requestor_name'] ?? 'Valued Customer';

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Transaction Received - Iriga City iAssess</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #8e1616; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { background: #f8f9fc; padding: 30px; border: 1px solid #e3e6f0; }
                .footer { background: #5a5c69; color: white; padding: 15px; text-align: center; border-radius: 0 0 8px 8px; font-size: 12px; }
                .info-box { background: white; border: 1px solid #d1d3e2; border-radius: 6px; padding: 20px; margin: 20px 0; }
                .btn { display: inline-block; padding: 12px 24px; background: #8e1616; color: white; text-decoration: none; border-radius: 6px; margin: 10px 0; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h2>iAssess Mobile - Iriga City</h2>
                    <p>Transaction Confirmation</p>
                </div>
                
                <div class="content">
                    <h3>Dear ' . htmlspecialchars($requestorName) . ',</h3>
                    
                    <p>Thank you for submitting your transaction through the iAssess Mobile App. We have successfully received your transaction with number <strong>' . htmlspecialchars($transactionCode) . '</strong>.</p>
                    
                    <div class="info-box">
                        <h4>📋 Transaction Details</h4>
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr style="border-bottom: 1px solid #e3e6f0;">
                                <td style="padding: 8px 0; font-weight: bold;">Transaction Code:</td>
                                <td style="padding: 8px 0;">' . htmlspecialchars($transactionCode) . '</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #e3e6f0;">
                                <td style="padding: 8px 0; font-weight: bold;">Transaction Type:</td>
                                <td style="padding: 8px 0;">' . htmlspecialchars($transactionType) . '</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #e3e6f0;">
                                <td style="padding: 8px 0; font-weight: bold;">Date Submitted:</td>
                                <td style="padding: 8px 0;">' . date('F j, Y g:i A') . '</td>
                            </tr>';

        // Add transaction-specific details
        if (!empty($transactionData['sub_transaction'])) {
            $html .= '
                            <tr style="border-bottom: 1px solid #e3e6f0;">
                                <td style="padding: 8px 0; font-weight: bold;">Sub Transaction:</td>
                                <td style="padding: 8px 0;">' . htmlspecialchars($transactionData['sub_transaction']) . '</td>
                            </tr>';
        }

        if (!empty($transactionData['owner_name'])) {
            $html .= '
                            <tr style="border-bottom: 1px solid #e3e6f0;">
                                <td style="padding: 8px 0; font-weight: bold;">Property Owner:</td>
                                <td style="padding: 8px 0;">' . htmlspecialchars($transactionData['owner_name']) . '</td>
                            </tr>';
        }

        if (!empty($transactionData['location'])) {
            $html .= '
                            <tr style="border-bottom: 1px solid #e3e6f0;">
                                <td style="padding: 8px 0; font-weight: bold;">Property Location:</td>
                                <td style="padding: 8px 0;">' . htmlspecialchars($transactionData['location']) . '</td>
                            </tr>';
        }

        if (!empty($transactionData['barangay'])) {
            $html .= '
                            <tr style="border-bottom: 1px solid #e3e6f0;">
                                <td style="padding: 8px 0; font-weight: bold;">Barangay:</td>
                                <td style="padding: 8px 0;">' . htmlspecialchars($transactionData['barangay']) . '</td>
                            </tr>';
        }

        $html .= '
                        </table>
                    </div>
                    
                    <div class="info-box">
                        <h4>📅 Appointment Schedule</h4>
                        <p><strong>Please visit our office before
                        :</strong> ' . htmlspecialchars($appointmentDate) . '</p>
                        <p>Office Hours: Monday to Friday, 8:00 AM - 4:00 PM</p>
                    </div>
                    
                    <div class="info-box">
                        <h4>📝 Next Steps</h4>
                        <ol>
                            <li>Keep this transaction number for reference</li>
                            <li>Prepare the required documents</li>
                            <li>Visit our office on the scheduled appointment date</li>
                            <li>Bring a valid ID and this email confirmation</li>
                        </ol>
                    </div>
                    
                    <div style="text-align: center; margin: 30px 0;">
                        <a href="' . base_url() . '" class="btn">🌐 Visit iAssess Portal</a>
                    </div>
                    
                    <p style="color: #5a5c69; font-size: 14px;">
                        📞 <strong>Need Help?</strong><br>
                        Contact us at: (054) 299-0000<br>
                        Email: assessor@irigacity.gov.ph<br>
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

    /**
     * Get properties for the logged-in user
     */
    public function getProperties()
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');

        // Accept either session auth or explicit user_id for mobile
        $json = $this->request->getJSON(true) ?: [];
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            $propertyModel = new \App\Models\PropertyModel();
            $properties = $propertyModel->getOwnerProperties($userId);

            return $this->response->setJSON([
                'success' => true,
                'data' => $properties
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching properties: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch properties'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get property details by ID
     */
    public function getPropertyDetails($id)
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');

        // Accept either session auth or explicit user_id for mobile
        $json = $this->request->getJSON(true) ?: [];
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            $propertyModel = new \App\Models\PropertyModel();
            $property = $propertyModel->getPropertyWithOwner($id);

            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found'
                ])->setStatusCode(404);
            }

            // Check if user owns this property
            if ($property['user_id'] != $userId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Access denied'
                ])->setStatusCode(403);
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => $property
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching property details: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch property details'
            ])->setStatusCode(500);
        }
    }

    /**
     * Create a new property
     */
    public function createProperty()
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');

        // Accept either session auth or explicit user_id for mobile
        $json = $this->request->getJSON(true) ?: [];
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            $propertyModel = new \App\Models\PropertyModel();

            // Handle numeric fields - convert empty strings to null
            $landArea = isset($json['land_area']) && $json['land_area'] !== '' ? 
                (is_numeric($json['land_area']) ? (float)$json['land_area'] : null) : null;
            $floorArea = isset($json['floor_area']) && $json['floor_area'] !== '' ? 
                (is_numeric($json['floor_area']) ? (float)$json['floor_area'] : null) : null;

            $propertyData = [
                'user_id' => $userId,
                'tax_declaration_no' => $json['tax_declaration_no'] ?? '',
                'title_number' => $json['title_number'] ?? '',
                'property_type' => $json['property_type'] ?? '',
                'property_classification' => $json['property_classification'] ?? '',
                'unit_no' => $json['unit_no'] ?? '',
                'lot_no' => $json['lot_no'] ?? '',
                'block_no' => $json['block_no'] ?? '',
                'street' => $json['street'] ?? '',
                'barangay' => $json['barangay'] ?? '',
                'city_municipality' => $json['city_municipality'] ?? '',
                'province' => $json['province'] ?? '',
                'zip_code' => $json['zip_code'] ?? '',
                'land_area' => $landArea,
                'floor_area' => $floorArea,
                'notes' => $json['notes'] ?? '',
                'status' => 'active'
            ];

            $propertyId = $propertyModel->insert($propertyData);

            if ($propertyId) {
                log_message('info', "Property created successfully: ID {$propertyId} by user {$userId}");
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Property created successfully',
                    'data' => ['id' => $propertyId]
                ])->setStatusCode(201);
            } else {
                // Get validation errors
                $errors = $propertyModel->errors();
                $errorMessage = !empty($errors) ? implode(', ', $errors) : 'Failed to create property';
                log_message('error', "Failed to create property: {$errorMessage}");
                return $this->response->setJSON([
                    'success' => false,
                    'message' => $errorMessage,
                    'errors' => $errors
                ])->setStatusCode(400);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error creating property: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create property: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Update property
     */
    public function updateProperty($id)
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');

        // Accept either session auth or explicit user_id for mobile
        $json = $this->request->getJSON(true) ?: [];
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            $propertyModel = new \App\Models\PropertyModel();

            // Check if property exists and user owns it
            $property = $propertyModel->find($id);
            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found'
                ])->setStatusCode(404);
            }

            if ($property['user_id'] != $userId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Access denied'
                ])->setStatusCode(403);
            }

            $updateData = [];
            $allowedFields = [
                'tax_declaration_no',
                'title_number',
                'property_type',
                'property_classification',
                'unit_no',
                'lot_no',
                'block_no',
                'street',
                'barangay',
                'city_municipality',
                'province',
                'zip_code',
                'land_area',
                'floor_area',
                'notes',
                'status'
            ];

            foreach ($allowedFields as $field) {
                if (isset($json[$field])) {
                    // Handle numeric fields specially
                    if ($field === 'land_area' || $field === 'floor_area') {
                        $updateData[$field] = $json[$field] !== '' && is_numeric($json[$field]) 
                            ? (float)$json[$field] 
                            : null;
                    } else {
                        $updateData[$field] = $json[$field];
                    }
                }
            }

            $updated = $propertyModel->update($id, $updateData);

            if ($updated) {
                log_message('info', "Property updated successfully: ID {$id} by user {$userId}");
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Property updated successfully'
                ])->setStatusCode(200);
            } else {
                // Get validation errors
                $errors = $propertyModel->errors();
                $errorMessage = !empty($errors) ? implode(', ', $errors) : 'Failed to update property';
                log_message('error', "Failed to update property: {$errorMessage}");
                return $this->response->setJSON([
                    'success' => false,
                    'message' => $errorMessage,
                    'errors' => $errors
                ])->setStatusCode(400);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error updating property: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update property: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Delete property
     */
    public function deleteProperty($id)
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');

        // Accept either session auth or explicit user_id for mobile
        $json = $this->request->getJSON(true) ?: [];
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            $propertyModel = new \App\Models\PropertyModel();

            // Check if property exists and user owns it
            $property = $propertyModel->find($id);
            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found'
                ])->setStatusCode(404);
            }

            if ($property['user_id'] != $userId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Access denied'
                ])->setStatusCode(403);
            }

            // Soft delete by setting status to inactive
            $updated = $propertyModel->update($id, ['status' => 'inactive']);

            if ($updated) {
                log_message('info', "Property deleted successfully: ID {$id} by user {$userId}");
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Property deleted successfully'
                ])->setStatusCode(200);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete property'
                ])->setStatusCode(500);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error deleting property: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete property: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Search properties
     */
    public function searchProperties()
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');

        // Accept either session auth or explicit user_id for mobile
        $json = $this->request->getJSON(true) ?: [];
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            $propertyModel = new \App\Models\PropertyModel();

            $searchCriteria = [
                'tax_declaration_no' => $json['tax_declaration_no'] ?? '',
                'title_number' => $json['title_number'] ?? '',
                'property_type' => $json['property_type'] ?? '',
                'barangay' => $json['barangay'] ?? '',
                'street' => $json['street'] ?? ''
            ];

            // Only search user's properties
            $properties = $propertyModel->where('user_id', $userId)
                ->where('status !=', 'inactive');

            // Apply search criteria
            if (!empty($searchCriteria['tax_declaration_no'])) {
                $properties->like('tax_declaration_no', $searchCriteria['tax_declaration_no']);
            }
            if (!empty($searchCriteria['title_number'])) {
                $properties->like('title_number', $searchCriteria['title_number']);
            }
            if (!empty($searchCriteria['property_type'])) {
                $properties->where('property_type', $searchCriteria['property_type']);
            }
            if (!empty($searchCriteria['barangay'])) {
                $properties->where('barangay', $searchCriteria['barangay']);
            }
            if (!empty($searchCriteria['street'])) {
                $properties->like('street', $searchCriteria['street']);
            }

            $results = $properties->orderBy('created_at', 'DESC')->findAll();

            return $this->response->setJSON([
                'success' => true,
                'data' => $results
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Error searching properties: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to search properties'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get property statistics
     */
    public function getPropertyStats()
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');

        // Accept either session auth or explicit user_id for mobile
        $json = $this->request->getJSON(true) ?: [];
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            $propertyModel = new \App\Models\PropertyModel();
            $stats = $propertyModel->getPropertyStats($userId);

            return $this->response->setJSON([
                'success' => true,
                'data' => $stats
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching property stats: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch property statistics'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get barangays list
     */
    public function getBarangays()
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        try {
            $propertyModel = new \App\Models\PropertyModel();
            $barangays = $propertyModel->getBarangaysList();

            return $this->response->setJSON([
                'success' => true,
                'data' => $barangays
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching barangays: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch barangays'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get property images for a specific property
     */
    public function getPropertyImages($propertyId)
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');

        // Accept either session auth or explicit user_id for mobile
        $json = $this->request->getJSON(true) ?: [];
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            $propertyModel = new \App\Models\PropertyModel();
            $propertyImagesModel = new \App\Models\PropertyImagesModel();

            // Check if property exists and user owns it
            $property = $propertyModel->find($propertyId);
            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found'
                ])->setStatusCode(404);
            }

            if ($property['user_id'] != $userId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Access denied'
                ])->setStatusCode(403);
            }

            // Get property images
            $images = $propertyImagesModel->getByProperty($propertyId);

            // Get image statistics
            $stats = $propertyImagesModel->getStatistics($propertyId);

            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'images' => $images,
                    'statistics' => $stats
                ]
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching property images: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch property images'
            ])->setStatusCode(500);
        }
    }

    /**
     * Upload property image
     */
    public function uploadPropertyImage()
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');

        // Accept either session auth or explicit user_id for mobile (from JSON or POST data)
        if (!$this->session->get('logged_in')) {
            // Try to get user_id from JSON first
            $json = $this->request->getJSON(true) ?: [];
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;

            // If not in JSON, try POST data (for multipart/form-data)
            if (!$jsonUserId) {
                $jsonUserId = (int)$this->request->getPost('user_id');
            }

            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            $propertyModel = new \App\Models\PropertyModel();
            $propertyImagesModel = new \App\Models\PropertyImagesModel();

            $propertyId = $this->request->getPost('property_id');
            $category = $this->request->getPost('category') ?: 'other';
            $order = (int) $this->request->getPost('order') ?: 0;

            if (!$propertyId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property ID is required'
                ])->setStatusCode(400);
            }

            // Check if property exists and user owns it
            $property = $propertyModel->find($propertyId);
            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found'
                ])->setStatusCode(404);
            }

            if ($property['user_id'] != $userId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Access denied'
                ])->setStatusCode(403);
            }

            $file = $this->request->getFile('image');
            if (!$file || !$file->isValid()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No valid image file uploaded'
                ])->setStatusCode(400);
            }

            // Validate file
            $validation = $propertyImagesModel->validateImageFile([
                'type' => $file->getClientMimeType(),
                'size' => $file->getSize(),
                'tmp_name' => $file->getTempName()
            ]);

            if (!$validation['success']) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => $validation['message']
                ])->setStatusCode(400);
            }

            // Generate unique filename
            $originalFilename = $file->getClientName();
            $uniqueFilename = $propertyImagesModel->generateUniqueFilename($originalFilename, $propertyId);

            // Create upload directory
            $uploadDir = "uploads/properties/{$propertyId}/";
            if (!is_dir(FCPATH . $uploadDir)) {
                mkdir(FCPATH . $uploadDir, 0755, true);
            }

            // Move file to upload directory
            $file->move(FCPATH . $uploadDir, $uniqueFilename);

            // Get image dimensions
            $imagePath = FCPATH . $uploadDir . $uniqueFilename;
            $imageInfo = getimagesize($imagePath);
            $dimensions = $imageInfo ? $imageInfo[0] . 'x' . $imageInfo[1] : null;

            // Save to database
            $imageData = [
                'property_id' => $propertyId,
                'image_filename' => $uniqueFilename,
                'original_filename' => $originalFilename,
                'image_path' => $uploadDir . $uniqueFilename,
                'image_category' => $category,
                'image_order' => $order,
                'file_size' => $file->getSize(),
                'image_dimensions' => $dimensions,
                'is_approved' => 0, // Pending approval
                'uploaded_by' => $userId
            ];

            $imageId = $propertyImagesModel->insert($imageData);

            if ($imageId) {
                log_message('info', "Property image uploaded successfully: ID {$imageId} for property {$propertyId} by user {$userId}");
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Image uploaded successfully',
                    'data' => ['id' => $imageId]
                ])->setStatusCode(201);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to save image data'
                ])->setStatusCode(500);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error uploading property image: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to upload image: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Delete property image
     */
    public function deletePropertyImage($imageId)
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');

        // Accept either session auth or explicit user_id for mobile
        $json = $this->request->getJSON(true) ?: [];
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            $propertyImagesModel = new \App\Models\PropertyImagesModel();

            // Get image and verify ownership
            $image = $propertyImagesModel->db->table('property_images pi')
                ->join('properties p', 'pi.property_id = p.id')
                ->where('pi.id', $imageId)
                ->where('p.user_id', $userId)
                ->get()
                ->getRowArray();

            if (!$image) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Image not found or access denied'
                ])->setStatusCode(404);
            }

            // Delete image using model method (handles file deletion)
            $deleted = $propertyImagesModel->deleteImage($imageId);

            if ($deleted) {
                log_message('info', "Property image deleted successfully: ID {$imageId} by user {$userId}");
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Image deleted successfully'
                ])->setStatusCode(200);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete image'
                ])->setStatusCode(500);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error deleting property image: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete image: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Get image categories
     */
    public function getImageCategories()
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        try {
            $categories = [
                'exterior' => 'Exterior',
                'interior' => 'Interior',
                'documents' => 'Documents',
                'aerial' => 'Aerial',
                'other' => 'Other'
            ];

            return $this->response->setJSON([
                'success' => true,
                'data' => $categories
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching image categories: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch image categories'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get property assessment (latest)
     */
    public function getPropertyAssessment($propertyId)
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');

        // Accept either session auth or explicit user_id for mobile
        $json = $this->request->getJSON(true) ?: [];
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            $propertyModel = new \App\Models\PropertyModel();
            $assessmentModel = new \App\Models\AssessmentModel();

            // Verify property ownership
            $property = $propertyModel->where('user_id', $userId)
                ->where('id', $propertyId)
                ->first();

            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found or not authorized'
                ])->setStatusCode(404);
            }

            // Get latest assessment (try approved first, then any latest)
            $assessment = $assessmentModel->getLatestAssessment($propertyId);

            // If no approved assessment, get the latest one regardless of status
            if (!$assessment) {
                $assessment = $assessmentModel
                    ->where('property_id', $propertyId)
                    ->orderBy('assessment_date', 'DESC')
                    ->orderBy('created_at', 'DESC')
                    ->first();
            }

            if ($assessment) {
                // Get assessor information (from transaction or approved_by)
                $transactionModel = new \App\Models\TransactionModel();
                $transaction = $transactionModel->find($assessment['transaction_id'] ?? null);
                $assessorId = $transaction['assigned_to'] ?? $assessment['approved_by'] ?? null;
                $assessor = $assessorId ? $this->userModel->find($assessorId) : null;
                $assessmentData = [
                    'id' => $assessment['id'],
                    'assessment_number' => $assessment['assessment_number'],
                    'assessment_type' => $assessment['assessment_type'],
                    'market_value' => $assessment['market_value'],
                    'land_value' => $assessment['land_value'] ?? 0,
                    'improvement_value' => $assessment['improvement_value'] ?? 0,
                    'assessed_value' => $assessment['assessed_value'],
                    'total_value' => $assessment['total_value'],
                    'assessment_level' => $assessment['assessment_level'],
                    'tax_amount' => $assessment['tax_amount'] ?? 0,
                    'assessment_date' => $assessment['assessment_date'],
                    'effectivity_year' => $assessment['effectivity_year'],
                    'assessment_method' => $assessment['assessment_method'] ?? 'N/A',
                    'next_reassessment_date' => $assessment['next_reassessment_date'],
                    'status' => $assessment['status'],
                    'assessor_name' => $assessor ? ($assessor['firstname'] . ' ' . $assessor['lastname']) : 'N/A',
                    'assessor_role' => $assessor['role'] ?? 'N/A',
                    'assessor_department' => $assessor['department'] ?? 'N/A',
                    'assessor_position' => $assessor['position'] ?? 'N/A',
                    'assessor_notes' => $assessment['assessor_notes'] ?? null,
                    'admin_comments' => $assessment['admin_comments'] ?? null,
                    'revision_reason' => $assessment['revision_reason'] ?? null,
                    'approved_at' => $assessment['approved_at'] ?? null,
                ];

                return $this->response->setJSON([
                    'success' => true,
                    'data' => $assessmentData
                ])->setStatusCode(200);
            } else {
                // Return property default values if no assessment exists
                return $this->response->setJSON([
                    'success' => true,
                    'data' => [
                        'market_value' => $property['market_value'] ?? 0,
                        'assessed_value' => $property['assessed_value'] ?? 0,
                        'land_value' => $property['land_value'] ?? 0,
                        'improvement_value' => 0,
                        'assessment_level' => $property['assessment_level'] ?? null,
                        'tax_amount' => $property['tax_amount'] ?? 0,
                        'status' => 'unassessed',
                        'assessment_type' => 'N/A',
                        'assessment_date' => null,
                        'effectivity_year' => null,
                        'assessment_method' => 'N/A',
                        'next_reassessment_date' => null
                    ]
                ])->setStatusCode(200);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error fetching property assessment: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch property assessment'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get property assessment history
     */
    public function getPropertyAssessments($propertyId)
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');

        // Accept either session auth or explicit user_id for mobile
        $json = $this->request->getJSON(true) ?: [];
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            $propertyModel = new \App\Models\PropertyModel();
            $assessmentModel = new \App\Models\AssessmentModel();

            // Verify property ownership
            $property = $propertyModel->where('user_id', $userId)
                ->where('id', $propertyId)
                ->first();

            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found or not authorized'
                ])->setStatusCode(404);
            }

            // Get assessment history
            $assessments = $assessmentModel->getAssessmentHistory($propertyId);

            // Format assessments with assessor info
            $formattedAssessments = [];
            foreach ($assessments as $assessment) {
                $assessor = $this->userModel->find($assessment['assigned_to'] ?? $assessment['approved_by'] ?? null);
                $formattedAssessments[] = [
                    'id' => $assessment['id'],
                    'assessment_number' => $assessment['assessment_number'],
                    'assessment_type' => $assessment['assessment_type'],
                    'market_value' => $assessment['market_value'],
                    'land_value' => $assessment['land_value'] ?? 0,
                    'improvement_value' => $assessment['improvement_value'] ?? 0,
                    'assessed_value' => $assessment['assessed_value'],
                    'total_value' => $assessment['total_value'],
                    'assessment_level' => $assessment['assessment_level'],
                    'tax_amount' => $assessment['tax_amount'] ?? 0,
                    'assessment_date' => $assessment['assessment_date'],
                    'effectivity_year' => $assessment['effectivity_year'],
                    'assessment_method' => $assessment['assessment_method'] ?? 'N/A',
                    'next_reassessment_date' => $assessment['next_reassessment_date'],
                    'status' => $assessment['status'],
                    'assessor_name' => $assessor ? ($assessor['firstname'] . ' ' . $assessor['lastname']) : 'N/A',
                    'assessor_role' => $assessor['role'] ?? 'N/A',
                    'assessor_department' => $assessor['department'] ?? 'N/A',
                    'assessor_position' => $assessor['position'] ?? 'N/A',
                    'assessor_notes' => $assessment['assessor_notes'] ?? null,
                    'admin_comments' => $assessment['admin_comments'] ?? null,
                    'revision_reason' => $assessment['revision_reason'] ?? null,
                    'approved_at' => $assessment['approved_at'] ?? null,
                    'created_at' => $assessment['created_at'],
                    'updated_at' => $assessment['updated_at'],
                ];
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => $formattedAssessments
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching property assessments: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch property assessments'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get parcel polygons for the owner's properties (for mobile map plotter)
     * Accepts JSON body: { user_id?, property_id?, limit?, offset? }
     */
    public function getOwnerParcels()
    {
        $this->setCorsHeaders();

        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        // Determine user
        $userId = (int) $this->session->get('user_id');
        $json = $this->request->getJSON(true) ?: [];
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int) $json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        $propertyId = isset($json['property_id']) ? (int) $json['property_id'] : 0;
        $limit = isset($json['limit']) ? (int) $json['limit'] : 100;
        $offset = isset($json['offset']) ? (int) $json['offset'] : 0;
        $limit = min($limit, 500);
        $offset = max($offset, 0);

        try {
            $db = \Config\Database::connect();

            $builder = $db->table('parcels p')
                ->select('
                    p.id,
                    p.pin,
                    p.user_id,
                    p.property_id,
                    p.barangay,
                    p.street_address,
                    p.property_type,
                    p.area_sqm,
                    p.market_value,
                    p.assessed_value,
                    p.status,
                    p.created_at,
                    p.updated_at,
                    ST_AsGeoJSON(p.geometry) as geojson,
                    CONCAT(COALESCE(u.firstname, ""), " ", COALESCE(u.lastname, "")) as owner_name
                ')
                ->join('users u', 'u.user_id = p.user_id', 'left')
                ->where('p.user_id', $userId)
                ->where('p.status', 'active')
                ->where('p.geometry IS NOT NULL')
                ->orderBy('p.created_at', 'DESC')
                ->limit($limit, $offset);

            if ($propertyId > 0) {
                $builder->where('p.property_id', $propertyId);
            }

            $rows = $builder->get()->getResultArray();

            $processed = [];
            $skipped = 0;
            foreach ($rows as $row) {
                $geojson = $row['geojson'] ?? null;
                $geometry = null;
                if ($geojson) {
                    try {
                        $decoded = is_array($geojson) ? $geojson : json_decode($geojson, true);
                        if (is_array($decoded) && isset($decoded['type'], $decoded['coordinates'])) {
                            $geometry = $decoded;
                        }
                    } catch (\Throwable $e) {
                        $geometry = null;
                    }
                }
                if (!$geometry) { $skipped++; continue; }

                $processed[] = [
                    'id' => (int)$row['id'],
                    'pin' => $row['pin'],
                    'user_id' => (int)$row['user_id'],
                    'property_id' => $row['property_id'] ? (int)$row['property_id'] : null,
                    'owner_name' => trim($row['owner_name']) ?: 'Unknown Owner',
                    'barangay' => $row['barangay'],
                    'street_address' => $row['street_address'],
                    'property_type' => $row['property_type'] ?: 'unknown',
                    'area_sqm' => (float)$row['area_sqm'],
                    'market_value' => (float)$row['market_value'],
                    'assessed_value' => (float)$row['assessed_value'],
                    'status' => $row['status'],
                    'created_at' => $row['created_at'],
                    'updated_at' => $row['updated_at'],
                    'geometry' => $geometry,
                ];
            }

            $countBuilder = $db->table('parcels p')
                ->select('COUNT(*) as cnt')
                ->where('p.user_id', $userId)
                ->where('p.status', 'active')
                ->where('p.geometry IS NOT NULL');
            if ($propertyId > 0) {
                $countBuilder->where('p.property_id', $propertyId);
            }
            $total = (int) ($countBuilder->get()->getRowArray()['cnt'] ?? 0);

            return $this->response->setJSON([
                'success' => true,
                'parcels' => $processed,
                'count' => count($processed),
                'total_count' => $total,
                'pagination' => [
                    'limit' => $limit,
                    'offset' => $offset,
                    'has_more' => ($offset + $limit) < $total,
                ],
                'metadata' => [
                    'skipped_invalid_geometries' => $skipped,
                ],
            ])->setStatusCode(200);
        } catch (\Throwable $e) {
            log_message('error', 'Mobile getOwnerParcels error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch parcels',
            ])->setStatusCode(500);
        }
    }

    /**
     * Mobile documents list endpoint
     */
    public function getDocuments()
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        // Get user_id from session
        $userId = $this->session->get('user_id');
        
        if (!$userId) {
            log_message('error', 'Mobile getDocuments: User not logged in');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        try {
            $search = $this->request->getGet('search');
            $type = $this->request->getGet('type');
            $status = $this->request->getGet('status');

            $query = $this->documentModel->where('user_id', $userId);

            if (!empty($search)) {
                $query->groupStart()
                    ->like('document_name', $search)
                    ->orLike('document_type', $search)
                    ->groupEnd();
            }

            if (!empty($type)) {
                $query->where('document_type', $type);
            }

            if (!empty($status)) {
                $query->where('verification_status', $status);
            }

            $documents = $query->orderBy('created_at', 'DESC')->findAll();

            return $this->response->setJSON([
                'success' => true,
                'data' => $documents
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Mobile getDocuments error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch documents'
            ])->setStatusCode(500);
        }
    }

    /**
     * Mobile document serve endpoint - serves document files to mobile apps
     */
    public function serveDocument($documentId = null)
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        if (!$documentId) {
            log_message('error', 'Mobile serveDocument: No document ID provided');
            return $this->response->setStatusCode(404)->setBody('Document not found');
        }

        // Get user_id from session or query params for mobile compatibility
        $userId = $this->session->get('user_id');
        
        // Accept either session auth or explicit user_id in query params for mobile
        if (!$userId) {
            $queryUserId = $this->request->getGet('user_id');
            if ($queryUserId) {
                $jsonUserId = (int)$queryUserId;
                if ($jsonUserId > 0) {
                    $user = $this->userModel->find($jsonUserId);
                    if ($user && ($user['status'] ?? 'active') === 'active') {
                        $userId = $jsonUserId;
                    }
                }
            }
        }
        
        if (!$userId) {
            log_message('error', 'Mobile serveDocument: User not logged in');
            return $this->response->setStatusCode(401)->setBody('Unauthorized');
        }

        try {
            $document = $this->documentModel->find($documentId);

            if (!$document) {
                log_message('error', "Mobile serveDocument: Document ID {$documentId} not found in database");
                return $this->response->setStatusCode(404)->setBody('Document not found');
            }

            // Verify user ownership
            if ($document['user_id'] != $userId) {
                log_message('error', "Mobile serveDocument: User {$userId} denied access to document {$documentId} owned by {$document['user_id']}");
                return $this->response->setStatusCode(403)->setBody('Access denied');
            }

            // Build file path from stored relative path
            $filePath = $this->resolveAbsolutePathFromDocument($document);

            if (!$filePath || !file_exists($filePath)) {
                log_message('error', "Mobile serveDocument: File not found for document ID {$documentId}. Tried path: " . ($filePath ?: 'null'));
                return $this->response->setStatusCode(404)->setBody('File not found');
            }

            $mimeType = function_exists('mime_content_type') ? (mime_content_type($filePath) ?: 'application/octet-stream') : 'application/octet-stream';
            $fileName = $this->determineFileName($document, $filePath, $mimeType);

            // Ensure clean output buffer to avoid corrupting binary streams
            if (function_exists('ob_get_level')) {
                while (ob_get_level() > 0) {
                    @ob_end_clean();
                }
            }

            // Stream inline for preview
            return $this->response
                ->setHeader('Content-Type', $mimeType)
                ->setHeader('Content-Length', (string) filesize($filePath))
                ->setHeader('Content-Transfer-Encoding', 'binary')
                ->setHeader('Content-Disposition', 'inline; filename="' . $fileName . '"')
                ->setHeader('Cache-Control', 'private, max-age=3600')
                ->setBody(file_get_contents($filePath));
        } catch (\Exception $e) {
            log_message('error', 'Mobile serveDocument error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setBody('Internal server error');
        }
    }

    /**
     * Resolve absolute file path from document record
     */
    private function resolveAbsolutePathFromDocument(array $document): ?string
    {
        $relativePath = ltrim($document['file_path'] ?? '', '/');
        $basename = basename($relativePath);
        $candidates = [
            WRITEPATH . 'uploads/' . $relativePath,
            WRITEPATH . $relativePath,
            WRITEPATH . 'uploads/documents/' . $basename,
            FCPATH . $relativePath,
            FCPATH . 'uploads/' . $relativePath,
            FCPATH . 'documents/' . $basename,
            FCPATH . 'asset/documents/' . $basename,
            ROOTPATH . $relativePath,
            ROOTPATH . 'documents/' . $basename,
            ROOTPATH . 'public/documents/' . $basename,
        ];
        foreach ($candidates as $c) {
            if (is_file($c))
                return $c;
        }
        return null;
    }

    /**
     * Determine a safe filename with appropriate extension for streaming/downloading.
     */
    private function determineFileName(array $document, string $filePath, string $mimeType): string
    {
        $fileName = trim($document['original_filename'] ?? '');
        if ($fileName === '') {
            $fileName = trim($document['document_name'] ?? '');
        }
        if ($fileName === '') {
            $fileName = basename($filePath);
        }

        $extFromOrig = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $extFromPath = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        // If no extension on original name, use the path's extension
        if (!$extFromOrig && $extFromPath) {
            $fileName .= '.' . $extFromPath;
            $extFromOrig = $extFromPath;
        }

        // If still no extension, map from MIME
        if (!$extFromOrig) {
            $map = [
                'image/jpeg' => 'jpg',
                'image/jpg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif',
                'application/pdf' => 'pdf',
            ];
            if (isset($map[$mimeType])) {
                $fileName .= '.' . $map[$mimeType];
            }
        }

        // Sanitize filename
        $fileName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $fileName);

        return $fileName;
    }

    /**
     * Mobile document upload endpoint
     */
    public function uploadDocument()
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        // Get user_id from session or POST data for mobile compatibility
        $userId = $this->session->get('user_id');
        
        // Accept either session auth or explicit user_id for mobile
        if (!$userId) {
            $postUserId = $this->request->getPost('user_id');
            if ($postUserId) {
                $jsonUserId = (int)$postUserId;
                if ($jsonUserId > 0) {
                    $user = $this->userModel->find($jsonUserId);
                    if ($user && ($user['status'] ?? 'active') === 'active') {
                        $userId = $jsonUserId;
                    }
                }
            }
        }
        
        if (!$userId) {
            log_message('error', 'Mobile uploadDocument: User not logged in');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        // Validation rules - validate all fields
        $rules = [
            'document_type' => 'required|in_list[tax_declaration,title,survey_plan,id_document,authorization_letter,other]',
            'document_name' => 'required|min_length[3]',
            'document_file' => 'uploaded[document_file]|max_size[document_file,10240]'
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            log_message('error', 'Mobile uploadDocument validation failed: ' . json_encode($errors));
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $errors
            ])->setStatusCode(400);
        }

        $file = $this->request->getFile('document_file');
        if (!$file) {
            log_message('error', 'Mobile uploadDocument: No file uploaded');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No file uploaded'
            ])->setStatusCode(400);
        }

        if (!$file->isValid()) {
            $error = $file->getError();
            log_message('error', 'Mobile uploadDocument: Invalid file upload. Error: ' . $error);
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid file upload. Error code: ' . $error
            ])->setStatusCode(400);
        }

        // Additional file type validation
        $allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif'];
        $fileExtension = strtolower($file->getClientExtension());

        if (!in_array($fileExtension, $allowedExtensions)) {
            log_message('error', 'Mobile uploadDocument: Invalid file extension: ' . $fileExtension);
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid file type. Allowed types: PDF, DOC, DOCX, JPG, JPEG, PNG, GIF'
            ])->setStatusCode(400);
        }

        try {
            // Create upload directory if it doesn't exist
            $uploadPath = WRITEPATH . 'uploads/documents/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // Generate unique filename
            $newName = $file->getRandomName();
            $filePath = $uploadPath . $newName;

            // Move file
            $file->move($uploadPath, $newName);

            // Generate file hash
            $fileHash = hash_file('sha256', $filePath);

            // Check for duplicate
            if ($this->documentModel->where('file_hash', $fileHash)->first()) {
                unlink($filePath);
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This document has already been uploaded'
                ])->setStatusCode(400);
            }

            $data = [
                'user_id' => $userId,
                'document_type' => $this->request->getPost('document_type'),
                'document_name' => $this->request->getPost('document_name'),
                'property_id' => $this->request->getPost('property_id') ?: null,
                'transaction_id' => $this->request->getPost('transaction_id') ?: null,
                'original_filename' => $file->getClientName(),
                'file_path' => 'documents/' . $newName,
                'file_size' => $file->getSize(),
                'file_type' => $file->getClientMimeType(),
                'file_hash' => $fileHash,
                'verification_status' => 'pending',
                'notes' => $this->request->getPost('notes') ?: null,
                'is_required' => $this->request->getPost('is_required') ?? 0,
                'is_public' => $this->request->getPost('is_public') ?? 0
            ];

            $this->documentModel->insert($data);
            
            // Get the inserted ID (CodeIgniter returns the insert ID after insert)
            $documentId = (int)$this->documentModel->getInsertID();
            
            log_message('info', "Mobile uploadDocument: Insert returned ID: {$documentId} for user {$userId}");
            
            if (!$documentId || $documentId === 0) {
                $insertErrors = $this->documentModel->errors();
                log_message('error', "Mobile uploadDocument: Insert failed with errors: " . json_encode($insertErrors));
                throw new \Exception('Failed to insert document into database: ' . json_encode($insertErrors));
            }

            // Add the inserted ID to the data
            $data['id'] = $documentId;

            log_message('info', "Mobile uploadDocument: Document uploaded successfully by user {$userId} with ID {$documentId}");

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Document uploaded successfully',
                'data' => $data
            ])->setStatusCode(201);
        } catch (\Exception $e) {
            log_message('error', 'Mobile uploadDocument error: ' . $e->getMessage());
            log_message('error', 'Mobile uploadDocument stack trace: ' . $e->getTraceAsString());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage(),
                'error_code' => $e->getCode(),
                'trace' => $e->getTraceAsString()
            ])->setStatusCode(500);
        }
    }

    /**
     * Delete document (mobile endpoint)
     */
    public function deleteDocument($id)
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        // Get user_id from session or POST data for mobile compatibility
        $userId = $this->session->get('user_id');
        
        // Accept either session auth or explicit user_id for mobile
        if (!$userId) {
            $postUserId = $this->request->getPost('user_id');
            if ($postUserId) {
                $jsonUserId = (int)$postUserId;
                if ($jsonUserId > 0) {
                    $user = $this->userModel->find($jsonUserId);
                    if ($user && ($user['status'] ?? 'active') === 'active') {
                        $userId = $jsonUserId;
                    }
                }
            }
        }
        
        if (!$userId) {
            log_message('error', 'Mobile deleteDocument: User not logged in');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        try {
            // Check if document exists and user owns it
            $document = $this->documentModel->where('user_id', $userId)
                ->where('id', $id)
                ->first();

            if (!$document) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Document not found'
                ])->setStatusCode(404);
            }

            // Delete file
            $filePath = $this->resolveAbsolutePathFromDocument($document);
            if ($filePath && is_file($filePath)) {
                @unlink($filePath);
            }

            // Delete from database
            $deleted = $this->documentModel->delete($id);
            
            if (!$deleted) {
                log_message('error', 'Mobile deleteDocument: Failed to delete document from database');
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete document'
                ])->setStatusCode(500);
            }

            log_message('info', "Mobile deleteDocument: Document {$id} deleted successfully by user {$userId}");
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Document deleted successfully'
            ])->setStatusCode(200);
        } catch (\Exception $e) {
            log_message('error', 'Mobile deleteDocument error: ' . $e->getMessage());
            log_message('error', 'Mobile deleteDocument stack trace: ' . $e->getTraceAsString());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Delete failed: ' . $e->getMessage(),
                'error_code' => $e->getCode(),
                'trace' => $e->getTraceAsString()
            ])->setStatusCode(500);
        }
    }

    /**
     * Get notifications (mobile endpoint)
     */
    public function getNotifications()
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        // Get user_id from session or POST data for mobile compatibility
        $userId = $this->session->get('user_id');
        
        // Accept either session auth or explicit user_id for mobile
        if (!$userId) {
            $json = $this->request->getJSON(true);
            if ($json && isset($json['user_id'])) {
                $postUserId = (int)$json['user_id'];
                if ($postUserId > 0) {
                    $user = $this->userModel->find($postUserId);
                    if ($user && ($user['status'] ?? 'active') === 'active') {
                        $userId = $postUserId;
                    }
                }
            }
        }
        
        if (!$userId) {
            log_message('error', 'Mobile getNotifications: User not logged in');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        try {
            $limit = $this->request->getGet('limit') ?? $this->request->getPost('limit') ?? 50;
            $includeRead = filter_var($this->request->getGet('include_read') ?? $this->request->getPost('include_read') ?? false, FILTER_VALIDATE_BOOLEAN);
            $withDetails = filter_var($this->request->getGet('with_details') ?? $this->request->getPost('with_details') ?? false, FILTER_VALIDATE_BOOLEAN);

            // Use enhanced method if details are requested
            if ($withDetails) {
                try {
                    $notifications = $this->notificationModel->getUserNotificationsWithDetails($userId, !$includeRead, $limit);
                } catch (\Exception $e) {
                    log_message('error', 'Get notifications with details error: ' . $e->getMessage());
                    $notifications = [];
                }
            } else {
                $notifications = $this->notificationModel->getUserNotifications($userId, !$includeRead, $limit);
            }

            // Format notifications for mobile
            $formattedNotifications = array_map(function ($notification) {
                return [
                    'id' => $notification['id'],
                    'type' => $notification['type'],
                    'title' => $notification['title'],
                    'message' => $notification['message'],
                    'is_read' => (bool)$notification['is_read'],
                    'created_at' => $notification['created_at'],
                    'time_ago' => $this->getTimeAgo($notification['created_at']),
                    'priority' => $notification['priority'] ?? 'normal',
                    'related_type' => $notification['related_type'] ?? null,
                    'related_id' => $notification['related_id'] ?? null,
                ];
            }, $notifications);

            return $this->response->setJSON([
                'success' => true,
                'notifications' => $formattedNotifications,
                'total' => count($formattedNotifications),
                'unread_count' => $this->notificationModel->getUnreadCount($userId)
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Get notifications error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load notifications: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Mark notification as read (mobile endpoint)
     */
    public function markNotificationAsRead($id)
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        // Get user_id from session or POST data for mobile compatibility
        $userId = $this->session->get('user_id');
        
        // Accept either session auth or explicit user_id for mobile
        if (!$userId) {
            $json = $this->request->getJSON(true);
            if ($json && isset($json['user_id'])) {
                $postUserId = (int)$json['user_id'];
                if ($postUserId > 0) {
                    $user = $this->userModel->find($postUserId);
                    if ($user && ($user['status'] ?? 'active') === 'active') {
                        $userId = $postUserId;
                    }
                }
            }
        }
        
        if (!$userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        try {
            // Verify notification belongs to user
            $notification = $this->notificationModel->where('id', $id)->where('user_id', $userId)->first();
            
            if (!$notification) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Notification not found'
                ])->setStatusCode(404);
            }

            // Mark as read
            $this->notificationModel->update($id, [
                'is_read' => 1,
                'read_at' => date('Y-m-d H:i:s')
            ]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Notification marked as read',
                'unread_count' => $this->notificationModel->getUnreadCount($userId)
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Mark notification as read error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to mark notification as read'
            ])->setStatusCode(500);
        }
    }

    /**
     * Mark all notifications as read (mobile endpoint)
     */
    public function markAllNotificationsAsRead()
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        // Get user_id from session or POST data for mobile compatibility
        $userId = $this->session->get('user_id');
        
        // Accept either session auth or explicit user_id for mobile
        if (!$userId) {
            $json = $this->request->getJSON(true);
            if ($json && isset($json['user_id'])) {
                $postUserId = (int)$json['user_id'];
                if ($postUserId > 0) {
                    $user = $this->userModel->find($postUserId);
                    if ($user && ($user['status'] ?? 'active') === 'active') {
                        $userId = $postUserId;
                    }
                }
            }
        }
        
        if (!$userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        try {
            // Mark all unread notifications as read
            $this->notificationModel->where('user_id', $userId)->where('is_read', 0)->set([
                'is_read' => 1,
                'read_at' => date('Y-m-d H:i:s')
            ])->update();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'All notifications marked as read',
                'unread_count' => 0
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Mark all notifications as read error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to mark all notifications as read'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get notification details (mobile endpoint)
     */
    public function getNotificationDetails($id)
    {
        $this->setCorsHeaders();

        // Handle preflight
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        // Get user_id from session or POST data for mobile compatibility
        $userId = $this->session->get('user_id');
        
        // Accept either session auth or explicit user_id for mobile
        if (!$userId) {
            $json = $this->request->getJSON(true);
            if ($json && isset($json['user_id'])) {
                $postUserId = (int)$json['user_id'];
                if ($postUserId > 0) {
                    $user = $this->userModel->find($postUserId);
                    if ($user && ($user['status'] ?? 'active') === 'active') {
                        $userId = $postUserId;
                    }
                }
            }
        }
        
        if (!$userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        try {
            // Get notification with full context
            $notification = $this->notificationModel->getNotificationWithContext($id);

            if (!$notification || $notification['user_id'] != $userId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Notification not found'
                ])->setStatusCode(404);
            }

            return $this->response->setJSON([
                'success' => true,
                'notification' => $notification
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Get notification details error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load notification details'
            ])->setStatusCode(500);
        }
    }

    /**
     * Helper method to format time ago
     */
    private function getTimeAgo($dateTime)
    {
        $time = strtotime($dateTime);
        $now = time();
        $diff = $now - $time;
        if ($diff < 60) {
            return 'Just now';
        } elseif ($diff < 3600) {
            $minutes = floor($diff / 60);
            return $minutes . ' minute' . ($minutes > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 2592000) {
            $days = floor($diff / 86400);
            return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
        } else {
            return date('M j, Y', $time);
        }
    }

    // Chat/Messaging API Methods

    /**
     * Get all conversations for mobile user
     */
    public function getConversations()
    {
        $this->setCorsHeaders();
        
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');
        $json = $this->request->getJSON(true) ?: [];
        
        // Accept either session auth or explicit user_id for mobile
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            $conversations = $this->conversationModel->getUserActiveConversations($userId, 100, 0);
            
            // Add participant information for each conversation
            foreach ($conversations as &$conv) {
                $participants = $this->conversationModel->getParticipants($conv['id']);
                foreach ($participants as $p) {
                    if ($p['user_id'] != $userId) {
                        $user = $this->userModel->getSafeUserData($p['user_id']);
                        $conv['participant'] = $user;
                        break;
                    }
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => $conversations
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching conversations: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load conversations'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get conversation messages
     */
    public function getConversationMessages($conversationId)
    {
        $this->setCorsHeaders();
        
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');
        $json = $this->request->getJSON(true) ?: [];
        
        // Accept either session auth or explicit user_id for mobile
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            // Check if user is participant
            $isParticipant = $this->participantModel
                ->where('conversation_id', (int)$conversationId)
                ->where('user_id', $userId)
                ->first();

            if (!$isParticipant) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Access denied'
                ])->setStatusCode(403);
            }

            // Get pagination params
            $page = (int)($this->request->getGet('page') ?? 1);
            $perPage = (int)($this->request->getGet('per_page') ?? 20);
            
            // Get messages with pagination
            $result = $this->messageModel->getConversationMessagesWithPagination((int)$conversationId, $page, $perPage);

            // Mark conversation as read
            $this->messengerReadService->markConversationAsRead((int)$conversationId, $userId);

            return $this->response->setJSON([
                'success' => true,
                'data' => $result['messages'],
                'pagination' => $result['pagination']
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching messages: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load messages'
            ])->setStatusCode(500);
        }
    }

    /**
     * Send message in conversation
     */
    public function sendConversationMessage($conversationId)
    {
        $this->setCorsHeaders();
        
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');
        $json = $this->request->getJSON(true) ?: [];
        
        // Accept either session auth or explicit user_id for mobile
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            // Check if user is participant
            $isParticipant = $this->participantModel
                ->where('conversation_id', (int)$conversationId)
                ->where('user_id', $userId)
                ->first();

            if (!$isParticipant) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Access denied'
                ])->setStatusCode(403);
            }

            $body = $json['body'] ?? '';
            $type = $json['type'] ?? 'text';

            if (empty($body)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Message body is required'
                ])->setStatusCode(400);
            }

            $messageId = $this->messageModel->sendMessage((int)$conversationId, $userId, trim($body), $type);
            
            return $this->response->setJSON([
                'success' => true,
                'data' => ['message_id' => $messageId]
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error sending message: ' . $e->getMessage() . ' Trace: ' . $e->getTraceAsString());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to send message',
                'error' => $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Create new conversation
     */
    public function createConversation()
    {
        $this->setCorsHeaders();
        
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');
        $json = $this->request->getJSON(true) ?: [];
        
        // Accept either session auth or explicit user_id for mobile
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            $subject = $json['subject'] ?? '';
            $contextType = $json['context_type'] ?? 'general';
            $contextId = $json['context_id'] ?? null;
            $assessorId = (int)($json['assessor_id'] ?? 0);
            $initialMessage = $json['initial_message'] ?? '';

            if (empty($subject)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Subject is required'
                ])->setStatusCode(400);
            }

            $conversationId = $this->conversationModel->createConversation([
                'subject' => $subject,
                'context_type' => $contextType,
                'context_id' => $contextId ?: null,
            ]);

            $this->participantModel->addParticipant($conversationId, $userId, 'owner');
            
            if ($assessorId) {
                $this->participantModel->addParticipant($conversationId, $assessorId, 'assessor');
            }

            // Send initial message if provided
            if (!empty($initialMessage)) {
                $this->messageModel->sendMessage($conversationId, $userId, trim($initialMessage), 'text');
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => ['conversation_id' => $conversationId]
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error creating conversation: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create conversation'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get assessors list for chat
     */
    public function getChatAssessors()
    {
        $this->setCorsHeaders();
        
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        try {
            $assessors = $this->userModel->where('role', 'assessor')
                ->where('status', 'active')
                ->select('user_id, firstname, lastname, email, position, department')
                ->findAll();

            return $this->response->setJSON([
                'success' => true,
                'data' => $assessors
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching assessors: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load assessors'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get unread count for conversations
     */
    public function getConversationUnreadCount()
    {
        $this->setCorsHeaders();
        
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');
        $json = $this->request->getJSON(true) ?: [];
        
        // Accept either session auth or explicit user_id for mobile
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            $unreadCount = $this->messengerReadService->getTotalUnreadCount($userId);
            
            return $this->response->setJSON([
                'success' => true,
                'data' => ['unread_count' => $unreadCount]
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching unread count: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load unread count'
            ])->setStatusCode(500);
        }
    }

    /**
     * Mark conversation as read
     */
    public function markConversationAsRead($conversationId)
    {
        $this->setCorsHeaders();
        
        if ($this->request->getMethod() === 'options') {
            return $this->options();
        }

        $userId = $this->session->get('user_id');
        $json = $this->request->getJSON(true) ?: [];
        
        // Accept either session auth or explicit user_id for mobile
        if (!$this->session->get('logged_in')) {
            $jsonUserId = isset($json['user_id']) ? (int)$json['user_id'] : 0;
            if ($jsonUserId > 0) {
                $user = $this->userModel->find($jsonUserId);
                if ($user && ($user['status'] ?? 'active') === 'active') {
                    $userId = $jsonUserId;
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'User not found or inactive'
                    ])->setStatusCode(401);
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Not authenticated'
                ])->setStatusCode(401);
            }
        }

        try {
            // Check if user is participant
            $isParticipant = $this->participantModel
                ->where('conversation_id', (int)$conversationId)
                ->where('user_id', $userId)
                ->first();

            if (!$isParticipant) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Access denied'
                ])->setStatusCode(403);
            }

            $success = $this->messengerReadService->markConversationAsRead((int)$conversationId, $userId);

            if ($success) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Conversation marked as read'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to mark as read'
                ])->setStatusCode(500);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error marking conversation as read: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to mark as read'
            ])->setStatusCode(500);
        }
    }
}
