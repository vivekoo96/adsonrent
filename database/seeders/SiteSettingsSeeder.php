<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General Settings
            ['key' => 'site_name', 'value' => 'Adsonrent', 'type' => 'text', 'group' => 'general', 'description' => 'Website name'],
            ['key' => 'site_description', 'value' => 'Connect businesses and customers worldwide', 'type' => 'text', 'group' => 'general', 'description' => 'Website description'],
            ['key' => 'site_logo', 'value' => '/images/logo.png', 'type' => 'image', 'group' => 'general', 'description' => 'Website logo'],
            ['key' => 'site_favicon', 'value' => '/images/favicon.ico', 'type' => 'image', 'group' => 'general', 'description' => 'Website favicon'],
            
            // Branding - Color Schema
            ['key' => 'primary_color', 'value' => '#3b82f6', 'type' => 'color', 'group' => 'branding', 'description' => 'Primary brand color'],
            ['key' => 'primary_dark_color', 'value' => '#2563eb', 'type' => 'color', 'group' => 'branding', 'description' => 'Primary dark color'],
            ['key' => 'primary_light_color', 'value' => '#93c5fd', 'type' => 'color', 'group' => 'branding', 'description' => 'Primary light color'],
            ['key' => 'secondary_color', 'value' => '#8b5cf6', 'type' => 'color', 'group' => 'branding', 'description' => 'Secondary brand color'],
            ['key' => 'secondary_dark_color', 'value' => '#7c3aed', 'type' => 'color', 'group' => 'branding', 'description' => 'Secondary dark color'],
            ['key' => 'secondary_light_color', 'value' => '#c4b5fd', 'type' => 'color', 'group' => 'branding', 'description' => 'Secondary light color'],
            ['key' => 'success_color', 'value' => '#10b981', 'type' => 'color', 'group' => 'branding', 'description' => 'Success color'],
            ['key' => 'warning_color', 'value' => '#f59e0b', 'type' => 'color', 'group' => 'branding', 'description' => 'Warning color'],
            ['key' => 'danger_color', 'value' => '#ef4444', 'type' => 'color', 'group' => 'branding', 'description' => 'Danger color'],
            ['key' => 'info_color', 'value' => '#06b6d4', 'type' => 'color', 'group' => 'branding', 'description' => 'Info color'],
            ['key' => 'dark_color', 'value' => '#1f2937', 'type' => 'color', 'group' => 'branding', 'description' => 'Dark color'],
            ['key' => 'gray_color', 'value' => '#6b7280', 'type' => 'color', 'group' => 'branding', 'description' => 'Gray color'],
            ['key' => 'light_gray_color', 'value' => '#f3f4f6', 'type' => 'color', 'group' => 'branding', 'description' => 'Light gray color'],
            ['key' => 'gradient_start_color', 'value' => '#3b82f6', 'type' => 'color', 'group' => 'branding', 'description' => 'Gradient start color'],
            ['key' => 'gradient_end_color', 'value' => '#8b5cf6', 'type' => 'color', 'group' => 'branding', 'description' => 'Gradient end color'],
            
            // SEO Settings
            ['key' => 'meta_title', 'value' => 'Adsonrent - Professional Business Directory', 'type' => 'text', 'group' => 'seo', 'description' => 'Meta title'],
            ['key' => 'meta_description', 'value' => 'Connect with businesses and customers worldwide. List your services, products, and grow your business.', 'type' => 'text', 'group' => 'seo', 'description' => 'Meta description'],
            ['key' => 'meta_keywords', 'value' => 'marketplace, b2b, b2c, business listings, services, products', 'type' => 'text', 'group' => 'seo', 'description' => 'Meta keywords'],
            ['key' => 'google_analytics_id', 'value' => '', 'type' => 'text', 'group' => 'seo', 'description' => 'Google Analytics ID'],
            ['key' => 'google_tag_manager_id', 'value' => '', 'type' => 'text', 'group' => 'seo', 'description' => 'Google Tag Manager ID'],
            
            // Email Settings
            ['key' => 'smtp_host', 'value' => 'smtp.mailtrap.io', 'type' => 'text', 'group' => 'email', 'description' => 'SMTP host'],
            ['key' => 'smtp_port', 'value' => '2525', 'type' => 'text', 'group' => 'email', 'description' => 'SMTP port'],
            ['key' => 'smtp_username', 'value' => '', 'type' => 'text', 'group' => 'email', 'description' => 'SMTP username'],
            ['key' => 'smtp_password', 'value' => '', 'type' => 'text', 'group' => 'email', 'description' => 'SMTP password'],
            ['key' => 'smtp_from_email', 'value' => 'noreply@adsonrent.com', 'type' => 'text', 'group' => 'email', 'description' => 'From email address'],
            ['key' => 'smtp_from_name', 'value' => 'Adsonrent', 'type' => 'text', 'group' => 'email', 'description' => 'From name'],
            
            // Payment Gateway Settings
            ['key' => 'stripe_public_key', 'value' => '', 'type' => 'text', 'group' => 'payment', 'description' => 'Stripe public key'],
            ['key' => 'stripe_secret_key', 'value' => '', 'type' => 'text', 'group' => 'payment', 'description' => 'Stripe secret key'],
            ['key' => 'razorpay_key_id', 'value' => '', 'type' => 'text', 'group' => 'payment', 'description' => 'Razorpay key ID'],
            ['key' => 'razorpay_key_secret', 'value' => '', 'type' => 'text', 'group' => 'payment', 'description' => 'Razorpay key secret'],
            ['key' => 'paypal_client_id', 'value' => '', 'type' => 'text', 'group' => 'payment', 'description' => 'PayPal client ID'],
            ['key' => 'paypal_client_secret', 'value' => '', 'type' => 'text', 'group' => 'payment', 'description' => 'PayPal client secret'],
            ['key' => 'payment_currency', 'value' => 'USD', 'type' => 'text', 'group' => 'payment', 'description' => 'Default currency'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::create($setting);
        }
    }
}
