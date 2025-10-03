<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @deprecated
 */
class CancelBookAppointmentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'appointment_id' => 'required|int',
        ];
    }
}
