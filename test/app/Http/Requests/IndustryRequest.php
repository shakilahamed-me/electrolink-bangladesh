<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class IndustryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        if (isset($this->id)) {
            $slugRule = Rule::unique('industries', 'slug')->whereNot('id',  $this->id)->whereNull('deleted_at');
        } else {
            $slugRule = Rule::unique('industries', 'slug')->whereNull('deleted_at');
        }
        
        $rules = [
            'category_id' => 'nullable|integer',
            'sub_category_id' => 'nullable|integer',
            'child_category_id' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'slug' => ['nullable', 'string', $slugRule],
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'status' => 'nullable|in:Active,Inactive',
            'sorting' => 'nullable|integer',
        ];

        return $rules;
    }
}
