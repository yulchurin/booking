<?php

namespace App\Http\Requests\Authentication;

use App\Dto\Authentication\LoginData;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'unique:users'],
            'password' => 'required|string|min:6|confirmed',
            'agreement' => 'required|accepted',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Введите email',
            'email.unique' => 'email уже используется',
            'password.required' => 'Пароль обязателен для заполнения',
            'password.confirmed' => 'Введенные пароли не совпадают',
            'agreement.required' => 'Для использования сервиса вы должны принять соглашение',
        ];
    }

    public function toData(): LoginData
    {
        return LoginData::from($this->validated());
    }
}
