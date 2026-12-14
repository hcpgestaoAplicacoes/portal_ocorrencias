<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReprovacaoDocumentoGestor extends Model
{
    protected $table = 'reprovacao_documento_gestor';

    protected $fillable = [
        'solicitacao_documento_id',
        'gestor_imediato',
        'justificativa'
    ];
}
