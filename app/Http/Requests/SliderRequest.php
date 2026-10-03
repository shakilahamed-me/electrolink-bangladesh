<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SliderRequest extends FormRequest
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
                    'slider' => "nullable|file|mimes:jpeg,png,jpg|max:10048",
                    'title' => "required|string",
                    'tagline' => "nullable|string",
                    'caption' => "nullable|string",
                    'description' => "nullable|string",
                    'url_type' => "nullable|string",
                     'button_url' => "nullable|string",
                    'button_text' => "nullable|string",
                    'button_url2' => "nullable|string",
                    'button_text2' => "nullable|string",
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'slider' => "nullable|file|mimes:jpeg,png,jpg|max:10048",
                    'title' => "required|string",
                    'tagline' => "nullable|string",
                    'caption' => "nullable|string",
                    'description' => "nullable|string",
                    'url_type' => "nullable|string",
                     'button_url' => "nullable|string",
                    'button_text' => "nullable|string",
                    'button_url2' => "nullable|string",
                    'button_text2' => "nullable|string",
                ];
                break;
        }
    }

    public function messages()
    {
        return [
            // 'name.required'=>'Please Enter Role Name',
            // 'name.unique'=>'Role Name Already Exists',
        ];
    }
}
