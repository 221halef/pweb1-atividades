# Atividades: Rotas, Views e Controllers no Laravel

Sistema: **Feira Digital do Sertão** (tema reaproveitado do trabalho de OO, mesmo domínio de produtos da feira).

## Atividade 01: Primeiras rotas

### O que eu fiz

1. No `routes/web.php`, adicionei duas rotas:
   - `GET /sobre`, que devolve um texto simples.
   - `GET /contato`, que devolve a view `contato`.
2. Criei `resources/views/contato.blade.php` com um HTML simples de contato do sistema.
3. Testei as duas rotas no navegador e com `curl.exe -i` (nesta máquina usei `curl`, compatível com o comando pedido).
4. Rodei `php artisan route:list` para listar as rotas registradas.

### Saídas do terminal

```text
$ curl.exe -i http://127.0.0.1:8000/sobre
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.12
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Mon, 30 Nov 2026 17:01:21 GMT

Sistema da Feira Digital do Sertão

$ curl.exe -i http://127.0.0.1:8000/contato
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.12
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Mon, 30 Nov 2026 17:01:21 GMT

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Contato | Feira Digital do Sertão</title>
</head>
<body>
    <h1>Contato</h1>
    <p>Este é o sistema da Feira Digital do Sertão, onde você encontra produtos do nosso território.</p>
    <p>Contato: coordenação do projeto, IFCE Campus Boa Viagem.</p>
</body>
</html>
```

> Observação: os valores de `Set-Cookie` foram omitidos no registro para não expor cookies da sessão, conforme as regras de privacidade do repositório.

```text
$ php artisan route:list

 GET|HEAD / .. routes/web.php:5
 GET|HEAD contato .. routes/web.php:13
 GET|HEAD sobre .. routes/web.php:9
 GET|HEAD storage/{path} .. storage.local › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:111
 PUT storage/{path} .. storage.local.upload › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:119
 GET|HEAD up .. Illuminate\Foundation › HealthCheck

 Showing [6] routes
```

### Prints

- Navegador `/sobre`: `prints/a01-sobre.png` (print a capturar na interface gráfica, se necessário).
- Navegador `/contato`: `prints/a01-contato.png` (print a capturar na interface gráfica, se necessário).

### Perguntas

**Qual é o Content-Type da rota `/sobre`? E da `/contato`? Por que são iguais, se uma devolve texto e a outra uma view?**

As duas responderam com `Content-Type: text/html; charset=utf-8`. São iguais porque, no fim, o que chega ao navegador é HTML. A rota `/sobre` devolveu uma string que o Laravel enviou como corpo de resposta HTML; a rota `/contato` devolveu uma view Blade que foi renderizada em HTML antes de ser enviada. O navegador recebe conteúdo HTML nos dois casos.

**Na saída do `route:list`, o que significa cada coluna?**

Na saída padrão mostrada pelo Artisan, a primeira coluna traz o(s) verbo(s) HTTP aceitos pela rota (`GET|HEAD`, `PUT` etc.). A coluna do meio mostra o URI/caminho registrado. A última coluna mostra a ação que será executada: uma closure apontando para `routes/web.php:linha`, ou um controller/handler interno do framework. No modo verboso (`-v`), também aparecem middlewares associados à rota.

## Atividade 02: Parâmetros na rota

### O que eu fiz

1. Acrescentei a rota `GET /produtos/{id}` com parâmetro tipado como `int` e restrição `->whereNumber('id')`.
2. Acrescentei a rota `GET /saudacao/{nome?}` com parâmetro opcional e valor padrão `visitante`.
3. Testei com `curl.exe -i` as URLs `/produtos/7`, `/produtos/abc`, `/saudacao` e `/saudacao/Ana`.

### Saídas do terminal

```text
$ curl.exe -i http://127.0.0.1:8000/produtos/7
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.12
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Mon, 30 Nov 2026 18:07:47 GMT

Detalhes do produto número 7
```

```text
$ curl.exe -i http://127.0.0.1:8000/produtos/abc
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.12
Cache-Control: no-cache, private
date: Mon, 30 Nov 2026 18:07:48 GMT
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Not Found</title>
        ...
    </head>
    <body class="antialiased bg-white text-black">
        <div class="relative flex items-top justify-center min-h-screen bg-white text-black sm:items-center sm:pt-0" role="main">
            <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
                <div class="flex items-center pt-8 sm:justify-start sm:pt-0">
                    <h1 class="px-4 text-lg text-black border-r border-gray-400">404</h1>
                    <div class="ml-4 text-lg text-black">Not Found</div>
                </div>
            </div>
        </div>
    </body>
</html>
```

```text
$ curl.exe -i http://127.0.0.1:8000/saudacao
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.12
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Mon, 30 Nov 2026 18:07:48 GMT

Olá, visitante!
```

```text
$ curl.exe -i http://127.0.0.1:8000/saudacao/Ana
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.12
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Mon, 30 Nov 2026 18:07:48 GMT

Olá, Ana!
```

> Observação: os valores de `Set-Cookie` foram omitidos no registro para não expor cookies da sessão.

### Perguntas

**Por que `/produtos/abc` devolve 404? Qual trecho do código causa isso?**

Devolve 404 porque o parâmetro `{id}` foi restrito a aceitar apenas números com `->whereNumber('id')`. Como `abc` não é numérico, o Laravel não considera essa rota como correspondente à URL e responde com 404 (rota não encontrada). O trecho responsável é:

```php
Route::get('/produtos/{id}', function (int $id) {
    return "Detalhes do produto número {$id}";
})->whereNumber('id');
```

**O que o `?` em `{nome?}` muda? O que acontece se você tirar o `= 'visitante'` e acessar `/saudacao`?**

O `?` torna o parâmetro opcional, então a rota casa tanto com `/saudacao/Ana` quanto com `/saudacao`. O `= 'visitante'` define o valor padrão quando nenhum nome é passado. Se eu tirar o valor padrão e acessar `/saudacao`, o Laravel não teria um valor para preencher o argumento `$nome`, o que causaria erro na execução da closure (parâmetro obrigatório ausente / erro de argumento). Ou seja, o `?` permite a ausência do segmento na URL, mas ainda é preciso ter um valor padrão ou tratar a ausência no código.

## Atividade 03: Rotas nomeadas, redirecionamento e 404 próprio

### O que eu fiz

1. Dei nome à rota de “sobre”: passei a rota para `/quem-somos` com `->name('sobre')`.
2. Na view `contato`, adicionei o link `<a href="{{ route('sobre') }}">Sobre o sistema</a>`.
3. Acrescentei `Route::redirect('/inicio', '/');` e um `Route::fallback(...)` retornando uma mensagem própria com status 404.
4. Testei com `curl.exe -i` as URLs `/inicio` e `/qualquer-coisa`.
5. Mudei a URL da rota `sobre` para `/quem-somos` mantendo o mesmo nome `sobre`; ao inspecionar o HTML da página de contato, o link já apontava para `/quem-somos`.

### Saídas do terminal

```text
$ curl.exe -i http://127.0.0.1:8000/inicio
HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.12
Cache-Control: no-cache, private
Date: Mon, 30 Nov 2026 18:08:40 GMT
Location: /
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="refresh" content="0;url='/'" />
        <title>Redirecting to /</title>
    </head>
    <body>
        Redirecting to <a href="/">/</a>.
    </body>
</html>
```

```text
$ curl.exe -i http://127.0.0.1:8000/qualquer-coisa
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.12
Cache-Control: no-cache, private
Date: Mon, 30 Nov 2026 18:08:40 GMT
Content-Type: text/html; charset=utf-8

Essa página não existe no sistema da Feira.
```

```text
$ curl.exe -s http://127.0.0.1:8000/contato | grep -n "Sobre"
11:    <p><a href="http://127.0.0.1:8000/quem-somos">Sobre o sistema</a></p>
```

> Observação: os valores de `Set-Cookie` foram omitidos no registro.

### Perguntas

**Na saída de `/inicio`, qual é o status e qual cabeçalho diz para onde ir? Onde vimos isso na Aula 01?**

O status é `302 Found` e o cabeçalho que indica o destino é `Location: /`. Isso foi visto na Aula 01 ao estudar redirecionamentos HTTP: o servidor responde com um código 3xx e o cabeçalho `Location` informa ao cliente qual URL deve ser acessada em seguida.

**Por que o link continuou funcionando depois que a URL mudou?**

Porque o link foi gerado com `route('sobre')`, usando o nome da rota, e não a URL fixa `/sobre`. Como o nome `sobre` continuou apontando para a rota (mesmo depois de mudar o caminho para `/quem-somos`), o Laravel resolveu automaticamente o novo endereço. Isso desacopla os links do caminho literal da rota.

## Atividade 04: Verbos HTTP e os erros 405 e 419

### O que eu fiz

1. Acrescentei a rota `POST /mensagem` retornando `"Mensagem recebida"`.
2. Testei `GET /mensagem` no navegador/curl e copiei a resposta.
3. Enviei um `POST /mensagem` pelo curl e colei a saída.
4. Preenchi a tabela de status.

### Saídas do terminal

```text
$ curl.exe -i http://127.0.0.1:8000/mensagem
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.12
Cache-Control: no-cache, private
Date: Mon, 30 Nov 2026 18:09:11 GMT
Content-Type: text/html; charset=utf-8

Essa página não existe no sistema da Feira.
```

```text
$ curl.exe -i -X POST http://127.0.0.1:8000/mensagem
HTTP/1.1 419 unknown status
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.12
Cache-Control: no-cache, private
date: Mon, 30 Nov 2026 18:09:11 GMT
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
...
        <title>Page Expired</title>
...
                        419                    </h1>
                    <div class="ml-4 text-lg text-black">
                        Page Expired                    </div>
...
</html>
```

> Observação: o `GET /mensagem` caiu no `Route::fallback`, por isso retornou o 404 personalizado do sistema em vez da página 405 padrão do Laravel. A rota `/mensagem` existe apenas como POST; sem o fallback, o comportamento esperado seria 405 Method Not Allowed.

### Tabela

| Situação | Status | O que significa |
|---|---:|---|
| GET em `/sobre` | 200 | A rota existe para GET e a requisição foi atendida com sucesso. |
| GET em `/inicio` | 302 | A rota existe, mas redireciona o cliente para outra URL (`/`). |
| GET em `/produtos/abc` | 404 | A URL não casou com a rota por causa da restrição `whereNumber('id')`; recurso/rota não encontrada. |
| GET em `/mensagem` | 404 | Não existe rota GET para `/mensagem`; neste projeto o `fallback` respondeu com 404 próprio. Sem fallback, o esperado seria 405. |
| POST em `/mensagem` pelo curl | 419 | A rota POST existe, mas a requisição foi rejeitada pela proteção CSRF por não enviar token válido. |

### Perguntas

**O POST pelo curl devolveu 419. Que proteção é essa? Qual cookie da atividade 02 da aula anterior tem relação com ela?**

É a proteção CSRF (Cross-Site Request Forgery) do Laravel. Ela exige que requisições que alteram estado (como POST) enviem um token válido, ligado à sessão do usuário. O cookie relacionado é o `XSRF-TOKEN` (e também o cookie de sessão, como `feira-digital-do-sertao-session`), que o Laravel usa para validar que a requisição veio de um formulário legítimo da aplicação.

**Como um formulário da sua própria página consegue passar por essa proteção? (Você vai fazer isso na atividade 09.)**

Incluindo o campo oculto gerado por `@csrf` dentro do formulário. O Blade gera um `<input type="hidden" name="_token" value="...">` com o token da sessão atual; quando o formulário é enviado, o Laravel compara esse token com o token da sessão e aceita a requisição.

## Atividade 05: Um layout para todas as páginas

### O que eu fiz

1. Criei o layout `resources/views/layouts/app.blade.php` com `@yield('titulo')`, `@yield('conteudo')`, `@include('partials.menu')` e link para `asset('css/estilo.css')`.
2. Criei `resources/views/partials/menu.blade.php` com links usando `route()` para `inicio`, `sobre` e `contato`.
3. Criei `public/css/estilo.css` com estilo simples para o sistema.
4. Transformei `contato` e `sobre` em views filhas usando `@extends('layouts.app')`, `@section` e `@endsection`. A rota `/quem-somos` passou a retornar a view `sobre`.
5. Abri as páginas e conferi o código-fonte com `curl` (equivalente ao Ctrl+U). Fiz também o teste de esquecer o `@endsection`.

### Saídas / evidências

```html
<!-- Trecho do Ctrl+U de /quem-somos -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sobre | Feira Digital do Sertão</title>
    <link rel="stylesheet" href="http://127.0.0.1:8000/css/estilo.css">
</head>
<body>
    <nav>
    <strong>Feira Digital do Sertão</strong>
    <a href="http://127.0.0.1:8000">Início</a>
    <a href="http://127.0.0.1:8000/quem-somos">Sobre</a>
    <a href="http://127.0.0.1:8000/contato">Contato</a>
</nav>
    <main>
            <h1>Sobre o sistema</h1>
    <p>Sistema da Feira Digital do Sertão, criado para apresentar produtos e informações da feira do território.</p>
    </main>
    <footer>Programação Web I | IFCE Campus Boa Viagem</footer>
</body>
</html>
```

Teste esquecendo `@endsection` na view `contato` (arquivo temporário com seção aberta e sem fechamento):

```text
# Saída observada ao acessar /contato sem @endsection (após limpar views compiladas)
HTTP/1.1 200 OK
...
<p>Esqueci o endsection</p>

<!DOCTYPE html>
<html lang="pt-BR">
...
    <main>
            </main>
...
</html>
```

O conteúdo da seção vazou para fora do layout e o `main` ficou vazio. Depois corrigi restaurando o `@endsection`.

### Perguntas

**O HTML que o navegador recebeu (Ctrl+U) tem `@extends` ou `@yield`? Por quê?**

Não. O navegador recebeu HTML puro já processado. As diretivas `@extends`, `@yield`, `@section` e `@include` são instruções do Blade; quem as interpreta é o Laravel/Blade no servidor, gerando o HTML final antes de enviar a resposta.

**Quem transformou o Blade em HTML?**

O motor de templates Blade, executado pelo Laravel no lado do servidor, durante o processamento da view.

**Por que o CSS fica em `public/css`, e não em `resources/views`? (Lembre do papel da pasta `public/`.)**

Porque `public/` é a pasta exposta pelo servidor web; arquivos nela podem ser acessados diretamente pelo navegador via URL (`/css/estilo.css`). Já `resources/views` contém arquivos-fonte das views Blade, que não devem ser servidos diretamente; eles são processados pelo Laravel.

**O que acontece se você esquecer o `@endsection`? Teste, copie o erro e corrija.**

No teste, ao remover o `@endsection` e limpar as views compiladas, a página renderizou de forma incorreta: o conteúdo apareceu fora do layout e o `main` ficou vazio, em vez de exibir a página montada corretamente. Isso mostra que a seção não foi fechada e o Blade não conseguiu encaixar o conteúdo no `@yield('conteudo')`. Corrigi adicionando o `@endsection` de volta.

## Atividade 06: Dados na view, diretivas e segurança

### O que eu fiz

1. Adicionei o link `Produtos` no menu com `route('produtos.index')`.
2. Criei a rota `GET /produtos` enviando uma lista de arrays para `produtos.index`.
3. Criei a view `resources/views/produtos/index.blade.php` estendendo o layout, com tabela, `@forelse`, `@empty` e destaque para preço > 30.
4. Testei o `@empty` deixando a lista vazia.
5. Testei XSS: inseri item com `<script>alert('invadido')</script>`, observei a saída com `{{ }}` (escapado) e com `{!! !!}` (não escapado). Depois voltei para `{{ }}` e removi o item malicioso.

### Saídas / evidências

Listagem normal:

```html
<tr>
    <td>Queijo coalho</td>
    <td>R$ 35,00</td>
    <td> <span class="destaque">Destaque</span> </td>
</tr>
<tr>
    <td>Rapadura</td>
    <td>R$ 6,50</td>
    <td></td>
</tr>
<tr>
    <td>Mel de abelha</td>
    <td>R$ 28,00</td>
    <td></td>
</tr>
```

Teste `@empty` (`$produtos = []`):

```html
<tbody>
    <tr><td colspan="3">Nenhum produto cadastrado.</td></tr>
</tbody>
```

Teste XSS com `{{ $produto['nome'] }}`:

```html
<td>&lt;script&gt;alert(&#039;invadido&#039;)&lt;/script&gt;</td>
```

Teste XSS com `{!! $produto['nome'] !!}`:

```html
<td><script>alert('invadido')</script></td>
```

### Perguntas

**Qual a diferença entre `{{ }}` e `{!! !!}`? Qual função da Aula 02 o `{{ }}` usa por baixo?**

`{{ }}` imprime o conteúdo escapando caracteres especiais de HTML, então tags viram texto. `{!! !!}` imprime o conteúdo cru, sem escapar, permitindo que HTML/JS seja interpretado pelo navegador. Por baixo, `{{ }}` usa escape de HTML (equivalente ao `htmlspecialchars`/`e()` do Laravel), como vimos na Aula 02 ao tratar saída segura para evitar XSS.

**Por que usar `@forelse` em vez de `@foreach` com um `@if` separado?**

Porque `@forelse` já trata os dois casos: quando há itens, percorre; quando a lista está vazia, executa o bloco `@empty`. Isso deixa a intenção mais clara e evita código extra para verificar se a coleção está vazia antes ou dentro do loop.

## Atividade 07: Tirando a lógica das rotas

### O que eu fiz

1. Criei o controller com `php artisan make:controller PaginaController`.
2. Implementei `inicio()`, `sobre()` e `contato()` retornando suas views.
3. Atualizei `routes/web.php` para usar `[PaginaController::class, 'metodo']`, mantendo os nomes `inicio`, `sobre` e `contato`.
4. Rodei `php artisan route:list` e comparei com a Atividade 01.
5. Testei erro proposital: troquei `sobre` por `sobr` na rota e acessei `/quem-somos`.

### Saídas do terminal

```text
$ php artisan make:controller PaginaController

 INFO Controller [app/Http/Controllers/PaginaController.php] created successfully.
```

```text
$ php artisan route:list

 GET|HEAD / .. inicio › PaginaController@inicio
 GET|HEAD contato .. contato › PaginaController@contato
 ANY inicio .. Illuminate\Routing › RedirectController
 POST mensagem .. routes/web.php:30
 GET|HEAD produtos .. produtos.index › routes/web.php:18
 GET|HEAD produtos/{id} .. routes/web.php:10
 GET|HEAD quem-somos .. sobre › PaginaController@sobre
 GET|HEAD saudacao/{nome?} .. routes/web.php:14
 GET|HEAD storage/{path} storage.local › vendor/laravel/framework/src/Illum…
 PUT storage/{path} storage.local.upload › vendor/laravel/framework/sr…
 GET|HEAD up .. Illuminate\Foundation › HealthCheck
 GET|HEAD {fallbackPlaceholder} .. routes/web.php:34

 Showing [12] routes
```

Erro proposital (método `sobr` inexistente):

```text
HTTP/1.1 500 Internal Server Error
...
Call to undefined method App\Http\Controllers\PaginaController::sobr()
...
Route Context
controller: App\Http\Controllers\PaginaController@sobr
route name: sobre
middleware: web
```

### Perguntas

**O que mudou na coluna de ação do `route:list`?**

Antes, as rotas `/`, `/sobre` e `/contato` apontavam para closures em `routes/web.php:linha`. Agora a coluna de ação mostra o controller e método, por exemplo `PaginaController@inicio`, `PaginaController@sobre`, `PaginaController@contato`. Isso indica que a lógica saiu da closure da rota e foi para métodos do controller.

**Qual é o namespace do `PaginaController`? Por que ele bate com a pasta onde o arquivo está? (Lembre do PSR-4.)**

O namespace é `App\Http\Controllers`. Ele bate com a pasta `app/Http/Controllers` por causa do autoload PSR-4 configurado no Composer/Laravel: o prefixo `App\` é mapeado para a pasta `app/`. Assim, o caminho do namespace corresponde ao caminho do arquivo.

**O que acontece se você errar o nome do método na rota (por exemplo, `'sobr'`)? Teste, copie o erro e corrija.**

O Laravel encontra a classe do controller, mas não encontra o método informado. Ao acessar a rota, ocorre erro interno: `Call to undefined method App\Http\Controllers\PaginaController::sobr()` (HTTP 500). Corrigi voltando o nome do método para `sobre` e limpando o cache de rotas.

## Atividade 08: Um controller para o seu tema

### O que eu fiz

1. Copiei `app/Domain` do `sabado-letivo` para `aula05-mvc`, reutilizando `Produto`, `ProdutoPorPeso` e `ProdutoUnitario`.
2. Criei `ProdutoController` com `php artisan make:controller ProdutoController`.
3. No controller, implementei:
   - método privado `produtos()` montando pelo menos 4 objetos de classes filhas diferentes;
   - `index()` enviando a lista para `produtos.index`;
   - `show(int $id)` enviando um item para `produtos.show` ou `abort(404)` se não existir.
4. Substituí as rotas de `/produtos` pelas rotas do controller, com nomes `produtos.index` e `produtos.show`.
5. Nas views, usei getters (`getNome()`, `getPreco()`) e chamei `tipo()` e `calcularPreco(2)`, método sobrescrito nas classes filhas.
6. Testei `/produtos`, `/produtos/1` e `/produtos/99`.

### Saídas do terminal

```text
$ curl.exe -i http://127.0.0.1:8000/produtos | head -20
HTTP/1.1 200 OK
...
<title>Produtos | Feira Digital do Sertão</title>
```

```html
<tbody>
    <tr>
        <td>1</td><td>Queijo coalho</td><td>por unidade</td><td>R$ 35,00</td><td>R$ 70,00</td>
    </tr>
    <tr>
        <td>2</td><td>Feijão de corda</td><td>por kg</td><td>R$ 12,00</td><td>R$ 24,00</td>
    </tr>
    <tr>
        <td>3</td><td>Rapadura</td><td>por unidade</td><td>R$ 6,50</td><td>R$ 13,00</td>
    </tr>
    <tr>
        <td>4</td><td>Farinha de mandioca</td><td>por kg</td><td>R$ 8,00</td><td>R$ 16,00</td>
    </tr>
</tbody>
```

```text
$ curl.exe -i http://127.0.0.1:8000/produtos/1 | head -20
HTTP/1.1 200 OK
...
<title>Detalhe do produto | Feira Digital do Sertão</title>
```

```text
$ curl.exe -i http://127.0.0.1:8000/produtos/99 | head -20
HTTP/1.1 404 Not Found
...
<title>Not Found</title>
...
                        404                    </h1>
                    <div class="ml-4 text-lg text-black">
                        Not Found                    </div>
```

### Perguntas

**Na listagem, o mesmo método dá resultados diferentes para cada item. Que conceito da Aula 03 é esse?**

É polimorfismo. O método `calcularPreco(2)` (e também `tipo()`) é chamado da mesma forma em todos os itens, mas cada classe filha implementa seu próprio comportamento: `ProdutoUnitario` calcula por unidade inteira, enquanto `ProdutoPorPeso` calcula por peso.

**O que o `abort(404)` faz? Qual status aparece no `curl.exe -i` de `/produtos/99`?**

`abort(404)` interrompe a execução e faz o Laravel devolver imediatamente uma resposta de erro 404. No teste de `/produtos/99`, o `curl -i` mostrou `HTTP/1.1 404 Not Found`.

**Quem chama o seu controller? Descreva o caminho desde a URL até a view.**

Quem chama o controller é o roteador do Laravel. O caminho é: o navegador/curl faz a requisição HTTP para a URL; o `public/index.php` recebe e entrega para o kernel/aplicação Laravel; o roteador verifica `routes/web.php`, encontra a rota correspondente e despacha para o método do `ProdutoController`; o método busca/monta os dados de domínio e retorna `view(...)`; o Blade renderiza a view em HTML; o Laravel envia a resposta HTTP ao cliente.

## Atividade 09: Formulário com validação

### O que eu fiz

1. Criei as rotas `GET /produtos/create` e `POST /produtos`, com nomes `produtos.create` e `produtos.store`.
2. Implementei `create()` e `store(Request $request)` no `ProdutoController`.
3. Criei `resources/views/produtos/create.blade.php` com `@csrf`, `old()` e `@error`.
4. No `store`, validei `nome` e `preco`, criei um `ProdutoUnitario`, guardei em sessão (`produtos_cadastrados`) e redirecionei com `with('sucesso', ...)`.
5. No `index`, juntei os produtos fixos com os cadastrados na sessão. No layout, exibi `session('sucesso')`.
6. Testei envio vazio, preço `abc`, envio correto e envio sem `@csrf`.

### Saídas do terminal

Envio com campos vazios (POST redireciona de volta para o create):

```text
HTTP/1.1 302 Found
Location: http://127.0.0.1:8000/produtos/create
```

Erros exibidos ao voltar ao formulário:

```html
<p class="erro">The nome field is required.</p>
...
<input name="preco" value="">
<p class="erro">The preco field is required.</p>
```

Envio com `preco=abc`:

```text
HTTP/1.1 302 Found
Location: http://127.0.0.1:8000/produtos/create
```

```html
<input name="preco" value="abc">
<p class="erro">The preco field must be a number.</p>
```

Envio correto (`nome=Bolo de milho`, `preco=12.50`):

```text
HTTP/1.1 302 Found
Location: http://127.0.0.1:8000/produtos
```

Página de produtos após o redirect:

```html
<p class="sucesso">Cadastro realizado!</p>
...
<td>5</td>
<td>Bolo de milho</td>
<td>por unidade</td>
<td>R$ 12,50</td>
<td>R$ 25,00</td>
```

Envio sem `@csrf`:

```text
HTTP/1.1 419 unknown status
...
<title>Page Expired</title>
...
                        419                    </h1>
                    <div class="ml-4 text-lg text-black">
                        Page Expired                    </div>
```

### Perguntas

**Quando a validação falha, por que os campos continuam preenchidos? Quem faz isso?**

Porque o Laravel guarda os dados enviados na sessão como *old input* quando a validação falha e redireciona de volta. Na view, a função/helper `old('campo')` recupera esse valor e o coloca de volta no input. Assim o usuário não precisa digitar tudo novamente.

**Por que o `store` redireciona em vez de mostrar uma view diretamente? (Pense no que acontece se o usuário apertar F5.)**

Para aplicar o padrão Post/Redirect/Get. Se o `store` retornasse uma view diretamente após o POST, apertar F5 reenviaria o formulário e poderia duplicar o cadastro. Com o redirect para `produtos.index`, o F5 recarrega apenas um GET da listagem, sem reenviar o POST.

**Os itens cadastrados continuam lá depois que você fecha o navegador? Por quê? O que vai resolver isso nas próximas aulas?**

Não de forma garantida/durável como em banco de dados: eles ficam na sessão. Dependendo da configuração e do fechamento da sessão/navegador, podem ser perdidos. A sessão é armazenamento temporário ligado ao usuário. O que vai resolver isso de forma persistente nas próximas aulas é salvar os dados em banco de dados (migrations, models/Eloquent).

## Atividade 10: Um CRUD com resource controller

### O que eu fiz

1. Criei `PedidoController` com `php artisan make:controller PedidoController --resource`.
2. Registrei `Route::resource('pedidos', PedidoController::class);`.
3. Rodei `php artisan route:list --name=pedidos` e preenchi a tabela.
4. Implementei `index`, `create`, `store`, `show` e `destroy`, guardando pedidos na sessão com validação e mensagens de sucesso.
5. Na listagem, adicionei formulário de exclusão com `@csrf` e `@method('DELETE')`.
6. Testei listagem vazia, cadastro, detalhe, exclusão e `curl -X DELETE` (sem token deu 419; com token/_method por POST deu 302 para index).

### Saídas do terminal

```text
$ php artisan make:controller PedidoController --resource

 INFO Controller [app/Http/Controllers/PedidoController.php] created successfully.
```

```text
$ php artisan route:list --name=pedidos

 GET|HEAD pedidos .. pedidos.index › PedidoController@index
 POST pedidos .. pedidos.store › PedidoController@store
 GET|HEAD pedidos/create .. pedidos.create › PedidoController@create
 GET|HEAD pedidos/{pedido} .. pedidos.show › PedidoController@show
 PUT|PATCH pedidos/{pedido} .. pedidos.update › PedidoController@update
 DELETE pedidos/{pedido} pedidos.destroy › PedidoController@destroy
 GET|HEAD pedidos/{pedido}/edit . pedidos.edit › PedidoController@edit

 Showing [7] routes
```

Listagem vazia:

```html
<tr><td colspan="5">Nenhum pedido cadastrado.</td></tr>
```

Cadastro (POST /pedidos):

```text
HTTP/1.1 302 Found
Location: http://127.0.0.1:8000/pedidos
```

Após cadastro:

```html
<p class="sucesso">Pedido cadastrado!</p>
...
<td>0</td><td>Maria</td><td>Queijo coalho</td><td>2</td>
```

Detalhe (`/pedidos/0`):

```html
<h1>Pedido #0</h1>
<p><strong>Cliente:</strong> Maria</p>
<p><strong>Produto:</strong> Queijo coalho</p>
<p><strong>Quantidade:</strong> 2</p>
```

Exclusão via curl DELETE direto (sem token CSRF):

```text
$ curl.exe -i -X DELETE http://127.0.0.1:8000/pedidos/0
HTTP/1.1 419 unknown status
...
<title>Page Expired</title>
...
419
Page Expired
```

Exclusão via formulário (POST com `_token` e `_method=DELETE`):

```text
HTTP/1.1 302 Found
Location: http://127.0.0.1:8000/pedidos
```

```html
<p class="sucesso">Pedido excluído!</p>
...
<tr><td colspan="5">Nenhum pedido cadastrado.</td></tr>
```

### Tabela resource

| Método do controller | Verbo HTTP | URI | Nome da rota | Para que serve |
|---|---|---|---|---|
| index | GET/HEAD | /pedidos | pedidos.index | Listar pedidos |
| create | GET/HEAD | /pedidos/create | pedidos.create | Mostrar formulário de criação |
| store | POST | /pedidos | pedidos.store | Receber e salvar novo pedido |
| show | GET/HEAD | /pedidos/{pedido} | pedidos.show | Mostrar detalhe de um pedido |
| edit | GET/HEAD | /pedidos/{pedido}/edit | pedidos.edit | Mostrar formulário de edição |
| update | PUT/PATCH | /pedidos/{pedido} | pedidos.update | Atualizar pedido existente |
| destroy | DELETE | /pedidos/{pedido} | pedidos.destroy | Excluir pedido |

### Perguntas

**HTML só envia formulários com GET ou POST. Como o Laravel sabe que o botão de excluir é um DELETE?**

Porque o formulário inclui `@method('DELETE')`, que gera um campo oculto `_method=DELETE`. O Laravel lê esse campo e faz *method spoofing*, tratando a requisição como DELETE mesmo tendo sido enviada como POST.

**Qual status o `curl.exe -X DELETE` devolveu? Por quê?**

Devolveu `419 Page Expired`. O endpoint DELETE existe, mas a requisição não passou pela proteção CSRF: faltou token de sessão válido. Por isso o Laravel rejeitou a requisição antes de executar o destroy.

**Compare: quantas linhas de rota você escreveu na atividade 09 para duas ações, e quantas aqui para sete? Que vantagem e que cuidado isso traz?**

Na atividade 09, escrevi 2 rotas para `create` e `store`. Na atividade 10, escrevi 1 linha (`Route::resource('pedidos', PedidoController::class);`) para registrar as 7 rotas do CRUD. A vantagem é padronização e menos código repetido, seguindo convenções do Laravel. O cuidado é que a convenção cria todas as rotas/métodos esperados; é preciso implementar os métodos necessários, controlar acesso/validação e, se algum não for usado, limitar com `only/except` ou tratar adequadamente.

