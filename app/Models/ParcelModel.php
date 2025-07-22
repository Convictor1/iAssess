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
        'td_no',
        'owner_id',
        'province_code',
        'municipality_code',
        'barangay_code',
        'section_code',
        'parcel_number',
        'lot_number',
        'block_number',
        'survey_number',
        'title_number',
        'geometry',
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
        'boundaries_north',
        'boundaries_south',
        'boundaries_east',
        'boundaries_west',
        'year_constructed',
        'building_area_sqm',
        'no_of_floors',
        'property_images',
        'documents',
        'remarks',
        'status',
        'mapped_by',
        'verified_by',
        'verified_at'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'pin' => 'required|max_length[50]|is_unique[parcels.pin,id,{id}]',
        'td_no' => 'permit_empty|max_length[50]|is_unique[parcels.td_no,id,{id}]',
        'owner_id' => 'required|integer|is_not_unique[property_owners.id]',
        'province_code' => 'required|max_length[10]',
        'municipality_code' => 'required|max_length[10]',
        'barangay_code' => 'required|max_length[10]',
        'section_code' => 'required|max_length[10]',
        'parcel_number' => 'required|max_length[10]',
        'geometry' => 'required',
        'area_sqm' => 'required|decimal|greater_than[0]',
        'land_use' => 'required|max_length[50]',
        'property_type' => 'required|in_list[residential,commercial,industrial,agricultural,institutional,recreational,other]',
        'market_value' => 'required|decimal|greater_than_equal_to[0]',
        'assessed_value' => 'required|decimal|greater_than_equal_to[0]',
        'assessment_level' => 'required|decimal|greater_than[0]|less_than_equal_to[100]',
        'payment_status' => 'permit_empty|in_list[paid,unpaid,partial,delinquent]',
        'status' => 'permit_empty|in_list[active,inactive,disputed,consolidated,subdivided]'
    ];

    protected $validationMessages = [
        'pin' => [
            'required' => 'Property Index Number (PIN) is required',
            'is_unique' => 'PIN already exists in the system'
        ],
        'td_no' => [
            'is_unique' => 'Tax Declaration Number already exists'
        ],
        'owner_id' => [
            'required' => 'Property owner is required',
            'is_not_unique' => 'Invalid property owner selected'
        ],
        'geometry' => [
            'required' => 'Property boundary coordinates are required'
        ],
        'area_sqm' => [
            'required' => 'Property area is required',
            'greater_than' => 'Property area must be greater than 0'
        ]
    ];

    // Relationship methods
    public function getWithOwner($id = null)
    {
        $builder = $this->db->table($this->table . ' p')
            ->select('p.*, po.name as owner_name, po.address as owner_address, po.contact_number, po.email, po.owner_type')
            ->join('property_owners po', 'p.owner_id = po.id', 'left');

        if ($id !== null) {
            return $builder->where('p.id', $id)->get()->getRowArray();
        }

        return $builder->get()->getResultArray();
    }

    public function getWithPaymentHistory($id)
    {
        return $this->db->table($this->table . ' p')
            ->select('p.*, po.name as owner_name, tp.tax_year, tp.payment_status as yearly_status, tp.payment_date, tp.total_amount, tp.paid_amount')
            ->join('property_owners po', 'p.owner_id = po.id', 'left')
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

        $images = $this->db->table('property_images')
            ->where('parcel_id', $id)
            ->where('status', 'active')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        $parcel['images'] = $images;
        return $parcel;
    }

    // Search methods
    public function searchParcels($searchTerm, $filters = [])
    {
        $builder = $this->db->table($this->table . ' p')
            ->select('p.*, po.name as owner_name, ad.name as barangay_name')
            ->join('property_owners po', 'p.owner_id = po.id', 'left')
            ->join('administrative_divisions ad', 'p.barangay_code = SUBSTRING(ad.code, -3) AND ad.type = "barangay"', 'left');

        // Text search
        if (!empty($searchTerm)) {
            $builder->groupStart()
                ->like('p.pin', $searchTerm)
                ->orLike('p.td_no', $searchTerm)
                ->orLike('po.name', $searchTerm)
                ->orLike('p.street_address', $searchTerm)
                ->orLike('p.lot_number', $searchTerm)
                ->orLike('p.block_number', $searchTerm)
                ->groupEnd();
        }

        // Apply filters
        if (!empty($filters['barangay_code'])) {
            $builder->where('p.barangay_code', $filters['barangay_code']);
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
            SELECT p.*, po.name as owner_name, ST_AsGeoJSON(p.geometry) as geojson
            FROM {$this->table} p
            LEFT JOIN property_owners po ON p.owner_id = po.id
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
            SELECT p2.*, po.name as owner_name,
                   ST_Distance(p1.geometry, p2.geometry) as distance_m
            FROM {$this->table} p1, {$this->table} p2
            LEFT JOIN property_owners po ON p2.owner_id = po.id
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
        if (!empty($filters['barangay_code'])) {
            $builder->where('p.barangay_code', $filters['barangay_code']);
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
                p.barangay_code,
                ad.name as barangay_name,
                COUNT(*) as total_parcels,
                SUM(p.area_sqm) as total_area_sqm,
                SUM(p.assessed_value) as total_assessed_value,
                SUM(CASE WHEN p.payment_status = 'paid' THEN 1 ELSE 0 END) as paid_parcels,
                SUM(CASE WHEN p.payment_status = 'delinquent' THEN 1 ELSE 0 END) as delinquent_parcels,
                ROUND((SUM(CASE WHEN p.payment_status = 'paid' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as payment_rate
            FROM {$this->table} p
            LEFT JOIN administrative_divisions ad ON p.barangay_code = SUBSTRING(ad.code, -3) AND ad.type = 'barangay'
            WHERE p.status = 'active'
            GROUP BY p.barangay_code, ad.name
            ORDER BY ad.name
        ")->getResultArray();
    }

    public function getCollectionReport($year = null)
    {
        $year = $year ?: date('Y');

        return $this->db->query("
            SELECT 
                p.barangay_code,
                ad.name as barangay_name,
                COUNT(DISTINCT p.id) as total_parcels,
                SUM(tp.total_amount) as total_due,
                SUM(tp.paid_amount) as total_collected,
                SUM(tp.balance) as total_balance,
                ROUND((SUM(tp.paid_amount) / SUM(tp.total_amount)) * 100, 2) as collection_rate
            FROM {$this->table} p
            LEFT JOIN administrative_divisions ad ON p.barangay_code = SUBSTRING(ad.code, -3) AND ad.type = 'barangay'
            LEFT JOIN tax_payments tp ON p.id = tp.parcel_id AND tp.tax_year = ?
            WHERE p.status = 'active'
            GROUP BY p.barangay_code, ad.name
            ORDER BY collection_rate DESC
        ", [$year])->getResultArray();
    }

    // PIN generation method
    public function generatePIN($provinceCode, $municipalityCode, $barangayCode, $sectionCode)
    {
        // Get the next parcel number for this section
        $lastParcel = $this->db->table($this->table)
            ->select('parcel_number')
            ->where('province_code', $provinceCode)
            ->where('municipality_code', $municipalityCode)
            ->where('barangay_code', $barangayCode)
            ->where('section_code', $sectionCode)
            ->orderBy('parcel_number', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        $nextNumber = $lastParcel ? intval($lastParcel['parcel_number']) + 1 : 1;
        $parcelNumber = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return "{$provinceCode}-{$municipalityCode}-{$barangayCode}-{$sectionCode}-{$parcelNumber}";
    }

    // GeoJSON export
    public function exportGeoJSON($filters = [])
    {
        $builder = $this->db->table($this->table . ' p')
            ->select('p.*, po.name as owner_name, ST_AsGeoJSON(p.geometry) as geojson')
            ->join('property_owners po', 'p.owner_id = po.id', 'left')
            ->where('p.status', 'active');

        // Apply filters
        if (!empty($filters['barangay_code'])) {
            $builder->where('p.barangay_code', $filters['barangay_code']);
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