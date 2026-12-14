<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplementoProtocoloLondres extends Model
{
    protected $table = 'complemento_protocolo_londres';

    protected $fillable = [
        'ocorrencia_id',
        'matriz_tolerabilidade',
        'data_verificacao',
        'acao_proposta_implantada',
        'novo_prazo_verificacao',
        'conclusao_verificacao',
        'responsavel_verificacao'
    ];
}
