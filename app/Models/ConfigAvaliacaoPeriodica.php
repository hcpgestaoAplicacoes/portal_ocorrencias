<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConfigAvaliacaoPeriodica extends Model
{
    protected $table = 'config_avaliacao_periodica';

    protected $fillable = [
        'periodo',
        'quantidade',
        'unidade_id'
    ];
}
