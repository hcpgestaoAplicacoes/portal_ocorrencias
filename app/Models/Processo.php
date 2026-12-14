<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Processo extends Model
{
    protected $table = 'processo';

    protected $fillable = [
        'descricao',
        'created_at',
        'updated_at'
    ];
}
