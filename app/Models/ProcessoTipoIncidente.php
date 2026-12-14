<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcessoTipoIncidente extends Model
{
    protected $table = 'processo_tipo_incidente';

    protected $fillable = [
        'descricao',
        'tipo_incidente_id',
        'problema_id',
        'created_at',
        'updated_at'
    ];
}
