<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PropertyImagesModel;
use App\Models\PropertyModel;
use CodeIgniter\HTTP\Files\UploadedFile;

class PropertyImages extends BaseController
{
    protected $propertyImagesModel;
    protected $propertyModel;
    protected $session;

    public function __construct()
    {
        $this->propertyImagesModel = new PropertyImagesModel();
        $this->propertyModel = new PropertyModel();
        $this->session = \Config\Services::session();
    }

    /**
     * Upload property images
     */
    public function uploadImages()
    {
        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $userId = $this->session->get('user_id');
        $propertyId = $this->request->getPost('property_id');
        $imageCategory = $this->request->getPost('image_category') ?? 'other';

        // Validate property ownership
        $property = $this->propertyModel->where('id', $propertyId)
            ->where('user_id', $userId)
            ->first();

        if (!$property) {
            return $this->response->setJSON(['success' => false, 'message' => 'Property not found or access denied'])->setStatusCode(403);
        }

        // Check image limit
        if ($this->propertyImagesModel->hasReachedImageLimit($propertyId)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Maximum 10 images allowed per property'])->setStatusCode(400);
        }

        $files = $this->request->getFileMultiple('images');
        $uploadedImages = [];
        $errors = [];

        foreach ($files as $file) {
            if ($file->isValid() && !$file->hasMoved()) {
                try {
                    $result = $this->processImageUpload($file, $propertyId, $userId, $imageCategory);
                    if ($result['success']) {
                        $uploadedImages[] = $result['data'];
                    } else {
                        $errors[] = $result['message'];
                    }
                } catch (\Exception $e) {
                    $errors[] = 'Failed to upload ' . $file->getName() . ': ' . $e->getMessage();
                }
            }
        }

        return $this->response->setJSON([
            'success' => count($uploadedImages) > 0,
            'uploaded_images' => $uploadedImages,
            'errors' => $errors,
            'message' => count($uploadedImages) > 0 ? 'Images uploaded successfully' : 'No images were uploaded'
        ]);
    }

    /**
     * Process individual image upload
     */
    private function processImageUpload(UploadedFile $file, $propertyId, $userId, $imageCategory)
    {
        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!in_array($file->getClientMimeType(), $allowedTypes)) {
            return ['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, and GIF allowed.'];
        }

        // Validate file size (max 5MB)
        if ($file->getSize() > 5 * 1024 * 1024) {
            return ['success' => false, 'message' => 'File size too large. Maximum 5MB allowed.'];
        }

        // Generate unique filename
        $newName = $file->getRandomName();
        $uploadPath = 'uploads/properties/' . $propertyId . '/';

        // Create directory if it doesn't exist
        if (!is_dir(FCPATH . $uploadPath)) {
            mkdir(FCPATH . $uploadPath, 0755, true);
        }

        // Move file to upload directory
        if (!$file->move(FCPATH . $uploadPath, $newName)) {
            return ['success' => false, 'message' => 'Failed to save file'];
        }

        // Get image dimensions
        $imageInfo = getimagesize(FCPATH . $uploadPath . $newName);
        $dimensions = $imageInfo ? $imageInfo[0] . 'x' . $imageInfo[1] : null;

        // Get next image order
        $nextOrder = $this->propertyImagesModel->getNextImageOrder($propertyId);

        // Save to database
        $imageData = [
            'property_id' => $propertyId,
            'image_filename' => $newName,
            'original_filename' => $file->getClientName(),
            'image_path' => $uploadPath . $newName,
            'image_category' => $imageCategory,
            'image_order' => $nextOrder,
            'file_size' => $file->getSize(),
            'image_dimensions' => $dimensions,
            'uploaded_by' => $userId
        ];

        $imageId = $this->propertyImagesModel->insert($imageData);

        if (!$imageId) {
            // Delete uploaded file if database insert failed
            unlink(FCPATH . $uploadPath . $newName);
            return ['success' => false, 'message' => 'Failed to save image data'];
        }

        return [
            'success' => true,
            'data' => [
                'id' => $imageId,
                'filename' => $newName,
                'original_name' => $file->getClientName(),
                'path' => $uploadPath . $newName,
                'category' => $imageCategory,
                'order' => $nextOrder
            ]
        ];
    }

    /**
     * Get property images
     */
    public function getPropertyImages($propertyId)
    {
        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');

        // Check access
        if ($userRole === 'owner') {
            $property = $this->propertyModel->where('id', $propertyId)
                ->where('user_id', $userId)
                ->first();
            if (!$property) {
                return $this->response->setJSON(['success' => false, 'message' => 'Access denied'])->setStatusCode(403);
            }
            // Owners see all their images
            $images = $this->propertyImagesModel->getPropertyImages($propertyId, false);
        } else {
            // Assessors see approved images only
            $images = $this->propertyImagesModel->getApprovedPropertyImages($propertyId);
        }

        $imageStats = $this->propertyImagesModel->getImageStats($propertyId);

        return $this->response->setJSON([
            'success' => true,
            'images' => $images,
            'stats' => $imageStats
        ]);
    }

    /**
     * Delete property image
     */
    public function deleteImage($imageId)
    {
        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');

        $image = $this->propertyImagesModel->find($imageId);
        if (!$image) {
            return $this->response->setJSON(['success' => false, 'message' => 'Image not found'])->setStatusCode(404);
        }

        // Check ownership
        if ($userRole === 'owner') {
            if ($image['uploaded_by'] != $userId) {
                return $this->response->setJSON(['success' => false, 'message' => 'Access denied'])->setStatusCode(403);
            }
        }

        // Delete image and reorder
        if ($this->propertyImagesModel->deleteImageAndReorder($imageId)) {
            // Delete physical file
            $filePath = FCPATH . $image['image_path'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            return $this->response->setJSON(['success' => true, 'message' => 'Image deleted successfully']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete image'])->setStatusCode(500);
    }

    /**
     * Update image order
     */
    public function updateImageOrder()
    {
        if (!$this->session->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $imageId = $this->request->getPost('image_id');
        $newOrder = $this->request->getPost('new_order');

        if (!$imageId || !is_numeric($newOrder)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid parameters'])->setStatusCode(400);
        }

        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');

        $image = $this->propertyImagesModel->find($imageId);
        if (!$image) {
            return $this->response->setJSON(['success' => false, 'message' => 'Image not found'])->setStatusCode(404);
        }

        // Check ownership
        if ($userRole === 'owner') {
            if ($image['uploaded_by'] != $userId) {
                return $this->response->setJSON(['success' => false, 'message' => 'Access denied'])->setStatusCode(403);
            }
        }

        if ($this->propertyImagesModel->updateImageOrder($imageId, $newOrder)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Image order updated']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to update image order'])->setStatusCode(500);
    }

    /**
     * Approve/reject image (assessor only)
     */
    public function approveImage($imageId)
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $assessorId = $this->session->get('user_id');
        $action = $this->request->getPost('action'); // 'approve' or 'reject'
        $rejectionReason = $this->request->getPost('rejection_reason');

        $image = $this->propertyImagesModel->find($imageId);
        if (!$image) {
            return $this->response->setJSON(['success' => false, 'message' => 'Image not found'])->setStatusCode(404);
        }

        if ($action === 'approve') {
            $result = $this->propertyImagesModel->approveImage($imageId, $assessorId);
            $message = 'Image approved successfully';
        } elseif ($action === 'reject') {
            if (empty($rejectionReason)) {
                return $this->response->setJSON(['success' => false, 'message' => 'Rejection reason is required'])->setStatusCode(400);
            }
            $result = $this->propertyImagesModel->rejectImage($imageId, $assessorId, $rejectionReason);
            $message = 'Image rejected successfully';
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid action'])->setStatusCode(400);
        }

        if ($result) {
            return $this->response->setJSON(['success' => true, 'message' => $message]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to process image'])->setStatusCode(500);
    }

    /**
     * Get images pending approval (assessor only)
     */
    public function getPendingApprovalImages()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $assessorId = $this->session->get('user_id');
        $images = $this->propertyImagesModel->getImagesForReview($assessorId);

        return $this->response->setJSON([
            'success' => true,
            'images' => $images
        ]);
    }
}
