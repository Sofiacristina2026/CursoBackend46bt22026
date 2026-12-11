<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdministracaoTest extends TestCase
{
    use RefreshDatabase;

    public function test_apenas_administrador_pode_ver_acessos_e_gerir_usuarios(): void
    {
        $equipe = User::factory()->create(['role' => 'staff']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($equipe)->get('/admin/acessos')->assertForbidden();
        $this->actingAs($equipe)->get('/admin/usuarios')->assertForbidden();
        $this->actingAs($admin)->get('/admin/acessos')->assertOk();
        $this->actingAs($admin)->get('/admin/usuarios')->assertOk();
    }

    public function test_acesso_publico_e_registrado(): void
    {
        $this->get('/cadastro')->assertOk();
        $this->assertDatabaseHas('access_logs', ['path' => 'cadastro', 'user_id' => null]);
    }

    public function test_cliente_cria_conta_e_ve_o_site_sem_acessar_o_painel(): void
    {
        $this->get('/cadastro')->assertOk()->assertSee('name="cpf"', false);
        $this->post('/cadastro', [
            'nome' => 'Maria Oliveira',
            'email' => 'maria@example.com',
            'telefone' => '(11) 98765-4321',
            'cpf' => '12345678909',
            'tipo_ensaio_preferido' => 'gestante',
            'password' => 'senha-segura-123',
            'password_confirmation' => 'senha-segura-123',
        ])->assertRedirect('/');

        $this->assertAuthenticated();
        $this->get('/')->assertOk();
        $this->get('/catalogo')->assertOk();
        $this->get('/painel')->assertForbidden();
        $this->assertDatabaseHas('clientes', ['email' => 'maria@example.com', 'cpf' => '123.456.789-09']);
    }
}
