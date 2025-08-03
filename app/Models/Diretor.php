<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Diretor extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'diretor';
    protected $primaryKey = 'idt_pessoa';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'idt_pessoa',
        'dat_inicio',
        'dat_termino',
        'med_ata_posse',
    ];

    protected $casts = [
        'dat_inicio' => 'date',
        'dat_termino' => 'date',
    ];

    /**
     * Get the Pessoa that is the Diretor.
     */
    public function pessoa(): BelongsTo
    {
        return $this->belongsTo(Pessoa::class, 'idt_pessoa', 'idt_pessoa');
    }
}
