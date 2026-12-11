<?php

namespace Database\Seeders;

use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Recurso;
use App\Models\User;
use App\Services\AgendamentoService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /** Horários de início disponíveis no estúdio (espaçados de 90 em 90 minutos). */
    private const SLOTS = ['09:00', '10:30', '13:00', '14:30', '16:00', '17:30'];

    public function run(): void
    {
        // ---------- Usuário administrador (autenticação web e API) ----------
        if (config('app.admin_email') && config('app.admin_password')) {
            User::factory()->create([
                'name' => 'Administrador do Estúdio',
                'email' => config('app.admin_email'),
                'password' => Hash::make(config('app.admin_password')),
                'role' => 'admin',
            ]);
        }

        // ---------- Pilar 1: Clientes / Modelos ----------
        Cliente::factory()->count(2)->create();

        // ---------- Recursos do estúdio (cenários, salas e fotógrafos) ----------
        $recursos = collect([
            ['nome' => 'Cenário Principal (ciclorama)', 'tipo' => 'cenario'],
            ['nome' => 'Cenário Externo (jardim)', 'tipo' => 'cenario'],
            ['nome' => 'Cenário Infantil', 'tipo' => 'cenario'],
            ['nome' => 'Sala de Maquiagem', 'tipo' => 'sala'],
            ['nome' => 'Fotógrafa 01 - Sofia', 'tipo' => 'fotografo'],
            ['nome' => 'Fotógrafa 02 - Yasmin', 'tipo' => 'fotografo'],
        ])->map(fn (array $recurso) => Recurso::create($recurso));

        // ---------- Pilar 2: Catálogo de Produtos e Serviços ----------
        foreach ($this->catalogoInicial() as $item) {
            Produto::create($item);
        }

        Produto::factory()->count(8)->create();

        $servicosDisponiveis = Produto::query()
            ->ativos()
            ->where('tipo', 'servico')
            ->where('duracao_minutos', '<=', 90)
            ->get();

        $produtosFisicos = Produto::query()->ativos()->where('tipo', 'produto')->get();

        // ---------- Pilar 3: Agendamentos ----------
        $service = app(AgendamentoService::class);

        $this->agendar($service, $servicosDisponiveis, $produtosFisicos, -14, -1, 10, 'concluido');
        $this->agendar($service, $servicosDisponiveis, $produtosFisicos, 1, 30, 30, null);
    }

    /**
     * Cria agendamentos distribuídos por recurso e horário sem conflito.
     * $statusFixo = 'concluido' para o passado; null gera pendente/confirmado no futuro.
     */
    private function agendar(
        AgendamentoService $service,
        $servicos,
        $produtos,
        int $diaInicio,
        int $diaFim,
        int $meta,
        ?string $statusFixo
    ): void {
        $clientes = Cliente::query()->inRandomOrder()->get();
        $recursos = Recurso::all();
        $criados = 0;

        for ($dia = $diaInicio; $dia <= $diaFim && $criados < $meta; $dia++) {
            $data = Carbon::today()->addDays($dia)->toDateString();
            $passado = $dia < 0;

            foreach ($recursos as $indiceRecurso => $recurso) {
                foreach (self::SLOTS as $indiceSlot => $slot) {
                    // Distribuição determinística: 1 a cada 3 combinações possíveis.
                    if ((abs($dia) + $indiceRecurso * 2 + $indiceSlot) % 3 !== 0) {
                        continue;
                    }

                    // Pacote: no máximo 1 serviço (até 90 min) + produtos físicos.
                    $itens = [];

                    if ($servicos->isNotEmpty() && ($indiceSlot + $indiceRecurso) % 2 === 0) {
                        $servico = $servicos->random();
                        $itens[] = ['produto_id' => $servico->id, 'quantidade' => 1];
                    }

                    foreach ($produtos->isNotEmpty() ? $produtos->random(min(2, $produtos->count())) : [] as $produto) {
                        $itens[] = ['produto_id' => $produto->id, 'quantidade' => fake()->numberBetween(1, 2)];
                    }

                    $itens = collect($itens)->unique('produto_id')->values()->all();

                    $desconto = fake()->boolean(25) ? fake()->randomElement([50, 100]) : 0;
                    $status = $statusFixo
                        ?? ($passado ? 'concluido' : fake()->randomElement(['pendente', 'confirmado', 'confirmado', 'confirmado']));

                    $agendamento = Agendamento::create([
                        'cliente_id' => $clientes->random()->id,
                        'recurso_id' => $recurso->id,
                        'data' => $data,
                        'horario_inicio' => $slot,
                        'horario_fim' => $service->calcularHorarioFim($slot, $itens),
                        'status' => $status,
                        'valor_desconto' => $desconto,
                        'valor_total' => 0,
                        'observacao' => fake()->optional(0.3)->sentence(8),
                    ]);

                    $service->sincronizarItens($agendamento, $itens, (float) $desconto);

                    $criados++;

                    if ($criados >= $meta) {
                        return;
                    }
                }
            }
        }
    }

    /**
     * Itens iniciais realistas do estúdio fotográfico.
     *
     * @return array<int, array<string, mixed>>
     */
    private function catalogoInicial(): array
    {
        return [
            [
                'nome' => 'Ensaio Corporativo Executivo',
                'descricao' => 'Sessão de fotos profissional para LinkedIn, site institucional e currículo (20 fotos tratadas).',
                'tipo' => 'servico',
                'categoria' => 'ensaio',
                'preco' => 450.00,
                'status' => 'ativo',
                'duracao_minutos' => 60,
                'estoque' => null,
            ],
            [
                'nome' => 'Ensaio Gestante Premium',
                'descricao' => 'Ensaio de gestante com 2 trocas de roupa, direção criativa e 30 fotos editadas.',
                'tipo' => 'servico',
                'categoria' => 'ensaio',
                'preco' => 690.00,
                'status' => 'ativo',
                'duracao_minutos' => 90,
                'estoque' => null,
            ],
            [
                'nome' => 'Book de Fotos (Modelagem)',
                'descricao' => 'Book completo com 40 fotos editadas, em cenário interno e externo.',
                'tipo' => 'servico',
                'categoria' => 'ensaio',
                'preco' => 890.00,
                'status' => 'ativo',
                'duracao_minutos' => 90,
                'estoque' => null,
            ],
            [
                'nome' => 'Locação de Cenário Principal',
                'descricao' => 'Locação do cenário com ciclorama e iluminação por 1 hora.',
                'tipo' => 'servico',
                'categoria' => 'ensaio',
                'preco' => 250.00,
                'status' => 'ativo',
                'duracao_minutos' => 60,
                'estoque' => null,
            ],
            [
                'nome' => 'Álbum Impresso 20 Fotos',
                'descricao' => 'Álbum artesanal com 20 fotos impressas em papel fotográfico fosco e capa rígida.',
                'tipo' => 'produto',
                'categoria' => 'album',
                'preco' => 180.00,
                'status' => 'ativo',
                'duracao_minutos' => null,
                'estoque' => 25,
            ],
            [
                'nome' => 'Álbum Impresso 40 Fotos',
                'descricao' => 'Álbum artesanal com 40 fotos impressas, acabamento premium e caixa embalada.',
                'tipo' => 'produto',
                'categoria' => 'album',
                'preco' => 320.00,
                'status' => 'ativo',
                'duracao_minutos' => null,
                'estoque' => 15,
            ],
            [
                'nome' => 'Fotos Extras (pacote c/ 10)',
                'descricao' => 'Dez fotos adicionais tratadas, além das inclusas no pacote contratado.',
                'tipo' => 'produto',
                'categoria' => 'foto_impressa',
                'preco' => 90.00,
                'status' => 'ativo',
                'duracao_minutos' => null,
                'estoque' => 60,
            ],
            [
                'nome' => 'Impressão 20x30',
                'descricao' => 'Impressão avulsa em papel fotográfico 20x30 cm.',
                'tipo' => 'produto',
                'categoria' => 'foto_impressa',
                'preco' => 25.00,
                'status' => 'ativo',
                'duracao_minutos' => null,
                'estoque' => 200,
            ],
            [
                'nome' => 'Maquiagem Profissional',
                'descricao' => 'Serviço de maquiagem profissional no dia do ensaio.',
                'tipo' => 'servico',
                'categoria' => 'acessorio',
                'preco' => 150.00,
                'status' => 'ativo',
                'duracao_minutos' => 45,
                'estoque' => null,
            ],
            [
                'nome' => 'Pendrive Personalizado',
                'descricao' => 'Pendrive 32GB com gravação a laser contendo todas as fotos digitais do ensaio.',
                'tipo' => 'produto',
                'categoria' => 'acessorio',
                'preco' => 70.00,
                'status' => 'ativo',
                'duracao_minutos' => null,
                'estoque' => 40,
            ],
        ];
    }
}

