<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ItemRequest extends FormRequest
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
                    'name' => 'required|string|max:255',
                    'description' => 'required|string|max:255',
                    'attributes.*' => 'required|string|max:255',
                    'attributes_types.*' => 'required|in:text', // Example validation rule for a select field
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'name' => 'required|string|max:255',
                    'description' => 'required|string|max:255',
                    'attributes.*' => 'required|string|max:255',
                    'attributes_types.*' => 'required|in:text', // Example validation rule for a select field
                ];
                break;
        }
    }
}
