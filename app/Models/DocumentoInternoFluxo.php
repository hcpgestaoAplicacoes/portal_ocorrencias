<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentoInternoFluxo extends Model
{
    protected $table = 'documento_interno_fluxo';

    protected $fillable = [
        'solicitacao_documento_interno_id',
        'documento_interno',
        'documento_interno_pdf'
    ];
}
