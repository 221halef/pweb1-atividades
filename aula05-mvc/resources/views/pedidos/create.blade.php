@extends('layouts.app')

@section('titulo', 'Novo pedido')

@section('conteudo')
    <h1>Novo pedido</h1>

    <form method="POST" action="{{ route('pedidos.store') }}">
        @csrf
        <label>Cliente
            <input name="cliente" value="{{ old('cliente') }}">
        </label>
        @error('cliente') <p class="erro">{{ $message }}</p> @enderror

        <label>Produto
            <input name="produto" value="{{ old('produto') }}">
        </label>
        @error('produto') <p class="erro">{{ $message }}</p> @enderror

        <label>Quantidade
            <input name="quantidade" value="{{ old('quantidade') }}">
        </label>
        @error('quantidade') <p class="erro">{{ $message }}</p> @enderror

        <button type="submit">Salvar pedido</button>
    </form>
@endsection
