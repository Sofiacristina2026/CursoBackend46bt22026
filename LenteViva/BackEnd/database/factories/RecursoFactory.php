<?php

namespace Database\Factories;

use App\Models\Recurso;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Recurso>
 */
class RecursoFactory extends Factory
{
    protected $model = Recurso::class;

    public function definition(): array
    {
        return [
            'nome' => fake()->unique()->randomElement([
                'Cenário Principal (ciclorama)',
                'Cenário Externo (jardim)',
                'Cenário Infantil',
                'Sala de Maquiagem',
                'Fotógrafo(a) 01',
                'Fotógrafo(a) 02',
            ]),
            'tipo' => fake()->randomElement(array_keys(Recurso::TIPOS)),
            'disponivel' => true,
        ];
    }
}
