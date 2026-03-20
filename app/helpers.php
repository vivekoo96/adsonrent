<?php

if (!function_exists('settings')) {
    /**
     * Get a site setting value
     */
    function settings(string $key, $default = null)
    {
        return app(\App\Services\SettingsService::class)->get($key, $default);
    }
}

if (!function_exists('formatPrice')) {
    /**
     * Format price with currency (defaults to INR)
     */
    function formatPrice($amount, string $currency = 'INR'): string
    {
        $symbols = [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'INR' => '₹',
        ];

        // Use site setting if available
        try {
            $currency = settings('payment_currency', $currency);
        } catch (\Throwable $e) {}

        $symbol = $symbols[$currency] ?? '₹';
        return $symbol . number_format($amount, 0);
    }
}

if (!function_exists('timeAgo')) {
    /**
     * Convert timestamp to human-readable time ago
     */
    function timeAgo($datetime): string
    {
        $timestamp = strtotime($datetime);
        $diff = time() - $timestamp;
        
        if ($diff < 60) {
            return $diff . ' seconds ago';
        } elseif ($diff < 3600) {
            return floor($diff / 60) . ' minutes ago';
        } elseif ($diff < 86400) {
            return floor($diff / 3600) . ' hours ago';
        } elseif ($diff < 604800) {
            return floor($diff / 86400) . ' days ago';
        } else {
            return date('M d, Y', $timestamp);
        }
    }
}

if (!function_exists('uploadImage')) {
    /**
     * Upload image and return path
     */
    function uploadImage($file, string $folder = 'uploads'): ?string
    {
        if (!$file) {
            return null;
        }
        
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs("public/{$folder}", $filename);
        
        return str_replace('public/', 'storage/', $path);
    }
}
