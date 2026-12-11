<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cliente extends Model
{
    use HasFactory;

    /** Tipos de ensaio oferecidos pelo estúdio. */
    public const TIPOS_ENSAIO = [
        'corporativo' => 'Ensaio Corporativo',
        'gestante' => 'Ensaio Gestante',
        'book' => 'Book de Fotos',
        'casamento' => 'Casamento',
        'aniversario' => 'Aniversário',
        'newborn' => 'Newborn / Bebê',
    ];

    protected $fillable = [
        'nome',
        'email',
        'telefone',
        'cpf',
        'data_nascimento',
        'tipo_ensaio_preferido',
        'observacoes',
    ];

    protected $casts = [
        'data_nascimento' => 'date',
    ];

    /**
     * Um cliente pode ter um ou mais agendamentos (hasMany).
     */
    public function agendamentos(): HasMany
    {
        return $this->hasMany(Agendamento::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tipoEnsaioPreferidoFormatado(): string
    {
        return (string) (self::TIPOS_ENSAIO[$this->tipo_ensaio_preferido] ?? $this->tipo_ensaio_preferido);
    }
}
