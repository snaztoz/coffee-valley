<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUploadRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required'],
            'file' => ['required', 'file'],
            'author' => ['required'],
        ];
    }
}
