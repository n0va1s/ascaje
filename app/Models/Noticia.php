<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Noticia extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'noticia'; // Explicitly define table name
    protected $primaryKey = 'idt_noticia'; // Explicitly define primary key

    protected $fillable = [
        'idt_tema',
        'des_titulo',
        'txt_mensagem',
        'dat_noticia',
    ];

    protected $casts = [
        'dat_noticia' => 'date',
    ];

    /**
     * Get the TipoTema that the news belongs to.
     */
    public function tema()
    {
        return $this->belongsTo(TipoTema::class, 'idt_tema', 'idt_tema');
    }

    /**
     * Scope a query to search for news by title or message.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $search
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('des_titulo', 'like', '%' . $search . '%')
            ->orWhere('txt_mensagem', 'like', '%' . $search . '%');
    }
}
