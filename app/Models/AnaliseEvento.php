<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnaliseEvento extends Model
{
    protected $table = 'analise_evento';

    protected $fillable = [
        'ocorrencia_id',
        'mensagem',
    ];
}
