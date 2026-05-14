<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlunoRequest;
use App\Http\Requests\UpdateAlunoRequest;
use App\Models\Aluno;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class AlunoController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/alunos — Lista todos os alunos com seus usuários.
     */
    public function index(): JsonResponse
    {
        $alunos = Aluno::with('user')->get();

        return $this->successResponse($alunos, 'Alunos listados com sucesso');
    }

    /**
     * POST /api/alunos — Cadastra um novo aluno.
     */
    public function store(StoreAlunoRequest $request): JsonResponse
    {
        $aluno = Aluno::create($request->validated());

        return $this->createdResponse(
            $aluno->load('user'),
            'Aluno cadastrado com sucesso'
        );
    }

    /**
     * GET /api/alunos/{aluno} — Exibe um aluno específico com seus relacionamentos.
     */
    public function show(Aluno $aluno): JsonResponse
    {
        $aluno->load(['user', 'matriculas.plano', 'matriculas.aulas']);

        return $this->successResponse($aluno, 'Aluno encontrado');
    }

    /**
     * PUT/PATCH /api/alunos/{aluno} — Atualiza os dados do aluno.
     */
    public function update(UpdateAlunoRequest $request, Aluno $aluno): JsonResponse
    {
        $aluno->update($request->validated());

        return $this->successResponse(
            $aluno->fresh()->load('user'),
            'Aluno atualizado com sucesso'
        );
    }

    /**
     * DELETE /api/alunos/{aluno} — Remove o aluno.
     */
    public function destroy(Aluno $aluno): JsonResponse
    {
        $aluno->delete();

        return $this->successResponse(null, 'Aluno removido com sucesso');
    }
}
