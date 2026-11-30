<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo') | Feira Digital do Sertão</title>
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>
    @include('partials.menu')

    <main>
        @yield('conteudo')
    </main>

    <footer>Programação Web I | IFCE Campus Boa Viagem</footer>
</body>
</html>
