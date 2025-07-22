<?php

namespace App\Models;

use CodeIgniter\Model;

class AdministrativeDivisionModel extends Model
{
    protected $table = 'administrative_divisions';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        'code',
        'name',
        'type',
        'parent_id',
        'geometry',
        'area_sqm',
        'description',
        'status'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'code' => 'required|max_length[20]|is_unique[administrative_divisions.code,id,{id}]',
        'name' => 'required|max_length[100]',
        'type' => 'required|in_list[province,municipality,barangay,section,zone,subdivision]',
        'status' => 'permit_empty|in_list[active,inactive]'
    ];

    protected $validationMessages = [
        'code' => [
            'required' => 'Administrative code is required',
            'is_unique' => 'Administrative code already exists'
        ],
        'name' => [
            'required' => 'Name is required'
        ],
        'type' => [
            'required' => 'Administrative type is required',
            'in_list' => 'Invalid administrative type'
        ]
    ];

    // Get divisions by type
    public function getByType($type, $parentId = null)
    {
        $builder = $this->where('type', $type)->where('status', 'active');

        if ($parentId !== null) {
            $builder->where('parent_id', $parentId);
        }

        return $builder->orderBy('name')->findAll();
    }

    // Get hierarchical structure
    public function getHierarchy($parentId = null)
    {
        $divisions = $this->where('parent_id', $parentId)
            ->where('status', 'active')
            ->orderBy('name')
            ->findAll();

        foreach ($divisions as &$division) {
            $division['children'] = $this->getHierarchy($division['id']);
        }

        return $divisions;
    }

    // Get all barangays for Iriga City
    public function getIrigaBarangays()
    {
        return $this->where('type', 'barangay')
            ->where('status', 'active')
            ->like('code', '046-20-', 'after')
            ->orderBy('name')
            ->findAll();
    }

    // Get barangays by district
    public function getBarangaysByDistrict()
    {
        $barangays = $this->getIrigaBarangays();
        $districts = [
            '01' => ['name' => 'District 01 (Maharlika Highway Unit)', 'barangays' => []],
            '02' => ['name' => 'District 02 (Buhi Road Unit)', 'barangays' => []],
            '03' => ['name' => 'District 03 (River Unit)', 'barangays' => []],
            '04' => ['name' => 'District 04 (Mountain Unit)', 'barangays' => []]
        ];

        // District mapping based on the reference
        $districtMapping = [
            '001' => '04',
            '002' => '04',
            '003' => '02',
            '004' => '01',
            '005' => '02',
            '006' => '03',
            '007' => '02',
            '008' => '03',
            '009' => '04',
            '010' => '04',
            '011' => '04',
            '012' => '03',
            '013' => '02',
            '014' => '01',
            '015' => '04',
            '016' => '03',
            '017' => '01',
            '018' => '01',
            '019' => '01',
            '020' => '02',
            '021' => '01',
            '022' => '01',
            '023' => '04',
            '024' => '04',
            '025' => '04',
            '026' => '01',
            '027' => '04',
            '028' => '03',
            '029' => '04',
            '030' => '03',
            '031' => '02',
            '032' => '04',
            '033' => '04',
            '034' => '04',
            '035' => '02',
            '036' => '03'
        ];

        foreach ($barangays as $barangay) {
            $barangayCode = substr($barangay['code'], -3);
            if (isset($districtMapping[$barangayCode])) {
                $district = $districtMapping[$barangayCode];
                $districts[$district]['barangays'][] = $barangay;
            }
        }

        return $districts;
    }

    // Get division with statistics
    public function getWithStatistics($id)
    {
        $division = $this->find($id);
        if (!$division) {
            return null;
        }

        // Get parcel statistics for this division
        if ($division['type'] === 'barangay') {
            $barangayCode = substr($division['code'], -3);
            $stats = $this->db->query("
                SELECT 
                    COUNT(*) as total_parcels,
                    SUM(area_sqm) as total_area,
                    SUM(assessed_value) as total_assessed_value,
                    SUM(CASE WHEN payment_status = 'paid' THEN 1 ELSE 0 END) as paid_parcels,
                    SUM(CASE WHEN payment_status = 'delinquent' THEN 1 ELSE 0 END) as delinquent_parcels,
                    AVG(assessed_value) as avg_assessed_value
                FROM parcels 
                WHERE barangay_code = ? AND status = 'active'
            ", [$barangayCode])->getRowArray();
        } else {
            // For province/municipality, get aggregate statistics
            $stats = $this->db->query("
                SELECT 
                    COUNT(*) as total_parcels,
                    SUM(area_sqm) as total_area,
                    SUM(assessed_value) as total_assessed_value,
                    SUM(CASE WHEN payment_status = 'paid' THEN 1 ELSE 0 END) as paid_parcels,
                    SUM(CASE WHEN payment_status = 'delinquent' THEN 1 ELSE 0 END) as delinquent_parcels,
                    AVG(assessed_value) as avg_assessed_value
                FROM parcels 
                WHERE status = 'active'
            ")->getRowArray();
        }

        $division['statistics'] = $stats;
        return $division;
    }

    // Get boundary geometry as GeoJSON
    public function getBoundaryGeoJSON($id)
    {
        $result = $this->db->query("
            SELECT ST_AsGeoJSON(geometry) as geojson 
            FROM {$this->table} 
            WHERE id = ?
        ", [$id])->getRowArray();

        return $result ? json_decode($result['geojson'], true) : null;
    }

    // Get all boundaries as GeoJSON feature collection
    public function getAllBoundariesGeoJSON($type = null)
    {
        $builder = $this->select("id, code, name, type, ST_AsGeoJSON(geometry) as geojson")
            ->where('status', 'active')
            ->whereNotNull('geometry');

        if ($type) {
            $builder->where('type', $type);
        }

        $divisions = $builder->findAll();
        $features = [];

        foreach ($divisions as $division) {
            if ($division['geojson']) {
                $geometry = json_decode($division['geojson'], true);
                $features[] = [
                    'type' => 'Feature',
                    'geometry' => $geometry,
                    'properties' => [
                        'id' => $division['id'],
                        'code' => $division['code'],
                        'name' => $division['name'],
                        'type' => $division['type']
                    ]
                ];
            }
        }

        return [
            'type' => 'FeatureCollection',
            'features' => $features
        ];
    }

    // Update boundary geometry
    public function updateBoundary($id, $geometry)
    {
        try {
            // Validate geometry first
            $isValid = $this->db->query("SELECT ST_IsValid(ST_GeomFromText(?)) as is_valid", [$geometry])->getRowArray();

            if (!$isValid['is_valid']) {
                return false;
            }

            // Calculate area
            $areaResult = $this->db->query("SELECT ST_Area(ST_GeomFromText(?)) as area", [$geometry])->getRowArray();

            return $this->update($id, [
                'geometry' => $geometry,
                'area_sqm' => $areaResult['area']
            ]);
        } catch (\Exception $e) {
            return false;
        }
    }

    // Search divisions
    public function searchDivisions($searchTerm, $type = null)
    {
        $builder = $this->where('status', 'active');

        if (!empty($searchTerm)) {
            $builder->groupStart()
                ->like('name', $searchTerm)
                ->orLike('code', $searchTerm)
                ->groupEnd();
        }

        if ($type) {
            $builder->where('type', $type);
        }

        return $builder->orderBy('type')
            ->orderBy('name')
            ->findAll();
    }

    // Get parent division
    public function getParent($id)
    {
        $division = $this->find($id);
        if (!$division || !$division['parent_id']) {
            return null;
        }

        return $this->find($division['parent_id']);
    }

    // Get child divisions
    public function getChildren($id)
    {
        return $this->where('parent_id', $id)
            ->where('status', 'active')
            ->orderBy('name')
            ->findAll();
    }

    // Get full path (breadcrumb) for a division
    public function getPath($id)
    {
        $path = [];
        $current = $this->find($id);

        while ($current) {
            array_unshift($path, $current);
            $current = $current['parent_id'] ? $this->find($current['parent_id']) : null;
        }

        return $path;
    }

    // Generate new code for child division
    public function generateChildCode($parentId, $type)
    {
        $parent = $this->find($parentId);
        if (!$parent) {
            return null;
        }

        // Get the next available number for this type under this parent
        $lastChild = $this->where('parent_id', $parentId)
            ->where('type', $type)
            ->orderBy('code', 'DESC')
            ->first();

        if ($lastChild) {
            // Extract the last numeric part and increment
            $parts = explode('-', $lastChild['code']);
            $lastNumber = intval(end($parts));
            $nextNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '001';
        }

        return $parent['code'] . '-' . $nextNumber;
    }

    // Import boundaries from GeoJSON
    public function importFromGeoJSON($geojsonData, $type, $parentId = null)
    {
        $this->db->transStart();

        try {
            $features = is_string($geojsonData) ? json_decode($geojsonData, true) : $geojsonData;

            if (!isset($features['features'])) {
                return false;
            }

            foreach ($features['features'] as $feature) {
                $properties = $feature['properties'];
                $geometry = json_encode($feature['geometry']);

                // Convert GeoJSON geometry to WKT
                $wkt = $this->geojsonToWkt($feature['geometry']);

                // Calculate area
                $areaResult = $this->db->query("SELECT ST_Area(ST_GeomFromText(?)) as area", [$wkt])->getRowArray();

                $data = [
                    'code' => $properties['code'] ?? $this->generateChildCode($parentId, $type),
                    'name' => $properties['name'],
                    'type' => $type,
                    'parent_id' => $parentId,
                    'geometry' => $wkt,
                    'area_sqm' => $areaResult['area'],
                    'description' => $properties['description'] ?? null,
                    'status' => 'active'
                ];

                $this->insert($data);
            }

            $this->db->transComplete();
            return $this->db->transStatus();
        } catch (\Exception $e) {
            $this->db->transRollback();
            return false;
        }
    }

    // Helper method to convert GeoJSON geometry to WKT
    private function geojsonToWkt($geometry)
    {
        $type = strtoupper($geometry['type']);
        $coordinates = $geometry['coordinates'];

        switch ($type) {
            case 'POINT':
                return "POINT({$coordinates[0]} {$coordinates[1]})";

            case 'POLYGON':
                $rings = [];
                foreach ($coordinates as $ring) {
                    $points = [];
                    foreach ($ring as $point) {
                        $points[] = "{$point[0]} {$point[1]}";
                    }
                    $rings[] = '(' . implode(', ', $points) . ')';
                }
                return "POLYGON(" . implode(', ', $rings) . ")";

            case 'MULTIPOLYGON':
                $polygons = [];
                foreach ($coordinates as $polygon) {
                    $rings = [];
                    foreach ($polygon as $ring) {
                        $points = [];
                        foreach ($ring as $point) {
                            $points[] = "{$point[0]} {$point[1]}";
                        }
                        $rings[] = '(' . implode(', ', $points) . ')';
                    }
                    $polygons[] = '(' . implode(', ', $rings) . ')';
                }
                return "MULTIPOLYGON(" . implode(', ', $polygons) . ")";

            default:
                throw new \InvalidArgumentException("Unsupported geometry type: {$type}");
        }
    }
}