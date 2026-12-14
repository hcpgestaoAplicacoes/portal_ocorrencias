<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CincoWDoisH extends Model
{
    protected $table = 'cinco_w_dois_h';

    protected $fillable = [
        'ocorrencia_id',
        'cinco_porques_id',
        'what',
        'why',
        'where',
        'when',
        'who',
        'how',
        'how_much'
    ];
}
