@extends('layouts.app')

@section('titulo', 'Cadastrar produto')

@section('conteudo')
    <h1>Cadastrar produto</h1>

    <form method="POST" action="{{ route('produtos.store') }}">
        @csrf
        <label>Nome
            <input name="nome" value="{{ old('nome') }}">
        </label>
        @error('nome') <p class="erro">{{ $message }}</p> @enderror

        <label>Preço
            <input name="preco" value="{{ old('preco') }}">
        </label>
        @error('preco') <p class="erro">{{ $message }}</p> @enderror

        <button type="submit">Cadastrar</button>
    </form>
@endsection
