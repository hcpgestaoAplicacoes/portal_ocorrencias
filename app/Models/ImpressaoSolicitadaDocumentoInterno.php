<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImpressaoSolicitadaDocumentoInterno extends Model
{
    protected $table = 'impressao_solicitada_documento_interno';

    protected $fillable = [
        'documento_interno_id',
        'user_id',
        'impresso',
        'entregue',
        'status',
        'codigo_rastreio',
        'unidade_id'
    ];
}
