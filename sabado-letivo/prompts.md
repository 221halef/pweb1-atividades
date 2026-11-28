# Diário do LLM (R09)

LLM(s) usado(s): OpenCode (modelo Big Pickle), com consulta à documentação oficial do Laravel.

Classificação:
- **A** Funcionou de primeira
- **B** Funcionou com ajuste (diga o que corrigiu)
- **C** Não funcionou (cole o erro)
- **D** Inventou algo (arquivo, método, comando ou versão que não existe)

---

## Interação 1

- **Item:** R02
- **LLM:** OpenCode (Big Pickle)
- **Prompt:**
  > Crie as classes PHP do tema 01 em app/Domain/Feira: uma classe abstrata Produto com nome e preço privados, construtor com validação, getters, tipo(), calcularPreco() abstrato e paraArray(); as filhas ProdutoPorPeso e ProdutoUnitario. Todo arquivo com declare(strict_types=1) e namespace App\Domain\Feira.
- **Resumo da resposta:** Sugeriu três arquivos PSR-4, com `InvalidArgumentException` no construtor, `calcularPreco()` implementado de forma diferente nas filhas e `paraArray()` devolvendo nome/tipo/preço.
- **Classificação:** B
- **O que aconteceu / o que corrigi:** As classes funcionaram. Ao testar com `php artisan tinker` recebendo comandos por pipe, o terminal não imprimiu os resultados das expressões; rodei `php artisan tinker --execute="..."` com `dump()` para capturar a saída real.
- **O que aprendi:** O tinker interativo e o modo `--execute` mostram saídas diferentes; para registrar testes automatizados o `--execute` é mais confiável.

## Interação 2

- **Item:** R03
- **LLM:** OpenCode (Big Pickle)
- **Prompt:**
  > Crie em routes/web.php: GET /sobre em texto, GET /status devolvendo array, GET /simular/{quantidade} que cria ProdutoPorPeso e devolve o preço formatado, GET /manutencao com 503 e GET /inicio redirecionando para /. Teste com curl -i.
- **Resumo da resposta:** Rotas closures com `->where('quantidade', '[0-9]+(\.[0-9]+)?')`, `response(..., 503)` e `redirect()->route('inicio')`.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** `/status` respondeu `application/json`, `/manutencao` 503, `/inicio` 302 com `Location`, `/simular/2.5` devolveu "2.5 kg de Feijão de corda custam R$ 30,00" e `/simular/abc` deu 404.
- **O que aprendi:** Um array retornado por uma rota vira JSON automaticamente; a restrição `where` impede que a closure rode para valores inválidos.

## Interação 3

- **Item:** R04
- **LLM:** OpenCode (Big Pickle)
- **Prompt:**
  > Crie resources/views/layouts/app.blade.php com @yield('titulo'), @include('partials.menu'), @yield('conteudo') e rodapé; crie partials/menu.blade.php com links usando route(); crie inicio.blade.php e faça a rota / passar sistema e tema para a view com nome inicio.
- **Resumo da resposta:** Três views com herança Blade e o menu usando links nomeados; a rota `/` passando os dados via `view('inicio', [...])`.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** A página inicial montou as três views corretamente. Deixei o menu só com "Início" até as rotas dos itens seguintes existirem, como o enunciado pede.
- **O que aprendi:** `route()` gera URL pelo nome da rota, então o link acompanha mudanças de endereço.

## Interação 4

- **Item:** R05
- **LLM:** OpenCode (Big Pickle)
- **Prompt:**
  > Crie ProdutoController com criar(array $dados), itens() com três objetos de pelo menos duas filhas (incluindo os da sessão) e index() mandando para produtos.index; crie a view com @forelse mostrando nome, tipo() e calcularPreco(2), e a rota GET /produtos nomeada produtos.index.
- **Resumo da resposta:** Controller com `match()` para escolher a filha, `array_merge()` entre fixos e cadastrados, e view chamando o método polimórfico em cada objeto.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** A lista mostrou Feijão R$ 24,00, Rapadura R$ 8,00 e Queijo R$ 76,00 para quantidade 2 — cada filha calculou à sua maneira.
- **O que aprendi:** Polimorfismo aparece quando a mesma chamada resolve para implementações diferentes conforme a classe do objeto.

## Interação 5

- **Item:** R06
- **LLM:** OpenCode (Big Pickle)
- **Prompt:**
  > No ProdutoController, crie show(int $indice) com abort(404) se o índice não existir; crie a rota GET /produtos/{indice} com whereNumber, a view de detalhe com preços para 1, 2 e 5, link dos nomes na lista, view nao-encontrada com layout e Route::fallback como última rota.
- **Resumo da resposta:** `abort(404)` no controller e um `Route::fallback` devolvendo `response()->view('nao-encontrada', [], 404)`.
- **Classificação:** B
- **O que aconteceu / o que corrigi:** Sugeriu também criar `errors/404.blade.php` incluindo nossa view. Com isso as duas páginas 404 ficavam iguais; removi esse arquivo para que `/produtos/99` mostre a página padrão do Laravel e `/qualquer-coisa` mostre a nossa.
- **O que aprendi:** `abort(404)` e `Route::fallback` são caminhos diferentes: o primeiro vem do controller, o segundo do roteador quando nenhuma rota casa.

## Interação 6

- **Item:** R08
- **LLM:** OpenCode (Big Pickle)
- **Prompt:**
  > Como testar por curl -i um formulário Laravel com @csrf? Meu POST sem token deu 419. Mostre como enviar o token e manter a sessão entre as requisições.
- **Resumo da resposta:** Usar um cookie jar, fazer GET no formulário, ler o campo hidden `_token` e enviá-lo no POST junto com o cookie.
- **Classificação:** B
- **O que aconteceu / o que corrigi:** Tentei pegar o token do cookie `XSRF-TOKEN` e continuar dando 419; corrigi lendo o valor de `name="_token"` no HTML do formulário e reutilizando o cookie jar. Depois os quatro testes funcionaram.
- **O que aprendi:** O valor criptografado do cookie `XSRF-TOKEN` não é o mesmo que o campo `_token` esperado pelo middleware; 419 significa token ausente/inválido, não erro de validação.

## Interação 7

- **Item:** R09 (casos de teste)
- **LLM:** OpenCode (Big Pickle)
- **Prompt:**
  > Sugira 5 casos de teste para esta classe PHP, com entrada e resultado esperado (classe mãe Produto e filha ProdutoPorPeso/ProdutoUnitario coladas no prompt).
- **Resumo da resposta:** Casos com quantidade fracionária e inteira, preço zero, quantidade zero e quantidade fracionária em produto unitário.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** Executei os cinco no tinker; os quatro primeiros bateram com o esperado. O caso de quantidade fracionária em `ProdutoUnitario` mostrou a mensagem da regra da filha.
- **O que aprendi:** Pedir casos de teste ajuda a revelar regras que não tinha pensado em testar, mas ainda é preciso executar cada caso.

---

## Tarefa obrigatória 1: casos de teste da minha regra

**Prompt usado:**
> Sugira 5 casos de teste para esta classe PHP, com entrada e resultado esperado. (Colei o código de `app/Domain/Feira/Produto.php` e de `app/Domain/Feira/ProdutoPorPeso.php`/`ProdutoUnitario.php`.)

| Nº | Entrada (o que criei/chamei no tinker) | Resultado que o LLM esperava | Resultado real | Acertou? |
|---|---|---|---|---|
| 1 | `new ProdutoPorPeso('Feijão de corda', 12.0)->calcularPreco(2.5)` | 30.0 | `30` | Sim |
| 2 | `new ProdutoUnitario('Rapadura', 4.0)->calcularPreco(3)` | 12.0 | `12` | Sim |
| 3 | `new ProdutoUnitario('Rapadura', 4.0)->calcularPreco(2.5)` | `InvalidArgumentException` (não inteiro) | `InvalidArgumentException: Produtos unitários aceitam apenas números inteiros.` | Sim |
| 4 | `new ProdutoPorPeso('Queijo', 0)` | `InvalidArgumentException` (preço) | `InvalidArgumentException: O preço deve ser maior que zero.` | Sim |
| 5 | `new ProdutoPorPeso('Feijão', 12.0)->calcularPreco(0)` | `InvalidArgumentException` (quantidade) | `InvalidArgumentException: A quantidade deve ser maior que zero.` | Sim |
| 6 (meu) | `new ProdutoPorPeso('   ', 5.0)` | — | `InvalidArgumentException: O nome não pode ficar vazio.` | — |

**Saída do tinker:**
```
1: App\Domain\Feira\ProdutoPorPeso 30
2: 12
3: InvalidArgumentException: Produtos unitários aceitam apenas números inteiros.
4: InvalidArgumentException: O preço deve ser maior que zero.
5: InvalidArgumentException: A quantidade deve ser maior que zero.
6: InvalidArgumentException: O nome não pode ficar vazio.
```

## Tarefa obrigatória 2: verificação de uma explicação

- **Pergunta feita ao LLM:** _Para que serve o `@csrf` no Laravel? Por que um POST feito com curl sem token dá 419?_
- **Resumo da explicação do LLM:** O `@csrf` gera um campo oculto `_token` com o token da sessão; o middleware do grupo `web` compara esse valor com o token guardado na sessão. Um POST sem o token é rejeitado com 419 (Page Expired). O token também pode vir nos cabeçalhos `X-CSRF-TOKEN` ou `X-XSRF-TOKEN`.
- **Trecho da documentação oficial (com o link):** https://laravel.com/docs/12.x/csrf — "Anytime you define a 'POST', 'PUT', 'PATCH', or 'DELETE' HTML form in your application, you should include a hidden CSRF `_token` field in the form so that the CSRF protection middleware can validate the request. For convenience, you may use the `@csrf` Blade directive to generate the hidden token input field" e "The `Illuminate\Foundation\Http\Middleware\ValidateCsrfToken` middleware, which is included in the `web` middleware group by default, will automatically verify that the token in the request input matches the token stored in the session."
- **Veredito:** correta — a documentação confirma o campo oculto, o middleware no grupo `web`, a comparação com o token da sessão e os cabeçalhos alternativos. A única parte não dita literalmente na página é o código 419, que foi confirmado na prática pelo `curl -i` e pelo corpo "Page Expired".

---

## Resumo

| Classificação | Quantidade |
|---|---|
| A. Funcionou de primeira | 4 |
| B. Funcionou com ajuste | 3 |
| C. Não funcionou | 0 |
| D. Inventou algo | 0 |
| **Total** | 7 |

**Conclusão (3 a 5 linhas):** O LLM ajudou muito na parte mecânica: esqueleto de classes, rotas, Blade e controller saíram rápido e funcionaram. Atrapalhou quando sugeriu unificar as duas páginas 404 e quando confundiu o cookie `XSRF-TOKEN` com o campo `_token` do formulário; os dois casos só foram resolvidos lendo a saída real do curl e a documentação. No geral, usei as respostas como rascunho e validei tudo com tinker e `curl -i`.
