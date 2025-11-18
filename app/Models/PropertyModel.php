<?php

namespace App\Models;

use CodeIgniter\Model;

class PropertyModel extends Model
{
    protected $table = 'properties';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        'user_id',
        'tax_declaration_no',
        'title_number',
        'property_type',
        'property_classification',
        'unit_no',
        'lot_no',
        'block_no',
        'street',
        'barangay',
        'city_municipality',
        'province',
        'zip_code',
        'full_address',
        'land_area',
        'floor_area',
        'notes',
        'geometry',
        'status'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'property_type' => 'required|in_list[residential,commercial,industrial,agricultural,institutional,other]',
        'tax_declaration_no' => 'permit_empty|max_length[100]|is_unique[properties.tax_declaration_no,id,{id}]',
        'title_number' => 'permit_empty|max_length[100]',
        'street' => 'required|max_length[100]',
        'barangay' => 'required|max_length[100]',
        'status' => 'permit_empty|in_list[active,pending,under_review,disputed,inactive]',
        'land_area' => 'permit_empty|decimal',
        'floor_area' => 'permit_empty|decimal',
    ];

    protected $validationMessages = [
        'property_type' => [
            'required' => 'Property type is required'
        ],
        'tax_declaration_no' => [
            'is_unique' => 'Tax declaration number already exists'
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
     * Get properties by owner
     */
    public function getOwnerProperties(int $ownerId): array
    {
        return $this->where('user_id', $ownerId)
            ->where('status !=', 'inactive')
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Get property by tax declaration number
     */
    public function getByTaxDeclarationNo(string $taxDecNo): ?array
    {
        return $this->where('tax_declaration_no', $taxDecNo)->first();
    }

    /**
     * Get property by title number
     */
    public function getByTitleNumber(string $titleNo): ?array
    {
        return $this->where('title_number', $titleNo)->first();
    }

    /**
     * Search properties
     */
    public function searchProperties(array $criteria): array
    {
        $builder = $this->where('status !=', 'inactive');

        if (!empty($criteria['tax_declaration_no'])) {
            $builder->like('tax_declaration_no', $criteria['tax_declaration_no']);
        }

        if (!empty($criteria['title_number'])) {
            $builder->like('title_number', $criteria['title_number']);
        }

        if (!empty($criteria['owner_name'])) {
            $builder->join('users', 'users.user_id = properties.user_id', 'left');
            $builder->groupStart()
                ->like('users.firstname', $criteria['owner_name'])
                ->orLike('users.lastname', $criteria['owner_name'])
                ->groupEnd();
        }

        if (!empty($criteria['property_type'])) {
            $builder->where('property_type', $criteria['property_type']);
        }

        if (!empty($criteria['barangay'])) {
            $builder->where('barangay', $criteria['barangay']);
        }

        if (!empty($criteria['street'])) {
            $builder->like('street', $criteria['street']);
        }

        return $builder->orderBy('created_at', 'DESC')->findAll();
    }

    /**
     * Get property statistics
     */
    public function getPropertyStats(int $ownerId = null): array
    {
        $builder = $this->select('property_type, status, COUNT(*) as count')
            ->groupBy(['property_type', 'status']);

        if ($ownerId) {
            $builder->where('user_id', $ownerId);
        }

        $results = $builder->findAll();

        $stats = [
            'total' => 0,
            'by_type' => [],
            'by_status' => []
        ];

        foreach ($results as $result) {
            $type = $result['property_type'];
            $status = $result['status'];
            $count = $result['count'];

            if (!isset($stats['by_type'][$type])) {
                $stats['by_type'][$type] = 0;
            }
            if (!isset($stats['by_status'][$status])) {
                $stats['by_status'][$status] = 0;
            }

            $stats['by_type'][$type] += $count;
            $stats['by_status'][$status] += $count;
            $stats['total'] += $count;
        }

        return $stats;
    }

    /**
     * Calculate total assessed value
     */
    public function getTotalAssessedValue(int $ownerId = null): float
    {
        $builder = $this->select('SUM(assessed_value) as total')
            ->where('status', 'active');

        if ($ownerId) {
            $builder->where('user_id', $ownerId);
        }

        $result = $builder->first();
        return (float) ($result['total'] ?? 0);
    }

    /**
     * Calculate total market value
     */
    public function getTotalMarketValue(int $ownerId = null): float
    {
        $builder = $this->select('SUM(market_value) as total')
            ->where('status', 'active');

        if ($ownerId) {
            $builder->where('user_id', $ownerId);
        }

        $result = $builder->first();
        return (float) ($result['total'] ?? 0);
    }

    /**
     * Get properties requiring reassessment
     */
    public function getPropertiesForReassessment(int $years = 5): array
    {
        $cutoffDate = date('Y-m-d', strtotime("-{$years} years"));

        return $this->where('status', 'active')
            ->where('updated_at <', $cutoffDate)
            ->orderBy('updated_at', 'ASC')
            ->findAll();
    }

    /**
     * Update property assessment
     */
    public function updateAssessment(int $id, float $marketValue, float $assessedValue, float $assessmentLevel, float $taxAmount): bool
    {
        return $this->update($id, [
            'market_value' => $marketValue,
            'assessed_value' => $assessedValue,
            'assessment_level' => $assessmentLevel,
            'tax_amount' => $taxAmount
        ]);
    }

    /**
     * Get property with owner details
     */
    public function getPropertyWithOwner(int $id): ?array
    {
        return $this->select('properties.*, users.firstname, users.lastname, users.phone, users.email')
            ->join('users', 'users.user_id = properties.user_id', 'left')
            ->where('properties.id', $id)
            ->first();
    }

    /**
     * Get barangays list
     */
    public function getBarangaysList(): array
    {
        return $this->select('barangay')
            ->distinct()
            ->where('barangay IS NOT NULL')
            ->where('barangay !=', '')
            ->orderBy('barangay', 'ASC')
            ->findColumn('barangay');
    }

    /**
     * Generate full address
     */
    public function generateFullAddress(array $propertyData): string
    {
        $addressParts = [];

        if (!empty($propertyData['unit_no'])) {
            $addressParts[] = 'Unit ' . $propertyData['unit_no'];
        }
        if (!empty($propertyData['block_no'])) {
            $addressParts[] = 'Block ' . $propertyData['block_no'];
        }
        if (!empty($propertyData['lot_no'])) {
            $addressParts[] = 'Lot ' . $propertyData['lot_no'];
        }
        if (!empty($propertyData['street'])) {
            $addressParts[] = $propertyData['street'];
        }
        if (!empty($propertyData['barangay'])) {
            $addressParts[] = 'Brgy. ' . $propertyData['barangay'];
        }
        if (!empty($propertyData['city_municipality'])) {
            $addressParts[] = $propertyData['city_municipality'];
        }
        if (!empty($propertyData['province'])) {
            $addressParts[] = $propertyData['province'];
        }
        if (!empty($propertyData['zip_code'])) {
            $addressParts[] = $propertyData['zip_code'];
        }

        return implode(', ', $addressParts);
    }

    protected function beforeInsert(array $data): array
    {
        // Generate full address if not provided
        if (!isset($data['data']['full_address']) || empty($data['data']['full_address'])) {
            $data['data']['full_address'] = $this->generateFullAddress($data['data']);
        }

        return $data;
    }

    protected function afterInsert(array $data): array
    {
        return $data;
    }

    protected function beforeUpdate(array $data): array
    {
        // Update full address if address components are being updated
        $addressFields = ['unit_no', 'block_no', 'lot_no', 'street', 'barangay', 'city_municipality', 'province', 'zip_code'];
        $hasAddressChange = false;

        foreach ($addressFields as $field) {
            if (isset($data['data'][$field])) {
                $hasAddressChange = true;
                break;
            }
        }

        if ($hasAddressChange) {
            // Get current property data and merge with updates
            $currentProperty = $this->find($data['id'][0] ?? $data['id']);
            if ($currentProperty) {
                $mergedData = array_merge($currentProperty, $data['data']);
                $data['data']['full_address'] = $this->generateFullAddress($mergedData);
            }
        }

        return $data;
    }

    protected function afterUpdate(array $data): array
    {
        return $data;
    }

    /**
     * Get property with geometry data
     */
    public function getPropertyWithGeometry(int $id): ?array
    {
        return $this->select('properties.*, ST_AsText(geometry) as geometry_wkt, ST_AsGeoJSON(geometry) as geometry_geojson')
            ->where('properties.id', $id)
            ->first();
    }

    /**
     * Create property with geometry
     */
    public function createPropertyWithGeometry(array $propertyData, string $coordinatesWKT = null): int
    {
        if ($coordinatesWKT) {
            $propertyData['geometry'] = "ST_GeomFromText('$coordinatesWKT')";
        }

        return $this->insert($propertyData, true);
    }

    /**
     * Update property geometry
     */
    public function updatePropertyGeometry(int $id, string $coordinatesWKT): bool
    {
        return $this->update($id, [
            'geometry' => "ST_GeomFromText('$coordinatesWKT')"
        ]);
    }

    /**
     * Get properties within bounds
     */
    public function getPropertiesWithinBounds(float $minLat, float $minLng, float $maxLat, float $maxLng): array
    {
        $boundsWKT = "POLYGON(($minLng $minLat, $maxLng $minLat, $maxLng $maxLat, $minLng $maxLat, $minLng $minLat))";

        return $this->select('properties.*, ST_AsGeoJSON(geometry) as geometry_geojson')
            ->where("ST_Intersects(geometry, ST_GeomFromText('$boundsWKT'))")
            ->findAll();
    }

    /**
     * Calculate area from geometry
     */
    public function calculateAreaFromGeometry(int $id): ?float
    {
        $result = $this->select('ST_Area(geometry) as area_sqm')
            ->where('id', $id)
            ->first();

        return $result ? (float) $result['area_sqm'] : null;
    }

    /**
     * Get properties with calculated area
     */
    public function getPropertiesWithArea(): array
    {
        return $this->select('properties.*, ST_Area(geometry) as calculated_area_sqm, ST_AsGeoJSON(geometry) as geometry_geojson')
            ->where('geometry IS NOT NULL')
            ->findAll();
    }
}
