<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ParcelModel;
use App\Models\PropertyOwnerModel;
use App\Models\AdministrativeDivisionModel;
use App\Models\PropertyImageModel;
use App\Models\AuditLogModel;

class EnhancedTaxMapping extends BaseController
{
    protected $session;
    protected $parcelModel;
    protected $ownerModel;
    protected $adminDivisionModel;
    protected $imageModel;
    protected $auditModel;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->parcelModel = new ParcelModel();
        $this->ownerModel = new PropertyOwnerModel();
        $this->adminDivisionModel = new AdministrativeDivisionModel();
        $this->imageModel = new PropertyImageModel();
        $this->auditModel = new AuditLogModel();
    }

    /**
     * Tax Mapping Dashboard
     */
    public function index()
    {
        // Check authentication and permissions
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Enhanced Tax Mapping System - City Assessor',
            'user' => [
                'id' => $this->session->get('user_id'),
                'firstname' => $this->session->get('firstname'),
                'lastname' => $this->session->get('lastname'),
                'role' => $this->session->get('role'),
                'position' => $this->session->get('position')
            ]
        ];

        return view('tax-mapping/enhanced_dashboard', $data);
    }

    /**
     * Get parcels with spatial and attribute filtering
     */
    public function getParcels()
    {
        try {
            // For now, return demo data to test the frontend
            $demoData = [
                [
                    'id' => 1,
                    'pin' => '046-20-001-01-001',
                    'td_no' => 'TD-2025-0001',
                    'owner_name' => 'Juan Dela Cruz',
                    'owner_type' => 'individual',
                    'property_type' => 'residential',
                    'land_use' => 'residential',
                    'zoning_classification' => 'R1',
                    'area_sqm' => 500.00,
                    'assessed_value' => 1000000.00,
                    'market_value' => 1200000.00,
                    'tax_amount' => 20000.00,
                    'payment_status' => 'paid',
                    'years_unpaid' => 0,
                    'delinquent_amount' => 0.00,
                    'last_payment_date' => '2024-12-15',
                    'barangay_code' => '001',
                    'section_code' => '01',
                    'street_address' => '123 Main Street',
                    'status' => 'active',
                    'created_at' => '2024-01-01 00:00:00',
                    'updated_at' => '2024-01-01 00:00:00'
                ],
                [
                    'id' => 2,
                    'pin' => '046-20-001-01-002',
                    'td_no' => 'TD-2025-0002',
                    'owner_name' => 'Maria Santos',
                    'owner_type' => 'individual',
                    'property_type' => 'commercial',
                    'land_use' => 'commercial',
                    'zoning_classification' => 'C1',
                    'area_sqm' => 300.00,
                    'assessed_value' => 800000.00,
                    'market_value' => 950000.00,
                    'tax_amount' => 16000.00,
                    'payment_status' => 'unpaid',
                    'years_unpaid' => 1,
                    'delinquent_amount' => 16000.00,
                    'last_payment_date' => null,
                    'barangay_code' => '001',
                    'section_code' => '01',
                    'street_address' => '456 Commerce Ave',
                    'status' => 'active',
                    'created_at' => '2024-01-01 00:00:00',
                    'updated_at' => '2024-01-01 00:00:00'
                ]
            ];

            // Transform parcels for mapping display with enhanced data
            $mappingData = [];
            foreach ($demoData as $parcel) {
                $mappingData[] = [
                    'id' => $parcel['id'],
                    'pin' => $parcel['pin'],
                    'td_no' => $parcel['td_no'],
                    'owner_name' => $parcel['owner_name'] ?? 'Unknown',
                    'owner_type' => $parcel['owner_type'] ?? 'individual',
                    'property_type' => $parcel['property_type'],
                    'land_use' => $parcel['land_use'],
                    'zoning_classification' => $parcel['zoning_classification'],
                    'area_sqm' => $parcel['area_sqm'],
                    'assessed_value' => $parcel['assessed_value'],
                    'market_value' => $parcel['market_value'],
                    'tax_amount' => $parcel['tax_amount'],
                    'payment_status' => $parcel['payment_status'],
                    'years_unpaid' => $parcel['years_unpaid'],
                    'delinquent_amount' => $parcel['delinquent_amount'],
                    'last_payment_date' => $parcel['last_payment_date'],
                    'barangay_code' => $parcel['barangay_code'],
                    'section_code' => $parcel['section_code'],
                    'street_address' => $parcel['street_address'],
                    'geometry' => isset($parcel['geojson']) ? json_decode($parcel['geojson'], true) : null,
                    'status' => $parcel['status'],
                    'mapped_by' => $parcel['mapped_by'] ?? null,
                    'verified_by' => $parcel['verified_by'] ?? null,
                    'verified_at' => $parcel['verified_at'] ?? null,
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
            log_message('error', 'Error in EnhancedTaxMapping::getParcels: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load parcels: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get administrative boundaries
     */
    public function getAdministrativeBoundaries()
    {
        try {
            // Return demo boundaries data
            $demoBoundaries = [
                'type' => 'FeatureCollection',
                'features' => [
                    [
                        'type' => 'Feature',
                        'properties' => [
                            'id' => 1,
                            'code' => '046-20-001',
                            'name' => 'Antipolo',
                            'type' => 'barangay'
                        ],
                        'geometry' => [
                            'type' => 'Polygon',
                            'coordinates' => [
                                [
                                    [123.4567, 13.4234],
                                    [123.4577, 13.4234],
                                    [123.4577, 13.4244],
                                    [123.4567, 13.4244],
                                    [123.4567, 13.4234]
                                ]
                            ]
                        ]
                    ]
                ]
            ];

            return $this->response->setJSON([
                'success' => true,
                'boundaries' => $demoBoundaries
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in EnhancedTaxMapping::getAdministrativeBoundaries: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load boundaries: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Create or update parcel
     */
    public function saveParcel($parcelId = null)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $data = $this->request->getJSON(true);

        try {
            $this->db->transStart();

            // Validate geometry
            if (!$this->parcelModel->validateGeometry($data['geometry'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid parcel geometry'
                ]);
            }

            // Calculate area and perimeter
            $data['area_sqm'] = $this->parcelModel->calculateArea($data['geometry']);
            $data['perimeter_m'] = $this->parcelModel->calculatePerimeter($data['geometry']);

            // Generate PIN if creating new parcel
            if (!$parcelId) {
                $data['pin'] = $this->parcelModel->generatePIN(
                    $data['province_code'],
                    $data['municipality_code'],
                    $data['barangay_code'],
                    $data['section_code']
                );
                $data['mapped_by'] = $this->session->get('user_id');
            }

            // Handle owner
            if (isset($data['owner_data'])) {
                $ownerId = $this->handleOwner($data['owner_data']);
                $data['owner_id'] = $ownerId;
                unset($data['owner_data']);
            }

            $oldParcel = $parcelId ? $this->parcelModel->find($parcelId) : null;

            if ($parcelId) {
                // Update existing parcel
                $result = $this->parcelModel->update($parcelId, $data);
                $action = 'update';
            } else {
                // Create new parcel
                $parcelId = $this->parcelModel->insert($data);
                $result = $parcelId !== false;
                $action = 'create';
            }

            if ($result) {
                // Log to parcel history
                $this->logParcelHistory($parcelId, $oldParcel, $data, $action);

                // Log user activity
                $this->logActivity(
                    $action,
                    'parcels',
                    $parcelId,
                    $action === 'create' ? 'Created new parcel' : 'Updated parcel'
                );

                $this->db->transComplete();

                return $this->response->setJSON([
                    'success' => true,
                    'message' => $action === 'create' ? 'Parcel created successfully' : 'Parcel updated successfully',
                    'parcel_id' => $parcelId,
                    'pin' => $data['pin'] ?? null
                ]);
            } else {
                $this->db->transRollback();
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to save parcel'
                ]);
            }
        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Error in EnhancedTaxMapping::saveParcel: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error saving parcel: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Upload property images
     */
    public function uploadPropertyImages($parcelId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        try {
            $files = $this->request->getFiles();
            $imageType = $this->request->getPost('image_type') ?? 'property_photo';
            $description = $this->request->getPost('description') ?? '';
            $coordinates = $this->request->getPost('coordinates'); // GPS coordinates where photo was taken

            $uploadedImages = [];
            $uploadPath = WRITEPATH . 'uploads/property_images/';

            // Create directory if not exists
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            foreach ($files['images'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    // Validate file type
                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
                    if (!in_array($file->getMimeType(), $allowedTypes)) {
                        continue;
                    }

                    // Generate unique filename
                    $filename = uniqid() . '_' . time() . '.' . $file->getExtension();
                    $file->move($uploadPath, $filename);

                    // Calculate file hash
                    $fileHash = hash_file('sha256', $uploadPath . $filename);

                    // Save to database
                    $imageData = [
                        'parcel_id' => $parcelId,
                        'image_type' => $imageType,
                        'filename' => $filename,
                        'original_filename' => $file->getName(),
                        'file_path' => $uploadPath . $filename,
                        'file_size' => $file->getSize(),
                        'file_type' => $file->getMimeType(),
                        'file_hash' => $fileHash,
                        'description' => $description,
                        'coordinates' => $coordinates ? "POINT({$coordinates})" : null,
                        'taken_date' => date('Y-m-d H:i:s'),
                        'uploaded_by' => $this->session->get('user_id'),
                        'status' => 'active'
                    ];

                    $imageId = $this->imageModel->insert($imageData);

                    if ($imageId) {
                        $uploadedImages[] = [
                            'id' => $imageId,
                            'filename' => $filename,
                            'original_filename' => $file->getName(),
                            'url' => base_url('uploads/property_images/' . $filename)
                        ];
                    }
                }
            }

            // Log activity
            $this->logActivity(
                'create',
                'property_images',
                $parcelId,
                'Uploaded ' . count($uploadedImages) . ' property images'
            );

            return $this->response->setJSON([
                'success' => true,
                'message' => count($uploadedImages) . ' images uploaded successfully',
                'images' => $uploadedImages
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error in EnhancedTaxMapping::uploadPropertyImages: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error uploading images: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get property details with images and history
     */
    public function getPropertyDetails($parcelId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        try {
            // Get parcel with owner information
            $parcel = $this->parcelModel->getWithOwner($parcelId);
            if (!$parcel) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Parcel not found'
                ]);
            }

            // Get property images
            $images = $this->imageModel->getByParcelId($parcelId);

            // Get payment history
            $paymentHistory = $this->parcelModel->getWithPaymentHistory($parcelId);

            // Get parcel history
            $parcelHistory = $this->getParcelHistory($parcelId);

            // Get nearby parcels
            $nearbyParcels = $this->parcelModel->getNearbyParcels($parcelId, 100);

            // Log activity
            $this->logActivity('read', 'parcels', $parcelId, 'Viewed property details');

            return $this->response->setJSON([
                'success' => true,
                'parcel' => $parcel,
                'images' => $images,
                'payment_history' => $paymentHistory,
                'parcel_history' => $parcelHistory,
                'nearby_parcels' => $nearbyParcels
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error in EnhancedTaxMapping::getPropertyDetails: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error retrieving property details: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get mapping statistics
     */
    public function getStatistics()
    {
        try {
            // Return demo statistics
            $demoStats = [
                'overall' => [
                    'total_parcels' => 2,
                    'total_area_sqm' => 800.00,
                    'total_market_value' => 2150000.00,
                    'total_assessed_value' => 1800000.00,
                    'paid_parcels' => 1,
                    'delinquent_parcels' => 1,
                    'total_delinquent_amount' => 16000.00,
                    'avg_area_sqm' => 400.00,
                    'avg_assessed_value' => 900000.00
                ],
                'by_barangay' => [
                    [
                        'barangay_code' => '001',
                        'barangay_name' => 'Antipolo',
                        'total_parcels' => 2,
                        'total_area_sqm' => 800.00,
                        'total_assessed_value' => 1800000.00,
                        'paid_parcels' => 1,
                        'delinquent_parcels' => 1,
                        'payment_rate' => 50.0
                    ]
                ],
                'collection' => [
                    [
                        'barangay_code' => '001',
                        'barangay_name' => 'Antipolo',
                        'total_parcels' => 2,
                        'total_due' => 36000.00,
                        'total_collected' => 20000.00,
                        'total_balance' => 16000.00,
                        'collection_rate' => 55.6
                    ]
                ],
                'owners' => [
                    [
                        'owner_type' => 'individual',
                        'owner_count' => 2,
                        'property_count' => 2,
                        'total_area' => 800.00,
                        'total_assessed_value' => 1800000.00,
                        'avg_property_value' => 900000.00
                    ]
                ]
            ];

            return $this->response->setJSON([
                'success' => true,
                'overall' => $demoStats['overall'],
                'by_barangay' => $demoStats['by_barangay'],
                'collection' => $demoStats['collection'],
                'owners' => $demoStats['owners']
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error in EnhancedTaxMapping::getStatistics: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error retrieving statistics: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Generate thematic maps
     */
    public function generateThematicMap()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        try {
            $type = $this->request->getGet('type'); // land_use, payment_status, assessed_value, etc.
            $filters = $this->request->getGet();

            $parcels = $this->parcelModel->exportGeoJSON($filters);

            // Apply thematic styling based on type
            $styledFeatures = $this->applyThematicStyling($parcels['features'], $type);

            return $this->response->setJSON([
                'success' => true,
                'type' => $type,
                'geojson' => [
                    'type' => 'FeatureCollection',
                    'features' => $styledFeatures
                ]
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error in EnhancedTaxMapping::generateThematicMap: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error generating thematic map: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Search parcels, owners, and administrative divisions
     */
    public function search()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        try {
            $searchTerm = $this->request->getGet('q');
            $type = $this->request->getGet('type') ?? 'all';
            $filters = $this->request->getGet();

            $results = [];

            if ($type === 'all' || $type === 'parcels') {
                $parcels = $this->parcelModel->searchParcels($searchTerm, $filters);
                $results['parcels'] = array_slice($parcels, 0, 10); // Limit results
            }

            if ($type === 'all' || $type === 'owners') {
                $owners = $this->ownerModel->searchOwners($searchTerm, $filters);
                $results['owners'] = array_slice($owners, 0, 10);
            }

            if ($type === 'all' || $type === 'boundaries') {
                $boundaries = $this->adminDivisionModel->searchDivisions($searchTerm);
                $results['boundaries'] = array_slice($boundaries, 0, 10);
            }

            return $this->response->setJSON([
                'success' => true,
                'results' => $results,
                'total' => array_sum(array_map('count', $results))
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error in EnhancedTaxMapping::search: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Search error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Export data in various formats
     */
    public function exportData()
    {
        try {
            $format = $this->request->getPost('format') ?? 'geojson';
            $filters = $this->request->getPost();
            $includeDetails = $this->request->getPost('include_details') === 'true';
            $includeImages = $this->request->getPost('include_images') === 'true';

            switch ($format) {
                case 'geojson':
                    return $this->exportGeoJSON($filters);
                case 'excel':
                    return $this->exportExcel($filters, $includeDetails);
                case 'pdf':
                    return $this->exportPDF($filters, $includeDetails, $includeImages);
                case 'shapefile':
                    return $this->exportShapefile($filters);
                default:
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Unsupported export format'
                    ]);
            }

        } catch (\Exception $e) {
            log_message('error', 'Error in EnhancedTaxMapping::exportData: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Export error: ' . $e->getMessage()
            ]);
        }
    }

    // Helper methods

    private function handleOwner($ownerData)
    {
        // Check if owner already exists
        $existingOwner = $this->ownerModel->where('name', $ownerData['name'])
            ->where('status', 'active')
            ->first();

        if ($existingOwner) {
            return $existingOwner['id'];
        }

        // Create new owner
        $ownerId = $this->ownerModel->insert($ownerData);
        return $ownerId;
    }

    private function logParcelHistory($parcelId, $oldParcel, $newData, $changeType)
    {
        $historyData = [
            'parcel_id' => $parcelId,
            'pin' => $newData['pin'] ?? $oldParcel['pin'] ?? null,
            'td_no' => $newData['td_no'] ?? $oldParcel['td_no'] ?? null,
            'owner_id' => $newData['owner_id'] ?? $oldParcel['owner_id'] ?? null,
            'geometry' => $newData['geometry'] ?? $oldParcel['geometry'] ?? null,
            'area_sqm' => $newData['area_sqm'] ?? $oldParcel['area_sqm'] ?? null,
            'market_value' => $newData['market_value'] ?? $oldParcel['market_value'] ?? null,
            'assessed_value' => $newData['assessed_value'] ?? $oldParcel['assessed_value'] ?? null,
            'change_type' => $changeType,
            'change_reason' => $newData['change_reason'] ?? 'System update',
            'changed_by' => $this->session->get('user_id'),
            'version_number' => $this->getNextVersionNumber($parcelId)
        ];

        return $this->db->table('parcel_history')->insert($historyData);
    }

    private function getNextVersionNumber($parcelId)
    {
        $lastVersion = $this->db->table('parcel_history')
            ->where('parcel_id', $parcelId)
            ->orderBy('version_number', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        return $lastVersion ? $lastVersion['version_number'] + 1 : 1;
    }

    private function getParcelHistory($parcelId, $limit = 10)
    {
        return $this->db->table('parcel_history ph')
            ->select('ph.*, u.firstname, u.lastname')
            ->join('users u', 'ph.changed_by = u.user_id', 'left')
            ->where('ph.parcel_id', $parcelId)
            ->orderBy('ph.changed_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    private function logActivity($action, $tableName, $recordId, $description = null)
    {
        $logData = [
            'user_id' => $this->session->get('user_id'),
            'table_name' => $tableName,
            'record_id' => $recordId,
            'action' => $action,
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => $this->request->getUserAgent()->getAgentString()
        ];

        if ($description) {
            $logData['new_values'] = json_encode(['description' => $description]);
        }

        return $this->auditModel->insert($logData);
    }

    private function applyThematicStyling($features, $type)
    {
        $colorSchemes = [
            'land_use' => [
                'residential' => '#4CAF50',
                'commercial' => '#FF9800',
                'industrial' => '#F44336',
                'agricultural' => '#8BC34A',
                'institutional' => '#2196F3',
                'recreational' => '#9C27B0'
            ],
            'payment_status' => [
                'paid' => '#4CAF50',
                'unpaid' => '#FF9800',
                'partial' => '#FFC107',
                'delinquent' => '#F44336'
            ],
            'property_type' => [
                'residential' => '#4CAF50',
                'commercial' => '#FF9800',
                'industrial' => '#F44336',
                'agricultural' => '#8BC34A',
                'institutional' => '#2196F3',
                'recreational' => '#9C27B0'
            ]
        ];

        foreach ($features as &$feature) {
            $value = $feature['properties'][$type] ?? 'unknown';
            $color = $colorSchemes[$type][$value] ?? '#999999';

            $feature['properties']['style'] = [
                'fillColor' => $color,
                'fillOpacity' => 0.7,
                'color' => '#000000',
                'weight' => 1
            ];
        }

        return $features;
    }

    private function exportGeoJSON($filters)
    {
        $geojson = $this->parcelModel->exportGeoJSON($filters);

        $filename = 'parcels_export_' . date('Y-m-d_H-i-s') . '.geojson';

        return $this->response
            ->setHeader('Content-Type', 'application/json')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setJSON($geojson);
    }

    private function exportExcel($filters, $includeDetails)
    {
        // Implementation for Excel export would go here
        // Using PhpSpreadsheet or similar library
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Excel export not yet implemented'
        ]);
    }

    private function exportPDF($filters, $includeDetails, $includeImages)
    {
        // Implementation for PDF export would go here
        // Using TCPDF or similar library
        return $this->response->setJSON([
            'success' => false,
            'message' => 'PDF export not yet implemented'
        ]);
    }

    private function exportShapefile($filters)
    {
        // Implementation for Shapefile export would go here
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Shapefile export not yet implemented'
        ]);
    }

    // Additional methods for enhanced functionality
    public function getOverlappingParcels()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        try {
            $overlaps = $this->parcelModel->getOverlappingParcels();

            return $this->response->setJSON([
                'success' => true,
                'overlaps' => $overlaps
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getOverlappingParcels: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to get overlapping parcels'
            ]);
        }
    }

    public function performBufferAnalysis($parcelId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        try {
            $distance = $this->request->getGet('distance') ?? 100;
            $nearbyParcels = $this->parcelModel->getNearbyParcels($parcelId, $distance);

            return $this->response->setJSON([
                'success' => true,
                'buffer' => null, // Would contain buffer geometry in real implementation
                'parcels_within' => $nearbyParcels
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in performBufferAnalysis: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Buffer analysis failed'
            ]);
        }
    }
}