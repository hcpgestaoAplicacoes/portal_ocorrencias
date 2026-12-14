<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArquivoCWDH extends Model
{
    protected $table = 'arquivo_c_w_d_h';

    protected $fillable = [
        'ocorrencia_id',
        'arquivo'
    ];
}
