<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PropertyModel;
use App\Models\AssessmentModel;
use App\Models\TransactionModel;
use App\Models\UserModel;
use App\Models\AppointmentModel;
use App\Models\NotificationModel;
use App\Models\AuditLogModel;

class ReportsController extends BaseController
{
    protected $propertyModel;
    protected $assessmentModel;
    protected $transactionModel;
    protected $userModel;
    protected $appointmentModel;
    protected $notificationModel;
    protected $auditLogModel;

    public function __construct()
    {
        // Initialize models
        $this->propertyModel = new PropertyModel();
        $this->assessmentModel = new AssessmentModel();
        $this->transactionModel = new TransactionModel();
        $this->userModel = new UserModel();
        $this->appointmentModel = new AppointmentModel();
        $this->notificationModel = new NotificationModel();
        $this->auditLogModel = new AuditLogModel();
    }

    /**
     * Get overview reports data
     */
    public function overview()
    {
        try {
            $filters = $this->getFilters();

            // Get summary data
            $summary = $this->getOverviewSummary($filters);

            // Get changes data
            $changes = $this->getOverviewChanges($filters);

            // Get charts data
            $charts = $this->getOverviewCharts($filters);

            // Get recent activity
            $recentActivity = $this->getRecentActivity($filters);

            $data = [
                'summary' => $summary,
                'changes' => $changes,
                'charts' => $charts,
                'recent_activity' => $recentActivity
            ];

            return $this->response->setJSON([
                'success' => true,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Reports overview error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load overview data'
            ]);
        }
    }

    /**
     * Get properties reports data
     */
    public function properties()
    {
        try {
            $filters = $this->getFilters();

            // Get properties data
            $properties = $this->getPropertiesData($filters);

            // Get summary
            $summary = $this->getPropertiesSummary($properties);

            $data = [
                'properties' => $properties,
                'summary' => $summary
            ];

            return $this->response->setJSON([
                'success' => true,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Properties reports error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load properties data'
            ]);
        }
    }

    /**
     * Get assessments reports data
     */
    public function assessments()
    {
        try {
            $filters = $this->getFilters();

            // Get assessments data
            $assessments = $this->getAssessmentsData($filters);

            // Get summary
            $summary = $this->getAssessmentsSummary($assessments);

            $data = [
                'assessments' => $assessments,
                'summary' => $summary
            ];

            return $this->response->setJSON([
                'success' => true,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Assessments reports error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load assessments data'
            ]);
        }
    }

    /**
     * Get transactions reports data
     */
    public function transactions()
    {
        try {
            $filters = $this->getFilters();

            // Get transactions data
            $transactions = $this->getTransactionsData($filters);

            // Get summary
            $summary = $this->getTransactionsSummary($transactions);

            $data = [
                'transactions' => $transactions,
                'summary' => $summary
            ];

            return $this->response->setJSON([
                'success' => true,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Transactions reports error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load transactions data'
            ]);
        }
    }

    /**
     * Get appointments reports data
     */
    public function appointments()
    {
        try {
            $filters = $this->getFilters();

            // Get appointments data
            $appointments = $this->getAppointmentsData($filters);

            // Get summary
            $summary = $this->getAppointmentsSummary($appointments);

            $data = [
                'appointments' => $appointments,
                'summary' => $summary
            ];

            return $this->response->setJSON([
                'success' => true,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Appointments reports error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load appointments data'
            ]);
        }
    }

    /**
     * Get users reports data
     */
    public function users()
    {
        try {
            $filters = $this->getFilters();

            // Get users data
            $users = $this->getUsersData($filters);

            // Get summary
            $summary = $this->getUsersSummary($users);

            $data = [
                'users' => $users,
                'summary' => $summary
            ];

            return $this->response->setJSON([
                'success' => true,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Users reports error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load users data'
            ]);
        }
    }

    /**
     * Get financial reports data
     */
    public function financial()
    {
        try {
            $filters = $this->getFilters();

            // Get financial data
            $financial = $this->getFinancialData($filters);

            // Get summary
            $summary = $this->getFinancialSummary($financial);

            $data = [
                'by_type' => $financial,
                'summary' => $summary
            ];

            return $this->response->setJSON([
                'success' => true,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Financial reports error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load financial data'
            ]);
        }
    }

    /**
     * Export all reports data
     */
    public function exportAll()
    {
        try {
            $filters = $this->getFilters();
            $format = $this->request->getGet('format') ?? 'csv';

            // Get all data
            $data = [
                'overview' => $this->getOverviewSummary($filters),
                'properties' => $this->getPropertiesData($filters),
                'assessments' => $this->getAssessmentsData($filters),
                'transactions' => $this->getTransactionsData($filters),
                'appointments' => $this->getAppointmentsData($filters),
                'users' => $this->getUsersData($filters),
                'financial' => $this->getFinancialData($filters)
            ];

            if ($format === 'pdf') {
                return $this->exportAsPDF($data);
            } else {
                return $this->exportAsCSV($data);
            }

        } catch (\Exception $e) {
            log_message('error', 'Export all reports error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to export reports'
            ]);
        }
    }

    /**
     * Export chart data
     */
    public function exportChart()
    {
        try {
            $chartId = $this->request->getGet('chart');
            $filters = $this->getFilters();
            $format = $this->request->getGet('format') ?? 'csv';

            $data = $this->getChartData($chartId, $filters);

            if ($format === 'pdf') {
                return $this->exportChartAsPDF($chartId, $data);
            } else {
                return $this->exportChartAsCSV($chartId, $data);
            }

        } catch (\Exception $e) {
            log_message('error', 'Export chart error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to export chart data'
            ]);
        }
    }

    /**
     * Export table data
     */
    public function exportTable()
    {
        try {
            $tableId = $this->request->getGet('table');
            $filters = $this->getFilters();
            $format = $this->request->getGet('format') ?? 'csv';

            $data = $this->getTableData($tableId, $filters);

            if ($format === 'pdf') {
                return $this->exportTableAsPDF($tableId, $data);
            } else {
                return $this->exportTableAsCSV($tableId, $data);
            }

        } catch (\Exception $e) {
            log_message('error', 'Export table error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to export table data'
            ]);
        }
    }

    /**
     * Get filters from request
     */
    private function getFilters()
    {
        $input = $this->request->getJSON(true) ?? [];

        $filters = [
            'dateRange' => $input['dateRange'] ?? 'month',
            'fromDate' => $input['fromDate'] ?? null,
            'toDate' => $input['toDate'] ?? null,
            'assessor' => $input['assessor'] ?? null,
            'propertyType' => $input['propertyType'] ?? null
        ];

        // Set default date range if not provided
        if (!$filters['fromDate'] || !$filters['toDate']) {
            $dateRange = $this->getDateRange($filters['dateRange']);
            $filters['fromDate'] = $dateRange['from'];
            $filters['toDate'] = $dateRange['to'];
        }

        return $filters;
    }

    /**
     * Get date range based on selection
     */
    private function getDateRange($range)
    {
        $today = date('Y-m-d');
        $from = $today;

        switch ($range) {
            case 'today':
                $from = $today;
                break;
            case 'week':
                $from = date('Y-m-d', strtotime('-1 week'));
                break;
            case 'month':
                $from = date('Y-m-d', strtotime('-1 month'));
                break;
            case 'quarter':
                $from = date('Y-m-d', strtotime('-3 months'));
                break;
            case 'year':
                $from = date('Y-m-d', strtotime('-1 year'));
                break;
            default:
                $from = date('Y-m-d', strtotime('-1 month'));
        }

        return [
            'from' => $from,
            'to' => $today
        ];
    }

    /**
     * Count rows in a table within a date range.
     */
    private function countInRange(string $table, string $dateColumn, array $filters, callable $where = null): int
    {
        $db = \Config\Database::connect();
        $builder = $db->table($table);
        if (!empty($filters['fromDate']) && !empty($filters['toDate'])) {
            $toDateEnd = $filters['toDate'] . ' 23:59:59';
            $builder->where("{$dateColumn} >=", $filters['fromDate'])
                ->where("{$dateColumn} <=", $toDateEnd);
        }
        if ($where) {
            $where($builder);
        }
        return (int) $builder->countAllResults();
    }

    /**
     * Sum a column for rows in a table within a date range.
     */
    private function sumInRange(string $table, string $sumColumn, string $dateColumn, array $filters, callable $where = null): float
    {
        $db = \Config\Database::connect();
        $builder = $db->table($table)->selectSum($sumColumn, 'sum_value');
        if (!empty($filters['fromDate']) && !empty($filters['toDate'])) {
            $toDateEnd = $filters['toDate'] . ' 23:59:59';
            $builder->where("{$dateColumn} >=", $filters['fromDate'])
                ->where("{$dateColumn} <=", $toDateEnd);
        }
        if ($where) {
            $where($builder);
        }
        $row = $builder->get()->getRow();
        return (float) ($row->sum_value ?? 0);
    }

    /**
     * Get overview summary data
     */
    private function getOverviewSummary($filters)
    {
        $db = \Config\Database::connect();

        // Use fresh builders to avoid state bleed between queries
        $totalProperties = $db->table('properties')->countAllResults();

        // Total assessments (respect optional assessor filter and date range when provided)
        $assessmentsBuilder = $db->table('assessments');
        if (!empty($filters['assessor'])) {
            $assessmentsBuilder
                ->join('transactions', 'transactions.id = assessments.transaction_id', 'left')
                ->where('transactions.assigned_to', $filters['assessor']);
        }
        if (!empty($filters['fromDate']) && !empty($filters['toDate'])) {
            $toDateEnd = $filters['toDate'] . ' 23:59:59';
            $assessmentsBuilder
                ->where('assessments.created_at >=', $filters['fromDate'])
                ->where('assessments.created_at <=', $toDateEnd);
        }
        $totalAssessments = $assessmentsBuilder->countAllResults();

        // Total transactions (transactions table only)
        $totalTransactions = $db->table('transactions')->countAllResults();

        // Total assessed value from assessments table
        $totalAssessedValue = (float) ($db->table('assessments')->selectSum('assessed_value')->get()->getRow()->assessed_value ?? 0);

        // Active owner users (role = 'owner' and status = 'active')
        $activeUsers = $db->table('users')->where('role', 'owner')->where('status', 'active')->countAllResults();

        // We no longer expose combined pending tasks.

        // Additional comprehensive counts
        $totalApplications = $db->table('applications')->countAllResults();
        $totalAppointments = $db->table('appointments')->countAllResults();
        $totalDocuments = $db->table('documents')->countAllResults();
        $totalNotifications = $db->table('notifications')->countAllResults();
        $totalMessages = $db->table('messages')->countAllResults();
        $totalConversations = $db->table('conversations')->countAllResults();
        $totalParcels = $db->table('parcels')->countAllResults();
        $totalPropertyImages = $db->table('property_images')->countAllResults();

        // Financial totals
        $totalMarketValue = (float) ($db->table('assessments')->selectSum('market_value')->get()->getRow()->market_value ?? 0);

        $totalLandValue = (float) ($db->table('assessments')->selectSum('land_value')->get()->getRow()->land_value ?? 0);

        $totalImprovementValue = (float) ($db->table('assessments')->selectSum('improvement_value')->get()->getRow()->improvement_value ?? 0);

        return [
            'total_properties' => $totalProperties,
            'total_assessments' => $totalAssessments,
            'total_transactions' => $totalTransactions,
            'total_assessed_value' => $totalAssessedValue,
            'total_market_value' => $totalMarketValue,
            'total_land_value' => $totalLandValue,
            'total_improvement_value' => $totalImprovementValue,
            'active_users' => $activeUsers,
            // Keep total_applications in summary for KPI; pending_tasks removed from KPI
            'total_applications' => $totalApplications,
            'total_appointments' => $totalAppointments,
            'total_documents' => $totalDocuments,
            'total_notifications' => $totalNotifications,
            'total_messages' => $totalMessages,
            'total_conversations' => $totalConversations,
            'total_parcels' => $totalParcels,
            'total_property_images' => $totalPropertyImages
        ];
    }

    /**
     * Get overview changes data
     */
    private function getOverviewChanges($filters)
    {
        $previousPeriod = $this->getPreviousPeriod($filters);

        // Current period metrics (date-bound)
        $current = [
            'total_properties' => $this->countInRange('properties', 'created_at', $filters),
            'total_transactions' => $this->countInRange('transactions', 'created_at', $filters),
            'total_applications' => $this->countInRange('applications', 'created_at', $filters),
            'total_documents' => $this->countInRange('documents', 'created_at', $filters),
            'active_users' => $this->countInRange('users', 'created_at', $filters, function ($b) {
                $b->where('status', 'active');
            }),
            'total_assessed_value' => $this->sumInRange('assessments', 'assessed_value', 'created_at', $filters)
        ];

        // Previous period metrics
        $previous = [
            'total_properties' => $this->countInRange('properties', 'created_at', $previousPeriod),
            'total_transactions' => $this->countInRange('transactions', 'created_at', $previousPeriod),
            'total_applications' => $this->countInRange('applications', 'created_at', $previousPeriod),
            'total_documents' => $this->countInRange('documents', 'created_at', $previousPeriod),
            'active_users' => $this->countInRange('users', 'created_at', $previousPeriod, function ($b) {
                $b->where('status', 'active');
            }),
            'total_assessed_value' => $this->sumInRange('assessments', 'assessed_value', 'created_at', $previousPeriod)
        ];

        // Compute percentage deltas
        $computeChange = function ($now, $prev) {
            if ($prev > 0)
                return (($now - $prev) / $prev) * 100;
            if ($now > 0)
                return 100; // from zero to some value
            return 0;
        };

        return [
            'total_properties_change' => $computeChange($current['total_properties'], $previous['total_properties']),
            'total_transactions_change' => $computeChange($current['total_transactions'], $previous['total_transactions']),
            'total_applications_change' => $computeChange($current['total_applications'], $previous['total_applications']),
            'total_documents_change' => $computeChange($current['total_documents'], $previous['total_documents']),
            'active_users_change' => $computeChange($current['active_users'], $previous['active_users']),
            'total_assessed_value_change' => $computeChange($current['total_assessed_value'], $previous['total_assessed_value'])
        ];
    }

    /**
     * Get previous period filters
     */
    private function getPreviousPeriod($filters)
    {
        $fromDate = new \DateTime($filters['fromDate']);
        $toDate = new \DateTime($filters['toDate']);
        $periodLength = $fromDate->diff($toDate)->days;

        $previousTo = $fromDate->modify('-1 day')->format('Y-m-d');
        $previousFrom = $fromDate->modify("-{$periodLength} days")->format('Y-m-d');

        return [
            'fromDate' => $previousFrom,
            'toDate' => $previousTo,
            'dateRange' => $filters['dateRange'],
            'assessor' => $filters['assessor'],
            'propertyType' => $filters['propertyType']
        ];
    }

    /**
     * Get overview charts data
     */
    private function getOverviewCharts($filters)
    {
        // Property types distribution
        $toDateEnd = $filters['toDate'] . ' 23:59:59';
        $propertyTypes = $this->propertyModel->select('property_type, COUNT(*) as count')
            ->where('created_at >=', $filters['fromDate'])
            ->where('created_at <=', $toDateEnd)
            ->groupBy('property_type')
            ->findAll();

        $propertyTypesChart = array_map(function ($item) {
            return [
                'label' => ucfirst($item['property_type']),
                'value' => (int) $item['count']
            ];
        }, $propertyTypes);

        // Assessment trends (monthly)
        $assessmentTrends = $this->assessmentModel->select('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->where('created_at >=', date('Y-m-d', strtotime('-12 months')))
            ->groupBy('month')
            ->orderBy('month', 'ASC')
            ->findAll();

        $assessmentTrendsChart = array_map(function ($item) {
            return [
                'label' => date('M Y', strtotime($item['month'] . '-01')),
                'value' => (int) $item['count']
            ];
        }, $assessmentTrends);

        // Transaction status
        $transactionStatus = $this->transactionModel->select('status, COUNT(*) as count')
            ->where('created_at >=', $filters['fromDate'])
            ->where('created_at <=', $toDateEnd)
            ->groupBy('status')
            ->findAll();

        $transactionStatusChart = array_map(function ($item) {
            return [
                'label' => ucfirst($item['status']),
                'value' => (int) $item['count']
            ];
        }, $transactionStatus);

        // Geographic distribution (top 10 barangays)
        $geographicDistribution = $this->propertyModel->select('barangay, COUNT(*) as count')
            ->where('created_at >=', $filters['fromDate'])
            ->where('created_at <=', $toDateEnd)
            ->where('barangay IS NOT NULL')
            ->groupBy('barangay')
            ->orderBy('count', 'DESC')
            ->limit(10)
            ->findAll();

        $geographicDistributionChart = array_map(function ($item) {
            return [
                'label' => $item['barangay'],
                'value' => (int) $item['count']
            ];
        }, $geographicDistribution);

        return [
            'property_types' => $propertyTypesChart,
            'assessment_trends' => $assessmentTrendsChart,
            'transaction_status' => $transactionStatusChart,
            'geographic_distribution' => $geographicDistributionChart
        ];
    }

    /**
     * Get recent activity data
     */
    private function getRecentActivity($filters)
    {
        $toDateEnd = $filters['toDate'] . ' 23:59:59';
        $activities = $this->auditLogModel->select('audit_logs.*, users.firstname, users.lastname')
            ->join('users', 'users.user_id = audit_logs.user_id', 'left')
            ->where('audit_logs.created_at >=', $filters['fromDate'])
            ->where('audit_logs.created_at <=', $toDateEnd)
            ->orderBy('audit_logs.created_at', 'DESC')
            ->limit(20)
            ->findAll();

        $activityList = array_map(function ($activity) {
            return [
                'created_at' => $activity['created_at'],
                'type' => $activity['action'],
                'description' => ucfirst($activity['action']) . ' ' . $activity['table_name'],
                'user_name' => trim(($activity['firstname'] ?? '') . ' ' . ($activity['lastname'] ?? '')),
                'status' => 'completed'
            ];
        }, $activities);

        // Fallback: synthesize recent activity from assessments and transactions if audit logs are empty
        if (empty($activityList)) {
            // Recent transactions
            $recentTransactions = $this->transactionModel->select('transactions.transaction_code, transactions.transaction_type, transactions.status, transactions.created_at, u.firstname, u.lastname')
                ->join('users u', 'u.user_id = transactions.assigned_to', 'left')
                ->where('transactions.created_at >=', $filters['fromDate'])
                ->where('transactions.created_at <=', $toDateEnd)
                ->orderBy('transactions.created_at', 'DESC')
                ->limit(10)
                ->findAll();

            foreach ($recentTransactions as $t) {
                $activityList[] = [
                    'created_at' => $t['created_at'],
                    'type' => 'Transaction',
                    'description' => trim(($t['transaction_code'] ? ($t['transaction_code'] . ' - ') : '') . ($t['transaction_type'] ?? 'Transaction')),
                    'user_name' => trim(($t['firstname'] ?? '') . ' ' . ($t['lastname'] ?? '')),
                    'status' => $t['status'] ?? 'pending'
                ];
            }

            // Recent assessments
            $recentAssessments = $this->assessmentModel->select('assessments.status, assessments.created_at, p.full_address, ua.firstname, ua.lastname')
                ->join('properties p', 'p.id = assessments.property_id', 'left')
                ->join('transactions t', 't.id = assessments.transaction_id', 'left')
                ->join('users ua', 'ua.user_id = t.assigned_to', 'left')
                ->where('assessments.created_at >=', $filters['fromDate'])
                ->where('assessments.created_at <=', $toDateEnd)
                ->orderBy('assessments.created_at', 'DESC')
                ->limit(10)
                ->findAll();

            foreach ($recentAssessments as $a) {
                $activityList[] = [
                    'created_at' => $a['created_at'],
                    'type' => 'Assessment',
                    'description' => 'Assessment for ' . ($a['full_address'] ?? 'property'),
                    'user_name' => trim(($a['firstname'] ?? '') . ' ' . ($a['lastname'] ?? '')),
                    'status' => $a['status'] ?? 'completed'
                ];
            }

            // Sort combined list by date desc and cap to 20
            usort($activityList, function ($x, $y) {
                return strtotime($y['created_at']) <=> strtotime($x['created_at']);
            });
            $activityList = array_slice($activityList, 0, 20);
        }

        return $activityList;
    }

    /**
     * Get properties data
     */
    private function getPropertiesData($filters)
    {
        $toDateEnd = $filters['toDate'] . ' 23:59:59';
        $builder = $this->propertyModel->select('properties.*, users.firstname, users.lastname')
            ->join('users', 'users.user_id = properties.user_id', 'left')
            ->where('properties.created_at >=', $filters['fromDate'])
            ->where('properties.created_at <=', $toDateEnd);

        if ($filters['propertyType']) {
            $builder->where('properties.property_type', $filters['propertyType']);
        }

        $properties = $builder->orderBy('properties.created_at', 'DESC')
            ->limit(100)
            ->findAll();

        return array_map(function ($property) {
            return [
                'id' => $property['id'],
                'property_type' => $property['property_type'],
                'full_address' => $property['full_address'],
                'owner_name' => trim($property['firstname'] . ' ' . $property['lastname']),
                'assessed_value' => $property['assessed_value'] ?? 0,
                'status' => $property['status'],
                'updated_at' => $property['updated_at']
            ];
        }, $properties);
    }

    /**
     * Get properties summary
     */
    private function getPropertiesSummary($properties)
    {
        $byType = array_count_values(array_column($properties, 'property_type'));
        $byStatus = array_count_values(array_column($properties, 'status'));

        return [
            'by_type' => count($byType),
            'by_status' => count($byStatus)
        ];
    }

    /**
     * Get assessments data
     */
    private function getAssessmentsData($filters)
    {
        $toDateEnd = $filters['toDate'] . ' 23:59:59';
        $builder = $this->assessmentModel->select('assessments.*, properties.full_address as property_address, users.firstname, users.lastname')
            ->join('properties', 'properties.id = assessments.property_id', 'left')
            ->join('transactions', 'transactions.id = assessments.transaction_id', 'left')
            ->join('users', 'users.user_id = transactions.assigned_to', 'left')
            ->where('assessments.created_at >=', $filters['fromDate'])
            ->where('assessments.created_at <=', $toDateEnd);

        if ($filters['assessor']) {
            $builder->where('transactions.assigned_to', $filters['assessor']);
        }

        $assessments = $builder->orderBy('assessments.created_at', 'DESC')
            ->limit(100)
            ->findAll();

        return array_map(function ($assessment) {
            return [
                'id' => $assessment['id'],
                'property_address' => $assessment['property_address'],
                'assessor_name' => trim($assessment['firstname'] . ' ' . $assessment['lastname']),
                'market_value' => $assessment['market_value'] ?? 0,
                'assessed_value' => $assessment['assessed_value'] ?? 0,
                'status' => $assessment['status'],
                'assessment_date' => $assessment['assessment_date']
            ];
        }, $assessments);
    }

    /**
     * Get assessments summary
     */
    private function getAssessmentsSummary($assessments)
    {
        $byStatus = array_count_values(array_column($assessments, 'status'));

        // Calculate average assessment time (simplified)
        $averageTime = 7; // Default 7 days

        return [
            'by_status' => count($byStatus),
            'average_time' => $averageTime
        ];
    }

    /**
     * Get transactions data
     */
    private function getTransactionsData($filters)
    {
        $toDateEnd = $filters['toDate'] . ' 23:59:59';
        $builder = $this->transactionModel->select('transactions.*, users.firstname, users.lastname')
            ->join('users', 'users.user_id = transactions.assigned_to', 'left')
            ->where('transactions.created_at >=', $filters['fromDate'])
            ->where('transactions.created_at <=', $toDateEnd);

        if ($filters['assessor']) {
            $builder->where('transactions.assigned_to', $filters['assessor']);
        }

        $transactions = $builder->orderBy('transactions.created_at', 'DESC')
            ->limit(100)
            ->findAll();

        return array_map(function ($transaction) {
            return [
                'transaction_code' => $transaction['transaction_code'],
                'transaction_type' => $transaction['transaction_type'],
                'owner_name' => $transaction['owner_name'],
                'assessor_name' => trim($transaction['firstname'] . ' ' . $transaction['lastname']),
                'priority' => $transaction['priority'],
                'status' => $transaction['status'],
                'created_at' => $transaction['created_at']
            ];
        }, $transactions);
    }

    /**
     * Get transactions summary
     */
    private function getTransactionsSummary($transactions)
    {
        $byStatus = array_count_values(array_column($transactions, 'status'));

        // Calculate average processing time (simplified)
        $averageTime = 5; // Default 5 days

        return [
            'by_status' => count($byStatus),
            'average_time' => $averageTime
        ];
    }

    /**
     * Get appointments data
     */
    private function getAppointmentsData($filters)
    {
        $toDateEnd = $filters['toDate'] . ' 23:59:59';
        $builder = $this->appointmentModel->select('appointments.*, client.firstname as client_firstname, client.lastname as client_lastname, assessor.firstname as assessor_firstname, assessor.lastname as assessor_lastname')
            ->join('users as client', 'client.user_id = appointments.user_id', 'left')
            ->join('users as assessor', 'assessor.user_id = appointments.assigned_to', 'left')
            ->where('appointments.created_at >=', $filters['fromDate'])
            ->where('appointments.created_at <=', $toDateEnd);

        if ($filters['assessor']) {
            $builder->where('appointments.assigned_to', $filters['assessor']);
        }

        $appointments = $builder->orderBy('appointments.created_at', 'DESC')
            ->limit(100)
            ->findAll();

        return array_map(function ($appointment) {
            return [
                'id' => $appointment['id'],
                'appointment_date' => $appointment['appointment_date'],
                'appointment_time' => $appointment['appointment_time'],
                'client_name' => trim($appointment['client_firstname'] . ' ' . $appointment['client_lastname']),
                'assessor_name' => trim($appointment['assessor_firstname'] . ' ' . $appointment['assessor_lastname']),
                'appointment_type' => $appointment['appointment_type'],
                'status' => $appointment['status'],
                'notes' => $appointment['notes']
            ];
        }, $appointments);
    }

    /**
     * Get appointments summary
     */
    private function getAppointmentsSummary($appointments)
    {
        $byStatus = array_count_values(array_column($appointments, 'status'));

        // Calculate no-show rate
        $totalAppointments = count($appointments);
        $noShows = isset($byStatus['no_show']) ? $byStatus['no_show'] : 0;
        $noShowRate = $totalAppointments > 0 ? ($noShows / $totalAppointments) * 100 : 0;

        return [
            'by_status' => count($byStatus),
            'no_show_rate' => $noShowRate
        ];
    }

    /**
     * Get users data
     */
    private function getUsersData($filters)
    {
        $toDateEnd = $filters['toDate'] . ' 23:59:59';
        $users = $this->userModel->where('created_at >=', $filters['fromDate'])
            ->where('created_at <=', $toDateEnd)
            ->orderBy('created_at', 'DESC')
            ->limit(100)
            ->findAll();

        return array_map(function ($user) {
            return [
                'user_id' => $user['user_id'],
                'full_name' => trim($user['firstname'] . ' ' . $user['lastname']),
                'role' => $user['role'],
                'department' => $user['department'],
                'last_login' => $user['updated_at'],
                'status' => $user['status'],
                'activity_count' => 0 // Would need to calculate from audit logs
            ];
        }, $users);
    }

    /**
     * Get users summary
     */
    private function getUsersSummary($users)
    {
        $byRole = array_count_values(array_column($users, 'role'));

        // Active users count (updated within 30 days)
        $activeCount = $this->userModel->where('updated_at >=', date('Y-m-d', strtotime('-30 days')))
            ->countAllResults(false);

        return [
            'by_role' => count($byRole),
            'active_count' => $activeCount
        ];
    }

    /**
     * Get financial data
     */
    private function getFinancialData($filters)
    {
        $toDateEnd = $filters['toDate'] . ' 23:59:59';
        $financial = $this->assessmentModel->select('properties.property_type, COUNT(assessments.id) as count, SUM(assessments.market_value) as total_market_value, SUM(assessments.assessed_value) as total_assessed_value, AVG(assessments.assessed_value / assessments.market_value * 100) as average_assessment_level, AVG(assessments.market_value) as average_market_value')
            ->join('properties', 'properties.id = assessments.property_id')
            ->where('assessments.created_at >=', $filters['fromDate'])
            ->where('assessments.created_at <=', $toDateEnd)
            ->groupBy('properties.property_type')
            ->findAll();

        return array_map(function ($item) {
            return [
                'property_type' => ucfirst($item['property_type']),
                'count' => (int) $item['count'],
                'total_market_value' => (float) $item['total_market_value'],
                'total_assessed_value' => (float) $item['total_assessed_value'],
                'average_assessment_level' => (float) $item['average_assessment_level'],
                'average_market_value' => (float) $item['average_market_value']
            ];
        }, $financial);
    }

    /**
     * Get financial summary
     */
    private function getFinancialSummary($financial)
    {
        $totalAssessedValue = array_sum(array_column($financial, 'total_assessed_value'));
        $totalMarketValue = array_sum(array_column($financial, 'total_market_value'));
        $averageAssessmentLevel = $totalMarketValue > 0 ? ($totalAssessedValue / $totalMarketValue) * 100 : 0;

        return [
            'total_assessed_value' => $totalAssessedValue,
            'total_market_value' => $totalMarketValue,
            'average_assessment_level' => $averageAssessmentLevel
        ];
    }

    /**
     * Get chart data for export
     */
    private function getChartData($chartId, $filters)
    {
        // Reuse overview chart builders to avoid duplication
        $charts = $this->getOverviewCharts($filters);
        switch ($chartId) {
            case 'propertyTypes':
                return $charts['property_types'] ?? [];
            case 'assessmentTrends':
                return $charts['assessment_trends'] ?? [];
            case 'transactionStatus':
                return $charts['transaction_status'] ?? [];
            case 'geographicDistribution':
                return $charts['geographic_distribution'] ?? [];
            default:
                return [];
        }
    }

    /**
     * Get table data for export
     */
    private function getTableData($tableId, $filters)
    {
        switch ($tableId) {
            case 'recentActivity':
                return $this->getRecentActivityData($filters);
            case 'properties':
                return $this->getPropertiesData($filters);
            case 'assessments':
                return $this->getAssessmentsData($filters);
            case 'transactions':
                return $this->getTransactionsData($filters);
            case 'appointments':
                return $this->getAppointmentsData($filters);
            case 'users':
                return $this->getUsersData($filters);
            case 'financial':
                return $this->getFinancialData($filters);
            default:
                return [];
        }
    }

    /**
     * Export data as CSV
     */
    private function exportAsCSV($data)
    {
        $csv = "Report Type,Data\n";

        foreach ($data as $type => $typeData) {
            $csv .= "$type," . json_encode($typeData) . "\n";
        }

        $this->response->setHeader('Content-Type', 'text/csv');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="reports_export_' . date('Y-m-d_H-i-s') . '.csv"');

        return $this->response->setBody($csv);
    }

    /**
     * Export data as PDF
     */
    private function exportAsPDF($data)
    {
        // Simple PDF export - in production, use a proper PDF library like TCPDF or DomPDF
        $html = "<h1>Reports Export</h1><p>Generated on: " . date('Y-m-d H:i:s') . "</p>";

        foreach ($data as $type => $typeData) {
            $html .= "<h2>" . ucfirst($type) . " Report</h2>";
            $html .= "<pre>" . print_r($typeData, true) . "</pre>";
        }

        $this->response->setHeader('Content-Type', 'application/pdf');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="reports_export_' . date('Y-m-d_H-i-s') . '.pdf"');

        return $this->response->setBody($html);
    }

    /**
     * Export chart data as CSV
     */
    private function exportChartAsCSV($chartId, $data)
    {
        $csv = "Chart: $chartId\n";
        $csv .= "Data\n";

        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $csv .= "$key,$value\n";
            }
        }

        $this->response->setHeader('Content-Type', 'text/csv');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="chart_export_' . $chartId . '_' . date('Y-m-d_H-i-s') . '.csv"');

        return $this->response->setBody($csv);
    }

    /**
     * Export chart data as PDF
     */
    private function exportChartAsPDF($chartId, $data)
    {
        $html = "<h1>Chart Export: " . ucfirst($chartId) . "</h1>";
        $html .= "<p>Generated on: " . date('Y-m-d H:i:s') . "</p>";
        $html .= "<pre>" . print_r($data, true) . "</pre>";

        $this->response->setHeader('Content-Type', 'application/pdf');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="chart_export_' . $chartId . '_' . date('Y-m-d_H-i-s') . '.pdf"');

        return $this->response->setBody($html);
    }

    /**
     * Export table data as CSV
     */
    private function exportTableAsCSV($tableId, $data)
    {
        $csv = "Table: $tableId\n";

        if (!empty($data) && is_array($data)) {
            // Get headers from first row
            $headers = array_keys($data[0]);
            $csv .= implode(',', $headers) . "\n";

            // Add data rows
            foreach ($data as $row) {
                $csv .= implode(',', array_values($row)) . "\n";
            }
        }

        $this->response->setHeader('Content-Type', 'text/csv');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="table_export_' . $tableId . '_' . date('Y-m-d_H-i-s') . '.csv"');

        return $this->response->setBody($csv);
    }

    /**
     * Export table data as PDF
     */
    private function exportTableAsPDF($tableId, $data)
    {
        $html = "<h1>Table Export: " . ucfirst($tableId) . "</h1>";
        $html .= "<p>Generated on: " . date('Y-m-d H:i:s') . "</p>";

        if (!empty($data) && is_array($data)) {
            $html .= "<table border='1'><tr>";

            // Add headers
            $headers = array_keys($data[0]);
            foreach ($headers as $header) {
                $html .= "<th>" . ucfirst($header) . "</th>";
            }
            $html .= "</tr>";

            // Add data rows
            foreach ($data as $row) {
                $html .= "<tr>";
                foreach ($row as $cell) {
                    $html .= "<td>" . htmlspecialchars($cell) . "</td>";
                }
                $html .= "</tr>";
            }
            $html .= "</table>";
        }

        $this->response->setHeader('Content-Type', 'application/pdf');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="table_export_' . $tableId . '_' . date('Y-m-d_H-i-s') . '.pdf"');

        return $this->response->setBody($html);
    }

    /**
     * Get recent activity data
     */
    private function getRecentActivityData($filters)
    {
        try {
            // Get recent assessments
            $assessments = $this->assessmentModel
                ->select('assessments.*, properties.property_type, properties.owner_name, users.firstname, users.lastname')
                ->join('properties', 'properties.id = assessments.property_id')
                ->join('users', 'users.id = assessments.assessor_id')
                ->where('assessments.created_at >=', $filters['fromDate'])
                ->where('assessments.created_at <=', $filters['toDate'])
                ->orderBy('assessments.created_at', 'DESC')
                ->limit(50)
                ->findAll();

            $activities = [];
            foreach ($assessments as $assessment) {
                $activities[] = [
                    'date' => date('Y-m-d H:i:s', strtotime($assessment['created_at'])),
                    'type' => 'Assessment',
                    'description' => 'Assessment for ' . $assessment['property_type'] . ' property',
                    'user' => $assessment['firstname'] . ' ' . $assessment['lastname'],
                    'status' => $assessment['status']
                ];
            }

            return $activities;
        } catch (\Exception $e) {
            log_message('error', 'Recent activity error: ' . $e->getMessage());
            return [];
        }
    }
}
