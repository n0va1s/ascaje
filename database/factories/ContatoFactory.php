<?php

namespace Database\Factories;

use App\Models\Contato;
use App\Models\TipoTema;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContatoFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Contato::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        $temaId = TipoTema::inRandomOrder()->first()->idt_tema;

        return [
            'dat_contato' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'nom_contato' => $this->faker->name(),
            'eml_contato' => $this->faker->optional()->safeEmail(),
            'tel_contato' => $this->faker->e164PhoneNumber(),
            'txt_mensagem' => $this->faker->paragraph(),
            'idt_tema' => $temaId,
        ];
    }
}
