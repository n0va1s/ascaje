<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoTema extends Model
{
    use HasFactory;

    protected $table = 'tipo_tema'; // Explicitly define table name
    protected $primaryKey = 'idt_tema'; // Explicitly define primary key

    protected $fillable = [
        'des_tema',
        'des_categoria',
    ];

    /**
     * Get the Contatos for the TipoTema.
     */
    public function contatos()
    {
        return $this->hasMany(Contato::class, 'idt_tema', 'idt_tema');
    }

    /**
     * Get the Noticias for the TipoTema.
     */
    public function noticias()
    {
        return $this->hasMany(Noticia::class, 'idt_tema', 'idt_tema');
    }
}