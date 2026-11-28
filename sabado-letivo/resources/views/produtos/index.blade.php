@extends('layouts.app')

@section('titulo', 'Produtos')

@section('conteudo')
    <h1>Produtos da feira</h1>
    <ul>
        @forelse ($produtos as $indice => $produto)
            <li>
                <a href="{{ route('produtos.show', $indice) }}">{{ $produto->getNome() }}</a> ({{ $produto->tipo() }}):
                2 custam R$ {{ number_format($produto->calcularPreco(2), 2, ',', '.') }}
            </li>
        @empty
            <li>Nenhum produto cadastrado.</li>
        @endforelse
    </ul>
@endsection
