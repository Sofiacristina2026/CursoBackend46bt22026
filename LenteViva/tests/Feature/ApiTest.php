<?php

namespace Tests\Feature;

use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Recurso;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private function token(User $usuario): string
    {
        return $usuario->createToken('teste')->plainTextToken;
    }

    public function test_login_gera_token_sanctum(): void
    {
        User::factory()->create(['email' => 'admin@lenteviva.com', 'password' => 'password']);

        $this->postJson('/api/login', [
            'email' => 'admin@lenteviva.com',
            'password' => 'password',
        ])
            ->assertOk()
            ->assertJsonStructure(['message', 'token_type', 'access_token', 'user']);
    }

    public function test_login_com_credenciais_invalidas_retorna_401(): void
    {
        User::factory()->create(['email' => 'admin@lenteviva.com', 'password' => 'password']);

        $this->postJson('/api/login', [
            'email' => 'admin@lenteviva.com',
            'password' => 'senha-errada',
        ])->assertUnauthorized();
    }

    public function test_rotas_da_api_exigem_token(): void
    {
        $this->getJson('/api/clientes')->assertUnauthorized();
        $this->getJson('/api/produtos')->assertUnauthorized();
        $this->getJson('/api/agendamentos')->assertUnauthorized();
        $this->postJson('/api/login', [])->assertUnprocessable();
    }

    public function test_listar_clientes_com_token(): void
    {
        Cliente::factory()->count(3)->create();
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/clientes')
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_criar_cliente_retorna_201(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/clientes', [
            'nome' => 'Cliente API',
            'email' => 'api@example.com',
            'telefone' => '(11) 99999-0000',
            'tipo_ensaio_preferido' => 'book',
        ])
            ->assertCreated()
            ->assertJsonPath('data.email', 'api@example.com');

        $this->assertDatabaseHas('clientes', ['email' => 'api@example.com']);
    }

    public function test_criar_cliente_invalido_retorna_422_com_mensagens_pt_br(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/clientes', ['nome' => 'X', 'email' => 'invalido'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nome', 'email', 'telefone', 'tipo_ensaio_preferido']);
    }

    public function test_listar_produtos_com_filtros(): void
    {
        Produto::factory()->servico()->count(2)->create(['status' => 'ativo']);
        Produto::factory()->produto()->count(3)->create(['status' => 'ativo']);
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/produtos?tipo=servico')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->getJson('/api/produtos?ordenar=preco_desc')
            ->assertOk();
    }

    public function test_criar_agendamento_calcula_total_e_retorna_201(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $cliente = Cliente::factory()->create();
        $recurso = Recurso::factory()->create();
        $servico = Produto::factory()->servico()->create(['preco' => 400, 'duracao_minutos' => 60, 'status' => 'ativo']);

        $this->postJson('/api/agendamentos', [
            'cliente_id' => $cliente->id,
            'recurso_id' => $recurso->id,
            'data' => now()->addDays(5)->format('Y-m-d'),
            'horario_inicio' => '09:00',
            'status' => 'confirmado',
            'valor_desconto' => 100,
            'itens' => [
                ['produto_id' => $servico->id, 'quantidade' => 1],
            ],
        ])
            ->assertCreated()
            ->assertJsonPath('valor_subtotal', 400)
            ->assertJsonPath('valor_desconto', 100)
            ->assertJsonPath('valor_total', 300)
            ->assertJsonPath('horario_fim', '10:00');
    }

    public function test_agendamento_com_conflito_retorna_422(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $cliente = Cliente::factory()->create();
        $recurso = Recurso::factory()->create();
        $servico = Produto::factory()->servico()->create(['preco' => 400, 'duracao_minutos' => 60, 'status' => 'ativo']);

        $payload = [
            'cliente_id' => $cliente->id,
            'recurso_id' => $recurso->id,
            'data' => now()->addDays(5)->format('Y-m-d'),
            'horario_inicio' => '09:00',
            'status' => 'pendente',
            'itens' => [
                ['produto_id' => $servico->id, 'quantidade' => 1],
            ],
        ];

        $this->postJson('/api/agendamentos', $payload)->assertCreated();

        $this->postJson('/api/agendamentos', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('horario_inicio');
    }

    public function test_agendamento_retroativo_retorna_422(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/agendamentos', [
            'cliente_id' => Cliente::factory()->create()->id,
            'recurso_id' => Recurso::factory()->create()->id,
            'data' => now()->subDay()->format('Y-m-d'),
            'horario_inicio' => '09:00',
            'status' => 'pendente',
            'itens' => [
                ['produto_id' => Produto::factory()->servico()->create(['status' => 'ativo'])->id, 'quantidade' => 1],
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('data');
    }

    public function test_cancelar_agendamento_pela_api(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $agendamento = Agendamento::factory()->create(['status' => 'confirmado']);

        $this->deleteJson("/api/agendamentos/{$agendamento->id}")
            ->assertOk()
            ->assertJsonPath('agendamento.status', 'cancelado');

        $this->assertDatabaseHas('agendamentos', [
            'id' => $agendamento->id,
            'status' => 'cancelado',
        ]);
    }

    public function test_busca_de_cliente_por_nome_na_api(): void
    {
        Cliente::factory()->create(['nome' => 'Zenobia da Conceicao']);
        Cliente::factory()->create(['nome' => 'Outro Cliente Qualquer']);
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/clientes?busca=Zenobia')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nome', 'Zenobia da Conceicao');
    }

    public function test_logout_revoga_o_token_utilizado(): void
    {
        $usuario = User::factory()->create();
        $tokenUtilizado = $usuario->createToken('api-a')->plainTextToken;
        $usuario->createToken('api-b');

        $this->withToken($tokenUtilizado)->postJson('/api/logout')->assertOk();

        // O token usado no logout foi removido; o token "api-b" permanece válido.
        $this->assertDatabaseCount('personal_access_tokens', 1);
        $this->assertSame('api-b', $usuario->fresh()->tokens()->first()->name);
    }
}
