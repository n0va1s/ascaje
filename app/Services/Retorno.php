<?php

namespace App\Services;

use App\Models\Boleto;
use App\Models\PixCobranca;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Classe de serviço para centralizar a lógica de processamento de arquivos de retorno.
 */
class Retorno
{
    private $logChannel = 'daily';

    /**
     * Lógica para processar o arquivo de retorno CNAB 750.
     *
     * @param Request $request
     * @return string
     * @throws Throwable
     */
    public function processarRetorno(Request $request): string
    {
        Log::channel($this->logChannel)->info("Iniciando processamento de arquivo de retorno...");

        // 1. Validação do arquivo:
        $request->validate([
            'file' => 'required|mimes:txt,ret|max:10240',
        ]);

        $file = $request->file('file');
        $filePath = $file->getRealPath();
        $cobrancasAtualizadas = 0;

        // As regras de negócio e de parsing do arquivo permanecem aqui
        $contents = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($contents as $line) {
            $tipoRegistro = substr($line, 0, 1);

            // De acordo com o manual CNAB 750 para Pix
            if ($tipoRegistro === '1') {
                $txid = trim(substr($line, 80, 77)); // Exemplo de campo, ajuste conforme o manual
                $statusPagamento = trim(substr($line, 157, 2)); // Exemplo de campo (código de status)

                if ($statusPagamento === '06') { // '06' = Pago, conforme a lógica anterior
                    $cobranca = PixCobranca::where('txid', $txid)->first();

                    if ($cobranca && $cobranca->status !== 'Pago') {
                        $cobranca->status = 'Pago';
                        $cobranca->data_pagamento = now();
                        $cobranca->save();
                        $cobrancasAtualizadas++;
                    }
                }
            }
        }

        $fileName = 'retorno_' . date('Ymd_His') . '_' . $file->getClientOriginalName();
        Storage::disk('local')->put('cnab/processados/' . $fileName, File::get($filePath));

        $mensagem = "Processamento do arquivo de retorno CNAB 750 concluído. $cobrancasAtualizadas cobranças foram atualizadas.";
        Log::channel($this->logChannel)->info($mensagem);

        return $mensagem;
    }

    /**
     * Lógica para processar o arquivo de extrato bancário (ex: CSV).
     *
     * @param Request $request
     * @return string
     * @throws Throwable
     */
    public function processarExtrato(Request $request): string
    {
        Log::channel($this->logChannel)->info("Iniciando processamento de extrato bancário...");

        // 1. Validação do arquivo:
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:10240',
        ]);

        $file = $request->file('file');
        $filePath = $file->getRealPath();
        $boletosAtualizados = 0;

        // As regras de negócio e de parsing do arquivo permanecem aqui
        $handle = fopen($filePath, 'r');

        while (($data = fgetcsv($handle, 1000, ';')) !== FALSE) {
            $dataPagamento = $data[0] ?? null;
            $valorPago = str_replace(',', '.', $data[1] ?? '0');
            $descricao = $data[2] ?? '';

            // Lógica para encontrar e atualizar o boleto no banco de dados.
            $boleto = Boleto::where('valor', $valorPago)
                ->where('data_vencimento', '<=', $dataPagamento)
                ->where('status', 'Pendente')
                ->first();

            if ($boleto) {
                $boleto->status = 'Pago';
                $boleto->data_pagamento = $dataPagamento;
                $boleto->save();
                $boletosAtualizados++;
            }
        }

        fclose($handle);

        $mensagem = "Processamento do extrato bancário concluído. $boletosAtualizados boletos foram atualizados.";
        Log::channel($this->logChannel)->info($mensagem);

        return $mensagem;
    }
}
