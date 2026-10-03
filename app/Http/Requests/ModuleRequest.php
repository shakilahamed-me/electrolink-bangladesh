<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ModuleRequest extends FormRequest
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
                    'name' => "required|string|unique:modules,name",
                    'route' => "string|nullable",
                    'sorting' => "numeric",
                    'icon' => "string|nullable",
                    'parent_id' => "numeric|nullable",
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'id'=>'required',
                    'name' => "required|string|unique:modules,name,{$this->id}",
                    'route' => "string|nullable",
                    'sorting' => "numeric",
                    'icon' => "string|nullable",
                    'parent_id' => "numeric|nullable",
                ];
                break;
        }
    }
    public function messages()
    {
        return [
            'id.required'=>'Data id is missing',
            'name.required'=>'Please Enter Module Name',
            'name.unique'=>'Module Name Already Exists',
            // 'route.unique'=>'Module Route Already Exists',
        ];
    }
}
