<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePlanoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            // Preço não pode ser negativo (regra de negócio do trabalho)
            'preco' => ['required', 'numeric', 'min:0'],
            // Duração mínima de 1 dia
            'duracao_dias' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome do plano é obrigatório.',
            'preco.required' => 'O preço é obrigatório.',
            'preco.numeric' => 'O preço deve ser um valor numérico.',
            'preco.min' => 'O preço não pode ser negativo.',
            'duracao_dias.required' => 'A duração é obrigatória.',
            'duracao_dias.integer' => 'A duração deve ser um número inteiro.',
            'duracao_dias.min' => 'A duração mínima é de 1 dia.',
        ];
    }
}
