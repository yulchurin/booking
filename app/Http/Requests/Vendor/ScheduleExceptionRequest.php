<?php

namespace App\Http\Requests\Vendor;

use App\Dto\Schedule\ScheduleExceptionData;
use Illuminate\Foundation\Http\FormRequest;

class ScheduleExceptionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'startDate' => 'required|date',
            'endDate' => 'required|date',
            'startTime' => 'required|string',
            'endTime' => 'required|string',
            'description' => 'sometimes|nullable|string',
            'declineAffected' => 'required|boolean',
        ];
    }

    public function toData(): ScheduleExceptionData
    {
        return ScheduleExceptionData::from($this->validated());
    }
}
