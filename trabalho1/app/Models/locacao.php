<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Locacao extends Model
{
    use HasFactory;

    protected $table = 'locacoes';

    protected $fillable = [
        'filme_id',
        'cliente_id',
        'data_locacao',
        'data_devolucao_prevista',
        'data_devolucao_real',
        'valor_total',
        'multa',
        'status'
    ];

    protected $casts = [
        'filme_id' => 'integer',
        'cliente_id' => 'integer',
        'data_locacao' => 'date',
        'data_devolucao_prevista' => 'date',
        'data_devolucao_real' => 'date',
        'valor_total' => 'decimal:2',
        'multa' => 'decimal:2'
    ];

    public function filme()
    {
        return $this->belongsTo(Filme::class);
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
