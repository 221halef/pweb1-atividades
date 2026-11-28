@extends('layouts.app')

@section('titulo', 'Produtos')

@section('conteudo')
    <h1>Produtos da feira</h1>
    <ul>
        @forelse ($produtos as $produto)
            <li>
                {{ $produto->getNome() }} ({{ $produto->tipo() }}):
                2 custam R$ {{ number_format($produto->calcularPreco(2), 2, ',', '.') }}
            </li>
        @empty
            <li>Nenhum produto cadastrado.</li>
        @endforelse
    </ul>
@endsection
