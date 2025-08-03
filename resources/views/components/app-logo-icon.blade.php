<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" {{ $attributes }}
    class="w-12 h-12 text-gray-700 dark:text-gray-300">
    <!-- Linha de base para as colunas -->
    <rect x="25" y="75" width="50" height="5" rx="2" fill="currentColor" opacity="0.8" />

    <!-- Colunas hiperbólicas -->
    <path d="M 30 75 Q 50 20 70 75" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
    <path d="M 40 75 Q 50 30 60 75" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
    <path d="M 50 75 Q 50 25 50 75" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
    <path d="M 60 75 Q 50 30 40 75" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
    <path d="M 70 75 Q 50 20 30 75" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" />

    <!-- Coroa central do teto -->
    <circle cx="50" cy="20" r="5" fill="currentColor" />

</svg>
