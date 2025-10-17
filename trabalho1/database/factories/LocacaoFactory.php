<?php

namespace Database\Factories;

use App\Models\Filme;
use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

class LocacaoFactory extends Factory
{
    public function definition(): array
    {
        $dataLocacao = $this->faker->dateTimeBetween('-30 days', 'now');
        $dataDevolucaoPrevista = clone $dataLocacao;
        $dataDevolucaoPrevista->modify('+7 days');

        $filme = Filme::all()->random();
        $dias = 7;
        $valorTotal = $filme->categoria->preco_diario * $dias;

        return [
            'filme_id' => $filme->id,
            'cliente_id' => Cliente::all()->random()->id,
            'data_locacao' => $dataLocacao,
            'data_devolucao_prevista' => $dataDevolucaoPrevista,
            'data_devolucao_real' => $this->faker->optional(0.7)->dateTimeBetween($dataLocacao, $dataDevolucaoPrevista),
            'valor_total' => $valorTotal,
            'multa' => $this->faker->randomFloat(2, 0, 50),
            'status' => $this->faker->randomElement(['ativa', 'devolvida', 'atrasada'])
        ];
    }
}
