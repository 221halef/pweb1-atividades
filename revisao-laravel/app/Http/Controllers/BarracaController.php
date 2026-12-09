<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BarracaController extends Controller
{
    // As barracas da feira. Por enquanto, um array; na Aula 07, o banco.
    private function barracas(): array
    {
        return [
            1 => ['nome' => 'Barraca do Seu Zé', 'produtor' => 'José', 'produtos' => 'queijo e manteiga'],
            2 => ['nome' => 'Doces da Dona Maria', 'produtor' => 'Maria', 'produtos' => 'rapadura e cocada'],
            3 => ['nome' => 'Mel do Sertão', 'produtor' => 'Antônio', 'produtos' => 'mel e cera'],
        ];
    }

    /**
     * GET /barracas  (barracas.index)
     */
    public function index()
    {
        return view('barracas.index', ['barracas' => $this->barracas()]);
    }

    /**
     * GET /barracas/{barraca}  (barracas.show)
     */
    public function show(string $barraca)
    {
        $barracas = $this->barracas();

        if (! isset($barracas[$barraca])) {
            abort(404);
        }

        return view('barracas.show', [
            'id' => $barraca,
            'barraca' => $barracas[$barraca],
        ]);
    }
}
