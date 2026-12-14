<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Macroarea extends Model
{
    protected $table = 'macroareas';

    protected $fillable = [
        'nome',
        'created_at',
        'updated_at',
    ];
}
