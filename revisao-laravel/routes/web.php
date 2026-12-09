<?php

use App\Http\Controllers\BarracaController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Páginas do site: um grupo que compartilha o mesmo controller
|--------------------------------------------------------------------------
*/
Route::controller(PaginaController::class)->group(function () {
    Route::get('/', 'inicio')->name('inicio');
    Route::get('/sobre', 'sobre')->name('sobre');
    Route::get('/saudacao/{nome?}', 'saudacao')->name('saudacao');
    Route::get('/soma/{a}/{b}', 'soma')
        ->whereNumber(['a', 'b'])->name('soma');
});

/*
|--------------------------------------------------------------------------
| Produtos: um grupo com o mesmo controller, o mesmo prefixo na URL e no nome
|--------------------------------------------------------------------------
*/
Route::controller(ProdutoController::class)
    ->prefix('produtos')
    ->name('produtos.')
    ->group(function () {
        Route::get('/', 'index')->name('index');            // GET  /produtos         produtos.index
        Route::get('/create', 'create')->name('create');    // GET  /produtos/create  produtos.create
        Route::post('/', 'store')->name('store');           // POST /produtos         produtos.store
    });

/*
|--------------------------------------------------------------------------
| Barracas: resource controller (só listar e mostrar)
|--------------------------------------------------------------------------
*/
Route::resource('barracas', BarracaController::class)->only(['index', 'show']);

/*
|--------------------------------------------------------------------------
| Área administrativa: prefixo na URL e no nome das rotas
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/painel', 'admin.painel')->name('painel');   // /admin/painel    admin.painel
    Route::get('/relatorio', function () {                    // /admin/relatorio admin.relatorio
        return 'Relatório da feira: em construção.';
    })->name('relatorio');
});

/*
|--------------------------------------------------------------------------
| Exercícios da Parte 3
|--------------------------------------------------------------------------
*/
Route::get('/preco/{valor}/{percentual?}',
    [PaginaController::class, 'desconto'])
    ->whereNumber(['valor', 'percentual'])
    ->name('preco');

Route::redirect('/feira', '/');

Route::match(['get', 'post'], '/avaliar', function () {
    return 'Avaliação recebida via ' . request()->method();
});

/*
|--------------------------------------------------------------------------
| Exemplos da parte de rotas
|--------------------------------------------------------------------------
*/
Route::get('/ola', function () {
    return 'Olá, Feira Digital!';
});

Route::get('/produto/{id}', function (int $id) {
    return "Produto número $id";
})->whereNumber('id');

Route::view('/boas-vindas', 'welcome');

Route::redirect('/loja', '/ola');               // 302: temporário
Route::permanentRedirect('/mercado', '/ola');   // 301: permanente

Route::any('/qualquer', function () {
    return 'Esta rota aceita qualquer verbo. Você usou: ' . request()->method();
});

Route::match(['get', 'post'], '/contato', function () {
    return 'Contato recebido via ' . request()->method();
});

Route::get('/horario-de-funcionamento', function () {
    return 'Sábados, das 6h às 11h.';
})->name('horario');

Route::get('/links', function () {
    return '<a href="' . route('horario') . '">Ver o horário da feira</a><br>'
        . '<a href="' . route('preco', ['valor' => 100, 'percentual' => 20]) . '">'
        . 'Ver o preço de R$ 100 com 20% de desconto</a>';
});
