<?php

namespace App\Models;

use CodeIgniter\Model;

class PropertyImageModel extends Model
{
    protected $table = 'property_images';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        'parcel_id',
        'image_type',
        'filename',
        'original_filename',
        'file_path',
        'file_size',
        'file_type',
        'file_hash',
        'description',
        'coordinates',
        'taken_date',
        'uploaded_by',
        'is_public',
        'status'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'parcel_id' => 'required|integer',
        'image_type' => 'required|in_list[property_photo,building_front,building_interior,lot_sketch,survey_plan,title_document,tax_declaration,other]',
        'filename' => 'required|max_length[255]',
        'original_filename' => 'required|max_length[255]',
        'file_path' => 'required|max_length[500]',
        'file_size' => 'required|integer',
        'file_type' => 'required|max_length[50]',
        'file_hash' => 'required|max_length[64]',
        'uploaded_by' => 'required|integer',
        'status' => 'permit_empty|in_list[active,archived,deleted]'
    ];

    protected $validationMessages = [
        'parcel_id' => [
            'required' => 'Parcel ID is required',
            'integer' => 'Invalid parcel ID'
        ],
        'image_type' => [
            'required' => 'Image type is required',
            'in_list' => 'Invalid image type'
        ],
        'file_hash' => [
            'required' => 'File hash is required for security'
        ]
    ];

    // Get images by parcel ID
    public function getByParcelId($parcelId, $imageType = null)
    {
        $builder = $this->where('parcel_id', $parcelId)
            ->where('status', 'active')
            ->orderBy('created_at', 'DESC');

        if ($imageType) {
            $builder->where('image_type', $imageType);
        }

        return $builder->findAll();
    }

    // Get image with uploader information
    public function getWithUploader($imageId)
    {
        return $this->db->table($this->table . ' pi')
            ->select('pi.*, u.firstname, u.lastname')
            ->join('users u', 'pi.uploaded_by = u.user_id', 'left')
            ->where('pi.id', $imageId)
            ->get()
            ->getRowArray();
    }

    // Check if file already exists
    public function fileExists($fileHash)
    {
        return $this->where('file_hash', $fileHash)
            ->where('status', 'active')
            ->first();
    }

    // Get images by type
    public function getByType($imageType, $limit = null)
    {
        $builder = $this->select('pi.*, p.pin')
            ->from($this->table . ' pi')
            ->join('parcels p', 'pi.parcel_id = p.id', 'left')
            ->where('pi.image_type', $imageType)
            ->where('pi.status', 'active')
            ->orderBy('pi.created_at', 'DESC');

        if ($limit) {
            $builder->limit($limit);
        }

        return $builder->get()->getResultArray();
    }

    // Archive image (soft delete)
    public function archiveImage($imageId)
    {
        return $this->update($imageId, ['status' => 'archived']);
    }

    // Get storage statistics
    public function getStorageStats()
    {
        return $this->db->query("
            SELECT 
                image_type,
                COUNT(*) as image_count,
                SUM(file_size) as total_size,
                AVG(file_size) as avg_size
            FROM {$this->table}
            WHERE status = 'active'
            GROUP BY image_type
            ORDER BY total_size DESC
        ")->getResultArray();
    }

    // Clean up orphaned images
    public function cleanupOrphanedImages()
    {
        return $this->db->query("
            UPDATE {$this->table} 
            SET status = 'deleted' 
            WHERE parcel_id NOT IN (SELECT id FROM parcels)
            AND status = 'active'
        ");
    }
}