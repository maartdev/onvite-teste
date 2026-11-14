<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class imagemProduto extends Model
{
    protected $table = 'imagem_produto';

    protected $primaryKey = 'idimagem';

    protected $fillable = [
        'produtoid',
        'caminho',
        'principal'
    ];

    public function produto(): BelongsTo{
        return $this->belongsTo(
            Produto::class,
            'produtoId',
            'idproduto'
        );
    }
}
