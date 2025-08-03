<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pessoa extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pessoa';
    protected $primaryKey = 'idt_pessoa';

    protected $fillable = [
        'idt_usuario',
        'idt_parceiro',
        'nom_pessoa',
        'nom_apelido',
        'num_cpf_cnpj',
        'tel_pessoa',
        'dat_nascimento',
        'des_endereco',
        'eml_pessoa',
        'tip_genero',
        'med_foto',
        'ind_consentimento',
        'ind_inadimplente',
    ];

    protected $casts = [
        'dat_nascimento' => 'date',
        'ind_consentimento' => 'boolean',
        'ind_inadimplente' => 'boolean',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'idt_usuario', 'id');
    }

    public function parceiro(): BelongsTo
    {
        return $this->belongsTo(Pessoa::class, 'idt_parceiro', 'idt_pessoa');
    }

    public function associado(): HasOne
    {
        return $this->hasOne(Associado::class, 'idt_pessoa', 'idt_pessoa');
    }

    public function diretor(): HasOne
    {
        return $this->hasOne(Diretor::class, 'idt_pessoa', 'idt_pessoa');
    }

    public function foto()
    {
        return $this->med_foto;
    }
}
