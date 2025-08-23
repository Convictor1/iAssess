<?php

namespace App\Models;

use CodeIgniter\Model;

class AssessmentModel extends Model
{
    protected $table = 'assessments';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'property_id',
        'transaction_id',
        'assessment_type',
        'market_value',
        'assessed_value',
        'improvement_value',
        'land_value',
        'total_value',
        'assessment_date',
        'effectivity_year',
        'status',
        'approved_by',
        'approved_at',
        'admin_comments',
        'assessor_notes',
        'revision_reason'
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'property_id' => 'required|integer|is_not_unique[properties.id]',
        'assessment_type' => 'required|in_list[initial,revaluation,appeal]',
        'market_value' => 'permit_empty|decimal|greater_than_equal_to[0]',
        'assessed_value' => 'permit_empty|decimal|greater_than_equal_to[0]',
        'improvement_value' => 'permit_empty|decimal|greater_than_equal_to[0]',
        'land_value' => 'permit_empty|decimal|greater_than_equal_to[0]',
        'total_value' => 'permit_empty|decimal|greater_than_equal_to[0]',
        'assessment_date' => 'required|valid_date',
        'effectivity_year' => 'permit_empty|integer|greater_than[2000]',
        'status' => 'required|in_list[draft,pending_approval,approved,rejected,revised]'
    ];

    protected $validationMessages = [
        'property_id' => [
            'required' => 'Property ID is required',
            'integer' => 'Property ID must be a valid number',
            'is_not_unique' => 'Property does not exist'
        ],

        'assessment_type' => [
            'required' => 'Assessment type is required',
            'in_list' => 'Invalid assessment type selected'
        ],
        'assessment_date' => [
            'required' => 'Assessment date is required',
            'valid_date' => 'Assessment date must be a valid date'
        ],
        'market_value' => [
            'decimal' => 'Market value must be a valid number',
            'greater_than_equal_to' => 'Market value must be 0 or greater'
        ],
        'assessed_value' => [
            'decimal' => 'Assessed value must be a valid number',
            'greater_than_equal_to' => 'Assessed value must be 0 or greater'
        ],
        'effectivity_year' => [
            'integer' => 'Effectivity year must be a valid number',
            'greater_than' => 'Effectivity year must be after 2000'
        ],
        'status' => [
            'required' => 'Status is required',
            'in_list' => 'Invalid status selected'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = ['calculateValues'];
    protected $beforeUpdate = ['calculateValues'];

    /**
     * Calculate total value before insert/update
     */
    protected function calculateValues(array $data)
    {
        if (isset($data['data'])) {
            $row = &$data['data'];

            // Calculate total value if market_value and improvement_value are provided
            if (isset($row['market_value']) && isset($row['improvement_value'])) {
                $row['total_value'] = $row['market_value'] + $row['improvement_value'];
            } elseif (isset($row['market_value']) && !isset($row['improvement_value'])) {
                $row['total_value'] = $row['market_value'];
                $row['improvement_value'] = 0;
            }

            // Set assessed_value if not provided
            if (isset($row['market_value']) && !isset($row['assessed_value'])) {
                $row['assessed_value'] = $row['market_value'] * 0.8; // Default 80% assessment level
            }

            // Set land_value if not provided
            if (isset($row['market_value']) && !isset($row['land_value'])) {
                $row['land_value'] = $row['market_value'] * 0.6; // Default 60% land value
            }
        }

        return $data;
    }

    /**
     * Get assessments by property ID
     */
    public function getAssessmentsByProperty($propertyId, $limit = null)
    {
        $builder = $this->select('assessments.*, users.firstname, users.lastname')
            ->join('transactions', 'transactions.id = assessments.transaction_id', 'left')
            ->join('users', 'users.user_id = transactions.assigned_to', 'left')
            ->where('assessments.property_id', $propertyId)
            ->orderBy('assessments.assessment_date', 'DESC');

        if ($limit) {
            $builder->limit($limit);
        }

        return $builder->findAll();
    }

    /**
     * Get assessments by assessor
     */
    public function getAssessmentsByAssessor($assessorId, $limit = null)
    {
        $builder = $this->select('assessments.*, properties.tax_declaration_no, properties.street, properties.barangay')
            ->join('properties', 'properties.id = assessments.property_id')
            ->join('transactions', 'transactions.id = assessments.transaction_id', 'left')
            ->where('transactions.assigned_to', $assessorId)
            ->orderBy('assessments.assessment_date', 'DESC');

        if ($limit) {
            $builder->limit($limit);
        }

        return $builder->findAll();
    }

    /**
     * Get assessment statistics for a period
     */
    public function getAssessmentStats($assessorId = null, $startDate = null, $endDate = null)
    {
        $builder = $this->db->table('assessments')
            ->join('transactions', 'transactions.id = assessments.transaction_id', 'left');

        if ($assessorId) {
            $builder->where('transactions.assigned_to', $assessorId);
        }

        if ($startDate) {
            $builder->where('assessment_date >=', $startDate);
        }

        if ($endDate) {
            $builder->where('assessment_date <=', $endDate);
        }

        return [
            'total_assessments' => $builder->countAllResults(),
            'total_value_assessed' => $builder->selectSum('total_value')->get()->getRow()->total_value ?? 0,
            'avg_land_value' => $builder->selectAvg('land_value')->get()->getRow()->land_value ?? 0,
            'avg_building_value' => $builder->selectAvg('building_value')->get()->getRow()->building_value ?? 0
        ];
    }

    /**
     * Get the latest assessment for a property
     */
    public function getLatestAssessment($propertyId)
    {
        return $this->select('assessments.*, users.firstname, users.lastname, users.role, users.department, users.position')
            ->join('transactions', 'transactions.id = assessments.transaction_id')
            ->join('users', 'users.user_id = transactions.assigned_to')
            ->where('assessments.property_id', $propertyId)
            ->where('assessments.status', 'approved')
            ->orderBy('assessments.assessment_date', 'DESC')
            ->first();
    }

    /**
     * Get assessments that need approval
     */
    public function getPendingApprovals($limit = null)
    {
        $builder = $this->select('assessments.*, properties.tax_declaration_no, properties.street, properties.barangay, users.firstname, users.lastname')
            ->join('properties', 'properties.id = assessments.property_id')
            ->join('transactions', 'transactions.id = assessments.transaction_id')
            ->join('users', 'users.user_id = transactions.assigned_to')
            ->where('assessments.status', 'completed')
            ->orderBy('assessments.created_at', 'ASC');

        if ($limit) {
            $builder->limit($limit);
        }

        return $builder->findAll();
    }

    /**
     * Approve an assessment
     */
    public function approveAssessment($assessmentId, $approvedBy)
    {
        return $this->update($assessmentId, [
            'status' => 'approved',
            'approved_by' => $approvedBy,
            'approved_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Reject an assessment
     */
    public function rejectAssessment($assessmentId, $remarks = '')
    {
        $updateData = [
            'status' => 'rejected'
        ];

        if ($remarks) {
            $updateData['remarks'] = $remarks;
        }

        return $this->update($assessmentId, $updateData);
    }

    /**
     * Get assessment history for a property
     */
    public function getAssessmentHistory($propertyId)
    {
        return $this->select('assessments.*, users.firstname, users.lastname, users.role, users.department, users.position')
            ->join('transactions', 'transactions.id = assessments.transaction_id')
            ->join('users', 'users.user_id = transactions.assigned_to')
            ->where('assessments.property_id', $propertyId)
            ->orderBy('assessments.assessment_date', 'DESC')
            ->findAll();
    }

    /**
     * Calculate assessment based on property details
     */
    public function calculateAssessmentValue($landArea, $buildingArea, $propertyType, $location, $condition = 'good')
    {
        // Base values per square meter (this would typically come from a rates table)
        $baseRates = [
            'residential' => ['land' => 5000, 'building' => 15000],
            'commercial' => ['land' => 12000, 'building' => 25000],
            'industrial' => ['land' => 8000, 'building' => 20000],
            'agricultural' => ['land' => 2000, 'building' => 8000],
            'institutional' => ['land' => 6000, 'building' => 18000]
        ];

        // Location factors
        $locationFactors = [
            'urban' => 1.2,
            'suburban' => 1.0,
            'rural' => 0.8
        ];

        // Condition factors
        $conditionFactors = [
            'excellent' => 1.2,
            'good' => 1.0,
            'fair' => 0.8,
            'poor' => 0.6
        ];

        $rate = $baseRates[$propertyType] ?? $baseRates['residential'];
        $locationFactor = $locationFactors[$location] ?? 1.0;
        $conditionFactor = $conditionFactors[$condition] ?? 1.0;

        $landValue = $landArea * $rate['land'] * $locationFactor;
        $buildingValue = $buildingArea * $rate['building'] * $locationFactor * $conditionFactor;

        return [
            'land_value' => $landValue,
            'building_value' => $buildingValue,
            'total_value' => $landValue + $buildingValue
        ];
    }

    /**
     * Get assessments by assessor
     */
    public function getAssessorAssessments(int $assessorId, string $status = null, int $limit = null): array
    {
        $builder = $this->join('transactions', 'transactions.id = assessments.transaction_id', 'left')
            ->where('transactions.assigned_to', $assessorId);

        if ($status) {
            $builder->where('status', $status);
        }

        if ($limit) {
            $builder->limit($limit);
        }

        return $builder->orderBy('assessments.created_at', 'DESC')->findAll();
    }

    /**
     * Get assessment statistics for assessor
     */
    public function getAssessorAssessmentStats(int $assessorId): array
    {
        // Total assessments
        $total = $this->join('transactions', 'transactions.id = assessments.transaction_id', 'left')
            ->where('transactions.assigned_to', $assessorId)
            ->countAllResults(false);

        // Completed assessments
        $completed = $this->join('transactions', 'transactions.id = assessments.transaction_id', 'left')
            ->where('transactions.assigned_to', $assessorId)
            ->where('status', 'completed')
            ->countAllResults(false);

        // Pending assessments
        $pending = $this->join('transactions', 'transactions.id = assessments.transaction_id', 'left')
            ->where('transactions.assigned_to', $assessorId)
            ->whereIn('status', ['draft', 'in_progress'])
            ->countAllResults(false);

        // This month's assessments
        $thisMonth = $this->join('transactions', 'transactions.id = assessments.transaction_id', 'left')
            ->where('transactions.assigned_to', $assessorId)
            ->where('MONTH(assessments.created_at)', date('n'))
            ->where('YEAR(assessments.created_at)', date('Y'))
            ->countAllResults(false);

        return [
            'total' => $total,
            'completed' => $completed,
            'pending' => $pending,
            'this_month' => $thisMonth
        ];
    }

    /**
     * Create assessment from transaction
     */
    public function createFromTransaction(int $transactionId, int $assessorId, array $assessmentData): int
    {
        $data = array_merge($assessmentData, [
            'transaction_id' => $transactionId,
            'assessment_date' => date('Y-m-d'),
            'status' => 'draft'
        ]);

        return $this->insert($data, true);
    }

    /**
     * Update assessment status
     */
    public function updateAssessmentStatus(int $assessmentId, string $status, int $approvedBy = null): bool
    {
        $data = ['status' => $status];

        if ($status === 'approved' && $approvedBy) {
            $data['approved_by'] = $approvedBy;
            $data['approved_at'] = date('Y-m-d H:i:s');
        }

        return $this->update($assessmentId, $data);
    }

    /**
     * Get recent assessments for dashboard
     */
    public function getRecentAssessments(int $assessorId, int $limit = 5): array
    {
        return $this->join('transactions', 'transactions.id = assessments.transaction_id', 'left')
            ->where('transactions.assigned_to', $assessorId)
            ->orderBy('assessments.created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}
