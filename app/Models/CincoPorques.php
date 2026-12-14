<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CincoPorques extends Model
{
    protected $table = 'cinco_porques';

    protected $fillable = [
        'ocorrencia_id',
        'pergunta',
        'resposta',
        'causa_raiz',
        'created_at',
        'updated_at'
    ];
}
