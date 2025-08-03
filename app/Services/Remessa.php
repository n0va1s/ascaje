<?php

namespace App\Services;

use App\Models\Associado;
use App\Models\Boleto;
use App\Models\PixCobranca;
use App\Services\Banco; // Mantém a classe Banco para a remessa 240
use App\Services\Cedente;
use App\Services\Sacado;
use App\Services\Remessa750Generator; // Nova classe para a remessa 750
use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Classe de serviço para centralizar a lógica de geração de arquivos de remessa.
 */
class Remessa
{
    private $logChannel = 'daily';

    /**
     * Lógica original para gerar o arquivo de remessa CNAB 240.
     *
     * @param array $dados
     * @return string
     * @throws Throwable
     */
    public function gerarRemessa240(array $dados): string
    {
        Log::channel($this->logChannel)->info("Iniciando a emissão de boletos... " . Carbon::now()->format('d-m-Y H:i:s'));

        // Acessa diretamente o array aninhado 'cedente' do arquivo de configuração
        $dadosCedente = Config::get('boleto.cedente');
        $cedente = new Cedente($dadosCedente);
        Log::channel($this->logChannel)->info("Dados do Cedente carregados com sucesso.");

        // Cria a instância da classe Banco com os dados do cedente
        $banco = new Banco([
            'agencia' => $cedente->getAgencia(),
            'carteira' => $cedente->getCarteira(),
            'conta' => $cedente->getConta(),
            'contaDv' => $cedente->getContaDv(),
            'codigoCliente' => $cedente->getCodigoCliente(),
            'beneficiario' => $cedente->toArray(),
        ]);
        Log::channel($this->logChannel)->info("Banco criado com sucesso.");

        // Busca os associados a serem processados
        $associados = isset($dados['idt_pessoa']) && $dados['idt_pessoa']
            ? Associado::with('pessoa')->where('idt_pessoa', $dados['idt_pessoa'])->get()
            : Associado::with('pessoa')->select('idt_pessoa', 'nom_pessoa', 'nom_apelido', 'dat_associacao')->get();

        Log::channel($this->logChannel)->info("Associado(s) selecionado(s) para emissão: " . $associados->count());

        // Define o período de geração dos boletos
        $mesesParaGerar = (isset($dados['tipo_emissao']) && $dados['tipo_emissao'] === 'ano')
            ? array_map(fn($i) => str_pad($i, 2, '0', STR_PAD_LEFT), range(1, 12))
            : [Carbon::now()->format('m')];
        $anoAtual = Carbon::now()->year;

        Log::channel($this->logChannel)->info("Período de emissão definido: " . (isset($dados['tipo_emissao']) && $dados['tipo_emissao'] === 'ano' ? 'Anual' : 'Mensal'));

        $boletosGeradosCount = 0;
        $errosSacado = [];

        // Loop para gerar boletos e adicioná-los à remessa
        foreach ($associados as $associado) {
            Log::channel($this->logChannel)->info("Processando associado: {$associado->idt_pessoa}");

            try {
                // Prepara os dados do sacado
                $sacado = new Sacado([
                    'nome' => $associado->pessoa->nom_pessoa,
                    'endereco' => $associado->pessoa->des_endereco,
                    'cep' => $associado->pessoa->cep_endereco,
                    'uf' => $associado->pessoa->uf_endereco,
                    'cidade' => $associado->pessoa->cid_endereco,
                    'documento' => $associado->pessoa->num_cpf_cnpj,
                ]);
            } catch (\InvalidArgumentException $e) {
                $errosSacado[] = "Associado ID {$associado->idt_pessoa}: " . $e->getMessage();
                Log::channel($this->logChannel)->error("-> Erro ao carregar dados do sacado para {$associado->pessoa->nom_pessoa}: " . $e->getMessage());
                continue;
            }

            foreach ($mesesParaGerar as $mes) {
                $dataVencimento = Carbon::createFromDate($anoAtual, (int)$mes, 10)->format('Y-m-d');
                $numeroDocumento = $anoAtual . $mes . $associado->idt_pessoa;
                $numeroBoleto = $associado->idt_pessoa;

                Log::channel($this->logChannel)->info("-> Gerando boleto para o mês {$mes}/{$anoAtual}...");

                // Cria e salva o boleto no banco de dados e adiciona à remessa
                $boleto = Boleto::create([
                    'idt_pessoa' => $associado->idt_pessoa,
                    'logo' => null,
                    'dataVencimento' => $dataVencimento,
                    'valor' => 40.00,
                    'multa' => 4.00,
                    'juros' => 1.00,
                    'numero' => $numeroBoleto,
                    'numeroDocumento' => $numeroDocumento,
                    'pagador' => $sacado->toArray(),
                    'beneficiario' => $cedente->toArray(),
                    'carteira' => $cedente->getCarteira(),
                    'agencia' => $cedente->getAgencia(),
                    'conta' => $cedente->getConta(),
                    'descricaoDemonstrativo' => ["Contribuição mensal da ASCAJE - Ref. " . $mes . "/" . $anoAtual],
                    'instrucoes' => ['Após o vencimento haverá multa e juros'],
                ]);

                $banco->add($boleto);
                $boletosGeradosCount++;
                Log::channel($this->logChannel)->info("-> Boleto gerado e adicionado à remessa.");
            }
        }

        $caminhoArquivo = $banco->save();

        Log::channel($this->logChannel)->info("Arquivo de remessa gerado com sucesso em: {$caminhoArquivo}. Total de boletos: {$boletosGeradosCount}.");

        // Prepara a mensagem de sucesso
        $mensagem = "Arquivo de remessa gerado com sucesso com " . $boletosGeradosCount . " boletos.";
        if (!empty($errosSacado)) {
            $mensagem .= " Alguns associados tiveram erros nos dados do sacado: " . implode('; ', $errosSacado);
        }

        return $mensagem;
    }

    /**
     * Lógica para gerar o arquivo de remessa CNAB 750 para Pix.
     *
     * @param array $dados
     * @return string
     * @throws Throwable
     */
    public function gerarRemessa750(array $dados): string
    {
        Log::channel($this->logChannel)->info("Iniciando a emissão de cobranças Pix... " . Carbon::now()->format('d-m-Y H:i:s'));

        $dadosCedente = Config::get('pix.cedente');
        $cedente = new Cedente($dadosCedente);
        Log::channel($this->logChannel)->info("Dados do Cedente (Pix) carregados com sucesso.");

        // Cria a instância do gerador de remessa para CNAB 750
        $remessaGenerator = new Remessa750Generator([
            'agencia' => $cedente->getAgencia(),
            'conta' => $cedente->getConta(),
            'cnpj' => $cedente->getCnpj(),
            'nomeEmpresa' => $cedente->getNome(),
            'chavePix' => $cedente->getChavePix(),
        ]);
        Log::channel($this->logChannel)->info("Gerador de remessa CNAB 750 criado com sucesso.");

        $associados = isset($dados['idt_pessoa']) && $dados['idt_pessoa']
            ? Associado::with('pessoa')->where('idt_pessoa', $dados['idt_pessoa'])->get()
            : Associado::with('pessoa')->select('idt_pessoa', 'nom_pessoa', 'nom_apelido', 'dat_associacao')->get();

        Log::channel($this->logChannel)->info("Associado(s) selecionado(s) para emissão de Pix: " . $associados->count());

        $mesesParaGerar = (isset($dados['tipo_emissao']) && $dados['tipo_emissao'] === 'ano')
            ? array_map(fn($i) => str_pad($i, 2, '0', STR_PAD_LEFT), range(1, 12))
            : [Carbon::now()->format('m')];
        $anoAtual = Carbon::now()->year;

        Log::channel($this->logChannel)->info("Período de emissão definido: " . (isset($dados['tipo_emissao']) && $dados['tipo_emissao'] === 'ano' ? 'Anual' : 'Mensal'));

        $cobrancasGeradasCount = 0;
        $errosSacado = [];

        foreach ($associados as $associado) {
            Log::channel($this->logChannel)->info("Processando associado: {$associado->idt_pessoa}");

            try {
                $sacado = new Sacado([
                    'nome' => $associado->pessoa->nom_pessoa,
                    'endereco' => $associado->pessoa->des_endereco,
                    'cep' => $associado->pessoa->cep_endereco,
                    'uf' => $associado->pessoa->uf_endereco,
                    'cidade' => $associado->pessoa->cid_endereco,
                    'documento' => $associado->pessoa->num_cpf_cnpj,
                ]);
            } catch (\InvalidArgumentException $e) {
                $errosSacado[] = "Associado ID {$associado->idt_pessoa}: " . $e->getMessage();
                Log::channel($this->logChannel)->error("-> Erro ao carregar dados do sacado para {$associado->pessoa->nom_pessoa}: " . $e->getMessage());
                continue;
            }

            foreach ($mesesParaGerar as $mes) {
                $dataVencimento = Carbon::createFromDate($anoAtual, (int)$mes, 10)->format('Y-m-d');
                $txid = 'TX' . uniqid($anoAtual . $mes . $associado->idt_pessoa, true);
                $valor = 40.00;

                Log::channel($this->logChannel)->info("-> Gerando cobrança Pix para o mês {$mes}/{$anoAtual} com txid: {$txid}...");

                $pixCobranca = PixCobranca::create([
                    'idt_pessoa' => $associado->idt_pessoa,
                    'txid' => $txid,
                    'chave_pix' => $cedente->getChavePix(),
                    'valor_original' => $valor,
                    'data_vencimento' => $dataVencimento,
                    'pagador' => $sacado->toArray(),
                    'beneficiario' => $cedente->toArray(),
                    'descricao' => "Contribuição mensal da ASCAJE - Ref. " . $mes . "/" . $anoAtual,
                    'status' => 'Pendente',
                ]);

                $remessaGenerator->addCobranca($pixCobranca);
                $cobrancasGeradasCount++;
                Log::channel($this->logChannel)->info("-> Cobrança Pix gerada e adicionada à remessa.");
            }
        }

        $caminhoArquivo = $remessaGenerator->save();

        Log::channel($this->logChannel)->info("Arquivo de remessa CNAB 750 gerado com sucesso em: {$caminhoArquivo}. Total de cobranças: {$cobrancasGeradasCount}.");

        $mensagem = "Arquivo de remessa CNAB 750 gerado com sucesso com " . $cobrancasGeradasCount . " cobranças Pix.";
        if (!empty($errosSacado)) {
            $mensagem .= " Alguns associados tiveram erros nos dados do sacado: " . implode('; ', $errosSacado);
        }

        return $mensagem;
    }
}
