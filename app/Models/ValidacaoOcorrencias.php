<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ValidacaoOcorrencias extends Model
{
    protected $table = 'validacao_ocorrencias';

    protected $fillable = [
        'ocorrencia_id',
        'setor',
        'deliberacao_ocorrencia'
    ];
}
