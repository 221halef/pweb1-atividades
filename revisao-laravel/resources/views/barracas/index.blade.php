@extends('layouts.app')

@section('titulo', 'Barracas')

@section('conteudo')
    <h1>Barracas da feira</h1>

    <ul>
        @foreach ($barracas as $id => $barraca)
            <li>
                <a href="{{ route('barracas.show', $id) }}">{{ $barraca['nome'] }}</a>
                ({{ $barraca['produtor'] }})
            </li>
        @endforeach
    </ul>
@endsection
