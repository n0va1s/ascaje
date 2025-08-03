<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tipo_tema', function (Blueprint $table) {
            $table->id('idt_tema');
            $table->string('des_tema', 255);
            $table->string('des_categoria', 3); //Inf - infraestrutura, SAU - saude, REG - regularizacao
            $table->timestamps();
        });

        Schema::create('pessoa', function (Blueprint $table) {
            $table->id('idt_pessoa');
            $table->foreignId('idt_usuario')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('idt_parceiro')->nullable();
            $table->string('num_cpf_cnpj', 14); // CPF ou CNPJ
            $table->string('nom_pessoa', 255);
            $table->string('nom_apelido', 255)->nullable();
            $table->string('eml_pessoa', 255);
            $table->date('dat_nascimento');
            $table->string('tel_pessoa', 20);
            $table->string('tip_entrada', 255); //A, B ou C
            $table->string('des_endereco', 255);
            $table->string('num_endereco', 10); // Ex: 113 A
            $table->string('cep_endereco', 10)->default('71540-035');
            $table->string('uf_endereco', 2)->default('DF');
            $table->string('cid_endereco', 255)->default('Brasília');
            $table->string('num_caixa_postal', 10)->nullable();
            $table->string('nom_chacara', 255)->nullable();
            $table->string('tip_genero', 1)->nullable();
            $table->string('med_foto')->nullable();
            $table->boolean('ind_consentimento')->default(false);
            $table->boolean('ind_inadimplente')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('associado', function (Blueprint $table) {
            $table->foreignId('idt_pessoa')
                ->constrained('pessoa', 'idt_pessoa')
                ->onDelete('cascade');
            $table->date('dat_associacao')->nullable();
            $table->string('num_caixa_postal')->nullable(); // Ex: 113 A
            $table->integer('qtd_menores_18')->default(0);
            $table->integer('qtd_maiores_18')->default(0);
            $table->integer('qtd_idosos')->default(0);
            $table->integer('qtd_transporte_escolar')->default(0);
            $table->integer('qtd_transporte_publico')->default(0);
            $table->integer('qtd_veiculos')->default(0);
            $table->integer('qtd_gatos')->default(0);
            $table->integer('qtd_caes')->default(0);
            $table->boolean('ind_producao')->default(false);
            $table->string('tip_producao', 50)->nullable(); // consumo ou comercial
            $table->string('des_producao', 255)->nullable();
            $table->softDeletes();
            $table->primary(['idt_pessoa']);
        });

        Schema::create('diretor', function (Blueprint $table) {
            $table->foreignId('idt_pessoa')
                ->constrained('pessoa', 'idt_pessoa')
                ->onDelete('cascade');
            $table->date('dat_inicio');
            $table->date('dat_termino')->nullable();
            $table->string('med_ata_posse');
            $table->softDeletes();
            $table->primary(['idt_pessoa']);
        });

        Schema::create('boleto', function (Blueprint $table) {
            $table->id('idt_boleto');
            $table->foreignId('idt_pessoa')
                ->constrained('pessoa', 'idt_pessoa')
                ->onDelete('cascade');
            $table->string('logo')->nullable();
            $table->date('dataVencimento');
            $table->float('valor', 8, 2);
            $table->float('multa', 8, 2);
            $table->float('juros', 8, 2);
            $table->integer('numero');
            $table->string('numeroDocumento', 255);
            $table->json('pagador');
            $table->json('beneficiario');
            $table->string('carteira', 10);
            $table->integer('agencia');
            $table->integer('conta');
            $table->json('descricaoDemonstrativo')->nullable();
            $table->json('instrucoes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('contato', function (Blueprint $table) {
            $table->id('idt_contato');
            $table->date('dat_contato')->default(now());
            $table->string('nom_contato', 255);
            $table->string('eml_contato', 255)->nullable();
            $table->string('tel_contato', 20);
            $table->text('txt_mensagem');
            $table->foreignId('idt_tema')
                ->constrained('tipo_tema', 'idt_tema')
                ->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('noticia', function (Blueprint $table) {
            $table->id('idt_noticia');
            $table->foreignId('idt_tema')
                ->constrained('tipo_tema', 'idt_tema')
                ->nullOnDelete();
            $table->string('des_titulo', 255);
            $table->text('txt_mensagem');
            $table->date('dat_noticia')->default(now());
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('noticia');
        Schema::dropIfExists('contato');
        Schema::dropIfExists('boleto');
        Schema::dropIfExists('diretor');
        Schema::dropIfExists('associado');
        Schema::dropIfExists('pessoa');
        Schema::dropIfExists('tipo_tema');
    }
};
