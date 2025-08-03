<x-layouts.app :title="'Financeiro'">
    {{-- Container para o cabeçalho e o botão, alinhando-os --}}
    <div class="p-6 w-full max-w-[80vw] mx-auto flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-200">
                Financeiro
            </h1>
            <p class="text-gray-700 mt-1 dark:text-gray-400">
                Aqui você gera o arquivo para o banco, carrega o retorno do banco ou o extrato da conta para reconhecer
                pagamentos
            </p>
        </div>
        {{-- Botão "Voltar" ao lado do título/descrição --}}
        <x-button.secondary :href="route('financeiro.index')" aria-label="Voltar para a lista de boletos">
            <x-heroicon-o-arrow-left class="w-5 h-5 mr-2" />
            Voltar
        </x-button.secondary>
    </div>

    {{-- A seção principal do formulário de emissão --}}
    <section class="p-6 w-full max-w-[80vw] mx-auto">
        <div>
            <x-alert />
        </div>
        {{-- Seção de Gerar Remessa --}}
        <div class="mb-6 bg-white dark:bg-zinc-800 rounded-md shadow p-6">
            <h2 class="text-xl font-semibold mb-4 flex items-center gap-2 text-gray-900 dark:text-gray-100">
                <x-heroicon-o-document-text class="w-6 h-6 text-blue-600" /> Gerar Remessa para o Banco
            </h2>

            <form method="POST" action="{{ route('remessa.240') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Campo para a Pessoa (Assumindo que há uma coleção de pessoas para selecionar) --}}
                    <x-form-field label="Associado(a)" name="idt_pessoa" type="select" :options="$associados->pluck('pessoa.nom_pessoa', 'idt_pessoa')"
                        help="Caso não selecione um associado, serão gerados boletos para TODOS!" />

                    {{-- Seleção para tipo de emissão (Mensal ou Anual) --}}
                    <x-form-field label="Emissão" name="tipo_emissao" type="select" :options="['mes' => 'Mês Atual', 'ano' => 'Ano Todo']" required
                        help="Caso selecione Ano Todo, serão gerados 12 boletos!" />
                </div>

                <div class="flex gap-3 justify-end">
                    <x-button.primary type="submit" aria-label="Emitir boleto">
                        <x-heroicon-o-paper-airplane class="w-5 h-5 mr-2" />
                        Emitir Boletos
                    </x-button.primary>
                </div>
            </form>
        </div>

        {{-- Seção de Carregar Retorno do Banco --}}
        <div class="mb-6 bg-white dark:bg-zinc-800 rounded-md shadow p-6">
            <h2 class="text-xl font-semibold mb-4 flex items-center gap-2 text-gray-900 dark:text-gray-100">
                <x-heroicon-o-document-text class="w-6 h-6 text-blue-600" /> Carregar Retorno do Banco
            </h2>
            {{-- Adicionado enctype para permitir upload de arquivos --}}
            <form method="POST" action="{{ route('retorno.run') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 gap-6">
                    {{-- Campo para selecionar o arquivo de retorno --}}
                    <x-form-field label="Arquivo de Retorno" name="arquivo_retorno" type="file" required
                        help="Selecione o arquivo de retorno (.RET) fornecido pelo banco." />
                </div>

                <div class="flex gap-3 justify-end">
                    <x-button.primary type="submit" aria-label="Carregar arquivo de retorno">
                        <x-heroicon-o-arrow-up-tray class="w-5 h-5 mr-2" />
                        Carregar Arquivo
                    </x-button.primary>
                </div>
            </form>
        </div>

        {{-- Seção de Carregar Extrato da Conta --}}
        <div class="mb-6 bg-white dark:bg-zinc-800 rounded-md shadow p-6">
            <h2 class="text-xl font-semibold mb-4 flex items-center gap-2 text-gray-900 dark:text-gray-100">
                <x-heroicon-o-document-text class="w-6 h-6 text-blue-600" /> Carregar Extrato da Conta
            </h2>
            {{-- Adicionado enctype para permitir upload de arquivos --}}
            <form method="POST" action="{{ route('extrato.run') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 gap-6">
                    {{-- Campo para selecionar o arquivo de extrato --}}
                    <x-form-field label="Arquivo de Extrato" name="arquivo_extrato" type="file" required
                        help="Selecione o arquivo de extrato da conta (.OFX, .CSV, etc)." />
                </div>

                <div class="flex gap-3 justify-end">
                    <x-button.primary type="submit" aria-label="Carregar arquivo de extrato">
                        <x-heroicon-o-arrow-up-tray class="w-5 h-5 mr-2" />
                        Carregar Arquivo
                    </x-button.primary>
                </div>
            </form>
        </div>
    </section>
</x-layouts.app>
