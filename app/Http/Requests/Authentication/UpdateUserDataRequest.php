<?php

namespace App\Http\Requests\Authentication;

use Illuminate\Support\Str;
use MacTape\LaRules\CorrectPhone;
use App\Dto\Authentication\UserData;
use App\Services\Tools\StringOperations;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserDataRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'nullable|string|max:255',
            'nickname' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'phone' => ['nullable', new CorrectPhone],
        ];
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

    public function toData(): UserData
    {
        return UserData::from($this->validated());
    }
}
