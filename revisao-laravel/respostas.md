# Revisão: Laravel do zero — Feira Digital do Sertão

Atividade da Aula de Revisão (`pweb1-revisao-laravel.pdf`). O projeto Laravel
foi criado do zero e evoluído em oito partes, com um commit em cada checkpoint.

- **Projeto:** `revisao-laravel/`
- **Framework:** Laravel 12
- **Servidor de teste:** `php artisan serve` em `http://127.0.0.1:8000`

## Commits da atividade

| Parte | Commit |
|---|---|
| 1. Projeto | `chore(revisao): cria projeto Laravel` |
| 2. Rotas | `feat(revisao): cria rotas de exemplo` |
| 3. Controllers | `feat(revisao): cria PaginaController com parametros` |
| 3. Exercícios | `feat(revisao): exercicios de rotas e controller` |
| 4. Views | `feat(revisao): cria layout, views e lista de produtos` |
| 5. Grupos | `refactor(revisao): organiza as rotas em grupos` |
| 6. Formulário | `feat(revisao): adiciona formulario de cadastro com validacao` |
| 7. Resource | `feat(revisao): cria resource controller das barracas` |
| 8. Cache | `docs(revisao): testa route list, cache e clear` |

---

## Parte 1 — Criar o projeto

```bash
composer create-project laravel/laravel:^12.0 revisao-laravel
cd revisao-laravel
php artisan serve
```

Resultado: `GET /` respondeu **200** com a página de boas-vindas do Laravel.

As pastas usadas na aula: `routes/web.php` (rotas), `app/Http/Controllers/`
(controllers), `resources/views/` (views Blade) e `public/` (CSS e imagens).

## Parte 2 — Rotas

Rotas criadas em `routes/web.php`:

```php
Route::get('/ola', fn () => 'Olá, Feira Digital!');

Route::get('/produto/{id}', fn (int $id) => "Produto número $id")
    ->whereNumber('id');

Route::get('/saudacao/{nome?}', fn (string $nome = 'visitante') =>
    "Olá, $nome! Bem-vindo à feira.")->name('saudacao');

Route::view('/boas-vindas', 'welcome');
Route::redirect('/loja', '/ola');              // 302
Route::permanentRedirect('/mercado', '/ola');  // 301
Route::any('/qualquer', ...);
Route::match(['get', 'post'], '/contato', ...);
```

Saídas testadas:

```
/ola               200
/produto/7         200
/produto/abc       404   (whereNumber)
/produto           404
/saudacao/Ana      200
/saudacao          200   (parâmetro opcional)
/boas-vindas       200
contato GET        200
contato DELETE     405
contato POST       419   (sem token CSRF)
/loja              302
/mercado           301
```

## Parte 3 — Controllers

`PaginaController` passou a atender as páginas:

```php
Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');
Route::get('/sobre', [PaginaController::class, 'sobre'])->name('sobre');
Route::get('/saudacao/{nome?}', [PaginaController::class, 'saudacao'])->name('saudacao');
Route::get('/soma/{a}/{b}', [PaginaController::class, 'soma'])
    ->whereNumber(['a', 'b'])->name('soma');
```

```
/soma/2/3     200   2 + 3 = 5
/soma/2/x     404
/soma/2       404
```

**Exercícios:**

```php
public function desconto(int $valor, int $percentual = 10)
{
    $final = $valor * (1 - $percentual / 100);

    return "De R$ $valor com $percentual% de desconto: R$ "
        . number_format($final, 2, ',', '.');
}
```

```php
Route::get('/preco/{valor}/{percentual?}', [PaginaController::class, 'desconto'])
    ->whereNumber(['valor', 'percentual'])->name('preco');

Route::redirect('/feira', '/');
Route::match(['get', 'post'], '/avaliar', ...);
```

```
/preco/100       200   De R$ 100 com 10% de desconto: R$ 90,00
/preco/100/20    200   De R$ 100 com 20% de desconto: R$ 80,00
/preco/abc       404
/feira           302
```

## Parte 4 — Views

Criados o layout e as views:

- `resources/views/layouts/app.blade.php` — layout com `@yield('conteudo')`
- `resources/views/partials/menu.blade.php` — menu com `route()`
- `resources/views/inicio.blade.php`
- `resources/views/sobre.blade.php`
- `resources/views/saudacao.blade.php`
- `resources/views/produtos/index.blade.php`
- `public/css/estilo.css`

`ProdutoController@index` passou a entregar a lista fixa de produtos, exibida
com `@forelse`; o produto com estoque zero mostra **Esgotado**.

```
/                  200   <title>Início | Feira Digital
/sobre             200
/saudacao/Ana      200
/produtos          200
/css/estilo.css    200
```

## Parte 5 — Grupos de rotas

As rotas foram reorganizadas sem mudar o comportamento:

```php
Route::controller(PaginaController::class)->group(function () {
    Route::get('/', 'inicio')->name('inicio');
    // ...
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/painel', 'admin.painel')->name('painel');
    Route::get('/relatorio', ...)->name('relatorio');
});
```

O `route:list` de antes e o de depois foram comparados: as rotas continuam as
mesmas (só mudaram os números de linha). A área administrativa respondeu:

```
/admin/painel       200
/admin/relatorio    200
```

## Parte 6 — Formulário

As rotas de produto viraram um grupo com o mesmo controller, prefixo e nome:

```php
Route::controller(ProdutoController::class)
    ->prefix('produtos')
    ->name('produtos.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
    });
```

`ProdutoController` passou a ler da sessão e a validar o cadastro:

```php
public function index()
{
    return view('produtos.index', ['produtos' => session('produtos', [])]);
}

public function store(Request $request)
{
    $dados = $request->validate([
        'nome' => 'required|min:3|max:100',
        'tipo' => 'required|in:peso,unidade',
        'preco' => 'required|numeric|min:0.01',
        'estoque' => 'required|integer|min:0',
    ]);

    session()->push('produtos', $dados);

    return redirect()->route('produtos.index')
        ->with('sucesso', "Produto {$dados['nome']} cadastrado!");
}
```

Os três caminhos foram testados:

1. **Com erro** (`nome=Ab`, `preco=12,50`): volta ao formulário com
   `The nome field must be at least 3 characters.` e
   `The preco field must be a number.`, mantendo os valores com `old()`.
2. **Preenchido certo** (`Fava`, `9.50`): `Produto Fava cadastrado!` e a lista
   mostra `Fava — por kg — R$ 9,50`.
3. **Janela anônima** (nova sessão): `Nenhum produto cadastrado.`

## Parte 7 — Resource controller

```bash
php artisan make:controller BarracaController --resource
```

```php
Route::resource('barracas', BarracaController::class)->only(['index', 'show']);
```

O controller lê de um array privado e o `show()` devolve 404 para id inexistente:

```php
public function show(string $barraca)
{
    $barracas = $this->barracas();

    if (! isset($barracas[$barraca])) {
        abort(404);
    }

    return view('barracas.show', ['id' => $barraca, 'barraca' => $barracas[$barraca]]);
}
```

```
/barracas          200   lista com 3 links
/barracas/1        200   Barraca do Seu Zé
/barracas/2        200   Doces da Dona Maria
/barracas/9        404
/barracas/create   404   rota não criada (->only)
```

`php artisan route:list --name=barracas` mostra só **2 rotas**, e o menu ganhou
o link **Barracas**.

## Parte 8 — route:list, cache e clear

Filtros do `route:list`:

```bash
php artisan route:list --except-vendor
php artisan route:list --name=produtos
php artisan route:list --path=admin
php artisan route:list --method=POST
php artisan route:list -v        # mostra o middleware web
```

**A armadilha do cache**, reproduzida:

```
1. php artisan route:cache          -> Routes cached successfully.
2. cria-se /novidade no web.php     -> GET /novidade = 404
3. php artisan route:clear          -> GET /novidade = 200 "Rota nova!"
```

**Nome repetido:** ao dar `->name('sobre')` à rota nova e rodar `route:cache`:

```
LogicException
Unable to prepare route [novidade] for serialization.
Another route has already been assigned name [sobre].
```

No fim, a rota temporária foi removida, o `route:clear` foi executado e o cache
ficou desligado. O estado final tem **23 rotas** e nenhum arquivo em
`bootstrap/cache/routes-*.php`.
