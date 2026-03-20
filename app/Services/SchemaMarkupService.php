<?php

namespace App\Services;

use App\Models\BusinessProfile;
use App\Models\Listing;
use App\Models\Category;

class SchemaMarkupService
{
    /**
     * Generate LocalBusiness schema for business profile
     */
    public function localBusiness(BusinessProfile $business): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            '@id' => url('/business/' . $business->slug),
            'name' => $business->business_name,
            'description' => strip_tags($business->description),
            'url' => url('/business/' . $business->slug),
        ];

        // Logo
        if ($business->logo) {
            $schema['image'] = [
                '@type' => 'ImageObject',
                'url' => asset('storage/' . $business->logo),
            ];
        }

        // Address
        if ($business->city || $business->country) {
            $schema['address'] = [
                '@type' => 'PostalAddress',
                'streetAddress' => $business->address,
                'addressLocality' => $business->city,
                'addressRegion' => $business->state,
                'postalCode' => $business->postal_code,
                'addressCountry' => $business->country,
            ];
        }

        // Contact
        if ($business->phone) {
            $schema['telephone'] = $business->phone;
        }
        if ($business->email) {
            $schema['email'] = $business->email;
        }

        // Website
        if ($business->website) {
            $schema['sameAs'] = array_filter([
                $business->website,
                $business->facebook_link,
                $business->twitter_link,
                $business->linkedin_link,
                $business->instagram_link,
            ]);
        }

        // Geo coordinates (if available)
        // if ($business->latitude && $business->longitude) {
        //     $schema['geo'] = [
        //         '@type' => 'GeoCoordinates',
        //         'latitude' => $business->latitude,
        //         'longitude' => $business->longitude,
        //     ];
        // }

        // Opening hours (if available)
        if ($business->services) {
            $schema['hasOfferCatalog'] = [
                '@type' => 'OfferCatalog',
                'name' => 'Services',
                'itemListElement' => collect($business->services)->map(function ($service, $index) {
                    return [
                        '@type' => 'Offer',
                        'position' => $index + 1,
                        'itemOffered' => [
                            '@type' => 'Service',
                            'name' => $service['name'] ?? $service,
                        ],
                    ];
                })->toArray(),
            ];
        }

        // Aggregate rating
        $avgRating = $business->getAverageRating();
        $reviewCount = $business->getReviewCount();
        if ($reviewCount > 0) {
            $schema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => $avgRating,
                'reviewCount' => $reviewCount,
                'bestRating' => 5,
                'worstRating' => 1,
            ];
        }

        return $schema;
    }

    /**
     * Generate Service schema for listing
     */
    public function service(Listing $listing): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            '@id' => url('/listing/' . $listing->slug),
            'name' => $listing->title,
            'description' => strip_tags($listing->description),
            'url' => url('/listing/' . $listing->slug),
        ];

        // Provider
        if ($listing->businessProfile) {
            $schema['provider'] = [
                '@type' => 'LocalBusiness',
                'name' => $listing->businessProfile->business_name,
                'url' => url('/business/' . $listing->businessProfile->slug),
            ];
        }

        // Price
        if ($listing->price) {
            $schema['offers'] = [
                '@type' => 'Offer',
                'price' => $listing->price,
                'priceCurrency' => 'USD', // Make this configurable
                'availability' => 'https://schema.org/InStock',
            ];
        }

        // Area served
        if ($listing->location_city || $listing->location_country) {
            $schema['areaServed'] = [
                '@type' => 'Place',
                'name' => implode(', ', array_filter([
                    $listing->location_city,
                    $listing->location_state,
                    $listing->location_country,
                ])),
            ];
        }

        // Images
        $images = is_array($listing->images) ? $listing->images : (json_decode($listing->images, true) ?? []);
        if (count($images) > 0) {
            $schema['image'] = collect($images)->map(function ($image) {
                return asset('storage/' . $image);
            })->toArray();
        }

        return $schema;
    }

    /**
     * Generate FAQ schema
     */
    public function faq(array $faqs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($faqs)->map(function ($faq) {
                return [
                    '@type' => 'Question',
                    'name' => $faq['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $faq['answer'],
                    ],
                ];
            })->toArray(),
        ];
    }

    /**
     * Generate BreadcrumbList schema
     */
    public function breadcrumb(array $items): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->map(function ($item, $index) {
                return [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'name' => $item['name'],
                    'item' => $item['url'] ?? null,
                ];
            })->filter()->values()->toArray(),
        ];
    }

    /**
     * Generate auto FAQs for business profile
     */
    public function generateBusinessFaqs(BusinessProfile $business): array
    {
        $faqs = [];

        // Basic service question
        $faqs[] = [
            'question' => "What services does {$business->business_name} offer?",
            'answer' => $business->description 
                ? strip_tags(substr($business->description, 0, 200)) . '...'
                : "Contact {$business->business_name} directly for information about their services.",
        ];

        // Location question
        if ($business->city && $business->country) {
            $faqs[] = [
                'question' => "Where is {$business->business_name} located?",
                'answer' => "{$business->business_name} is located in {$business->city}" . 
                    ($business->state ? ", {$business->state}" : "") . 
                    ", {$business->country}.",
            ];
        }

        // Contact question
        $contactMethods = [];
        if ($business->phone) $contactMethods[] = "phone at {$business->phone}";
        if ($business->email) $contactMethods[] = "email at {$business->email}";
        if ($business->website) $contactMethods[] = "through their website";
        
        if (!empty($contactMethods)) {
            $faqs[] = [
                'question' => "How can I contact {$business->business_name}?",
                'answer' => "You can contact {$business->business_name} " . implode(' or ', $contactMethods) . ".",
            ];
        }

        // Business hours question (placeholder)
        $faqs[] = [
            'question' => "What are the business hours for {$business->business_name}?",
            'answer' => "Please contact {$business->business_name} directly for their business hours and availability.",
        ];

        return $faqs;
    }

    /**
     * Generate auto FAQs for listing
     */
    public function generateListingFaqs(Listing $listing): array
    {
        $faqs = [];

        $businessName = $listing->businessProfile?->business_name ?? 'this business';

        // Service question
        $faqs[] = [
            'question' => "What is {$listing->title}?",
            'answer' => strip_tags(substr($listing->description, 0, 200)) . '...',
        ];

        // Price question
        if ($listing->price) {
            $priceText = $listing->price_type === 'negotiable' 
                ? "The price starts at \${$listing->price} and is negotiable."
                : "The price is \${$listing->price}.";
            $faqs[] = [
                'question' => "How much does {$listing->title} cost?",
                'answer' => $priceText,
            ];
        }

        // Location question
        if ($listing->location_city || $listing->location_country) {
            $location = implode(', ', array_filter([
                $listing->location_city,
                $listing->location_state,
                $listing->location_country,
            ]));
            $faqs[] = [
                'question' => "Where is {$listing->title} available?",
                'answer' => "This service is available in {$location}.",
            ];
        }

        // Provider question
        if ($listing->businessProfile) {
            $location = $listing->businessProfile->city ?? $listing->businessProfile->country ?? 'your area';
            $faqs[] = [
                'question' => "Who provides {$listing->title}?",
                'answer' => "This service is provided by {$businessName}, located in {$location}.",
            ];
        }

        return $faqs;
    }

    /**
     * Generate Organization schema for the website
     */
    public function organization(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => config('app.name', 'Adsonrent'),
            'url' => config('app.url'),
            'logo' => asset('images/logo.png'),
            'sameAs' => [
                // Add social media URLs
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'customer service',
                'availableLanguage' => ['English'],
            ],
        ];
    }

    /**
     * Generate WebSite schema
     */
    public function website(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => config('app.name', 'Adsonrent'),
            'url' => config('app.url'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => config('app.url') . '/search?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    /**
     * Output schema as JSON-LD script tag
     */
    public function toJsonLd(array $schema): string
    {
        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    }

    /**
     * Output multiple schemas as JSON-LD
     */
    public function multipleToJsonLd(array $schemas): string
    {
        $output = '';
        foreach ($schemas as $schema) {
            if (!empty($schema)) {
                $output .= $this->toJsonLd($schema) . "\n";
            }
        }
        return $output;
    }
}
