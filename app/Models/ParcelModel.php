<?php

namespace App\Models;

use CodeIgniter\Model;

class ParcelModel extends Model
{
    protected $table = 'parcels';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        'pin',
        'user_id',
        'property_id',
        'barangay',
        'lot_number',
        'block_number',
        'survey_number',
        'title_number',
        'geometry',
        'coordinates',
        'bearing_distance_data',
        'area_sqm',
        'perimeter_m',
        'land_use',
        'zoning_classification',
        'property_type',
        'market_value',
        'assessed_value',
        'assessment_level',
        'tax_amount',
        'payment_status',
        'last_payment_date',
        'years_unpaid',
        'delinquent_amount',
        'street_address',
        'year_constructed',
        'building_area_sqm',
        'no_of_floors',
        'documents',
        'remarks',
        'status',
        'assignment_status',
        'mapped_by',
        'verified_by',
        'created_by_user_id',
        'verified_at',
        'property_images'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'pin' => 'required|max_length[50]|is_unique[parcels.pin,id,{id}]',
        'user_id' => 'permit_empty|integer|is_not_unique[users.user_id]',
        'property_id' => 'permit_empty|integer|is_not_unique[properties.id]',
        'barangay' => 'permit_empty|max_length[100]',
        'geometry' => 'required',
        'area_sqm' => 'required|decimal|greater_than[0]',
        'land_use' => 'required|max_length[50]',
        'property_type' => 'required|in_list[residential,commercial,industrial,agricultural,institutional,recreational,other]',
        'market_value' => 'permit_empty|decimal|greater_than_equal_to[0]',
        'assessed_value' => 'permit_empty|decimal|greater_than_equal_to[0]',
        'assessment_level' => 'permit_empty|decimal|greater_than[0]|less_than_equal_to[100]',
        'payment_status' => 'permit_empty|in_list[paid,unpaid,partial,delinquent]',
        'status' => 'permit_empty|in_list[active,inactive,disputed,consolidated,subdivided]',
        'assignment_status' => 'permit_empty|in_list[unassigned,assigned,pending_verification]',
        'property_images' => 'permit_empty|integer|is_not_unique[property_images.id]'
    ];

    protected $validationMessages = [
        'pin' => [
            'required' => 'Property Index Number (PIN) is required',
            'is_unique' => 'PIN already exists in the system'
        ],
        'user_id' => [
            'is_not_unique' => 'Invalid user selected as owner'
        ],
        'property_id' => [
            'is_not_unique' => 'Invalid property reference'
        ],
        'geometry' => [
            'required' => 'Property boundary coordinates are required'
        ],
        'area_sqm' => [
            'required' => 'Property area is required',
            'greater_than' => 'Property area must be greater than 0'
        ],
        'property_images' => [
            'is_not_unique' => 'Invalid property image reference'
        ]
    ];

    // Relationship methods
    public function getWithOwner($id = null)
    {
        $builder = $this->db->table($this->table . ' p')
            ->select('p.*, CONCAT(u.firstname, " ", u.lastname) as owner_name, u.address_line1 as owner_address, u.phone as contact_number, u.email, u.role as owner_type,
                     ST_AsGeoJSON(p.geometry) as geojson')
            ->join('users u', 'p.user_id = u.user_id', 'left');

        if ($id !== null) {
            return $builder->where('p.id', $id)->get()->getRowArray();
        }

        return $builder->get()->getResultArray();
    }

    public function getWithOwnerAndImages($id = null)
    {
        $builder = $this->db->table($this->table . ' p')
            ->select('p.*, CONCAT(u.firstname, " ", u.lastname) as owner_name, u.address_line1 as owner_address, u.phone as contact_number, u.email, u.role as owner_type,
                     pi.image_filename, pi.image_path, pi.image_category, pi.is_approved as image_approved')
            ->join('users u', 'p.user_id = u.user_id', 'left')
            ->join('property_images pi', 'p.property_images = pi.id', 'left');

        if ($id !== null) {
            return $builder->where('p.id', $id)->get()->getRowArray();
        }

        return $builder->get()->getResultArray();
    }

    public function getWithPaymentHistory($id)
    {
        return $this->db->table($this->table . ' p')
            ->select('p.*, CONCAT(u.firstname, " ", u.lastname) as owner_name, tp.tax_year, tp.payment_status as yearly_status, tp.payment_date, tp.total_amount, tp.paid_amount')
            ->join('users u', 'p.user_id = u.user_id', 'left')
            ->join('tax_payments tp', 'p.id = tp.parcel_id', 'left')
            ->where('p.id', $id)
            ->orderBy('tp.tax_year', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getWithImages($id)
    {
        $parcel = $this->find($id);
        if (!$parcel) {
            return null;
        }

        // Get the specific image referenced by property_images column
        if (!empty($parcel['property_images'])) {
            $image = $this->db->table('property_images')
                ->where('id', $parcel['property_images'])
                ->where('is_approved', 1)
                ->get()
                ->getRowArray();

            $parcel['primary_image'] = $image;
        } else {
            $parcel['primary_image'] = null;
        }

        // Also get all images for the related property (if property_id exists)
        if (!empty($parcel['property_id'])) {
            $allImages = $this->db->table('property_images')
                ->where('property_id', $parcel['property_id'])
                ->where('is_approved', 1)
                ->orderBy('image_order', 'ASC')
                ->orderBy('created_at', 'ASC')
                ->get()
                ->getResultArray();

            $parcel['all_images'] = $allImages;
        } else {
            $parcel['all_images'] = [];
        }

        return $parcel;
    }

    public function setPrimaryImage($parcelId, $imageId)
    {
        // Validate that the image exists and is approved
        $image = $this->db->table('property_images')
            ->where('id', $imageId)
            ->where('is_approved', 1)
            ->get()
            ->getRowArray();

        if (!$image) {
            return false;
        }

        // Update the parcel with the primary image reference
        return $this->update($parcelId, ['property_images' => $imageId]);
    }

    public function removePrimaryImage($parcelId)
    {
        return $this->update($parcelId, ['property_images' => null]);
    }

    // Enhanced image management methods
    public function getAllImagesWithDetails($parcelId)
    {
        $parcel = $this->find($parcelId);
        if (!$parcel) {
            return null;
        }

        $imagesModel = new \App\Models\PropertyImagesModel();

        // Get all images for the related property
        $allImages = [];
        if (!empty($parcel['property_id'])) {
            $allImages = $imagesModel->getByProperty($parcel['property_id']);
        }

        // Get the primary image details
        $primaryImage = null;
        if (!empty($parcel['property_images'])) {
            $primaryImage = $imagesModel->getWithDetails($parcel['property_images']);
        }

        return [
            'primary_image' => $primaryImage,
            'all_images' => $allImages,
            'total_count' => count($allImages),
            'approved_count' => count(array_filter($allImages, fn($img) => $img['is_approved'] == 1))
        ];
    }

    public function setPrimaryImageFromProperty($parcelId)
    {
        $parcel = $this->find($parcelId);
        if (!$parcel || !$parcel['property_id']) {
            return false;
        }

        $imagesModel = new \App\Models\PropertyImagesModel();
        $primaryImage = $imagesModel->getPrimaryImage($parcel['property_id']);

        if ($primaryImage) {
            return $this->update($parcelId, ['property_images' => $primaryImage['id']]);
        }

        return false;
    }

    public function getImagesByCategory($parcelId, $category = null)
    {
        $parcel = $this->find($parcelId);
        if (!$parcel || !$parcel['property_id']) {
            return [];
        }

        $imagesModel = new \App\Models\PropertyImagesModel();

        if ($category) {
            return $imagesModel->getByCategory($parcel['property_id'], $category);
        }

        return $imagesModel->getByProperty($parcel['property_id'], true);
    }

    public function getImageStatistics($parcelId)
    {
        $parcel = $this->find($parcelId);
        if (!$parcel || !$parcel['property_id']) {
            return null;
        }

        $imagesModel = new \App\Models\PropertyImagesModel();
        return $imagesModel->getStatistics($parcel['property_id']);
    }

    public function hasImages($parcelId, $approvedOnly = true)
    {
        $parcel = $this->find($parcelId);
        if (!$parcel || !$parcel['property_id']) {
            return false;
        }

        $imagesModel = new \App\Models\PropertyImagesModel();
        $images = $imagesModel->getByProperty($parcel['property_id'], $approvedOnly);

        return count($images) > 0;
    }

    // Search methods
    public function searchParcels($searchTerm, $filters = [])
    {
        $builder = $this->db->table($this->table . ' p')
            ->select('p.*, CONCAT(u.firstname, " ", u.lastname) as owner_name, p.barangay as barangay_name, ST_AsGeoJSON(p.geometry) as geojson')
            ->join('users u', 'p.user_id = u.user_id', 'left');

        // Text search - also search owner name
        if (!empty($searchTerm)) {
            $builder->groupStart()
                ->like('p.pin', $searchTerm)
                ->orLike('p.street_address', $searchTerm)
                ->orLike('p.lot_number', $searchTerm)
                ->orLike('p.block_number', $searchTerm)
                ->orLike('u.firstname', $searchTerm)
                ->orLike('u.lastname', $searchTerm)
                ->groupEnd();
        }

        // Apply filters
        if (!empty($filters['barangay'])) {
            $builder->where('p.barangay', $filters['barangay']);
        }
        if (!empty($filters['property_type'])) {
            $builder->where('p.property_type', $filters['property_type']);
        }
        if (!empty($filters['payment_status'])) {
            $builder->where('p.payment_status', $filters['payment_status']);
        }
        if (!empty($filters['land_use'])) {
            $builder->where('p.land_use', $filters['land_use']);
        }
        if (!empty($filters['min_area'])) {
            $builder->where('p.area_sqm >=', $filters['min_area']);
        }
        if (!empty($filters['max_area'])) {
            $builder->where('p.area_sqm <=', $filters['max_area']);
        }
        if (!empty($filters['min_value'])) {
            $builder->where('p.assessed_value >=', $filters['min_value']);
        }
        if (!empty($filters['max_value'])) {
            $builder->where('p.assessed_value <=', $filters['max_value']);
        }

        return $builder->where('p.status', 'active')
            ->orderBy('p.pin')
            ->get()
            ->getResultArray();
    }

    // Spatial query methods
    public function getByBounds($bounds)
    {
        $geometry = "POLYGON(({$bounds['sw_lng']} {$bounds['sw_lat']}, {$bounds['ne_lng']} {$bounds['sw_lat']}, {$bounds['ne_lng']} {$bounds['ne_lat']}, {$bounds['sw_lng']} {$bounds['ne_lat']}, {$bounds['sw_lng']} {$bounds['sw_lat']}))";

        return $this->db->query("
            SELECT p.*, CONCAT(u.firstname, ' ', u.lastname) as owner_name, ST_AsGeoJSON(p.geometry) as geojson
            FROM {$this->table} p
            LEFT JOIN users u ON p.user_id = u.user_id
            WHERE ST_Intersects(p.geometry, ST_GeomFromText(?))
            AND p.status = 'active'
            ORDER BY p.pin
        ", [$geometry])->getResultArray();
    }

    public function getOverlappingParcels($parcelId = null)
    {
        $whereClause = $parcelId ? "AND p1.id != {$parcelId} AND p2.id != {$parcelId}" : "";

        return $this->db->query("
            SELECT p1.pin as parcel1_pin, p2.pin as parcel2_pin,
                   ST_Area(ST_Intersection(p1.geometry, p2.geometry)) as overlap_area_sqm,
                   p1.id as parcel1_id, p2.id as parcel2_id
            FROM {$this->table} p1, {$this->table} p2
            WHERE p1.id < p2.id
            AND ST_Intersects(p1.geometry, p2.geometry)
            AND ST_Area(ST_Intersection(p1.geometry, p2.geometry)) > 0.1
            AND p1.status = 'active' AND p2.status = 'active'
            {$whereClause}
            ORDER BY overlap_area_sqm DESC
        ")->getResultArray();
    }

    public function getNearbyParcels($parcelId, $distance = 100)
    {
        return $this->db->query("
            SELECT p2.*, CONCAT(u.firstname, ' ', u.lastname) as owner_name,
                   ST_Distance(p1.geometry, p2.geometry) as distance_m
            FROM {$this->table} p1, {$this->table} p2
            LEFT JOIN users u ON p2.user_id = u.user_id
            WHERE p1.id = ?
            AND p2.id != ?
            AND ST_DWithin(p1.geometry, p2.geometry, ?)
            AND p2.status = 'active'
            ORDER BY distance_m
        ", [$parcelId, $parcelId, $distance])->getResultArray();
    }

    // Statistical methods
    public function getStatistics($filters = [])
    {
        $builder = $this->db->table($this->table . ' p')
            ->select('
                COUNT(*) as total_parcels,
                SUM(p.area_sqm) as total_area_sqm,
                SUM(p.market_value) as total_market_value,
                SUM(p.assessed_value) as total_assessed_value,
                SUM(p.tax_amount) as total_tax_amount,
                SUM(CASE WHEN p.payment_status = "paid" THEN 1 ELSE 0 END) as paid_parcels,
                SUM(CASE WHEN p.payment_status = "delinquent" THEN 1 ELSE 0 END) as delinquent_parcels,
                SUM(p.delinquent_amount) as total_delinquent_amount,
                AVG(p.area_sqm) as avg_area_sqm,
                AVG(p.assessed_value) as avg_assessed_value
            ')
            ->where('p.status', 'active');

        // Apply filters
        if (!empty($filters['barangay'])) {
            $builder->where('p.barangay', $filters['barangay']);
        }
        if (!empty($filters['property_type'])) {
            $builder->where('p.property_type', $filters['property_type']);
        }
        if (!empty($filters['year'])) {
            $builder->where('YEAR(p.created_at)', $filters['year']);
        }

        return $builder->get()->getRowArray();
    }

    public function getStatisticsByBarangay()
    {
        return $this->db->query("
            SELECT 
                p.barangay,
                p.barangay as barangay_name,
                COUNT(*) as total_parcels,
                SUM(p.area_sqm) as total_area_sqm,
                SUM(p.assessed_value) as total_assessed_value,
                SUM(CASE WHEN p.payment_status = 'paid' THEN 1 ELSE 0 END) as paid_parcels,
                SUM(CASE WHEN p.payment_status = 'delinquent' THEN 1 ELSE 0 END) as delinquent_parcels,
                ROUND((SUM(CASE WHEN p.payment_status = 'paid' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as payment_rate
            FROM {$this->table} p
            WHERE p.status = 'active'
            GROUP BY p.barangay
            ORDER BY p.barangay
        ")->getResultArray();
    }

    public function getCollectionReport($year = null)
    {
        $year = $year ?: date('Y');

        return $this->db->query("
            SELECT 
                p.barangay,
                p.barangay as barangay_name,
                COUNT(DISTINCT p.id) as total_parcels,
                SUM(tp.total_amount) as total_due,
                SUM(tp.paid_amount) as total_collected,
                SUM(tp.balance) as total_balance,
                ROUND((SUM(tp.paid_amount) / SUM(tp.total_amount)) * 100, 2) as collection_rate
            FROM {$this->table} p
            LEFT JOIN tax_payments tp ON p.id = tp.parcel_id AND tp.tax_year = ?
            WHERE p.status = 'active'
            GROUP BY p.barangay
            ORDER BY collection_rate DESC
        ", [$year])->getResultArray();
    }

    // PIN generation method
    public function generatePIN($barangay = null)
    {
        // Get the next parcel number for this barangay
        $lastParcel = $this->db->table($this->table)
            ->select('pin')
            ->where('barangay', $barangay)
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        $nextNumber = 1;
        if ($lastParcel && preg_match('/IRG-(\d{4})-(\d+)/', $lastParcel['pin'], $matches)) {
            $nextNumber = intval($matches[2]) + 1;
        }

        $year = date('Y');
        $parcelNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return "IRG-{$year}-{$parcelNumber}";
    }

    // GeoJSON export
    public function exportGeoJSON($filters = [])
    {
        $builder = $this->db->table($this->table . ' p')
            ->select('p.*, CONCAT(u.firstname, " ", u.lastname) as owner_name, ST_AsGeoJSON(p.geometry) as geojson')
            ->join('users u', 'p.user_id = u.user_id', 'left')
            ->where('p.status', 'active');

        // Apply filters
        if (!empty($filters['barangay'])) {
            $builder->where('p.barangay', $filters['barangay']);
        }
        if (!empty($filters['property_type'])) {
            $builder->where('p.property_type', $filters['property_type']);
        }

        $parcels = $builder->get()->getResultArray();

        $features = [];
        foreach ($parcels as $parcel) {
            $geometry = json_decode($parcel['geojson'], true);
            unset($parcel['geojson']);

            $features[] = [
                'type' => 'Feature',
                'geometry' => $geometry,
                'properties' => $parcel
            ];
        }

        return [
            'type' => 'FeatureCollection',
            'features' => $features
        ];
    }

    // Validation for geometry
    public function validateGeometry($geometry)
    {
        try {
            $result = $this->db->query("SELECT ST_IsValid(ST_GeomFromText(?)) as is_valid", [$geometry])->getRowArray();
            return $result['is_valid'] == 1;
        } catch (\Exception $e) {
            return false;
        }
    }

    // Calculate area from geometry
    public function calculateArea($geometry)
    {
        try {
            $result = $this->db->query("SELECT ST_Area(ST_GeomFromText(?)) as area", [$geometry])->getRowArray();
            return $result['area'];
        } catch (\Exception $e) {
            return 0;
        }
    }

    // Calculate perimeter from geometry
    public function calculatePerimeter($geometry)
    {
        try {
            $result = $this->db->query("SELECT ST_Length(ST_GeomFromText(?)) as perimeter", [$geometry])->getRowArray();
            return $result['perimeter'];
        } catch (\Exception $e) {
            return 0;
        }
    }
}