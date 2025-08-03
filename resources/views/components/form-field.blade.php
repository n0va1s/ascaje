@props([
    'label',
    'name',
    'type' => 'text',
    'required' => false,
    'options' => null,
    'value' => null,
    'placeholder' => null,
    'rows' => 4,
    'maxlength' => null,
    'help' => null,
])

<div>
    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
        {{ $label }} @if ($required)
            <span class="text-red-600">*</span>
        @endif
    </label>

    @if ($type === 'select')
        <select name="{{ $name }}" id="{{ $name }}" {{ $required ? 'required' : '' }}
            class="w-full rounded-md border border-gray-300 dark:border-zinc-600 px-3 py-2 text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-900 focus:ring-blue-500 focus:border-blue-500 @error($name) border-red-500 @enderror">
            <option value="">Selecione</option>
            @foreach ($options as $key => $optionValue)
                {{-- Lógica para pré-selecionar a opção --}}
                <option value="{{ $key }}" {{ (string) $key === (string) $value ? 'selected' : '' }}>
                    {{ $optionValue }}
                </option>
            @endforeach
        </select>
    @elseif ($type === 'textarea')
        <textarea name="{{ $name }}" id="{{ $name }}" rows="{{ $rows }}"
            {{ $required ? 'required' : '' }} placeholder="{{ $placeholder }}"
            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-blue-500 focus:border-blue-500 @error($name) border-red-500 @enderror">{{ $value }}</textarea> {{-- O valor é colocado entre as tags para textarea --}}
    @else
        <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}"
            value="{{ $value }}" {{-- O valor é colocado no atributo 'value' para inputs --}} {{ $required ? 'required' : '' }}
            placeholder="{{ $placeholder }}" {{ $maxlength ? 'maxlength=' . $maxlength : '' }}
            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-blue-500 focus:border-blue-500 @error($name) border-red-500 @enderror">
    @endif

    {{-- Exibição de mensagem de erro de validação --}}
    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror

    {{-- Lógica para exibir a mensagem de ajuda --}}
    @if ($help)
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $help }}</p>
    @endif
</div>
