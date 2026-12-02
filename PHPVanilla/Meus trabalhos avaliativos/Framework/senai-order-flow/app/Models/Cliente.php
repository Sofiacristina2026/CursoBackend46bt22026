<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * SEMANA 17 — Modelo Cliente (Padrão Active Record).
 *
 * Cada instância desta classe representa UMA LINHA da tabela "clientes".
 * Convenção do Eloquent: classe singular "Cliente" -> tabela plural "clientes"
 * (por isso NÃO precisamos declarar protected $table, mas mantivemos explícito
 * para didática, conforme a atividade).
 *
 * Relacionamentos mapeados:
 *   1:1 -> perfilFinanceiro (hasOne)
 *   1:N -> pedidos          (hasMany)
 */
final class Cliente extends Model
{
    // Nome explícito da tabela (opcional se seguir a convenção plural)
    protected $table = 'clientes';

    // Campos permitidos em criação em massa ($fillable protege contra Mass Assignment:
    // um atacante não consegue injetar colunas extras como "is_admin")
    protected $fillable = [
        'razao_social',
        'cnpj',
        'email',
        'telefone',
    ];

    /**
     * RELACIONAMENTO 1:1 (HasOne).
     * Um cliente possui UM perfil financeiro (limite de crédito).
     * A chave estrangeira é inferida: cliente_id.
     */
    public function perfilFinanceiro(): HasOne
    {
        return $this->hasOne(PerfilFinanceiro::class);
    }

    /**
     * RELACIONAMENTO 1:N (HasMany).
     * Um cliente pode possuir VÁRIOS pedidos.
     * Chave estrangeira inferida: cliente_id.
     */
    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class);
    }
}
