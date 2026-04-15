@extends('layouts.app')

@section('title', 'Cursos')

@section('content')
    <h1>Lista de Cursos</h1>

    <div class="actions">
        <a href="{{ route('cursos.create') }}" class="btn">Novo curso</a>
    </div>

    @if ($->isEmpty())
        <p>Nenhum curso cadastrado ainda.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Descricao</th>
                    <th>Semestres</th>
                    <th>Criado em</th>
                    <th>Acoes</th>
                </tr>
            </thead>
    @endif
@endsection