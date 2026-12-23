<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminRequest extends FormRequest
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

    public function rules()
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH') || $this->filled('id');

        return [
            'first_name' => "required|string",
            'last_name' => "required|string",
            'email' => "required|email",
            'phone' => "required|numeric",
            'photo' => "nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048",
            'password' => $isUpdate ? "nullable|string|min:8" : "required|string|min:8",
            'address' => "string|nullable",
        ];
    }
    public function messages()
    {
        return [
            // 'name.required'=>'Please Enter Role Name',
            // 'name.unique'=>'Role Name Already Exists',
        ];
    }
}
