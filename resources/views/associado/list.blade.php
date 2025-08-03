<x-layouts.app :title="'Cadastro'">

    <section class="p-6 w-full max-w-[80vw] ml-auto">
        <div>
            <x-alert />
        </div>

        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Gerenciar Associados</h1>
            <p class="text-gray-700 mt-1 dark:text-gray-400">Lista completa dos associados</p>
        </div>

        {{-- Barra de Busca e Botão Nova Pessoa --}}
        <div class="flex items-center justify-between mb-4 w-full">
            {{-- Formulário de busca à esquerda --}}
            <form method="GET" action="{{ route('associado.index') }}" class="flex items-center gap-2 max-w-md">
                <label for="search" class="sr-only">Buscar</label>
                <input type="text" name="search" id="search" value="{{ $search }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200"
                    placeholder="Buscar por nome, e-mail ou CPF/CNPJ" />
                <x-button.primary type="submit" aria-label="Buscar pessoa">
                    <x-heroicon-c-magnifying-glass class="w-5 h-5 mr-2" /> {{-- Ícone de lupa --}}
                    Buscar
                </x-button.primary>
                @if ($search)
                    {{-- Botão Limpar usando o componente tertiary --}}
                    <x-button.tertiary :href="route('associado.index')" aria-label="Limpar a busca">
                        <x-heroicon-o-x-circle class="w-5 h-5 mr-2" />
                        Limpar
                    </x-button.tertiary>
                @endif
            </form>

            {{-- Botão Nova Pessoa à direita --}}
            <x-button.primary :href="route('associado.create')" aria-label="Nova Pessoa">
                <x-heroicon-s-plus class="w-5 h-5 mr-2" />
                Nova Pessoa
            </x-button.primary>
        </div>

        {{-- Tabela de Pessoas --}}
        <div class="overflow-x-auto mt-4">
            <table
                class="w-full text-left border border-gray-200 dark:border-zinc-700 rounded-md overflow-hidden text-sm">

                <caption class="sr-only">Lista de Pessoas</caption>
                <thead class="bg-gray-100 dark:bg-zinc-700">
                    <tr>
                        <th class="p-3 font-semibold text-gray-800 dark:text-gray-200">ID</th>
                        <th class="p-3 font-semibold text-gray-800 dark:text-gray-200">Nome / Apelido</th>
                        <th class="p-3 font-semibold text-gray-800 dark:text-gray-200">E-mail / Telefone</th>
                        <th class="p-3 font-semibold text-gray-800 dark:text-gray-200">Documento</th>
                        <th class="p-3 font-semibold text-center text-gray-800 dark:text-gray-200 w-24">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pessoas as $pessoa)
                        <tr
                            class="border-t border-gray-200 dark:border-zinc-700 hover:bg-gray-50 dark:hover:bg-zinc-600">
                            <td class="p-3 text-gray-900 dark:text-gray-300">{{ $pessoa->idt_pessoa }}</td>
                            <td class="p-3 text-gray-900 dark:text-gray-300">
                                {{ $pessoa->nom_pessoa }}
                                @if ($pessoa->nom_apelido)
                                    <span class="text-gray-500 dark:text-gray-400"> ({{ $pessoa->nom_apelido }})</span>
                                @endif
                            </td>
                            <td class="p-3 text-gray-900 dark:text-gray-300">
                                {{ $pessoa->eml_pessoa }} <br>
                                @if ($pessoa->tel_pessoa)
                                    <span class="text-gray-500 dark:text-gray-400">{{ $pessoa->tel_pessoa }}</span>
                                @endif
                            </td>
                            <td class="p-3 text-gray-900 dark:text-gray-300">
                                {{ $pessoa->num_cpf_cnpj ?? 'N/A' }}
                            </td>
                            <td class="p-3 flex items-center justify-center gap-2">
                                {{-- Botão Editar usando x-button.secondary --}}
                                <x-button.secondary :href="route('associado.edit', $pessoa->idt_pessoa)" aria-label="Editar">
                                    <x-heroicon-o-pencil-square class="w-5 h-5" />
                                    <span class="sr-only sm:not-sr-only">Editar</span>
                                </x-button.secondary>

                                <form action="{{ route('associado.destroy', $pessoa->idt_pessoa) }}" method="POST"
                                    onsubmit="return confirm('Tem certeza que deseja excluir esta pessoa e seus dados relacionados?');">
                                    @csrf
                                    @method('DELETE')
                                    <x-button.tertiary type="submit" aria-label="Excluir">
                                        <x-heroicon-o-trash class="w-5 h-5" />
                                        <span class="sr-only sm:not-sr-only">Excluir</span>
                                    </x-button.tertiary>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center text-gray-500 dark:text-gray-400">Nenhuma pessoa
                                encontrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginação --}}
        <div class="mt-6">
            {{ $pessoas->links() }}
        </div>
    </section>
</x-layouts.app>
