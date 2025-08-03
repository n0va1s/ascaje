@props(['href' => null, 'type' => 'button'])

@if ($href)
    <a href="{{ $href }}"
        {{ $attributes->merge(['class' => 'inline-flex items-center justify-center px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 focus:ring-2 focus:ring-gray-500 focus:outline-none transition ease-in-out duration-150 dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-gray-200']) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}"
        {{ $attributes->merge(['class' => 'inline-flex items-center justify-center px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 focus:ring-2 focus:ring-gray-500 focus:outline-none transition ease-in-out duration-150 dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-gray-200']) }}>
        {{ $slot }}
    </button>
@endif
