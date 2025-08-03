<?php

namespace Database\Factories;

use App\Models\Diretor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Diretor>
 */
class DiretorFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Diretor::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        $datInicio = $this->faker->date('Y-m-d', '-10 years');
        // Define a data de término como nula em 50% das vezes.
        $datTermino = $this->faker->optional(0.5)->dateTimeBetween($datInicio, 'now');
        $formattedDatTermino = $datTermino ? $datTermino->format('Y-m-d') : null;

        return [
            // A chave 'idt_pessoa' será preenchida pelo PessoaFactory quando usada com `afterCreating`.
            'idt_pessoa' => null,
            'dat_inicio' => $datInicio,
            'dat_termino' => $formattedDatTermino,
            'med_ata_posse' => 'atas/diretor/' . $this->faker->uuid() . '.pdf',
        ];
    }
}
