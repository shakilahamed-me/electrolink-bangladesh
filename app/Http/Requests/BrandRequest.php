<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class BrandRequest extends FormRequest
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
        if (isset($this->id))
            $slugRule = Rule::unique('brands', 'slug')->whereNot('id',  $this->id)->whereNull('deleted_at');
        else
            $slugRule = Rule::unique('brands', 'slug')->whereNull('deleted_at');

        switch ($this->method()) {
            case 'POST':
                return [
                    'name' => 'required|string',
                    'subtitle' => 'nullable|string|max:500',
                    'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                    'slug' => ['nullable', 'string', $slugRule],
                    'meta_title' => 'nullable|string|max:500',
                    'meta_keywords' => 'nullable|string|max:500',
                    'meta_description' => 'nullable|string|max:1000',
                    'sorting' => 'nullable|integer',
                    'status' => 'nullable|in:Active,Inactive',
                    'question' => 'nullable|array',
                    'question.*' => 'nullable|string',
                    'answer' => 'nullable|array',
                    'answer.*' => 'nullable|string',
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'name' => 'required|string',
                    'subtitle' => 'nullable|string|max:500',
                    'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                    'slug' => ['nullable', 'string', $slugRule],
                    'meta_title' => 'nullable|string|max:500',
                    'meta_keywords' => 'nullable|string|max:500',
                    'meta_description' => 'nullable|string|max:1000',
                    'sorting' => 'nullable|integer',
                    'status' => 'nullable|in:Active,Inactive',
                    'question' => 'nullable|array',
                    'question.*' => 'nullable|string',
                    'answer' => 'nullable|array',
                    'answer.*' => 'nullable|string',
                ];
                break;
        }
    }
}
