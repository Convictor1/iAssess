<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ParcelModel;
use App\Models\PropertyOwnerModel;
use App\Models\AdministrativeDivisionModel;

class TaxMapping extends BaseController
{
    protected $session;
    protected $parcelModel;
    protected $ownerModel;
    protected $adminDivisionModel;
    protected $propertyModel; // Keep for backward compatibility

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->parcelModel = new ParcelModel();
        $this->ownerModel = new PropertyOwnerModel();
        $this->adminDivisionModel = new AdministrativeDivisionModel();
        $this->propertyModel = new \App\Models\PropertyModel(); // Keep for backward compatibility
    }

    /**
     * Display the tax mapping interface
     */
    public function index()
    {
        // Check if user is authenticated
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        // Load the tax mapping view
        $data = [
            'title' => 'Tax Mapping - iAssess',
            'page' => 'tax-mapping'
        ];

        return view('public/tax-mapping', $data);
    }

    /**
     * Get all parcels with their boundaries for mapping
     */
    public function getProperties()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        try {
            $filters = $this->request->getGet();
            $bounds = $this->request->getGet('bounds');

            if ($bounds) {
                // Get parcels within map bounds for performance
                $boundsArray = json_decode($bounds, true);
                $parcels = $this->parcelModel->getByBounds($boundsArray);
            } else {
                // Get all parcels with owner information
                $parcels = $this->parcelModel->getWithOwner();
            }

            // Transform parcels for mapping display
            $mappingData = [];
            foreach ($parcels as $parcel) {
                $mappingData[] = [
                    'id' => $parcel['id'],
                    'pin' => $parcel['pin'],
                    'td_no' => $parcel['td_no'],
                    'owner_name' => $parcel['owner_name'] ?? 'Unknown',
                    'owner_type' => $parcel['owner_type'] ?? 'individual',
                    'property_type' => $parcel['property_type'],
                    'land_use' => $parcel['land_use'],
                    'area_sqm' => $parcel['area_sqm'],
                    'assessed_value' => $parcel['assessed_value'],
                    'market_value' => $parcel['market_value'],
                    'payment_status' => $parcel['payment_status'],
                    'years_unpaid' => $parcel['years_unpaid'],
                    'delinquent_amount' => $parcel['delinquent_amount'],
                    'barangay_code' => $parcel['barangay_code'],
                    'street_address' => $parcel['street_address'],
                    'geometry' => isset($parcel['geojson']) ? json_decode($parcel['geojson'], true) : null,
                    'status' => $parcel['status'],
                    'created_at' => $parcel['created_at'],
                    'updated_at' => $parcel['updated_at']
                ];
            }

            return $this->response->setJSON([
                'success' => true,
                'parcels' => $mappingData,
                'total' => count($mappingData)
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in TaxMapping::getProperties: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load parcels: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get Iriga City districts with their boundaries
     */
    public function getDistricts()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $districts = [
            'district_01' => [
                'id' => 'district_01',
                'name' => 'District 01 (Maharlika Highway Unit)',
                'code' => '01',
                'area' => '2,088.2042 HAS',
                'barangays' => ['026', '021', '019', '004', '017', '022', '018', '014'],
                'color' => '#e74c3c',
                'description' => 'Maharlika Highway Unit covering the northern section',
                'coordinates' => $this->getDistrictCoordinates('01')
            ],
            'district_02' => [
                'id' => 'district_02',
                'name' => 'District 02 (Buhi Road Unit)',
                'code' => '02',
                'area' => '3,291.7761 HAS',
                'barangays' => ['020', '035', '031', '013', '003', '007', '005'],
                'color' => '#3498db',
                'description' => 'Buhi Road Unit covering the central section',
                'coordinates' => $this->getDistrictCoordinates('02')
            ],
            'district_03' => [
                'id' => 'district_03',
                'name' => 'District 03 (River Unit)',
                'code' => '03',
                'area' => '2,999.1578 HAS',
                'barangays' => ['030', '012', '028', '008', '016', '006', '036'],
                'color' => '#2ecc71',
                'description' => 'River Unit covering the southern section',
                'coordinates' => $this->getDistrictCoordinates('03')
            ],
            'district_04' => [
                'id' => 'district_04',
                'name' => 'District 04 (Mountain Unit)',
                'code' => '04',
                'area' => '8,450.1859 HAS',
                'barangays' => ['010', '034', '015', '033', '023', '029', '027', '025', '002', '024', '011', '009', '001', '032'],
                'color' => '#9b59b6',
                'description' => 'Mountain Unit covering the largest area',
                'coordinates' => $this->getDistrictCoordinates('04')
            ]
        ];

        return $this->response->setJSON([
            'success' => true,
            'districts' => $districts
        ]);
    }

    /**
     * Get Iriga City barangays with their information
     */
    public function getBarangays()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $barangays = [
            '001' => ['name' => 'Antipolo', 'district' => '04'],
            '002' => ['name' => 'Cristo Rey', 'district' => '04'],
            '003' => ['name' => 'Del Rosario', 'district' => '02'],
            '004' => ['name' => 'Francia', 'district' => '01'],
            '005' => ['name' => 'La Anunciacion', 'district' => '02'],
            '006' => ['name' => 'La Medalla', 'district' => '03'],
            '007' => ['name' => 'La Purisima', 'district' => '02'],
            '008' => ['name' => 'La Trinidad', 'district' => '03'],
            '009' => ['name' => 'Niño Jesus', 'district' => '04'],
            '010' => ['name' => 'Perpetual Help', 'district' => '04'],
            '011' => ['name' => 'Sagrada', 'district' => '04'],
            '012' => ['name' => 'Salvacion', 'district' => '03'],
            '013' => ['name' => 'Santiago', 'district' => '02'],
            '014' => ['name' => 'San Agustin', 'district' => '01'],
            '015' => ['name' => 'San Andres', 'district' => '04'],
            '016' => ['name' => 'San Antonio', 'district' => '03'],
            '017' => ['name' => 'San Francisco', 'district' => '01'],
            '018' => ['name' => 'San Isidro', 'district' => '01'],
            '019' => ['name' => 'San Jose', 'district' => '01'],
            '020' => ['name' => 'San Juan', 'district' => '02'],
            '021' => ['name' => 'San Miguel', 'district' => '01'],
            '022' => ['name' => 'San Nicolas', 'district' => '01'],
            '023' => ['name' => 'San Pedro', 'district' => '04'],
            '024' => ['name' => 'San Ramon', 'district' => '04'],
            '025' => ['name' => 'San Rafael', 'district' => '04'],
            '026' => ['name' => 'San Roque', 'district' => '01'],
            '027' => ['name' => 'San Vicente Norte', 'district' => '04'],
            '028' => ['name' => 'San Vicente Sur', 'district' => '03'],
            '029' => ['name' => 'Sta. Cruz Norte', 'district' => '04'],
            '030' => ['name' => 'Sta. Cruz Sur', 'district' => '03'],
            '031' => ['name' => 'Sta. Elena', 'district' => '02'],
            '032' => ['name' => 'Sta. Isabel', 'district' => '04'],
            '033' => ['name' => 'Sta. Maria', 'district' => '04'],
            '034' => ['name' => 'Sta. Teresita', 'district' => '04'],
            '035' => ['name' => 'Sto. Domingo', 'district' => '02'],
            '036' => ['name' => 'Sto. Niño', 'district' => '03']
        ];

        // Add coordinates for each barangay
        foreach ($barangays as $code => &$barangay) {
            $barangay['code'] = $code;
            $barangay['coordinates'] = $this->getBarangayCoordinates($code);
        }

        return $this->response->setJSON([
            'success' => true,
            'barangays' => $barangays
        ]);
    }

    /**
     * Get boundaries for a specific type (district, barangay, property)
     */
    public function getBoundaries($type)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $boundaries = [];

        switch ($type) {
            case 'districts':
                $boundaries = $this->getDistricts()['districts'] ?? [];
                break;
            case 'barangays':
                $boundaries = $this->getBarangays()['barangays'] ?? [];
                break;
            case 'properties':
                $response = $this->getProperties();
                $data = json_decode($response->getBody(), true);
                $boundaries = $data['properties'] ?? [];
                break;
            default:
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid boundary type'
                ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'type' => $type,
            'boundaries' => $boundaries
        ]);
    }

    /**
     * Create a new property with boundary coordinates
     */
    public function createProperty()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $data = $this->request->getJSON(true);

        // Validate required fields
        $required = ['tax_declaration_no', 'owner_name', 'property_type', 'coordinates'];
        foreach ($required as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => "Field '$field' is required"
                ]);
            }
        }

        try {
            // Process coordinates
            $coordinates = $this->processCoordinates($data['coordinates']);

            // Prepare data for insertion
            $propertyData = [
                'user_id' => $this->session->get('user_id'),
                'tax_declaration_no' => $data['tax_declaration_no'],
                'owner_name' => $data['owner_name'],
                'property_type' => $data['property_type'],
                'lot_area' => $data['area'] ?? 0,
                'market_value' => $data['assessed_value'] ?? 0,
                'barangay' => $data['barangay'] ?? '',
                'street' => $data['street'] ?? '',
                'coordinates' => $coordinates,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $propertyId = $this->propertyModel->insert($propertyData);

            if ($propertyId) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Property created successfully',
                    'property_id' => $propertyId
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create property',
                    'errors' => $this->propertyModel->errors()
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error in TaxMapping::createProperty: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error creating property: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Register a new boundary (district, barangay, etc.)
     */
    public function registerBoundary()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $data = $this->request->getJSON(true);

        // Validate required fields
        $required = ['type', 'name', 'coordinates'];
        foreach ($required as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => "Field '$field' is required"
                ]);
            }
        }

        try {
            // For now, we'll store boundaries in a separate table
            // In a real implementation, you would create a boundaries table

            $boundaryData = [
                'type' => $data['type'],
                'name' => $data['name'],
                'code' => $data['code'] ?? null,
                'description' => $data['description'] ?? '',
                'coordinates' => $this->processCoordinates($data['coordinates']),
                'created_by' => $this->session->get('user_id'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // For demo purposes, we'll return success
            // In production, save to database

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Boundary registered successfully',
                'boundary_id' => rand(1000, 9999) // Mock ID
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in TaxMapping::registerBoundary: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error registering boundary: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Update an existing property
     */
    public function updateProperty($propertyId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $data = $this->request->getJSON(true);

        try {
            // Check if property exists
            $property = $this->propertyModel->find($propertyId);
            if (!$property) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found'
                ]);
            }

            // Process coordinates if provided
            if (isset($data['coordinates'])) {
                $data['coordinates'] = $this->processCoordinates($data['coordinates']);
            }

            $data['updated_at'] = date('Y-m-d H:i:s');

            $result = $this->propertyModel->update($propertyId, $data);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Property updated successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update property',
                    'errors' => $this->propertyModel->errors()
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error in TaxMapping::updateProperty: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error updating property: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Delete a property
     */
    public function deleteProperty($propertyId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        try {
            $result = $this->propertyModel->delete($propertyId);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Property deleted successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete property'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error in TaxMapping::deleteProperty: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error deleting property: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Search properties, barangays, and districts
     */
    public function search()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $query = $this->request->getGet('query');
        if (!$query || strlen($query) < 2) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Query must be at least 2 characters'
            ]);
        }

        try {
            $results = [];

            // Search properties
            $properties = $this->propertyModel
                ->like('tax_declaration_no', $query)
                ->orLike('owner_name', $query)
                ->orLike('street', $query)
                ->orLike('barangay', $query)
                ->findAll();

            foreach ($properties as $property) {
                $results[] = [
                    'type' => 'property',
                    'id' => $property['id'],
                    'title' => $property['tax_declaration_no'],
                    'subtitle' => $property['owner_name'],
                    'description' => $property['street'] . ', ' . $property['barangay'],
                    'coordinates' => $this->parseCoordinates($property['coordinates'] ?? null)
                ];
            }

            // Search barangays
            $barangays = $this->getIrigaBarangays();
            foreach ($barangays as $code => $barangay) {
                if (stripos($barangay['name'], $query) !== false || stripos($code, $query) !== false) {
                    $results[] = [
                        'type' => 'barangay',
                        'id' => $code,
                        'title' => 'Barangay ' . $barangay['name'],
                        'subtitle' => 'Code: ' . $code,
                        'description' => 'District ' . $barangay['district'],
                        'coordinates' => $this->getBarangayCoordinates($code)
                    ];
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'results' => $results,
                'total' => count($results)
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in TaxMapping::search: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Search error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Export mapping data
     */
    public function exportData()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $format = $this->request->getPost('format') ?? 'geojson';

        try {
            switch ($format) {
                case 'geojson':
                    return $this->exportGeoJSON();
                case 'kml':
                    return $this->exportKML();
                case 'csv':
                    return $this->exportCSV();
                default:
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Unsupported export format'
                    ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error in TaxMapping::exportData: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Export error: ' . $e->getMessage()
            ]);
        }
    }

    // Helper Methods

    /**
     * Parse coordinates from database format
     */
    private function parseCoordinates($coordinates)
    {
        if (!$coordinates) {
            return null;
        }

        try {
            return json_decode($coordinates, true);
        } catch (\Exception $e) {
            log_message('error', 'Error parsing coordinates: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Process coordinates for database storage
     */
    private function processCoordinates($coordinates)
    {
        if (is_string($coordinates)) {
            return $coordinates;
        }

        return json_encode($coordinates);
    }

    /**
     * Get district coordinates (for demo purposes)
     */
    private function getDistrictCoordinates($districtCode)
    {
        // In a real implementation, these would come from a GeoJSON file or database
        $baseCoords = [13.4234, 123.4567]; // Iriga City center

        $offsets = [
            '01' => [0.02, 0.02],   // North
            '02' => [0.00, 0.01],   // Center
            '03' => [-0.02, 0.00],  // South
            '04' => [0.01, -0.02]   // West/Mountain
        ];

        $offset = $offsets[$districtCode] ?? [0, 0];
        $center = [$baseCoords[0] + $offset[0], $baseCoords[1] + $offset[1]];

        return [
            [$center[0] - 0.015, $center[1] - 0.015],
            [$center[0] + 0.015, $center[1] - 0.015],
            [$center[0] + 0.015, $center[1] + 0.015],
            [$center[0] - 0.015, $center[1] + 0.015]
        ];
    }

    /**
     * Get barangay coordinates (for demo purposes)
     */
    private function getBarangayCoordinates($barangayCode)
    {
        // Generate sample coordinates for barangays
        $baseOffset = intval($barangayCode) * 0.003;
        $center = [
            13.4234 + ($baseOffset % 10) * 0.005,
            123.4567 + floor($baseOffset / 10) * 0.005
        ];

        return [
            [$center[0] - 0.002, $center[1] - 0.002],
            [$center[0] + 0.002, $center[1] - 0.002],
            [$center[0] + 0.002, $center[1] + 0.002],
            [$center[0] - 0.002, $center[1] + 0.002]
        ];
    }

    /**
     * Get Iriga barangays data
     */
    private function getIrigaBarangays()
    {
        return [
            '001' => ['name' => 'Antipolo', 'district' => '04'],
            '002' => ['name' => 'Cristo Rey', 'district' => '04'],
            '003' => ['name' => 'Del Rosario', 'district' => '02'],
            '004' => ['name' => 'Francia', 'district' => '01'],
            '005' => ['name' => 'La Anunciacion', 'district' => '02'],
            '006' => ['name' => 'La Medalla', 'district' => '03'],
            '007' => ['name' => 'La Purisima', 'district' => '02'],
            '008' => ['name' => 'La Trinidad', 'district' => '03'],
            '009' => ['name' => 'Niño Jesus', 'district' => '04'],
            '010' => ['name' => 'Perpetual Help', 'district' => '04'],
            '011' => ['name' => 'Sagrada', 'district' => '04'],
            '012' => ['name' => 'Salvacion', 'district' => '03'],
            '013' => ['name' => 'Santiago', 'district' => '02'],
            '014' => ['name' => 'San Agustin', 'district' => '01'],
            '015' => ['name' => 'San Andres', 'district' => '04'],
            '016' => ['name' => 'San Antonio', 'district' => '03'],
            '017' => ['name' => 'San Francisco', 'district' => '01'],
            '018' => ['name' => 'San Isidro', 'district' => '01'],
            '019' => ['name' => 'San Jose', 'district' => '01'],
            '020' => ['name' => 'San Juan', 'district' => '02'],
            '021' => ['name' => 'San Miguel', 'district' => '01'],
            '022' => ['name' => 'San Nicolas', 'district' => '01'],
            '023' => ['name' => 'San Pedro', 'district' => '04'],
            '024' => ['name' => 'San Ramon', 'district' => '04'],
            '025' => ['name' => 'San Rafael', 'district' => '04'],
            '026' => ['name' => 'San Roque', 'district' => '01'],
            '027' => ['name' => 'San Vicente Norte', 'district' => '04'],
            '028' => ['name' => 'San Vicente Sur', 'district' => '03'],
            '029' => ['name' => 'Sta. Cruz Norte', 'district' => '04'],
            '030' => ['name' => 'Sta. Cruz Sur', 'district' => '03'],
            '031' => ['name' => 'Sta. Elena', 'district' => '02'],
            '032' => ['name' => 'Sta. Isabel', 'district' => '04'],
            '033' => ['name' => 'Sta. Maria', 'district' => '04'],
            '034' => ['name' => 'Sta. Teresita', 'district' => '04'],
            '035' => ['name' => 'Sto. Domingo', 'district' => '02'],
            '036' => ['name' => 'Sto. Niño', 'district' => '03']
        ];
    }

    /**
     * Export data as GeoJSON
     */
    private function exportGeoJSON()
    {
        $properties = $this->propertyModel->findAll();
        $features = [];

        foreach ($properties as $property) {
            $coordinates = $this->parseCoordinates($property['coordinates'] ?? null);
            if ($coordinates) {
                $features[] = [
                    'type' => 'Feature',
                    'geometry' => [
                        'type' => 'Polygon',
                        'coordinates' => [$coordinates]
                    ],
                    'properties' => [
                        'id' => $property['id'],
                        'tax_declaration_no' => $property['tax_declaration_no'],
                        'owner_name' => $property['owner_name'],
                        'property_type' => $property['property_type'],
                        'area' => $property['lot_area'],
                        'market_value' => $property['market_value'],
                        'barangay' => $property['barangay']
                    ]
                ];
            }
        }

        $geojson = [
            'type' => 'FeatureCollection',
            'features' => $features
        ];

        return $this->response->setJSON([
            'success' => true,
            'download_url' => 'data:application/json;charset=utf-8,' . urlencode(json_encode($geojson)),
            'filename' => 'iriga-properties-' . date('Y-m-d') . '.geojson'
        ]);
    }

    /**
     * Export data as KML
     */
    private function exportKML()
    {
        // Implement KML export if needed
        return $this->response->setJSON([
            'success' => false,
            'message' => 'KML export not yet implemented'
        ]);
    }

    /**
     * Export data as CSV
     */
    private function exportCSV()
    {
        $properties = $this->propertyModel->findAll();

        $csv = "Tax Declaration No,Owner Name,Property Type,Area,Market Value,Barangay,Street\n";

        foreach ($properties as $property) {
            $csv .= implode(',', [
                $property['tax_declaration_no'],
                $property['owner_name'],
                $property['property_type'],
                $property['lot_area'],
                $property['market_value'],
                $property['barangay'],
                $property['street']
            ]) . "\n";
        }

        return $this->response->setJSON([
            'success' => true,
            'download_url' => 'data:text/csv;charset=utf-8,' . urlencode($csv),
            'filename' => 'iriga-properties-' . date('Y-m-d') . '.csv'
        ]);
    }
}
