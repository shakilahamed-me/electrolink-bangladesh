<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SiteInfoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        switch ($this->method()) {
            case 'POST':
                return [
                    'name' => 'nullable|string',
                    'address' => 'nullable|string',
                    'phone' => 'nullable|string',
                    'whatsapp_number' => 'nullable|string',
                    'email' => 'nullable|email',
                    'email_optional' => 'nullable|email',
                    'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                    'favicon' => 'nullable|file|mimes:ico,jpeg,png,jpg,gif,webp|max:2048',
                    'facebook_url' => 'nullable|string|url',
                    'twitter_url' => 'nullable|string|url',
                    'linkedin_url' => 'nullable|string|url',
                    'instagram_url' => 'nullable|string|url',
                    'pinterest_url' => 'nullable|string|url',
                    'youtube_url' => 'nullable|string|url',
                    'footer_content' => 'nullable|string',
                    'portfolio_url' => 'nullable|file|mimes:pdf',
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'name' => 'nullable|string',
                    'address' => 'nullable|string',
                    'phone' => 'nullable|string',
                    'whatsapp_number' => 'nullable|string',
                    'email' => 'nullable|email',
                    'email_optional' => 'nullable|email',
                    'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                    'favicon' => 'nullable|file|mimes:ico,jpeg,png,jpg,gif,webp|max:2048',
                    'facebook_url' => 'nullable|string|url',
                    'twitter_url' => 'nullable|string|url',
                    'linkedin_url' => 'nullable|string|url',
                    'instagram_url' => 'nullable|string|url',
                    'pinterest_url' => 'nullable|string|url',
                    'youtube_url' => 'nullable|string|url',
                    'footer_content' => 'nullable|string',
                    'portfolio_url' => 'nullable|file|mimes:pdf',
                ];
                break;
        }
    }
}
