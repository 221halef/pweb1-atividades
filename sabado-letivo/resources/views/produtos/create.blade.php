@extends('layouts.app')

@section('titulo', 'Cadastrar produto')

@section('conteudo')
    <h1>Cadastrar produto</h1>

    <form method="POST" action="{{ route('produtos.store') }}">
        @csrf

        <p>
            <label for="tipo">Tipo:</label>
            <select id="tipo" name="tipo">
                <option value="peso" @selected(old('tipo') === 'peso')>Por kg</option>
                <option value="unidade" @selected(old('tipo') === 'unidade')>Por unidade</option>
            </select>
        </p>
        @error('tipo') <small>{{ $message }}</small> @enderror

        <p>
            <label for="nome">Nome:</label>
            <input id="nome" name="nome" value="{{ old('nome') }}">
        </p>
        @error('nome') <small>{{ $message }}</small> @enderror

        <p>
            <label for="preco">Preço:</label>
            <input id="preco" name="preco" value="{{ old('preco') }}">
        </p>
        @error('preco') <small>{{ $message }}</small> @enderror

        <p><button>Cadastrar</button></p>
    </form>
@endsection
