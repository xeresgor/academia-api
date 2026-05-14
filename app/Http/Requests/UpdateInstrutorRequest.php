<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInstrutorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $instrutorId = $this->route('instrutor');

        return [
            'user_id' => [
                'sometimes', 'required', 'integer', 'exists:users,id',
                Rule::unique('instrutores', 'user_id')->ignore($instrutorId),
            ],
            'especialidade' => ['sometimes', 'required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.exists' => 'Usuário não encontrado.',
            'user_id.unique' => 'Este usuário já está cadastrado como instrutor.',
            'especialidade.required' => 'A especialidade é obrigatória.',
        ];
    }
}
