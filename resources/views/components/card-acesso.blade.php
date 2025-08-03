@props(['href', 'icon', 'title', 'description', 'color' => 'blue'])

<a href="{{ $href }}"
    class="bg-white dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-xl p-6 text-center hover:shadow transition">
    <x-dynamic-component :component="$icon" class="mx-auto h-8 w-8 text-{{ $color }}-600" />
    <h3 class="mt-4 font-semibold text-gray-800 dark:text-white">{{ $title }}</h3>
    <p class="text-sm text-gray-500 dark:text-gray-300">{{ $description }}</p>
</a>
