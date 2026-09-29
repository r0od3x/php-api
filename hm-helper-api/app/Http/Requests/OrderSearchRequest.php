<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sites' => ['sometimes', 'array'],
            'sites.*' => ['string'],
            'email' => ['nullable', 'email'],
            'key' => ['nullable', 'string'],
            'order_ref' => ['nullable', 'string'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (! $this->email && ! $this->key && ! $this->order_ref) {
                $validator->errors()->add(
                    'search',
                    'At least one search criterion is required (email, key or order_ref)'
                );
            }
        });
    }

    /**
     * Requested sites, or every configured site when none are given.
     */
    public function sites(): array
    {
        return $this->input('sites') ?: config('hm.sites');
    }
}
