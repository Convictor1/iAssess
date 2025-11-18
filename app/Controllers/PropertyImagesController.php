<?php

namespace App\Controllers;

use App\Models\PropertyImagesModel;
use App\Models\ParcelModel;
use App\Services\ImageOptimizationService;
use CodeIgniter\HTTP\ResponseInterface;

class PropertyImagesController extends BaseController
{
    protected $propertyImagesModel;
    protected $parcelModel;
    protected $imageOptimizationService;

    public function __construct()
    {
        $this->propertyImagesModel = new PropertyImagesModel();
        $this->parcelModel = new ParcelModel();
        $this->imageOptimizationService = new ImageOptimizationService();
    }

    // Upload image
    public function upload()
    {
        try {
            $propertyId = $this->request->getPost('property_id');
            $category = $this->request->getPost('category', FILTER_SANITIZE_STRING) ?: 'other';
            $order = (int) $this->request->getPost('order') ?: 0;

            if (!$propertyId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property ID is required'
                ], 400);
            }

            // Validate property exists using ParcelModel
            $property = $this->parcelModel->db->table('properties')->where('id', $propertyId)->get()->getRowArray();
            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found'
                ], 404);
            }

            $file = $this->request->getFile('image');
            if (!$file || !$file->isValid()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No valid image file uploaded'
                ], 400);
            }

            // Validate file using optimization service
            $validation = $this->imageOptimizationService->validateImage([
                'type' => $file->getClientMimeType(),
                'size' => $file->getSize(),
                'tmp_name' => $file->getTempName()
            ]);

            if (!$validation['valid']) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => implode(' ', $validation['errors'])
                ], 400);
            }

            // Generate unique filename
            $originalFilename = $file->getClientName();
            $uniqueFilename = $this->propertyImagesModel->generateUniqueFilename($originalFilename, $propertyId);

            // Create upload directory
            $uploadDir = "uploads/properties/{$propertyId}/";
            if (!is_dir(FCPATH . $uploadDir)) {
                mkdir(FCPATH . $uploadDir, 0755, true);
            }

            // Move uploaded file to temp location first
            $tempPath = $file->getTempName();
            $finalPath = FCPATH . $uploadDir . $uniqueFilename;

            // Auto-rotate image based on EXIF data
            if (!$this->imageOptimizationService->autoRotate($tempPath, $finalPath)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to process image'
                ], 500);
            }

            // Get image dimensions
            $imageInfo = $this->imageOptimizationService->getImageDimensions($finalPath);
            $dimensions = $imageInfo ? $imageInfo['width'] . 'x' . $imageInfo['height'] : null;

            // Save to database
            $imageData = [
                'property_id' => $propertyId,
                'image_filename' => $uniqueFilename,
                'original_filename' => $originalFilename,
                'image_path' => $uploadDir . $uniqueFilename,
                'image_category' => $category,
                'image_order' => $order,
                'file_size' => $file->getSize(),
                'image_dimensions' => $dimensions,
                'is_approved' => 0,
                'uploaded_by' => session()->get('user_id')
            ];

            $imageId = $this->propertyImagesModel->insert($imageData);
            if (!$imageId) {
                // Clean up uploaded file if database insert fails
                unlink($finalPath);
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to save image record: ' . implode(', ', $this->propertyImagesModel->errors())
                ], 500);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Image uploaded successfully',
                'image_id' => $imageId,
                'image_path' => $uploadDir . $uniqueFilename
            ]);

        } catch (\Exception $e) {
            log_message('error', 'PropertyImages upload error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while uploading the image'
            ], 500);
        }
    }

    // Get images by property
    public function getByProperty($propertyId)
    {
        try {
            $approvedOnly = $this->request->getGet('approved_only') === 'true';
            $category = $this->request->getGet('category');

            $images = $this->propertyImagesModel->getByProperty($propertyId, $approvedOnly);

            if ($category) {
                $images = array_filter($images, fn($img) => $img['image_category'] === $category);
            }

            return $this->response->setJSON([
                'success' => true,
                'images' => $images,
                'count' => count($images)
            ]);

        } catch (\Exception $e) {
            log_message('error', 'PropertyImages getByProperty error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch images'
            ], 500);
        }
    }

    // Get images by parcel
    public function getByParcel($parcelId)
    {
        try {
            $imagesData = $this->parcelModel->getAllImagesWithDetails($parcelId);

            if (!$imagesData) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Parcel not found'
                ], 404);
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => $imagesData
            ]);

        } catch (\Exception $e) {
            log_message('error', 'PropertyImages getByParcel error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch parcel images'
            ], 500);
        }
    }

    // Get pending approval images
    public function getPendingApproval()
    {
        try {
            $images = $this->propertyImagesModel->getPendingApproval();

            return $this->response->setJSON([
                'success' => true,
                'images' => $images,
                'count' => count($images)
            ]);

        } catch (\Exception $e) {
            log_message('error', 'PropertyImages getPendingApproval error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch pending images'
            ], 500);
        }
    }

    // Approve image
    public function approve($imageId)
    {
        try {
            $image = $this->propertyImagesModel->find($imageId);
            if (!$image) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Image not found'
                ], 404);
            }

            $approvedBy = session()->get('user_id');
            $result = $this->propertyImagesModel->approveImage($imageId, $approvedBy);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Image approved successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to approve image'
                ], 500);
            }

        } catch (\Exception $e) {
            log_message('error', 'PropertyImages approve error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while approving the image'
            ], 500);
        }
    }

    // Reject image
    public function reject($imageId)
    {
        try {
            $image = $this->propertyImagesModel->find($imageId);
            if (!$image) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Image not found'
                ], 404);
            }

            $rejectionReason = $this->request->getPost('rejection_reason', FILTER_SANITIZE_STRING);
            if (!$rejectionReason) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Rejection reason is required'
                ], 400);
            }

            $approvedBy = session()->get('user_id');
            $result = $this->propertyImagesModel->rejectImage($imageId, $approvedBy, $rejectionReason);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Image rejected successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to reject image'
                ], 500);
            }

        } catch (\Exception $e) {
            log_message('error', 'PropertyImages reject error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while rejecting the image'
            ], 500);
        }
    }

    // Bulk approve images
    public function bulkApprove()
    {
        try {
            $imageIds = $this->request->getPost('image_ids');
            if (!$imageIds || !is_array($imageIds)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Image IDs are required'
                ], 400);
            }

            $approvedBy = session()->get('user_id');
            $result = $this->propertyImagesModel->bulkApprove($imageIds, $approvedBy);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Images approved successfully',
                    'count' => count($imageIds)
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to approve images'
                ], 500);
            }

        } catch (\Exception $e) {
            log_message('error', 'PropertyImages bulkApprove error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while approving images'
            ], 500);
        }
    }

    // Bulk reject images
    public function bulkReject()
    {
        try {
            $imageIds = $this->request->getPost('image_ids');
            $rejectionReason = $this->request->getPost('rejection_reason', FILTER_SANITIZE_STRING);

            if (!$imageIds || !is_array($imageIds)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Image IDs are required'
                ], 400);
            }

            if (!$rejectionReason) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Rejection reason is required'
                ], 400);
            }

            $approvedBy = session()->get('user_id');
            $result = $this->propertyImagesModel->bulkReject($imageIds, $approvedBy, $rejectionReason);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Images rejected successfully',
                    'count' => count($imageIds)
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to reject images'
                ], 500);
            }

        } catch (\Exception $e) {
            log_message('error', 'PropertyImages bulkReject error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while rejecting images'
            ], 500);
        }
    }

    // Set primary image for parcel
    public function setPrimaryImage()
    {
        try {
            $parcelId = $this->request->getPost('parcel_id');
            $imageId = $this->request->getPost('image_id');

            if (!$parcelId || !$imageId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Parcel ID and Image ID are required'
                ], 400);
            }

            $result = $this->parcelModel->setPrimaryImage($parcelId, $imageId);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Primary image set successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to set primary image'
                ], 500);
            }

        } catch (\Exception $e) {
            log_message('error', 'PropertyImages setPrimaryImage error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while setting primary image'
            ], 500);
        }
    }

    // Update image order
    public function updateOrder()
    {
        try {
            $imageId = $this->request->getPost('image_id');
            $newOrder = (int) $this->request->getPost('order');

            if (!$imageId || $newOrder < 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Valid Image ID and order are required'
                ], 400);
            }

            $result = $this->propertyImagesModel->updateImageOrder($imageId, $newOrder);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Image order updated successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update image order'
                ], 500);
            }

        } catch (\Exception $e) {
            log_message('error', 'PropertyImages updateOrder error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while updating image order'
            ], 500);
        }
    }

    // Delete image
    public function delete($imageId)
    {
        try {
            $image = $this->propertyImagesModel->find($imageId);
            if (!$image) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Image not found'
                ], 404);
            }

            $result = $this->propertyImagesModel->deleteImage($imageId);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Image deleted successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete image'
                ], 500);
            }

        } catch (\Exception $e) {
            log_message('error', 'PropertyImages delete error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while deleting the image'
            ], 500);
        }
    }

    // Get image statistics
    public function getStatistics()
    {
        try {
            $propertyId = $this->request->getGet('property_id');
            $parcelId = $this->request->getGet('parcel_id');

            $statistics = null;

            if ($parcelId) {
                $statistics = $this->parcelModel->getImageStatistics($parcelId);
            } elseif ($propertyId) {
                $statistics = $this->propertyImagesModel->getStatistics($propertyId);
            } else {
                $statistics = $this->propertyImagesModel->getStatistics();
            }

            return $this->response->setJSON([
                'success' => true,
                'statistics' => $statistics
            ]);

        } catch (\Exception $e) {
            log_message('error', 'PropertyImages getStatistics error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch statistics'
            ], 500);
        }
    }

    // Get categories with counts
    public function getCategories()
    {
        try {
            $propertyId = $this->request->getGet('property_id');
            $categories = $this->propertyImagesModel->getCategoriesWithCounts($propertyId);

            return $this->response->setJSON([
                'success' => true,
                'categories' => $categories
            ]);

        } catch (\Exception $e) {
            log_message('error', 'PropertyImages getCategories error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch categories'
            ], 500);
        }
    }

    // Cleanup orphaned images
    public function cleanupOrphaned()
    {
        try {
            $deletedCount = $this->propertyImagesModel->cleanupOrphanedImages();

            return $this->response->setJSON([
                'success' => true,
                'message' => "Cleanup completed. {$deletedCount} orphaned images removed.",
                'deleted_count' => $deletedCount
            ]);

        } catch (\Exception $e) {
            log_message('error', 'PropertyImages cleanupOrphaned error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to cleanup orphaned images'
            ], 500);
        }
    }

    // Get image details
    public function getDetails($imageId)
    {
        try {
            $image = $this->propertyImagesModel->getWithDetails($imageId);

            if (!$image) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Image not found'
                ], 404);
            }

            return $this->response->setJSON([
                'success' => true,
                'image' => $image
            ]);

        } catch (\Exception $e) {
            log_message('error', 'PropertyImages getDetails error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch image details'
            ], 500);
        }
    }
}
