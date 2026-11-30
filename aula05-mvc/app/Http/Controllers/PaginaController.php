<?php

namespace App\Http\Controllers;

class PaginaController extends Controller
{
    public function inicio()
    {
        return view('welcome');
    }

    public function sobre()
    {
        return view('sobre');
    }

    public function contato()
    {
        return view('contato');
    }
}
