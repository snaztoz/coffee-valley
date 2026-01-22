<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDistributorRequest extends FormRequest
{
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
