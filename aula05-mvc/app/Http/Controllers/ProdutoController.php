<?php

namespace App\Http\Controllers;

use App\Domain\Feira\Produto;
use App\Domain\Feira\ProdutoPorPeso;
use App\Domain\Feira\ProdutoUnitario;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    /**
     * @return array<int, Produto>
     */
    private function produtos(): array
    {
        return [
            new ProdutoUnitario('Queijo coalho', 35.0),
            new ProdutoPorPeso('Feijão de corda', 12.0),
            new ProdutoUnitario('Rapadura', 6.5),
            new ProdutoPorPeso('Farinha de mandioca', 8.0),
        ];
    }

    public function index()
    {
        $extras = array_map(fn($p) => new ProdutoUnitario($p['nome'], (float) $p['preco']), session('produtos_cadastrados', []));
        $produtos = array_merge($this->produtos(), $extras);

        return view('produtos.index', ['produtos' => $produtos]);
    }

    public function create()
    {
        return view('produtos.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|min:3',
            'preco' => 'required|numeric|min:0.01',
        ]);

        $produto = new ProdutoUnitario($dados['nome'], (float) $dados['preco']);
        $cadastrados = session('produtos_cadastrados', []);
        $cadastrados[] = ['nome' => $produto->getNome(), 'preco' => $produto->getPreco()];
        session(['produtos_cadastrados' => $cadastrados]);

        return redirect()->route('produtos.index')
            ->with('sucesso', 'Cadastro realizado!');
    }

    public function show(int $id)
    {
        $extras = array_map(fn($p) => new ProdutoUnitario($p['nome'], (float) $p['preco']), session('produtos_cadastrados', []));
        $produtos = array_merge($this->produtos(), $extras);
        $indice = $id - 1;

        if (!isset($produtos[$indice])) {
            abort(404);
        }

        return view('produtos.show', ['produto' => $produtos[$indice], 'id' => $id]);
    }
}
