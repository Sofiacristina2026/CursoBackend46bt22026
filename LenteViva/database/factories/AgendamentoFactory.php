<?php

namespace Database\Factories;

use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\Recurso;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Agendamento>
 */
class AgendamentoFactory extends Factory
{
    protected $model = Agendamento::class;

    public function definition(): array
    {
        $horarios = ['09:00', '10:30', '13:00', '14:30', '16:00', '17:30'];
        $inicio = fake()->randomElement($horarios);
        $duracao = fake()->randomElement([60, 90, 120]);
        $fim = \Carbon\Carbon::parse($inicio)->addMinutes($duracao)->format('H:i');

        return [
            'cliente_id' => Cliente::factory(),
            'recurso_id' => Recurso::factory(),
            'data' => fake()->dateTimeBetween('now', '+45 days')->format('Y-m-d'),
            'horario_inicio' => $inicio,
            'horario_fim' => $fim,
            'status' => fake()->randomElement(['pendente', 'confirmado', 'confirmado', 'concluido']),
            'valor_desconto' => 0,
            'valor_total' => 0,
            'observacao' => fake()->optional(0.4)->sentence(8),
        ];
    }

    public function pendente(): static
    {
        return $this->state(fn () => ['status' => 'pendente']);
    }

    public function cancelado(): static
    {
        return $this->state(fn () => ['status' => 'cancelado']);
    }
}
