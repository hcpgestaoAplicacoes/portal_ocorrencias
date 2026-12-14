<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitacaoDocumentoInterno extends Model
{
    protected $table = 'solicitacao_documento_interno';

    protected $fillable = [
        'categoria_documento_id',
        'titulo_documento',
        'codigo',
        'elaborador_id',
        'gestor_imediato',
        'processo_id',
        'unidade_id',
        'prazo',
        'status',
        'aprovacao_gestor',
        'aprovacao_qualidade',
        'publicado',
    ];
}
