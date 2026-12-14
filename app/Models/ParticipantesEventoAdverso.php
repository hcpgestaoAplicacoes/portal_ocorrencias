<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParticipantesEventoAdverso extends Model
{
    protected $table = 'participantes_evento_adverso';

    protected $fillable = [
        'gestor_id',
        'ocorrencia_id',
        'created_at',
        'updated_at'
    ];
}
