<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerRequest extends FormRequest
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
                    'name' => "required|string",
                    'email' => "required|email",
                    'phone' => "required|numeric",
                    'password' => "required|string",
                    'dob' => "date",
                    'photo' => "image",
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'name' => "required|string",
                    'email' => "required|email",
                    'phone' => "required|numeric",
                    'password' => "required|numeric",
                    'dob' => "date",
                ];
                break;
        }
    }
}
