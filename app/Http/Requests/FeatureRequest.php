<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class FeatureRequest extends FormRequest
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
            $slugRule = Rule::unique('features', 'slug')->whereNot('id',  $this->id)->whereNull('deleted_at');
        else
            $slugRule = Rule::unique('features', 'slug')->whereNull('deleted_at');

        switch ($this->method()) {
            case 'POST':
                return [
                    'title' => 'nullable|string|max:255',
                    'slug' => ['nullable', 'string', $slugRule],
                    'description' => 'nullable|string',
                    'type' => 'required|string',

                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'title' => 'nullable|string|max:255',
                    'slug' => ['nullable', 'string', $slugRule],
                    'description' => 'nullable|string',
                    'type' => 'required|string',
                ];
                break;
        }
    }
}
