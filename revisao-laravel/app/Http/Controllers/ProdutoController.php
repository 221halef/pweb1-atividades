<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function index()
    {
        // Os produtos agora vêm da sessão do visitante
        return view('produtos.index', [
            'produtos' => session('produtos', []),
        ]);
    }

    public function create()
    {
        return view('produtos.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|min:3|max:100',
            'tipo' => 'required|in:peso,unidade',
            'preco' => 'required|numeric|min:0.01',
            'estoque' => 'required|integer|min:0',
        ]);

        session()->push('produtos', $dados);

        return redirect()->route('produtos.index')
            ->with('sucesso', "Produto {$dados['nome']} cadastrado!");
    }
}
