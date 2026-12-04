<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Compra extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'status',
        'forma_pagamento',
        'subtotal',
        'frete',
        'total',
        'nome',
        'email',
        'telefone',
        'cep',
        'estado',
        'cidade',
        'rua',
        'numero',
        'complemento',
        'bairro',
    ];

    public function itens(): HasMany
    {
        return $this->hasMany(CompraItem::class);
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }
}
