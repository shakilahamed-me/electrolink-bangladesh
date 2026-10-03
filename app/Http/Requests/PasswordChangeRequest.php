<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PasswordChangeRequest extends FormRequest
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
                    'current_password' => 'required',
                    'password' => 'required|confirmed|min:8',
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'current_password' => 'required',
                    'password' => 'required|confirmed|min:8',
                ];
                break;
        }
    }

    public function messages()
    {
        return [
            'current_password.required' => 'The current password is required.',
            'password.required' => 'The new password is required.',
            'password.confirmed' => 'The new password confirmation does not match.',
            'password.min' => 'The new password must be at least :min characters.',
        ];
    }
}
