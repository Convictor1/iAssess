<?php

/**
 * Format helpers for common data transformations
 */

if (!function_exists('formatBytes')) {
    /**
     * Format bytes to human readable format
     *
     * @param int $bytes     The number of bytes
     * @param int $precision Decimal precision
     * @return string        Formatted string with units
     */
    function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}

if (!function_exists('formatDate')) {
    /**
     * Format date to readable format
     *
     * @param string $date   Date string
     * @param string $format Output format
     * @return string        Formatted date
     */
    function formatDate(string $date, string $format = 'M j, Y'): string
    {
        if (empty($date) || $date === '0000-00-00 00:00:00') {
            return 'Not set';
        }

        return date($format, strtotime($date));
    }
}

if (!function_exists('formatDateTime')) {
    /**
     * Format date and time to readable format
     *
     * @param string $datetime DateTime string
     * @param string $format   Output format
     * @return string          Formatted datetime
     */
    function formatDateTime(string $datetime, string $format = 'M j, Y g:i A'): string
    {
        if (empty($datetime) || $datetime === '0000-00-00 00:00:00') {
            return 'Not set';
        }

        return date($format, strtotime($datetime));
    }
}

if (!function_exists('formatCurrency')) {
    /**
     * Format currency value
     *
     * @param float  $amount   Amount to format
     * @param string $currency Currency symbol
     * @return string          Formatted currency
     */
    function formatCurrency(float $amount, string $currency = '₱'): string
    {
        return $currency . number_format($amount, 2);
    }
}

if (!function_exists('formatFileType')) {
    /**
     * Get friendly file type name
     *
     * @param string $mimeType MIME type
     * @return string          Friendly type name
     */
    function formatFileType(string $mimeType): string
    {
        $types = [
            'application/pdf' => 'PDF Document',
            'application/msword' => 'Word Document',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'Word Document',
            'image/jpeg' => 'JPEG Image',
            'image/png' => 'PNG Image',
            'image/gif' => 'GIF Image',
            'text/plain' => 'Text File',
            'application/zip' => 'ZIP Archive',
            'application/x-rar-compressed' => 'RAR Archive'
        ];

        return $types[$mimeType] ?? ucfirst(explode('/', $mimeType)[1]) . ' File';
    }
}

if (!function_exists('getStatusBadge')) {
    /**
     * Get Bootstrap badge class for status
     *
     * @param string $status Status value
     * @return string        Badge class
     */
    function getStatusBadge(string $status): string
    {
        $badges = [
            'pending' => 'bg-warning',
            'verified' => 'bg-success',
            'rejected' => 'bg-danger',
            'expired' => 'bg-secondary',
            'active' => 'bg-success',
            'inactive' => 'bg-secondary',
            'cancelled' => 'bg-danger',
            'completed' => 'bg-primary',
            'processing' => 'bg-info'
        ];

        return $badges[strtolower($status)] ?? 'bg-secondary';
    }
}

if (!function_exists('timeAgo')) {
    /**
     * Get time ago format
     *
     * @param string $datetime DateTime string
     * @return string          Time ago string
     */
    function timeAgo(string $datetime): string
    {
        if (empty($datetime) || $datetime === '0000-00-00 00:00:00') {
            return 'Unknown';
        }

        $time = time() - strtotime($datetime);

        if ($time < 60) {
            return 'Just now';
        } elseif ($time < 3600) {
            return floor($time / 60) . ' minutes ago';
        } elseif ($time < 86400) {
            return floor($time / 3600) . ' hours ago';
        } elseif ($time < 2592000) {
            return floor($time / 86400) . ' days ago';
        } elseif ($time < 31536000) {
            return floor($time / 2592000) . ' months ago';
        } else {
            return floor($time / 31536000) . ' years ago';
        }
    }
}

if (!function_exists('truncateText')) {
    /**
     * Truncate text to specified length
     *
     * @param string $text   Text to truncate
     * @param int    $length Maximum length
     * @param string $suffix Suffix to add
     * @return string        Truncated text
     */
    function truncateText(string $text, int $length = 100, string $suffix = '...'): string
    {
        if (strlen($text) <= $length) {
            return $text;
        }

        return substr($text, 0, $length) . $suffix;
    }
}

if (!function_exists('slugify')) {
    /**
     * Convert text to URL-friendly slug
     *
     * @param string $text Text to slugify
     * @return string      Slugified text
     */
    function slugify(string $text): string
    {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', $text);
        return trim($text, '-');
    }
}
