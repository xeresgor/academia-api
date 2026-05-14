<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAlunoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Cada usuário só pode ser cadastrado como aluno uma única vez
            'user_id' => ['required', 'integer', 'exists:users,id', 'unique:alunos,user_id'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'data_nascimento' => ['nullable', 'date', 'before:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'O ID do usuário é obrigatório.',
            'user_id.exists' => 'Usuário não encontrado.',
            'user_id.unique' => 'Este usuário já está cadastrado como aluno.',
            'data_nascimento.date' => 'Data de nascimento inválida.',
            'data_nascimento.before' => 'A data de nascimento deve ser anterior à data de hoje.',
            'telefone.max' => 'O telefone deve ter no máximo 20 caracteres.',
        ];
    }
}
