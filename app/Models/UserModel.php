<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'user_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        'firstname',
        'lastname',
        'email',
        'username',
        'phone',
        'alt_phone',
        'password',
        'role',
        'department',
        'position',
        'status',
        'language',
        'timezone',
        'notifications',
        'profile_picture',
        'address_line1',
        'address_line2',
        'barangay',
        'city',
        'province',
        'zip_code'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'firstname' => 'required|min_length[2]|max_length[255]',
        'lastname' => 'required|min_length[2]|max_length[255]',
        'email' => 'required|valid_email|max_length[255]|is_unique[users.email,user_id,{user_id}]',
        'phone' => 'permit_empty|max_length[20]',
        'alt_phone' => 'permit_empty|max_length[20]',
        'password' => 'required|min_length[8]',
        'role' => 'required|in_list[owner,assessor,admin]',
        'language' => 'permit_empty|in_list[en,tl,es]',
        'timezone' => 'permit_empty|max_length[50]',
        'notifications' => 'permit_empty',
        'address_line1' => 'permit_empty|max_length[255]',
        'address_line2' => 'permit_empty|max_length[255]',
        'barangay' => 'permit_empty|max_length[100]',
        'city' => 'permit_empty|max_length[100]',
        'province' => 'permit_empty|max_length[100]',
        'zip_code' => 'permit_empty|max_length[10]'
    ];

    protected $validationMessages = [
        'firstname' => [
            'required' => 'First name is required',
            'min_length' => 'First name must be at least 2 characters long'
        ],
        'lastname' => [
            'required' => 'Last name is required',
            'min_length' => 'Last name must be at least 2 characters long'
        ],
        'email' => [
            'required' => 'Email is required',
            'valid_email' => 'Please provide a valid email address',
            'is_unique' => 'Email address already exists'
        ],
        'password' => [
            'required' => 'Password is required',
            'min_length' => 'Password must be at least 8 characters long'
        ],
        'role' => [
            'required' => 'User role is required'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    protected $allowCallbacks = true;
    protected $beforeInsert = ['beforeInsert'];
    protected $afterInsert = ['afterInsert'];
    protected $beforeUpdate = ['beforeUpdate'];
    protected $afterUpdate = ['afterUpdate'];

    /**
     * Retrieve a user by ID
     */
    public function getUser(int $id): ?array
    {
        return $this->find($id);
    }

    /**
     * Get user by email
     */
    public function getUserByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }

    /**
     * Get users by role
     */
    public function getUsersByRole(string $role): array
    {
        return $this->where('role', $role)
            ->orderBy('firstname', 'ASC')
            ->orderBy('lastname', 'ASC')
            ->findAll();
    }

    /**
     * Update user profile
     */
    public function updateProfile(int $userId, array $data): bool
    {
        // Remove sensitive fields that shouldn't be updated via profile
        unset($data['password'], $data['role'], $data['user_id']);

        return $this->update($userId, $data);
    }

    /**
     * Update user password
     */
    public function updatePassword(int $userId, string $newPassword): bool
    {
        return $this->update($userId, [
            'password' => password_hash($newPassword, PASSWORD_BCRYPT)
        ]);
    }

    /**
     * Verify user password
     */
    public function verifyPassword(int $userId, string $password): bool
    {
        $user = $this->find($userId);
        if (!$user) {
            return false;
        }

        return password_verify($password, $user['password']);
    }

    /**
     * Get user statistics
     */
    public function getUserStats(): array
    {
        $results = $this->select('role, COUNT(*) as count')
            ->groupBy('role')
            ->findAll();

        $stats = [
            'total' => 0,
            'owner' => 0,
            'assessor' => 0,
            'admin' => 0
        ];

        foreach ($results as $result) {
            $stats[$result['role']] = $result['count'];
            $stats['total'] += $result['count'];
        }

        return $stats;
    }

    /**
     * Search users
     */
    public function searchUsers(string $searchTerm, string $role = null): array
    {
        $builder = $this->groupStart()
            ->like('firstname', $searchTerm)
            ->orLike('lastname', $searchTerm)
            ->orLike('email', $searchTerm)
            ->groupEnd();

        if ($role) {
            $builder->where('role', $role);
        }

        return $builder->orderBy('firstname', 'ASC')
            ->orderBy('lastname', 'ASC')
            ->findAll();
    }

    /**
     * Get full name
     */
    public function getFullName(array $user): string
    {
        return trim($user['firstname'] . ' ' . $user['lastname']);
    }

    /**
     * Check if user has role
     */
    public function hasRole(int $userId, string $role): bool
    {
        $user = $this->find($userId);
        return $user && $user['role'] === $role;
    }

    /**
     * Get active assessors
     */
    public function getActiveAssessors(): array
    {
        return $this->getUsersByRole('assessor');
    }

    protected function beforeInsert(array $data): array
    {
        // Hash password if not already hashed
        if (isset($data['data']['password']) && !password_get_info($data['data']['password'])['algo']) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_BCRYPT);
        }

        return $data;
    }

    protected function afterInsert(array $data): array
    {
        // Create property owner record if role is 'owner'
        if (isset($data['data']['role']) && $data['data']['role'] === 'owner') {
            $propertyOwnerModel = new PropertyOwnerModel();
            $propertyOwnerModel->insert([
                'user_id' => $data['id'],
                'owner_type' => 'individual',
                'first_name' => $data['data']['firstname'],
                'last_name' => $data['data']['lastname'],
                'email' => $data['data']['email'],
                'contact_number' => $data['data']['phone'] ?? null
            ]);
        }

        return $data;
    }

    protected function beforeUpdate(array $data): array
    {
        // Hash password if being updated and not already hashed
        if (isset($data['data']['password']) && !password_get_info($data['data']['password'])['algo']) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_BCRYPT);
        }

        return $data;
    }

    protected function afterUpdate(array $data): array
    {
        // Update property owner record if user details changed
        if (isset($data['id']) && (isset($data['data']['firstname']) || isset($data['data']['lastname']) || isset($data['data']['email']) || isset($data['data']['phone']))) {
            $user = $this->find($data['id']);
            if ($user && $user['role'] === 'owner') {
                $propertyOwnerModel = new PropertyOwnerModel();
                $owner = $propertyOwnerModel->getByUserId($data['id']);

                if ($owner) {
                    $updateData = [];
                    if (isset($data['data']['firstname']))
                        $updateData['first_name'] = $data['data']['firstname'];
                    if (isset($data['data']['lastname']))
                        $updateData['last_name'] = $data['data']['lastname'];
                    if (isset($data['data']['email']))
                        $updateData['email'] = $data['data']['email'];
                    if (isset($data['data']['phone']))
                        $updateData['contact_number'] = $data['data']['phone'];

                    if (!empty($updateData)) {
                        $propertyOwnerModel->update($owner['id'], $updateData);
                    }
                }
            }
        }

        return $data;
    }
}
