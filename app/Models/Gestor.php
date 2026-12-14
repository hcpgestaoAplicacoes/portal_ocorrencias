<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gestor extends Model
{
    protected $table = 'gestor';

    protected $fillable = [
        'nome',
        'email',
        'nivel',
        'status',
        'unidade_id'
    ];
}
