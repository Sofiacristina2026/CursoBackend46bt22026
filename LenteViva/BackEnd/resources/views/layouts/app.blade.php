<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Painel') | Lente Viva Estúdio</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

@include('partials.navbar')

<main class="container">
    @include('partials.alerts')

    @yield('conteudo')
</main>

<footer>
    <strong>LENTE VIVA ESTÚDIO</strong> &mdash; Ensaio Corporativo, Gestante e Book de Fotos<br>
    Projeto Integrador SENAI-SP &copy; {{ date('Y') }}
</footer>

</body>
</html>
