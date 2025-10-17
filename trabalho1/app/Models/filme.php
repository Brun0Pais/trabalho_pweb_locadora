<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Filme extends Model
{
    use HasFactory;

    protected $table = 'filmes';

    protected $fillable = [
        'titulo',
        'sinopse',
        'ano_lancamento',
        'duracao',
        'classificacao',
        'diretor',
        'imagem',
        'categoria_id',
        'disponivel'
    ];

    protected $casts = [
        'ano_lancamento' => 'integer',
        'duracao' => 'integer',
        'disponivel' => 'boolean',
        'preco_diario' => 'decimal:2'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function locacoes()
    {
        return $this->hasMany(Locacao::class);
    }
}
