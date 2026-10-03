<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CustomerRegistrationRequest extends FormRequest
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
                    'name'     => 'required|string|max:255',
                    'email'    => 'required_without:phone|email|unique:customers,email',
                    'phone' => [
                        'required_without:email',
                        'regex:/^\+?[0-9\s\-\(\)]+$/',
                        'min:7',
                        'max:20'
                    ],
                    'company'  => 'nullable|string|max:255',
                    'password' => 'required|string|confirmed|min:8',
                ];
                break;

            case 'PUT':
            case 'PATCH':
                $customerId = $this->route('customer');
                return [
                    'name'     => 'required|string|max:255',
                    'email'    => [
                        'required_without:phone',
                        'email',
                        Rule::unique('customers', 'email')->ignore($customerId),
                    ],
                    'phone' => [
                        'required_without:email',
                        'regex:/^\+?[0-9\s\-\(\)]+$/',
                        'min:7',
                        'max:20'
                    ],
                    'company'  => 'nullable|string|max:255',
                    'password' => 'nullable|string|confirmed|min:8',
                ];
                break;

            default:
                return [];
                break;
        }
    }
}
