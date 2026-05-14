<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInstrutorRequest;
use App\Http\Requests\UpdateInstrutorRequest;
use App\Models\Instrutor;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class InstrutorController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/instrutores
     */
    public function index(): JsonResponse
    {
        $instrutores = Instrutor::with('user')->get();

        return $this->successResponse($instrutores, 'Instrutores listados com sucesso');
    }

    /**
     * POST /api/instrutores
     */
    public function store(StoreInstrutorRequest $request): JsonResponse
    {
        $instrutor = Instrutor::create($request->validated());

        return $this->createdResponse(
            $instrutor->load('user'),
            'Instrutor cadastrado com sucesso'
        );
    }

    /**
     * GET /api/instrutores/{instrutor}
     */
    public function show(Instrutor $instrutor): JsonResponse
    {
        $instrutor->load(['user', 'aulas']);

        return $this->successResponse($instrutor, 'Instrutor encontrado');
    }

    /**
     * PUT/PATCH /api/instrutores/{instrutor}
     */
    public function update(UpdateInstrutorRequest $request, Instrutor $instrutor): JsonResponse
    {
        $instrutor->update($request->validated());

        return $this->successResponse(
            $instrutor->fresh()->load('user'),
            'Instrutor atualizado com sucesso'
        );
    }

    /**
     * DELETE /api/instrutores/{instrutor}
     */
    public function destroy(Instrutor $instrutor): JsonResponse
    {
        $instrutor->delete();

        return $this->successResponse(null, 'Instrutor removido com sucesso');
    }
}
