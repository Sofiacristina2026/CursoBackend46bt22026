<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A raiz redireciona para o login quando o usuário não está autenticado.
     */
    public function test_a_raiz_encaminha_para_o_cadastro(): void
    {
        $this->get('/')->assertRedirect('/cadastro');
    }

    /**
     * A rota de health check do Laravel deve responder 200.
     */
    public function test_health_check_retorna_sucesso(): void
    {
        $this->get('/up')->assertOk();
    }
}
