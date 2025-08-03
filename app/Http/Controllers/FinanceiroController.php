<?php

namespace App\Http\Controllers;

use App\Models\Associado;
use App\Services\Remessa;
use App\Services\Retorno;
use Illuminate\Http\Request;
use Throwable;

/**
 * Controller responsável pelas operações financeiras.
 * * Este controlador foi refatorado para delegar a lógica de negócio
 * para as classes de serviço, mantendo-se "magro" e focado.
 */
class FinanceiroController extends Controller
{
    private $remessa;
    private $retorno;

    /**
     * Construtor para injeção de dependência dos serviços.
     *
     * @param Remessa $remessaService
     * @param Retorno $retornoService
     */
    public function __construct(Remessa $remessa, Retorno $retorno)
    {
        $this->remessa = $remessa;
        $this->retorno = $retorno;
    }

    /**
     * Exibe a página principal com a lista de associados.
     */
    public function index()
    {
        $associados = Associado::with('pessoa')->select('idt_pessoa', 'nom_pessoa', 'nom_apelido', 'dat_associacao')->get();
        return view('financeiro.form', compact('associados'));
    }

    /**
     * Processa a requisição para gerar boletos e o arquivo de remessa CNAB 240.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function remessa240(Request $request)
    {
        try {
            $mensagem = $this->remessaService->gerarRemessa240($request->all());
            return redirect()->route('financeiro.index')->with('success', $mensagem);
        } catch (Throwable $e) {
            // A exceção já foi logada no serviço, aqui apenas tratamos a resposta.
            return redirect()->route('financeiro.index')->with('error', 'Erro ao gerar o arquivo de remessa. Verifique o log para mais detalhes.');
        }
    }

    /**
     * Gera um arquivo de remessa no padrão CNAB 750 para cobranças Pix.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function remessa750(Request $request)
    {
        try {
            $mensagem = $this->remessaService->gerarRemessa750($request->all());
            return redirect()->route('financeiro.index')->with('success', $mensagem);
        } catch (Throwable $e) {
            // A exceção já foi logada no serviço, aqui apenas tratamos a resposta.
            return redirect()->route('financeiro.index')->with('error', 'Erro ao gerar o arquivo de remessa CNAB 750. Verifique o log para mais detalhes.');
        }
    }

    /**
     * Processa um arquivo de retorno CNAB 750 (Pix) para dar baixa em cobranças.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function retorno(Request $request)
    {
        try {
            $mensagem = $this->retornoService->processarRetorno($request);
            return back()->with('success', $mensagem);
        } catch (Throwable $e) {
            // A exceção já foi logada no serviço, aqui apenas tratamos a resposta.
            return back()->with('error', 'Erro ao processar o arquivo de retorno. Verifique o log para mais detalhes.');
        }
    }

    /**
     * Processa um arquivo de extrato bancário (ex: CSV) para dar baixa em cobranças.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function extrato(Request $request)
    {
        try {
            $mensagem = $this->retornoService->processarExtrato($request);
            return back()->with('success', $mensagem);
        } catch (Throwable $e) {
            // A exceção já foi logada no serviço, aqui apenas tratamos a resposta.
            return back()->with('error', 'Erro ao processar o arquivo de extrato. Verifique o formato do arquivo.');
        }
    }
}
