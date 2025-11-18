<?php

namespace App\Models;

use CodeIgniter\Model;

class PropertyImagesModel extends Model
{
    protected $table = 'property_images';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        'property_id',
        'image_filename',
        'original_filename',
        'image_path',
        'image_category',
        'image_order',
        'file_size',
        'image_dimensions',
        'is_approved',
        'approved_by',
        'approved_at',
        'rejection_reason',
        'uploaded_by'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'property_id' => 'required|integer|is_not_unique[properties.id]',
        'image_filename' => 'required|max_length[255]',
        'original_filename' => 'required|max_length[255]',
        'image_path' => 'required|max_length[500]',
        'image_category' => 'permit_empty|in_list[exterior,interior,documents,aerial,other]',
        'image_order' => 'permit_empty|integer|greater_than_equal_to[0]|less_than[10]',
        'file_size' => 'permit_empty|integer|greater_than[0]',
        'image_dimensions' => 'permit_empty|max_length[50]',
        'is_approved' => 'permit_empty|in_list[0,1]',
        'approved_by' => 'permit_empty|integer|is_not_unique[users.user_id]',
        'rejection_reason' => 'permit_empty|max_length[255]',
        'uploaded_by' => 'required|integer|is_not_unique[users.user_id]'
    ];

    protected $validationMessages = [
        'property_id' => [
            'required' => 'Property ID is required',
            'is_not_unique' => 'Invalid property selected'
        ],
        'image_filename' => [
            'required' => 'Image filename is required'
        ],
        'original_filename' => [
            'required' => 'Original filename is required'
        ],
        'image_path' => [
            'required' => 'Image path is required'
        ],
        'uploaded_by' => [
            'required' => 'Uploader information is required',
            'is_not_unique' => 'Invalid uploader'
        ],
        'approved_by' => [
            'is_not_unique' => 'Invalid approver'
        ]
    ];

    // Get images by property ID
    public function getByProperty($propertyId, $approvedOnly = false)
    {
        $builder = $this->db->table($this->table . ' pi')
            ->select('pi.*, u.firstname, u.lastname, u.email as uploader_email')
            ->join('users u', 'pi.uploaded_by = u.user_id', 'left')
            ->where('pi.property_id', $propertyId);

        if ($approvedOnly) {
            $builder->where('pi.is_approved', 1);
        }

        return $builder->orderBy('pi.image_order', 'ASC')
            ->orderBy('pi.created_at', 'ASC')
            ->get()
            ->getResultArray();
    }

    // Get approved images by property ID
    public function getApprovedByProperty($propertyId)
    {
        return $this->getByProperty($propertyId, true);
    }

    // Get primary image for a property (first approved image)
    public function getPrimaryImage($propertyId)
    {
        $builder = $this->db->table($this->table)
            ->where('property_id', $propertyId)
            ->where('is_approved', 1)
            ->orderBy('image_order', 'ASC')
            ->orderBy('created_at', 'ASC')
            ->limit(1);

        return $builder->get()->getRowArray();
    }

    // Get images by category
    public function getByCategory($propertyId, $category)
    {
        return $this->db->table($this->table)
            ->where('property_id', $propertyId)
            ->where('image_category', $category)
            ->where('is_approved', 1)
            ->orderBy('image_order', 'ASC')
            ->orderBy('created_at', 'ASC')
            ->get()
            ->getResultArray();
    }

    // Get pending approval images
    public function getPendingApproval()
    {
        return $this->db->table($this->table . ' pi')
            ->select('pi.*, p.tax_declaration_no, p.title_number, u.firstname, u.lastname')
            ->join('properties p', 'pi.property_id = p.id', 'left')
            ->join('users u', 'pi.uploaded_by = u.user_id', 'left')
            ->where('pi.is_approved', 0)
            ->orderBy('pi.created_at', 'ASC')
            ->get()
            ->getResultArray();
    }

    // Approve image
    public function approveImage($imageId, $approvedBy, $rejectionReason = null)
    {
        $data = [
            'is_approved' => $rejectionReason ? 0 : 1,
            'approved_by' => $approvedBy,
            'approved_at' => date('Y-m-d H:i:s'),
            'rejection_reason' => $rejectionReason
        ];

        return $this->update($imageId, $data);
    }

    // Reject image
    public function rejectImage($imageId, $approvedBy, $rejectionReason)
    {
        return $this->approveImage($imageId, $approvedBy, $rejectionReason);
    }

    // Bulk approve images
    public function bulkApprove($imageIds, $approvedBy)
    {
        if (empty($imageIds)) {
            return false;
        }

        $data = [
            'is_approved' => 1,
            'approved_by' => $approvedBy,
            'approved_at' => date('Y-m-d H:i:s'),
            'rejection_reason' => null
        ];

        return $this->whereIn('id', $imageIds)->update(null, $data);
    }

    // Bulk reject images
    public function bulkReject($imageIds, $approvedBy, $rejectionReason)
    {
        if (empty($imageIds)) {
            return false;
        }

        $data = [
            'is_approved' => 0,
            'approved_by' => $approvedBy,
            'approved_at' => date('Y-m-d H:i:s'),
            'rejection_reason' => $rejectionReason
        ];

        return $this->whereIn('id', $imageIds)->update(null, $data);
    }

    // Update image order
    public function updateImageOrder($imageId, $newOrder)
    {
        return $this->update($imageId, ['image_order' => $newOrder]);
    }

    // Get image statistics
    public function getStatistics($propertyId = null)
    {
        $builder = $this->db->table($this->table);

        if ($propertyId) {
            $builder->where('property_id', $propertyId);
        }

        return $builder->select('
                COUNT(*) as total_images,
                SUM(CASE WHEN is_approved = 1 THEN 1 ELSE 0 END) as approved_images,
                SUM(CASE WHEN is_approved = 0 THEN 1 ELSE 0 END) as pending_images,
                AVG(file_size) as avg_file_size,
                SUM(file_size) as total_file_size
            ')
            ->get()
            ->getRowArray();
    }

    // Get images by uploader
    public function getByUploader($uploaderId, $approvedOnly = false)
    {
        $builder = $this->db->table($this->table . ' pi')
            ->select('pi.*, p.tax_declaration_no, p.title_number')
            ->join('properties p', 'pi.property_id = p.id', 'left')
            ->where('pi.uploaded_by', $uploaderId);

        if ($approvedOnly) {
            $builder->where('pi.is_approved', 1);
        }

        return $builder->orderBy('pi.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    // Get images by approver
    public function getByApprover($approverId)
    {
        return $this->db->table($this->table . ' pi')
            ->select('pi.*, p.tax_declaration_no, p.title_number, u.firstname, u.lastname as uploader_lastname')
            ->join('properties p', 'pi.property_id = p.id', 'left')
            ->join('users u', 'pi.uploaded_by = u.user_id', 'left')
            ->where('pi.approved_by', $approverId)
            ->orderBy('pi.approved_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    // Delete image and clean up file
    public function deleteImage($imageId)
    {
        $image = $this->find($imageId);
        if (!$image) {
            return false;
        }

        // Delete file if it exists
        $filePath = FCPATH . $image['image_path'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        return $this->delete($imageId);
    }

    // Get orphaned images (images without valid property_id)
    public function getOrphanedImages()
    {
        return $this->db->table($this->table . ' pi')
            ->select('pi.*')
            ->join('properties p', 'pi.property_id = p.id', 'left')
            ->where('p.id IS NULL')
            ->get()
            ->getResultArray();
    }

    // Clean up orphaned images
    public function cleanupOrphanedImages()
    {
        $orphanedImages = $this->getOrphanedImages();
        $deletedCount = 0;

        foreach ($orphanedImages as $image) {
            if ($this->deleteImage($image['id'])) {
                $deletedCount++;
            }
        }

        return $deletedCount;
    }

    // Get images with full details including property and user info
    public function getWithDetails($imageId = null, $filters = [])
    {
        $builder = $this->db->table($this->table . ' pi')
            ->select('
                pi.*,
                p.tax_declaration_no,
                p.title_number,
                p.property_type,
                p.barangay,
                p.street,
                u.firstname as uploader_firstname,
                u.lastname as uploader_lastname,
                u.email as uploader_email,
                approver.firstname as approver_firstname,
                approver.lastname as approver_lastname,
                approver.email as approver_email
            ')
            ->join('properties p', 'pi.property_id = p.id', 'left')
            ->join('users u', 'pi.uploaded_by = u.user_id', 'left')
            ->join('users approver', 'pi.approved_by = approver.user_id', 'left');

        if ($imageId) {
            return $builder->where('pi.id', $imageId)->get()->getRowArray();
        }

        // Apply filters
        if (!empty($filters['property_id'])) {
            $builder->where('pi.property_id', $filters['property_id']);
        }
        if (!empty($filters['category'])) {
            $builder->where('pi.image_category', $filters['category']);
        }
        if (!empty($filters['is_approved'])) {
            $builder->where('pi.is_approved', $filters['is_approved']);
        }
        if (!empty($filters['uploaded_by'])) {
            $builder->where('pi.uploaded_by', $filters['uploaded_by']);
        }
        if (!empty($filters['approved_by'])) {
            $builder->where('pi.approved_by', $filters['approved_by']);
        }
        if (!empty($filters['date_from'])) {
            $builder->where('pi.created_at >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $builder->where('pi.created_at <=', $filters['date_to']);
        }

        return $builder->orderBy('pi.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    // Validate image file
    public function validateImageFile($file)
    {
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 5 * 1024 * 1024; // 5MB

        if (!in_array($file['type'], $allowedTypes)) {
            return ['success' => false, 'message' => 'Invalid file type. Only JPEG, PNG, GIF, and WebP are allowed.'];
        }

        if ($file['size'] > $maxSize) {
            return ['success' => false, 'message' => 'File size too large. Maximum size is 5MB.'];
        }

        return ['success' => true];
    }

    // Generate unique filename
    public function generateUniqueFilename($originalFilename, $propertyId)
    {
        $extension = pathinfo($originalFilename, PATHINFO_EXTENSION);
        $timestamp = time();
        $randomString = bin2hex(random_bytes(4));

        return "{$timestamp}_{$randomString}.{$extension}";
    }

    // Get image categories with counts
    public function getCategoriesWithCounts($propertyId = null)
    {
        $builder = $this->db->table($this->table);

        if ($propertyId) {
            $builder->where('property_id', $propertyId);
        }

        return $builder->select('
                image_category,
                COUNT(*) as total_count,
                SUM(CASE WHEN is_approved = 1 THEN 1 ELSE 0 END) as approved_count,
                SUM(CASE WHEN is_approved = 0 THEN 1 ELSE 0 END) as pending_count
            ')
            ->groupBy('image_category')
            ->orderBy('image_category')
            ->get()
            ->getResultArray();
    }
}