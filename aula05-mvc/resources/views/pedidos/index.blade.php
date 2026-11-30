@extends('layouts.app')

@section('titulo', 'Pedidos')

@section('conteudo')
    <h1>Pedidos</h1>
    <p><a href="{{ route('pedidos.create') }}">Novo pedido</a></p>

    <table>
        <thead>
            <tr><th>#</th><th>Cliente</th><th>Produto</th><th>Qtd</th><th>Ações</th></tr>
        </thead>
        <tbody>
            @forelse ($pedidos as $indice => $pedido)
                <tr>
                    <td>{{ $indice }}</td>
                    <td>{{ $pedido['cliente'] }}</td>
                    <td>{{ $pedido['produto'] }}</td>
                    <td>{{ $pedido['quantidade'] }}</td>
                    <td>
                        <a href="{{ route('pedidos.show', $indice) }}">Ver</a>
                        <form method="POST" action="{{ route('pedidos.destroy', $indice) }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Nenhum pedido cadastrado.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
