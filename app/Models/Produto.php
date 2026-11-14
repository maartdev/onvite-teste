<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produto extends Model
{
    protected $primaryKey = 'idproduto';

    protected $fillable = [
        'nome_produto',
        'desc_produto',
        'preco',
        'estoque',
        'tamanho',
        'cor'
    ];

    public function imagens(): HasMany{
        return $this->hasMany(
            ImagemProduto::class,
            'produtoId',
            'idproduto'
        );
    }
}
