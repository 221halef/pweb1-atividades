@extends('layouts.app')

@section('titulo', $barraca['nome'])

@section('conteudo')
    <h1>{{ $barraca['nome'] }}</h1>
    <p><strong>Barraca nº:</strong> {{ $id }}</p>
    <p><strong>Produtor:</strong> {{ $barraca['produtor'] }}</p>
    <p><strong>Vende:</strong> {{ $barraca['produtos'] }}</p>

    <p><a href="{{ route('barracas.index') }}">Voltar para as barracas</a></p>
@endsection
