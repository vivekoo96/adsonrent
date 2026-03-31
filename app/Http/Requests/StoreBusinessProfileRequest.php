<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Services\ContentValidationService;

class StoreBusinessProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'business_name' => 'required|string|max:255',
            'description' => 'required|string|min:50',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'categories' => 'required|array|min:1|max:3',
            'categories.*' => 'exists:categories,id',

            // Location
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            
            // Images
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            
            // Social Media - only 1 website allowed
            'website' => 'nullable|url|max:255',
            'facebook_link' => 'nullable|url|max:255',
            'twitter_link' => 'nullable|url|max:255',
            'linkedin_link' => 'nullable|url|max:255',
            'instagram_link' => 'nullable|url|max:255',
            'whatsapp_link' => 'nullable|url|max:255',
            
            // Services (one per line textarea)
            'services' => 'nullable|string|max:5000',

            // Operating Hours (JSON)
            'operating_hours' => 'nullable|json',
        ];
    }

    public function messages(): array
    {
        return [
            'business_name.required' => 'Business name is required.',
            'description.required' => 'Please provide a description for your business.',
            'description.min' => 'Description must be at least 50 characters.',
            'categories.required' => 'Please select at least one category.',
            'categories.min' => 'Please select at least one category.',
            'categories.max' => 'You can select a maximum of 3 categories.',
            'city.required' => 'City is required.',
            'country.required' => 'Country is required.',
            'logo.max' => 'Logo must not exceed 2MB.',
            'cover_image.max' => 'Cover image must not exceed 5MB.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $contentService = app(ContentValidationService::class);
            
            // Validate description for spam and quality (minimum 300 words for business profile)
            if ($this->description) {
                $validation = $contentService->validate($this->description, 300);
                
                foreach ($validation['errors'] as $error) {
                    $validator->errors()->add('description', $error);
                }
                
                // Store warnings in session for display
                if (!empty($validation['warnings'])) {
                    session()->flash('content_warnings', $validation['warnings']);
                }
            }
        });
    }

    public function validated($key = null, $default = null)
    {
        $data = parent::validated($key, $default);
        
        // Sanitize description
        if (isset($data['description'])) {
            $contentService = app(ContentValidationService::class);
            $data['description'] = $contentService->sanitize($data['description']);
        }
        
        // Process website URL
        if (isset($data['website'])) {
            $contentService = app(ContentValidationService::class);
            $data['website'] = $contentService->processWebsiteUrl($data['website']);
        }
        
        return $data;
    }
}
