<?php

namespace App\Http\Requests\Client;

use App\Models\Service;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use App\Dto\Booking\BookingData;
use MacTape\LaRules\CorrectPhone;
use Brick\PhoneNumber\PhoneNumber;
use App\Services\Tools\StringOperations;
use Illuminate\Foundation\Http\FormRequest;
use Brick\PhoneNumber\PhoneNumberParseException;

class CreateBookAppointmentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'serviceId' => 'required|integer|exists:services,id',
            'slot' => 'required|string',
            'comment' => 'nullable|string',
            'phone' => ['sometimes', 'nullable', new CorrectPhone],
            'agree' => 'required|accepted',
        ];
    }

    /**
     * @throws PhoneNumberParseException
     */
    public function toDataObject(): BookingData
    {
        $validated = $this->validated();

        return new BookingData(
            service: Service::query()->findOrFail($validated['serviceId']),
            slot: CarbonImmutable::parse($validated['slot'])->setTimezone(config('app.timezone')),
            comment: $validated['comment'] ?? null,
            phone: isset($validated['phone']) ? PhoneNumber::parse($validated['phone']) : null,
        );
    }

    protected function prepareForValidation(): void
    {
        $phoneInput = $this->input('phone');

        $this->merge([
            'phone' => StringOperations::prepareForValidator($phoneInput),
        ]);

        if (Str::contains($phoneInput, '__')) {
            $this->merge([
                'phone' => null,
            ]);
        }
    }
}
