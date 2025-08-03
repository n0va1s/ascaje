<?php

namespace Database\Factories;

use App\Models\Noticia;
use App\Models\TipoTema;
use Illuminate\Database\Eloquent\Factories\Factory;

class NoticiaFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Noticia::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        $temaId = TipoTema::inRandomOrder()->first()->idt_tema;

        return [
            'idt_tema' => $temaId,
            'des_titulo' => $this->faker->sentence(6),
            'txt_mensagem' => $this->faker->paragraphs(3, true),
            'dat_noticia' => $this->faker->dateTimeBetween('-2 years', 'now'),
        ];
    }
}
