<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMatriculaRequest;
use App\Http\Requests\UpdateMatriculaRequest;
use App\Models\Matricula;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class MatriculaController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/matriculas
     */
    public function index(): JsonResponse
    {
        $matriculas = Matricula::with(['aluno.user', 'plano'])->get();

        return $this->successResponse($matriculas, 'Matrículas listadas com sucesso');
    }

    /**
     * POST /api/matriculas
     */
    public function store(StoreMatriculaRequest $request): JsonResponse
    {
        $matricula = Matricula::create($request->validated());

        return $this->createdResponse(
            $matricula->load(['aluno.user', 'plano']),
            'Matrícula cadastrada com sucesso'
        );
    }

    /**
     * GET /api/matriculas/{matricula}
     */
    public function show(Matricula $matricula): JsonResponse
    {
        $matricula->load(['aluno.user', 'plano', 'aulas.instrutor.user']);

        return $this->successResponse($matricula, 'Matrícula encontrada');
    }

    /**
     * PUT/PATCH /api/matriculas/{matricula}
     */
    public function update(UpdateMatriculaRequest $request, Matricula $matricula): JsonResponse
    {
        $matricula->update($request->validated());

        return $this->successResponse(
            $matricula->fresh()->load(['aluno.user', 'plano']),
            'Matrícula atualizada com sucesso'
        );
    }

    /**
     * DELETE /api/matriculas/{matricula}
     */
    public function destroy(Matricula $matricula): JsonResponse
    {
        $matricula->delete();

        return $this->successResponse(null, 'Matrícula removida com sucesso');
    }
}
