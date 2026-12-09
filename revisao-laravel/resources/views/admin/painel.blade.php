@extends('layouts.app')

@section('titulo', 'Painel')

@section('conteudo')
    <h1>Painel da feira</h1>
    <p>Área administrativa (por enquanto, sem login).</p>
    <ul>
        <li><a href="{{ route('admin.relatorio') }}">Relatório</a></li>
        <li><a href="{{ route('produtos.index') }}">Produtos</a></li>
    </ul>
@endsection
