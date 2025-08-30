<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'o campo nome é obrigatório.',
            'email.required' => 'o campo email é obrigatório.',
            'email.email' => 'o campo email é inválido.',
            'email.unique' => 'o campo nome já foi cadastrado',
            'password.required' => 'o campo senha é obrigatório.',
            'password.min' => 'o campo senha precisa ter no minimo 6 caracteres.',
        ];
    }
}
