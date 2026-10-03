<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewsEventRequest extends FormRequest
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
            $slugRule = Rule::unique('news_events', 'slug')->whereNot('id',  $this->id)->whereNull('deleted_at');
        else
            $slugRule = Rule::unique('news_events', 'slug')->whereNull('deleted_at');

        switch ($this->method()) {
            case 'POST':
                return [
                    'title' => 'nullable|string|max:255',
                    'slug' => ['nullable', 'string', $slugRule],
                    'meta_title' => 'nullable|string|max:500',
                    'meta_keywords' => 'nullable|string|max:500',
                    'meta_description' => 'nullable|string|max:1000',
                    'category' => 'required|string',
                    'date' => 'nullable',
                    'description' => 'nullable|string',
                    'type' => 'required|string',

                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'title' => 'nullable|string|max:255',
                    'slug' => ['nullable', 'string', $slugRule],
                    'meta_title' => 'nullable|string|max:500',
                    'meta_keywords' => 'nullable|string|max:500',
                    'meta_description' => 'nullable|string|max:1000',
                    'category' => 'required|string',
                    'date' => 'nullable',
                    'description' => 'nullable|string',
                    'type' => 'required|string',
                ];
                break;
        }
    }
}
