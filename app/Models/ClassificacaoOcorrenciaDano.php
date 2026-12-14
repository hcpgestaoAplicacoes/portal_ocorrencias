<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassificacaoOcorrenciaDano extends Model
{
    protected $table = 'vincular_classificacao_ocorrencia_dano';

    protected $fillable = [
        'classificacao_ocorrencia_id',
        'classificacao_dano_id',
        'created_at',
        'updated_at'        
    ];
}
