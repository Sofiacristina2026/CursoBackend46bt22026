<?php

namespace Tests\Feature;

use App\Models\Produto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProdutoTest extends TestCase
{
    use RefreshDatabase;

    protected function usuario(): User
    {
        return User::factory()->create();
    }

    public function test_catalogo_exibe_itens_e_filtros(): void
    {
        Produto::factory()->servico()->create(['nome' => 'Ensaio Gestante Premium', 'categoria' => 'ensaio']);
        Produto::factory()->produto()->create(['nome' => 'Album Impresso 40 Fotos', 'categoria' => 'album']);

        $this->actingAs($this->usuario())
            ->get('/produtos?tipo=servico')
            ->assertOk()
            ->assertSee('Ensaio Gestante Premium')
            ->assertDontSee('Album Impresso 40 Fotos');
    }

    public function test_ordenacao_por_preco(): void
    {
        Produto::factory()->create(['nome' => 'Item Barato', 'preco' => 10]);
        Produto::factory()->create(['nome' => 'Item Caro', 'preco' => 900]);

        $pagina = $this->actingAs($this->usuario())
            ->get('/produtos?ordenar=preco_asc')
            ->assertOk();

        $this->assertTrue(
            strpos($pagina->getContent(), 'Item Barato') < strpos($pagina->getContent(), 'Item Caro'),
            'O item mais barato deve aparecer primeiro.'
        );
    }

    public function test_criar_servico_exige_duracao(): void
    {
        $this->actingAs($this->usuario())
            ->from('/produtos/create')
            ->post('/produtos', [
                'nome' => 'Novo Servico',
                'descricao' => 'Descricao do novo servico contratado.',
                'tipo' => 'servico',
                'categoria' => 'ensaio',
                'preco' => 250,
                'status' => 'ativo',
            ])
            ->assertSessionHasErrors('duracao_minutos');
    }

    public function test_criar_produto_exige_estoque(): void
    {
        $this->actingAs($this->usuario())
            ->from('/produtos/create')
            ->post('/produtos', [
                'nome' => 'Novo Produto',
                'descricao' => 'Descricao do novo produto fisico.',
                'tipo' => 'produto',
                'categoria' => 'album',
                'preco' => 99.9,
                'status' => 'ativo',
            ])
            ->assertSessionHasErrors('estoque');
    }

    public function test_preco_deve_ser_positivo(): void
    {
        $this->actingAs($this->usuario())
            ->post('/produtos', [
                'nome' => 'Produto Gratis',
                'descricao' => 'Produto com preco invalido para teste.',
                'tipo' => 'produto',
                'categoria' => 'foto_impressa',
                'preco' => 0,
                'status' => 'ativo',
                'estoque' => 10,
            ])
            ->assertSessionHasErrors('preco');
    }

    public function test_criar_e_editar_produto_completo(): void
    {
        $this->actingAs($this->usuario())->post('/produtos', [
            'nome' => 'Pendrive Personalizado',
            'descricao' => 'Pendrive 32GB com gravação a laser.',
            'tipo' => 'produto',
            'categoria' => 'acessorio',
            'preco' => 70,
            'status' => 'ativo',
            'estoque' => 40,
        ])->assertRedirect();

        $produto = Produto::where('nome', 'Pendrive Personalizado')->firstOrFail();

        $this->actingAs($this->usuario())->put("/produtos/{$produto->id}", [
            'nome' => 'Pendrive Personalizado 64GB',
            'descricao' => 'Pendrive 64GB com gravação a laser.',
            'tipo' => 'produto',
            'categoria' => 'acessorio',
            'preco' => 95,
            'status' => 'inativo',
            'estoque' => 25,
        ])->assertRedirect();

        $this->assertDatabaseHas('produtos', [
            'id' => $produto->id,
            'nome' => 'Pendrive Personalizado 64GB',
            'preco' => 95,
            'status' => 'inativo',
        ]);
    }
}
