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
        if (!$this->session->get('logged_in')) {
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
                $decoded = json_decode($bounds, true);
                // Normalize bounds structure to keys expected by ParcelModel::getByBounds
                $boundsArray = [
                    'sw_lat' => $decoded['sw']['lat'] ?? null,
                    'sw_lng' => $decoded['sw']['lng'] ?? null,
                    'ne_lat' => $decoded['ne']['lat'] ?? null,
                    'ne_lng' => $decoded['ne']['lng'] ?? null,
                ];
                $parcels = $this->parcelModel->getByBounds($boundsArray);
            } else {
                // Get all parcels with owner information
                $parcels = $this->parcelModel->getWithOwner();
            }

            // Transform parcels for mapping display
            $mappingData = [];
            log_message('debug', 'Found ' . count($parcels) . ' parcels');
            foreach ($parcels as $parcel) {
                log_message('debug', 'Parcel ID: ' . $parcel['id'] . ', property_id: ' . ($parcel['property_id'] ?? 'null'));
                // Parse geometry data properly
                $geometry = null;
                if (isset($parcel['geojson']) && !empty($parcel['geojson'])) {
                    $geometry = $this->parseGeometryData($parcel['geojson']);
                }

                $mappingData[] = [
                    'id' => $parcel['id'],
                    'pin' => $parcel['pin'],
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
                    'barangay' => $parcel['barangay'] ?? '',
                    'street_address' => $parcel['street_address'] ?? '',
                    'geometry' => $geometry,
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
                // getDistricts() returns a Response; decode its JSON body
                $resp = $this->getDistricts();
                $data = json_decode($resp->getBody(), true);
                $boundaries = $data['districts'] ?? [];
                break;
            case 'barangays':
                // getBarangays() returns a Response; decode its JSON body
                $resp = $this->getBarangays();
                $data = json_decode($resp->getBody(), true);
                $boundaries = $data['barangays'] ?? [];
                break;
            case 'properties':
                $response = $this->getProperties();
                $data = json_decode($response->getBody(), true);
                // getProperties returns 'parcels'
                $boundaries = $data['parcels'] ?? [];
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
     * Search parcels with comprehensive filters
     */
    public function search()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        try {
            // Get search query (optional if only filters are used)
            $query = trim((string) $this->request->getGet('query') ?? '');
            
            // Get filter parameters
            $filters = [
                'barangay' => $this->request->getGet('barangay') ?? null,
                'property_type' => $this->request->getGet('property_type') ?? null,
                'payment_status' => $this->request->getGet('payment_status') ?? null,
                'land_use' => $this->request->getGet('land_use') ?? null,
                'min_area' => $this->request->getGet('min_area') ? (float) $this->request->getGet('min_area') : null,
                'max_area' => $this->request->getGet('max_area') ? (float) $this->request->getGet('max_area') : null,
                'min_value' => $this->request->getGet('min_value') ? (float) $this->request->getGet('min_value') : null,
                'max_value' => $this->request->getGet('max_value') ? (float) $this->request->getGet('max_value') : null,
            ];

            // Remove empty filters
            $filters = array_filter($filters, function($value) {
                return $value !== null && $value !== '';
            });

            // Validate: must have at least query or one filter
            if (empty($query) && empty($filters)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Please provide a search query or at least one filter'
                ]);
            }

            // Validate query length if provided
            if (!empty($query) && strlen($query) < 2) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Search query must be at least 2 characters'
                ]);
            }

            // Search parcels using ParcelModel
            $parcels = $this->parcelModel->searchParcels($query, $filters);

            // Transform parcels for response with geometry data
            $results = [];
            foreach ($parcels as $parcel) {
                // Get geometry data
                $geometry = null;
                if (isset($parcel['geojson']) && !empty($parcel['geojson'])) {
                    $geometry = $this->parseGeometryData($parcel['geojson']);
                } elseif (isset($parcel['geometry'])) {
                    // If geometry is stored as WKT, we might need to convert it
                    $geometry = $this->parseGeometryData($parcel['geometry']);
                }

                $results[] = [
                    'type' => 'parcel',
                    'id' => $parcel['id'],
                    'pin' => $parcel['pin'] ?? '',
                    'owner_name' => $parcel['owner_name'] ?? 'Unknown',
                    'barangay' => $parcel['barangay'] ?? '',
                    'street_address' => $parcel['street_address'] ?? '',
                    'property_type' => $parcel['property_type'] ?? '',
                    'land_use' => $parcel['land_use'] ?? '',
                    'area_sqm' => $parcel['area_sqm'] ?? 0,
                    'assessed_value' => $parcel['assessed_value'] ?? 0,
                    'market_value' => $parcel['market_value'] ?? 0,
                    'payment_status' => $parcel['payment_status'] ?? '',
                    'lot_number' => $parcel['lot_number'] ?? '',
                    'block_number' => $parcel['block_number'] ?? '',
                    'status' => $parcel['status'] ?? 'active',
                    'geometry' => $geometry,
                    // For display in search results
                    'title' => $parcel['pin'] ?? 'PIN: ' . ($parcel['id'] ?? ''),
                    'subtitle' => $parcel['owner_name'] ?? 'Unknown Owner',
                    'description' => ($parcel['street_address'] ?? '') . 
                                   ($parcel['street_address'] && $parcel['barangay'] ? ', ' : '') . 
                                   ($parcel['barangay'] ?? ''),
                ];
            }

            // Also search barangays if query is provided
            if (!empty($query)) {
                $barangays = $this->getIrigaBarangays();
                foreach ($barangays as $code => $barangay) {
                    if (stripos($barangay['name'], $query) !== false || stripos($code, $query) !== false) {
                        $results[] = [
                            'type' => 'barangay',
                            'id' => $code,
                            'pin' => '',
                            'owner_name' => '',
                            'barangay' => $barangay['name'],
                            'title' => 'Barangay ' . $barangay['name'],
                            'subtitle' => 'Code: ' . $code,
                            'description' => 'District ' . $barangay['district'],
                            'coordinates' => $this->getBarangayCoordinates($code),
                            'geometry' => null // Barangay coordinates are in different format
                        ];
                    }
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'results' => $results,
                'total' => count($results),
                'parcels_count' => count(array_filter($results, fn($r) => $r['type'] === 'parcel'))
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
     * Get barangay coordinates (enhanced with proper boundaries within actual city polygon)
     */
    private function getBarangayCoordinates($barangayCode)
    {
        // Iriga City actual polygon coordinates (from provided data)
        $cityPolygon = [
            [13.534496, 123.410597],
            [13.536057, 123.421446],
            [13.535693, 123.422175],
            [13.523073, 123.42698],
            [13.531677, 123.446023],
            [13.53202, 123.446445],
            [13.5263, 123.451028],
            [13.522325, 123.455756],
            [13.517631, 123.459817],
            [13.518514, 123.46595],
            [13.520911, 123.474238],
            [13.522766, 123.475929],
            [13.510851, 123.489654],
            [13.502361, 123.485443],
            [13.497604, 123.47634],
            [13.496877, 123.475982],
            [13.49458, 123.47568],
            [13.491624, 123.475995],
            [13.484452, 123.474459],
            [13.483351, 123.473828],
            [13.479469, 123.472782],
            [13.479065, 123.472239],
            [13.45143, 123.466666],
            [13.449724, 123.467719],
            [13.443327, 123.466863],
            [13.443041, 123.46688],
            [13.442609, 123.46698],
            [13.440879, 123.467111],
            [13.438591, 123.466873],
            [13.431906, 123.467135],
            [13.429437, 123.466938],
            [13.423686, 123.468287],
            [13.421288, 123.468166],
            [13.41706, 123.467054],
            [13.415675, 123.46528],
            [13.410853, 123.461271],
            [13.403963, 123.459832],
            [13.400782, 123.459804],
            [13.399057, 123.461236],
            [13.394034, 123.463372],
            [13.382305, 123.463591],
            [13.385978, 123.451711],
            [13.38577, 123.449246],
            [13.38312, 123.447148],
            [13.376563, 123.446405],
            [13.374299, 123.446983],
            [13.368315, 123.453313],
            [13.357903, 123.441775],
            [13.359105, 123.434746],
            [13.359526, 123.434357],
            [13.359978, 123.433666],
            [13.355303, 123.415009],
            [13.354835, 123.414596],
            [13.350079, 123.414594],
            [13.343268, 123.409159],
            [13.339812, 123.405034],
            [13.350922, 123.396315],
            [13.354034, 123.396381],
            [13.35602, 123.394211],
            [13.362371, 123.390802],
            [13.375892, 123.399541],
            [13.376102, 123.399869],
            [13.378577, 123.401451],
            [13.385274, 123.401017],
            [13.38666, 123.400489],
            [13.393105, 123.40171],
            [13.405589, 123.398261],
            [13.406079, 123.398278],
            [13.410824, 123.39661],
            [13.414884, 123.397349],
            [13.414989, 123.397399],
            [13.418124, 123.397362],
            [13.428711, 123.395487],
            [13.430349, 123.393087],
            [13.442932, 123.390195],
            [13.445063, 123.392521],
            [13.447425, 123.394013],
            [13.450005, 123.394666],
            [13.455012, 123.398776],
            [13.458128, 123.400471],
            [13.459669, 123.404019],
            [13.462093, 123.405251],
            [13.464534, 123.40772],
            [13.477606, 123.409826],
            [13.485292, 123.415329],
            [13.485368, 123.415322],
            [13.490162, 123.417716],
            [13.501361, 123.420975],
            [13.50165, 123.420971],
            [13.50364, 123.42021],
            [13.508755, 123.419714],
            [13.511048, 123.42009],
            [13.512337, 123.418621],
            [13.522032, 123.409538],
            [13.528558, 123.407904],
            [13.534496, 123.410597]
        ];

        // Calculate city bounding box from actual polygon
        $lats = array_column($cityPolygon, 0);
        $lngs = array_column($cityPolygon, 1);
        $cityBounds = [
            'north' => max($lats),
            'south' => min($lats),
            'east' => max($lngs),
            'west' => min($lngs)
        ];

        // Calculate city dimensions
        $latRange = $cityBounds['north'] - $cityBounds['south'];
        $lngRange = $cityBounds['east'] - $cityBounds['west'];

        // Distribute barangays in a 6x6 grid within the city bounds
        $barangayNum = intval($barangayCode);
        $gridSize = 6; // 6x6 grid for 36 barangays

        $row = floor(($barangayNum - 1) / $gridSize);
        $col = ($barangayNum - 1) % $gridSize;

        // Calculate box size for each barangay
        $boxHeight = $latRange / $gridSize;
        $boxWidth = $lngRange / $gridSize;

        // Add some variation to make boundaries look more natural
        $randomOffsetLat = (sin($barangayNum * 2.5) * 0.003);
        $randomOffsetLng = (cos($barangayNum * 1.8) * 0.003);

        // Calculate barangay bounds with padding
        $padding = 0.0005; // Small gap between barangays
        $south = $cityBounds['south'] + ($row * $boxHeight) + $randomOffsetLat + $padding;
        $north = $cityBounds['south'] + (($row + 1) * $boxHeight) + $randomOffsetLat - $padding;
        $west = $cityBounds['west'] + ($col * $boxWidth) + $randomOffsetLng + $padding;
        $east = $cityBounds['west'] + (($col + 1) * $boxWidth) + $randomOffsetLng - $padding;

        // Ensure coordinates stay within city bounds
        $south = max($south, $cityBounds['south']);
        $north = min($north, $cityBounds['north']);
        $west = max($west, $cityBounds['west']);
        $east = min($east, $cityBounds['east']);

        // Return as polygon coordinates [lat, lng] - rectangular boundaries
        return [
            [$south, $west],  // Southwest corner
            [$south, $east],  // Southeast corner
            [$north, $east],  // Northeast corner
            [$north, $west],  // Northwest corner
            [$south, $west]   // Close the polygon
        ];
    }

    /**
     * Get all barangay boundaries
     */
    public function getBarangayBoundaries()
    {
        try {
            $barangays = $this->getIrigaBarangays();
            // Build GeoJSON FeatureCollection (required by google.maps.Data.addGeoJson)
            $features = [];
            foreach ($barangays as $code => $data) {
                $rectLatLng = $this->getBarangayCoordinates($code); // [[lat,lng] ...]
                // Convert to [lng,lat] for GeoJSON
                $ring = array_map(function ($pair) {
                    return [(float) $pair[1], (float) $pair[0]];
                }, $rectLatLng);
                $features[] = [
                    'type' => 'Feature',
                    'properties' => [
                        'code' => $code,
                        'name' => $data['name'],
                        'district' => $data['district'],
                        'type' => 'barangay'
                    ],
                    'geometry' => [
                        'type' => 'Polygon',
                        'coordinates' => [$ring]
                    ]
                ];
            }

            $fc = ['type' => 'FeatureCollection', 'features' => $features];
            return $this->response->setJSON($fc);
        } catch (\Exception $e) {
            return $this->response->setJSON(['type' => 'FeatureCollection', 'features' => []]);
        }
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

    /**
     * GET /tax-mapping/owners?q=term
     * Returns users with role='owner' matching the query term
     */
    public function owners()
    {
        $term = trim((string) $this->request->getGet('q'));
        $includeProperties = $this->request->getGet('include_properties') === 'true';

        $db = \Config\Database::connect();

        // Enhanced query with property count
        $selectFields = "u.user_id, CONCAT(u.firstname, ' ', u.lastname) AS name, u.address_line1 AS address, u.phone, u.email";

        if ($includeProperties) {
            $selectFields .= ", COUNT(DISTINCT COALESCE(p.id, pr.id)) AS property_count";
        }

        $builder = $db->table('users u')
            ->select($selectFields)
            ->where('u.role', 'owner')
            ->orderBy('u.firstname', 'ASC')
            ->orderBy('u.lastname', 'ASC')
            ->limit(20);

        if ($includeProperties) {
            // Left join with both parcels and properties tables
            $builder->join('parcels p', 'p.user_id = u.user_id', 'left')
                ->join('properties pr', 'pr.user_id = u.user_id AND pr.status IN ("active", "pending", "under_review", "disputed")', 'left')
                ->groupBy('u.user_id');
        }

        if ($term !== '') {
            $builder->groupStart()
                ->like('u.firstname', $term)
                ->orLike('u.lastname', $term)
                ->orLike('u.email', $term)
                ->orLike('u.phone', $term)
                ->groupEnd();
        }

        $owners = $builder->get()->getResultArray();

        // Normalize the response
        $normalizedOwners = [];
        foreach ($owners as $owner) {
            $normalizedOwners[] = [
                'id' => $owner['user_id'],
                'user_id' => $owner['user_id'],
                'name' => $owner['name'],
                'address' => $owner['address'],
                'phone' => $owner['phone'],
                'email' => $owner['email'],
                'property_count' => $includeProperties ? (int) ($owner['property_count'] ?? 0) : null
            ];
        }

        return $this->response->setJSON([
            'success' => true,
            'owners' => $normalizedOwners
        ]);
    }

    /**
     * GET /tax-mapping/owners/{id}
     */
    public function ownerDetail($id)
    {
        $userId = (int) $id;
        if ($userId <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid user id']);
        }

        try {
            $db = \Config\Database::connect();
            $row = $db->table('users')
                ->select('user_id, firstname, lastname, email, username, phone, alt_phone, address_line1, address_line2, barangay, city, province, zip_code, role, department, position, status, profile_picture, created_at, updated_at')
                ->where('user_id', $userId)
                ->get()->getRowArray();
            if (!$row) {
                return $this->response->setJSON(['success' => false, 'message' => 'User not found']);
            }

            $row['full_name'] = trim(($row['firstname'] ?? '') . ' ' . ($row['lastname'] ?? ''));
            return $this->response->setJSON(['success' => true, 'owner' => $row]);
        } catch (\Throwable $e) {
            log_message('error', 'ownerDetail error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Server error']);
        }
    }

    /**
     * GET /tax-mapping/owner-properties?user_id=1
     * Returns properties from properties table for property selection dropdown
     */
    public function ownerProperties()
    {
        $userId = (int) ($this->request->getGet('user_id') ?? 0);
        if ($userId <= 0) {
            return $this->response->setJSON(['success' => false, 'properties' => [], 'message' => 'user_id required']);
        }

        try {
            $db = \Config\Database::connect();


            // Gather from properties table with assessment data from parcels table
            $props = $db->table('properties p')
                ->select('p.id AS property_id, 
                         COALESCE(par.pin, NULL) AS pin, 
                         p.tax_declaration_no, 
                         p.barangay AS barangay, 
                         p.street AS street_address, 
                         p.property_type, 
                         p.land_area AS area_sqm, 
                         p.status, 
                         p.updated_at,
                         COALESCE(par.market_value, 0) AS market_value,
                         COALESCE(par.assessed_value, 0) AS assessed_value,
                         COALESCE(par.tax_amount, 0) AS tax_amount')
                ->join('parcels par', 'par.property_id = p.id', 'left')
                ->where('p.user_id', $userId)
                ->whereIn('p.status', ['active', 'pending', 'under_review', 'disputed'])
                ->get()->getResultArray();

            // Normalize keys
            $normalized = [];

            foreach ($props as $r) {
                $normalized[] = [
                    'property_id' => (int) ($r['property_id'] ?? 0),
                    'pin' => $r['pin'] ?? null,
                    'barangay' => $r['barangay'] ?? null,
                    'street_address' => $r['street_address'] ?? null,
                    'land_use' => $r['property_type'] ?? null,
                    'property_type' => $r['property_type'] ?? null,
                    'area_sqm' => $r['area_sqm'] ?? null,
                    'status' => $r['status'] ?? null,
                    'updated_at' => $r['updated_at'] ?? null,
                    'source' => 'properties',
                    'market_value' => (float) ($r['market_value'] ?? 0),
                    'assessed_value' => (float) ($r['assessed_value'] ?? 0),
                    'tax_amount' => (float) ($r['tax_amount'] ?? 0),
                ];
            }


            // Sort by updated_at desc (nulls last)
            usort($normalized, function ($a, $b) {
                $ta = strtotime($a['updated_at'] ?? '');
                $tb = strtotime($b['updated_at'] ?? '');
                if ($ta === $tb)
                    return 0;
                if (!$ta)
                    return 1;
                if (!$tb)
                    return -1;
                return $tb <=> $ta;
            });

            return $this->response->setJSON([
                'success' => true,
                'properties' => $normalized,
                'count' => count($normalized),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'ownerProperties error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'properties' => []]);
        }
    }

    /**
     * Get Iriga City neighborhoods with coordinates
     */
    public function getIrigaNeighborhoods()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        // Iriga City neighborhoods and villages with coordinates from paintmaps.com
        $neighborhoods = [
            [
                'name' => 'Del Rosario',
                'lat' => 13.397000,
                'lng' => 123.453600,
                'type' => 'barangay',
                'district' => '02'
            ],
            [
                'name' => 'Francia',
                'lat' => 13.417300,
                'lng' => 123.399700,
                'type' => 'barangay',
                'district' => '01'
            ],
            [
                'name' => 'Iriga',
                'lat' => 13.431197,
                'lng' => 123.415946,
                'type' => 'city_center',
                'district' => '01'
            ],
            [
                'name' => 'Iriga City',
                'lat' => 13.432400,
                'lng' => 123.411500,
                'type' => 'city_hall',
                'district' => '01'
            ],
            [
                'name' => 'La Anunciacion',
                'lat' => 13.400300,
                'lng' => 123.437300,
                'type' => 'barangay',
                'district' => '02'
            ],
            [
                'name' => 'La Medalla',
                'lat' => 13.367800,
                'lng' => 123.436300,
                'type' => 'barangay',
                'district' => '03'
            ],
            [
                'name' => 'La Trinidad',
                'lat' => 13.391900,
                'lng' => 123.421900,
                'type' => 'barangay',
                'district' => '03'
            ],
            [
                'name' => 'Nino Jesus',
                'lat' => 13.492900,
                'lng' => 123.448000,
                'type' => 'barangay',
                'district' => '04'
            ],
            [
                'name' => 'Perpetual Help',
                'lat' => 13.464700,
                'lng' => 123.412700,
                'type' => 'barangay',
                'district' => '04'
            ],
            [
                'name' => 'Sabang',
                'lat' => 13.500000,
                'lng' => 123.450000,
                'type' => 'barangay',
                'district' => '04'
            ],
            [
                'name' => 'San Agustin',
                'lat' => 13.451600,
                'lng' => 123.403300,
                'type' => 'barangay',
                'district' => '01'
            ],
            [
                'name' => 'San Andres',
                'lat' => 13.492700,
                'lng' => 123.422500,
                'type' => 'barangay',
                'district' => '04'
            ],
            [
                'name' => 'San Antonio',
                'lat' => 13.371000,
                'lng' => 123.420200,
                'type' => 'barangay',
                'district' => '03'
            ],
            [
                'name' => 'San Isidro',
                'lat' => 13.444000,
                'lng' => 123.406400,
                'type' => 'barangay',
                'district' => '01'
            ],
            [
                'name' => 'San Jose',
                'lat' => 13.437600,
                'lng' => 123.404600,
                'type' => 'barangay',
                'district' => '01'
            ],
            [
                'name' => 'San Juan',
                'lat' => 13.423700,
                'lng' => 123.426100,
                'type' => 'barangay',
                'district' => '02'
            ],
            [
                'name' => 'San Miguel',
                'lat' => 13.419600,
                'lng' => 123.408200,
                'type' => 'barangay',
                'district' => '01'
            ],
            [
                'name' => 'San Nicolas',
                'lat' => 13.439720,
                'lng' => 123.414720,
                'type' => 'barangay',
                'district' => '01'
            ],
            [
                'name' => 'San Roque',
                'lat' => 13.424800,
                'lng' => 123.414300,
                'type' => 'barangay',
                'district' => '01'
            ],
            [
                'name' => 'San Vicente',
                'lat' => 13.408100,
                'lng' => 123.418800,
                'type' => 'barangay',
                'district' => '02'
            ],
            [
                'name' => 'Santa Elena',
                'lat' => 13.411100,
                'lng' => 123.435200,
                'type' => 'barangay',
                'district' => '02'
            ],
            [
                'name' => 'Santa Maria',
                'lat' => 13.489000,
                'lng' => 123.443600,
                'type' => 'barangay',
                'district' => '04'
            ],
            [
                'name' => 'Santa Teresita',
                'lat' => 13.478600,
                'lng' => 123.419100,
                'type' => 'barangay',
                'district' => '04'
            ],
            [
                'name' => 'Santiago',
                'lat' => 13.414200,
                'lng' => 123.457700,
                'type' => 'barangay',
                'district' => '02'
            ],
            [
                'name' => 'Santo Domingo',
                'lat' => 13.420000,
                'lng' => 123.448600,
                'type' => 'barangay',
                'district' => '02'
            ],
            [
                'name' => 'Tubigan',
                'lat' => 13.490900,
                'lng' => 123.463900,
                'type' => 'barangay',
                'district' => '04'
            ]
        ];

        // Iriga City bounding box
        $boundingBox = [
            'north' => 13.536057,
            'south' => 13.339812,
            'east' => 123.489654,
            'west' => 123.390195
        ];

        return $this->response->setJSON([
            'success' => true,
            'neighborhoods' => $neighborhoods,
            'total' => count($neighborhoods),
            'bounding_box' => $boundingBox,
            'city_center' => [
                'lat' => 13.431197,
                'lng' => 123.415946
            ]
        ]);
    }

    /**
     * Get Iriga City boundary GeoJSON
     */
    public function getIrigaCityBoundary()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        // Iriga City boundary GeoJSON data
        $geojson = [
            "type" => "FeatureCollection",
            "features" => [
                [
                    "id" => 1108697777,
                    "type" => "Feature",
                    "properties" => [
                        "name" => "Iriga City",
                        "province" => "Camarines Sur",
                        "region" => "Bicol Region",
                        "type" => "Component City",
                        "area_sqkm" => 164.6,
                        "population" => 114584
                    ],
                    "geometry" => [
                        "coordinates" => [
                            [
                                [123.410597, 13.534496],
                                [123.421446, 13.536057],
                                [123.422175, 13.535693],
                                [123.42698, 13.523073],
                                [123.446023, 13.531677],
                                [123.446445, 13.53202],
                                [123.451028, 13.5263],
                                [123.455756, 13.522325],
                                [123.459817, 13.517631],
                                [123.46595, 13.518514],
                                [123.474238, 13.520911],
                                [123.475929, 13.522766],
                                [123.489654, 13.510851],
                                [123.485443, 13.502361],
                                [123.47634, 13.497604],
                                [123.475982, 13.496877],
                                [123.47568, 13.49458],
                                [123.475995, 13.491624],
                                [123.474459, 13.484452],
                                [123.473828, 13.483351],
                                [123.472782, 13.479469],
                                [123.472239, 13.479065],
                                [123.466666, 13.45143],
                                [123.467719, 13.449724],
                                [123.466863, 13.443327],
                                [123.46688, 13.443041],
                                [123.46698, 13.442609],
                                [123.467111, 13.440879],
                                [123.466873, 13.438591],
                                [123.467135, 13.431906],
                                [123.466938, 13.429437],
                                [123.468287, 13.423686],
                                [123.468166, 13.421288],
                                [123.467054, 13.41706],
                                [123.46528, 13.415675],
                                [123.461271, 13.410853],
                                [123.459832, 13.403963],
                                [123.459804, 13.400782],
                                [123.461236, 13.399057],
                                [123.463372, 13.394034],
                                [123.463591, 13.382305],
                                [123.451711, 13.385978],
                                [123.449246, 13.38577],
                                [123.447148, 13.38312],
                                [123.446405, 13.376563],
                                [123.446983, 13.374299],
                                [123.453313, 13.368315],
                                [123.441775, 13.357903],
                                [123.434746, 13.359105],
                                [123.434357, 13.359526],
                                [123.433666, 13.359978],
                                [123.415009, 13.355303],
                                [123.414596, 13.354835],
                                [123.414594, 13.350079],
                                [123.409159, 13.343268],
                                [123.405034, 13.339812],
                                [123.396315, 13.350922],
                                [123.396381, 13.354034],
                                [123.394211, 13.35602],
                                [123.390802, 13.362371],
                                [123.399541, 13.375892],
                                [123.399869, 13.376102],
                                [123.401451, 13.378577],
                                [123.401017, 13.385274],
                                [123.400489, 13.38666],
                                [123.40171, 13.393105],
                                [123.398261, 13.405589],
                                [123.398278, 13.406079],
                                [123.39661, 13.410824],
                                [123.397349, 13.414884],
                                [123.397399, 13.414989],
                                [123.397362, 13.418124],
                                [123.395487, 13.428711],
                                [123.393087, 13.430349],
                                [123.390195, 13.442932],
                                [123.392521, 13.445063],
                                [123.394013, 13.447425],
                                [123.394666, 13.450005],
                                [123.398776, 13.455012],
                                [123.400471, 13.458128],
                                [123.404019, 13.459669],
                                [123.405251, 13.462093],
                                [123.40772, 13.464534],
                                [123.409826, 13.477606],
                                [123.415329, 13.485292],
                                [123.415322, 13.485368],
                                [123.417716, 13.490162],
                                [123.420975, 13.501361],
                                [123.420971, 13.50165],
                                [123.42021, 13.50364],
                                [123.419714, 13.508755],
                                [123.42009, 13.511048],
                                [123.418621, 13.512337],
                                [123.409538, 13.522032],
                                [123.407904, 13.528558],
                                [123.410597, 13.534496]
                            ]
                        ],
                        "type" => "Polygon"
                    ]
                ]
            ]
        ];

        // Return pure GeoJSON FeatureCollection for google.maps.Data.addGeoJson
        return $this->response->setJSON($geojson);
    }

    /**
     * Subdivision boundaries (demo/static) as GeoJSON
     */
    public function getSubdivisionBoundaries()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        // Create a few demo subdivision polygons near city center
        $subs = [];
        $makeRect = function ($lat, $lng, $dLat, $dLng, $name) {
            $ringLatLng = [
                [$lat, $lng],
                [$lat, $lng + $dLng],
                [$lat + $dLat, $lng + $dLng],
                [$lat + $dLat, $lng],
                [$lat, $lng]
            ];
            $ring = array_map(fn($p) => [$p[1], $p[0]], $ringLatLng); // [lng,lat]
            return [
                'type' => 'Feature',
                'properties' => ['name' => $name, 'type' => 'subdivision'],
                'geometry' => ['type' => 'Polygon', 'coordinates' => [$ring]]
            ];
        };

        $subs[] = $makeRect(13.4308, 123.4145, 0.0010, 0.0012, 'Subdivision A');
        $subs[] = $makeRect(13.4322, 123.4162, 0.0009, 0.0010, 'Subdivision B');
        $subs[] = $makeRect(13.4289, 123.4180, 0.0011, 0.0009, 'Subdivision C');

        $fc = ['type' => 'FeatureCollection', 'features' => $subs];
        return $this->response->setJSON($fc);
    }

    /**
     * Get sample property parcels for demonstration
     */
    public function getSampleParcels()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        // Generate sample property parcels within Iriga City bounds
        $sampleParcels = [
            [
                'id' => 'P001',
                'pin' => '22-03-01-400-004-000-001',
                'owner_name' => 'DELA CRUZ, JUAN A.',
                'owner_address' => '2234 San Nicolas St',
                'property_type' => 'Residential',
                'land_use' => 'Residential',
                'area_sqm' => 500.25,
                'area_acres' => 0.12,
                'assessed_value' => 185000,
                'market_value' => 250000,
                'payment_status' => 'Paid',
                'barangay' => 'San Nicolas',
                'street' => 'San Nicolas Street',
                'status' => 'regular',
                'coordinates' => [
                    [13.439720, 123.414720],
                    [13.439750, 123.414720],
                    [13.439750, 123.414750],
                    [13.439720, 123.414750],
                    [13.439720, 123.414720]
                ]
            ],
            [
                'id' => 'P002',
                'pin' => '22-03-01-400-004-000-002',
                'owner_name' => 'SANTOS, MARIA B.',
                'owner_address' => '2236 San Nicolas St',
                'property_type' => 'Residential',
                'land_use' => 'Residential',
                'area_sqm' => 425.50,
                'area_acres' => 0.11,
                'assessed_value' => 165000,
                'market_value' => 220000,
                'payment_status' => 'Delinquent',
                'barangay' => 'San Nicolas',
                'street' => 'San Nicolas Street',
                'status' => 'regular',
                'coordinates' => [
                    [13.439750, 123.414720],
                    [13.439780, 123.414720],
                    [13.439780, 123.414750],
                    [13.439750, 123.414750],
                    [13.439750, 123.414720]
                ]
            ],
            [
                'id' => 'P003',
                'pin' => '22-03-01-400-004-000-003',
                'owner_name' => 'GARCIA, PEDRO C.',
                'owner_address' => '2238 San Nicolas St',
                'property_type' => 'Commercial',
                'land_use' => 'Commercial',
                'area_sqm' => 750.80,
                'area_acres' => 0.19,
                'assessed_value' => 485000,
                'market_value' => 650000,
                'payment_status' => 'Paid',
                'barangay' => 'San Nicolas',
                'street' => 'San Nicolas Street',
                'status' => 'regular',
                'coordinates' => [
                    [13.439780, 123.414720],
                    [13.439820, 123.414720],
                    [13.439820, 123.414750],
                    [13.439780, 123.414750],
                    [13.439780, 123.414720]
                ]
            ],
            [
                'id' => 'ROW001',
                'pin' => 'ROW-SAN-NICOLAS-001',
                'owner_name' => 'CITY OF IRIGA',
                'owner_address' => 'City Hall, Iriga City',
                'property_type' => 'Right of Way',
                'land_use' => 'Road',
                'area_sqm' => 1200.00,
                'area_acres' => 0.30,
                'assessed_value' => 0,
                'market_value' => 0,
                'payment_status' => 'Exempt',
                'barangay' => 'San Nicolas',
                'street' => 'San Nicolas Street',
                'status' => 'right_of_way',
                'coordinates' => [
                    [13.439650, 123.414720],
                    [13.439720, 123.414720],
                    [13.439750, 123.414720],
                    [13.439780, 123.414720],
                    [13.439820, 123.414720],
                    [13.439850, 123.414720],
                    [13.439850, 123.414700],
                    [13.439650, 123.414700],
                    [13.439650, 123.414720]
                ]
            ],
            [
                'id' => 'P004',
                'pin' => '22-03-01-400-004-000-004',
                'owner_name' => 'RIDGE, DAVID L. & MARGARET',
                'owner_address' => '2116 Partridge Pl',
                'property_type' => 'Residential',
                'land_use' => 'Residential',
                'area_sqm' => 6827.50,
                'area_acres' => 1.69,
                'assessed_value' => 1250000,
                'market_value' => 1850000,
                'payment_status' => 'Paid',
                'barangay' => 'San Jose',
                'street' => 'Partridge Place',
                'status' => 'selected',
                'coordinates' => [
                    [13.437600, 123.404600],
                    [13.437700, 123.404600],
                    [13.437750, 123.404700],
                    [13.437800, 123.404800],
                    [13.437750, 123.404900],
                    [13.437650, 123.404900],
                    [13.437600, 123.404800],
                    [13.437600, 123.404600]
                ]
            ]
        ];

        // Add more parcels around the city center
        for ($i = 5; $i <= 25; $i++) {
            $baseLatOffset = ($i % 5) * 0.001;
            $baseLngOffset = floor($i / 5) * 0.001;

            $sampleParcels[] = [
                'id' => 'P' . sprintf('%03d', $i),
                'pin' => '22-03-01-400-004-000-' . sprintf('%03d', $i),
                'owner_name' => 'SAMPLE OWNER ' . $i,
                'owner_address' => ($i * 100) . ' Sample Street',
                'property_type' => $i % 3 == 0 ? 'Commercial' : 'Residential',
                'land_use' => $i % 3 == 0 ? 'Commercial' : 'Residential',
                'area_sqm' => rand(300, 800),
                'area_acres' => round(rand(300, 800) * 0.000247105, 2),
                'assessed_value' => rand(150000, 500000),
                'market_value' => rand(200000, 650000),
                'payment_status' => $i % 4 == 0 ? 'Delinquent' : 'Paid',
                'barangay' => $i % 2 == 0 ? 'San Nicolas' : 'San Jose',
                'street' => 'Sample Street ' . $i,
                'status' => 'regular',
                'coordinates' => [
                    [13.430000 + $baseLatOffset, 123.414000 + $baseLngOffset],
                    [13.430000 + $baseLatOffset + 0.0003, 123.414000 + $baseLngOffset],
                    [13.430000 + $baseLatOffset + 0.0003, 123.414000 + $baseLngOffset + 0.0003],
                    [13.430000 + $baseLatOffset, 123.414000 + $baseLngOffset + 0.0003],
                    [13.430000 + $baseLatOffset, 123.414000 + $baseLngOffset]
                ]
            ];
        }

        return $this->response->setJSON([
            'success' => true,
            'parcels' => $sampleParcels,
            'total' => count($sampleParcels)
        ]);
    }

    /**
     * Save a new parcel
     * POST /tax-mapping/parcels
     */
    public function saveParcel()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        try {
            $data = $this->request->getJSON(true);

            if (!$data) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid JSON data'
                ], 400);
            }

            // Validate required fields
            $requiredFields = ['user_id', 'pin', 'geometry'];
            foreach ($requiredFields as $field) {
                if (!isset($data[$field]) || empty($data[$field])) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => "Missing required field: $field"
                    ], 400);
                }
            }

            // Prepare data for insertion
            $parcelData = [
                'user_id' => (int) $data['user_id'],
                'property_id' => $data['property_id'] ?? null,
                'pin' => $data['pin'],
                'title_number' => $data['title_number'] ?? null,
                'lot_number' => $data['lot_number'] ?? null,
                'block_number' => $data['block_number'] ?? null,
                'barangay' => $data['barangay'] ?? null,
                'street_address' => $data['street_address'] ?? null,
                'property_type' => $data['property_type'] ?? 'residential',
                'land_use' => $data['land_use'] ?? 'residential',
                'area_sqm' => $data['area_sqm'] ?? 0,
                'status' => $data['status'] ?? 'active',
                'assignment_status' => $data['assignment_status'] ?? 'unassigned',
                'created_by_user_id' => session()->get('user_id')
            ];

            // PIN components are handled automatically by the model

            // Handle geometry separately
            $geometryWkt = null;
            if (isset($data['geometry'])) {
                $geometry = $data['geometry'];

                if (is_array($geometry)) {
                    // Convert GeoJSON to WKT
                    $geometryWkt = $this->geoJsonToWkt($geometry);
                } else {
                    $geometryWkt = $data['geometry'];
                }
            }

            // Remove geometry from parcelData for now
            unset($parcelData['geometry']);


            // Insert into database
            $db = \Config\Database::connect();

            try {
                if ($geometryWkt) {
                    // Use raw SQL to handle geometry with ST_GeomFromText
                    $sql = "INSERT INTO parcels (" . implode(', ', array_keys($parcelData)) . ", geometry) VALUES (" .
                        implode(', ', array_fill(0, count($parcelData), '?')) . ", ST_GeomFromText(?))";

                    $values = array_values($parcelData);
                    $values[] = $geometryWkt;

                    $result = $db->query($sql, $values);
                } else {
                    $result = $db->table('parcels')->insert($parcelData);
                }

                if ($result) {
                    $insertId = $db->insertID();
                    return $this->response->setJSON([
                        'success' => true,
                        'id' => $insertId,
                        'message' => 'Parcel saved successfully'
                    ]);
                } else {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Failed to save parcel'
                    ], 500);
                }
            } catch (\Exception $e) {
                // Handle specific database errors
                if (strpos($e->getMessage(), 'uq_parcel_pin') !== false) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'PIN number already exists. Please use a different PIN.',
                        'error_code' => 'DUPLICATE_PIN'
                    ], 400);
                } else {
                    throw $e; // Re-throw other exceptions
                }
            }

        } catch (\Exception $e) {
            log_message('error', 'Error saving parcel: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to save parcel: ' . $e->getMessage()
            ], 500);
        }
    }


    /**
     * Update an existing parcel geometry and/or attributes
     * PUT /tax-mapping/parcels/{id}
     */
    public function updateParcel($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $parcelId = (int) $id;
        if ($parcelId <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid parcel id'], 400);
        }

        try {
            $data = $this->request->getJSON(true) ?? [];

            $db = \Config\Database::connect();

            // Build update columns
            $updateCols = [];
            $params = [];

            // Optional simple fields
            $simpleFields = [
                'pin',
                'title_number',
                'lot_number',
                'block_number',
                'barangay',
                'street_address',
                'property_type',
                'land_use',
                'area_sqm',
                'status'
            ];
            foreach ($simpleFields as $f) {
                if (array_key_exists($f, $data)) {
                    $updateCols[] = "$f = ?";
                    $params[] = $data[$f];
                }
            }

            // Geometry
            $useGeometry = false;
            if (isset($data['geometry'])) {
                $wkt = is_array($data['geometry']) ? $this->geoJsonToWkt($data['geometry']) : (string) $data['geometry'];
                $updateCols[] = 'geometry = ST_GeomFromText(?)';
                $params[] = $wkt;
                $useGeometry = true;
            }

            if (empty($updateCols)) {
                return $this->response->setJSON(['success' => false, 'message' => 'No fields to update'], 400);
            }

            // Always bump updated_at
            $updateCols[] = 'updated_at = NOW()';

            $sql = 'UPDATE parcels SET ' . implode(', ', $updateCols) . ' WHERE id = ?';
            $params[] = $parcelId;

            $ok = $db->query($sql, $params);

            if ($ok) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => ($useGeometry ? 'Parcel geometry updated' : 'Parcel updated')
                ]);
            }

            return $this->response->setJSON(['success' => false, 'message' => 'Update failed'], 500);
        } catch (\Throwable $e) {
            log_message('error', 'updateParcel error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    /**
     * Delete (or deactivate) a parcel
     * DELETE /tax-mapping/parcels/{id}
     */
    public function deleteParcel($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $parcelId = (int) $id;
        if ($parcelId <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid parcel id'], 400);
        }

        try {
            $db = \Config\Database::connect();
            // Prefer soft delete by status if possible
            $ok = $db->table('parcels')->where('id', $parcelId)->update(['status' => 'inactive', 'updated_at' => date('Y-m-d H:i:s')]);

            if ($ok) {
                return $this->response->setJSON(['success' => true, 'message' => 'Parcel deleted']);
            }
            return $this->response->setJSON(['success' => false, 'message' => 'Delete failed'], 500);
        } catch (\Throwable $e) {
            log_message('error', 'deleteParcel error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    /**
     * Convert GeoJSON to WKT
     */
    private function geoJsonToWkt($geoJson)
    {
        if (!isset($geoJson['type']) || !isset($geoJson['coordinates'])) {
            throw new \Exception('Invalid GeoJSON format');
        }

        $type = strtoupper($geoJson['type']);
        $coordinates = $geoJson['coordinates'];

        switch ($type) {
            case 'POINT':
                // GeoJSON Point: [lng, lat]
                if (!is_array($coordinates) || count($coordinates) < 2) {
                    throw new \Exception('Invalid Point coordinates');
                }
                $lng = (float) $coordinates[0];
                $lat = (float) $coordinates[1];
                return "POINT($lng $lat)";

            case 'LINESTRING':
                // GeoJSON LineString: [[lng,lat], [lng,lat], ...]
                if (!is_array($coordinates) || count($coordinates) < 2) {
                    throw new \Exception('Invalid LineString coordinates');
                }
                $points = [];
                foreach ($coordinates as $coord) {
                    if (!is_array($coord) || count($coord) < 2) {
                        throw new \Exception('Invalid LineString coordinate');
                    }
                    $lng = (float) $coord[0];
                    $lat = (float) $coord[1];
                    $points[] = "$lng $lat";
                }
                return 'LINESTRING(' . implode(', ', $points) . ')';

            case 'POLYGON':
                $rings = [];
                foreach ($coordinates as $ring) {
                    $points = [];
                    foreach ($ring as $coord) {
                        // GeoJSON format is [lng, lat], MySQL expects [lng, lat] for WKT
                        $lng = $coord[0];
                        $lat = $coord[1];
                        $points[] = "$lng $lat";
                    }
                    $rings[] = '(' . implode(', ', $points) . ')';
                }
                return 'POLYGON(' . implode(', ', $rings) . ')';

            case 'MULTIPOLYGON':
                // GeoJSON MultiPolygon: array of polygons (each polygon is array of rings)
                $polys = [];
                foreach ($coordinates as $polygon) {
                    $rings = [];
                    foreach ($polygon as $ring) {
                        $points = [];
                        foreach ($ring as $coord) {
                            $lng = $coord[0];
                            $lat = $coord[1];
                            $points[] = "$lng $lat";
                        }
                        $rings[] = '(' . implode(', ', $points) . ')';
                    }
                    $polys[] = '(' . implode(', ', $rings) . ')';
                }
                return 'MULTIPOLYGON(' . implode(', ', $polys) . ')';

            default:
                throw new \Exception('Unsupported geometry type: ' . $type);
        }
    }

    /**
     * Save a point marker (alias to saveParcel but for GeoJSON Point)
     * POST /tax-mapping/points
     * Body JSON: { user_id, pin, geometry: { type: 'Point', coordinates: [lng,lat] }, ...optional fields }
     */
    public function savePoint()
    {
        // Reuse the same logic as saveParcel; clients just send geometry.type = 'Point'
        return $this->saveParcel();
    }

    /**
     * GET /tax-mapping/owner-parcels/{userId}
     * Returns parcels with geometry data for map plotter
     * Enhanced with better error handling and performance optimizations
     */
    public function getOwnerParcels($userId = null)
    {
        try {
            // Validate and get parameters
            $userId = $userId ?: (int) ($this->request->getGet('user_id') ?? 0);
            $propertyId = (int) ($this->request->getGet('property_id') ?? 0);
            $limit = min((int) ($this->request->getGet('limit') ?? 100), 500); // Max 500 parcels
            $offset = max((int) ($this->request->getGet('offset') ?? 0), 0);

            if ($userId <= 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Valid user ID required',
                    'error_code' => 'INVALID_USER_ID'
                ], 400);
            }

            $db = \Config\Database::connect();

            // Build optimized query with only necessary fields
            $builder = $db->table('parcels p')
                ->select('
                    p.id,
                    p.pin,
                    p.user_id,
                    p.property_id,
                    p.barangay,
                    p.street_address,
                    p.property_type,
                    p.area_sqm,
                    p.market_value,
                    p.assessed_value,
                    p.status,
                    p.created_at,
                    p.updated_at,
                    ST_AsGeoJSON(p.geometry) as geojson,
                    CONCAT(COALESCE(u.firstname, ""), " ", COALESCE(u.lastname, "")) as owner_name
                ')
                ->join('users u', 'u.user_id = p.user_id', 'left')
                ->where('p.user_id', $userId)
                ->where('p.status', 'active')
                ->where('p.geometry IS NOT NULL');
            // Note: ST_IsValid may not be available in all MySQL builds; avoid to prevent FETCH_ERROR

            // Add property filter if specified
            if ($propertyId > 0) {
                $builder->where('p.property_id', $propertyId);
            }

            // Add pagination and ordering
            $builder->orderBy('p.created_at', 'DESC')
                ->limit($limit, $offset);

            $parcels = $builder->get()->getResultArray();

            // Process parcels with enhanced validation
            $processedParcels = [];
            $skippedCount = 0;

            foreach ($parcels as $parcel) {
                $geometry = $this->parseGeometryData($parcel['geojson']);

                if (!$geometry) {
                    $skippedCount++;
                    continue;
                }

                // Build optimized parcel data
                $processedParcels[] = [
                    'id' => (int) $parcel['id'],
                    'pin' => $parcel['pin'],
                    'user_id' => (int) $parcel['user_id'],
                    'property_id' => $parcel['property_id'] ? (int) $parcel['property_id'] : null,
                    'owner_name' => trim($parcel['owner_name']) ?: 'Unknown Owner',
                    'barangay' => $parcel['barangay'],
                    'street_address' => $parcel['street_address'],
                    'property_type' => $parcel['property_type'] ?: 'unknown',
                    'area_sqm' => (float) $parcel['area_sqm'],
                    'market_value' => (float) $parcel['market_value'],
                    'assessed_value' => (float) $parcel['assessed_value'],
                    'status' => $parcel['status'],
                    'created_at' => $parcel['created_at'],
                    'updated_at' => $parcel['updated_at'],
                    'geometry' => $geometry
                ];
            }

            // Get total count for pagination info
            $totalCount = $this->getParcelCount($userId, $propertyId);

            return $this->response->setJSON([
                'success' => true,
                'parcels' => $processedParcels,
                'count' => count($processedParcels),
                'total_count' => $totalCount,
                'pagination' => [
                    'limit' => $limit,
                    'offset' => $offset,
                    'has_more' => ($offset + $limit) < $totalCount
                ],
                'metadata' => [
                    'skipped_invalid_geometries' => $skippedCount,
                    'processing_time' => microtime(true) - $_SERVER['REQUEST_TIME_FLOAT']
                ]
            ]);

        } catch (\Exception $e) {
            log_message('error', 'getOwnerParcels error: ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch parcels',
                'error_code' => 'FETCH_ERROR'
            ], 500);
        }
    }

    /**
     * Get detailed property information for popup modal
     */
    public function propertyDetails($propertyId)
    {
        try {
            $propertyId = (int) $propertyId;

            if ($propertyId <= 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid property ID',
                    'error_code' => 'INVALID_PROPERTY_ID'
                ], 400);
            }

            $db = \Config\Database::connect();

            // Get detailed property information
            $query = "
                SELECT 
                    p.id,
                    p.pin,
                    p.user_id,
                    p.property_id,
                    p.barangay,
                    p.lot_number,
                    p.block_number,
                    p.survey_number,
                    p.title_number,
                    p.area_sqm,
                    p.perimeter_m,
                    p.land_use,
                    p.zoning_classification,
                    p.property_type,
                    p.market_value,
                    p.assessed_value,
                    p.assessment_level,
                    p.tax_amount,
                    p.payment_status,
                    p.last_payment_date,
                    p.years_unpaid,
                    p.delinquent_amount,
                    p.street_address,
                    p.building_area_sqm,
                    p.no_of_floors,
                    p.status,
                    p.assignment_status,
                    p.mapped_by,
                    p.verified_by,
                    p.verified_at,
                    p.created_at,
                    p.updated_at,
                    CONCAT(COALESCE(u.firstname, ''), ' ', COALESCE(u.lastname, '')) as owner_name,
                    u.phone as contact_number,
                    u.email,
                    u.address_line1 as owner_address,
                    ST_AsGeoJSON(p.geometry) as geojson
                FROM parcels p
                LEFT JOIN users u ON u.user_id = p.user_id
                WHERE p.id = ? AND p.status = 'active'
            ";

            $result = $db->query($query, [$propertyId])->getRowArray();

            if (!$result) {
                log_message('debug', 'Property not found for ID: ' . $propertyId);
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property not found',
                    'error_code' => 'PROPERTY_NOT_FOUND'
                ], 404);
            }

            log_message('debug', 'Property found: ID=' . $propertyId . ', property_id=' . ($result['property_id'] ?? 'null'));

            // Debug: Check what assessment data exists for this property
            $db = \Config\Database::connect();
            $assessmentCheck = $db->query("SELECT * FROM assessments WHERE property_id = ?", [$propertyId])->getResultArray();
            log_message('debug', 'Assessment data for property ' . $propertyId . ': ' . json_encode($assessmentCheck));

            // Fetch latest approved assessment linked via properties table if available
            $assessment = null;
            try {
                // Try to use property_id first, fallback to parcel ID if property_id is null
                $assessmentPropertyId = $result['property_id'] ?? $propertyId;
                if ($assessmentPropertyId) {
                    $assessmentModel = new \App\Models\AssessmentModel();
                    $assessment = $assessmentModel->getLatestAssessment((int) $assessmentPropertyId);
                    // Convert to array if it's an object
                    if ($assessment && is_object($assessment)) {
                        $assessment = (array) $assessment;
                    }
                    log_message('debug', 'Assessment data found for property ' . $assessmentPropertyId . ': ' . json_encode($assessment));
                }

                // If no assessment found, check if there's assessment data for this parcel ID directly
                if (!$assessment) {
                    log_message('debug', 'No assessment found for property_id ' . $assessmentPropertyId . ', checking parcel ID ' . $propertyId);
                    $assessment = $assessmentModel->getLatestAssessment((int) $propertyId);
                    if ($assessment && is_object($assessment)) {
                        $assessment = (array) $assessment;
                    }
                    log_message('debug', 'Assessment data found for parcel ID ' . $propertyId . ': ' . json_encode($assessment));
                }
            } catch (\Throwable $e) {
                log_message('debug', 'propertyDetails assessment fetch failed: ' . $e->getMessage());
            }

            // Clean up the data
            // Get image data
            $parcelModel = new \App\Models\ParcelModel();
            $imagesData = $parcelModel->getAllImagesWithDetails($propertyId);

            $property = [
                'id' => (int) $result['id'],
                'pin' => $result['pin'],
                'user_id' => $result['user_id'] ? (int) $result['user_id'] : null,
                'property_id' => $result['property_id'] ? (int) $result['property_id'] : null,
                'barangay' => $result['barangay'],
                'lot_number' => $result['lot_number'],
                'block_number' => $result['block_number'],
                'survey_number' => $result['survey_number'],
                'title_number' => $result['title_number'],
                'area_sqm' => (float) $result['area_sqm'],
                'perimeter_m' => $result['perimeter_m'] ? (float) $result['perimeter_m'] : null,
                'land_use' => $result['land_use'],
                'zoning_classification' => $result['zoning_classification'],
                'property_type' => $result['property_type'],
                // Prefer assessment values when present
                'market_value' => isset($assessment['market_value']) ? (float) $assessment['market_value'] : (float) ($result['market_value'] ?? 0),
                'assessed_value' => isset($assessment['assessed_value']) ? (float) $assessment['assessed_value'] : (float) ($result['assessed_value'] ?? 0),
                'land_value' => isset($assessment['land_value']) ? (float) $assessment['land_value'] : (isset($result['land_value']) ? (float) $result['land_value'] : null),
                'improvement_value' => isset($assessment['improvement_value']) ? (float) $assessment['improvement_value'] : (isset($result['improvement_value']) ? (float) $result['improvement_value'] : null),
                'total_value' => isset($assessment['total_value']) ? (float) $assessment['total_value'] : (isset($result['total_value']) ? (float) $result['total_value'] : null),
                'assessment_level' => isset($assessment['assessment_level']) ? (float) $assessment['assessment_level'] : (float) ($result['assessment_level'] ?? 0),
                'tax_amount' => isset($assessment['tax_amount']) ? (float) $assessment['tax_amount'] : (float) ($result['tax_amount'] ?? 0),
                'payment_status' => $result['payment_status'],
                'last_payment_date' => $result['last_payment_date'],
                'years_unpaid' => $result['years_unpaid'] ? (int) $result['years_unpaid'] : null,
                'delinquent_amount' => $result['delinquent_amount'] ? (float) $result['delinquent_amount'] : null,
                'street_address' => $result['street_address'],
                'building_area_sqm' => $result['building_area_sqm'] ? (float) $result['building_area_sqm'] : null,
                'no_of_floors' => $result['no_of_floors'] ? (int) $result['no_of_floors'] : null,
                'status' => $result['status'],
                'assignment_status' => $result['assignment_status'],
                'mapped_by' => $result['mapped_by'] ? (int) $result['mapped_by'] : null,
                'verified_by' => $result['verified_by'] ? (int) $result['verified_by'] : null,
                'verified_at' => $result['verified_at'],
                'created_at' => $result['created_at'],
                'updated_at' => $result['updated_at'],
                'owner_name' => trim($result['owner_name']) ?: 'Unknown Owner',
                'contact_number' => $result['contact_number'],
                'email' => $result['email'],
                'owner_address' => $result['owner_address'],
                'geojson' => $result['geojson'],
                'images' => $imagesData,
                'assessment' => $assessment ? [
                    'assessment_type' => $assessment['assessment_type'] ?? null,
                    'market_value' => isset($assessment['market_value']) ? (float) $assessment['market_value'] : null,
                    'assessed_value' => isset($assessment['assessed_value']) ? (float) $assessment['assessed_value'] : null,
                    'improvement_value' => isset($assessment['improvement_value']) ? (float) $assessment['improvement_value'] : null,
                    'land_value' => isset($assessment['land_value']) ? (float) $assessment['land_value'] : null,
                    'total_value' => isset($assessment['total_value']) ? (float) $assessment['total_value'] : null,
                    'assessment_date' => $assessment['assessment_date'] ?? null,
                    'effectivity_year' => $assessment['effectivity_year'] ?? null,
                    'status' => $assessment['status'] ?? null,
                    'approved_by' => $assessment['approved_by'] ?? null,
                    'approved_at' => $assessment['approved_at'] ?? null
                ] : null
            ];

            return $this->response->setJSON([
                'success' => true,
                'property' => $property
            ]);

        } catch (\Exception $e) {
            log_message('error', 'propertyDetails error: ' . $e->getMessage() . ' - Property ID: ' . $propertyId);

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch property details: ' . $e->getMessage(),
                'error_code' => 'FETCH_ERROR'
            ], 500);
        }
    }

    /**
     * Create default assessment data for a property that doesn't have assessment
     * This helps resolve the mismatch between property registration and assessment data
     */
    public function createDefaultAssessment($propertyId)
    {
        try {
            $db = \Config\Database::connect();

            // Check if assessment already exists
            $existingAssessment = $db->query("SELECT * FROM assessments WHERE property_id = ?", [$propertyId])->getRowArray();
            if ($existingAssessment) {
                return [
                    'success' => false,
                    'message' => 'Assessment already exists for this property'
                ];
            }

            // Get property details
            $property = $db->query("SELECT * FROM parcels WHERE id = ?", [$propertyId])->getRowArray();
            if (!$property) {
                return [
                    'success' => false,
                    'message' => 'Property not found'
                ];
            }

            // Create default assessment data
            $assessmentData = [
                'property_id' => $propertyId,
                'transaction_id' => null,
                'assessment_type' => 'initial',
                'market_value' => $property['market_value'] ?? 0,
                'assessed_value' => $property['assessed_value'] ?? 0,
                'improvement_value' => 0,
                'land_value' => $property['market_value'] ?? 0,
                'total_value' => $property['market_value'] ?? 0,
                'assessment_level' => 0,
                'tax_amount' => 0,
                'assessment_date' => date('Y-m-d'),
                'effectivity_year' => date('Y'),
                'assessment_method' => 'manual',
                'status' => 'approved',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $assessmentId = $db->table('assessments')->insert($assessmentData);

            if ($assessmentId) {
                return [
                    'success' => true,
                    'message' => 'Default assessment created successfully',
                    'assessment_id' => $assessmentId
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to create assessment'
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error creating assessment: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Parse and validate geometry data
     */
    private function parseGeometryData($geojsonString)
    {
        if (!$geojsonString) {
            return null;
        }

        try {
            $geometry = json_decode($geojsonString, true);

            // Validate geometry structure
            if (
                !$geometry ||
                !isset($geometry['type']) ||
                $geometry['type'] !== 'Polygon' ||
                !isset($geometry['coordinates']) ||
                !is_array($geometry['coordinates']) ||
                empty($geometry['coordinates'][0])
            ) {
                return null;
            }

            // Validate coordinate structure
            $coordinates = $geometry['coordinates'][0];
            if (count($coordinates) < 3) {
                return null; // Need at least 3 points for a polygon
            }

            // Check for valid coordinate values
            foreach ($coordinates as $coord) {
                if (!is_array($coord) || count($coord) < 2) {
                    return null;
                }

                $lng = (float) $coord[0];
                $lat = (float) $coord[1];

                // Basic coordinate validation
                if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
                    return null;
                }
            }

            return $geometry;
        } catch (\Exception $e) {
            log_message('error', 'Geometry parsing error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get total count of parcels for user
     */
    private function getParcelCount($userId, $propertyId = null)
    {
        try {
            $db = \Config\Database::connect();

            $builder = $db->table('parcels p')
                ->where('p.user_id', $userId)
                ->where('p.status', 'active')
                ->where('p.geometry IS NOT NULL')
                ->where('ST_IsValid(p.geometry) = 1');

            if ($propertyId > 0) {
                $builder->where('p.property_id', $propertyId);
            }

            return $builder->countAllResults();
        } catch (\Exception $e) {
            log_message('error', 'Error getting parcel count: ' . $e->getMessage());
            return 0;
        }
    }
}
