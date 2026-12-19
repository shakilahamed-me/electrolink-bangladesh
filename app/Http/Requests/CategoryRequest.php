<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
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
            $slugRule = Rule::unique('categories', 'slug')->whereNot('id', $this->id)->whereNull('deleted_at');
        else
            $slugRule = Rule::unique('categories', 'slug')->whereNull('deleted_at');

        switch ($this->method()) {
            case 'POST':
                return [
                    'parent_id' => "nullable",
                    'image' => "nullable|image",
                    'name' => "required|string",
                    'type' => "required",
                    'slug' => ['nullable', 'string', $slugRule],
                    'meta_keywords' => "nullable|string",
                    'meta_description' => "nullable|string",
                    'meta_title' => "nullable|string",
                    'tagline' => "nullable|string",
                    'description' => "nullable|string",
                    'module' => "nullable|string",
                    'sorting' => "nullable|integer",
                    'status' => "nullable|in:Active,Inactive",
                    'faq_question' => "nullable|array",
                    'faq_answer' => "nullable|array",
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'parent_id' => "nullable",
                    'image' => "nullable|image",
                    'name' => "required|string",
                    'type' => "required",
                    'slug' => ['nullable', 'string', $slugRule],
                    'meta_keywords' => "nullable|string",
                    'meta_description' => "nullable|string",
                    'meta_title' => "nullable|string",
                    'tagline' => "nullable|string",
                    'description' => "nullable|string",
                    'module' => "nullable|string",
                    'sorting' => "nullable|integer",
                    'status' => "nullable|in:Active,Inactive",
                ];
                break;
        }
    }
}
