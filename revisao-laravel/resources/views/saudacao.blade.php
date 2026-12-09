@extends('layouts.app')

@section('titulo', 'Saudação')

@section('conteudo')
    <h1>Olá, {{ $nome }}!</h1>
    <p>Seja bem-vindo à Feira Digital do Sertão.</p>
@endsection
