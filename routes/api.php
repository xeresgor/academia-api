<?php

use App\Http\Controllers\AlunoController;
use App\Http\Controllers\AulaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InstrutorController;
use App\Http\Controllers\MatriculaController;
use App\Http\Controllers\PlanoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Sistema de Gestão de Academia
|--------------------------------------------------------------------------
|
| Todas as rotas abaixo são prefixadas automaticamente com /api por
| conta da configuração do bootstrap/app.php (withRouting api).
|
*/

// ====================================================================
// ROTAS PÚBLICAS — Não requerem autenticação
// ====================================================================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ====================================================================
// ROTAS PROTEGIDAS — Requerem token Sanctum válido (Bearer Token)
// ====================================================================
Route::middleware('auth:sanctum')->group(function () {

    // --- Autenticação ---
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // --- CRUD de Alunos ---
    Route::apiResource('alunos', AlunoController::class);

    // --- CRUD de Instrutores ---
    Route::apiResource('instrutores', InstrutorController::class);

    // --- CRUD de Planos ---
    Route::apiResource('planos', PlanoController::class);

    // --- CRUD de Matrículas ---
    Route::apiResource('matriculas', MatriculaController::class);

    // --- CRUD de Aulas ---
    Route::apiResource('aulas', AulaController::class);
});
