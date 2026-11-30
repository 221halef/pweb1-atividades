<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PedidoController extends Controller
{
    private function pedidos(): array
    {
        return session('pedidos', []);
    }

    public function index()
    {
        return view('pedidos.index', ['pedidos' => $this->pedidos()]);
    }

    public function create()
    {
        return view('pedidos.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'cliente' => 'required|min:3',
            'produto' => 'required|min:3',
            'quantidade' => 'required|integer|min:1',
        ]);

        $pedidos = $this->pedidos();
        $pedidos[] = $dados;
        session(['pedidos' => $pedidos]);

        return redirect()->route('pedidos.index')
            ->with('sucesso', 'Pedido cadastrado!');
    }

    public function show(string $id)
    {
        $pedidos = $this->pedidos();
        $indice = (int) $id;
        if (!isset($pedidos[$indice])) {
            abort(404);
        }

        return view('pedidos.show', ['pedido' => $pedidos[$indice], 'indice' => $indice]);
    }

    public function edit(string $id)
    {
        abort(404);
    }

    public function update(Request $request, string $id)
    {
        abort(404);
    }

    public function destroy(string $id)
    {
        $pedidos = $this->pedidos();
        $indice = (int) $id;
        if (!isset($pedidos[$indice])) {
            abort(404);
        }

        unset($pedidos[$indice]);
        session(['pedidos' => array_values($pedidos)]);

        return redirect()->route('pedidos.index')
            ->with('sucesso', 'Pedido excluído!');
    }
}
