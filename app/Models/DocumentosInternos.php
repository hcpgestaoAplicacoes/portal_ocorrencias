<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentosInternos extends Model
{
    protected $table = 'documentos_internos';

    protected $fillable = [
        'categoria',
        'codigo',
        'revisao',
        'titulo',
        'processo',
        'elaborador',
        'prazo',
        'consensadores',
        'aprovador',
        'homologador'
    ];
}
