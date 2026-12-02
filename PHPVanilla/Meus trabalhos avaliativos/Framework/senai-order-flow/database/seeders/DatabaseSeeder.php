<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\PerfilFinanceiro;
use App\Models\Pedido;
use App\Models\Produto;
use Illuminate\Database\Seeder;

/**
 * SEMANA 17 — Carga completa orquestrada do SENAI Order Flow.
 *
 * O Seeder monta um cenário de negócio coerente para testarmos TODOS os
 * relacionamentos no laboratório:
 *   - Categorias e Produtos            (1:N)
 *   - Clientes + Perfis Financeiros    (1:1)
 *   - Pedidos com itens no pivô        (N:N com preço congelado)
 *
 * Execute com: php artisan migrate:fresh --seed
 */
final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------------------------------------------------------------
        // 1) CATEGORIAS e PRODUTOS (relação 1:N: categoria tem muitos produtos)
        // ---------------------------------------------------------------
        $catUsinagem = Categoria::create([
            'nome' => 'Usinagem de Precisão',
            'slug' => 'usinagem-precisao',
        ]);

        $catRobo = Categoria::create([
            'nome' => 'Automação Robótica',
            'slug' => 'automacao-robotica',
        ]);

        // Produtos herdam categoria_id das categorias criadas acima
        $fresa = Produto::create([
            'categoria_id' => $catUsinagem->id,
            'sku'          => 'IND-501',
            'nome'         => 'Fresa Metal Duro 12mm',
            'preco'        => 180.00,
            'estoque'      => 50,
        ]);

        $broca = Produto::create([
            'categoria_id' => $catUsinagem->id,
            'sku'          => 'IND-502',
            'nome'         => 'Broca Canhoneira HSS',
            'preco'        => 240.00,
            'estoque'      => 30,
        ]);

        $sensor = Produto::create([
            'categoria_id' => $catRobo->id,
            'sku'          => 'IND-801',
            'nome'         => 'Sensor Indutivo PNP M12',
            'preco'        => 320.00,
            'estoque'      => 80,
        ]);

        // ---------------------------------------------------------------
        // 2) CLIENTES com PERFIL FINANCEIRO (relação 1:1 via hasOne/belongsTo)
        // ---------------------------------------------------------------
        $clienteAuto = Cliente::create([
            'razao_social' => 'AutoTech Montadora S/A',
            'cnpj'         => '12.345.678/0001-90',
            'email'        => 'suprimentos@autotech.com',
            'telefone'     => '(11) 4002-8922',
        ]);

        // Perfil financeiro vinculado ao cliente A (limite alto = VIP)
        PerfilFinanceiro::create([
            'cliente_id'       => $clienteAuto->id,
            'limite_credito'   => 250000.00,
            'dias_faturamento' => 45,
            'status_credito'   => 'VIP',
        ]);

        $clienteMetal = Cliente::create([
            'razao_social' => 'Metalúrgica Precision Tech',
            'cnpj'         => '98.765.432/0001-10',
            'email'        => 'compras@precisiontech.com',
            'telefone'     => '(19) 3881-4500',
        ]);

        // Perfil financeiro do cliente B (condição padrão)
        PerfilFinanceiro::create([
            'cliente_id'       => $clienteMetal->id,
            'limite_credito'   => 80000.00,
            'dias_faturamento' => 30,
            'status_credito'   => 'APROVADO',
        ]);

        // ---------------------------------------------------------------
        // 3) PEDIDOS com ITENS na TABELA PIVÔ (relação N:N via attach)
        // ---------------------------------------------------------------
        // ->attach([produto_id => ['campo_do_pivo' => valor, ...]])
        // Grava linhas em "itens_pedido" com a quantidade e o preço CONGELADO.

        $pedido1 = Pedido::create([
            'cliente_id'   => $clienteAuto->id,
            'numero_pedido' => 'PED-2026-001',
            'status'       => 'APROVADO',
            'data_pedido'  => '2026-11-10',
            'valor_total'  => 6400.00,
        ]);

        // Fresa: 20 x 180,00 = 3.600,00 | Sensor: 10 x 280,00 = 2.800,00 (total 6.400)
        $pedido1->produtos()->attach([
            $fresa->id  => ['quantidade' => 20, 'preco_unitario' => 180.00],
            $sensor->id => ['quantidade' => 10, 'preco_unitario' => 280.00],
        ]);

        $pedido2 = Pedido::create([
            'cliente_id'   => $clienteMetal->id,
            'numero_pedido' => 'PED-2026-002',
            'status'       => 'PENDENTE',
            'data_pedido'  => '2026-11-12',
            'valor_total'  => 3600.00,
        ]);

        // Broca: 15 x 240,00 = 3.600,00
        $pedido2->produtos()->attach([
            $broca->id => ['quantidade' => 15, 'preco_unitario' => 240.00],
        ]);

        // ---------------------------------------------------------------
        // 4) ENTREGAS (Semana 19 — dados para testar a API RESTful)
        // ---------------------------------------------------------------
        // Usa create() direto porque o modelo Entrega foi criado junto com a API.
        \App\Models\Entrega::create([
            'pedido_id'         => $pedido1->id,
            'codigo_rastreio'   => 'ENT-2026-0001',
            'motorista'         => 'Carlos Eduardo Silva',
            'status'            => 'EM_ROTA',
            'previsao_entrega'  => '2026-11-30',
            'entregue_em'       => null, // ainda em rota
            'observacoes'       => 'Entregar na portaria 2',
        ]);

        \App\Models\Entrega::create([
            'pedido_id'         => $pedido2->id,
            'codigo_rastreio'   => 'ENT-2026-0002',
            'motorista'         => 'Ana Paula Ferreira',
            'status'            => 'AGUARDANDO',
            'previsao_entrega'  => '2026-12-05',
            'entregue_em'       => null,
            'observacoes'       => null,
        ]);
    }
}
