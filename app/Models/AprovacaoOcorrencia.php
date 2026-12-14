<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AprovacaoOcorrencia extends Model
{
    protected $table = 'aprovacao_ocorrencia';

    protected $fillable = [
        'ocorrencia_id',
        'deliberacao',
        'justificativa'
    ];
}
