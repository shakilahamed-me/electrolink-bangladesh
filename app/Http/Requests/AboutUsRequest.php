<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AboutUsRequest extends FormRequest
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
                    'id' => 'nullable',
                    'type' => 'required|string',
                    'title' => "required|string",
                    'sub_title' => "nullable|string",
                    'description' => "required|string",
                    'image' => "nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120",
                    'meta_title' => "nullable|string",
                    'meta_keywords' => "nullable|string",
                    'meta_description' => "nullable|string",
                ];
                break;
        }
    }
}
