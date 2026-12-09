<?php

namespace App\Http\Controllers;

class ProdutoController extends Controller
{
    public function index()
    {
        // Por enquanto, uma lista fixa. Na Parte 6 ela vem da sessão;
        // na Aula 07, do banco de dados.
        $produtos = [
            ['nome' => 'Queijo coalho', 'tipo' => 'peso', 'preco' => 38.00, 'estoque' => 12],
            ['nome' => 'Rapadura', 'tipo' => 'unidade', 'preco' => 4.00, 'estoque' => 0],
            ['nome' => 'Mel de abelha', 'tipo' => 'unidade', 'preco' => 30.00, 'estoque' => 7],
        ];

        return view('produtos.index', ['produtos' => $produtos]);
    }
}
