<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    // fillable - Serve para inserir informações em massa
    protected $fillable = [
        'nome',
        'descricao',
        'semestres',
    ];
}
