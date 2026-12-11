<?php

namespace Tests\Feature;

use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Recurso;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgendamentoTest extends TestCase
{
    use RefreshDatabase;

    private User $usuario;
    private Cliente $cliente;
    private Recurso $recurso;
    private Produto $servico;
    private Produto $album;

    protected function setUp(): void
    {
        parent::setUp();

        $this->usuario = User::factory()->create();
        $this->cliente = Cliente::factory()->create();
        $this->recurso = Recurso::factory()->create(['nome' => 'Cenário Principal', 'tipo' => 'cenario']);
        $this->servico = Produto::factory()->servico()->create([
            'nome' => 'Ensaio Corporativo Executivo',
            'preco' => 450,
            'duracao_minutos' => 60,
            'status' => 'ativo',
        ]);
        $this->album = Produto::factory()->produto()->create([
            'nome' => 'Álbum Impresso 20 Fotos',
            'preco' => 180,
            'estoque' => 25,
            'status' => 'ativo',
        ]);
    }

    private function payload(array $sobrescrever = []): array
    {
        return array_merge([
            'cliente_id' => $this->cliente->id,
            'recurso_id' => $this->recurso->id,
            'data' => now()->addDays(10)->format('Y-m-d'),
            'horario_inicio' => '09:00',
            'status' => 'pendente',
            'valor_desconto' => 50,
            'itens' => [
                $this->servico->id => ['produto_id' => $this->servico->id, 'quantidade' => 1],
                $this->album->id => ['produto_id' => $this->album->id, 'quantidade' => 2],
            ],
        ], $sobrescrever);
    }

    public function test_criar_agendamento_calcula_valor_total(): void
    {
        $this->actingAs($this->usuario)
            ->post('/agendamentos', $this->payload())
            ->assertRedirect();

        $agendamento = Agendamento::firstOrFail();

        // 450 (1x serviço) + 360 (2x álbum de 180) - 50 de desconto = 760
        $this->assertEquals(760.0, (float) $agendamento->valor_total);
        $this->assertEquals('10:00', $agendamento->horario_fim);
        $this->assertDatabaseHas('agendamento_produto', [
            'agendamento_id' => $agendamento->id,
            'produto_id' => $this->servico->id,
            'quantidade' => 1,
            'preco_unitario' => 450,
        ]);
    }

    public function test_bloqueia_agendamento_em_data_retroativa(): void
    {
        $this->actingAs($this->usuario)
            ->from('/agendamentos/create')
            ->post('/agendamentos', $this->payload(['data' => now()->subDays(3)->format('Y-m-d')]))
            ->assertSessionHasErrors('data');

        $this->assertDatabaseCount('agendamentos', 0);
    }

    public function test_bloqueia_conflito_de_horario_no_mesmo_recurso(): void
    {
        Agendamento::factory()->create([
            'cliente_id' => Cliente::factory()->create()->id,
            'recurso_id' => $this->recurso->id,
            'data' => now()->addDays(10)->format('Y-m-d'),
            'horario_inicio' => '09:00',
            'horario_fim' => '10:30',
            'status' => 'confirmado',
        ]);

        $this->actingAs($this->usuario)
            ->post('/agendamentos', $this->payload(['horario_inicio' => '10:00']))
            ->assertSessionHasErrors('horario_inicio');

        $this->assertEquals(1, Agendamento::count());
    }

    public function test_permite_agendamento_no_mesmo_recurso_em_horario_diferente(): void
    {
        Agendamento::factory()->create([
            'cliente_id' => Cliente::factory()->create()->id,
            'recurso_id' => $this->recurso->id,
            'data' => now()->addDays(10)->format('Y-m-d'),
            'horario_inicio' => '09:00',
            'horario_fim' => '10:00',
            'status' => 'confirmado',
        ]);

        $this->actingAs($this->usuario)
            ->post('/agendamentos', $this->payload(['horario_inicio' => '13:00']))
            ->assertRedirect();

        $this->assertEquals(2, Agendamento::count());
    }

    public function test_cancelar_agendamento_mantem_o_registro(): void
    {
        $agendamento = Agendamento::factory()->create(['status' => 'confirmado']);

        $this->actingAs($this->usuario)
            ->delete("/agendamentos/{$agendamento->id}")
            ->assertRedirect(route('agendamentos.index'));

        $this->assertDatabaseHas('agendamentos', [
            'id' => $agendamento->id,
            'status' => 'cancelado',
        ]);
    }

    public function test_alterar_status_do_agendamento(): void
    {
        $agendamento = Agendamento::factory()->create(['status' => 'pendente']);

        $this->actingAs($this->usuario)
            ->patch("/agendamentos/{$agendamento->id}/status", ['status' => 'concluido'])
            ->assertRedirect();

        $this->assertDatabaseHas('agendamentos', [
            'id' => $agendamento->id,
            'status' => 'concluido',
        ]);
    }

    public function test_listagem_usa_eager_loading_sem_erro(): void
    {
        $agendamento = Agendamento::factory()->create();
        $agendamento->produtos()->attach($this->servico->id, [
            'quantidade' => 1,
            'preco_unitario' => $this->servico->preco,
        ]);

        $this->actingAs($this->usuario)
            ->get('/agendamentos')
            ->assertOk()
            ->assertSee($agendamento->cliente->nome);
    }
}
