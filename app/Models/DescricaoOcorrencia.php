<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DescricaoOcorrencia extends Model
{
    protected $table = 'descricao_ocorrencia';

    protected $fillable = [
        'descricao',
        'ocorrencia_id',
        'created_at',
        'updated_at'
    ];
}
