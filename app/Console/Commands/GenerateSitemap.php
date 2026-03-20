<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\BusinessProfile;
use App\Models\Listing;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate {--frequency=daily : Default update frequency}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate XML sitemap for SEO';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Generating sitemap...');
        
        $baseUrl = config('app.url');
        $frequency = $this->option('frequency');
        $urls = [];
        
        // Homepage
        $urls[] = [
            'loc' => $baseUrl,
            'lastmod' => now()->toIso8601String(),
            'changefreq' => 'daily',
            'priority' => '1.0',
        ];
        
        // Categories
        $this->info('Adding categories...');
        $categories = Category::where('is_active', true)->get();
        foreach ($categories as $category) {
            $urls[] = [
                'loc' => $baseUrl . '/' . $category->slug,
                'lastmod' => $category->updated_at->toIso8601String(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }
        
        // Business Profiles
        $this->info('Adding business profiles...');
        $businesses = BusinessProfile::where('status', 'approved')
            ->orderBy('updated_at', 'desc')
            ->chunk(100, function ($profiles) use (&$urls, $baseUrl) {
                foreach ($profiles as $business) {
                    $urls[] = [
                        'loc' => $baseUrl . '/business/' . $business->slug,
                        'lastmod' => $business->updated_at->toIso8601String(),
                        'changefreq' => 'weekly',
                        'priority' => '0.7',
                    ];
                }
            });
        
        // Listings
        $this->info('Adding listings...');
        Listing::where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->orderBy('updated_at', 'desc')
            ->chunk(100, function ($listings) use (&$urls, $baseUrl) {
                foreach ($listings as $listing) {
                    $urls[] = [
                        'loc' => $baseUrl . '/listing/' . $listing->slug,
                        'lastmod' => $listing->updated_at->toIso8601String(),
                        'changefreq' => 'weekly',
                        'priority' => '0.6',
                    ];
                }
            });
        
        // Static pages
        $urls[] = [
            'loc' => $baseUrl . '/categories',
            'lastmod' => now()->toIso8601String(),
            'changefreq' => 'weekly',
            'priority' => '0.5',
        ];
        
        $urls[] = [
            'loc' => $baseUrl . '/listings',
            'lastmod' => now()->toIso8601String(),
            'changefreq' => 'daily',
            'priority' => '0.6',
        ];
        
        // Generate XML
        $this->info('Generating XML...');
        $xml = $this->generateXml($urls);
        
        // Save to public folder
        file_put_contents(public_path('sitemap.xml'), $xml);
        
        $this->info('Sitemap generated successfully!');
        $this->info('Total URLs: ' . count($urls));
        $this->info('Location: ' . public_path('sitemap.xml'));
        
        return Command::SUCCESS;
    }
    
    protected function generateXml(array $urls): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        
        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$url['loc']}</loc>\n";
            $xml .= "    <lastmod>{$url['lastmod']}</lastmod>\n";
            $xml .= "    <changefreq>{$url['changefreq']}</changefreq>\n";
            $xml .= "    <priority>{$url['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }
        
        $xml .= '</urlset>';
        
        return $xml;
    }
}
