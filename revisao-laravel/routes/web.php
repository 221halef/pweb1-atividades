<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ola', function () {
    return 'Olá, Feira Digital!';
});

Route::get('/produto/{id}', function (int $id) {
    return "Produto número $id";
})->whereNumber('id');

Route::get('/saudacao/{nome?}',
    function (string $nome = 'visitante') {
        return "Olá, $nome! Bem-vindo à feira.";
    })->name('saudacao');

Route::view('/boas-vindas', 'welcome');

Route::redirect('/loja', '/ola');              // 302
Route::permanentRedirect('/mercado', '/ola');  // 301

Route::any('/qualquer', function () {
    return 'Você usou: ' . request()->method();
});

Route::match(['get', 'post'], '/contato', function () {
    return 'Contato recebido via ' . request()->method();
});

Route::get('/horario-de-funcionamento', function () {
    return 'Sábados, das 6h às 11h.';
})->name('horario');

Route::get('/links', function () {
    return '<a href="' . route('horario') . '">Ver o horário da feira</a>';
});
