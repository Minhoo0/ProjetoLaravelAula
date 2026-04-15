<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    // fillable - Serve para inserir informações em massa
    protected $fillable = [
        'nome',
        'curso',
        'semestre_atual',
    ];
}
