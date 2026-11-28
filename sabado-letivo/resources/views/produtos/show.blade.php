@extends('layouts.app')

@section('titulo', 'Detalhe do produto')

@section('conteudo')
    <h1>{{ $produto->getNome() }}</h1>
    <p>Tipo: {{ $produto->tipo() }}</p>
    <p>Preço base: R$ {{ number_format($produto->getPreco(), 2, ',', '.') }}</p>
    <ul>
        @foreach ([1, 2, 5] as $quantidade)
            <li>
                {{ $quantidade }} {{ $produto->tipo() }}:
                R$ {{ number_format($produto->calcularPreco($quantidade), 2, ',', '.') }}
            </li>
        @endforeach
    </ul>
    <p><a href="{{ route('produtos.index') }}">Voltar à lista</a></p>
@endsection
