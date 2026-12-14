<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaDocumentoInterno extends Model
{
    protected $table = 'categoria_documento_interno';

    protected $fillable = [
        'descricao',
        'sigla',
        'tipo_documento_id'
    ];
}
