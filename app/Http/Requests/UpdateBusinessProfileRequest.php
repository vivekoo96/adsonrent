<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Services\ContentValidationService;

class UpdateBusinessProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Check if user owns this business profile
        return $this->route('businessProfile')->user_id === auth()->id();
    }

    public function rules(): array
    {
        return [
            'business_name' => 'required|string|max:255',
            'description' => 'required|string|min:50',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'categories' => 'required|array|min:1|max:3',
            'categories.*' => 'exists:categories,id',
            
            // Location
            'address' => 'nullable|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            
            // Images (optional on update)
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            
            // Social Media
            'website' => 'nullable|url|max:255',
            'facebook_link' => 'nullable|url|max:255',
            'twitter_link' => 'nullable|url|max:255',
            'linkedin_link' => 'nullable|url|max:255',
            'instagram_link' => 'nullable|url|max:255',
            'whatsapp_link' => 'nullable|url|max:255',
            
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
            
            // Validate description for spam and quality (minimum 300 words)
            if ($this->description) {
                $validation = $contentService->validate($this->description, 300);
                
                foreach ($validation['errors'] as $error) {
                    $validator->errors()->add('description', $error);
                }
                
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
