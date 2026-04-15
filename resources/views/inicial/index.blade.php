@extends('layouts.app')

@section('title', 'Cursos')

@section('content')
    <h1>Página Inicial</h1>

    <div class="actions">
        <a href="{{ route('alunos.index') }}" class="btn">Alunos</a>
    </div>

    <div class="actions">
        <a href="{{ route('cursos.index') }}" class="btn">Cursos</a>
    </div>
    @endif
@endsection