<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Equipamento;
use App\Models\OrdemServico;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Suíte integrada que valida o que foi implementado das Semanas 17, 18 e 19
 * no projeto sistema-manutencao-senai.
 */
class ManutencaoIntegracaoTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Semana 17: Valida relacionamentos 1:1, 1:N, N:N com pivô, Local Scopes e zero N+1.
     */
    public function test_eloquent_relacionamentos_scopes_e_eager_loading(): void
    {
        $this->seed();

        $cnc = Equipamento::with('fichaTecnica')->where('tag', 'CNC-01')->firstOrFail();
        $this->assertSame('GL 280', $cnc->fichaTecnica?->modelo);

        $os = OrdemServico::with(['equipamento.fichaTecnica', 'pecas'])->firstOrFail();
        $this->assertGreaterThan(0, $os->pecas->count());
        $this->assertSame(2, (int) $os->pecas->first()->pivot->quantidade);

        // Valida Local Scopes abertas() e criticas()
        $this->assertSame(1, OrdemServico::abertas()->count());
        $this->assertSame(1, OrdemServico::criticas()->count());

        // Comprova que listar ordens com Eager Loading não dispara N+1
        $queries = 0;
        DB::listen(function () use (&$queries): void {
            $queries++;
        });
        OrdemServico::with(['equipamento.fichaTecnica', 'pecas'])->get();
        $this->assertLessThanOrEqual(4, $queries);

        // Valida renderização das telas web sem erro
        $this->get(route('dashboard'))->assertOk();
        $this->get(route('equipamentos.index'))->assertOk()->assertSee('GL 280');
        $this->get(route('ordens.index'))->assertOk()->assertSee('2 itens');
        $this->get(route('ordens.show', $os))->assertOk()->assertSee('Rolamento Axial SKF 6205');
    }

    /**
     * Semana 17: Garante integridade referencial restrictOnDelete ao excluir equipamento com O.S.
     */
    public function test_restrict_on_delete_impede_exclusao_de_equipamento_com_ordem(): void
    {
        $this->seed();
        $cnc = Equipamento::where('tag', 'CNC-01')->firstOrFail();

        $this->expectException(QueryException::class);
        $cnc->delete();
    }

    /**
     * Semana 18: Valida Form Requests, higienização, TagPatrimonioRule, upload e Rule::unique->ignore.
     */
    public function test_form_requests_regra_customizada_e_upload_seguro(): void
    {
        Storage::fake('public');

        // TAG fora do padrão deve falhar na TagPatrimonioRule
        $this->post(route('equipamentos.store'), [
            'tag' => 'INVALIDA',
            'nome' => 'Injetora Plástica',
            'setor' => 'Injeção',
            'criticidade' => 'MEDIA',
            'status' => 'OPERANDO',
        ])->assertSessionHasErrors('tag');

        // Upload de arquivo não-imagem deve falhar
        $this->post(route('equipamentos.store'), [
            'tag' => 'inj-09',
            'nome' => 'Injetora Plástica',
            'setor' => 'Injeção',
            'criticidade' => 'MEDIA',
            'status' => 'OPERANDO',
            'imagem' => UploadedFile::fake()->create('malicioso.txt', 10),
        ])->assertSessionHasErrors('imagem');

        // TAG com espaços e minúsculas é higienizada via prepareForValidation e salva com foto válida
        $foto = UploadedFile::fake()->image('maquina.jpg');
        $this->post(route('equipamentos.store'), [
            'tag' => ' inj-09 ',
            'nome' => 'Injetora Plástica',
            'setor' => 'Injeção',
            'criticidade' => 'MEDIA',
            'status' => 'OPERANDO',
            'imagem' => $foto,
        ])->assertRedirect(route('equipamentos.index'));

        $eq = Equipamento::where('tag', 'INJ-09')->firstOrFail();
        $this->assertNotNull($eq->imagem);
        Storage::disk('public')->assertExists($eq->imagem);

        // Edição mantendo a própria TAG deve passar via Rule::unique()->ignore()
        $this->put(route('equipamentos.update', $eq), [
            'tag' => 'INJ-09',
            'nome' => 'Injetora Plástica Atualizada',
            'setor' => 'Injeção',
            'criticidade' => 'ALTA',
            'status' => 'OPERANDO',
        ])->assertRedirect(route('equipamentos.index'));

        $this->assertDatabaseHas('equipamentos', ['id' => $eq->id, 'nome' => 'Injetora Plástica Atualizada']);
    }

    /**
     * Semana 19: Valida API RESTful (/api/ordens) com status 201, 422, 200, 404 e 204.
     */
    public function test_api_restful_de_ordens_servico(): void
    {
        $this->seed();
        $cnc = Equipamento::where('tag', 'CNC-01')->firstOrFail();

        // POST inválido retorna 422 JSON com mensagens em pt-BR
        $this->postJson('/api/ordens', [
            'titulo' => 'Ab',
            'equipamento_id' => 9999,
        ])->assertStatus(422)->assertJsonValidationErrors(['titulo', 'equipamento_id']);

        // POST válido retorna 201 Created com Resource estruturado
        $criado = $this->postJson('/api/ordens', [
            'titulo' => 'Calibração de sensores do eixo Z',
            'equipamento_id' => $cnc->id,
            'tipo' => 'PREDITIVA',
            'prioridade' => 'ALTA',
            'tecnico' => 'Lucas Almeida',
            'prazo_limite' => '2026-12-20',
        ]);

        $criado->assertStatus(201)->assertJsonPath('data.equipamento.tag', 'CNC-01');
        $codigo = $criado->json('data.codigo');

        // GET listagem paginada (200 OK)
        $this->getJson('/api/ordens')->assertOk()->assertJsonStructure(['data', 'links', 'meta']);

        // PUT atualização parcial (200 OK)
        $this->putJson("/api/ordens/{$codigo}", ['status' => 'CONCLUIDA'])
            ->assertOk()
            ->assertJsonPath('data.status', 'CONCLUIDA');

        // GET inexistente retorna 404 em JSON
        $this->getJson('/api/ordens/OS-INEXISTENTE')->assertStatus(404);

        // DELETE retorna 204 No Content
        $this->deleteJson("/api/ordens/{$codigo}")->assertNoContent();
    }
}
