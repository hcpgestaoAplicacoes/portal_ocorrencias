<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProtocoloLondres extends Model
{
    protected $table = 'protocolo_londres';

    protected $fillable = [
        'ocorrencia_id',
        'tipos_fatores',
        'fatores_contribuintes',
        'descricao'
    ];
}
