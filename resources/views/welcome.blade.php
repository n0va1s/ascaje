<!DOCTYPE html>
<html lang="pt-BR" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bem-vindo à ASCAJE</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
</head>

<body class="bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-100 min-h-screen flex flex-col">
    <main class="flex-1 px-6 py-12 max-w-7xl mx-auto space-y-20">
        <header class="relative bg-no-repeat bg-cover bg-center h-[480px] flex items-center justify-center text-center"
            style="background-image: url('{{ asset('fundo.png') }}');">
            <div class="bg-black/50 p-6 rounded-xl text-white max-w-2xl space-y-4">
                <h1 class="text-4xl font-bold">ASCAJE</h1>
                <p class="text-xl font-semibold">Associação dos Chacareiros do Núcleo Rural Jerivá</p>
                <p class="text-sm">Construindo juntos uma comunidade rural próspera, sustentável e unida.<br>
                    Gerencie seu cadastro, boletos e mantenha-se informado sobre nossa associação.
                </p>
                <div>
                    <x-button.primary class="w-full" href="{{ route('login') }}">Área do Associado</x-button.primary>
                </div>
            </div>
        </header>

        <section class="text-center py-12">
            <h2 class="text-2xl font-bold">Acesso Rápido</h2>
            <p class="text-sm text-gray-500 dark:text-gray-300 mt-2">Escolha uma das opções abaixo para começar</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 mt-8">
                <x-card-acesso href="{{ route('associado.index') }}" icon="heroicon-o-pencil-square" title="Cadastro"
                    description="Registre-se e mantenha seus dados atualizados." color="blue" />
                <x-card-acesso href="{{ route('dashboard') }}" icon="heroicon-o-credit-card" title="Boletos"
                    description="Consulte e pague suas contribuições." color="green" />
                <x-card-acesso href="#faq" icon="heroicon-o-question-mark-circle" title="Dúvidas"
                    description="Veja as perguntas mais frequentes." color="red" />
            </div>
        </section>

        <section class="py-12 bg-gray-50 dark:bg-zinc-900">
            <h2 class="text-2xl font-bold text-center mb-8">Notícias Recentes</h2>
            <div class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($noticiasRecentes as $noticia)
                    <x-card-noticia :titulo="$noticia->des_titulo" :conteudo="$noticia->txt_mensagem" :link="route('home', $noticia)" :tema="$noticia->tema->des_tema ?? 'Geral'">
                    </x-card-noticia>
                @empty
                    <p class="text-center text-gray-500 dark:text-gray-400 col-span-full">Nenhuma notícia recente
                        encontrada.</p>
                @endforelse
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 max-w-7xl mx-auto py-12 px-4">

            {{-- Seção de Dúvidas Frequentes --}}
            <section id="faq" class="w-full">
                <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-6 text-center">Perguntas Frequentes</h2>
                <div class="max-w-4xl mx-auto space-y-4">

                    <details
                        class="group border border-gray-200 dark:border-zinc-700 rounded-lg p-4 bg-white dark:bg-zinc-800">
                        <summary
                            class="flex justify-between items-center cursor-pointer text-gray-700 dark:text-gray-100 font-medium">
                            Como me cadastrar na associação?
                            <svg class="w-5 h-5 transform transition-transform group-open:rotate-180 text-blue-600 dark:text-blue-400"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </summary>
                        <p class="mt-2 text-gray-600 dark:text-gray-300">Você pode se cadastrar clicando no botão "Fazer
                            Cadastro" na parte superior da página.</p>
                    </details>

                    {{-- Item 2: Onde consultar boletos --}}
                    <details
                        class="group border border-gray-200 dark:border-zinc-700 rounded-lg p-4 bg-white dark:bg-zinc-800">
                        <summary
                            class="flex justify-between items-center cursor-pointer text-gray-700 dark:text-gray-100 font-medium">
                            Onde posso consultar meus boletos?
                            <svg class="w-5 h-5 transform transition-transform group-open:rotate-180 text-blue-600 dark:text-blue-400"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </summary>
                        <p class="mt-2 text-gray-600 dark:text-gray-300">Você pode consultar seus boletos na seção de
                            "Boletos" após realizar o login ou clicando no botão "Consultar Boletos" no cabeçalho.</p>
                    </details>

                    {{-- Item 3: Como entrar em contato --}}
                    <details
                        class="group border border-gray-200 dark:border-zinc-700 rounded-lg p-4 bg-white dark:bg-zinc-800">
                        <summary
                            class="flex justify-between items-center cursor-pointer text-gray-700 dark:text-gray-100 font-medium">
                            Como posso entrar em contato com a ASCAJE?
                            <svg class="w-5 h-5 transform transition-transform group-open:rotate-180 text-blue-600 dark:text-blue-400"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </summary>
                        <p class="mt-2 text-gray-600 dark:text-gray-300">Preencha o formulário de contato abaixo ou
                            envie um email diretamente para nosso endereço de contato.</p>
                    </details>

                </div>
            </section>

            {{-- Seção de Contato --}}
            <section class="w-full">
                @if (session('message'))
                    <div class="mb-6">
                        <div class="bg-green-50 dark:bg-green-900 text-green-800 dark:text-green-200 p-4 rounded-lg">
                            <p class="font-semibold">{{ session('message') }}</p>
                        </div>
                    </div>
                @endif

                <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-6 text-center">Entre em Contato</h2>

                <form action="{{ route('home.contato') }}" method="POST"
                    class="space-y-6 bg-white dark:bg-gray-800 p-6 rounded-lg shadow border border-gray-200 dark:border-gray-700">
                    @csrf

                    <x-form-field label="Nome" name="nom_contato" required />
                    <x-form-field label="Email" name="eml_contato" type="email" />
                    <x-form-field label="Telefone" name="tel_contato" type="tel" required />
                    <x-form-field label="Temas" name="idt_tema" type="select" :options="$temas->pluck('des_tema', 'idt_tema')" required />
                    <x-form-field label="Mensagem" name="txt_mensagem" type="textarea" required />
                    <div>
                        <x-button.primary type="submit" class="w-full">Enviar Mensagem</x-button.primary>
                    </div>
                </form>
            </section>
        </div>
    </main>

    <footer class="bg-gray-100 dark:bg-gray-800 text-sm py-6">
        <nav aria-label="Redes sociais"
            class="flex flex-col sm:flex-row justify-around items-center gap-4 sm:gap-6 md:gap-8 lg:gap-12 px-4 max-w-7xl mx-auto">
            <x-social-link href="https://www.instagram.com/nossasenhoradolago" icon="heroicon-o-camera"
                label="Instagram da ASCAJE" />
        </nav>
    </footer>
</body>

</html>
