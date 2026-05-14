<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAulaRequest;
use App\Http\Requests\UpdateAulaRequest;
use App\Models\Aula;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class AulaController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/aulas
     */
    public function index(): JsonResponse
    {
        $aulas = Aula::with(['matricula.aluno.user', 'instrutor.user'])->get();

        return $this->successResponse($aulas, 'Aulas listadas com sucesso');
    }

    /**
     * POST /api/aulas
     */
    public function store(StoreAulaRequest $request): JsonResponse
    {
        $aula = Aula::create($request->validated());

        return $this->createdResponse(
            $aula->load(['matricula', 'instrutor.user']),
            'Aula cadastrada com sucesso'
        );
    }

    /**
     * GET /api/aulas/{aula}
     */
    public function show(Aula $aula): JsonResponse
    {
        $aula->load(['matricula.aluno.user', 'matricula.plano', 'instrutor.user']);

        return $this->successResponse($aula, 'Aula encontrada');
    }

    /**
     * PUT/PATCH /api/aulas/{aula}
     */
    public function update(UpdateAulaRequest $request, Aula $aula): JsonResponse
    {
        $aula->update($request->validated());

        return $this->successResponse(
            $aula->fresh()->load(['matricula', 'instrutor.user']),
            'Aula atualizada com sucesso'
        );
    }

    /**
     * DELETE /api/aulas/{aula}
     */
    public function destroy(Aula $aula): JsonResponse
    {
        $aula->delete();

        return $this->successResponse(null, 'Aula removida com sucesso');
    }
}
