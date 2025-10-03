<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

class ByCityRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'city' => 'required|integer|exists:cities,id',
        ];
    }
}
