<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cardapio extends Model
{
    protected $fillable = [
        'nome',
        'descricao',
        'preco',
        'disponibilidade',
        'imagem',
    ];


    protected $casts = [
        'disponibilidade' => 'boolean',
    ];
}
