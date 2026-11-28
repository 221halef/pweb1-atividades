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
| _(Produto)_ | mãe (abstrata) | _(declara `calcularPreco`)_ |
| | filha | |
| | filha | |

## Rotas (R10)

| Verbo | Endereço | Nome | Quem atende |
|---|---|---|---|
| GET | / | inicio | closure + view inicio |
| | | | |
