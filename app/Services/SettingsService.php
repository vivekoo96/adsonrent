<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;

class SettingsService
{
    /**
     * Get a setting value
     */
    public function get(string $key, $default = null)
    {
        // Cache settings for 1 hour
        return Cache::remember("setting_{$key}", 3600, function () use ($key, $default) {
            return SiteSetting::get($key, $default);
        });
    }
    
    /**
     * Set a setting value
     */
    public function set(string $key, $value, string $type = 'text', string $group = 'general', string $description = null)
    {
        // Clear cache
        Cache::forget("setting_{$key}");
        
        return SiteSetting::set($key, $value, $type, $group, $description);
    }
    
    /**
     * Get all settings by group
     */
    public function getByGroup(string $group): array
    {
        return Cache::remember("settings_group_{$group}", 3600, function () use ($group) {
            return SiteSetting::where('group', $group)
                ->pluck('value', 'key')
                ->toArray();
        });
    }
    
    /**
     * Get all color settings
     */
    public function getColors(): array
    {
        return $this->getByGroup('branding');
    }
    
    /**
     * Clear all settings cache
     */
    public function clearCache(): void
    {
        Cache::flush();
    }
}
