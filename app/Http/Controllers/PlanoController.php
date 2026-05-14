<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePlanoRequest;
use App\Http\Requests\UpdatePlanoRequest;
use App\Models\Plano;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class PlanoController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/planos
     */
    public function index(): JsonResponse
    {
        $planos = Plano::all();

        return $this->successResponse($planos, 'Planos listados com sucesso');
    }

    /**
     * POST /api/planos
     */
    public function store(StorePlanoRequest $request): JsonResponse
    {
        $plano = Plano::create($request->validated());

        return $this->createdResponse($plano, 'Plano cadastrado com sucesso');
    }

    /**
     * GET /api/planos/{plano}
     */
    public function show(Plano $plano): JsonResponse
    {
        $plano->load('matriculas.aluno.user');

        return $this->successResponse($plano, 'Plano encontrado');
    }

    /**
     * PUT/PATCH /api/planos/{plano}
     */
    public function update(UpdatePlanoRequest $request, Plano $plano): JsonResponse
    {
        $plano->update($request->validated());

        return $this->successResponse($plano->fresh(), 'Plano atualizado com sucesso');
    }

    /**
     * DELETE /api/planos/{plano}
     */
    public function destroy(Plano $plano): JsonResponse
    {
        $plano->delete();

        return $this->successResponse(null, 'Plano removido com sucesso');
    }
}
