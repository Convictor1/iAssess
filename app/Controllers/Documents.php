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
                'property_id' => $this->request->getPost('property_id'),
                // 'appointment_id' removed per requirement
                'transaction_id' => $this->request->getPost('transaction_id'),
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
     * Bulk download multiple documents as a single ZIP.
     * Enhanced with better error handling and validation.
     */
    public function bulkDownload($idList = null)
    {
        if (!$this->session->get('logged_in')) {
            return $this->failUnauthorized('Not logged in');
        }

        try {
            // Extract and validate IDs from multiple sources
            $ids = $this->extractDocumentIds($idList);
            if (empty($ids)) {
                return $this->fail('No valid document IDs provided');
            }

            // Validate user ownership and fetch documents
            $documents = $this->getOwnedDocuments($ids);
            if (empty($documents)) {
                return $this->failNotFound('No accessible documents found');
            }

            // Check ZIP support
            if (!class_exists('\\ZipArchive')) {
                // Fallback: if only one document, download it directly
                if (count($documents) === 1) {
                    $doc = $documents[0];
                    $filePath = $this->resolveAbsolutePathFromDocument($doc);
                    if ($filePath && is_file($filePath)) {
                        $filename = $doc['original_filename'] ?: ($doc['document_name'] ?: basename($filePath));

                        // Log the fallback for debugging
                        if (function_exists('log_message')) {
                            log_message('info', "BulkDownload: ZIP not available, downloading single file: $filename");
                        }

                        return $this->response->download($filePath, null)
                            ->setFileName($filename);
                    }
                }
                return $this->fail('ZIP support is not enabled on this server. Please enable the PHP zip extension (php-zip) or download files individually.');
            }

            // Debug the file paths before ZIP creation
            if (function_exists('log_message')) {
                foreach ($documents as $doc) {
                    $filePath = $this->resolveAbsolutePathFromDocument($doc);
                    log_message('debug', sprintf(
                        'Document ID %d: name=%s, file_path=%s, resolved=%s, exists=%s',
                        $doc['id'],
                        $doc['document_name'] ?? 'null',
                        $doc['file_path'] ?? 'null',
                        $filePath ?? 'null',
                        $filePath && is_file($filePath) ? 'yes' : 'no'
                    ));
                }
            }

            // Create and populate ZIP
            $zipInfo = $this->createDocumentZip($documents);
            if (!$zipInfo['success']) {
                return $this->fail($zipInfo['error']);
            }            // Return ZIP file as download
            return $this->streamZipDownload($zipInfo['path'], $zipInfo['filename']);
        } catch (\Throwable $e) {
            log_message('error', 'Bulk download error: ' . $e->getMessage());
            return $this->fail('Bulk download failed: ' . $e->getMessage());
        }
    }

    /**
     * Extract document IDs from various input sources
     */
    private function extractDocumentIds($pathIds = null): array
    {
        $ids = null;

        // 1. Check path parameter (e.g., /bulk-download/1,2,3)
        if ($pathIds !== null) {
            $ids = $pathIds;
        }

        // 2. Check POST form data
        if ($ids === null) {
            $ids = $this->request->getPost('ids') ?: $this->request->getPost('ids[]');
        }

        // 3. Check GET query parameters
        if ($ids === null) {
            $ids = $this->request->getVar('ids') ?: $this->request->getVar('ids[]');
        }

        // 4. Check JSON input
        if ($ids === null) {
            $input = $this->request->getJSON(true) ?: $this->request->getRawInput();
            if (is_array($input)) {
                $ids = $input['ids'] ?? $input['ids[]'] ?? null;
            }
        }

        // Normalize to array
        if (is_string($ids)) {
            $ids = array_filter(array_map('trim', explode(',', $ids)));
        }

        if (is_array($ids)) {
            // Clean and validate IDs
            $ids = array_values(array_unique(array_filter(array_map(function ($v) {
                if (is_array($v)) return null; // ignore nested arrays
                $v = trim((string)$v);
                return (is_numeric($v) && $v > 0) ? (int)$v : null;
            }, $ids))));
        }

        // Enhanced debugging
        if (function_exists('log_message')) {
            $method = $this->request->getMethod();
            $contentType = $this->request->getHeaderLine('Content-Type');
            $postData = $this->request->getPost();
            $queryData = $this->request->getVar();

            log_message('debug', sprintf(
                'BulkDownload ID extraction: Method=%s, ContentType=%s, PathIds=%s, PostIds=%s, QueryIds=%s, FinalIds=[%s]',
                $method,
                $contentType,
                $pathIds ? (is_array($pathIds) ? implode(',', $pathIds) : $pathIds) : 'null',
                isset($postData['ids']) ? (is_array($postData['ids']) ? implode(',', $postData['ids']) : $postData['ids']) : 'null',
                isset($queryData['ids']) ? (is_array($queryData['ids']) ? implode(',', $queryData['ids']) : $queryData['ids']) : 'null',
                is_array($ids) ? implode(',', $ids) : 'null'
            ));
        }

        return is_array($ids) ? $ids : [];
    }

    /**
     * Get documents owned by current user
     */
    private function getOwnedDocuments(array $ids): array
    {
        $userId = $this->session->get('user_id');

        $documents = $this->documentModel
            ->where('user_id', $userId)
            ->whereIn('id', $ids)
            ->findAll();

        // Enhanced logging for debugging
        if (function_exists('log_message')) {
            log_message('debug', sprintf(
                'BulkDownload: User %d requested IDs [%s], found %d owned documents: [%s]',
                $userId,
                implode(',', $ids),
                count($documents),
                implode(',', array_column($documents, 'id'))
            ));
        }

        return $documents ?: [];
    }

    /**
     * Create ZIP archive with documents
     */
    private function createDocumentZip(array $documents): array
    {
        // Prepare temp ZIP directory
        $tmpDir = WRITEPATH . 'temp_zips/';
        if (!is_dir($tmpDir)) {
            if (!@mkdir($tmpDir, 0777, true)) {
                return ['success' => false, 'error' => 'Unable to create temporary directory'];
            }
        }

        $zipName = 'documents_' . date('Ymd_His') . '_' . uniqid() . '.zip';
        $zipPath = $tmpDir . $zipName;

        // Clean up any existing file
        if (is_file($zipPath)) {
            @unlink($zipPath);
        }

        // Create ZIP
        $zip = new \ZipArchive();
        $result = $zip->open($zipPath, \ZipArchive::CREATE);

        if ($result !== true) {
            return ['success' => false, 'error' => 'Unable to create ZIP archive (Error: ' . $result . ')'];
        }

        $addedFiles = 0;
        $skippedFiles = [];

        foreach ($documents as $doc) {
            $filePath = $this->resolveAbsolutePathFromDocument($doc);

            if (!$filePath || !is_file($filePath)) {
                $skippedFiles[] = $doc['document_name'] ?? $doc['original_filename'] ?? 'Unknown';
                continue;
            }

            // Generate safe filename for ZIP
            $safeFileName = $this->generateSafeZipFileName($doc, $addedFiles);

            // Ensure unique filename in ZIP
            $finalFileName = $this->ensureUniqueZipFileName($zip, $safeFileName);

            if ($zip->addFile($filePath, $finalFileName)) {
                $addedFiles++;
            } else {
                $skippedFiles[] = $doc['document_name'] ?? $doc['original_filename'] ?? 'Unknown';
            }
        }

        $zip->close();

        // Validate ZIP was created successfully
        if ($addedFiles === 0 || !is_file($zipPath) || filesize($zipPath) === 0) {
            @unlink($zipPath);
            $errorMsg = 'No files were successfully added to ZIP';
            if (!empty($skippedFiles)) {
                $errorMsg .= '. Skipped files: ' . implode(', ', array_slice($skippedFiles, 0, 5));
                if (count($skippedFiles) > 5) {
                    $errorMsg .= ' and ' . (count($skippedFiles) - 5) . ' more';
                }
            }
            return ['success' => false, 'error' => $errorMsg];
        }

        return [
            'success' => true,
            'path' => $zipPath,
            'filename' => $zipName,
            'added' => $addedFiles,
            'skipped' => count($skippedFiles)
        ];
    }

    /**
     * Generate safe filename for ZIP entry
     */
    private function generateSafeZipFileName(array $document, int $counter): string
    {
        $originalName = $document['original_filename'] ?? $document['document_name'] ?? "document_$counter";

        // Remove/replace invalid characters
        $safeName = preg_replace('/[^\w\-_\.]/', '_', $originalName);
        $safeName = preg_replace('/_{2,}/', '_', $safeName); // Remove multiple underscores
        $safeName = trim($safeName, '_');

        // Ensure we have an extension
        if (!pathinfo($safeName, PATHINFO_EXTENSION)) {
            $safeName .= '.bin';
        }

        return $safeName;
    }

    /**
     * Ensure filename is unique within ZIP
     */
    private function ensureUniqueZipFileName(\ZipArchive $zip, string $filename): string
    {
        $baseName = pathinfo($filename, PATHINFO_FILENAME);
        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        $counter = 1;
        $testName = $filename;

        while ($zip->locateName($testName) !== false) {
            $testName = $baseName . "_$counter." . $extension;
            $counter++;

            // Prevent infinite loop
            if ($counter > 1000) {
                $testName = $baseName . '_' . uniqid() . '.' . $extension;
                break;
            }
        }

        return $testName;
    }

    /**
     * Stream ZIP file as download and schedule cleanup
     */
    private function streamZipDownload(string $zipPath, string $filename)
    {
        // Validate file exists and is readable
        if (!is_file($zipPath) || !is_readable($zipPath)) {
            return $this->fail('Generated ZIP file is not accessible');
        }

        // Schedule cleanup after response
        register_shutdown_function(function () use ($zipPath) {
            if (is_file($zipPath)) {
                @unlink($zipPath);
            }
        });

        // Return download response
        return $this->response->download($zipPath, null)
            ->setFileName($filename)
            ->setContentType('application/zip');
    }

    /**
     * Debug endpoint for bulk download troubleshooting
     */
    public function bulkDownloadDebug($idList = null)
    {
        if (!$this->session->get('logged_in')) {
            return $this->failUnauthorized('Not logged in');
        }

        $debug = [];
        $debug['request_method'] = $this->request->getMethod();
        $debug['content_type'] = $this->request->getHeaderLine('Content-Type');
        $debug['user_id'] = $this->session->get('user_id');
        $debug['role'] = $this->session->get('role');

        // Extract IDs
        $ids = $this->extractDocumentIds($idList);
        $debug['extracted_ids'] = $ids;
        $debug['id_count'] = count($ids);

        if (!empty($ids)) {
            // Get documents
            $documents = $this->getOwnedDocuments($ids);
            $debug['found_documents'] = count($documents);
            $debug['document_details'] = [];

            foreach ($documents as $doc) {
                $filePath = $this->resolveAbsolutePathFromDocument($doc);
                $debug['document_details'][] = [
                    'id' => $doc['id'],
                    'name' => $doc['document_name'],
                    'original_filename' => $doc['original_filename'],
                    'file_path' => $doc['file_path'],
                    'resolved_path' => $filePath,
                    'file_exists' => $filePath && is_file($filePath),
                    'file_size' => $filePath && is_file($filePath) ? filesize($filePath) : 0
                ];
            }
        }

        // Check ZIP support
        $debug['zip_support'] = class_exists('\\ZipArchive');

        return $this->response->setJSON([
            'success' => true,
            'debug' => $debug
        ]);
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

    /**
     * Render a Sworn Statement as HTML (2 pages, landscape) with print CSS.
     * No template images; uses semantic layout approximating the provided form.
     */
    public function swornStatementHtml()
    {
        if (!$this->session->get('logged_in')) {
            return redirect()->to(base_url('login'));
        }
        // Redirect legacy embed endpoint to the raw HTML version
        return redirect()->to(base_url('owner/documents/generate/sworn-statement/raw'));
    }

    /**
     * Serve the provided SWORN-STATEMENT.html raw document for embedding/printing.
     */
    public function swornStatementRaw()
    {
        if (!$this->session->get('logged_in')) {
            return redirect()->to(base_url('login'));
        }
        $path = APPPATH . 'Views' . DIRECTORY_SEPARATOR . 'SWORN-STATEMENT.html';
        if (!is_file($path)) {
            return $this->response->setStatusCode(404)->setBody('SWORN-STATEMENT.html not found');
        }
        $html = file_get_contents($path);
        return $this->response->setHeader('Content-Type', 'text/html; charset=UTF-8')->setBody($html);
    }

    /**
     * Generate a Sworn Statement PDF (2 pages, landscape) using image templates
     * and auto-fill with current user's basic info.
     * Expected image files (place your templates here):
     *  - public/asset/forms/sworn_statement_p1.png
     *  - public/asset/forms/sworn_statement_p2.png
     */
    public function generateSwornStatement()
    {
        if (!$this->session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setBody('Unauthorized');
        }

        // Get current user info for autofill
        $user = $this->userModel->find($this->session->get('user_id')) ?: [];
        $fullName = trim(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? ''));
        $addressParts = array_filter([
            $user['address_line1'] ?? null,
            $user['address_line2'] ?? null,
            $user['barangay'] ?? null,
            $user['city'] ?? null,
            $user['province'] ?? null,
            $user['zip_code'] ?? null,
        ]);
        $postalAddress = implode(', ', $addressParts);

        // Template images
        $img1 = FCPATH . 'asset/forms/sworn_statement_p1.png';
        $img2 = FCPATH . 'asset/forms/sworn_statement_p2.png';

        // Fallback if images missing
        $img1Exists = is_file($img1);
        $img2Exists = is_file($img2);

        // Create PDF (Landscape A4)
        try {
            // TCPDF namespace is global class in vendor
            $pdf = new \TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
            $pdf->SetCreator('iAssess');
            $pdf->SetAuthor('iAssess');
            $pdf->SetTitle('Sworn Statement');
            $pdf->SetSubject('Sworn Statement');
            $pdf->SetPrintHeader(false);
            $pdf->SetPrintFooter(false);
            $pdf->SetMargins(5, 5, 5);
            $pdf->SetAutoPageBreak(true, 5);

            // Page 1
            $pdf->AddPage('L', 'A4');
            if ($img1Exists) {
                // Full-bleed background
                $pageW = $pdf->getPageWidth();
                $pageH = $pdf->getPageHeight();
                $pdf->Image($img1, 0, 0, $pageW, $pageH, '', '', '', false, 300, '', false, false, 0);
            } else {
                $pdf->SetFont('helvetica', 'B', 20);
                $pdf->Cell(0, 10, 'Sworn Statement (Template image missing: p1)', 0, 1, 'C');
                $pdf->Ln(4);
            }

            // Autofill fields (approximate positions based on landscape A4)
            $pdf->SetFont('helvetica', '', 11);
            $pdf->SetTextColor(0, 0, 0);
            // Name field line near the top (adjust if needed)
            if ($fullName) {
                $pdf->SetXY(30, 40); // x,y in mm
                $pdf->Cell(150, 6, $fullName, 0, 1, 'L');
            }
            // Postal address field
            if ($postalAddress) {
                $pdf->SetXY(170, 40);
                $pdf->MultiCell(120, 6, $postalAddress, 0, 'L');
            }

            // Page 2
            $pdf->AddPage('L', 'A4');
            if ($img2Exists) {
                $pageW = $pdf->getPageWidth();
                $pageH = $pdf->getPageHeight();
                $pdf->Image($img2, 0, 0, $pageW, $pageH, '', '', '', false, 300, '', false, false, 0);
            } else {
                $pdf->SetFont('helvetica', 'B', 20);
                $pdf->Cell(0, 10, 'Sworn Statement (Template image missing: p2)', 0, 1, 'C');
            }

            // Output inline so user can print/download
            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setBody($pdf->Output('sworn-statement.pdf', 'S'));
        } catch (\Throwable $e) {
            log_message('error', 'Sworn statement generation error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setBody('Failed to generate PDF: ' . $e->getMessage());
        }
    }

    /**
     * Generate an Untagging Idle Land form PDF (portrait) using optional image template
     * and auto-fill current user's basic info.
     * Expected template: public/asset/forms/untagging_form_p1.png (optional)
     */
    public function generateUntaggingForm()
    {
        if (!$this->session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setBody('Unauthorized');
        }
        $user = $this->userModel->find($this->session->get('user_id')) ?: [];
        $fullName = trim(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? ''));
        $address = implode(', ', array_filter([
            $user['address_line1'] ?? null,
            $user['address_line2'] ?? null,
            $user['barangay'] ?? null,
            $user['city'] ?? null,
            $user['province'] ?? null,
            $user['zip_code'] ?? null,
        ]));
        $img = FCPATH . 'asset/forms/untagging_form_p1.png';
        try {
            $pdf = new \TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
            $pdf->SetPrintHeader(false);
            $pdf->SetPrintFooter(false);
            $pdf->SetMargins(10, 10, 10);
            $pdf->AddPage('P', 'A4');
            if (is_file($img)) {
                $pdf->Image($img, 0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), '', '', '', false, 300, '', false, false, 0);
            } else {
                $pdf->SetFont('helvetica', 'B', 18);
                $pdf->Cell(0, 10, 'Untagging Idle Land Form', 0, 1, 'C');
            }
            $pdf->SetFont('helvetica', '', 11);
            if ($fullName) {
                $pdf->SetXY(20, 30);
                $pdf->Cell(170, 6, $fullName, 0, 1, 'L');
            }
            if ($address) {
                $pdf->SetXY(20, 38);
                $pdf->MultiCell(170, 6, $address, 0, 'L');
            }
            return $this->response->setHeader('Content-Type', 'application/pdf')->setBody($pdf->Output('untagging-form.pdf', 'S'));
        } catch (\Throwable $e) {
            log_message('error', 'Untagging form generation error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setBody('Failed to generate PDF');
        }
    }

    /**
     * Generate a Correction form PDF (portrait) with optional template and autofill
     * Expected template: public/asset/forms/correction_form_p1.png (optional)
     */
    public function generateCorrectionForm()
    {
        if (!$this->session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setBody('Unauthorized');
        }
        $user = $this->userModel->find($this->session->get('user_id')) ?: [];
        $fullName = trim(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? ''));
        $address = implode(', ', array_filter([
            $user['address_line1'] ?? null,
            $user['address_line2'] ?? null,
            $user['barangay'] ?? null,
            $user['city'] ?? null,
            $user['province'] ?? null,
            $user['zip_code'] ?? null,
        ]));
        $img = FCPATH . 'asset/forms/correction_form_p1.png';
        try {
            $pdf = new \TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
            $pdf->SetPrintHeader(false);
            $pdf->SetPrintFooter(false);
            $pdf->SetMargins(10, 10, 10);
            $pdf->AddPage('P', 'A4');
            if (is_file($img)) {
                $pdf->Image($img, 0, 0, $pdf->getPageWidth(), $pdf->getPageHeight(), '', '', '', false, 300, '', false, false, 0);
            } else {
                $pdf->SetFont('helvetica', 'B', 18);
                $pdf->Cell(0, 10, 'Correction Form', 0, 1, 'C');
            }
            $pdf->SetFont('helvetica', '', 11);
            if ($fullName) {
                $pdf->SetXY(20, 30);
                $pdf->Cell(170, 6, $fullName, 0, 1, 'L');
            }
            if ($address) {
                $pdf->SetXY(20, 38);
                $pdf->MultiCell(170, 6, $address, 0, 'L');
            }
            return $this->response->setHeader('Content-Type', 'application/pdf')->setBody($pdf->Output('correction-form.pdf', 'S'));
        } catch (\Throwable $e) {
            log_message('error', 'Correction form generation error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setBody('Failed to generate PDF');
        }
    }
}
