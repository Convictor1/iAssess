<?php

namespace App\Services;

class ImageOptimizationService
{
    private $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    private $maxFileSize = 5 * 1024 * 1024; // 5MB
    private $thumbnailSize = 300;
    private $mediumSize = 800;
    private $largeSize = 1200;

    /**
     * Optimize and resize image
     */
    public function optimizeImage($sourcePath, $destinationPath, $options = [])
    {
        try {
            if (!file_exists($sourcePath)) {
                throw new \Exception('Source image does not exist');
            }

            $imageInfo = getimagesize($sourcePath);
            if (!$imageInfo) {
                throw new \Exception('Invalid image file');
            }

            $mimeType = $imageInfo['mime'];
            if (!in_array($mimeType, $this->allowedTypes)) {
                throw new \Exception('Unsupported image type');
            }

            // Create destination directory if it doesn't exist
            $destDir = dirname($destinationPath);
            if (!is_dir($destDir)) {
                mkdir($destDir, 0755, true);
            }

            $width = $options['width'] ?? null;
            $height = $options['height'] ?? null;
            $quality = $options['quality'] ?? 85;
            $crop = $options['crop'] ?? false;

            // Load source image
            $sourceImage = $this->createImageFromFile($sourcePath, $mimeType);
            if (!$sourceImage) {
                throw new \Exception('Failed to load source image');
            }

            $originalWidth = imagesx($sourceImage);
            $originalHeight = imagesy($sourceImage);

            // Calculate new dimensions
            if ($width && $height) {
                if ($crop) {
                    $newWidth = $width;
                    $newHeight = $height;
                } else {
                    $aspectRatio = $originalWidth / $originalHeight;
                    if ($width / $height > $aspectRatio) {
                        $width = $height * $aspectRatio;
                    } else {
                        $height = $width / $aspectRatio;
                    }
                    $newWidth = $width;
                    $newHeight = $height;
                }
            } elseif ($width) {
                $aspectRatio = $originalWidth / $originalHeight;
                $newWidth = $width;
                $newHeight = $width / $aspectRatio;
            } elseif ($height) {
                $aspectRatio = $originalWidth / $originalHeight;
                $newWidth = $height * $aspectRatio;
                $newHeight = $height;
            } else {
                $newWidth = $originalWidth;
                $newHeight = $originalHeight;
            }

            // Create new image
            $newImage = imagecreatetruecolor((int) $newWidth, (int) $newHeight);

            // Preserve transparency for PNG and GIF
            if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
                imagealphablending($newImage, false);
                imagesavealpha($newImage, true);
                $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
                imagefilledrectangle($newImage, 0, 0, (int) $newWidth, (int) $newHeight, $transparent);
            }

            // Resize image
            if ($crop && $options['width'] && $options['height']) {
                $this->resizeAndCrop($sourceImage, $newImage, $originalWidth, $originalHeight, (int) $newWidth, (int) $newHeight);
            } else {
                imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, (int) $newWidth, (int) $newHeight, $originalWidth, $originalHeight);
            }

            // Save optimized image
            $result = $this->saveImage($newImage, $destinationPath, $mimeType, $quality);

            // Clean up memory
            imagedestroy($sourceImage);
            imagedestroy($newImage);

            return $result;

        } catch (\Exception $e) {
            log_message('error', 'ImageOptimizationService optimizeImage error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Create multiple sizes of an image
     */
    public function createMultipleSizes($sourcePath, $destinationDir, $filename)
    {
        $results = [];

        try {
            $imageInfo = getimagesize($sourcePath);
            if (!$imageInfo) {
                throw new \Exception('Invalid image file');
            }

            $mimeType = $imageInfo['mime'];
            $originalWidth = $imageInfo[0];
            $originalHeight = $imageInfo[1];

            // Create directories
            $sizes = [
                'thumbnail' => $this->thumbnailSize,
                'medium' => $this->mediumSize,
                'large' => $this->largeSize
            ];

            foreach ($sizes as $sizeName => $maxSize) {
                // Only resize if original is larger
                if ($originalWidth > $maxSize || $originalHeight > $maxSize) {
                    $sizeDir = $destinationDir . '/' . $sizeName;
                    if (!is_dir($sizeDir)) {
                        mkdir($sizeDir, 0755, true);
                    }

                    $destPath = $sizeDir . '/' . $filename;
                    $result = $this->optimizeImage($sourcePath, $destPath, [
                        'width' => $maxSize,
                        'height' => $maxSize,
                        'quality' => $sizeName === 'thumbnail' ? 75 : 85
                    ]);

                    if ($result) {
                        $results[$sizeName] = $destPath;
                    }
                } else {
                    // Copy original if smaller than target size
                    $sizeDir = $destinationDir . '/' . $sizeName;
                    if (!is_dir($sizeDir)) {
                        mkdir($sizeDir, 0755, true);
                    }

                    $destPath = $sizeDir . '/' . $filename;
                    if (copy($sourcePath, $destPath)) {
                        $results[$sizeName] = $destPath;
                    }
                }
            }

            return $results;

        } catch (\Exception $e) {
            log_message('error', 'ImageOptimizationService createMultipleSizes error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Create image from file
     */
    private function createImageFromFile($path, $mimeType)
    {
        switch ($mimeType) {
            case 'image/jpeg':
            case 'image/jpg':
                return imagecreatefromjpeg($path);
            case 'image/png':
                return imagecreatefrompng($path);
            case 'image/gif':
                return imagecreatefromgif($path);
            case 'image/webp':
                return imagecreatefromwebp($path);
            default:
                return false;
        }
    }

    /**
     * Save image to file
     */
    private function saveImage($image, $path, $mimeType, $quality)
    {
        switch ($mimeType) {
            case 'image/jpeg':
            case 'image/jpg':
                return imagejpeg($image, $path, $quality);
            case 'image/png':
                return imagepng($image, $path, 9);
            case 'image/gif':
                return imagegif($image, $path);
            case 'image/webp':
                return imagewebp($image, $path, $quality);
            default:
                return false;
        }
    }

    /**
     * Resize and crop image to exact dimensions
     */
    private function resizeAndCrop($sourceImage, $destImage, $srcWidth, $srcHeight, $destWidth, $destHeight)
    {
        $srcAspect = $srcWidth / $srcHeight;
        $destAspect = $destWidth / $destHeight;

        if ($srcAspect > $destAspect) {
            // Source is wider, crop width
            $newSrcWidth = $srcHeight * $destAspect;
            $newSrcHeight = $srcHeight;
            $srcX = ($srcWidth - $newSrcWidth) / 2;
            $srcY = 0;
        } else {
            // Source is taller, crop height
            $newSrcWidth = $srcWidth;
            $newSrcHeight = $srcWidth / $destAspect;
            $srcX = 0;
            $srcY = ($srcHeight - $newSrcHeight) / 2;
        }

        imagecopyresampled($destImage, $sourceImage, 0, 0, $srcX, $srcY, $destWidth, $destHeight, $newSrcWidth, $newSrcHeight);
    }

    /**
     * Get image dimensions
     */
    public function getImageDimensions($path)
    {
        $imageInfo = getimagesize($path);
        if ($imageInfo) {
            return [
                'width' => $imageInfo[0],
                'height' => $imageInfo[1],
                'mime' => $imageInfo['mime']
            ];
        }
        return false;
    }

    /**
     * Validate image file
     */
    public function validateImage($file)
    {
        $errors = [];

        // Check file type
        if (!in_array($file['type'], $this->allowedTypes)) {
            $errors[] = 'Invalid file type. Only JPEG, PNG, GIF, and WebP are allowed.';
        }

        // Check file size
        if ($file['size'] > $this->maxFileSize) {
            $errors[] = 'File size too large. Maximum size is 5MB.';
        }

        // Check if file is actually an image
        $imageInfo = getimagesize($file['tmp_name']);
        if (!$imageInfo) {
            $errors[] = 'File is not a valid image.';
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }

    /**
     * Generate thumbnail
     */
    public function generateThumbnail($sourcePath, $destinationPath, $size = null)
    {
        $size = $size ?: $this->thumbnailSize;
        return $this->optimizeImage($sourcePath, $destinationPath, [
            'width' => $size,
            'height' => $size,
            'crop' => true,
            'quality' => 75
        ]);
    }

    /**
     * Compress image without resizing
     */
    public function compressImage($sourcePath, $destinationPath, $quality = 85)
    {
        return $this->optimizeImage($sourcePath, $destinationPath, [
            'quality' => $quality
        ]);
    }

    /**
     * Rotate image based on EXIF data
     */
    public function autoRotate($sourcePath, $destinationPath)
    {
        try {
            if (!function_exists('exif_read_data')) {
                return copy($sourcePath, $destinationPath);
            }

            $exif = @exif_read_data($sourcePath);
            if (!$exif || !isset($exif['Orientation'])) {
                return copy($sourcePath, $destinationPath);
            }

            $imageInfo = getimagesize($sourcePath);
            $mimeType = $imageInfo['mime'];

            $sourceImage = $this->createImageFromFile($sourcePath, $mimeType);
            if (!$sourceImage) {
                return false;
            }

            $rotation = 0;
            switch ($exif['Orientation']) {
                case 3:
                    $rotation = 180;
                    break;
                case 6:
                    $rotation = -90;
                    break;
                case 8:
                    $rotation = 90;
                    break;
            }

            if ($rotation !== 0) {
                $rotatedImage = imagerotate($sourceImage, $rotation, 0);
                $result = $this->saveImage($rotatedImage, $destinationPath, $mimeType, 85);
                imagedestroy($rotatedImage);
            } else {
                $result = copy($sourcePath, $destinationPath);
            }

            imagedestroy($sourceImage);
            return $result;

        } catch (\Exception $e) {
            log_message('error', 'ImageOptimizationService autoRotate error: ' . $e->getMessage());
            return copy($sourcePath, $destinationPath);
        }
    }

    /**
     * Get file size in human readable format
     */
    public function getHumanReadableSize($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));
        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
