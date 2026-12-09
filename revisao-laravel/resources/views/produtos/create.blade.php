@extends('layouts.app')

@section('titulo', 'Cadastrar produto')

@section('conteudo')
    <h1>Cadastrar produto</h1>

    <form method="POST" action="{{ route('produtos.store') }}">
        @csrf

        <label>Nome
            <input name="nome" value="{{ old('nome') }}">
        </label>
        @error('nome') <small class="erro">{{ $message }}</small> @enderror

        <label>Tipo
            <select name="tipo">
                <option value="peso" @selected(old('tipo') === 'peso')>Por kg</option>
                <option value="unidade" @selected(old('tipo') === 'unidade')>Por unidade</option>
            </select>
        </label>
        @error('tipo') <small class="erro">{{ $message }}</small> @enderror

        <label>Preço (R$)
            <input name="preco" value="{{ old('preco') }}">
        </label>
        @error('preco') <small class="erro">{{ $message }}</small> @enderror

        <label>Estoque
            <input name="estoque" value="{{ old('estoque', 0) }}">
        </label>
        @error('estoque') <small class="erro">{{ $message }}</small> @enderror

        <button>Salvar</button>
    </form>
@endsection
