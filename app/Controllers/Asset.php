<?php

namespace App\Controllers;

class Asset extends BaseController
{
    /**
     * Serve files from public/asset via /asset/{path}
     * This fixes environments where base_url does not include /public,
     * so requests like /iassess/asset/js/owner-documents.js still work.
     */
    public function serve($path = null)
    {
        if ($path === null) {
            return $this->response->setStatusCode(404, 'Not Found');
        }

        // Normalize and prevent directory traversal
        $clean = str_replace(['..', '\\'], '', $path);
        $clean = ltrim($clean, '/');

        $filePath = FCPATH . 'asset' . DIRECTORY_SEPARATOR . $clean;

        if (!is_file($filePath) || !is_readable($filePath)) {
            return $this->response->setStatusCode(404, 'Not Found');
        }

        $mime = function_exists('mime_content_type') ? (mime_content_type($filePath) ?: 'application/octet-stream') : 'application/octet-stream';

        // Basic cache headers for static assets
        $this->response->setHeader('Content-Type', $mime);
        $this->response->setHeader('Cache-Control', 'public, max-age=31536000, immutable');
        $this->response->setHeader('Content-Length', (string) filesize($filePath));

        // Read and output file
        $content = file_get_contents($filePath);
        return $this->response->setBody($content);
    }
}
