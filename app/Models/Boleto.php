<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Boleto extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'boleto';
    protected $primaryKey = 'idt_boleto';

    protected $fillable = [
        'idt_pessoa',
        'logo',
        'dataVencimento',
        'valor',
        'multa',
        'juros',
        'numero',
        'numeroDocumento',
        'pagador',
        'beneficiario',
        'carteira',
        'agencia',
        'conta',
        'descricaoDemonstrativo',
        'instrucoes',
    ];

    protected $casts = [
        'dataVencimento' => 'date',
        'valor'          => 'float',
        'multa'          => 'float',
        'juros'          => 'float',
        'pagador'        => 'array',
        'beneficiario'   => 'array',
        'descricaoDemonstrativo' => 'array',
        'instrucoes'     => 'array',
    ];

    /**
     * Define a relação de um boleto com um associado.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function associado(): BelongsTo
    {
        // A chave estrangeira 'idt_pessoa' no modelo Boleto se relaciona
        // à chave primária 'idt_pessoa' no modelo Associado.
        return $this->belongsTo(Associado::class, 'idt_pessoa', 'idt_pessoa');
    }

    public function getDataVencimentoFormatada()
    {
        return $this->dataVencimento
            ? $this->dataVencimento->format('d/m/Y')
            : null;
    }
}
