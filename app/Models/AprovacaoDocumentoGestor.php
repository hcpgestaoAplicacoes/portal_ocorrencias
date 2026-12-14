<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AprovacaoDocumentoGestor extends Model
{
    protected $table = 'aprovacao_documento_gestor';

    protected $fillable = [
        'solicitacao_documento_id',
        'gestor_imediato'
    ];
}
