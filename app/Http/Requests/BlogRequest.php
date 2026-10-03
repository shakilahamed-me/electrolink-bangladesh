<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class BlogRequest extends FormRequest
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
            $slugRule = Rule::unique('blogs', 'slug')->whereNot('id',  $this->id)->whereNull('deleted_at');
        else
            $slugRule = Rule::unique('blogs', 'slug')->whereNull('deleted_at');

        switch ($this->method()) {
            case 'POST':
                return [
                    'category_id' => 'nullable|integer',
                    'sub_category_id' => 'nullable|integer',
                    'title' => 'nullable|string|max:255',
                    'slug' => ['nullable', 'string', $slugRule],
                    'segment' => 'nullable|string|max:255',
                    'meta_title' => 'nullable|string|max:500',
                    'meta_keywords' => 'nullable|string|max:500',
                    'meta_description' => 'nullable|string|max:1000',
                    'content' => 'required|string',
                    'type' => 'required|string',
                    'is_activity' => 'nullable|boolean',
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'category_id' => 'nullable|integer',
                    'sub_category_id' => 'nullable|integer',
                    'title' => 'nullable|string|max:255',
                    'slug' => ['nullable', 'string', $slugRule],
                    'segment' => 'nullable|string|max:255',
                    'meta_title' => 'nullable|string|max:500',
                    'meta_keywords' => 'nullable|string|max:500',
                    'meta_description' => 'nullable|string|max:1000',
                    'content' => 'required|string',
                    'type' => 'required|string',
                    'is_activity' => 'nullable|boolean',
                ];
                break;
        }
    }
}
