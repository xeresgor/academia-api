<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInstrutorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id', 'unique:instrutores,user_id'],
            'especialidade' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'O ID do usuário é obrigatório.',
            'user_id.exists' => 'Usuário não encontrado.',
            'user_id.unique' => 'Este usuário já está cadastrado como instrutor.',
            'especialidade.required' => 'A especialidade é obrigatória.',
            'especialidade.max' => 'A especialidade deve ter no máximo 255 caracteres.',
        ];
    }
}
