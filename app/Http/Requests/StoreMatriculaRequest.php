<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMatriculaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'aluno_id' => ['required', 'integer', 'exists:alunos,id'],
            'plano_id' => ['required', 'integer', 'exists:planos,id'],
            'data_inicio' => ['required', 'date'],
            // data_fim deve ser SEMPRE posterior a data_inicio (regra de negócio)
            'data_fim' => ['required', 'date', 'after:data_inicio'],
            // Status só aceita esses 3 valores
            'status' => ['nullable', Rule::in(['ativa', 'inativa', 'suspensa'])],
        ];
    }

    public function messages(): array
    {
        return [
            'aluno_id.required' => 'O aluno é obrigatório.',
            'aluno_id.exists' => 'Aluno não encontrado.',
            'plano_id.required' => 'O plano é obrigatório.',
            'plano_id.exists' => 'Plano não encontrado.',
            'data_inicio.required' => 'A data de início é obrigatória.',
            'data_inicio.date' => 'Data de início inválida.',
            'data_fim.required' => 'A data de fim é obrigatória.',
            'data_fim.date' => 'Data de fim inválida.',
            'data_fim.after' => 'A data de fim deve ser posterior à data de início.',
            'status.in' => 'O status deve ser: ativa, inativa ou suspensa.',
        ];
    }
}
