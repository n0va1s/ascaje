<x-layouts.app :title="'Notícia'">
    {{-- Container para o cabeçalho e o botão, alinhando-os --}}
    <div class="p-6 w-full max-w-[80vw] mx-auto flex justify-between items-center mb-6"> {{-- Use mx-auto para centralizar --}}
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-200">
                {{ $noticia->exists ? 'Editar Notícia' : 'Nova Notícia' }}</h1>
            <p class="text-gray-700 mt-1 dark:text-gray-400">
                {{ $noticia->exists ? 'Edite os detalhes da notícia existente.' : 'Preencha os campos para cadastrar uma nova notícia.' }}
            </p>
        </div>
        {{-- O botão "Voltar" ao lado do título/descrição --}}
        <x-button.secondary :href="route('noticia.index')" aria-label="Voltar para a lista de notícias">
            <x-heroicon-o-arrow-left class="w-5 h-5 mr-2" />
            Voltar
        </x-button.secondary>
    </div>

    {{-- A seção principal do formulário, que agora não precisa do ml-auto/max-w para posicionamento --}}
    <section class="p-6 w-full max-w-[80vw] mx-auto"> {{-- Mudei para mx-auto para centralizar --}}
        <div class="mb-6 bg-white dark:bg-zinc-800 rounded-md shadow p-6">
            <h2 class="text-xl font-semibold mb-4 flex items-center gap-2 text-gray-900 dark:text-gray-100">
                <x-heroicon-o-document-text class="w-6 h-6 text-blue-600" /> Detalhes da Notícia
            </h2>

            <form method="POST"
                action="{{ $noticia->exists ? route('noticia.update', $noticia) : route('noticia.store') }}"
                class="space-y-6">
                @csrf

                @if ($noticia->exists)
                    @method('PUT')
                @endif

                <x-form-field label="Título" name="des_titulo" :value="old('des_titulo', $noticia->des_titulo)"
                    placeholder="Digite o título da notícia" required maxlength="255" />
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Máximo de 255 caracteres para o título.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-form-field label="Tema" name="idt_tema" type="select" :options="$temas->pluck('des_tema', 'idt_tema')" :value="old('idt_tema', $noticia->idt_tema)"
                        :value="old('idt_tema', $noticia->idt_tema)" required />

                    <x-form-field label="Data da Notícia" name="dat_noticia" type="date" :value="old('dat_noticia', optional($noticia->dat_noticia)->format('Y-m-d'))"
                        required />
                </div>

                <x-form-field label="Mensagem" name="txt_mensagem" type="textarea" :value="old('txt_mensagem', $noticia->txt_mensagem)"
                    placeholder="Digite o conteúdo completo da notícia" rows="6" required />

                <div class="flex gap-3 justify-end">
                    <x-button.primary type="submit" aria-label="Salvar a notícia">
                        <x-heroicon-c-arrow-long-right class="w-5 h-5 mr-2" />
                        Salvar
                    </x-button.primary>

                    <x-button.tertiary :href="route('noticia.index')" aria-label="Cancelar o cadastro">
                        <x-heroicon-o-x-circle class="w-5 h-5 mr-2" />
                        Cancelar
                    </x-button.tertiary>
                </div>
            </form>
        </div>
    </section>
</x-layouts.app>
