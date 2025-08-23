<?php

namespace App\Controllers;

use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Files\File;
use App\Models\DocumentModel;
use App\Models\UserModel;
use App\Models\TransactionModel;
use App\Models\NotificationModel;

class Documents extends BaseController
{
    use ResponseTrait;

    protected $helpers = ['auth', 'form'];
    protected $documentModel;
    protected $userModel;
    protected $transactionModel;
    protected $notificationModel;
    protected $session;
    protected $uploadPath;

    public function __construct()
    {
        $this->documentModel = new DocumentModel();
        $this->userModel = new UserModel();
        $this->transactionModel = new TransactionModel();
        $this->notificationModel = new NotificationModel();
        $this->session = \Config\Services::session();
        $this->uploadPath = WRITEPATH . 'uploads/documents/';

        // Create upload directory if it doesn't exist
        if (!is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0777, true);
        }
    }

    /**
     * List documents for the current user
     */
    public function list()
    {
        if (!$this->session->get('logged_in')) {
            return $this->failUnauthorized('Not logged in');
        }

        $userId = $this->session->get('user_id');
        $documents = $this->documentModel->where('user_id', $userId)->findAll();

        return $this->respond([
            'status' => 'success',
            'data' => $documents
        ]);
    }

    /**
     * Filter documents based on criteria
     */
    public function filter()
    {
        if (!$this->session->get('logged_in')) {
            return $this->failUnauthorized('Not logged in');
        }

        $search = $this->request->getGet('search');
        $type = $this->request->getGet('type');
        $status = $this->request->getGet('status');
        $userId = $this->session->get('user_id');

        $query = $this->documentModel->where('user_id', $userId);

        if (!empty($search)) {
            $query->groupStart()
                ->like('document_name', $search)
                ->orLike('document_type', $search)
                ->groupEnd();
        }

        if (!empty($type)) {
            $query->where('document_type', $type);
        }

        if (!empty($status)) {
            $query->where('verification_status', $status);
        }

        $documents = $query->findAll();

        return $this->respond([
            'status' => 'success',
            'data' => $documents
        ]);
    }

    /**
     * Upload a new document
     */
    public function upload()
    {
        if (!$this->session->get('logged_in')) {
            return $this->failUnauthorized('Not logged in');
        }

        $rules = [
            'document_type' => 'required|in_list[tax_declaration,title,survey_plan,id_document,authorization_letter,other]',
            'document_name' => 'required|min_length[3]',
            'document_file' => 'uploaded[document_file]|max_size[document_file,5120]|ext_in[document_file,pdf,doc,docx,jpg,jpeg,png]'
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $file = $this->request->getFile('document_file');
        if (!$file->isValid()) {
            return $this->fail('Invalid file upload');
        }

        try {
            // Generate unique filename
            $newName = $file->getRandomName();
            $filePath = $this->uploadPath . $newName;

            // Move file
            $file->move($this->uploadPath, $newName);

            // Generate file hash
            $fileHash = hash_file('sha256', $filePath);

            // Check for duplicate
            if ($this->documentModel->where('file_hash', $fileHash)->first()) {
                unlink($filePath);
                return $this->fail('This document has already been uploaded');
            }

            $data = [
                'user_id' => $this->session->get('user_id'),
                'document_type' => $this->request->getPost('document_type'),
                'document_name' => $this->request->getPost('document_name'),
                'transaction_id' => $this->request->getPost('transaction_id'),
                'appointment_id' => $this->request->getPost('appointment_id'),
                'original_filename' => $file->getClientName(),
                'file_path' => 'documents/' . $newName,
                'file_size' => $file->getSize(),
                'file_type' => $file->getClientMimeType(),
                'file_hash' => $fileHash,
                'verification_status' => 'pending',
                'notes' => $this->request->getPost('notes'),
                'is_required' => $this->request->getPost('is_required') ?? 0,
                'is_public' => $this->request->getPost('is_public') ?? 0
            ];

            $this->documentModel->insert($data);

            return $this->respondCreated([
                'status' => 'success',
                'message' => 'Document uploaded successfully',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Document upload error: ' . $e->getMessage());
            return $this->fail('Upload failed: ' . $e->getMessage());
        }
    }

    /**
     * View document details
     */
    public function view($id)
    {
        if (!$this->session->get('logged_in')) {
            return $this->failUnauthorized('Not logged in');
        }

        $userId = $this->session->get('user_id');
        $document = $this->documentModel->where('user_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$document) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Document not found'
            ]);
        }

        try {
            // Your document retrieval logic here
            if (!empty($document['file_path'])) {
                $document['preview_url'] = base_url("owner/documents/serve/{$document['id']}");
            }

            return $this->response->setJSON([
                'status' => 'success',
                'data' => $document
            ]);

            // Ensure preview_url is properly formatted
            if (!empty($document['file_path'])) {
                // Option 1: Direct file serving
                $document['preview_url'] = base_url("owner/documents/serve/{$document['id']}");

                // Option 2: If files are in public directory
                // $document['preview_url'] = base_url("uploads/documents/" . $document['file_name']);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'data' => $document
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Document view error: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to load document'
            ]);
        }
    }
    public function serve($documentId = null)
    {
        if (!$documentId) {
            return $this->response->setStatusCode(404)->setBody('Document not found');
        }

        try {
            $documentModel = new \App\Models\DocumentModel();
            $document = $documentModel->find($documentId);

            if (!$document) {
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Document not found');
            }

            // Build file path from stored relative path
            $filePath = $this->resolveAbsolutePathFromDocument($document);

            if (!$filePath || !file_exists($filePath)) {
                return $this->response->setStatusCode(404)->setBody('File not found');
            }

            // Set appropriate headers
            // Harmonize file_path if we found a better canonical location
            try {
                $relativePath = ltrim($document['file_path'] ?? '', '/');
                $basename = basename($relativePath);
                $canonicalRel = null;
                $publicDocs = FCPATH . 'documents/' . $basename;
                $writableDocs = WRITEPATH . 'uploads/documents/' . $basename;
                if (is_file($writableDocs)) {
                    $canonicalRel = 'documents/' . $basename; // relative to writable/uploads
                } elseif (is_file($publicDocs)) {
                    $canonicalRel = 'documents/' . $basename; // keep same rel
                }
                if ($canonicalRel && ($document['file_path'] ?? '') !== $canonicalRel) {
                    $this->documentModel->update($documentId, ['file_path' => $canonicalRel]);
                }
            } catch (\Throwable $e) {
                // ignore
            }

            $mimeType = function_exists('mime_content_type') ? (mime_content_type($filePath) ?: 'application/octet-stream') : 'application/octet-stream';

            return $this->response
                ->setHeader('Content-Type', $mimeType)
                ->setHeader('Content-Length', filesize($filePath))
                ->setHeader('Content-Disposition', 'inline; filename="' . ($document['original_filename'] ?? $document['document_name'] ?? basename($filePath)) . '"')
                ->setBody(file_get_contents($filePath));

        } catch (\Exception $e) {
            log_message('error', 'Document serve error: ' . $e->getMessage());
            return $this->response->setStatusCode(404)->setBody('Document not found');
        }
    }

    private function resolveAbsolutePathFromDocument(array $document): ?string
    {
        $relativePath = ltrim($document['file_path'] ?? '', '/');
        $basename = basename($relativePath);
        $candidates = [
            WRITEPATH . 'uploads/' . $relativePath,
            WRITEPATH . $relativePath,
            WRITEPATH . 'uploads/documents/' . $basename,
            FCPATH . $relativePath,
            FCPATH . 'uploads/' . $relativePath,
            FCPATH . 'documents/' . $basename,
            FCPATH . 'asset/documents/' . $basename,
            ROOTPATH . $relativePath,
            ROOTPATH . 'documents/' . $basename,
            ROOTPATH . 'public/documents/' . $basename,
        ];
        foreach ($candidates as $c) {
            if (is_file($c))
                return $c;
        }
        return null;
    }

    public function convertToPdf($id)
    {
        if (!$this->session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setBody('Unauthorized');
        }
        $doc = $this->documentModel->find($id);
        if (!$doc)
            return $this->response->setStatusCode(404)->setBody('Document not found');
        $src = $this->resolveAbsolutePathFromDocument($doc);
        if (!$src)
            return $this->response->setStatusCode(404)->setBody('Source file not found');

        $ext = strtolower(pathinfo($src, PATHINFO_EXTENSION));
        $officeExts = ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'odt', 'ods', 'odp', 'rtf'];
        if (!in_array($ext, $officeExts, true)) {
            // Not an office file; just open raw
            return redirect()->to(base_url('owner/documents/serve/' . $id));
        }

        $outDir = WRITEPATH . 'converted/';
        if (!is_dir($outDir))
            @mkdir($outDir, 0777, true);
        $pdfPath = $outDir . pathinfo($src, PATHINFO_FILENAME) . '.pdf';

        if (!is_file($pdfPath)) {
            // Attempt conversion
            $cmd = 'soffice --headless --convert-to pdf --outdir ' . escapeshellarg($outDir) . ' ' . escapeshellarg($src);
            @exec($cmd, $o, $rc);
            // Fallback
            if (!is_file($pdfPath)) {
                $cmd2 = 'lowriter --headless --convert-to pdf --outdir ' . escapeshellarg($outDir) . ' ' . escapeshellarg($src);
                @exec($cmd2, $o2, $rc2);
            }
            if (!is_file($pdfPath)) {
                return $this->response->setStatusCode(500)->setBody('Conversion failed. Please ensure LibreOffice is installed and in PATH.');
            }
        }

        // Open in PDF.js viewer if available
        $convertedUrl = base_url('owner/documents/converted/' . $id);
        $viewer = base_url('pdfjs/web/viewer.html');
        if ($viewer && strpos($viewer, 'undefined') === false) {
            $viewerUrl = $viewer . '?file=' . rawurlencode($convertedUrl);
            return redirect()->to($viewerUrl);
        }
        // Fallback: direct download/inline
        return redirect()->to($convertedUrl);
    }

    public function converted($id)
    {
        $doc = $this->documentModel->find($id);
        if (!$doc)
            return $this->response->setStatusCode(404)->setBody('Document not found');
        $src = $this->resolveAbsolutePathFromDocument($doc);
        if (!$src)
            return $this->response->setStatusCode(404)->setBody('Source file not found');
        $outDir = WRITEPATH . 'converted/';
        $pdfPath = $outDir . pathinfo($src, PATHINFO_FILENAME) . '.pdf';
        if (!is_file($pdfPath))
            return $this->response->setStatusCode(404)->setBody('Converted file not found');
        return $this->response->setHeader('Content-Type', 'application/pdf')->setBody(file_get_contents($pdfPath));
    }

    /**
     * Diagnostic endpoint to list candidate paths and existence for a document
     */
    public function debug($id)
    {
        if (!$this->session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }
        $doc = $this->documentModel->find($id);
        if (!$doc) {
            return $this->response->setJSON(['success' => false, 'message' => 'Document record not found']);
        }
        $rel = ltrim($doc['file_path'] ?? '', '/');
        $base = basename($rel);
        $candidates = [
            'WRITE/uploads/rel' => WRITEPATH . 'uploads/' . $rel,
            'WRITE/rel' => WRITEPATH . $rel,
            'WRITE/uploads/documents/base' => WRITEPATH . 'uploads/documents/' . $base,
            'PUBLIC/rel' => FCPATH . $rel,
            'PUBLIC/uploads/rel' => FCPATH . 'uploads/' . $rel,
            'PUBLIC/documents/base' => FCPATH . 'documents/' . $base,
            'PUBLIC/asset/documents/base' => FCPATH . 'asset/documents/' . $base,
            'ROOT/rel' => ROOTPATH . $rel,
            'ROOT/documents/base' => ROOTPATH . 'documents/' . $base,
            'ROOT/public/documents/base' => ROOTPATH . 'public/documents/' . $base,
        ];
        $results = [];
        foreach ($candidates as $key => $path) {
            $results[$key] = [
                'path' => $path,
                'exists' => is_file($path),
                'size' => is_file($path) ? filesize($path) : 0
            ];
        }
        return $this->response->setJSON([
            'success' => true,
            'document' => $doc,
            'candidates' => $results
        ]);
    }
    /**
     * Delete a document
     */
    public function delete($id)
    {
        if (!$this->session->get('logged_in')) {
            return $this->failUnauthorized('Not logged in');
        }

        $userId = $this->session->get('user_id');
        $document = $this->documentModel->where('user_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$document) {
            return $this->failNotFound('Document not found');
        }

        try {
            // Delete file
            $filePath = WRITEPATH . 'uploads/' . $document['file_path'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            $this->documentModel->delete($id);

            return $this->respondDeleted([
                'status' => 'success',
                'message' => 'Document deleted successfully'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Document deletion error: ' . $e->getMessage());
            return $this->fail('Delete failed: ' . $e->getMessage());
        }
    }

    /**
     * Download a document
     */
    public function download($id)
    {
        if (!$this->session->get('logged_in')) {
            return $this->failUnauthorized('Not logged in');
        }

        try {
            $document = $this->documentModel->find($id);
            if (!$document) {
                return $this->failNotFound('Document not found');
            }

            $filePath = WRITEPATH . 'uploads/' . $document['file_path'];
            if (!file_exists($filePath)) {
                return $this->failNotFound('File not found');
            }

            return $this->response->download($filePath, null)
                ->setFileName($document['original_filename']);

        } catch (\Exception $e) {
            log_message('error', 'Document download error: ' . $e->getMessage());
            return $this->fail('Download failed: ' . $e->getMessage());
        }
    }

    /**
     * Verify a document (admin only)
     */
    public function verify($id)
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'admin') {
            return $this->failUnauthorized('Not authorized');
        }

        try {
            $document = $this->documentModel->find($id);
            if (!$document) {
                return $this->failNotFound('Document not found');
            }

            $data = [
                'verification_status' => 'verified',
                'verified_by' => $this->session->get('user_id'),
                'verified_at' => date('Y-m-d H:i:s'),
                'notes' => $this->request->getPost('notes')
            ];

            $this->documentModel->update($id, $data);

            // Send notification to document owner
            $this->notificationModel->create(
                $document['user_id'],
                'Document Verified',
                'Your document "' . $document['document_name'] . '" has been verified.',
                'success'
            );

            return $this->respond([
                'status' => 'success',
                'message' => 'Document verified successfully'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Document verification error: ' . $e->getMessage());
            return $this->fail('Verification failed: ' . $e->getMessage());
        }
    }

    /**
     * Reject a document (admin only)
     */
    public function reject($id)
    {
        if (!$this->session->get('logged_in') || $this->session->get('role') !== 'admin') {
            return $this->failUnauthorized('Not authorized');
        }

        $reason = $this->request->getPost('reason');
        if (!$reason) {
            return $this->fail('Rejection reason is required');
        }

        try {
            $document = $this->documentModel->find($id);
            if (!$document) {
                return $this->failNotFound('Document not found');
            }

            $data = [
                'verification_status' => 'rejected',
                'rejection_reason' => $reason,
                'verified_by' => $this->session->get('user_id'),
                'verified_at' => date('Y-m-d H:i:s')
            ];

            $this->documentModel->update($id, $data);

            // Send notification to document owner
            $this->notificationModel->create(
                $document['user_id'],
                'Document Rejected',
                'Your document "' . $document['document_name'] . '" was rejected. Reason: ' . $reason,
                'error'
            );

            return $this->respond([
                'status' => 'success',
                'message' => 'Document rejected successfully'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Document rejection error: ' . $e->getMessage());
            return $this->fail('Rejection failed: ' . $e->getMessage());
        }
    }

    /**
     * Update/Edit a document
     */
    public function update($id)
    {
        if (!$this->session->get('logged_in')) {
            return $this->failUnauthorized('Not logged in');
        }

        $userId = $this->session->get('user_id');
        $document = $this->documentModel->where('user_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$document) {
            return $this->failNotFound('Document not found');
        }

        // Only allow editing of pending or rejected documents
        if (!in_array($document['verification_status'], ['pending', 'rejected'])) {
            return $this->fail('Document cannot be edited in current status');
        }

        $rules = [
            'document_type' => 'required|in_list[tax_declaration,title,survey_plan,id_document,authorization_letter,other]',
            'document_name' => 'required|min_length[3]'
        ];

        // Check if a new file was uploaded
        $file = $this->request->getFile('document_file');
        $hasNewFile = $file && $file->isValid();

        if ($hasNewFile) {
            $rules['document_file'] = 'max_size[document_file,10240]|ext_in[document_file,pdf,doc,docx,jpg,jpeg,png,xlsx,xls]';
        }

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        try {
            $updateData = [
                'document_type' => $this->request->getPost('document_type'),
                'document_name' => $this->request->getPost('document_name'),
                'notes' => $this->request->getPost('notes'),
                'is_public' => $this->request->getPost('is_public') ? 1 : 0,
                'property_id' => $this->request->getPost('related_property') ?: null,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // If new file uploaded, handle file replacement
            if ($hasNewFile) {
                // Delete old file
                $oldFilePath = WRITEPATH . 'uploads/' . $document['file_path'];
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }

                // Upload new file
                $newName = $file->getRandomName();
                $file->move($this->uploadPath, $newName);

                // Generate new file hash
                $newFilePath = $this->uploadPath . $newName;
                $fileHash = hash_file('sha256', $newFilePath);

                // Check for duplicate (excluding current document)
                $duplicate = $this->documentModel->where('file_hash', $fileHash)
                    ->where('id !=', $id)
                    ->first();
                if ($duplicate) {
                    unlink($newFilePath);
                    return $this->fail('This document has already been uploaded');
                }

                $updateData = array_merge($updateData, [
                    'original_filename' => $file->getClientName(),
                    'file_path' => 'documents/' . $newName,
                    'file_size' => $file->getSize(),
                    'file_type' => $file->getClientMimeType(),
                    'file_hash' => $fileHash,
                    'verification_status' => 'pending', // Reset to pending when file is changed
                    'verified_by' => null,
                    'verified_at' => null,
                    'rejection_reason' => null
                ]);
            } else {
                // If no new file, only reset status if it was rejected
                if ($document['verification_status'] === 'rejected') {
                    $updateData['verification_status'] = 'pending';
                    $updateData['rejection_reason'] = null;
                }
            }

            $this->documentModel->update($id, $updateData);

            // Create notification for status change
            if (isset($updateData['verification_status']) && $updateData['verification_status'] === 'pending') {
                $this->notificationModel->insert([
                    'user_id' => $userId,
                    'title' => 'Document Updated',
                    'message' => 'Your document "' . $updateData['document_name'] . '" has been updated and is pending verification.',
                    'type' => 'info',
                    'is_read' => 0,
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }

            return $this->respond([
                'success' => true,
                'message' => 'Document updated successfully',
                'data' => $updateData
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Document update error: ' . $e->getMessage());
            return $this->fail('Update failed: ' . $e->getMessage());
        }
    }

    /**
     * Edit document - get document data for editing
     */
    public function edit($id)
    {
        if (!$this->session->get('logged_in')) {
            return $this->failUnauthorized('Not logged in');
        }

        $userId = $this->session->get('user_id');
        $document = $this->documentModel->where('user_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$document) {
            return $this->failNotFound('Document not found');
        }

        // Only allow editing of pending or rejected documents
        if (!in_array($document['verification_status'], ['pending', 'rejected'])) {
            return $this->fail('Document cannot be edited in current status');
        }

        return $this->respond([
            'success' => true,
            'data' => $document
        ]);
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        return round($bytes / (1024 ** $pow), $precision) . ' ' . $units[$pow];
    }
}
