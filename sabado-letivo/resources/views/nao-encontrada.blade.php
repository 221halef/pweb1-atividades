@extends('layouts.app')

@section('titulo', 'Página não encontrada')

@section('conteudo')
    <h1>404 — Página não encontrada</h1>
    <p>O endereço que você tentou acessar não existe nesta feira.</p>
    <p><a href="{{ route('inicio') }}">Voltar ao início</a></p>
@endsection
