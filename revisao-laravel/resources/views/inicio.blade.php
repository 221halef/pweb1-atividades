@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    <h1>{{ $titulo }}</h1>
    <p>{{ $subtitulo }}</p>
    <p><a class="botao" href="{{ route('produtos.index') }}">Ver produtos</a></p>
@endsection
