<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

/**
 * Trait que padroniza as respostas JSON da API.
 *
 * Todas as respostas da API seguem o formato:
 *  - Sucesso: { "success": true, "message": "...", "data": {...} }
 *  - Erro:    { "success": false, "message": "...", "errors": {...} }
 */
trait ApiResponse
{
    /**
     * Retorna uma resposta de sucesso padronizada.
     */
    protected function successResponse(
        mixed $data = null,
        string $message = 'Operação realizada com sucesso',
        int $status = 200
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    /**
     * Resposta de criação de recurso (HTTP 201).
     */
    protected function createdResponse(
        mixed $data = null,
        string $message = 'Recurso criado com sucesso'
    ): JsonResponse {
        return $this->successResponse($data, $message, 201);
    }

    /**
     * Resposta sem conteúdo (HTTP 204) — usada normalmente em delete.
     */
    protected function noContentResponse(): JsonResponse
    {
        return response()->json(null, 204);
    }

    /**
     * Resposta de erro padronizada.
     */
    protected function errorResponse(
        string $message = 'Ocorreu um erro',
        int $status = 400,
        mixed $errors = null
    ): JsonResponse {
        $payload = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }

    /**
     * Resposta para recurso não encontrado (HTTP 404).
     */
    protected function notFoundResponse(string $message = 'Recurso não encontrado'): JsonResponse
    {
        return $this->errorResponse($message, 404);
    }

    /**
     * Resposta para acesso não autorizado (HTTP 401).
     */
    protected function unauthorizedResponse(string $message = 'Não autorizado'): JsonResponse
    {
        return $this->errorResponse($message, 401);
    }
}
