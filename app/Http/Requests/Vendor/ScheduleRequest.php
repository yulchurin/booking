<?php

namespace App\Http\Requests\Vendor;

use App\Dto\Schedule\ScheduleData;
use Illuminate\Foundation\Http\FormRequest;

class ScheduleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'startDate' => 'required|date',
            'endDate' => 'required|date',
            'startTime' => 'required|string',
            'endTime' => 'required|string',
            'daysOfWeek' => 'required|array|min:1',
            'daysOfWeek.*' => 'required|array|min:1',
            'daysOfWeek.*.index' => 'required|integer|min:1|max:7',
            'quant' => 'required|integer|min:1|max:1440',
            'autoConfirm' => 'required|boolean',
            'excludeDaysOff' => 'required|boolean',
            'description' => 'sometimes|nullable|string',
            'breakStart' => 'sometimes|nullable|string',
            'breakEnd' => 'sometimes|nullable|string',
        ];
    }

    public function toData(): ScheduleData
    {
        return ScheduleData::from($this->validated());
    }
}
