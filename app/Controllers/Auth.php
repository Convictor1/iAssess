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
        }
        else{
            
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
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = $this->userModel->where('email', $this->request->getPost('email'))->first();

        if ($user && password_verify($this->request->getPost('password'), $user['password'])) {
            $this->session->set([
                'logged_in' => true,
                'user_id' => $user['user_id'],
                'role' => $user['role']
            ]);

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
            return redirect()->to('auth/login')->with('error', 'Please log in as an owner.');
        }

        $validationRules = array_intersect_key($this->userModel->validationRules, array_flip(['firstname', 'lastname', 'email', 'phone']));
        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'firstname' => $this->request->getPost('firstname'),
            'lastname' => $this->request->getPost('lastname'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone')
        ];

        if ($file = $this->request->getFile('profile_picture')) {
            if ($file->isValid()) {
                $newName = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads', $newName);
                $data['profile_picture'] = 'uploads/' . $newName;
            }
        }

        $this->userModel->update($this->session->get('user_id'), $data);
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
