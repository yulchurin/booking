<?php

namespace App\Http\Requests\Authentication;

use App\Dto\Authentication\LoginData;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'unique:users'],
            'password' => 'required|string|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Введите email',
            'password.required' => 'Пароль обязателен для заполнения',
        ];
    }

    public function toData(): LoginData
    {
        return LoginData::from($this->validated());
    }
}
