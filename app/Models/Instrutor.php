<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instrutor extends Model
{
    use HasFactory;

    protected $table = 'instrutores';

    protected $fillable = [
        'user_id',
        'especialidade',
    ];

    /**
     * Relacionamento inverso 1:1 com User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relacionamento 1:N — um instrutor ministra várias aulas.
     */
    public function aulas(): HasMany
    {
        return $this->hasMany(Aula::class);
    }
}
