<?php

if (!function_exists('time_elapsed_string')) {
    function time_elapsed_string($datetime, $full = false)
    {
        $now = new DateTime;
        $ago = new DateTime($datetime);
        $diff = $now->diff($ago);

        $weeks = floor($diff->d / 7);
        $days = $diff->d - ($weeks * 7);

        $string = array();

        if ($diff->y) $string[] = $diff->y . ' year' . ($diff->y > 1 ? 's' : '');
        if ($diff->m) $string[] = $diff->m . ' month' . ($diff->m > 1 ? 's' : '');
        if ($weeks) $string[] = $weeks . ' week' . ($weeks > 1 ? 's' : '');
        if ($days) $string[] = $days . ' day' . ($days > 1 ? 's' : '');
        if ($diff->h) $string[] = $diff->h . ' hour' . ($diff->h > 1 ? 's' : '');
        if ($diff->i) $string[] = $diff->i . ' minute' . ($diff->i > 1 ? 's' : '');
        if ($diff->s) $string[] = $diff->s . ' second' . ($diff->s > 1 ? 's' : '');

        if (!$full) $string = array_slice($string, 0, 1);
        return $string ? implode(', ', $string) . ' ago' : 'just now';
    }
}

if (!function_exists('format_currency')) {
    function format_currency($amount)
    {
        return '₱' . number_format($amount, 2);
    }
}

if (!function_exists('status_badge_class')) {
    function status_badge_class($status)
    {
        $classes = [
            'pending' => 'badge-pending',
            'confirmed' => 'badge-confirmed',
            'completed' => 'badge-success',
            'cancelled' => 'badge-danger',
            'active' => 'badge-confirmed',
            'in_progress' => 'badge-warning',
            'approved' => 'badge-success',
            'rejected' => 'badge-danger'
        ];

        return $classes[strtolower($status)] ?? 'badge-secondary';
    }
}

if (!function_exists('priority_badge_class')) {
    function priority_badge_class($priority)
    {
        $classes = [
            'low' => 'badge-secondary',
            'normal' => 'badge-primary',
            'high' => 'badge-warning',
            'urgent' => 'badge-danger'
        ];

        return $classes[strtolower($priority)] ?? 'badge-primary';
    }
}
