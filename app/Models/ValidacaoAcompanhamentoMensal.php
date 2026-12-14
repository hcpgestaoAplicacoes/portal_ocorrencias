<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ValidacaoAcompanhamentoMensal extends Model
{
    protected $table = 'validacao_acompanhamento_mensal';

    protected $fillable = [
        'ocorrencia_id',
        'gestor_id',
        'justificativa',
        'evidencias'
    ];
}
