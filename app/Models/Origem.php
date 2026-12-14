<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Origem extends Model
{
    protected $table = 'origem';

    protected $fillable = [
        'descricao',
        'created_at',
        'updated_at'
    ];
}
