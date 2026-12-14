<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaDocumento extends Model
{
    protected $table = 'categoria_documento';

    protected $fillable = [
        'descricao',
        'tipo_documento_id',
    ];
}
