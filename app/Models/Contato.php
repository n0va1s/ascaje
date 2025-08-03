<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contato extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'contato';
    protected $primaryKey = 'idt_contato';

    protected $fillable = [
        'dat_contato',
        'nom_contato',
        'eml_contato',
        'tel_contato',
        'txt_mensagem',
        'idt_tema',
    ];

    protected $casts = [
        'dat_contato' => 'date',
    ];

    /**
     * Get the TipoTema that the contact refers to.
     */
    public function tema()
    {
        return $this->belongsTo(TipoTema::class, 'idt_tema', 'idt_tema');
    }
}
