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
        'image_category' => 'required|in_list[exterior,interior,documents,aerial,other]',
        'uploaded_by' => 'required|integer|is_not_unique[users.user_id]'
    ];

    protected $validationMessages = [
        'property_id' => [
            'required' => 'Property ID is required',
            'is_not_unique' => 'Property does not exist'
        ],
        'uploaded_by' => [
            'required' => 'Uploader ID is required',
            'is_not_unique' => 'User does not exist'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    /**
     * Get all images for a property
     */
    public function getPropertyImages($propertyId, $approvedOnly = false)
    {
        $builder = $this->where('property_id', $propertyId);

        if ($approvedOnly) {
            $builder->where('is_approved', true);
        }

        return $builder->orderBy('image_order', 'ASC')
            ->orderBy('created_at', 'ASC')
            ->findAll();
    }

    /**
     * Get approved images for a property
     */
    public function getApprovedPropertyImages($propertyId)
    {
        return $this->getPropertyImages($propertyId, true);
    }

    /**
     * Get pending approval images for a property
     */
    public function getPendingApprovalImages($propertyId)
    {
        return $this->where('property_id', $propertyId)
            ->where('is_approved', false)
            ->orderBy('created_at', 'ASC')
            ->findAll();
    }

    /**
     * Get images by category for a property
     */
    public function getImagesByCategory($propertyId, $category)
    {
        return $this->where('property_id', $propertyId)
            ->where('image_category', $category)
            ->where('is_approved', true)
            ->orderBy('image_order', 'ASC')
            ->findAll();
    }

    /**
     * Check if property has reached image limit
     */
    public function hasReachedImageLimit($propertyId)
    {
        $count = $this->where('property_id', $propertyId)->countAllResults();
        return $count >= 10;
    }

    /**
     * Get next available image order for a property
     */
    public function getNextImageOrder($propertyId)
    {
        $maxOrder = $this->where('property_id', $propertyId)
            ->selectMax('image_order')
            ->first();

        return ($maxOrder['image_order'] ?? -1) + 1;
    }

    /**
     * Approve an image
     */
    public function approveImage($imageId, $assessorId, $rejectionReason = null)
    {
        $data = [
            'is_approved' => true,
            'approved_by' => $assessorId,
            'approved_at' => date('Y-m-d H:i:s')
        ];

        if ($rejectionReason) {
            $data['rejection_reason'] = $rejectionReason;
        }

        return $this->update($imageId, $data);
    }

    /**
     * Reject an image
     */
    public function rejectImage($imageId, $assessorId, $rejectionReason)
    {
        $data = [
            'is_approved' => false,
            'approved_by' => $assessorId,
            'approved_at' => date('Y-m-d H:i:s'),
            'rejection_reason' => $rejectionReason
        ];

        return $this->update($imageId, $data);
    }

    /**
     * Update image order
     */
    public function updateImageOrder($imageId, $newOrder)
    {
        return $this->update($imageId, ['image_order' => $newOrder]);
    }

    /**
     * Get image statistics for a property
     */
    public function getImageStats($propertyId)
    {
        $stats = $this->select('
            COUNT(*) as total_images,
            SUM(CASE WHEN is_approved = 1 THEN 1 ELSE 0 END) as approved_images,
            SUM(CASE WHEN is_approved = 0 THEN 1 ELSE 0 END) as pending_images,
            image_category,
            COUNT(*) as category_count
        ')
            ->where('property_id', $propertyId)
            ->groupBy('image_category')
            ->findAll();

        $totalStats = [
            'total_images' => 0,
            'approved_images' => 0,
            'pending_images' => 0,
            'categories' => []
        ];

        foreach ($stats as $stat) {
            $totalStats['total_images'] += $stat['total_images'];
            $totalStats['approved_images'] += $stat['approved_images'];
            $totalStats['pending_images'] += $stat['pending_images'];
            $totalStats['categories'][$stat['image_category']] = $stat['category_count'];
        }

        return $totalStats;
    }

    /**
     * Delete image and reorder remaining images
     */
    public function deleteImageAndReorder($imageId)
    {
        $image = $this->find($imageId);
        if (!$image) {
            return false;
        }

        $propertyId = $image['property_id'];
        $deletedOrder = $image['image_order'];

        // Delete the image
        $this->delete($imageId);

        // Reorder remaining images
        $remainingImages = $this->where('property_id', $propertyId)
            ->where('image_order >', $deletedOrder)
            ->orderBy('image_order', 'ASC')
            ->findAll();

        foreach ($remainingImages as $img) {
            $this->update($img['id'], ['image_order' => $img['image_order'] - 1]);
        }

        return true;
    }

    /**
     * Get images that need assessor review
     */
    public function getImagesForReview($assessorId = null)
    {
        $builder = $this->select('
            pi.*, 
            p.tax_declaration_no, 
            p.full_address,
            u.firstname, 
            u.lastname
        ')
            ->from('property_images pi')
            ->join('properties p', 'p.id = pi.property_id')
            ->join('users u', 'u.user_id = pi.uploaded_by')
            ->where('pi.is_approved', false);

        if ($assessorId) {
            $builder->where('pi.approved_by', $assessorId);
        }

        return $builder->orderBy('pi.created_at', 'ASC')->findAll();
    }
}
