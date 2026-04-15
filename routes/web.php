<?php

use App\Http\Controllers\InicialController;
use App\Http\Controllers\CursoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('inicial.index');
});

Route::get('/cursos', function () {
    return redirect()->route('cursos.index');
});

Route::get('/alunos', function () {
    return redirect()->route('alunos.index');
});

Route::resource('inicial', CursoCOntroller::class);
Route::resource('cursos', CursoController::class);
Route::resource('alunos', CursoCOntroller::class);