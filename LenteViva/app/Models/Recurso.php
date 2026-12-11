<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recurso extends Model
{
    use HasFactory;

    public const TIPOS = [
        'cenario' => 'Cenário',
        'sala' => 'Sala',
        'fotografo' => 'Fotógrafo(a)',
    ];

    protected $fillable = [
        'nome',
        'tipo',
        'disponivel',
    ];

    protected $casts = [
        'disponivel' => 'boolean',
    ];

    /**
     * Um recurso (cenário/sala/fotógrafo) recebe vários agendamentos.
     * É por recurso que validamos o conflito de horário.
     */
    public function agendamentos(): HasMany
    {
        return $this->hasMany(Agendamento::class);
    }

    public function tipoFormatado(): string
    {
        return self::TIPOS[$this->tipo] ?? $this->tipo;
    }
}
