<?php

namespace App\Services;

use InvalidArgumentException;

class Cedente
{
    private string $nome;
    private string $endereco;
    private string $cep;
    private string $uf;
    private string $cidade;
    private string $documento;
    private int $agencia;
    private string $carteira;
    private int $conta;
    private int $contaDv;
    private string $codigoCliente;

    /**
     * Construtor da classe Cedente.
     *
     * @param array $data Um array associativo com os dados do cedente.
     * @throws InvalidArgumentException Se algum dado obrigatório estiver faltando.
     */
    public function __construct(array $data)
    {
        $campos = ['nome', 'endereco', 'cep', 'uf', 'cidade', 'documento', 'agencia', 'carteira', 'conta', 'contaDv', 'codigoCliente'];

        foreach ($campos as $campo) {
            if (!isset($data[$campo]) || (is_string($data[$campo]) && trim($data[$campo]) === '')) {
                throw new InvalidArgumentException("O campo '{$campo}' é obrigatório para o Cedente.");
            }
            $this->{$campo} = $data[$campo];
        }
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getEndereco(): string
    {
        return $this->endereco;
    }

    public function getCep(): string
    {
        return $this->cep;
    }

    public function getUf(): string
    {
        return $this->uf;
    }

    public function getCidade(): string
    {
        return $this->cidade;
    }

    public function getDocumento(): string
    {
        return $this->documento;
    }

    public function getAgencia(): int
    {
        return $this->agencia;
    }

    public function getCarteira(): string
    {
        return $this->carteira;
    }

    public function getConta(): int
    {
        return $this->conta;
    }

    public function getContaDv(): int
    {
        return $this->contaDv;
    }

    public function getCodigoCliente(): string
    {
        return $this->codigoCliente;
    }

    /**
     * Converte o objeto Cedente para um array.
     * Útil para passar os dados para outras classes ou armazenar.
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'nome' => $this->nome,
            'endereco' => $this->endereco,
            'cep' => $this->cep,
            'uf' => $this->uf,
            'cidade' => $this->cidade,
            'documento' => $this->documento,
            'agencia' => $this->agencia,
            'carteira' => $this->carteira,
            'conta' => $this->conta,
            'contaDv' => $this->contaDv,
            'codigoCliente' => $this->codigoCliente,
        ];
    }
}
