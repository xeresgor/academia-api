<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aluno extends Model
{
    use HasFactory;

    protected $table = 'alunos';

    protected $fillable = [
        'user_id',
        'telefone',
        'data_nascimento',
    ];

    protected function casts(): array
    {
        return [
            'data_nascimento' => 'date',
        ];
    }

    /**
     * Relacionamento inverso 1:1 com User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relacionamento 1:N — um aluno tem várias matrículas ao longo do tempo.
     */
    public function matriculas(): HasMany
    {
        return $this->hasMany(Matricula::class);
    }

    /**
     * Relacionamento N:N — um aluno frequenta várias aulas (via tabela pivô).
     * Use somente se você criou a migration aluno_aula.
     */
    public function aulas(): BelongsToMany
    {
        return $this->belongsToMany(Aula::class, 'aluno_aula')
            ->withPivot('presente')
            ->withTimestamps();
    }
}
