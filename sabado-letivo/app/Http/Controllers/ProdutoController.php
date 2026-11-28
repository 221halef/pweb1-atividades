<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Feira\Produto;
use App\Domain\Feira\ProdutoPorPeso;
use App\Domain\Feira\ProdutoUnitario;
use Illuminate\Http\Request;
use InvalidArgumentException;

class ProdutoController extends Controller
{
    // Cria o objeto da filha certa a partir de um array de dados.
    // É usado na lista, no JSON e no cadastro do R08.
    private function criar(array $dados): Produto
    {
        return match ($dados['tipo']) {
            'peso' => new ProdutoPorPeso($dados['nome'], (float) $dados['preco']),
            'unidade' => new ProdutoUnitario($dados['nome'], (float) $dados['preco']),
        };
    }

    private function itens(): array
    {
        $fixos = [
            new ProdutoPorPeso('Feijão de corda', 12.0),
            new ProdutoUnitario('Rapadura', 4.0),
            new ProdutoPorPeso('Queijo coalho', 38.0),
        ];

        // A sessão guarda os dados; aqui cada array volta a ser um objeto.
        $cadastrados = array_map(
            fn (array $dados) => $this->criar($dados),
            session('produtos', [])
        );

        return array_merge($fixos, $cadastrados);
    }

    public function index()
    {
        return view('produtos.index', ['produtos' => $this->itens()]);
    }

    public function create()
    {
        return view('produtos.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'tipo' => 'required|in:peso,unidade',
            'nome' => 'required|min:3',
            'preco' => 'required|numeric',
        ]);

        try {
            $produto = $this->criar($dados); // a classe confere a regra de negócio
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['preco' => $e->getMessage()])->withInput();
        }

        session()->push('produtos', $dados); // guarda os DADOS, não o objeto

        return redirect()->route('produtos.index')
            ->with('sucesso', "{$produto->getNome()} cadastrado!");
    }

    public function json()
    {
        $dados = array_map(fn ($produto) => $produto->paraArray(), $this->itens());

        return response()->json($dados);
    }

    public function show(int $indice)
    {
        $itens = $this->itens();

        if (! isset($itens[$indice])) {
            abort(404);
        }

        return view('produtos.show', [
            'produto' => $itens[$indice],
            'indice' => $indice,
        ]);
    }
}
