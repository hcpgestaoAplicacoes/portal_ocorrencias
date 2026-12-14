<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReprovacaoOcorrencia extends Model
{
    protected $table = 'reprovacao_ocorrencia';

    protected $fillable = [
        'ocorrencia_id',
        'deliberacao',
        'justificativa'
    ];
}
