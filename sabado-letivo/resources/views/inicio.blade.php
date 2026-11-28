@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    <h1>{{ $sistema }}</h1>
    <p>{{ $tema }}</p>
    <p>Escolha um produto, veja o preço por peso ou por unidade e cadastre novos itens.</p>
@endsection
