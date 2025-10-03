<?php

namespace App\Http\Requests\Vendor;

use App\Enums\Status;
use Illuminate\Validation\Rule;
use App\Dto\Booking\StatusChangeData;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAppointmentStatus extends FormRequest
{
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(Status::class)],
            'comment' => ['sometimes', 'nullable', 'string'],
        ];
    }

    public function toData(): StatusChangeData
    {
        return StatusChangeData::from($this->validated());
    }
}
