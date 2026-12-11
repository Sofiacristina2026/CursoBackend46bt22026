<?php

namespace Tests\Feature;

use App\Models\Agendamento;
use App\Models\Produto;
use App\Models\Recurso;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarrinhoTest extends TestCase
{
    use RefreshDatabase;

    private User $cliente;
    private Produto $ensaio;
    private Produto $album;
    private Recurso $cenario;

    protected function setUp(): void
    {
        parent::setUp();
        $this->cliente = User::factory()->create(['role' => 'cliente']);
        $this->cliente->cliente()->create([
            'nome' => 'Cliente Teste',
            'email' => 'cliente@example.com',
            'telefone' => '(11) 98765-4321',
            'tipo_ensaio_preferido' => 'corporativo',
        ]);
        $this->ensaio = Produto::factory()->servico()->create([
            'nome' => 'Ensaio Corporativo', 'categoria' => 'ensaio', 'preco' => 450,
            'duracao_minutos' => 60, 'status' => 'ativo',
        ]);
        $this->album = Produto::factory()->produto()->create([
            'nome' => 'Álbum', 'categoria' => 'album', 'preco' => 180,
            'estoque' => 5, 'status' => 'ativo',
        ]);
        $this->cenario = Recurso::factory()->create(['tipo' => 'cenario', 'disponivel' => true]);
    }

    public function test_cliente_autenticado_ve_catalogo_e_carrinho_sem_novo_cadastro(): void
    {
        $this->actingAs($this->cliente)->get('/catalogo')->assertOk()->assertSee('Adicionar');
        $this->get('/cadastro')->assertRedirect('/');
        $this->post('/carrinho', ['produto_id' => $this->ensaio->id, 'quantidade' => 1])->assertRedirect('/carrinho');
        $this->post('/carrinho', ['produto_id' => $this->album->id, 'quantidade' => 2])->assertRedirect('/carrinho');
        $this->get('/carrinho')->assertOk()->assertSee('810,00');
    }

    public function test_finalizacao_calcula_total_e_reserva_cenario_sem_conflito(): void
    {
        $this->actingAs($this->cliente)->withSession(['carrinho' => [$this->ensaio->id => 1, $this->album->id => 2]]);
        $dados = ['recurso_id' => $this->cenario->id, 'data' => now()->addDays(8)->toDateString(), 'horario_inicio' => '09:00'];

        $this->post('/carrinho/finalizar', $dados)->assertRedirect('/minhas-sessoes');
        $this->assertDatabaseHas('agendamentos', ['cliente_id' => $this->cliente->cliente->id, 'valor_total' => 810, 'status' => 'pendente']);
        $this->get('/minhas-sessoes')->assertOk()->assertSee('Ensaio Corporativo');

        $this->withSession(['carrinho' => [$this->ensaio->id => 1]])
            ->from('/carrinho')->post('/carrinho/finalizar', $dados)
            ->assertSessionHasErrors('horario_inicio');
        $this->assertSame(1, Agendamento::count());
    }

    public function test_catalogo_permite_avancar_para_a_proxima_pagina_com_setas_compactas(): void
    {
        Produto::factory()->count(11)->create(['status' => 'ativo']);

        $primeira = $this->actingAs($this->cliente)->get('/catalogo?ordem=preco_asc');
        $primeira->assertOk()->assertSee('Próxima')->assertSee('page=2', false);
        $this->assertSame(12, substr_count($primeira->getContent(), 'class="product-card"'));

        $segunda = $this->get('/catalogo?ordem=preco_asc&page=2');
        $segunda->assertOk()->assertSee('Anterior')->assertSee('Página 2 de 2');
        $this->assertSame(1, substr_count($segunda->getContent(), 'class="product-card"'));
        $this->assertStringNotContainsString('<svg', $segunda->getContent());
    }

    public function test_catalogo_busca_ensaios_por_nome_sem_perder_filtros(): void
    {
        $this->actingAs($this->cliente)
            ->get('/catalogo?busca=CORPORATIVO&categoria=ensaio')
            ->assertOk()
            ->assertSee('Ensaio Corporativo')
            ->assertDontSee('<h2>Álbum</h2>', false);
    }
}
