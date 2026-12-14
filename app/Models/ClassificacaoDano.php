<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassificacaoDano extends Model
{
    protected $table = 'classificacao_dano';

    protected $fillable = [
        'descricao',
        'texto',
        'classificacao_ocorrencia_id',
        'created_at',
        'updated_at'
    ];
}
