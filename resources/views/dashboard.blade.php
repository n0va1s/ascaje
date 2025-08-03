<x-layouts.app :title="__('Dashboard')">
    <div class="flex flex-col gap-4 w-full max-w-7xl mx-auto px-4 py-6">

        {{-- Linha 1 - Métricas principais --}}
        <div class="grid gap-4 md:grid-cols-4">
            {{-- Total de Associados --}}
            <div
                class="flex items-center justify-center rounded-xl bg-white p-4 shadow-sm border border-neutral-200 dark:border-neutral-700">
                <div class="text-center space-y-3">
                    <div class="flex items-center justify-center gap-2">
                        <h3 class="text-sm font-medium text-gray-600 dark:text-gray-300">Total de Associados</h3>
                        <x-heroicon-o-users class="w-5 h-5 text-indigo-600" />
                    </div>

                    <p class="text-4xl font-bold text-gray-900 dark:text-white">{{ $qtdAssociados }}</p>
                    <div class="flex items-center justify-center text-sm text-green-600 dark:text-green-400 gap-1">
                        <span class="text-gray-500 dark:text-gray-400">ativos</span>
                    </div>
                </div>
            </div>

            {{-- Total de Boletos em Aberto --}}
            <div
                class="flex items-center justify-center rounded-xl bg-white p-4 shadow-sm border border-neutral-200 dark:border-neutral-700">
                <div class="text-center space-y-3">
                    <div class="flex items-center justify-center gap-2">
                        <h3 class="text-sm font-medium text-gray-600 dark:text-gray-300">Boletos em Aberto</h3>
                        <x-heroicon-o-currency-dollar class="w-5 h-5 text-red-500" />
                    </div>
                    <p class="text-4xl font-bold text-gray-900 dark:text-white">{{ $qtdBoletosAbertos }}</p>
                    <div class="flex items-center justify-center text-sm text-green-600 dark:text-green-400 gap-1">
                        <span class="text-gray-500 dark:text-gray-400">aguardando pagamento</span>
                    </div>
                </div>
            </div>

            {{-- Total de Boletos Pagos no Ano --}}
            <div
                class="flex items-center justify-center rounded-xl bg-white p-4 shadow-sm border border-neutral-200 dark:border-neutral-700">
                <div class="text-center space-y-3">
                    <div class="flex items-center justify-center gap-2">
                        <h3 class="text-sm font-medium text-gray-600 dark:text-gray-300">Outros pagamentos</h3>
                        <x-heroicon-o-check-circle class="w-5 h-5 text-green-600" />
                    </div>
                    <p class="text-4xl font-bold text-gray-900 dark:text-white">{{ $qtdPagamentosPix }}</p>
                    <div class="flex items-center justify-center text-sm text-green-600 dark:text-green-400 gap-1">
                        <span class="text-gray-500 dark:text-gray-400">pagamentos por PIX</span>
                    </div>
                </div>
            </div>

            {{-- Dia de Vencimento --}}
            <div
                class="flex items-center justify-center rounded-xl bg-white p-4 shadow-sm border border-neutral-200 dark:border-neutral-700">
                <div class="text-center space-y-3">
                    <div class="flex items-center justify-center gap-2">
                        <h3 class="text-sm font-medium text-gray-600 dark:text-gray-300">Dia de Vencimento</h3>
                        <x-heroicon-o-calendar class="w-5 h-5 text-blue-600" />
                    </div>
                    <p class="text-4xl font-bold text-gray-900 dark:text-white">Dia 10</p>
                    <div class="flex items-center justify-center text-sm text-green-600 dark:text-green-400 gap-1">
                        <span class="text-gray-500 dark:text-gray-400">de cada mês</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabela de Boletos em Aberto --}}
        <div class="rounded-xl bg-white p-6 shadow-sm border border-neutral-200 dark:border-neutral-700">
            <header class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <x-heroicon-o-clipboard-document-list class="w-6 h-6 text-red-500" />
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Boletos em Aberto</h2>
                </div>
            </header>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead>
                        <tr>
                            <th
                                class="px-6 py-3 bg-gray-50 dark:bg-gray-800 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Número</th>
                            <th
                                class="px-6 py-3 bg-gray-50 dark:bg-gray-800 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Associado</th>
                            <th
                                class="px-6 py-3 bg-gray-50 dark:bg-gray-800 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Vencimento</th>
                            <th
                                class="px-6 py-3 bg-gray-50 dark:bg-gray-800 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Valor</th>
                            <th
                                class="px-6 py-3 bg-gray-50 dark:bg-gray-800 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Ações</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($proximosPagamentos as $boleto)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    {{ $boleto->numero }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $boleto->associado->pessoa->nom_pessoa }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ $boleto->getDataVencimentoFormatada() }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">R$
                                    {{ number_format($boleto->valor, 2, ',', '.') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    {{-- Botão de imprimir foi substituído por copiar código de barras --}}
                                    <button onclick="copyBarcode(this)"
                                        data-barcode="{{ $boleto->codigo_barras ?? '12345678901234567890123456789012345678901234' }}"
                                        class="inline-flex items-center text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-600 transition-colors duration-150 ease-in-out">
                                        <x-heroicon-o-document-duplicate class="w-5 h-5 inline-block mr-1" />
                                        <span class="button-text">Copiar código de barras</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Nenhum boleto em aberto encontrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $proximosPagamentos->links() }}
            </div>
        </div>
    </div>
</x-layouts.app>

{{-- Script para copiar o código de barras --}}
<script>
    function copyBarcode(button) {
        // Encontra o valor do código de barras no atributo data-barcode do botão
        const barcode = button.getAttribute('data-barcode');

        // Cria um elemento temporário para armazenar o texto a ser copiado
        const tempInput = document.createElement('textarea');
        tempInput.value = barcode;
        document.body.appendChild(tempInput);

        // Seleciona o texto e o copia
        tempInput.select();
        document.execCommand('copy');
        document.body.removeChild(tempInput);

        // Feedback visual: muda o texto do botão temporariamente
        const buttonText = button.querySelector('.button-text');
        const originalText = buttonText.innerText;
        buttonText.innerText = 'Copiado!';

        // Retorna o texto original após 2 segundos
        setTimeout(() => {
            buttonText.innerText = originalText;
        }, 2000);
    }
</script>
