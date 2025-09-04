<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\NotificationModel;

class DocumentModel extends Model
{
    protected $table = 'documents';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        'user_id',
        'property_id',
        // 'appointment_id' removed per requirement
        'transaction_id',
        'document_type',
        'document_name',
        'original_filename',
        'file_path',
        'file_size',
        'file_type',
        'file_hash',
        'verification_status',
        'verified_by',
        'verified_at',
        'expiry_date',
        'rejection_reason',
        'is_required',
        'is_public',
        'notes'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'user_id' => 'required|integer',
        'transaction_id' => 'permit_empty|integer',
        'document_type' => 'required|in_list[tax_declaration,title,survey_plan,id_document,authorization_letter,other]',
        'document_name' => 'required|max_length[255]',
        'original_filename' => 'required|max_length[255]',
        'file_path' => 'required|max_length[500]',
        'file_size' => 'required|integer',
        'file_type' => 'required|max_length[50]',
        'file_hash' => 'required|max_length[64]|is_unique[documents.file_hash]',
        'verification_status' => 'permit_empty|in_list[pending,verified,rejected,expired]'
    ];

    protected $validationMessages = [
        'user_id' => [
            'required' => 'User ID is required',
            'integer' => 'User ID must be a valid integer'
        ],
        'document_type' => [
            'required' => 'Document type is required'
        ],
        'file_hash' => [
            'is_unique' => 'This document has already been uploaded'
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
     * Get user documents
     */
    public function getUserDocuments(int $userId, string $documentType = null): array
    {
        $builder = $this->where('user_id', $userId);

        if ($documentType) {
            $builder->where('document_type', $documentType);
        }

        return $builder->orderBy('created_at', 'DESC')->findAll();
    }

    /**
     * Get transaction documents
     */
    public function getTransactionDocuments(int $transactionId): array
    {
        return $this->where('transaction_id', $transactionId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Get documents by verification status
     */
    public function getDocumentsByStatus(string $status, int $userId = null): array
    {
        $builder = $this->where('verification_status', $status);

        if ($userId) {
            $builder->where('user_id', $userId);
        }

        return $builder->orderBy('created_at', 'DESC')->findAll();
    }



    /**
     * Mark document as expired
     */
    public function markAsExpired(int $id): bool
    {
        return $this->update($id, [
            'verification_status' => 'expired'
        ]);
    }

    /**
     * Check if file hash exists
     */
    public function fileHashExists(string $hash): bool
    {
        return $this->where('file_hash', $hash)->countAllResults() > 0;
    }

    /**
     * Get document statistics
     */
    public function getDocumentStats(int $userId = null): array
    {
        $builder = $this->select('verification_status, COUNT(*) as count')
            ->groupBy('verification_status');

        if ($userId) {
            $builder->where('user_id', $userId);
        }

        $results = $builder->findAll();

        $stats = [
            'total' => 0,
            'pending' => 0,
            'verified' => 0,
            'rejected' => 0,
            'expired' => 0
        ];

        foreach ($results as $result) {
            $stats[$result['verification_status']] = $result['count'];
            $stats['total'] += $result['count'];
        }

        return $stats;
    }

    /**
     * Get expired documents
     */
    public function getExpiredDocuments(): array
    {
        return $this->where('expiry_date <', date('Y-m-d'))
            ->where('verification_status', 'verified')
            ->findAll();
    }

    /**
     * Auto-expire documents
     */
    public function autoExpireDocuments(): int
    {
        $expiredCount = $this->where('expiry_date <', date('Y-m-d'))
            ->where('verification_status', 'verified')
            ->set(['verification_status' => 'expired'])
            ->update();

        return $expiredCount;
    }

    /**
     * Generate file hash
     */
    public function generateFileHash(string $filePath): string
    {
        return hash_file('sha256', $filePath);
    }

    /**
     * Get storage usage by user
     */
    public function getStorageUsage(int $userId): array
    {
        $result = $this->select('SUM(file_size) as total_size, COUNT(*) as file_count')
            ->where('user_id', $userId)
            ->first();

        return [
            'total_size' => $result['total_size'] ?? 0,
            'file_count' => $result['file_count'] ?? 0,
            'formatted_size' => $this->formatBytes($result['total_size'] ?? 0)
        ];
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }

    protected function beforeInsert(array $data): array
    {
        // Generate file hash if not provided
        if (!isset($data['data']['file_hash']) && isset($data['data']['file_path'])) {
            $data['data']['file_hash'] = $this->generateFileHash($data['data']['file_path']);
        }

        return $data;
    }

    protected function afterInsert(array $data): array
    {
        // Create notification for document upload
        $document = $this->find($data['id']);
        if ($document) {
            $notificationModel = new NotificationModel();
            $notificationModel->createDocumentNotification(
                $document['user_id'],
                $data['id'],
                'Document Uploaded',
                "Your document '{$document['document_name']}' has been uploaded successfully."
            );
        }

        return $data;
    }

    protected function beforeUpdate(array $data): array
    {
        return $data;
    }

    protected function afterUpdate(array $data): array
    {
        // Create notification for document verification status change
        if (isset($data['data']['verification_status']) && isset($data['id'])) {
            $document = $this->find($data['id']);
            if ($document) {
                $status = $data['data']['verification_status'];
                $notificationModel = new NotificationModel();
                $notificationModel->createDocumentNotification(
                    $document['user_id'],
                    $data['id'],
                    'Document Status Updated',
                    "Your document '{$document['document_name']}' status has been updated to: {$status}."
                );
            }
        }

        return $data;
    }

    /**
     * Get documents with user and transaction details
     */
    public function getDocumentsWithDetails(array $filters = []): array
    {
        $builder = $this->select('documents.*, users.firstname, users.lastname, users.email, 
                                 properties.property_code, properties.property_type')
            ->join('users', 'users.user_id = documents.user_id', 'left')
            ->join('properties', 'properties.id = documents.property_id', 'left');

        // Apply filters
        if (!empty($filters['verification_status'])) {
            $builder->where('documents.verification_status', $filters['verification_status']);
        }

        if (!empty($filters['document_type'])) {
            $builder->where('documents.document_type', $filters['document_type']);
        }

        if (!empty($filters['user_id'])) {
            $builder->where('documents.user_id', $filters['user_id']);
        }

        if (!empty($filters['date_from'])) {
            $builder->where('documents.created_at >=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $builder->where('documents.created_at <=', $filters['date_to']);
        }

        return $builder->orderBy('documents.created_at', 'DESC')->findAll();
    }

    /**
     * Get document summary for dashboard
     */
    public function getDocumentSummary(): array
    {
        $summary = [];

        // Count by verification status
        $statusCounts = $this->select('verification_status, COUNT(*) as count')
            ->groupBy('verification_status')
            ->findAll();

        foreach ($statusCounts as $status) {
            $summary['by_status'][$status['verification_status']] = $status['count'];
        }

        // Count by document type
        $typeCounts = $this->select('document_type, COUNT(*) as count')
            ->groupBy('document_type')
            ->findAll();

        foreach ($typeCounts as $type) {
            $summary['by_type'][$type['document_type']] = $type['count'];
        }

        // Recent uploads (last 7 days)
        $recentCount = $this->where('created_at >=', date('Y-m-d H:i:s', strtotime('-7 days')))
            ->countAllResults();

        $summary['recent_uploads'] = $recentCount;

        // Pending verification count
        $summary['pending_verification'] = $this->where('verification_status', 'pending')
            ->countAllResults();

        return $summary;
    }

    /**
     * Bulk update document status
     */
    public function bulkUpdateStatus(array $documentIds, string $status, int $verifiedBy = null, string $notes = null): bool
    {
        $updateData = ['verification_status' => $status];

        if ($verifiedBy) {
            $updateData['verified_by'] = $verifiedBy;
            $updateData['verified_at'] = date('Y-m-d H:i:s');
        }

        if ($notes) {
            $updateData['notes'] = $notes;
        }

        return $this->whereIn('id', $documentIds)->set($updateData)->update();
    }

    /**
     * Search documents with advanced criteria
     */
    public function searchDocuments(string $searchTerm, array $filters = []): array
    {
        $builder = $this->select('documents.*, users.firstname, users.lastname')
            ->join('users', 'users.user_id = documents.user_id', 'left');

        // Search in document name, original filename, and user name
        $builder->groupStart()
            ->like('documents.document_name', $searchTerm)
            ->orLike('documents.original_filename', $searchTerm)
            ->orLike('users.firstname', $searchTerm)
            ->orLike('users.lastname', $searchTerm)
            ->groupEnd();

        // Apply additional filters
        if (!empty($filters['document_type'])) {
            $builder->where('documents.document_type', $filters['document_type']);
        }

        if (!empty($filters['verification_status'])) {
            $builder->where('documents.verification_status', $filters['verification_status']);
        }

        return $builder->orderBy('documents.created_at', 'DESC')->findAll();
    }

    /**
     * Verify a document
     */
    public function verifyDocument(int $id, int $verifiedBy, string $notes = null): bool
    {
        try {
            $updateData = [
                'verification_status' => 'verified',
                'verified_by' => $verifiedBy,
                'verified_at' => date('Y-m-d H:i:s')
            ];

            if ($notes) {
                $updateData['notes'] = $notes;
            }

            $result = $this->where('id', $id)
                ->where('verification_status', 'pending')
                ->set($updateData)
                ->update();

            // Ensure update actually affected a row
            if ($result === false) {
                return false;
            }
            return ($this->db->affectedRows() ?? 0) > 0;
        } catch (\Exception $e) {
            log_message('error', 'Error verifying document: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Reject a document
     */
    public function rejectDocument(int $id, int $verifiedBy, string $reason): bool
    {
        try {
            $updateData = [
                'verification_status' => 'rejected',
                'verified_by' => $verifiedBy,
                'verified_at' => date('Y-m-d H:i:s'),
                'rejection_reason' => $reason
            ];

            $result = $this->where('id', $id)
                ->where('verification_status', 'pending')
                ->set($updateData)
                ->update();

            // Ensure update actually affected a row
            if ($result === false) {
                return false;
            }
            return ($this->db->affectedRows() ?? 0) > 0;
        } catch (\Exception $e) {
            log_message('error', 'Error rejecting document: ' . $e->getMessage());
            return false;
        }
    }
}
