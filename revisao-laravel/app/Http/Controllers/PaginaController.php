<?php

namespace App\Http\Controllers;

class PaginaController extends Controller
{
    public function inicio()
    {
        return 'Feira Digital do Sertão';
    }

    public function sobre()
    {
        return 'A feira acontece aos sábados.';
    }

    public function saudacao(string $nome = 'visitante')
    {
        return "Olá, $nome! Bem-vindo à feira.";
    }

    public function soma(int $a, int $b)
    {
        return "$a + $b = " . ($a + $b);
    }
}
