<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAulaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'matricula_id' => ['sometimes', 'required', 'integer', 'exists:matriculas,id'],
            'instrutor_id' => ['sometimes', 'required', 'integer', 'exists:instrutores,id'],
            'nome' => ['sometimes', 'required', 'string', 'max:255'],
            'horario' => ['sometimes', 'required', 'date'],
            'vagas' => ['sometimes', 'required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'vagas.min' => 'A aula precisa ter pelo menos 1 vaga disponível.',
        ];
    }
}
