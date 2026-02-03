<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClientSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'api_token' => 'required|string',
            'sites' => 'required|array|min:1',
            'email' => 'nullable|email',
            'key' => 'nullable|string',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (!$this->email && !$this->key) {
                $validator->errors()->add(
                    'search',
                    'Email or key is required'
                );
            }
        });
    }
}
