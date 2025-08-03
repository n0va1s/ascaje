<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Associado extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'associado';
    protected $primaryKey = 'idt_pessoa';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'idt_pessoa',
        'dat_associacao',
        'des_endereco',
        'num_endereco',
        'num_caixa_postal',
        'nom_chacara',
        'tip_entrada',
        'qtd_menores_18',
        'qtd_maiores_18',
        'qtd_idosos',
        'qtd_transporte_escolar',
        'qtd_transporte_publico',
        'qtd_veiculos',
        'qtd_gatos',
        'qtd_caes',
        'ind_producao',
        'tip_producao',
        'des_producao',
    ];

    protected $casts = [
        'dat_associacao' => 'date',
        'ind_producao' => 'boolean',
        'qtd_menores_18' => 'integer',
        'qtd_maiores_18' => 'integer',
        'qtd_idosos' => 'integer',
        'qtd_transporte_escolar' => 'integer',
        'qtd_transporte_publico' => 'integer',
        'qtd_veiculos' => 'integer',
        'qtd_gatos' => 'integer',
        'qtd_caes' => 'integer',
    ];

    /**
     * Get the Pessoa that owns the Senso record.
     */
    public function pessoa(): BelongsTo
    {
        return $this->belongsTo(Pessoa::class, 'idt_pessoa', 'idt_pessoa');
    }
}
