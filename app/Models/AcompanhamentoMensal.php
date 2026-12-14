<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcompanhamentoMensal extends Model
{
    protected $table = 'acompanhamento_mensal';

    protected $fillable = [
        'ocorrencia_id',
        'responsavel',
        'frequencia',
        'data_revisao',
        'mensagem'
    ];
}
