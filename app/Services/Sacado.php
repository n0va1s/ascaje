<?php

namespace App\Services;

class Sacado
{
    private string $nome;
    private string $endereco;
    private string $cep;
    private string $uf;
    private string $cidade;
    private string $documento; // CPF or CNPJ

    /**
     * Constructor for the Sacado class.
     *
     * @param array $data An associative array with the payee's (sacado) data.
     * @throws \InvalidArgumentException If any required data is missing.
     */
    public function __construct(array $data)
    {
        $campos = ['nome', 'endereco', 'cep', 'uf', 'cidade', 'documento'];

        foreach ($campos as $campo) {
            if (empty($data[$campo])) {
                throw new \InvalidArgumentException("O campo '{$campo}' é obrigatório para o Sacado.");
            }
            $this->{$campo} = $data[$campo];
        }
    }

    /**
     * Returns the payee's name.
     * @return string
     */
    public function getNome(): string
    {
        return $this->nome;
    }

    /**
     * Returns the payee's address.
     * @return string
     */
    public function getEndereco(): string
    {
        return $this->endereco;
    }

    /**
     * Returns the payee's CEP.
     * @return string
     */
    public function getCep(): string
    {
        return $this->cep;
    }

    /**
     * Returns the payee's state (UF).
     * @return string
     */
    public function getUf(): string
    {
        return $this->uf;
    }

    /**
     * Returns the payee's city.
     * @return string
     */
    public function getCidade(): string
    {
        return $this->cidade;
    }

    /**
     * Returns the payee's document (CPF/CNPJ).
     * @return string
     */
    public function getDocumento(): string
    {
        return $this->documento;
    }

    /**
     * Converts the Sacado object to an array.
     * Useful for passing data to other classes or for storage.
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'nome'      => $this->nome,
            'endereco'  => $this->endereco,
            'cep'       => $this->cep,
            'uf'        => $this->uf,
            'cidade'    => $this->cidade,
            'documento' => $this->documento,
        ];
    }
}
