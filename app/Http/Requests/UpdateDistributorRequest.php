<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDistributorRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required'],
            'city' => ['required'],
            'state' => ['required'],
            'country' => ['required', 'in:australia,netherland'],
            'phone' => ['required'],
            'email' => ['required', 'email'],
        ];
    }
}
