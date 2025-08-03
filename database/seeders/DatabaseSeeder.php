<?php

namespace Database\Seeders;

use App\Models\Associado;
use App\Models\Contato;
use App\Models\Diretor;
use App\Models\Noticia;
use App\Models\Pessoa;
use App\Models\TipoTema;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        TipoTema::insert([
            ['des_tema' => 'Infraestrutura', 'des_categoria' => 'INF'],
            ['des_tema' => 'Regularização', 'des_categoria' => 'REG'],
            ['des_tema' => 'Meio Ambiente', 'des_categoria' => 'AMB'], // Correção no nome
            ['des_tema' => 'Segurança', 'des_categoria' => 'SEG'],
            ['des_tema' => 'Institucional', 'des_categoria' => 'INS']
        ]);

        User::factory(10)->create();

        Pessoa::factory(50)->create(['idt_parceiro' => null]);
        Pessoa::factory(150)->create();

        Pessoa::has('associado', '<', 1)->get()->each(function ($pessoa) {
            Associado::factory()->create(['idt_pessoa' => $pessoa->idt_pessoa]);
        });

        Pessoa::has('diretor', '<', 1)->get()->each(function ($pessoa) {
            Diretor::factory()->create(['idt_pessoa' => $pessoa->idt_pessoa]);
        });

        Contato::factory(80)->create();

        Noticia::factory(40)->create();
    }
}
