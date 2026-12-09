<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A raiz redireciona para o login quando o usuário não está autenticado.
     */
    public function test_a_raiz_redireciona_para_o_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    /**
     * A rota de health check do Laravel deve responder 200.
     */
    public function test_health_check_retorna_sucesso(): void
    {
        $this->get('/up')->assertOk();
    }
}
