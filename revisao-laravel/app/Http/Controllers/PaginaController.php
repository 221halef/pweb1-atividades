<?php

namespace App\Http\Controllers;

class PaginaController extends Controller
{
    public function inicio()
    {
        return view('inicio', [
            'titulo' => 'Feira Digital do Sertão',
            'subtitulo' => 'Produtos direto do produtor.',
        ]);
    }

    public function sobre()
    {
        return view('sobre');
    }

    public function saudacao(string $nome = 'visitante')
    {
        return view('saudacao', ['nome' => $nome]);
    }

    public function soma(int $a, int $b)
    {
        return "$a + $b = " . ($a + $b);
    }

    public function desconto(int $valor, int $percentual = 10)
    {
        $final = $valor * (1 - $percentual / 100);

        return "De R$ $valor com $percentual% de desconto: R$ "
            . number_format($final, 2, ',', '.');
    }
}
