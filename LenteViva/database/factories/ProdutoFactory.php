<?php

namespace Database\Factories;

use App\Models\Produto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Produto>
 */
class ProdutoFactory extends Factory
{
    protected $model = Produto::class;

    /** Nomes realistas por categoria (estúdio fotográfico). */
    private const NOMES = [
        'ensaio' => [
            'Ensaio Corporativo Executivo',
            'Ensaio Corporativo em Equipe',
            'Ensaio Gestante Essencial',
            'Ensaio Gestante Premium',
            'Book Fashion',
            'Book de Portfólio',
            'Ensaio Newborn',
            'Pré-Wedding',
        ],
        'album' => [
            'Álbum Impresso 20 Fotos',
            'Álbum Impresso 40 Fotos',
            'Álbum Premium Capa Couro',
            'Caixa de Fotos 30 Impressões',
        ],
        'foto_impressa' => [
            'Impressão 20x30',
            'Impressão 15x21',
            'Pacote 20 Fotos 4x6',
            'Moldura Madeira A3',
        ],
        'acessorio' => [
            'Maquiagem Profissional',
            'Cabeleireiro no Local',
            'Bastidor Personalizado',
            'Gravura em Pendrive',
        ],
        'pacote' => [
            'Pacote Família Completo',
            'Pacote Corporativo Anual',
            'Pacote Gestante + Álbum',
            'Pacote Casamento Full',
        ],
    ];

    public function definition(): array
    {
        $categoria = fake()->randomElement(array_keys(self::NOMES));
        $tipo = $categoria === 'ensaio' || $categoria === 'pacote'
            ? fake()->randomElement(['produto', 'servico'])
            : 'produto';

        return [
            'nome' => fake()->randomElement(self::NOMES[$categoria]),
            'descricao' => fake()->sentence(10),
            'tipo' => $tipo,
            'categoria' => $categoria,
            'preco' => fake()->randomFloat(2, 49.9, 899.9),
            'status' => fake()->randomElement(['ativo', 'ativo', 'ativo', 'ativo', 'ativo', 'inativo']),
            'duracao_minutos' => $tipo === 'servico' ? fake()->randomElement([30, 45, 60, 90, 120]) : null,
            'estoque' => $tipo === 'produto' ? fake()->numberBetween(5, 80) : null,
        ];
    }

    public function servico(): static
    {
        return $this->state(fn () => [
            'tipo' => 'servico',
            'estoque' => null,
            'duracao_minutos' => fake()->randomElement([45, 60, 90, 120]),
        ]);
    }

    public function produto(): static
    {
        return $this->state(fn () => [
            'tipo' => 'produto',
            'duracao_minutos' => null,
            'estoque' => fake()->numberBetween(5, 80),
        ]);
    }
}
