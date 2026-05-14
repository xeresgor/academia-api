<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Aula extends Model
{
    use HasFactory;

    protected $table = 'aulas';

    protected $fillable = [
        'matricula_id',
        'instrutor_id',
        'nome',
        'horario',
        'vagas',
    ];

    protected function casts(): array
    {
        return [
            'horario' => 'datetime',
            'vagas' => 'integer',
        ];
    }

    /**
     * Relacionamento inverso N:1 com Matricula.
     */
    public function matricula(): BelongsTo
    {
        return $this->belongsTo(Matricula::class);
    }

    /**
     * Relacionamento inverso N:1 com Instrutor.
     */
    public function instrutor(): BelongsTo
    {
        return $this->belongsTo(Instrutor::class);
    }

    /**
     * Relacionamento N:N — uma aula é frequentada por vários alunos (via pivô).
     * Use somente se você criou a migration aluno_aula.
     */
    public function alunos(): BelongsToMany
    {
        return $this->belongsToMany(Aluno::class, 'aluno_aula')
            ->withPivot('presente')
            ->withTimestamps();
    }
}
