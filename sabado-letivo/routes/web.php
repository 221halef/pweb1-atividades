<?php

use App\Domain\Feira\ProdutoPorPeso;
use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio', [
        'sistema' => 'Feira Digital do Sertão',
        'tema' => 'Tema 01: venda de produtos da feira',
    ]);
})->name('inicio');

Route::get('/sobre', function () {
    return response('Feira Digital do Sertão: produtos da feira com preço calculado por peso ou unidade.', 200)
        ->header('Content-Type', 'text/plain');
})->name('sobre');

Route::get('/status', function () {
    return [
        'sistema' => 'Feira Digital do Sertão',
        'tema' => 'Tema 01',
        'autor' => 'Halef',
        'versao' => '1.0',
    ];
})->name('status');

Route::get('/simular/{quantidade}', function (float $quantidade) {
    $feijao = new ProdutoPorPeso('Feijão de corda', 12.0);
    $total = number_format($feijao->calcularPreco($quantidade), 2, ',', '.');

    return "$quantidade kg de {$feijao->getNome()} custam R$ $total";
})->where('quantidade', '[0-9]+(\.[0-9]+)?')->name('simular');

Route::get('/manutencao', function () {
    return response('Sistema em manutenção', 503);
})->name('manutencao');

Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');

Route::get('/produtos/novo', [ProdutoController::class, 'create'])->name('produtos.create');
Route::post('/produtos', [ProdutoController::class, 'store'])->name('produtos.store');

Route::get('/produtos/json', [ProdutoController::class, 'json'])->name('produtos.json');

Route::get('/produtos/{indice}', [ProdutoController::class, 'show'])
    ->whereNumber('indice')
    ->name('produtos.show');

Route::get('/inicio', function () {
    return redirect()->route('inicio');
})->name('inicio.redirect');

Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});
