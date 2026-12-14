<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnaliseFatoresContribuintes extends Model
{
    protected $table = 'analise_fatores_contribuintes';

    protected $fillable = [
        'ocorrencia_id',
        'mensagem',
        'responsavel',
        'prazo',
        'ferramenta_analise',
        'status'
    ];
}
