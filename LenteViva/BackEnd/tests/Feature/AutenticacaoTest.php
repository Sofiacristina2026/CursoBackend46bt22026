<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutenticacaoTest extends TestCase
{
    use RefreshDatabase;

    public function test_tela_de_login_e_exibida(): void
    {
        $this->get('/login')->assertOk()->assertSee('Lente');
    }

    public function test_rota_inicial_redireciona_para_o_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_login_com_credenciais_validas_gera_sessao(): void
    {
        $usuario = User::factory()->create([
            'email' => 'admin@lenteviva.com',
            'password' => 'password',
        ]);

        $this->post('/login', ['email' => 'admin@lenteviva.com', 'password' => 'password'])
            ->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($usuario);
    }

    public function test_login_com_credenciais_invalidas_retorna_erro(): void
    {
        User::factory()->create(['email' => 'admin@lenteviva.com', 'password' => 'password']);

        $this->from('/login')
            ->post('/login', ['email' => 'admin@lenteviva.com', 'password' => 'errada'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_rotas_administrativas_exigem_autenticacao(): void
    {
        $this->get('/clientes')->assertRedirect('/login');
        $this->get('/produtos')->assertRedirect('/login');
        $this->get('/agendamentos')->assertRedirect('/login');
    }

    public function test_logout_encerra_a_sessao(): void
    {
        $usuario = User::factory()->create();

        $this->actingAs($usuario)->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }
}
