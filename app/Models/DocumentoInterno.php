<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentoInterno extends Model
{
    protected $table = 'documento_interno';

    protected $fillable = [
        'solicitacao_documento_id',
        'documento_interno',
        'documento_interno_pdf',
        'versao',
        'elaborador_id',
        'aprovador_id',
        'revisao',
        'data_emissao',
        'data_publicacao',
        'validade',
        'status'
    ];
}
