<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PropertyModel;
use App\Models\PropertyImageModel;
use CodeIgniter\HTTP\ResponseInterface;

class PropertyImageController extends BaseController
{
    protected $propertyModel;
    protected $propertyImageModel;
    protected $validation;

    public function __construct()
    {
        $this->propertyModel = new PropertyModel();
        $this->propertyImageModel = new PropertyImageModel();
        $this->validation = \Config\Services::validation();
    }

    /**
     * Get property details and images for the modal
     */
    public function getPropertyDetails($propertyId)
    {
        try {
            // Get property information
            $property = $this->propertyModel->find($propertyId);
            
            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found'
                ]);
            }

            // Get property images
            $images = $this->propertyImageModel->where('property_id', $propertyId)->findAll();

            return $this->response->setJSON([
                'success' => true,
                'property' => $property,
                'images' => $images
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error fetching property details: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Upload multiple images for a property
     */
    public function uploadImages()
    {
        try {
            $propertyId = $this->request->getPost('property_id');
            
            if (!$propertyId) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property ID is required'
                ]);
            }

            // Check if property exists
            $property = $this->propertyModel->find($propertyId);
            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found'
                ]);
            }

            // Check current image count
            $currentImageCount = $this->propertyImageModel->where('property_id', $propertyId)->countAllResults();
            
            $files = $this->request->getFiles();
            
            if (!isset($files['images']) || empty($files['images'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No images were uploaded'
                ]);
            }

            $uploadedImages = [];
            $errors = [];
            $maxImages = 10;
            $maxFileSize = 5 * 1024 * 1024; // 5MB in bytes

            foreach ($files['images'] as $file) {
                // Check if we've reached the limit
                if ($currentImageCount + count($uploadedImages) >= $maxImages) {
                    $errors[] = 'Maximum limit of ' . $maxImages . ' images reached';
                    break;
                }

                if ($file->isValid() && !$file->hasMoved()) {
                    // Validate file type
                    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                    if (!in_array($file->getMimeType(), $allowedTypes)) {
                        $errors[] = $file->getName() . ': Invalid file type. Only JPG, PNG, and GIF are allowed.';
                        continue;
                    }

                    // Validate file size
                    if ($file->getSize() > $maxFileSize) {
                        $errors[] = $file->getName() . ': File size exceeds 5MB limit.';
                        continue;
                    }

                    // Generate unique filename
                    $newName = time() . '_' . bin2hex(random_bytes(10)) . '.' . $file->getExtension();
                    
                    // Create upload directory if it doesn't exist
                    $uploadPath = WRITEPATH . 'uploads/property_images/';
                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0755, true);
                    }

                    // Move file
                    if ($file->move($uploadPath, $newName)) {
                        // Save to database
                        $imageData = [
                            'property_id' => $propertyId,
                            'image_path' => $newName,
                            'uploaded_at' => date('Y-m-d H:i:s')
                        ];

                        if ($this->propertyImageModel->insert($imageData)) {
                            $uploadedImages[] = [
                                'id' => $this->propertyImageModel->getInsertID(),
                                'image_path' => $newName,
                                'uploaded_at' => $imageData['uploaded_at']
                            ];
                        } else {
                            $errors[] = $file->getName() . ': Failed to save image information to database.';
                            // Delete the uploaded file if database insert failed
                            unlink($uploadPath . $newName);
                        }
                    } else {
                        $errors[] = $file->getName() . ': Failed to upload file.';
                    }
                } else {
                    $errors[] = $file->getName() . ': Invalid file or file has already been moved.';
                }
            }

            return $this->response->setJSON([
                'success' => count($uploadedImages) > 0,
                'message' => count($uploadedImages) . ' images uploaded successfully.',
                'uploaded_images' => $uploadedImages,
                'errors' => $errors,
                'total_images' => $currentImageCount + count($uploadedImages)
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error uploading images: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Delete a property image
     */
    public function deleteImage($imageId)
    {
        try {
            $image = $this->propertyImageModel->find($imageId);
            
            if (!$image) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Image not found'
                ]);
            }

            // Delete file from filesystem
            $filePath = WRITEPATH . 'uploads/property_images/' . $image['image_path'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            // Delete from database
            if ($this->propertyImageModel->delete($imageId)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Image deleted successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete image from database'
                ]);
            }

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error deleting image: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get image file (for displaying images)
     */
    public function getImage($filename)
    {
        $filePath = WRITEPATH . 'uploads/property_images/' . $filename;
        
        if (!file_exists($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $mimeType = mime_content_type($filePath);
        
        return $this->response
            ->setHeader('Content-Type', $mimeType)
            ->setHeader('Content-Length', filesize($filePath))
            ->setBody(file_get_contents($filePath));
    }

    /**
     * Delete entire property (including all images)
     */
    public function deleteProperty($propertyId)
    {
        try {
            // Check if property exists
            $property = $this->propertyModel->find($propertyId);
            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found'
                ]);
            }

            // Get all images for this property
            $images = $this->propertyImageModel->where('property_id', $propertyId)->findAll();

            // Delete all image files
            foreach ($images as $image) {
                $filePath = WRITEPATH . 'uploads/property_images/' . $image['image_path'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            // Delete all image records from database
            $this->propertyImageModel->where('property_id', $propertyId)->delete();

            // Delete property
            if ($this->propertyModel->delete($propertyId)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Property and all associated images deleted successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete property'
                ]);
            }

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error deleting property: ' . $e->getMessage()
            ]);
        }
    }
}