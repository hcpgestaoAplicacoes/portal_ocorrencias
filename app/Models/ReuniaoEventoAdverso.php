<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReuniaoEventoAdverso extends Model
{
    protected $table = 'reuniao_evento_adverso';

    protected $fillable = [
        'ocorrencia_id',
        'justificativa',
        'data_reuniao',
        'hora_reuniao',
        'local_reuniao',
        'local_link',
        'descricao_evento',
        'fatores_contribuintes',
        'ata_descricao',
        'upload'
    ];
}
