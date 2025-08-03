<?php

namespace Database\Factories;

use App\Models\Associado;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Associado>
 */
class AssociadoFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Associado::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        // Geração dos dados da produção
        $indProducao = $this->faker->boolean(30);
        $tipProducao = $indProducao ? $this->faker->randomElement(['consumo', 'comercial']) : null;
        $desProducao = $indProducao ? $this->faker->sentence() : null;

        return [
            // A chave 'idt_pessoa' será preenchida pelo PessoaFactory quando usada com `afterCreating`.
            'idt_pessoa' => null,
            'dat_associacao' => $this->faker->optional()->date('Y-m-d', '-5 years'),
            'qtd_menores_18' => $this->faker->numberBetween(0, 3),
            'qtd_maiores_18' => $this->faker->numberBetween(1, 5),
            'qtd_idosos' => $this->faker->numberBetween(0, 2),
            'qtd_transporte_escolar' => $this->faker->numberBetween(0, 2),
            'qtd_transporte_publico' => $this->faker->numberBetween(0, 3),
            'qtd_veiculos' => $this->faker->numberBetween(0, 4),
            'qtd_gatos' => $this->faker->numberBetween(0, 3),
            'qtd_caes' => $this->faker->numberBetween(0, 5),
            'ind_producao' => $indProducao,
            'tip_producao' => $tipProducao,
            'des_producao' => $desProducao,
        ];
    }
}
