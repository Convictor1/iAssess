<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class AuthController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Mobile app login endpoint
     */
    public function login()
    {
        try {
            $json = $this->request->getJSON();

            if (!$json) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid JSON data'
                ])->setStatusCode(400);
            }

            $email = $json->email ?? '';
            $password = $json->password ?? '';

            if (empty($email) || empty($password)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Email and password are required'
                ])->setStatusCode(400);
            }

            // Find user by email
            $user = $this->userModel->where('email', $email)->first();

            if (!$user) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid credentials'
                ])->setStatusCode(401);
            }

            // Verify password
            if (!password_verify($password, $user['password'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid credentials'
                ])->setStatusCode(401);
            }

            // Check if user is active
            if ($user['status'] !== 'active') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Account is not active'
                ])->setStatusCode(401);
            }

            // Generate JWT token (simple implementation)
            $token = $this->generateToken($user);

            // Update last login
            $this->userModel->update($user['user_id'], [
                'last_login' => date('Y-m-d H:i:s')
            ]);

            // Remove sensitive data
            unset($user['password']);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Login successful',
                'token' => $token,
                'user' => $user
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Mobile login error: ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Internal server error'
            ])->setStatusCode(500);
        }
    }

    /**
     * Mobile app registration endpoint
     */
    public function register()
    {
        try {
            $json = $this->request->getJSON();

            if (!$json) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid JSON data'
                ])->setStatusCode(400);
            }

            // Validate required fields
            $requiredFields = ['firstname', 'lastname', 'email', 'password'];
            foreach ($requiredFields as $field) {
                if (empty($json->$field)) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => ucfirst($field) . ' is required'
                    ])->setStatusCode(400);
                }
            }

            // Check if email already exists
            if ($this->userModel->where('email', $json->email)->first()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Email already exists'
                ])->setStatusCode(400);
            }

            // Prepare user data
            $userData = [
                'firstname' => $json->firstname,
                'lastname' => $json->lastname,
                'email' => $json->email,
                'password' => password_hash($json->password, PASSWORD_DEFAULT),
                'role' => $json->role ?? 'owner',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s')
            ];

            // Optional fields
            if (!empty($json->username))
                $userData['username'] = $json->username;
            if (!empty($json->phone))
                $userData['phone'] = $json->phone;

            // Insert user
            $userId = $this->userModel->insert($userData);

            if (!$userId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create user'
                ])->setStatusCode(500);
            }

            // Get created user
            $user = $this->userModel->find($userId);
            unset($user['password']);

            // Generate token
            $token = $this->generateToken($user);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Registration successful',
                'token' => $token,
                'user' => $user
            ])->setStatusCode(201);

        } catch (\Exception $e) {
            log_message('error', 'Mobile registration error: ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Internal server error'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get current user profile
     */
    public function profile()
    {
        try {
            $token = $this->request->getHeaderLine('Authorization');

            if (!$token || !str_starts_with($token, 'Bearer ')) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Authorization token required'
                ])->setStatusCode(401);
            }

            $token = substr($token, 7); // Remove 'Bearer ' prefix
            $user = $this->validateToken($token);

            if (!$user) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid or expired token'
                ])->setStatusCode(401);
            }

            unset($user['password']);

            return $this->response->setJSON([
                'success' => true,
                'user' => $user
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Mobile profile error: ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Internal server error'
            ])->setStatusCode(500);
        }
    }

    /**
     * Refresh token endpoint
     */
    public function refresh()
    {
        try {
            $token = $this->request->getHeaderLine('Authorization');

            if (!$token || !str_starts_with($token, 'Bearer ')) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Authorization token required'
                ])->setStatusCode(401);
            }

            $token = substr($token, 7); // Remove 'Bearer ' prefix
            $user = $this->validateToken($token);

            if (!$user) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid or expired token'
                ])->setStatusCode(401);
            }

            // Generate new token
            $newToken = $this->generateToken($user);

            return $this->response->setJSON([
                'success' => true,
                'token' => $newToken
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Mobile token refresh error: ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Internal server error'
            ])->setStatusCode(500);
        }
    }

    /**
     * Logout endpoint
     */
    public function logout()
    {
        // For JWT tokens, we can't invalidate them server-side
        // The client should remove the token
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
    }

    /**
     * Generate a simple token (in production, use proper JWT library)
     */
    private function generateToken($user)
    {
        $payload = [
            'user_id' => $user['user_id'],
            'email' => $user['email'],
            'role' => $user['role'],
            'iat' => time(),
            'exp' => time() + (60 * 60 * 24 * 7) // 7 days
        ];

        return base64_encode(json_encode($payload));
    }

    /**
     * Validate token (simple implementation)
     */
    private function validateToken($token)
    {
        try {
            $payload = json_decode(base64_decode($token), true);

            if (!$payload || !isset($payload['user_id']) || !isset($payload['exp'])) {
                return false;
            }

            // Check if token is expired
            if ($payload['exp'] < time()) {
                return false;
            }

            // Get user from database
            $user = $this->userModel->find($payload['user_id']);

            if (!$user || $user['status'] !== 'active') {
                return false;
            }

            return $user;

        } catch (\Exception $e) {
            return false;
        }
    }
}
