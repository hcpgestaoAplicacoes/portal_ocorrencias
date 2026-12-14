<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Improcedente extends Model
{
    protected $table = 'improcedente';

    protected $fillable = [
        'ocorrencia_id',
        'justificativa'
    ];
}
