<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRATION OPCIONAL — Tabela pivô para relacionamento N:N entre alunos e aulas.
 *
 * Por que existe: a especificação do trabalho exige relacionamentos 1:N E N:N.
 * O schema original só tem 1:N. Esta tabela cria a relação N:N (um aluno
 * frequenta várias aulas; uma aula tem vários alunos), modelada como
 * "presença". Se o seu professor não exigir N:N, basta deletar este arquivo.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aluno_aula', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aluno_id')
                ->constrained('alunos')
                ->cascadeOnDelete();
            $table->foreignId('aula_id')
                ->constrained('aulas')
                ->cascadeOnDelete();
            $table->boolean('presente')->default(false);
            $table->timestamps();

            // Garante que o mesmo aluno não seja inscrito duas vezes na mesma aula
            $table->unique(['aluno_id', 'aula_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aluno_aula');
    }
};
