@extends('layouts.app')

@section('titulo', 'Produtos')

@section('conteudo')
    <h1>Produtos da Feira</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Tipo</th>
                <th>Preço</th>
                <th>Cálculo (2 unidades/kg)</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produtos as $indice => $produto)
                <tr>
                    <td>{{ $indice + 1 }}</td>
                    <td>{{ $produto->getNome() }}</td>
                    <td>{{ $produto->tipo() }}</td>
                    <td>R$ {{ number_format($produto->getPreco(), 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($produto->calcularPreco(2), 2, ',', '.') }}</td>
                    <td><a href="{{ route('produtos.show', $indice + 1) }}">Ver</a></td>
                </tr>
            @empty
                <tr><td colspan="6">Nenhum produto cadastrado.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
