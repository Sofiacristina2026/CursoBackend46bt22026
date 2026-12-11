<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lente Viva | Estúdio de Fotografia</title>
    @include('styles.public')
    @include('styles.navbar')


    <!-- Fontes personalizadas do Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Great+Vibes&display=swap" rel="stylesheet">

</head>

<body class="pagina-inicial">@include('partials.navbar')<header class="hero">

        <div class="hero__fundo"></div>
        <div class="hero__escuro"></div>

        <!-- Conteúdo principal da tela inicial -->

        <div class="hero__conteudo">

            <p class="hero__topo">ESTÚDIO DE FOTOGRAFIA</p>

            <h1 class="hero__titulo">
                Lente<br>Viva
            </h1>

            <p class="hero__subtitulo">
                Ensaio corporativo, gestante, book, casamento, aniversário e recém-nascido —
                eternizando momentos únicos com acessibilidade de valores
            </p>

            <a href="#galeria" class="hero__botao">Clique aqui em baixo para ver alguns dos nossos trabalhos</a>

        </div>

        <!-- Indicador de rolagem da página -->

        <div class="hero__scroll">
            <span></span>
        </div>

    </header>


    <!-- ============ GALERIA DE FOTOGRAFIAS ============ -->

    <section class="galeria" id="galeria">

        <h2 class="galeria__titulo">Nossos trabalhos recentes</h2>

        <div class="galeria__grid">

            <figure class="galeria__item">
                <img src="{{ asset('fotos/principal.jpg') }}" alt="Ensaio artístico em estúdio">
            </figure>

            <figure class="galeria__item">
                <img src="{{ asset('fotos/seção de fotos.jpg') }}" alt="Ensaio editorial em preto e branco">
            </figure>

            <figure class="galeria__item">
                <img src="{{ asset('fotos/gestante.jpg') }}" alt="Ensaio fotográfico de gestante">
            </figure>

            <figure class="galeria__item">
                <img src="{{ asset('fotos/casamento.jpg') }}" alt="Ensaio fotográfico de casamento">
            </figure>

            <figure class="galeria__item">
                <img src="{{ asset('fotos/bebe.jpg') }}" alt="Ensaio fotográfico de recém-nascido">
            </figure>

            <figure class="galeria__item">
                <img src="{{ asset('fotos/aniversarios.jpg') }}" alt="Ensaio fotográfico de aniversário">
            </figure>
    </div>

    </section>

     <!-- ============ FUNCIONALIDADE DO BOTÃO  ============ -->

</body>

</html>


