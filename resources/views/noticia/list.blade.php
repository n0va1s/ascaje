<x-layouts.app :title="'Notícia'">
    <section class="p-6 w-full max-w-[80vw] ml-auto">
        <div>
            <x-alert />
        </div>
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Gerenciar Notícias</h1>
            <p class="text-gray-700 mt-1 dark:text-gray-400">Cadastre e gerencie as notícias do sistema.</p>
        </div>

        <div class="flex items-center justify-between mb-4 w-full">
            {{-- Formulário de busca à esquerda --}}
            <form method="GET" action="{{ route('noticia.index') }}" class="flex items-center gap-2 max-w-md">
                <label for="search" class="sr-only">Buscar</label>
                <input type="text" name="search" id="search" value="{{ $search }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Buscar por descrição" />
                <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    aria-label="Buscar notícia">
                    <x-heroicon-c-arrow-long-right class="w-5 h-5 mr-2" />
                    Buscar
                </button>
                @if ($search)
                    <x-button.tertiary :href="route('noticia.index')" aria-label="Limpar a busca">
                        <x-heroicon-o-x-circle class="w-5 h-5 mr-2" />
                        Limpar
                    </x-button.tertiary>
                @endif
            </form>

            {{-- Botão Nova Notícia à direita --}}
            <a href="{{ route('noticia.create') }}"
                class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 dark:hover:bg-green-500 focus:ring-2 focus:ring-green-500 focus:outline-none"
                aria-label="Nova Notícia">
                <x-heroicon-s-plus class="w-5 h-5 mr-2" />
                Nova Notícia
            </a>
        </div>

        <div class="overflow-x-auto mt-4">
            <table
                class="w-full text-left border border-gray-200 dark:border-zinc-700 rounded-md overflow-hidden text-sm">

                <caption class="sr-only">Lista de Notícias</caption>
                <thead class="bg-gray-100 dark:bg-zinc-700"> {{-- Ajustado dark mode para thead --}}
                    <tr>
                        <th class="p-3 font-semibold text-gray-800 dark:text-gray-200">Título</th>
                        <th class="p-3 font-semibold text-gray-800 dark:text-gray-200">Tema</th>
                        <th class="p-3 font-semibold text-gray-800 dark:text-gray-200">Data da Notícia</th>
                        <th class="p-3 font-semibold text-center text-gray-800 dark:text-gray-200 w-24">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($noticias as $noticia)
                        <tr
                            class="border-t border-gray-200 dark:border-zinc-700 hover:bg-gray-50 dark:hover:bg-zinc-600">
                            {{-- Ajustado cores de hover para dark mode --}}
                            <td class="p-3 text-gray-900 dark:text-gray-300">{{ $noticia->des_titulo }}</td>
                            <td class="p-3 text-gray-900 dark:text-gray-300">
                                {{ $noticia->tema->des_tema ?? 'N/A' }} {{-- Exibe o nome do tema --}}
                            </td>
                            <td class="p-3 text-gray-900 dark:text-gray-300">
                                {{ $noticia->dat_noticia->format('d/m/Y') }}</td> {{-- Formata a data --}}

                            <td class="p-3 flex items-center justify-center gap-2"> {{-- Centraliza as ações --}}
                                <a href="{{ route('noticia.edit', $noticia) }}"
                                    class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 px-2 py-1 rounded-md transition-colors">
                                    <x-heroicon-o-pencil-square class="w-5 h-5" />
                                    <span class="sr-only sm:not-sr-only">Editar</span>
                                </a>

                                <form method="POST" action="{{ route('noticia.destroy', $noticia) }}"
                                    onsubmit="return confirm('Tem certeza que deseja excluir esta notícia?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center gap-1 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-200 focus:outline-none focus:ring-2 focus:ring-red-500 px-2 py-1 rounded-md cursor-pointer transition-colors">
                                        <x-heroicon-o-trash class="w-5 h-5" />
                                        <span class="sr-only sm:not-sr-only">Excluir</span>
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-4 text-center text-gray-500 dark:text-gray-400">Nenhuma notícia
                                encontrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $noticias->links() }}
        </div>
    </section>
</x-layouts.app>
