<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\BusinessProfile;
use App\Services\ContentValidationService;

class StoreListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'business_profile_id' => 'required|exists:business_profiles,id',
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:100',
            'price' => 'nullable|numeric|min:0',
            'price_type' => 'nullable|string|in:fixed,negotiable,contact',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:3072',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'location_city' => 'nullable|string|max:100',
            'location_state' => 'nullable|string|max:100',
            'location_country' => 'nullable|string|max:100',
            'tags' => 'nullable|array|max:10',
            'tags.*' => 'string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'business_profile_id.required' => 'Please select a business profile.',
            'category_id.required' => 'Please select a category.',
            'title.required' => 'Listing title is required.',
            'description.required' => 'Please provide a description for your listing.',
            'description.min' => 'Description must be at least 100 characters.',
            'images.max' => 'You can upload a maximum of 5 images.',
            'images.*.max' => 'Each image must not exceed 3MB.',
            'tags.max' => 'You can add a maximum of 10 tags.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $contentService = app(ContentValidationService::class);
            
            // Check if business profile belongs to user and is approved
            if ($this->business_profile_id) {
                $profile = BusinessProfile::find($this->business_profile_id);
                
                if (!$profile || $profile->user_id !== auth()->id()) {
                    $validator->errors()->add('business_profile_id', 'Invalid business profile selected.');
                }
                
                if ($profile && $profile->status !== 'active' && $profile->status !== 'approved') {
                    $validator->errors()->add('business_profile_id', 'Selected business profile is not active yet.');
                }
            }
            
            // Check membership listing limits for free users
            if (auth()->user()->isFreeMember()) {
                $activeListings = auth()->user()->listings()
                    ->whereIn('status', ['active', 'pending'])
                    ->count();
                    
                if ($activeListings >= 1) {
                    $validator->errors()->add('membership', 'Free members can only have 1 listing. Please upgrade your membership to create more listings.');
                }
            }
            
            // Validate description for spam and quality (minimum 300 words for listing)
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
        
        return $data;
    }
}
