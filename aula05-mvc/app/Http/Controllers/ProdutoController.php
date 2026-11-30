<?php

namespace App\Http\Controllers;

use App\Domain\Feira\Produto;
use App\Domain\Feira\ProdutoPorPeso;
use App\Domain\Feira\ProdutoUnitario;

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
        $produtos = $this->produtos();

        return view('produtos.index', ['produtos' => $produtos]);
    }

    public function show(int $id)
    {
        $produtos = $this->produtos();
        $indice = $id - 1;

        if (!isset($produtos[$indice])) {
            abort(404);
        }

        return view('produtos.show', ['produto' => $produtos[$indice], 'id' => $id]);
    }
}
