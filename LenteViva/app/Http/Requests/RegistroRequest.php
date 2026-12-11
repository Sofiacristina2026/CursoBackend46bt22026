<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegistroRequest extends StoreClienteRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['email'][] = Rule::unique('users', 'email');
        $rules['password'] = ['required', 'confirmed', Password::min(8)];
        return $rules;
    }

    public function messages(): array
    {
        return parent::messages() + [
            'password.required' => 'Informe uma senha.',
            'password.confirmed' => 'As senhas não coincidem.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
        ];
    }
}
