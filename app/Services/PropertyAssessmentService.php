<?php

namespace App\Services;

use App\Models\AssessmentModel;
use App\Models\PropertyModel;
use App\Models\PropertyImagesModel;
use App\Models\TransactionModel;
use App\Models\NotificationModel;
use CodeIgniter\Database\BaseConnection;

/**
 * Property Assessment Service
 * Handles business logic for property assessment operations
 */
class PropertyAssessmentService
{
    protected $db;
    protected $assessmentModel;
    protected $propertyModel;
    protected $propertyImagesModel;
    protected $transactionModel;
    protected $notificationModel;

    public function __construct(
        BaseConnection $db,
        AssessmentModel $assessmentModel,
        PropertyModel $propertyModel,
        PropertyImagesModel $propertyImagesModel,
        TransactionModel $transactionModel,
        NotificationModel $notificationModel
    ) {
        $this->db = $db;
        $this->assessmentModel = $assessmentModel;
        $this->propertyModel = $propertyModel;
        $this->propertyImagesModel = $propertyImagesModel;
        $this->transactionModel = $transactionModel;
        $this->notificationModel = $notificationModel;
    }

    /**
     * Get properties pending assessment with statistics
     */
    public function getPropertiesPendingAssessment(): array
    {
        try {
            $properties = $this->buildPropertiesQuery()->get()->getResultArray();
            $stats = $this->calculateAssessmentStats($properties);

            return [
                'success' => true,
                'properties' => $properties,
                'stats' => $stats
            ];
        } catch (\Throwable $e) {
            log_message('error', 'PropertyAssessmentService::getPropertiesPendingAssessment error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to load properties: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Build the base query for properties pending assessment
     */
    private function buildPropertiesQuery()
    {
        return $this->db->table('properties p')
            ->select("
                p.*, 
                u.firstname, 
                u.lastname, 
                u.email, 
                u.phone, 
                COUNT(pi.id) as image_count,
                GROUP_CONCAT(DISTINCT pi.image_path ORDER BY pi.id SEPARATOR '|') as image_paths,
                GROUP_CONCAT(DISTINCT pi.original_filename ORDER BY pi.id SEPARATOR '|') as image_filenames,
                COALESCE(a.status, 'unassessed') as assessment_status, 
                a.assessed_value, 
                a.market_value, 
                a.land_value, 
                a.improvement_value
            ")
            ->join('users u', 'u.user_id = p.user_id', 'left')
            ->join('property_images pi', 'pi.property_id = p.id', 'left')
            ->join('(SELECT property_id, MAX(id) as latest_id FROM assessments GROUP BY property_id) latest_a', 'latest_a.property_id = p.id', 'left')
            ->join('assessments a', 'a.id = latest_a.latest_id', 'left')
            ->where('p.status IS NULL OR p.status IN ("active", "under_review", "pending")', null, false)
            ->groupBy('p.id')
            ->orderBy('p.created_at', 'DESC');
    }

    /**
     * Calculate assessment statistics from properties
     */
    private function calculateAssessmentStats(array $properties): array
    {
        $stats = [
            'total' => count($properties),
            'unassessed' => 0,
            'draft' => 0,
            'pending_approval' => 0,
            'with_images' => 0
        ];

        foreach ($properties as $property) {
            $status = $property['assessment_status'] ?? null;

            // Safely increment the status count; ignore null/unknown statuses
            if ($status !== null && isset($stats[$status])) {
                $stats[$status]++;
            }

            if (($property['image_count'] ?? 0) > 0) {
                $stats['with_images']++;
            }
        }

        return $stats;
    }

    /**
     * Get comprehensive assessment form data for a property
     */
    public function getPropertyAssessmentFormData(int $propertyId): array
    {
        try {
            $property = $this->getPropertyWithOwner($propertyId);
            if (!$property) {
                return [
                    'success' => false,
                    'message' => 'Property not found'
                ];
            }

            $images = $this->getPropertyImages($propertyId);
            $assessments = $this->getPropertyAssessments($propertyId);
            $transactions = $this->getRelatedTransactions($property['tax_declaration_no'] ?? '');

            return [
                'success' => true,
                'data' => [
                    'property' => $property,
                    'images' => $images,
                    'assessments' => $assessments,
                    'transactions' => $transactions,
                    'image_stats' => $this->calculateImageStats($images)
                ]
            ];
        } catch (\Throwable $e) {
            log_message('error', 'PropertyAssessmentService::getPropertyAssessmentFormData error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to load assessment form data: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get property with owner information
     */
    private function getPropertyWithOwner(int $propertyId): ?array
    {
        return $this->db->table('properties p')
            ->select('p.*, u.firstname, u.lastname, u.email, u.phone')
            ->join('users u', 'u.user_id = p.user_id', 'left')
            ->where('p.id', $propertyId)
            ->get()
            ->getRowArray();
    }

    /**
     * Get property images
     */
    private function getPropertyImages(int $propertyId): array
    {
        return $this->propertyImagesModel
            ->where('property_id', $propertyId)
            ->orderBy('image_order', 'ASC')
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Get property assessments with assessor information
     */
    public function getPropertyAssessments(int $propertyId): array
    {
        try {
            $assessments = $this->assessmentModel
                ->select('assessments.*, u.firstname as assessor_firstname, u.lastname as assessor_lastname')
                ->join('users u', 'u.user_id = assessments.approved_by', 'left')
                ->where('assessments.property_id', $propertyId)
                ->orderBy('created_at', 'DESC')
                ->findAll();

            return [
                'success' => true,
                'assessments' => $assessments
            ];
        } catch (\Throwable $e) {
            log_message('error', 'PropertyAssessmentService::getPropertyAssessments error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to load assessments: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get transactions related to property
     */
    private function getRelatedTransactions(string $taxDeclarationNo): array
    {
        if (empty($taxDeclarationNo)) {
            return [];
        }

        return $this->transactionModel
            ->like('tax_declaration_nos', $taxDeclarationNo)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Calculate image statistics
     */
    private function calculateImageStats(array $images): array
    {
        return [
            'total' => count($images),
            'by_category' => array_count_values(array_column($images, 'image_category'))
        ];
    }

    /**
     * Create a new property assessment
     */
    public function createAssessment(int $propertyId, array $input): array
    {
        try {
            // Validate property exists
            $property = $this->propertyModel->find($propertyId);
            if (!$property) {
                return [
                    'success' => false,
                    'message' => 'Property not found'
                ];
            }

            // Check if assessment already exists for this property and transaction
            $existingAssessment = $this->assessmentModel
                ->where('property_id', $propertyId)
                ->where('transaction_id', $this->getCurrentTransactionId($propertyId))
                ->where('assessment_type', $input['assessment_type'])
                ->where('status !=', 'cancelled')
                ->first();

            if ($existingAssessment) {
                return [
                    'success' => false,
                    'message' => 'Assessment already exists for this property and transaction type'
                ];
            }

            // Create or get transaction for this assessment
            $transactionId = $this->ensureTransactionExists($propertyId, $input);
            if (!$transactionId) {
                return [
                    'success' => false,
                    'message' => 'Failed to create transaction for assessment'
                ];
            }

            // Generate assessment number
            $assessmentNumber = $this->generateAssessmentNumber($propertyId);

            // Calculate assessed values
            $values = $this->calculateAssessmentValues($input);

            // Create assessment data
            $assessmentData = $this->prepareAssessmentData($propertyId, $input, $assessmentNumber, $values, $transactionId);

            // Save assessment
            $assessmentId = $this->assessmentModel->insert($assessmentData);
            if (!$assessmentId) {
                return [
                    'success' => false,
                    'message' => 'Failed to create assessment',
                    'errors' => $this->assessmentModel->errors()
                ];
            }

            // Update property; do NOT notify owner on creation (self-initiated)
            $this->updatePropertyAfterAssessment($propertyId, $input, $values);

            return [
                'success' => true,
                'message' => 'Assessment created successfully',
                'assessment_id' => $assessmentId,
                'assessment_number' => $assessmentNumber,
                'transaction_id' => $transactionId
            ];
        } catch (\Throwable $e) {
            log_message('error', 'PropertyAssessmentService::createAssessment error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to create assessment: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Ensure a transaction exists for the assessment
     */
    private function ensureTransactionExists(int $propertyId, array $input): ?int
    {
        try {
            // Get property tax declaration number
            $property = $this->propertyModel->find($propertyId);
            if ($property && !is_array($property)) {
                $property = (array) $property;
            }
            if (!$property || empty($property['tax_declaration_no'])) {
                return null;
            }

            // Check if there's already a transaction for this property
            $existingTransaction = $this->transactionModel
                ->like('tax_declaration_nos', $property['tax_declaration_no'])
                ->where('transaction_type', 'property_assessment')
                ->where('status', 'active')
                ->first();

            if ($existingTransaction) {
                return $existingTransaction['id'];
            }

            // Create a new transaction for property assessment
            $transactionData = [
                'transaction_code' => $this->transactionModel->generateTransactionCode(),
                'transaction_type' => 'property_assessment',
                'sub_transaction' => $input['assessment_type'] ?? 'initial',
                'tax_declaration_nos' => $property['tax_declaration_no'],
                'title_number' => $property['title_number'] ?? '',
                'street' => $property['street'] ?? '',
                'barangay' => $property['barangay'] ?? '',
                'status' => 'active',
                'assigned_to' => $this->getCurrentUserId(),
                'purpose' => 'Property Assessment - ' . ($input['assessment_type'] ?? 'initial'),
                'priority' => 'normal',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $transactionId = $this->transactionModel->insert($transactionData);
            return $transactionId ?: null;
        } catch (\Throwable $e) {
            log_message('error', 'PropertyAssessmentService::ensureTransactionExists error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get current user ID from session
     */
    private function getCurrentUserId(): ?int
    {
        $session = \Config\Services::session();
        return $session->get('user_id');
    }

    /**
     * Check if a column exists in a table
     */
    private function columnExists(string $table, string $column): bool
    {
        try {
            $result = $this->db->query("SHOW COLUMNS FROM {$table} LIKE '{$column}'");
            return $result->getNumRows() > 0;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Get current transaction ID for a property
     */
    private function getCurrentTransactionId(int $propertyId): ?int
    {
        try {
            $property = $this->propertyModel->find($propertyId);
            if ($property && !is_array($property)) {
                $property = (array) $property;
            }
            if (!$property || empty($property['tax_declaration_no'])) {
                return null;
            }

            $transaction = $this->transactionModel
                ->like('tax_declaration_nos', $property['tax_declaration_no'])
                ->where('transaction_type', 'property_assessment')
                ->where('status', 'active')
                ->first();

            return $transaction ? $transaction['id'] : null;
        } catch (\Throwable $e) {
            log_message('error', 'getCurrentTransactionId error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Check if assessment has duplicate data issues
     */
    private function hasDuplicateAssessmentIssues(array $assessment): bool
    {
        try {
            // Check for duplicate assessments with same property, transaction, and type
            $duplicateCount = $this->assessmentModel
                ->where('property_id', $assessment['property_id'])
                ->where('transaction_id', $assessment['transaction_id'])
                ->where('assessment_type', $assessment['assessment_type'])
                ->where('id !=', $assessment['id'])
                ->where('status !=', 'cancelled')
                ->countAllResults();

            return $duplicateCount > 0;
        } catch (\Throwable $e) {
            log_message('warning', 'Error checking duplicate assessment issues: ' . $e->getMessage());
            return false; // Don't block update if check fails
        }
    }

    /**
     * Generate unique assessment number
     */
    private function generateAssessmentNumber(int $propertyId): string
    {
        return 'ASS-' . date('Y') . '-' . str_pad($propertyId, 6, '0', STR_PAD_LEFT) . '-' . time();
    }

    /**
     * Calculate assessment values
     */
    private function calculateAssessmentValues(array $input): array
    {
        $marketValue = isset($input['market_value']) ? floatval($input['market_value']) : 0.0;
        $landValue = isset($input['land_value']) ? floatval($input['land_value']) : 0.0;
        $improvementValue = isset($input['improvement_value']) ? floatval($input['improvement_value']) : 0.0;
        $assessmentLevel = isset($input['assessment_level']) ? floatval($input['assessment_level']) : 0.0;

        // Derive total: if land/improvement provided, prefer their sum; otherwise use market value
        $totalFromComponents = $landValue + $improvementValue;
        $totalValue = $totalFromComponents > 0 ? $totalFromComponents : $marketValue;

        // Assessed value = total * (assessment_level / 100) when level provided; fallback to total
        $assessedValue = $assessmentLevel > 0 ? ($totalValue * ($assessmentLevel / 100.0)) : $totalValue;

        return [
            'market_value' => $marketValue,
            'land_value' => $landValue,
            'improvement_value' => $improvementValue,
            'assessed_value' => $assessedValue,
            'total_value' => $totalValue
        ];
    }

    /**
     * Prepare assessment data for insertion
     */
    private function prepareAssessmentData(int $propertyId, array $input, string $assessmentNumber, array $values, int $transactionId): array
    {
        return [
            'property_id' => $propertyId,
            'transaction_id' => $transactionId,
            'assessment_number' => $assessmentNumber,
            'assessment_type' => $input['assessment_type'],
            'market_value' => $values['market_value'],
            'land_value' => $values['land_value'],
            'improvement_value' => $values['improvement_value'],
            'assessed_value' => $values['assessed_value'],
            'total_value' => $values['total_value'],
            'assessment_level' => $input['assessment_level'] ?? 80,
            'assessment_date' => $input['assessment_date'],
            'effectivity_year' => $input['effectivity_year'],
            'assessment_method' => $input['assessment_method'],
            'next_reassessment_date' => $input['next_reassessment_date'] ?? null,
            'status' => $input['status'] ?? 'draft',
            'assessor_notes' => $input['assessor_notes'] ?? null,
            'created_at' => date('Y-m-d H:i:s')
        ];
    }

    /**
     * Update property after assessment creation
     */
    private function updatePropertyAfterAssessment(int $propertyId, array $input, array $values): void
    {
        try {
            // Check if the columns exist before updating
            $updateData = ['updated_at' => date('Y-m-d H:i:s')];

            // Only add columns if they exist in the table
            if ($this->columnExists('properties', 'last_assessment_date')) {
                $updateData['last_assessment_date'] = $input['assessment_date'];
            }

            if ($this->columnExists('properties', 'next_assessment_date')) {
                $updateData['next_assessment_date'] = $input['next_reassessment_date'] ?? null;
            }

            // Only update if we have data to update
            if (count($updateData) > 1) { // More than just updated_at
                $this->propertyModel->update($propertyId, $updateData);
            }
        } catch (\Throwable $e) {
            // Log the error but don't fail the assessment creation
            log_message('warning', 'Failed to update property after assessment: ' . $e->getMessage());
        }
    }

    /**
     * Create notification for property owner
     */
    private function createAssessmentNotification(array $property, string $assessmentNumber): void
    {
        $this->notificationModel->insert([
            'user_id' => $property['user_id'],
            'title' => 'Property Assessment Created',
            'message' => "A new assessment has been created for your property (Tax Declaration: {$property['tax_declaration_no']})",
            'type' => 'transaction_update',
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }



    /**
     * Get assessment details with property and user information
     */
    public function getAssessmentDetails(int $assessmentId): array
    {
        try {
            $assessment = $this->db->table('assessments a')
                ->select('
                    a.*, 
                    p.tax_declaration_no, p.title_number, p.property_type, p.street, p.barangay,
                    u1.firstname as owner_firstname, u1.lastname as owner_lastname, u1.email as owner_email,
                    u2.firstname as assessor_firstname, u2.lastname as assessor_lastname,
                    u3.firstname as approver_firstname, u3.lastname as approver_lastname
                ')
                ->join('properties p', 'p.id = a.property_id')
                ->join('users u1', 'u1.id = p.user_id', 'left')
                ->join('users u2', 'u2.id = a.approved_by', 'left')
                ->join('users u3', 'u3.id = a.approved_by', 'left')
                ->where('a.id', $assessmentId)
                ->get()
                ->getRowArray();

            if (!$assessment) {
                return [
                    'success' => false,
                    'message' => 'Assessment not found'
                ];
            }

            return [
                'success' => true,
                'assessment' => $assessment
            ];
        } catch (\Throwable $e) {
            log_message('error', 'PropertyAssessmentService::getAssessmentDetails error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to load assessment details: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Update an existing assessment
     */
    public function updateAssessment(int $assessmentId, array $input): array
    {
        try {
            // Check if assessment exists and is editable
            $assessment = $this->assessmentModel->find($assessmentId);
            if ($assessment && !is_array($assessment)) {
                $assessment = (array) $assessment;
            }
            if (!$assessment) {
                return [
                    'success' => false,
                    'message' => 'Assessment not found'
                ];
            }

            // Enhanced validation for assessment status
            if (is_array($assessment) && ($assessment['status'] ?? null) === 'approved') {
                return [
                    'success' => false,
                    'message' => 'Cannot edit approved assessment'
                ];
            }

            // Check for duplicate assessment issues
            if (is_array($assessment) && $this->hasDuplicateAssessmentIssues($assessment)) {
                return [
                    'success' => false,
                    'message' => 'Assessment has duplicate data issues. Please contact administrator.'
                ];
            }

            // Prepare update data
            $updateData = $this->prepareUpdateData($input, $assessment);
            $updateData['updated_at'] = date('Y-m-d H:i:s');

            // Validate update data before proceeding
            if (empty($updateData) || count($updateData) <= 1) { // Only updated_at
                return [
                    'success' => false,
                    'message' => 'No valid data provided for update'
                ];
            }

            // Update assessment with enhanced error handling
            try {
                $updated = $this->assessmentModel->update($assessmentId, $updateData);
                if (!$updated) {
                    $errors = $this->assessmentModel->errors();
                    log_message('error', 'Assessment update failed for ID ' . $assessmentId . ': ' . json_encode($errors));
                    return [
                        'success' => false,
                        'message' => 'Failed to update assessment',
                        'errors' => $errors
                    ];
                }
            } catch (\Throwable $updateError) {
                log_message('error', 'Assessment update exception for ID ' . $assessmentId . ': ' . $updateError->getMessage());
                return [
                    'success' => false,
                    'message' => 'Database error during update: ' . $updateError->getMessage()
                ];
            }

            return [
                'success' => true,
                'message' => 'Assessment updated successfully'
            ];
        } catch (\Throwable $e) {
            log_message('error', 'PropertyAssessmentService::updateAssessment error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to update assessment: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Prepare update data for assessment
     */
    private function prepareUpdateData(array $input, array $assessment): array
    {
        $updateData = array_filter($input, function ($value) {
            return $value !== null && $value !== '';
        });

        // Recalculate assessed value if market/land/improvement values changed
        if (isset($updateData['market_value']) || isset($updateData['land_value']) || isset($updateData['improvement_value']) || isset($updateData['assessment_level'])) {
            $recalcInput = [
                'market_value' => $updateData['market_value'] ?? $assessment['market_value'],
                'land_value' => $updateData['land_value'] ?? $assessment['land_value'],
                'improvement_value' => $updateData['improvement_value'] ?? $assessment['improvement_value'],
                'assessment_level' => $updateData['assessment_level'] ?? ($assessment['assessment_level'] ?? 0)
            ];
            $values = $this->calculateAssessmentValues($recalcInput);
            $updateData['assessed_value'] = $values['assessed_value'];
            $updateData['total_value'] = $values['total_value'];
        }

        return $updateData;
    }

    /**
     * Approve an assessment
     */
    public function approveAssessment(int $assessmentId, array $input): array
    {
        try {
            $assessment = $this->assessmentModel->find($assessmentId);
            if ($assessment && !is_array($assessment)) {
                $assessment = (array) $assessment;
            }
            if (!$assessment) {
                return [
                    'success' => false,
                    'message' => 'Assessment not found'
                ];
            }

            if (is_array($assessment) && ($assessment['status'] ?? null) === 'approved') {
                return [
                    'success' => false,
                    'message' => 'Assessment is already approved'
                ];
            }

            // Update assessment to approved
            $updateData = [
                'status' => 'approved',
                'approved_by' => $input['assessor_id'],
                'approved_at' => date('Y-m-d H:i:s'),
                'admin_comments' => $input['admin_comments'] ?? null,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $updated = $this->assessmentModel->update($assessmentId, $updateData);
            if (!$updated) {
                return [
                    'success' => false,
                    'message' => 'Failed to approve assessment'
                ];
            }

            // Update property and create notifications
            if (is_array($assessment)) {
                $this->updatePropertyAfterApproval($assessment);
                $this->createApprovalNotification($assessment, $input['assessor_id']);
            }

            return [
                'success' => true,
                'message' => 'Assessment approved successfully'
            ];
        } catch (\Throwable $e) {
            log_message('error', 'PropertyAssessmentService::approveAssessment error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to approve assessment: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Update property after assessment approval
     */
    private function updatePropertyAfterApproval(array $assessment): void
    {
        $property = $this->propertyModel->find($assessment['property_id']);
        if ($property) {
            $this->propertyModel->update($assessment['property_id'], [
                'market_value' => $assessment['market_value'],
                'assessed_value' => $assessment['assessed_value'],
                'assessment_level' => $assessment['assessment_level'] ?? null,
                'tax_amount' => $assessment['tax_amount'] ?? null,
                'last_assessment_date' => $assessment['assessment_date'],
                'next_assessment_date' => $assessment['next_reassessment_date'],
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
    }

    /**
     * Create notification for assessment approval
     */
    private function createApprovalNotification(array $assessment, int $assessorId): void
    {
        $property = $this->propertyModel->find($assessment['property_id']);
        if ($property) {
            $this->notificationModel->insert([
                'user_id' => $property['user_id'],
                'title' => 'Property Assessment Approved',
                'message' => "Your property assessment has been approved (Tax Declaration: {$property['tax_declaration_no']}). Assessed Value: ₱" . number_format($assessment['assessed_value'], 2),
                'type' => 'transaction_update',
                'is_read' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
    }

    /**
     * Reject an assessment
     */
    public function rejectAssessment(int $assessmentId, array $input): array
    {
        try {
            $assessment = $this->assessmentModel->find($assessmentId);
            if ($assessment && !is_array($assessment)) {
                $assessment = (array) $assessment;
            }
            if (!$assessment) {
                return [
                    'success' => false,
                    'message' => 'Assessment not found'
                ];
            }

            if (is_array($assessment) && ($assessment['status'] ?? null) === 'approved') {
                return [
                    'success' => false,
                    'message' => 'Cannot reject approved assessment'
                ];
            }

            if (empty($input['revision_reason'])) {
                return [
                    'success' => false,
                    'message' => 'Rejection reason is required'
                ];
            }

            // Update assessment to rejected
            $updateData = [
                'status' => 'rejected',
                'approved_by' => $input['assessor_id'],
                'approved_at' => date('Y-m-d H:i:s'),
                'revision_reason' => $input['revision_reason'],
                'admin_comments' => $input['admin_comments'] ?? null,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $updated = $this->assessmentModel->update($assessmentId, $updateData);
            if (!$updated) {
                return [
                    'success' => false,
                    'message' => 'Failed to reject assessment'
                ];
            }

            // Create notification for property owner
            if (is_array($assessment)) {
                $this->createRejectionNotification($assessment, $input['revision_reason']);
            }

            return [
                'success' => true,
                'message' => 'Assessment rejected successfully'
            ];
        } catch (\Throwable $e) {
            log_message('error', 'PropertyAssessmentService::rejectAssessment error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to reject assessment: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Create notification for assessment rejection
     */
    private function createRejectionNotification(array $assessment, string $revisionReason): void
    {
        $property = $this->propertyModel->find($assessment['property_id']);
        if ($property) {
            $this->notificationModel->insert([
                'user_id' => $property['user_id'],
                'title' => 'Property Assessment Rejected',
                'message' => "Your property assessment has been rejected (Tax Declaration: {$property['tax_declaration_no']}). Reason: {$revisionReason}",
                'type' => 'transaction_update',
                'is_read' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
    }
}
