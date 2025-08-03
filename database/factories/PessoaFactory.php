<?php

namespace Database\Factories;

use App\Models\Pessoa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pessoa>
 */
class PessoaFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Pessoa::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        // Garante que um usuário exista para associar à pessoa.
        // O operador `??` com `User::factory()` cria um novo usuário se nenhum existir.
        $userId = User::inRandomOrder()->first()?->id ?? User::factory()->create()->id;

        // Define a lista de UFs para dados mais realistas.
        $ufs = ['AC', 'AL', 'AM', 'AP', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MG', 'MS', 'MT', 'PA', 'PB', 'PE', 'PI', 'PR', 'RJ', 'RN', 'RO', 'RR', 'RS', 'SC', 'SE', 'SP', 'TO'];
        $uf = $this->faker->randomElement($ufs);

        return [
            'idt_usuario' => $userId,
            'idt_parceiro' => null,
            'nom_pessoa' => $this->faker->name(),
            'nom_apelido' => $this->faker->lastName(),
            'num_cpf_cnpj' => $this->faker->unique()->numerify('###########'), // Só CPF
            'tel_pessoa' => $this->faker->e164PhoneNumber(),
            'dat_nascimento' => $this->faker->date('Y-m-d', '-20 years'),
            'tip_entrada' => $this->faker->randomElement(['A', 'B', 'C']),
            'des_endereco' => $this->faker->streetAddress(),
            'num_endereco' => $this->faker->numberBetween(1, 9999),
            'cep_endereco' => $this->faker->postcode(),
            'uf_endereco' => $uf,
            'cid_endereco' => $this->faker->city(),
            'eml_pessoa' => $this->faker->unique()->safeEmail(),
            'tip_genero' => $this->faker->randomElement(['M', 'F']),
            'med_foto' => 'fotos/pessoa/' . $this->faker->uuid() . '.jpg',
            'ind_consentimento' => $this->faker->boolean(),
            'ind_inadimplente' => $this->faker->boolean(10),

            // Campos da nova modelagem
            'num_caixa_postal' => $this->faker->optional()->bothify('###??'),
            'nom_chacara' => $this->faker->optional()->words(2, true),
        ];
    }

    /**
     * Configure the model factory.
     *
     * @return $this
     */
    public function configure()
    {
        return $this->afterCreating(function (Pessoa $pessoa) {
            // Com 40% de chance, tenta encontrar um parceiro não definido
            if ($this->faker->boolean(40)) {
                $parceiro = Pessoa::where('idt_pessoa', '!=', $pessoa->idt_pessoa)
                    ->whereNull('idt_parceiro')
                    ->inRandomOrder()
                    ->first();

                if ($parceiro) {
                    $pessoa->idt_parceiro = $parceiro->idt_pessoa;
                    $pessoa->save();

                    // Bidirecional
                    $parceiro->idt_parceiro = $pessoa->idt_pessoa;
                    $parceiro->save();
                }
            }
        });
    }

    /**
     * State: cria um registro de Associado vinculado a esta Pessoa.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function comAssociado()
    {
        return $this->afterCreating(function (Pessoa $pessoa) {
            AssociadoFactory::new()->create(['idt_pessoa' => $pessoa->idt_pessoa]);
        });
    }

    /**
     * State: cria um registro de Diretor vinculado a esta Pessoa.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function comDiretor()
    {
        return $this->afterCreating(function (Pessoa $pessoa) {
            DiretorFactory::new()->create(['idt_pessoa' => $pessoa->idt_pessoa]);
        });
    }
}
