<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class FilmeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'titulo' => $this->faker->words(3, true),
            'sinopse' => $this->faker->paragraph(3),
            'ano_lancamento' => $this->faker->year(),
            'duracao' => $this->faker->numberBetween(90, 180),
            'classificacao' => $this->faker->randomElement(['L', '10', '12', '14', '16', '18']),
            'diretor' => $this->faker->name(),
            'imagem' => null,
            'categoria_id' => Categoria::all()->random()->id,
            'disponivel' => $this->faker->boolean(80)
        ];
    }
}
