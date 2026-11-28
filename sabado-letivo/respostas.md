# Respostas: sábado letivo (28/11/2026)

Nome: Halef
Tema: 01 - Feira Digital do Sertão

## R02: Classes do domínio

### Saída do tinker
```
$ php artisan tinker --execute="..."
App\Domain\Feira\ProdutoPorPeso {#6368
  -nome: "Feijão de corda"
  -preco: 12.0
}
30.0
array:3 [
  "nome" => "Feijão de corda"
  "tipo" => "por kg"
  "preco" => 12.0
]
"Rapadura"
"por unidade"
12.0
InvalidArgumentException: O preço deve ser maior que zero.
```

a) Saída colada acima: objeto de `ProdutoPorPeso`, `calcularPreco(2.5)` = 30.0, `paraArray()`, objeto de `ProdutoUnitario` com `calcularPreco(3)` = 12.0 e a exceção ao criar um produto com preço 0.
b) Tabela de classes preenchida no README.md: sim.
c) O Composer usa PSR-4: o namespace `App\Domain\Feira` aponta para `app/Domain/Feira/` e o autoload procura o arquivo com o mesmo nome da classe (`Produto.php`, `ProdutoPorPeso.php`). Se o nome diferir, ele não encontra o arquivo e dá "Class not found".

## R03: Rotas rápidas

### Saídas
```
$ curl -i http://127.0.0.1:8000/status
HTTP/1.1 200 OK
Content-Type: application/json

{"sistema":"Feira Digital do Sertão","tema":"Tema 01","autor":"Halef","versao":"1.0"}

$ curl -i http://127.0.0.1:8000/manutencao
HTTP/1.1 503 Service Unavailable
Content-Type: text/html; charset=utf-8

Sistema em manutenção

$ curl -i http://127.0.0.1:8000/inicio
HTTP/1.1 302 Found
Location: http://127.0.0.1:8000
Content-Type: text/html; charset=utf-8
```

(Linhas de cabeçalho `Set-Cookie` omitidas para não expor tokens de sessão.)

a) Content-Type do /status: `application/json` (o Laravel converte o array em JSON) — Location do /inicio: `http://127.0.0.1:8000` (rota `/`).
b) `/simular/abc` dá 404. O `where('quantidade', '[0-9]+(\.[0-9]+)?')` não deixa a rota casar com "abc", então o roteador nem chega a chamar a closure.
c) Participaram a rota em `web.php`, a closure e a classe `App\Domain\Feira\ProdutoPorPeso` (o Model do domínio, que calcula o preço). Não houve controller nem view: a closure devolveu o texto direto com status 200.

## R04: Layout, menu e página inicial

a) `resources/views/layouts/app.blade.php`, `resources/views/partials/menu.blade.php` e `resources/views/inicio.blade.php`. O Blade substitui `@yield('titulo')` e `@yield('conteudo')` pelas seções da view filha e inclui o menu.
b) `route('inicio')` gera a URL a partir do nome da rota. Se o endereço mudar, todos os links que usam o nome acompanham; com `href="/"` seria preciso editar cada link na mão.

## R05: A lista pelo controller

a) É polimorfismo: a chamada é sempre `$produto->calcularPreco(2)`, mas cada filha implementa o método à sua maneira. `ProdutoPorPeso` usa o preço por kg (Feijão: R$ 24,00 e Queijo: R$ 76,00); `ProdutoUnitario` calcula por unidade (Rapadura: R$ 8,00). O PHP escolhe a implementação conforme a classe real do objeto.
b) GET /produtos -> rota em `web.php` -> `ProdutoController@index` -> `itens()` cria objetos de `App\Domain\Feira` (e remonta os que vieram da sessão) -> view `produtos.index` -> HTML 200. A classe do domínio entra no controller, como Model.

## R06: Detalhe, abort(404) e fallback

### Saídas
```
$ curl -i http://127.0.0.1:8000/produtos/99
HTTP/1.1 404 Not Found
Content-Type: text/html; charset=utf-8

$ curl -i http://127.0.0.1:8000/qualquer-coisa
HTTP/1.1 404 Not Found
Content-Type: text/html; charset=utf-8
```

a) `/produtos/99` casa com a rota `produtos.show`, o controller não acha o índice e chama `abort(404)`: aparece a página de erro padrão do Laravel ("Not Found"). `/qualquer-coisa` não casa com nenhuma rota, então quem responde é o `Route::fallback`, que devolve a view `nao-encontrada` com o layout do sistema.
b) Saídas coladas acima (cabeçalhos `Set-Cookie` omitidos).

## R07: JSON pelo controller

### Saídas
```
$ curl -i http://127.0.0.1:8000/produtos/json
HTTP/1.1 200 OK
Content-Type: application/json

[{"nome":"Feij\u00e3o de corda","tipo":"por kg","preco":12},{"nome":"Rapadura","tipo":"por unidade","preco":4},{"nome":"Queijo coalho","tipo":"por kg","preco":38}]
```

a) Saída colada acima.
b) Sem `paraArray()`, o JSON ficou `[{},{},{}]`: os atributos `private` não são visíveis para o `json_encode`/`JsonResponse`, então nenhum dado aparece. Com `paraArray()`, o próprio objeto devolve um array público com nome, tipo e preço; por isso voltei a usá-lo.

## R08: Formulário de cadastro

a) Testes (feitos no navegador/curl com cookie e token CSRF):
1. Enviar vazio: `The nome field is required.` e `The preco field is required.` (validação do Laravel) e o formulário volta com os campos.
2. Preço `abc`: `The preco field must be a number.` (validação `numeric`).
3. Preço `0`: `O preço deve ser maior que zero.` (exceção da classe `Produto`).
4. Cadastro certo (`unidade`, `Manga`, `3.5`): redireciona para `/produtos`, aparece "Manga cadastrado!" e o item entra na lista (índice 3). Também testei `Banana`, `2.5`, com a mesma saída.

b) No teste (3) quem recusou foi a classe de domínio: o `validate` aceita `0` como número. O `criar()` lançou `InvalidArgumentException`, o `catch` do controller chamou `back()->withErrors(['preco' => $e->getMessage()])->withInput()` e a view exibiu a mensagem via `@error('preco')`.

c)
```
HTTP/1.1 419 unknown status
```
O corpo mostra "Page Expired". O 419 acontece porque o `curl -X POST` não enviou o cookie de sessão nem o token `_token` gerado por `@csrf`; o middleware de CSRF do grupo `web` barrou a requisição.

d) A sessão guarda o array `$dados` (tipo, nome e preço) porque ele é só informação: strings e números. Nesta versão (Laravel 12.74.0) `config/session.php` não tem mais a chave `serialization` — a sessão é gravada como JSON criptografado. Um objeto com atributos `private` não sobreviveria a essa conversão com seus dados; por isso o `criar()` remonta o objeto a cada requisição.

e) Clique em "Cadastrar": 1ª requisição (GET `/produtos/novo`) busca o formulário com `@csrf`; depois o POST `/produtos` (2ª requisição) envia `_token` + dados -> rota `produtos.store` -> `ProdutoController@store` -> `validate` -> `criar()` (objeto `ProdutoUnitario`) -> `session()->push('produtos', $dados)` -> redirect 302 (3ª requisição, GET `/produtos`) -> `index()` remonta os objetos -> view `produtos.index` mostra a lista e a mensagem de sucesso da sessão. Ao todo, três requisições HTTP.

## R10: Testes finais e explicações

### route:list
```
$ php artisan route:list --except-vendor

  GET|HEAD   / ..................................... inicio › routes/web.php:7
  GET|HEAD   inicio ...................... inicio.redirect › routes/web.php:50
  GET|HEAD   manutencao ....................... manutencao › routes/web.php:35
  GET|HEAD   produtos ............... produtos.index › ProdutoController@index
  POST       produtos ............... produtos.store › ProdutoController@store
  GET|HEAD   produtos/json ............ produtos.json › ProdutoController@json
  GET|HEAD   produtos/novo ........ produtos.create › ProdutoController@create
  GET|HEAD   produtos/{indice} ........ produtos.show › ProdutoController@show
  GET|HEAD   simular/{quantidade} ................ simular › routes/web.php:28
  GET|HEAD   sobre ................................. sobre › routes/web.php:14
  GET|HEAD   status ............................... status › routes/web.php:19
  GET|HEAD   {fallbackPlaceholder} ......................... routes/web.php:54

                                                           Showing [12] routes
```
A tabela de rotas do README.md foi preenchida com essas rotas.

### Caminho de três requisições
1. Closure: GET /simular/2.5 -> rota (web.php) -> closure -> objeto `App\Domain\Feira\ProdutoPorPeso` -> `calcularPreco(2.5)` -> texto "2.5 kg de Feijão de corda custam R$ 30,00" -> HTML 200.
2. Controller e view: GET /produtos -> rota `produtos.index` (web.php) -> `ProdutoController@index` -> `itens()` cria objetos de `App\Domain\Feira` -> view `produtos.index` (que usa `layouts.app` e `partials.menu`) -> HTML 200.
3. JSON: GET /produtos/json -> rota `produtos.json` (web.php) -> `ProdutoController@json` -> `paraArray()` em cada objeto -> `response()->json($dados)` -> application/json 200.

### Perguntas de revisão
1. GET pede/consulta um recurso e não deveria mudar estado; POST envia dados para criar/alterar algo. Exemplo: GET /produtos mostra a lista; POST /produtos com `_token`, tipo, nome e preço cadastra um item na sessão.
2. `declare(strict_types=1)` liga a tipagem estrita nas chamadas de funções/métodos do arquivo. Com ele ligado, passar `'12'` (string) para um parâmetro `float` lança `TypeError`, em vez de converter o texto para `12.0` como aconteceria no modo coercitivo.
3. `private` esconde os atributos e obriga o acesso pelos getters, protegendo as regras da classe (ninguém muda o preço diretamente para zero). A view consegue mostrar o nome chamando `$produto->getNome()`, que é `public`.
4. `{{ $x }}` aplica `htmlspecialchars` (escapa HTML); `{!! $x !!}` imprime o conteúdo cru. `{{ }}` é mais seguro: se `$x` vier de um usuário com `<script>`, o script aparece como texto e não é executado (XSS).
5. Model: as classes em `app/Domain/Feira/` (sem banco de dados, são objetos comuns). View: `resources/views/**.blade.php`. Controller: `app/Http/Controllers/ProdutoController.php`, chamado pelas rotas em `routes/web.php`.
6. A rota nova nunca é encontrada: o `Route::fallback` casa com qualquer caminho não registrado e, se ela estiver abaixo dele, o fallback responde primeiro com 404. Por isso o fallback é a última rota do arquivo.
7. 200 = sucesso (páginas e JSON do sistema); 302 = redirecionamento (`/inicio` para `/`, e após o cadastro para a lista); 404 = não encontrado (`abort(404)` em `/produtos/99` e fallback); 419 = sessão/token CSRF inválido (POST sem `@csrf`); 503 = serviço indisponível (`/manutencao`).
