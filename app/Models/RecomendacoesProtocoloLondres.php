<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecomendacoesProtocoloLondres extends Model
{
    protected $table = 'recomendacoes_protocolo_londres';

    protected $fillable = [
        'ocorrencia_id',
        'fator_contribuinte_melhoria',
        'acao_corretiva',
        'responsavel',
        'quando',
        'onde'
    ];
}
