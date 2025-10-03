<?php

namespace App\Http\Requests\Vendor;

use App\Dto\Service\ServiceData;
use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|numeric|between:1,1440',
            'category' => 'required|integer|exists:service_categories,id',
            'data' => 'nullable|array',
            'useCurrentLocation' => 'required|boolean',
            'locationWasChanged' => 'required|boolean',
            'cityId' => 'nullable|integer|exists:cities,id',
            'latitude' => ['nullable', 'numeric', 'between:-180,180'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }

    public function toData(): ServiceData
    {
        return ServiceData::from($this->validated());
    }
}
