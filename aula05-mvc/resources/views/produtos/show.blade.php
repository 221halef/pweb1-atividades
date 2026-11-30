@extends('layouts.app')

@section('titulo', 'Detalhe do produto')

@section('conteudo')
    <h1>{{ $produto->getNome() }}</h1>

    <p><strong>ID:</strong> {{ $id }}</p>
    <p><strong>Tipo:</strong> {{ $produto->tipo() }}</p>
    <p><strong>Preço base:</strong> R$ {{ number_format($produto->getPreco(), 2, ',', '.') }}</p>
    <p><strong>Exemplo de cálculo (2):</strong> R$ {{ number_format($produto->calcularPreco(2), 2, ',', '.') }}</p>

    <p><a href="{{ route('produtos.index') }}">Voltar para a lista</a></p>
@endsection
