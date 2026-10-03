<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AccountRequest extends FormRequest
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
                    'user_id' => 'nullable|integer',
                    'account_holder_name' => 'nullable|string',
                    'account_number' => 'nullable|string',
                    'branch' => 'nullable|string',
                    'routing_number' => 'nullable|string',
                    'balance' => 'numeric|between:-9999999999999.99,9999999999999.99',
                    'opening_balance' => 'numeric|between:-9999999999999.99,9999999999999.99',
                    'account_type' => 'nullable|string',
                    'user_type' => 'nullable|in:Admin,Seller,Customer',
                    'status' => 'nullable|in:Active,Inactive,Closed',
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'user_id' => 'nullable|integer',
                    'account_holder_name' => 'nullable|string',
                    'account_number' => 'nullable|string',
                    'branch' => 'nullable|string',
                    'routing_number' => 'nullable|string',
                    'balance' => 'numeric|between:-9999999999999.99,9999999999999.99',
                    'opening_balance' => 'numeric|between:-9999999999999.99,9999999999999.99',
                    'account_type' => 'nullable|string',
                    'user_type' => 'nullable|in:Admin,Seller,Customer',
                    'status' => 'nullable|in:Active,Inactive,Closed',
                ];
                break;
        }
    }
}
