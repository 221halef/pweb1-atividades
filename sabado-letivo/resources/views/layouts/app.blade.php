<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Feira Digital do Sertão')</title>
</head>
<body>
    @include('partials.menu')

    <main>
        @yield('conteudo')
    </main>

    @if (session('sucesso'))
        <p style="color: green;">{{ session('sucesso') }}</p>
    @endif

    <footer>
        <p>Feira Digital do Sertão — Halef, 2026.</p>
    </footer>
</body>
</html>
