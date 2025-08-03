<x-layouts.app :title="'Diretor'">

    {{-- Container para o cabeçalho e o botão, alinhando-os --}}
    <div class="p-6 w-full max-w-[80vw] mx-auto flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-200">
                {{ $pessoa->exists ? __('Editar Diretor') : __('Novo(a) Diretor(a)') }}
            </h1>
            <p class="text-gray-700 mt-1 dark:text-gray-400">
                {{ $pessoa->exists ? __('Edite os detalhes de ') . $pessoa->nom_pessoa . __(' e seus dados relacionados.') : __('Preencha os campos para cadastrar uma nova pessoa e seus seus dados relacionados.') }}
            </p>
        </div>
        {{-- O botão "Voltar" ao lado do título/descrição --}}
        <x-button.secondary :href="route('diretor.index')" aria-label="Voltar para a lista de pessoas">
            <x-heroicon-o-arrow-left class="w-5 h-5 mr-2" />
            Voltar
        </x-button.secondary>
    </div>

    {{-- A seção principal do formulário --}}
    <section class="p-6 w-full max-w-[80vw] mx-auto">
        <div class="mb-6 bg-white dark:bg-zinc-800 rounded-md shadow p-6">
            <form method="POST" action="{{ $pessoa->exists ? route('diretor.update', $pessoa) : route('diretor.store') }}"
                class="space-y-6">
                @csrf
                @if ($pessoa->exists)
                    @method('PUT')
                @endif

                <div class="space-y-6">
                    {{-- Seção: Dados da Pessoa --}}
                    <div class="bg-white dark:bg-zinc-800 rounded-md shadow p-6">
                        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2 text-gray-900 dark:text-gray-100">
                            <x-heroicon-s-user class="w-5 h-5 text-blue-500" /> Dados Pessoais
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <x-form-field label="Nome Completo" name="pessoa[nom_pessoa]" type="text"
                                :value="old('diretor.nom_pessoa', $pessoa->nom_pessoa)" required placeholder="Ex: João da Silva" maxlength="255" />

                            <x-form-field label="Apelido" name="pessoa[nom_apelido]" type="text" :value="old('diretor.nom_apelido', $pessoa->nom_apelido)"
                                placeholder="Ex: Jota" maxlength="255" />

                            <x-form-field label="E-mail" name="pessoa[eml_pessoa]" type="email" :value="old('diretor.eml_pessoa', $pessoa->eml_pessoa)"
                                required placeholder="Ex: joao.silva@example.com" maxlength="255" />

                            <x-form-field label="Telefone" name="pessoa[tel_pessoa]" type="tel" :value="old('diretor.tel_pessoa', $pessoa->tel_pessoa)"
                                placeholder="Ex: (99) 99999-9999" maxlength="20" />

                            <x-form-field label="Data de Nascimento" name="pessoa[dat_nascimento]" type="date"
                                :value="old(
                                    'diretor.dat_nascimento',
                                    optional($pessoa->dat_nascimento)->format('Y-m-d'),
                                )" required />

                            <x-form-field label="Gênero" name="pessoa[tip_genero]" type="select" :options="['M' => 'Masculino', 'F' => 'Feminino', 'O' => 'Outro']"
                                :value="old('diretor.tip_genero', $pessoa->tip_genero)" placeholder="Selecione" />

                            <x-form-field label="Endereço" name="pessoa[des_endereco]" type="text" :value="old('diretor.des_endereco', $pessoa->des_endereco)"
                                placeholder="Ex: Rua das Flores, 123" maxlength="255" />

                            <x-form-field label="Usuário Associado" name="pessoa[idt_usuario]" type="select"
                                :options="$users->pluck('name', 'id')->toArray()" :value="old('diretor.idt_usuario', $pessoa->idt_usuario)" placeholder="Nenhum" />

                            <x-form-field label="ID Parceiro (Opcional)" name="pessoa[idt_parceiro]" type="number"
                                :value="old('diretor.idt_parceiro', $pessoa->idt_parceiro)" placeholder="ID de outra pessoa" />

                            <x-form-field label="Link da Foto" name="pessoa[med_foto]" type="text" :value="old('diretor.med_foto', $pessoa->med_foto)"
                                placeholder="URL da foto" maxlength="255" />

                            <x-form-field label="Consentimento de Dados" name="pessoa[ind_consentimento]"
                                type="checkbox" :checked="old('diretor.ind_consentimento', $pessoa->ind_consentimento)" label-position="after" />

                            <x-form-field label="Inadimplente" name="pessoa[ind_inadimplente]" type="checkbox"
                                :checked="old('diretor.ind_inadimplente', $pessoa->ind_inadimplente)" label-position="after" />
                        </div>
                    </div>

                    {{-- Seção: Dados do Censo --}}
                    <div class="bg-white dark:bg-zinc-800 rounded-md shadow p-6">
                        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2 text-gray-900 dark:text-gray-100">
                            <x-heroicon-s-building-library class="w-5 h-5 text-green-500" /> Dados do Censo
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <x-form-field label="Data de Associação" name="senso[dat_associacao]" type="date"
                                :value="old(
                                    'senso.dat_associacao',
                                    optional($senso->dat_associacao)->format('Y-m-d'),
                                )" />

                            <x-form-field label="CPF/CNPJ" name="senso[num_cpf_cnpj]" type="text" :value="old('senso.num_cpf_cnpj', $senso->num_cpf_cnpj)"
                                required placeholder="Ex: 123.456.789-00 ou 12.345.678/0001-90" maxlength="14" />

                            <x-form-field label="Endereço (Censo)" name="senso[des_endereco]" type="text"
                                :value="old('senso.des_endereco', $senso->des_endereco)" required placeholder="Ex: Rua Principal" maxlength="255" />

                            <x-form-field label="Número Endereço" name="senso[num_endereco]" type="text"
                                :value="old('senso.num_endereco', $senso->num_endereco)" placeholder="Ex: 113 A" />

                            <x-form-field label="Número Caixa Postal" name="senso[num_caixa_postal]" type="text"
                                :value="old('senso.num_caixa_postal', $senso->num_caixa_postal)" placeholder="Ex: 123" />

                            <x-form-field label="Nome Chácara" name="senso[nom_chacara]" type="text"
                                :value="old('senso.nom_chacara', $senso->nom_chacara)" placeholder="Ex: Chácara Paraíso" maxlength="255" />

                            <x-form-field label="Tipo de Entrada" name="senso[tip_entrada]" type="select"
                                :options="['A' => 'Entrada A', 'B' => 'Entrada B', 'C' => 'Entrada C']" :value="old('senso.tip_entrada', $senso->tip_entrada)" placeholder="Selecione" />

                            <x-form-field label="Qtd. Menores de 18" name="senso[qtd_menores_18]" type="number"
                                :value="old('senso.qtd_menores_18', $senso->qtd_menores_18)" min="0" />

                            <x-form-field label="Qtd. Maiores de 18" name="senso[qtd_maiores_18]" type="number"
                                :value="old('senso.qtd_maiores_18', $senso->qtd_maiores_18)" min="0" />

                            <x-form-field label="Qtd. Idosos" name="senso[qtd_idosos]" type="number"
                                :value="old('senso.qtd_idosos', $senso->qtd_idosos)" min="0" />

                            <x-form-field label="Qtd. Transporte Escolar" name="senso[qtd_transporte_escolar]"
                                type="number" :value="old('senso.qtd_transporte_escolar', $senso->qtd_transporte_escolar)" min="0" />

                            <x-form-field label="Qtd. Transporte Público" name="senso[qtd_transporte_publico]"
                                type="number" :value="old('senso.qtd_transporte_publico', $senso->qtd_transporte_publico)" min="0" />

                            <x-form-field label="Qtd. Veículos" name="senso[qtd_veiculos]" type="number"
                                :value="old('senso.qtd_veiculos', $senso->qtd_veiculos)" min="0" />

                            <x-form-field label="Qtd. Gatos" name="senso[qtd_gatos]" type="number"
                                :value="old('senso.qtd_gatos', $senso->qtd_gatos)" min="0" />

                            <x-form-field label="Qtd. Cães" name="senso[qtd_caes]" type="number" :value="old('senso.qtd_caes', $senso->qtd_caes)"
                                min="0" />

                            <x-form-field label="Possui Produção?" name="senso[ind_producao]" type="checkbox"
                                :checked="old('senso.ind_producao', $senso->ind_producao)" label-position="after" />

                            <x-form-field label="Tipo de Produção" name="senso[tip_producao]" type="select"
                                :options="['consumo' => 'Para Consumo', 'comercial' => 'Para Comercialização']" :value="old('senso.tip_producao', $senso->tip_producao)" placeholder="Selecione" />

                            <x-form-field label="Descrição da Produção" name="senso[des_producao]" type="textarea"
                                :value="old('senso.des_producao', $senso->des_producao)" placeholder="Descreva o tipo de produção (horta, aves, etc.)"
                                maxlength="255" />
                        </div>
                    </div>

                    {{-- Seção: Dados do Diretor (Opcional) --}}
                    <div class="bg-white dark:bg-zinc-800 rounded-md shadow p-6">
                        <h3
                            class="text-lg font-semibold mb-4 flex items-center gap-2 text-gray-900 dark:text-gray-100">
                            <x-heroicon-s-building-office class="w-5 h-5 text-purple-500" /> Dados do Diretor (Se
                            aplicável)
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                            Preencha apenas se esta pessoa for um diretor.
                        </p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <x-form-field label="Data de Início do Mandato" name="diretor[dat_inicio]" type="date"
                                :value="old('diretor.dat_inicio', optional($diretor->dat_inicio)->format('Y-m-d'))" />

                            <x-form-field label="Data de Término do Mandato" name="diretor[dat_termino]"
                                type="date" :value="old('diretor.dat_termino', optional($diretor->dat_termino)->format('Y-m-d'))" />

                            <x-form-field label="Link da Ata de Posse" name="diretor[med_ata_posse]" type="text"
                                :value="old('diretor.med_ata_posse', $diretor->med_ata_posse)" placeholder="URL da ata de posse" maxlength="255" />
                        </div>
                    </div>

                    {{-- Botões de Ação (dentro do formulário) --}}
                    <div class="flex gap-3 justify-end mt-6">
                        <x-button.primary type="submit" aria-label="Salvar Pessoa">
                            <x-heroicon-s-check-circle class="w-5 h-5 mr-2" />
                            Salvar
                        </x-button.primary>

                        <x-button.tertiary :href="route('diretor.index')" aria-label="Cancelar o cadastro">
                            <x-heroicon-o-x-circle class="w-5 h-5 mr-2" />
                            Cancelar
                        </x-button.tertiary>
                    </div>
                </div>
            </form>
        </div>
    </section>
</x-layouts.app>
