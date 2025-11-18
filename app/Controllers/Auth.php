<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends BaseController
{
    protected $userModel;
    protected $session;
    protected $validation;

    public function __construct()
    {
        $this->userModel = new UserModel();

        // Initialize session with error handling
        try {
            $this->session = session();
        } catch (\Exception $e) {
            // If session is corrupted, destroy it and start fresh
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_destroy();
            }
            $this->session = session();
            log_message('warning', 'Session was corrupted and restarted in Auth: ' . $e->getMessage());
        }

        $this->validation = \Config\Services::validation();
    }

    public function register()
    {
        return view('auth/register');
    }

    public function register_ac()
    {
        helper(['form']);

        if (!$this->validate($this->userModel->validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'firstname' => $this->request->getPost('firstname'),
            'lastname' => $this->request->getPost('lastname'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'role' => $this->request->getPost('role'),
        ];

        $this->userModel->save($data);

        return redirect()->to('auth/login')->with('success', 'Registration successful! You can now log in.');
    }

    public function login()
    {
        if ($this->session->get('logged_in')) {
            switch ($this->session->get('role')) {
                case 'owner':
                    return redirect()->to('public/owner');
                case 'assessor':
                    return redirect()->to('public/assessor');
                case 'admin':
                    return redirect()->to('public/admin');
                default:
                    return redirect()->to('/');
            }
        }
        return view('auth/login');
    }



    public function login_ac()
    {
        helper(['form']);

        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            // Check if this is an API request
            if ($this->request->isAJAX() || $this->request->getHeader('X-Requested-With') === 'XMLHttpRequest') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $this->validator->getErrors()
                ])->setStatusCode(400);
            }
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = $this->userModel->where('email', $this->request->getPost('email'))->first();

        if ($user && password_verify($this->request->getPost('password'), $user['password'])) {
            $this->session->set([
                'logged_in' => true,
                'user_id' => $user['user_id'],
                'role' => $user['role']
            ]);

            // Check if this is an API request
            if ($this->request->isAJAX() || $this->request->getHeader('X-Requested-With') === 'XMLHttpRequest') {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Login successful!',
                    'user' => [
                        'user_id' => $user['user_id'],
                        'email' => $user['email'],
                        'firstname' => $user['firstname'],
                        'lastname' => $user['lastname'],
                        'role' => $user['role']
                    ]
                ])->setStatusCode(200);
            }

            // Web request - redirect as before
            switch ($user['role']) {
                case 'owner':
                    return redirect()->to('public/owner')->with('success', 'Login successful!');
                case 'assessor':
                    return redirect()->to('public/assessor')->with('success', 'Login successful!');
                case 'admin':
                    return redirect()->to('public/admin')->with('success', 'Login successful!');
                default:
                    return redirect()->to('/')->with('success', 'Login successful!');
            }
        }

        // Login failed
        if ($this->request->isAJAX() || $this->request->getHeader('X-Requested-With') === 'XMLHttpRequest') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid email or password'
            ])->setStatusCode(401);
        }

        return redirect()->back()->withInput()->with('error', 'Invalid email or password');
    }

    public function portal()
    {
        return view('home');
    }

    public function forgotPassword()
    {
        return view('auth/forgot_password');
    }

    public function forgotPasswordAction()
    {
        helper(['form']);

        $rules = [
            'email' => 'required|valid_email'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userEmail = $this->request->getPost('email');
        $user = $this->userModel->where('email', $userEmail)->first();

        if (!$user) {
            // Don't reveal if email exists or not for security
            return redirect()->back()->with('success', 'If an account with that email exists, a password reset link has been sent.');
        }

        // Generate reset token
        $resetToken = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Store reset token in user record
        $updateData = [
            'reset_token' => $resetToken,
            'reset_token_expires' => $expiresAt,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $updateResult = $this->userModel->update($user['user_id'], $updateData);

        if (!$updateResult) {
            log_message('error', "Failed to update reset token for user {$userEmail}. User ID: {$user['user_id']}");
            log_message('error', "Update data: " . json_encode($updateData));
            log_message('error', "Database error: " . $this->userModel->db->error());
        } else {
            log_message('info', "Reset token stored for user {$userEmail}. User ID: {$user['user_id']}");
        }

        // Send email with reset link
        $resetLink = base_url("auth/reset-password?token={$resetToken}");

        try {
            $emailService = \Config\Services::email();

            // Configure email settings - use same pattern as working Application controller
            $fromEmail = getenv('app.emailFromEmail') ?: 'AssessorsSystem@gmail.com';
            $fromName = getenv('app.emailFromName') ?: "Assessor's Office";

            $emailService->setFrom($fromEmail, $fromName);
            $emailService->setTo($userEmail);
            $emailService->setSubject('Password Reset Request - iAssess');

            // Use simple text message like the working Application controller
            $message = "Hello {$user['firstname']},\n\n" .
                "We received a request to reset your iAssess account password.\n\n" .
                "Reset your password using this link (valid for 1 hour):\n" . $resetLink . "\n\n" .
                "If you did not request this, you can ignore this email.\n\n" .
                "Best regards,\nAssessor's Office";

            $emailService->setMessage($message);

            if ($emailService->send()) {
                log_message('info', "Password reset email sent successfully to: {$userEmail}");
            } else {
                // Log detailed transport debug output for troubleshooting
                log_message('error', "Failed to send password reset email to {$userEmail}. Debug: " . $emailService->printDebugger(['headers']));
                // Still show success message for security (don't reveal email failure)
            }
        } catch (\Exception $e) {
            log_message('error', "Password reset email error: " . $e->getMessage());
            // Still show success message for security
        }

        return redirect()->back()->with('success', 'If an account with that email exists, a password reset link has been sent.');
    }


    /**
     * Build HTML email template for password reset
     */
    private function buildPasswordResetEmail($user, $resetLink)
    {
        $userName = trim($user['firstname'] . ' ' . $user['lastname']);
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Password Reset Request</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 20px; background-color: #f4f4f4; }
                .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
                .header { text-align: center; margin-bottom: 30px; }
                .logo { color: #8e1616; font-size: 24px; font-weight: bold; }
                .content { margin: 20px 0; }
                .button { display: inline-block; background-color: #8e1616; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                .button:hover { background-color: #000; }
                .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; font-size: 12px; color: #666; text-align: center; }
                .warning { background-color: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 15px 0; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <div class="logo">iAssess - City Assessor Office</div>
                </div>
                
                <div class="content">
                    <h2>Password Reset Request</h2>
                    
                    <p>Hello ' . htmlspecialchars($userName) . ',</p>
                    
                    <p>We received a request to reset your password for your iAssess account. If you made this request, click the button below to reset your password:</p>
                    
                    <div style="text-align: center;">
                        <a href="' . $resetLink . '" class="button">Reset My Password</a>
                    </div>
                    
                    <p>Or copy and paste this link into your browser:</p>
                    <p style="word-break: break-all; background: #f8f9fa; padding: 10px; border-radius: 3px;">' . $resetLink . '</p>
                    
                    <div class="warning">
                        <strong>Important:</strong>
                        <ul>
                            <li>This link will expire in 1 hour (' . $expiresAt . ')</li>
                            <li>If you did not request this password reset, please ignore this email</li>
                            <li>Your password will not be changed until you click the link above</li>
                        </ul>
                    </div>
                    
                    <p>If you continue to have problems, please contact our support team.</p>
                    
                    <p>Best regards,<br>
                    Iriga City Assessor\'s Office</p>
                </div>
                
                <div class="footer">
                    <p>This is an automated message. Please do not reply to this email.</p>
                    <p>&copy; ' . date('Y') . ' Iriga City Assessor\'s Office. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>';
    }

    public function logout()
    {
        // Get user info before destroying session for logging
        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');

        // Log the logout activity (optional - you could add this to a log table)
        log_message('info', "User logout: ID {$userId}, Role {$userRole}");

        // Clear all session data
        $this->session->destroy();

        // Clear any cookies (if you're using remember me functionality)
        helper('cookie');
        delete_cookie('remember_token');
        delete_cookie('user_preferences');

        // Set cache control headers to prevent back button issues
        $this->response->setHeader('Cache-Control', 'no-cache, no-store, must-revalidate');
        $this->response->setHeader('Pragma', 'no-cache');
        $this->response->setHeader('Expires', '0');

        return redirect()->to('auth/login')->with('success', 'You have been logged out successfully.');
    }

    public function resetPassword()
    {
        $token = $this->request->getGet('token');
        $data = ['token' => $token];
        return view('auth/reset-password', $data);
    }

    public function updatePassword()
    {
        helper(['form']);

        $rules = [
            'token' => 'required',
            'password' => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $token = $this->request->getPost('token');
        $password = $this->request->getPost('password');

        // Find user with valid reset token
        $user = $this->userModel->where('reset_token', $token)
            ->where('reset_token_expires >', date('Y-m-d H:i:s'))
            ->first();

        if (!$user) {
            return redirect()->to('auth/forgot-password')->with('error', 'Invalid or expired reset token.');
        }

        try {
            // Update password and clear reset token
            $updateData = [
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Clear reset token fields
            $updateData['reset_token'] = null;
            $updateData['reset_token_expires'] = null;

            $this->userModel->update($user['user_id'], $updateData);

            log_message('info', "Password reset successfully for user: {$user['email']}");

            return redirect()->to('auth/login')->with('success', 'Password updated successfully. Please log in with your new password.');

        } catch (\Exception $e) {
            log_message('error', "Password update error: " . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while updating your password. Please try again.');
        }
    }

    public function owner()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return redirect()->to('auth/login')->with('error', 'Please log in as an owner.');
        }

        $user = $this->userModel->getUser($this->session->get('user_id'));

        if (!$user) {
            $this->session->destroy();
            return redirect()->to('auth/login')->with('error', 'User not found.');
        }

        $data = [
            'user' => $user,
            'property_count' => 0, // Replace with actual query
            'pending_applications' => 0 // Replace with actual query
        ];

        return view('public/owner', $data);
    }

    public function update_profile()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            if ($this->request->isAJAX() || $this->request->getHeader('Accept') === 'application/json') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Authentication required.'
                ])->setStatusCode(401);
            }
            return redirect()->to('auth/login')->with('error', 'Please log in as an owner.');
        }

        $allowedKeys = [
            'firstname',
            'lastname',
            'email',
            'phone',
            'alt_phone',
            'language',
            'timezone',
            'address_line1',
            'address_line2',
            'barangay',
            'city',
            'province',
            'zip_code'
        ];
        $validationRules = array_intersect_key($this->userModel->validationRules, array_flip($allowedKeys));
        // Add a placeholder rule so CI can resolve {user_id} in the email is_unique rule
        $validationRules['user_id'] = 'permit_empty';

        // Accept JSON or form data and inject current user_id for unique email rule
        $userId = $this->session->get('user_id');
        $input = $this->request->getJSON(true) ?: $this->request->getPost();
        $input['user_id'] = $userId;

        // Merge with current user so required fields exist even if not provided
        $currentUser = $this->userModel->getUser($userId) ?: [];
        foreach (['firstname', 'lastname', 'email', 'phone', 'alt_phone', 'language', 'timezone', 'address_line1', 'address_line2', 'barangay', 'city', 'province', 'zip_code'] as $key) {
            if (!array_key_exists($key, $input)) {
                // Support UI sending 'zip' instead of 'zip_code'
                if ($key === 'zip_code' && isset($input['zip'])) {
                    $input['zip_code'] = $input['zip'];
                } else {
                    $input[$key] = $currentUser[$key] ?? null;
                }
            }
        }

        $this->validation->setRules($validationRules);
        if (!$this->validation->run($input)) {
            $errors = $this->validation->getErrors();
            if ($this->request->isAJAX() || $this->request->getHeader('Accept') === 'application/json') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $errors
                ])->setStatusCode(400);
            }
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        // Build update data from parsed input
        $data = [
            'firstname' => $input['firstname'] ?? null,
            'lastname' => $input['lastname'] ?? null,
            'email' => $input['email'] ?? null,
            'phone' => $input['phone'] ?? null,
            'alt_phone' => $input['alt_phone'] ?? null,
            'language' => $input['language'] ?? null,
            'timezone' => $input['timezone'] ?? null,
            'address_line1' => $input['address_line1'] ?? null,
            'address_line2' => $input['address_line2'] ?? null,
            'barangay' => $input['barangay'] ?? null,
            'city' => $input['city'] ?? null,
            'province' => $input['province'] ?? null,
            'zip_code' => $input['zip_code'] ?? ($input['zip'] ?? null),
        ];

        if ($file = $this->request->getFile('profile_picture')) {
            if ($file->isValid()) {
                $newName = $file->getRandomName();
                $uploadPath = ROOTPATH . 'public/uploads/profile_pictures';
                if (!is_dir($uploadPath)) {
                    @mkdir($uploadPath, 0755, true);
                }
                $file->move($uploadPath, $newName);
                // Store only filename; views prepend uploads/profile_pictures/
                $data['profile_picture'] = $newName;
            }
        }

        $this->userModel->update($this->session->get('user_id'), $data);
        if ($this->request->isAJAX() || $this->request->getHeader('Accept') === 'application/json') {
            $updated = $this->userModel->getUser($this->session->get('user_id'));
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Profile updated successfully',
                'user' => $updated
            ]);
        }
        return redirect()->to('public/owner')->with('success', 'Profile updated successfully');
    }

    public function update_settings()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'owner') {
            return redirect()->to('auth/login')->with('error', 'Please log in as an owner.');
        }

        $validationRules = array_intersect_key($this->userModel->validationRules, array_flip(['language', 'notifications']));
        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $notifications = [
            'email' => $this->request->getPost('notifications')['email'] ?? false,
            'sms' => $this->request->getPost('notifications')['sms'] ?? false
        ];

        $data = [
            'language' => $this->request->getPost('language'),
            'notifications' => json_encode($notifications)
        ];

        $this->userModel->update($this->session->get('user_id'), $data);
        return redirect()->to('public/owner')->with('success', 'Settings updated successfully');
    }

    public function assessor()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return redirect()->to('auth/login')->with('error', 'Please log in as an assessor.');
        }
        return view('public/assessor');
    }

    public function admin()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'admin') {
            return redirect()->to('auth/login')->with('error', 'Please log in as an admin.');
        }
        return view('public/admin');
    }
    public function updateUserStatus()
    {
        // This method can be used to update user status in real-time
        // Placeholder: Implement logic to update user status
        // For example, you could update the last active timestamp in the database
        $userId = $this->session->get('user_id');
        if ($userId) {
            $this->userModel->update($userId, ['last_active' => date('Y-m-d H:i:s')]);
        }
        // Optionally, you can return a response or update the session
        return $this->response->setJSON(['status' => 'success']);
    }

}
