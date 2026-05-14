<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plano extends Model
{
    use HasFactory;

    protected $table = 'planos';

    protected $fillable = [
        'nome',
        'preco',
        'duracao_dias',
    ];

    protected function casts(): array
    {
        return [
            'preco' => 'decimal:2',
            'duracao_dias' => 'integer',
        ];
    }

    /**
     * Relacionamento 1:N — um plano pode ter várias matrículas.
     */
    public function matriculas(): HasMany
    {
        return $this->hasMany(Matricula::class);
    }
}
