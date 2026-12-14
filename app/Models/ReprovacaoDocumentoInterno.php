<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReprovacaoDocumentoInterno extends Model
{
    protected $table = 'reprovacao_documento_interno';
    
    protected $fillable = [
        'solicitacao_documento_interno_id',
        'justificativa'
    ];
}
