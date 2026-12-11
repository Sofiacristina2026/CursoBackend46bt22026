<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Produto extends Model
{
    use HasFactory;

    public const TIPOS = [
        'produto' => 'Produto',
        'servico' => 'Serviço',
    ];

    public const CATEGORIAS = [
        'ensaio' => 'Ensaio',
        'album' => 'Álbum Impresso',
        'foto_impressa' => 'Foto Impressa',
        'acessorio' => 'Acessório',
        'pacote' => 'Pacote',
    ];

    public const STATUS = [
        'ativo' => 'Ativo',
        'inativo' => 'Inativo',
    ];

    protected $fillable = [
        'nome',
        'descricao',
        'tipo',
        'categoria',
        'preco',
        'status',
        'duracao_minutos',
        'estoque',
    ];

    protected $casts = [
        'preco' => 'decimal:2',
        'duracao_minutos' => 'integer',
        'estoque' => 'integer',
    ];

    /**
     * Um item do catálogo pode estar em vários agendamentos (belongsToMany).
     */
    public function agendamentos(): BelongsToMany
    {
        return $this->belongsToMany(Agendamento::class, 'agendamento_produto')
            ->withPivot(['quantidade', 'preco_unitario'])
            ->withTimestamps();
    }

    public function scopeAtivos(Builder $query): Builder
    {
        return $query->where('status', 'ativo');
    }

    public function tipoFormatado(): string
    {
        return self::TIPOS[$this->tipo] ?? $this->tipo;
    }

    public function categoriaFormatada(): string
    {
        return self::CATEGORIAS[$this->categoria] ?? $this->categoria;
    }
}
