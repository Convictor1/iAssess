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
        'reset_token',
        'reset_token_expires',
        'role',
        'department',
        'position',
        'status',
        'language',
        'timezone',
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
        $result = $this->find($id);
        return $result ? (array) $result : null;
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

        $userArray = (array) $user;
        return password_verify($password, $userArray['password']);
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
        if (!$user) {
            return false;
        }

        $userArray = (array) $user;
        return $userArray['role'] === $role;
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
        // Skip property owner record creation to avoid errors
        // The property owner data is managed separately from user data
        // This prevents insert failures due to missing PropertyOwnerModel fields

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
        // Skip property owner record update to avoid errors
        // The property owner data is managed separately from user data
        // This prevents update failures due to missing PropertyOwnerModel methods

        return $data;
    }

    /**
     * Get users for chat (opposite role)
     */
    public function getUsersForChat($currentUserId, $currentUserType)
    {
        $oppositeRole = $currentUserType === 'owner' ? 'assessor' : 'owner';

        $builder = $this->db->table('users');
        $builder->select('user_id, firstname, lastname, email, profile_picture, position, department, status');
        $builder->where('role', $oppositeRole);
        $builder->where('status', 'active');
        $builder->where('user_id !=', $currentUserId);
        $builder->orderBy('firstname', 'ASC');

        return $builder->get()->getResultArray();
    }

    /**
     * Get user data with only safe fields (excludes password and sensitive data)
     * 
     * @param int $userId
     * @return array|null
     */
    public function getSafeUserData($userId)
    {
        $result = $this->select('user_id, firstname, lastname, email, username, phone, alt_phone, 
                            address_line1, address_line2, barangay, city, province, zip_code, 
                            role, department, position, status, profile_picture, created_at, updated_at')
            ->find($userId);
        return $result ? (array) $result : null;
    }

    /**
     * Get multiple users with only safe fields
     * 
     * @param array $userIds
     * @return array
     */
    public function getSafeUserDataMultiple($userIds)
    {
        if (empty($userIds)) {
            return [];
        }

        return $this->select('user_id, firstname, lastname, email, username, phone, alt_phone, 
                            address_line1, address_line2, barangay, city, province, zip_code, 
                            role, department, position, status, profile_picture, created_at, updated_at')
            ->whereIn('user_id', $userIds)
            ->findAll();
    }
}
