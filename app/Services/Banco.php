<?php

namespace App\Services;

use App\Models\Boleto;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log; // Importação adicionada

/**
 * Classe para gerar o arquivo de remessa CNAB240.
 * Refatorada para seguir o padrão do Banco do Brasil.
 */
class Banco
{
    private const BANCO_CODIGO = '001';
    private const TAMANHO_REGISTRO = 240;

    protected array $config;
    protected Collection $boletos;
    protected string $convenio;

    public function __construct(array $config)
    {
        $this->config = $config;
        $this->boletos = new Collection();
        $this->convenio = str_pad($this->config['codigoCliente'], 9, '0', STR_PAD_LEFT);
    }

    public function add(Boleto $boleto)
    {
        $this->boletos->push($boleto);
    }

    /**
     * Gera e salva o arquivo de remessa CNAB240.
     *
     * @param string $disk
     * @param string|null $fileName
     * @param string $directory
     * @return string O caminho completo do arquivo salvo.
     * @throws \Exception
     */
    public function save(string $disk = 'local', ?string $fileName = null, string $directory = 'remessas'): string
    {
        Log::info("Iniciando a geração do arquivo de remessa CNAB240...");

        $remessaContentLines = [];
        $lote = 1;
        $registroDetalheCount = 0;

        // 1. Header do Arquivo (Registro 0)
        $remessaContentLines[] = $this->generateHeaderArquivo();

        // 2. Header do Lote (Registro 1)
        $remessaContentLines[] = $this->generateHeaderLote($lote);

        // 3. Segmentos P e Q (Registros 3) para cada boleto
        foreach ($this->boletos as $boleto) {
            $registroDetalheCount++;
            $remessaContentLines[] = $this->generateDetalheSegmentoP($boleto, $lote, $registroDetalheCount);

            $registroDetalheCount++;
            $remessaContentLines[] = $this->generateDetalheSegmentoQ($boleto, $lote, $registroDetalheCount);
        }

        // 4. Trailer do Lote (Registro 5)
        $remessaContentLines[] = $this->generateTrailerLote($lote, $registroDetalheCount);

        // 5. Trailer do Arquivo (Registro 9)
        $remessaContentLines[] = $this->generateTrailerArquivo($lote, $registroDetalheCount);

        $fileContent = implode("\r\n", $remessaContentLines);

        // Lógica de Salvamento do Arquivo
        $fileNameToUse = $fileName ?? $this->generateFileName();
        $filePath = $directory . '/' . $fileNameToUse;

        Log::info("Conteúdo do arquivo gerado. Tamanho: " . strlen($fileContent) . " bytes.");
        Log::info("Tentando salvar o arquivo em: " . Storage::disk($disk)->path($filePath));

        try {
            Storage::disk($disk)->put($filePath, $fileContent);
            Log::info("Arquivo salvo com sucesso!");
        } catch (\Exception $e) {
            Log::error("Erro ao salvar o arquivo de remessa: " . $e->getMessage());
            throw new \Exception("Erro ao salvar o arquivo de remessa CNAB240: " . $e->getMessage(), 0, $e);
        }

        return Storage::disk($disk)->path($filePath);
    }

    /**
     * Gera o Header do Arquivo (Registro 0).
     */
    protected function generateHeaderArquivo(): string
    {
        $header = '';
        $dataHora = Carbon::now();
        $inscricaoTipo = '2'; // 1=CPF, 2=CNPJ
        $inscricaoNumero = str_pad(preg_replace('/[^0-9]/', '', $this->config['beneficiario']['documento']), 14, '0', STR_PAD_LEFT);
        $nomeBeneficiario = str_pad($this->config['beneficiario']['nome'], 30, ' ', STR_PAD_RIGHT);

        $header .= self::BANCO_CODIGO; // 01-03: Código do Banco
        $header .= '0000';             // 04-07: Lote de Serviço (0000)
        $header .= '0';                // 08-08: Tipo de Registro (0)
        $header .= str_pad('', 9, ' '); // 09-17: Uso Exclusivo FEBRABAN/CNAB
        $header .= $inscricaoTipo;     // 18-18: Tipo de Inscrição da Empresa
        $header .= $inscricaoNumero;   // 19-32: Número de Inscrição da Empresa
        $header .= $this->convenio;    // 33-52: Código do Convênio no Banco
        $header .= str_pad($this->config['agencia'], 5, '0', STR_PAD_LEFT); // 53-57: Agência
        $header .= str_pad($this->config['conta'], 12, '0', STR_PAD_LEFT); // 58-69: Número da Conta Corrente
        $header .= str_pad($this->config['contaDv'], 1, '0', STR_PAD_LEFT); // 70-70: DV da Conta
        $header .= str_pad('', 1, ' '); // 71-71: DV Agência/Conta (Branco)
        $header .= $nomeBeneficiario;  // 72-101: Nome da Empresa
        $header .= str_pad('BANCO DO BRASIL', 30, ' ', STR_PAD_RIGHT); // 102-131: Nome do Banco
        $header .= str_pad('', 10, ' '); // 132-141: Uso Exclusivo FEBRABAN/CNAB
        $header .= $dataHora->format('dmY'); // 142-149: Data de Geração
        $header .= $dataHora->format('His'); // 150-155: Hora de Geração
        $header .= str_pad('', 9, ' '); // 156-161: Número Sequencial do Arquivo
        $header .= str_pad('', 29, ' '); // 162-200: Uso Exclusivo FEBRABAN/CNAB
        $header .= str_pad('', 20, ' '); // 201-220: Versão do Layout
        $header .= str_pad('', 20, ' '); // 221-240: Uso Exclusivo FEBRABAN/CNAB

        return $header;
    }

    /**
     * Gera o Header do Lote (Registro 1).
     */
    protected function generateHeaderLote(int $lote): string
    {
        $headerLote = '';
        $data = Carbon::now();
        $inscricaoTipo = '1'; // 1=CPF, 2=CNPJ
        $inscricaoNumero = str_pad(preg_replace('/[^0-9]/', '', $this->config['beneficiario']['documento']), 14, '0', STR_PAD_LEFT);
        $nomeBeneficiario = str_pad($this->config['beneficiario']['nome'], 30, ' ', STR_PAD_RIGHT);

        $headerLote .= self::BANCO_CODIGO; // 01-03: Código do Banco
        $headerLote .= str_pad($lote, 4, '0', STR_PAD_LEFT); // 04-07: Lote de Serviço
        $headerLote .= '1';                 // 08-08: Tipo de Registro (1)
        $headerLote .= 'C';                 // 09-09: Tipo de Operação
        $headerLote .= '98';                // 10-11: Tipo de Serviço (Pagamentos diversos)
        $headerLote .= str_pad('', 2, ' '); // 12-13: Uso Exclusivo FEBRABAN/CNAB
        $headerLote .= '040';               // 14-16: Versão do Layout do Lote
        $headerLote .= str_pad('', 1, ' '); // 17-17: Uso Exclusivo FEBRABAN/CNAB
        $headerLote .= $inscricaoTipo;      // 18-18: Tipo de Inscrição da Empresa
        $headerLote .= $inscricaoNumero;    // 19-32: Número de Inscrição da Empresa
        $headerLote .= $this->convenio;     // 33-52: Código do Convênio no Banco
        $headerLote .= str_pad($this->config['agencia'], 5, '0', STR_PAD_LEFT); // 53-57: Agência
        $headerLote .= str_pad($this->config['conta'], 12, '0', STR_PAD_LEFT); // 58-69: Número da Conta Corrente
        $headerLote .= str_pad($this->config['contaDv'], 1, '0', STR_PAD_LEFT); // 70-70: DV da Conta
        $headerLote .= str_pad('', 1, ' '); // 71-71: DV Agência/Conta (Branco)
        $headerLote .= $nomeBeneficiario;   // 72-101: Nome da Empresa
        $headerLote .= str_pad('MENSAGEM A SER IMPRESSA NO EXTRATO', 40, ' ', STR_PAD_RIGHT); // 102-141: Mensagem (Opcional)
        $headerLote .= str_pad(1, 8, '0', STR_PAD_LEFT); // 142-149: Número da Remessa
        $headerLote .= $data->format('dmY'); // 150-157: Data de Gravação
        $headerLote .= str_pad('', 8, ' '); // 158-165: Data do Crédito (Branco)
        $headerLote .= str_pad('', 33, ' '); // 166-200: Uso Exclusivo FEBRABAN/CNAB
        $headerLote .= str_pad('', 20, ' '); // 201-220: Versão do Layout
        $headerLote .= str_pad('', 20, ' '); // 221-240: Uso Exclusivo FEBRABAN/CNAB

        return $headerLote;
    }

    /**
     * Gera o Segmento P de Detalhe (Registro 3).
     */
    protected function generateDetalheSegmentoP(Boleto $boleto, int $lote, int $registroDetalhe): string
    {
        $segmentoP = '';
        $inscricaoTipoPagador = '1'; // 1=CPF, 2=CNPJ
        $inscricaoNumeroPagador = str_pad(preg_replace('/[^0-9]/', '', $boleto->pagador['documento']), 14, '0', STR_PAD_LEFT);
        $pagadorNome = str_pad(substr($boleto->pagador['nome'], 0, 30), 30, ' ', STR_PAD_RIGHT);
        $dataVencimento = Carbon::parse($boleto->dataVencimento)->format('dmY');
        $valor = str_pad(number_format($boleto->valor, 2, '', ''), 15, '0', STR_PAD_LEFT);
        $agencia = str_pad($boleto->agencia, 5, '0', STR_PAD_LEFT);
        $conta = str_pad($boleto->conta, 12, '0', STR_PAD_LEFT);
        $dvConta = str_pad($boleto->beneficiario['contaDv'], 1, '0', STR_PAD_LEFT);
        $nossoNumero = str_pad($boleto->numero, 20, ' ', STR_PAD_RIGHT);
        $numeroDocumento = str_pad($boleto->numeroDocumento, 15, ' ', STR_PAD_RIGHT);
        $emissao = Carbon::now()->format('dmY');

        $segmentoP .= self::BANCO_CODIGO; // 01-03: Código do Banco
        $segmentoP .= str_pad($lote, 4, '0', STR_PAD_LEFT); // 04-07: Lote de Serviço
        $segmentoP .= '3';                 // 08-08: Tipo de Registro (3)
        $segmentoP .= str_pad($registroDetalhe, 5, '0', STR_PAD_LEFT); // 09-13: Nº Sequencial do Registro no Lote
        $segmentoP .= 'P';                 // 14-14: Cód. Segmento do Registro Detalhe
        $segmentoP .= str_pad('', 1, ' '); // 15-15: Uso Exclusivo FEBRABAN/CNAB
        $segmentoP .= '01';                // 16-17: Cód. Movimento
        $segmentoP .= str_pad('', 14, ' '); // 18-31: Cód. da Empresa no Banco
        $segmentoP .= $nossoNumero;        // 32-56: Nosso Número / Identificação do Título
        $segmentoP .= '1';                 // 57-57: Carteira de Cobrança
        $segmentoP .= '1';                 // 58-58: Modalidade (Simples/Vinculada)
        $segmentoP .= '02';                // 59-60: Forma de Cadastro (Com ou Sem Cadastro)
        $segmentoP .= '1';                 // 61-61: Tipo de Documento (1=DM)
        $segmentoP .= 'N';                 // 62-62: Identificação da Emissão
        $segmentoP .= 'S';                 // 63-63: Identificação da Distribuição
        $segmentoP .= '00';                // 64-64: Tipo de Protesto
        $segmentoP .= '0';                 // 65-65: Tipo de Juros (0=Simples)
        $segmentoP .= '00';                // 66-67: Tipo de Multa (0=Simples)
        $segmentoP .= $numeroDocumento;    // 68-82: Identificação do Título na Empresa
        $segmentoP .= $dataVencimento;     // 83-90: Data de Vencimento
        $segmentoP .= $valor;              // 91-105: Valor do Título
        $segmentoP .= $agencia;            // 106-110: Agência Cobradora
        $segmentoP .= str_pad('', 1, ' ');  // 111-111: DV Agência Cobradora
        $segmentoP .= '09';                // 112-113: Espécie do Título (09=Recibo)
        $segmentoP .= 'N';                 // 114-114: Aceite (N=Não)
        $segmentoP .= $emissao;            // 115-122: Data de Emissão
        $segmentoP .= '10';                // 123-124: Código do Juros de Mora (10=Juros por dia)
        $segmentoP .= '00000000';          // 125-132: Data Juros
        $segmentoP .= str_pad(number_format($boleto->juros, 2, '', ''), 15, '0', STR_PAD_LEFT); // 133-147: Valor Juros
        $segmentoP .= '00';                // 148-148: Código Multa (00=Sem Multa)
        $segmentoP .= '00000000';          // 149-156: Data Multa
        $segmentoP .= str_pad(number_format($boleto->multa, 2, '', ''), 15, '0', STR_PAD_LEFT); // 157-171: Valor Multa
        $segmentoP .= str_pad('', 1, ' ');  // 172-172: Uso Exclusivo FEBRABAN/CNAB
        $segmentoP .= str_pad('', 2, ' ');  // 173-174: Tipo de Pagamento
        $segmentoP .= str_pad('', 1, ' ');  // 175-175: Código de Protesto
        $segmentoP .= str_pad('', 1, ' ');  // 176-176: Código Baixa/Devolução
        $segmentoP .= '0';                 // 177-177: Código de Título
        $segmentoP .= '000';               // 178-180: Cód. Baixa / Devolução
        $segmentoP .= '0';                 // 181-181: Tipo de Impressão
        $segmentoP .= str_pad('', 4, ' ');  // 182-185: Cód. da Baixa/Devolução
        $segmentoP .= str_pad('', 25, ' '); // 186-210: Uso Exclusivo FEBRABAN/CNAB
        $segmentoP .= str_pad('', 20, ' '); // 211-230: Uso Exclusivo FEBRABAN/CNAB
        $segmentoP .= '0';                 // 231-231: Cód. do Convênio
        $segmentoP .= str_pad('', 9, ' ');  // 232-240: Uso Exclusivo FEBRABAN/CNAB

        return $segmentoP;
    }

    /**
     * Gera o Segmento Q de Detalhe (Registro 3).
     */
    protected function generateDetalheSegmentoQ(Boleto $boleto, int $lote, int $registroDetalhe): string
    {
        $segmentoQ = '';
        $inscricaoTipoPagador = '1'; // 1=CPF, 2=CNPJ
        $inscricaoNumeroPagador = str_pad(preg_replace('/[^0-9]/', '', $boleto->pagador['documento']), 14, '0', STR_PAD_LEFT);
        $pagadorNome = str_pad(substr($boleto->pagador['nome'], 0, 40), 40, ' ', STR_PAD_RIGHT);
        $pagadorEndereco = str_pad(substr($boleto->pagador['endereco'], 0, 40), 40, ' ', STR_PAD_RIGHT);
        $pagadorBairro = str_pad('CENTRO', 15, ' ', STR_PAD_RIGHT); // Bairro deve ser preenchido
        $pagadorCep = str_pad(preg_replace('/[^0-9]/', '', $boleto->pagador['cep']), 8, '0', STR_PAD_LEFT);
        $pagadorCidade = str_pad(substr($boleto->pagador['cidade'], 0, 15), 15, ' ', STR_PAD_RIGHT);
        $pagadorUf = str_pad($boleto->pagador['uf'], 2, ' ', STR_PAD_RIGHT);

        $segmentoQ .= self::BANCO_CODIGO; // 01-03: Código do Banco
        $segmentoQ .= str_pad($lote, 4, '0', STR_PAD_LEFT); // 04-07: Lote de Serviço
        $segmentoQ .= '3';                 // 08-08: Tipo de Registro (3)
        $segmentoQ .= str_pad($registroDetalhe, 5, '0', STR_PAD_LEFT); // 09-13: Nº Sequencial do Registro no Lote
        $segmentoQ .= 'Q';                 // 14-14: Cód. Segmento do Registro Detalhe
        $segmentoQ .= str_pad('', 1, ' '); // 15-15: Uso Exclusivo FEBRABAN/CNAB
        $segmentoQ .= '01';                // 16-17: Cód. Movimento
        $segmentoQ .= $inscricaoTipoPagador; // 18-18: Tipo de Inscrição Pagador
        $segmentoQ .= $inscricaoNumeroPagador; // 19-32: Número de Inscrição Pagador
        $segmentoQ .= $pagadorNome;         // 33-72: Nome do Pagador
        $segmentoQ .= $pagadorEndereco;     // 73-112: Endereço do Pagador
        $segmentoQ .= $pagadorBairro;       // 113-127: Bairro do Pagador
        $segmentoQ .= $pagadorCep;          // 128-135: CEP, Suffix CEP
        $segmentoQ .= $pagadorCidade;       // 136-150: Cidade do Pagador
        $segmentoQ .= $pagadorUf;          // 151-152: UF do Pagador
        $segmentoQ .= str_pad('', 16, ' '); // 153-168: Uso Exclusivo FEBRABAN/CNAB
        $segmentoQ .= str_pad('', 25, ' '); // 169-193: Nome do Avalista
        $segmentoQ .= str_pad('', 1, ' ');  // 194-194: Tipo de Inscrição do Avalista
        $segmentoQ .= str_pad('', 14, ' '); // 195-208: Número de Inscrição do Avalista
        $segmentoQ .= str_pad('', 32, ' '); // 209-240: Uso Exclusivo FEBRABAN/CNAB

        return $segmentoQ;
    }

    /**
     * Gera o Trailer do Lote (Registro 5).
     */
    protected function generateTrailerLote(int $lote, int $registroDetalheCount): string
    {
        $trailerLote = '';
        $trailerLote .= self::BANCO_CODIGO; // 01-03: Código do Banco
        $trailerLote .= str_pad($lote, 4, '0', STR_PAD_LEFT); // 04-07: Lote de Serviço
        $trailerLote .= '5';                 // 08-08: Tipo de Registro (5)
        $trailerLote .= str_pad('', 9, ' '); // 09-17: Uso Exclusivo FEBRABAN/CNAB
        $trailerLote .= str_pad($registroDetalheCount + 2, 6, '0', STR_PAD_LEFT); // 18-23: Quantidade de Registros no Lote
        $trailerLote .= str_pad('', 217, ' '); // 24-240: Uso Exclusivo FEBRABAN/CNAB

        return $trailerLote;
    }

    /**
     * Gera o Trailer do Arquivo (Registro 9).
     */
    protected function generateTrailerArquivo(int $lotesCount, int $registrosDetalheCount): string
    {
        $trailerArquivo = '';
        $totalLotes = str_pad($lotesCount, 6, '0', STR_PAD_LEFT);
        $totalRegistros = str_pad($registrosDetalheCount + 4, 6, '0', STR_PAD_LEFT); // 2 Headers + 2 Trailers + n Detalhes

        $trailerArquivo .= self::BANCO_CODIGO; // 01-03: Código do Banco
        $trailerArquivo .= '9999';             // 04-07: Lote de Serviço (9999)
        $trailerArquivo .= '9';                // 08-08: Tipo de Registro (9)
        $trailerArquivo .= str_pad('', 9, ' '); // 09-17: Uso Exclusivo FEBRABAN/CNAB
        $trailerArquivo .= $totalLotes;        // 18-23: Quantidade de Lotes
        $trailerArquivo .= $totalRegistros;    // 24-29: Quantidade de Registros
        $trailerArquivo .= str_pad('', 211, ' '); // 30-240: Uso Exclusivo FEBRABAN/CNAB

        return $trailerArquivo;
    }

    /**
     * Gera um nome de arquivo padrão para a remessa.
     */
    protected function generateFileName(): string
    {
        $anoAtual = Carbon::now()->format('Y');
        $mesAtual = Carbon::now()->format('m');
        $beneficiarioNome = str_replace([' ', '/', '\\', '.', ','], '_', $this->config['beneficiario']['nome'] ?? 'banco');
        return "remessa_{$beneficiarioNome}_{$anoAtual}_{$mesAtual}_" . Carbon::now()->format('His') . ".rem";
    }
}
