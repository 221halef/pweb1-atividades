@extends('layouts.app')

@section('titulo', 'Detalhe do pedido')

@section('conteudo')
    <h1>Pedido #{{ $indice }}</h1>
    <p><strong>Cliente:</strong> {{ $pedido['cliente'] }}</p>
    <p><strong>Produto:</strong> {{ $pedido['produto'] }}</p>
    <p><strong>Quantidade:</strong> {{ $pedido['quantidade'] }}</p>
    <p><a href="{{ route('pedidos.index') }}">Voltar</a></p>
@endsection
