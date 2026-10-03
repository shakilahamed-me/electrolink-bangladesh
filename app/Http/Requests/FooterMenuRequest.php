<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class FooterMenuRequest extends FormRequest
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
        if (isset($this->id))
            $slugRule = Rule::unique('footer_menus', 'target_url')->whereNot('id',  $this->id)->whereNull('deleted_at');
        else
            $slugRule = Rule::unique('footer_menus', 'target_url')->whereNull('deleted_at');

        switch ($this->method()) {
            case 'POST':
                return [
                    'name' => 'nullable|string',
                    'target_url' => ['nullable', 'string', $slugRule],
                    // Add other validation rules for the remaining fields if needed
                    'parent_id' => 'nullable',
                    // 'type' => 'required|in:Main,Sub',
                    'sorting' => 'nullable',
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'name' => 'nullable|string',
                    'target_url' => ['nullable', 'string', $slugRule],
                    // Add other validation rules for the remaining fields if needed
                    'parent_id' => 'nullable',
                    // 'type' => 'required|in:Main,Sub',
                    'sorting' => 'nullable',

                ];
                break;
        }
    }
}
