<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassificacaoOcorrencia extends Model
{
    protected $table = 'classificacao_ocorrencia';

    protected $fillable = [
        'descricao',
        'texto',
        'created_at',
        'updated_at'
    ];
}
