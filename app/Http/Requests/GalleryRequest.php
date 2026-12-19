<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GalleryRequest extends FormRequest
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
                    'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                    'sorting' => 'nullable|integer',
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'name' => 'nullable|string',
                    'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                    'sorting' => 'nullable|integer',
                ];
                break;
        }
    }
}
