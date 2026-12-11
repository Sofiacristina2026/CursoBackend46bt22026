<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClienteTest extends TestCase
{
    use RefreshDatabase;

    protected function usuario(): User
    {
        return User::factory()->create();
    }

    public function test_listagem_paginada_com_busca_por_nome(): void
    {
        Cliente::factory()->create(['nome' => 'Maria da Silva Santos']);
        Cliente::factory()->create(['nome' => 'João Oliveira']);

        $this->actingAs($this->usuario())
            ->get('/clientes?busca=Maria')
            ->assertOk()
            ->assertSee('Maria da Silva Santos')
            ->assertDontSee('João Oliveira');
    }

    public function test_criar_cliente_com_dados_validos(): void
    {
        $dados = [
            'nome' => 'Ana Beatriz Costa',
            'email' => 'ana.costa@example.com',
            'telefone' => '11987654321',
            'tipo_ensaio_preferido' => 'gestante',
            'data_nascimento' => '1995-06-15',
            'observacoes' => 'Prefere ensaio ao ar livre.',
        ];

        $this->actingAs($this->usuario())
            ->post('/clientes', $dados)
            ->assertRedirect();

        $this->assertDatabaseHas('clientes', [
            'nome' => 'Ana Beatriz Costa',
            'email' => 'ana.costa@example.com',
            // Máscara aplicada pela validação (prepareForValidation).
            'telefone' => '(11) 98765-4321',
            'tipo_ensaio_preferido' => 'gestante',
        ]);
    }

    public function test_criar_cliente_com_dados_invalidos_retorna_erros_em_pt_br(): void
    {
        $this->actingAs($this->usuario())
            ->from('/clientes/create')
            ->post('/clientes', [
                'nome' => 'AB',
                'email' => 'nao-e-um-email',
                'telefone' => '123',
                'tipo_ensaio_preferido' => 'inexistente',
            ])
            ->assertRedirect('/clientes/create')
            ->assertSessionHasErrors(['nome', 'email', 'telefone', 'tipo_ensaio_preferido']);

        $this->assertDatabaseCount('clientes', 0);
    }

    public function test_email_duplicado_e_bloqueado(): void
    {
        Cliente::factory()->create(['email' => 'duplicado@example.com']);

        $this->actingAs($this->usuario())
            ->post('/clientes', [
                'nome' => 'Outro Cliente',
                'email' => 'duplicado@example.com',
                'telefone' => '(11) 91234-5678',
                'tipo_ensaio_preferido' => 'book',
            ])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('clientes', 1);
    }

    public function test_atualizar_cliente(): void
    {
        $cliente = Cliente::factory()->create();

        $this->actingAs($this->usuario())
            ->put("/clientes/{$cliente->id}", [
                'nome' => 'Nome Atualizado',
                'email' => $cliente->email,
                'telefone' => $cliente->telefone,
                'tipo_ensaio_preferido' => 'corporativo',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('clientes', [
            'id' => $cliente->id,
            'nome' => 'Nome Atualizado',
            'tipo_ensaio_preferido' => 'corporativo',
        ]);
    }

    public function test_excluir_cliente_sem_agendamentos(): void
    {
        $cliente = Cliente::factory()->create();

        $this->actingAs($this->usuario())
            ->delete("/clientes/{$cliente->id}")
            ->assertRedirect(route('clientes.index'));

        $this->assertDatabaseMissing('clientes', ['id' => $cliente->id]);
    }

    public function test_nao_e_possivel_excluir_cliente_com_agendamentos(): void
    {
        $cliente = Cliente::factory()->create();
        $cliente->agendamentos()->create([
            'recurso_id' => \App\Models\Recurso::factory()->create()->id,
            'data' => now()->addDays(5)->toDateString(),
            'horario_inicio' => '09:00',
            'horario_fim' => '10:00',
            'status' => 'pendente',
            'valor_desconto' => 0,
            'valor_total' => 0,
        ]);

        $this->actingAs($this->usuario())
            ->delete("/clientes/{$cliente->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('clientes', ['id' => $cliente->id]);
    }
}
