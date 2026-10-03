<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PartnerRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'nullable|string',
            'logo' => 'nullable',
            'link' => 'nullable|url',
            'sorting' => 'nullable|integer',
            'status' => 'nullable|in:Active,Inactive',
        ];
    }
}
