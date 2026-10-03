<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactUsRequest extends FormRequest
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
                    'inquiry_category' => "nullable|string",
                    'contact_name' => "required|string",
                    'contact_company' => "nullable|string",
                    'contact_department' => "nullable|string",
                    'contact_telephone' => "required|string",
                    'contact_email' => "required|email",
                    'contact_country' => "nullable|string",
                    'contact_subject' => "nullable|string",
                    'inquiry_message' => "nullable|string",
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'inquiry_category' => "nullable|string",
                    'contact_name' => "required|string",
                    'contact_company' => "nullable|string",
                    'contact_department' => "nullable|string",
                    'contact_telephone' => "required|string",
                    'contact_email' => "required|email",
                    'contact_country' => "nullable|string",
                    'contact_subject' => "nullable|string",
                    'inquiry_message' => "nullable|string",
                ];
                break;
        }
    }
}
