<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AprovacaoDocumentoInterno extends Model
{
    protected $table = 'aprovacao_documento_interno';

    protected $fillable = [
        'solicitacao_documento_id',
        'elaborador_id',
        'aprovador_id'
    ];
}
