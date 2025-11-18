<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DocumentModel;
use App\Models\UserModel;
use App\Models\AuditLogModel;

class AssessorDocuments extends BaseController
{
    protected $documentModel;
    protected $userModel;
    protected $session;
    protected $db;
    protected $auditLogModel;

    public function __construct()
    {
        $this->documentModel = new DocumentModel();
        $this->userModel = new UserModel();
        $this->session = \Config\Services::session();
        $this->db = \Config\Database::connect();
        $this->auditLogModel = new AuditLogModel();
    }

    private function ensureAssessor()
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'assessor') {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }
        return null;
    }

    // GET /assessor/documents
    public function getDocuments()
    {
        if ($resp = $this->ensureAssessor()) {
            return $resp;
        }

        $limit = (int) ($this->request->getGet('limit') ?? 12);
        $page = (int) ($this->request->getGet('page') ?? 1);
        $status = trim($this->request->getGet('status') ?? '');
        $search = trim($this->request->getGet('search') ?? '');

        try {
            $base = $this->db->table('documents d')
                ->select('d.*, u.firstname, u.lastname, u.email, 
                          p.tax_declaration_no, p.property_type, p.street, p.barangay, p.city_municipality, p.province,
                          p.land_area, p.floor_area, p.status AS property_status')
                ->join('users u', 'u.user_id = d.user_id', 'left')
                ->join('properties p', 'p.id = d.property_id', 'left');

            if ($status !== '') {
                $base->where('d.verification_status', $status);
            }
            if ($search !== '') {
                $base->groupStart()
                    ->like('d.document_name', $search)
                    ->orLike('d.original_filename', $search)
                    ->orLike('p.tax_declaration_no', $search)
                    ->orLike('p.street', $search)
                    ->orLike('p.barangay', $search)
                    ->orLike('p.city_municipality', $search)
                    ->orLike("CONCAT(u.firstname, ' ', u.lastname)", $search)
                    ->orLike('u.firstname', $search)
                    ->orLike('u.lastname', $search)
                    ->groupEnd();
            }

            $countQuery = clone $base;
            $total = (int) ($countQuery->select('COUNT(*) as total_count')->get()->getRow('total_count') ?? 0);

            $rows = $base->orderBy('d.created_at', 'DESC')
                ->limit($limit, ($page - 1) * $limit)
                ->get()
                ->getResultArray();

            return $this->response->setJSON([
                'success' => true,
                'data' => $rows,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => max(1, (int) ceil($total / max(1, $limit))),
                    'total_items' => $total,
                    'items_per_page' => $limit,
                ]
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'AssessorDocuments::getDocuments error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load documents'
            ])->setStatusCode(500);
        }
    }

    // POST /assessor/document/verify
    public function verify()
    {
        if ($resp = $this->ensureAssessor()) {
            return $resp;
        }

        try {
            log_message('info', 'AssessorDocuments::verify called');
            $id = (int) $this->request->getPost('document_id');
            $verifiedBy = (int) $this->session->get('user_id');
            $notes = trim($this->request->getPost('notes') ?? '');

            if (!$id) {
                return $this->response->setJSON(['success' => false, 'message' => 'Document ID is required'])->setStatusCode(400);
            }

            $document = $this->db->table('documents')->select('id, verification_status')->where('id', $id)->get()->getRowArray();
            if (!$document) {
                return $this->response->setJSON(['success' => false, 'message' => 'Document not found'])->setStatusCode(404);
            }
            if (($document['verification_status'] ?? '') !== 'pending') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Document is not pending verification',
                    'current_status' => $document['verification_status'] ?? null
                ])->setStatusCode(400);
            }

            $user = $this->userModel->getUser($verifiedBy);
            if (!$user) {
                return $this->response->setJSON(['success' => false, 'message' => 'Invalid user'])->setStatusCode(400);
            }

            $ok = $this->documentModel->verifyDocument($id, $verifiedBy, $notes);

            // Fetch updated document details for UI refresh context
            $updated = $this->db->table('documents')->where('id', $id)->get()->getRowArray();

            if (!$ok) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to verify document',
                    'current_status' => $updated['verification_status'] ?? null
                ])->setStatusCode(500);
            }

            // Audit log
            try {
                $this->auditLogModel->logWithRequestContext(
                    (int) $verifiedBy,
                    'update',
                    'documents',
                    (int) $id,
                    null,
                    [
                        'verification_status' => 'verified',
                        'verified_by' => $verifiedBy,
                        'verified_at' => date('Y-m-d H:i:s'),
                        'notes' => $notes
                    ],
                    ['verification_status', 'verified_by', 'verified_at', 'notes'],
                    'Verified document (assessor portal)',
                    'medium',
                    'data_modification',
                    ['action' => 'document_verify']
                );
            } catch (\Throwable $e) {
                log_message('debug', 'Audit log (assessor verify) failed: ' . $e->getMessage());
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Document verified successfully',
                'document' => $updated
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'AssessorDocuments::verify error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to verify document'])->setStatusCode(500);
        }
    }

    // POST /assessor/document/reject
    public function reject()
    {
        if ($resp = $this->ensureAssessor()) {
            return $resp;
        }

        try {
            log_message('info', 'AssessorDocuments::reject called');
            $id = (int) $this->request->getPost('document_id');
            $verifiedBy = (int) $this->session->get('user_id');
            $reason = trim($this->request->getPost('reason') ?? '');

            if (!$id) {
                return $this->response->setJSON(['success' => false, 'message' => 'Document ID is required'])->setStatusCode(400);
            }
            if ($reason === '') {
                return $this->response->setJSON(['success' => false, 'message' => 'Rejection reason is required'])->setStatusCode(400);
            }

            $document = $this->db->table('documents')->select('id, verification_status')->where('id', $id)->get()->getRowArray();
            if (!$document) {
                return $this->response->setJSON(['success' => false, 'message' => 'Document not found'])->setStatusCode(404);
            }
            if (($document['verification_status'] ?? '') !== 'pending') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Document is not pending verification',
                    'current_status' => $document['verification_status'] ?? null
                ])->setStatusCode(400);
            }

            $user = $this->userModel->getUser($verifiedBy);
            if (!$user) {
                return $this->response->setJSON(['success' => false, 'message' => 'Invalid user'])->setStatusCode(400);
            }

            $ok = $this->documentModel->rejectDocument($id, $verifiedBy, $reason);

            $updated = $this->db->table('documents')->where('id', $id)->get()->getRowArray();

            if (!$ok) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to reject document',
                    'current_status' => $updated['verification_status'] ?? null
                ])->setStatusCode(500);
            }

            // Audit log
            try {
                $this->auditLogModel->logWithRequestContext(
                    (int) $verifiedBy,
                    'update',
                    'documents',
                    (int) $id,
                    null,
                    [
                        'verification_status' => 'rejected',
                        'rejection_reason' => $reason,
                        'verified_by' => $verifiedBy,
                        'verified_at' => date('Y-m-d H:i:s')
                    ],
                    ['verification_status', 'rejection_reason', 'verified_by', 'verified_at'],
                    'Rejected document (assessor portal)',
                    'medium',
                    'data_modification',
                    ['action' => 'document_reject']
                );
            } catch (\Throwable $e) {
                log_message('debug', 'Audit log (assessor reject) failed: ' . $e->getMessage());
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Document rejected successfully',
                'document' => $updated
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'AssessorDocuments::reject error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to reject document'])->setStatusCode(500);
        }
    }

    // GET /assessor/test-documents
    public function test()
    {
        if ($resp = $this->ensureAssessor()) {
            return $resp;
        }

        try {
            $tables = $this->db->listTables();
            $documentsTableExists = in_array('documents', $tables);

            $tableStructure = [];
            if ($documentsTableExists) {
                try {
                    $tableStructure = $this->db->getFieldNames('documents');
                } catch (\Throwable $e) {
                    $tableStructure = [];
                }
            }

            $totalDocuments = 0;
            $sampleDocuments = [];
            if ($documentsTableExists) {
                try {
                    $totalDocuments = $this->db->table('documents')->countAllResults();
                    $sampleDocuments = $this->db->table('documents')
                        ->select('id, document_name, original_filename, verification_status, created_at, user_id, document_type')
                        ->limit(5)
                        ->get()->getResultArray();
                } catch (\Throwable $e) {
                    $totalDocuments = 'Error: ' . $e->getMessage();
                }
            }

            $usersTableExists = in_array('users', $tables);
            $transactionsTableExists = in_array('transactions', $tables);

            $testQuery = null;
            if ($documentsTableExists && $usersTableExists) {
                try {
                    $testQuery = $this->db->table('documents d')
                        ->select('d.id, d.document_name, u.firstname, u.lastname')
                        ->join('users u', 'u.user_id = d.user_id', 'left')
                        ->limit(1)
                        ->get()->getResultArray();
                } catch (\Throwable $e) {
                    $testQuery = 'Error: ' . $e->getMessage();
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'documents_table_exists' => $documentsTableExists,
                    'table_structure' => $tableStructure,
                    'total_documents' => $totalDocuments,
                    'sample_documents' => $sampleDocuments,
                    'users_table_exists' => $usersTableExists,
                    'transactions_table_exists' => $transactionsTableExists,
                    'test_query_result' => $testQuery,
                    'available_tables' => $tables
                ]
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'AssessorDocuments::test error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Error: ' . $e->getMessage()])->setStatusCode(500);
        }
    }
}
