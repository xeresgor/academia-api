<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAlunoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $alunoId = $this->route('aluno');

        return [
            'user_id' => [
                'sometimes', 'required', 'integer', 'exists:users,id',
                Rule::unique('alunos', 'user_id')->ignore($alunoId),
            ],
            'telefone' => ['nullable', 'string', 'max:20'],
            'data_nascimento' => ['nullable', 'date', 'before:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.exists' => 'Usuário não encontrado.',
            'user_id.unique' => 'Este usuário já está cadastrado como aluno.',
            'data_nascimento.date' => 'Data de nascimento inválida.',
            'data_nascimento.before' => 'A data de nascimento deve ser anterior à data de hoje.',
        ];
    }
}
