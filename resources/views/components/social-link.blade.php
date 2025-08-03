@props(['href', 'icon', 'label', 'color' => 'pink'])

<a href="{{ $href }}" target="_blank" class="flex items-center gap-2 hover:underline">
    <x-dynamic-component :component="$icon" class="w-6 h-6 text-{{ $color }}-500" />
    {{ $label }}
</a>
