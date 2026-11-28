# Sábado letivo (28/11/2026): do PHP ao Laravel com apoio de LLM

**Aluno(a):** Halef
**Tema:** 01 - Feira Digital do Sertão
**Problema que o sistema resolve:** Organizar e consultar os produtos vendidos na feira, com preços calculados por peso ou por unidade.
**Versão do Laravel:** Laravel Framework 12.74.0

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
sed -i 's/^SESSION_DRIVER=database/SESSION_DRIVER=file/' .env
php artisan migrate
php artisan serve
```

Acesse `http://127.0.0.1:8000`.

## Classes do domínio (R02)

Pasta: `app/Domain/Feira/`

| Classe | Mãe ou filha | O que o método polimórfico faz nela |
|---|---|---|
| `App\Domain\Feira\Produto` | mãe (abstrata) | declara `calcularPreco(float $quantidade): float` e `tipo()`; valida nome/preço e implementa `paraArray()` |
| `App\Domain\Feira\ProdutoPorPeso` | filha | `tipo()` devolve "por kg"; `calcularPreco()` multiplica o preço por qualquer quantidade positiva |
| `App\Domain\Feira\ProdutoUnitario` | filha | `tipo()` devolve "por unidade"; `calcularPreco()` exige quantidade inteira positiva antes de multiplicar |

## Rotas (R10)

| Verbo | Endereço | Nome | Quem atende |
|---|---|---|---|
| GET | / | inicio | closure + view `inicio` |
| GET | /sobre | sobre | closure (texto) |
| GET | /status | status | closure (array -> JSON) |
| GET | /simular/{quantidade} | simular | closure + `ProdutoPorPeso` |
| GET | /manutencao | manutencao | closure (503) |
| GET | /inicio | inicio.redirect | closure (302 para `/`) |
| GET | /produtos | produtos.index | `ProdutoController@index` + view `produtos.index` |
| GET | /produtos/novo | produtos.create | `ProdutoController@create` + view `produtos.create` |
| POST | /produtos | produtos.store | `ProdutoController@store` |
| GET | /produtos/json | produtos.json | `ProdutoController@json` (JSON) |
| GET | /produtos/{indice} | produtos.show | `ProdutoController@show` + view `produtos.show` |
| GET | qualquer outro | — | `Route::fallback` + view `nao-encontrada` (404) |
