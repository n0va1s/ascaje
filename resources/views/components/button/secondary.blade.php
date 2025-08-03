@props(['href' => null, 'type' => 'button'])

@if ($href)
    <a href="{{ $href }}"
        {{ $attributes->merge(['class' => 'inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:outline-none transition ease-in-out duration-150']) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}"
        {{ $attributes->merge(['class' => 'inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:outline-none transition ease-in-out duration-150']) }}>
        {{ $slot }}
    </button>
@endif
