<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAulaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'matricula_id' => ['required', 'integer', 'exists:matriculas,id'],
            'instrutor_id' => ['required', 'integer', 'exists:instrutores,id'],
            'nome' => ['required', 'string', 'max:255'],
            'horario' => ['required', 'date'],
            // Vagas mínimas: 1 (regra de negócio)
            'vagas' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'matricula_id.required' => 'A matrícula é obrigatória.',
            'matricula_id.exists' => 'Matrícula não encontrada.',
            'instrutor_id.required' => 'O instrutor é obrigatório.',
            'instrutor_id.exists' => 'Instrutor não encontrado.',
            'nome.required' => 'O nome da aula é obrigatório.',
            'horario.required' => 'O horário é obrigatório.',
            'horario.date' => 'Horário inválido.',
            'vagas.required' => 'O número de vagas é obrigatório.',
            'vagas.min' => 'A aula precisa ter pelo menos 1 vaga disponível.',
        ];
    }
}
