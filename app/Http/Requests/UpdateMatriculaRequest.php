<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMatriculaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'aluno_id' => ['sometimes', 'required', 'integer', 'exists:alunos,id'],
            'plano_id' => ['sometimes', 'required', 'integer', 'exists:planos,id'],
            'data_inicio' => ['sometimes', 'required', 'date'],
            'data_fim' => ['sometimes', 'required', 'date', 'after:data_inicio'],
            'status' => ['sometimes', Rule::in(['ativa', 'inativa', 'suspensa'])],
        ];
    }

    public function messages(): array
    {
        return [
            'data_fim.after' => 'A data de fim deve ser posterior à data de início.',
            'status.in' => 'O status deve ser: ativa, inativa ou suspensa.',
        ];
    }
}
