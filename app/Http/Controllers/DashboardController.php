<?php

namespace App\Http\Controllers;

use App\Models\Associado;
use App\Models\Boleto;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Exibe a página principal do dashboard com métricas e listas de dados.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $qtdAssociados = Associado::count();

        // Boletos em aberto são aqueles com deleted_at = null
        // O `count()` em um modelo que usa SoftDeletes já ignora os "deletados" por padrão.
        $qtdBoletosAbertos = Boleto::count();

        // Boletos pagos são aqueles com deleted_at preenchido.
        $qtdPagamentosPix = 0;

        // Lista de boletos em aberto para a tabela, ordenados por vencimento.
        // O `get()` em um modelo que usa SoftDeletes também ignora os "deletados" por padrão.
        $proximosPagamentos = Boleto::with('associado')
            ->orderBy('dataVencimento', 'asc')
            ->paginate(20);

        return view('dashboard', compact(
            'qtdAssociados',
            'qtdBoletosAbertos',
            'qtdPagamentosPix',
            'proximosPagamentos'
        ));
    }
}
