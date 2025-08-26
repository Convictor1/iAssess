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
        $this->session = session();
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
        } else {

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
        return view('auth/reset-password');
    }

    public function updatePassword()
    {
        // Implement password update logic
        // Placeholder: Add validation and update logic as needed
        return redirect()->to('auth/login')->with('success', 'Password updated successfully.');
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
