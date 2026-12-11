<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cliente>
 */
class ClienteFactory extends Factory
{
    protected $model = Cliente::class;

    public function definition(): array
    {
        $ddd = fake()->numberBetween(11, 99);

        return [
            'nome' => fake()->name('pt_BR'),
            'email' => fake()->unique()->safeEmail(),
            'telefone' => sprintf(
                '(%02d) %s-%s',
                $ddd,
                fake()->numerify('9####'),
                fake()->numerify('####')
            ),
            'cpf' => fake()->unique()->numerify('###.###.###-##'),
            'data_nascimento' => fake()->dateTimeBetween('-65 years', '-16 years')->format('Y-m-d'),
            'tipo_ensaio_preferido' => fake()->randomElement(array_keys(Cliente::TIPOS_ENSAIO)),
            'observacoes' => fake()->optional(0.6)->sentence(6),
        ];
    }

    public function preferido(string $tipo): static
    {
        return $this->state(fn () => ['tipo_ensaio_preferido' => $tipo]);
    }
}
