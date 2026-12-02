<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Equipamento;
use App\Models\FichaTecnica;
use App\Models\OrdemServico;
use App\Models\Peca;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Seeder principal responsável por povoar equipamentos, fichas técnicas (1:1),
 * peças de reposição e ordens de serviço com itens na tabela pivô (N:N).
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Executa o povoamento inicial de forma idempotente no banco de dados.
     */
    public function run(): void
    {
        // 1. Cria equipamentos fabris de referência
        $cnc = Equipamento::firstOrCreate(
            ['tag' => 'CNC-01'],
            ['nome' => 'Torno CNC 5 Eixos Romi', 'setor' => 'Usinagem', 'criticidade' => 'CRITICA', 'status' => 'OPERANDO']
        );
        $prensa = Equipamento::firstOrCreate(
            ['tag' => 'PRN-04'],
            ['nome' => 'Prensa Hidráulica 120T', 'setor' => 'Estamparia', 'criticidade' => 'ALTA', 'status' => 'MANUTENCAO']
        );

        // 2. Cria as fichas técnicas associadas (Relacionamento 1:1)
        FichaTecnica::firstOrCreate(
            ['equipamento_id' => $cnc->id],
            ['fabricante' => 'Romi', 'modelo' => 'GL 280', 'potencia_kw' => 22.50, 'tensao_v' => 380, 'ano_fabricacao' => 2022]
        );
        FichaTecnica::firstOrCreate(
            ['equipamento_id' => $prensa->id],
            ['fabricante' => 'Schuler', 'modelo' => 'HP-120', 'potencia_kw' => 35.00, 'tensao_v' => 380, 'ano_fabricacao' => 2020]
        );

        // 3. Cria peças de reposição do almoxarifado industrial
        $rolamento = Peca::firstOrCreate(
            ['codigo' => 'PEC-101'],
            ['nome' => 'Rolamento Axial SKF 6205', 'unidade' => 'UN', 'custo_unitario' => 145.00, 'estoque' => 24]
        );
        $retentor = Peca::firstOrCreate(
            ['codigo' => 'PEC-204'],
            ['nome' => 'Kit Vedação Hidráulica Viton', 'unidade' => 'KIT', 'custo_unitario' => 320.00, 'estoque' => 12]
        );
        $sensor = Peca::firstOrCreate(
            ['codigo' => 'PEC-309'],
            ['nome' => 'Sensor Indutivo PNP M12', 'unidade' => 'UN', 'custo_unitario' => 210.00, 'estoque' => 15]
        );

        // 4. Cria ordens de serviço (1:N) e vincula peças na tabela pivô (N:N)
        $os1 = OrdemServico::firstOrCreate(
            ['codigo' => 'OS-2026-001'],
            [
                'titulo' => 'Superaquecimento do mancal frontal do eixo árvore',
                'equipamento_id' => $cnc->id,
                'tipo' => 'CORRETIVA',
                'prioridade' => 'CRITICA',
                'status' => 'ABERTA',
                'tecnico' => 'Carlos Eduardo',
                'data_abertura' => '2026-11-20',
                'prazo_limite' => '2026-11-28',
            ]
        );

        if ($os1->pecas()->count() === 0) {
            $os1->pecas()->attach([
                $rolamento->id => ['quantidade' => 2, 'custo_unitario' => 145.00],
                $sensor->id => ['quantidade' => 1, 'custo_unitario' => 210.00],
            ]);
        }

        $os2 = OrdemServico::firstOrCreate(
            ['codigo' => 'OS-2026-002'],
            [
                'titulo' => 'Troca preventiva de vedações do cilindro principal',
                'equipamento_id' => $prensa->id,
                'tipo' => 'PREVENTIVA',
                'prioridade' => 'ALTA',
                'status' => 'EM_ANDAMENTO',
                'tecnico' => 'Mariana Costa',
                'data_abertura' => '2026-11-22',
                'prazo_limite' => '2026-12-05',
            ]
        );

        if ($os2->pecas()->count() === 0) {
            $os2->pecas()->attach([
                $retentor->id => ['quantidade' => 1, 'custo_unitario' => 320.00],
            ]);
        }
    }
}
