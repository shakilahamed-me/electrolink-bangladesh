<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRatingRequest extends FormRequest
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
                    'product_id'    => "required|numeric",
                    'reviewer_name' => "required|string|max:255",
                    'rating'        => "required|numeric|min:1|max:5",
                    'review'        => "required|string"
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'product_id'    => "required|numeric",
                    'reviewer_name' => "required|string|max:255",
                    'rating'        => "required|numeric|min:1|max:5",
                    'review'        => "required|string"
                ];
                break;
        }
    }
}
