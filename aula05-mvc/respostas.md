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

