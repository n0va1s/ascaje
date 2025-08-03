@props(['titulo', 'conteudo', 'link', 'tema'])

<div
    {{ $attributes->merge(['class' => 'card-noticia bg-white dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 p-6 rounded-lg shadow h-full flex flex-col']) }}>

    <div class="mb-2">
        {{ $slot }}
    </div>

    <h3 class="text-xl font-semibold text-gray-800 dark:text-white leading-tight mb-2">{{ $titulo }}</h3>

    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300 flex-grow line-clamp-4">
        {{ $conteudo }}
    </p>

    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300 flex-grow line-clamp-4">
        {{ $tema }}
    </p>

    <a href="{{ $link }}" class="text-blue-600 hover:underline mt-4 inline-block font-medium">Ler mais &rarr;</a>
</div>
