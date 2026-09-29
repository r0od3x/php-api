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
            'email' => ['required_without:key', 'nullable', 'email'],
            'key' => ['required_without:email', 'nullable', 'string'],
            'sites' => ['sometimes', 'array'],
            'sites.*' => ['string'],
        ];
    }

    /**
     * Requested sites, or every configured site when none are given.
     */
    public function sites(): array
    {
        return $this->input('sites') ?: config('hm.sites');
    }
}
