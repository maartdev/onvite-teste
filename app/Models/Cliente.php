<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Cliente extends Authenticatable
{
    protected $fillable = [
        'nome',
        'email',
        'telefone',
        'cpf',
        'senha'
    ];

    protected $hidden = ['senha'];

    public function getAuthPassword(){
        return $this->senha;
    }
}
