<style>/* =========================================================
   LENTE VIVA ESTÚDIO — Página Inicial
   Identidade: preto e branco com detalhes em vermelho
   ========================================================= */

:root {
    --preto: #0a0a0a;
    --branco: #ffffff;
    --cinza-claro: #f4f4f4;
    --cinza: #8a8a8a;
    --vermelho: #6b2031;
    --fonte: 'Montserrat', 'Segoe UI', sans-serif;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    font-family: var(--fonte);
    background: var(--branco);
    color: var(--preto);
    line-height: 1.6;
}

img {
    display: block;
    width: 100%;
}

a {
    text-decoration: none;
    color: inherit;
}

/* =========================================================
   HERO / TELA INICIAL
   ========================================================= */
.hero {
    position: relative;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    color: var(--branco);
    overflow: hidden;
}

/* Foto de fundo (Tela inicial.jpg) */
.hero__fundo {
    position: absolute;
    inset: 0;
    background: url('/fotos/foto%20principal.png') center 30% / cover no-repeat;
    filter: grayscale(100%) brightness(0.75);
    transform: scale(1.02);
}

/* Camada escura para o texto ficar legível */
.hero__escuro {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to bottom,
        rgba(0, 0, 0, 0.55) 0%,
        rgba(0, 0, 0, 0.25) 45%,
        rgba(0, 0, 0, 0.75) 100%
    );
}

/* ---------- Navegação ---------- */
.nav {
    position: relative;
    z-index: 10;
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    align-items: center;
    gap: 24px;
    padding: 28px 6vw;
}

.nav__esquerda,
.nav__direita {
    display: flex;
    list-style: none;
    gap: 38px;
}

.nav__esquerda {
    justify-content: flex-end;
}

.nav__direita {
    justify-content: flex-start;
}

.nav__link {
    font-size: 12px;
    font-weight: 500;
    letter-spacing: 3px;
    color: rgba(255, 255, 255, 0.85);
    padding-bottom: 4px;
    border-bottom: 1px solid transparent;
    transition: color 0.25s, border-color 0.25s;
}

.nav__link:hover,
.nav__link--ativo {
    color: var(--branco);
    border-bottom-color: var(--vermelho);
}

.nav__logo {
    font-size: 22px;
    font-weight: 700;
    letter-spacing: 6px;
    text-align: center;
    white-space: nowrap;
    color: var(--branco);
}

.nav__logo--destaque {
    color: var(--vermelho);
}

/* ---------- Conteúdo do hero ---------- */
.hero__conteudo {
    position: relative;
    z-index: 5;
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 40px 6vw 80px;
}

.hero__topo {
    font-size: 13px;
    font-weight: 500;
    letter-spacing: 8px;
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 22px;
}

.hero__titulo {
    font-family: 'Great Vibes', cursive;
    font-size: clamp(42px, 6.5vw, 86px);
    font-weight: 400;
    letter-spacing: 2px;
    line-height: 1.25;
    text-transform: none;
    max-width: 100%;
    margin-bottom: 26px;
    text-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
}

.hero__subtitulo {
    max-width: 620px;
    font-size: 15px;
    font-weight: 300;
    letter-spacing: 1px;
    color: rgba(255, 255, 255, 0.85);
    margin-bottom: 42px;
}

.hero__botao {
    display: inline-block;
    padding: 15px 46px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 4px;
    color: var(--branco);
    background: var(--vermelho);
    border: 1px solid var(--vermelho);
    transition: background 0.25s, color 0.25s;
}

.hero__botao:hover {
    background: transparent;
    color: var(--branco);
}

/* Indicador de rolagem */
.hero__scroll {
    position: absolute;
    bottom: 28px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 5;
    width: 24px;
    height: 40px;
    border: 2px solid rgba(255, 255, 255, 0.6);
    border-radius: 14px;
    display: flex;
    justify-content: center;
}

.hero__scroll span {
    width: 3px;
    height: 8px;
    margin-top: 7px;
    background: var(--branco);
    border-radius: 2px;
    animation: rolar 1.6s infinite;
}

@keyframes rolar {
    0%   { opacity: 1; transform: translateY(0); }
    100% { opacity: 0; transform: translateY(14px); }
}

/* =========================================================
   GALERIA — MY LATEST WORKS
   ========================================================= */
.galeria {
    background: var(--branco);
    padding: 90px 6vw 70px;
}

.galeria__titulo {
    text-align: center;
    font-size: clamp(20px, 3vw, 28px);
    font-weight: 600;
    letter-spacing: 8px;
    margin-bottom: 55px;
    position: relative;
    padding-bottom: 18px;
}

.galeria__titulo::after {
    content: "";
    position: absolute;
    left: 50%;
    bottom: 0;
    transform: translateX(-50%);
    width: 54px;
    height: 3px;
    background: var(--vermelho);
}

.galeria__grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 26px;
    max-width: 1180px;
    margin: 0 auto;
}

.galeria__item {
    overflow: hidden;
    background: var(--cinza-claro);
    aspect-ratio: 4 / 3;
}

.galeria__item img {
    height: 100%;
    object-fit: cover;
    filter: grayscale(100%);
    transform: scale(1);
    transition: filter 0.5s, transform 0.6s;
}

.galeria__item:hover img {
    filter: grayscale(0%);
    transform: scale(1.06);
}

.galeria__item--oculto {
    display: none;
}

.galeria__acao {
    text-align: center;
    margin-top: 50px;
}

.galeria__botao {
    font-family: var(--fonte);
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 4px;
    color: var(--preto);
    background: transparent;
    border: 2px solid var(--preto);
    padding: 14px 44px;
    cursor: pointer;
    transition: background 0.25s, color 0.25s, border-color 0.25s;
}

.galeria__botao:hover:not(:disabled) {
    background: var(--vermelho);
    border-color: var(--vermelho);
    color: var(--branco);
}

.galeria__botao:disabled {
    opacity: 0.4;
    cursor: default;
}

/* =========================================================
   SOBRE
   ========================================================= */
.sobre {
    background: var(--preto);
    color: var(--branco);
    padding: 95px 6vw;
    text-align: center;
}

.sobre__conteudo {
    max-width: 720px;
    margin: 0 auto;
}

.sobre__topo {
    font-size: 12px;
    font-weight: 500;
    letter-spacing: 6px;
    color: var(--vermelho);
    margin-bottom: 18px;
}

.sobre__titulo {
    font-size: clamp(24px, 4vw, 40px);
    font-weight: 700;
    letter-spacing: 6px;
    line-height: 1.3;
    margin-bottom: 26px;
}

.sobre__texto {
    font-size: 15px;
    font-weight: 300;
    letter-spacing: 0.5px;
    color: rgba(255, 255, 255, 0.78);
    margin-bottom: 38px;
}

.sobre__botao {
    display: inline-block;
    padding: 14px 42px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 4px;
    color: var(--branco);
    border: 2px solid var(--vermelho);
    background: var(--vermelho);
    transition: background 0.25s, color 0.25s;
}

.sobre__botao:hover {
    background: transparent;
    color: var(--vermelho);
}

/* =========================================================
   RODAPÉ / CONTATO
   ========================================================= */
.rodape {
    background: var(--preto);
    color: rgba(255, 255, 255, 0.75);
    text-align: center;
    padding: 50px 6vw 40px;
    border-top: 1px solid rgba(255, 255, 255, 0.12);
}

.rodape__logo {
    font-size: 18px;
    font-weight: 700;
    letter-spacing: 6px;
    color: var(--branco);
    margin-bottom: 14px;
}

.rodape__logo span {
    color: var(--vermelho);
}

.rodape__info {
    font-size: 12px;
    letter-spacing: 2px;
    margin-bottom: 10px;
}

.rodape__contato {
    font-size: 13px;
    letter-spacing: 1px;
    margin-bottom: 22px;
}

.rodape__copy {
    font-size: 11px;
    letter-spacing: 1px;
    color: rgba(255, 255, 255, 0.45);
}

/* =========================================================
   RESPONSIVO
   ========================================================= */
@media (max-width: 900px) {
    .nav {
        grid-template-columns: 1fr;
        justify-items: center;
        gap: 16px;
        padding: 22px 5vw;
    }

    .nav__esquerda,
    .nav__direita {
        justify-content: center;
        gap: 26px;
    }

    .nav__logo {
        order: -1;
        font-size: 19px;
        letter-spacing: 5px;
    }

    .hero__titulo {
        letter-spacing: 1px;
    }

    .galeria__grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }
}

@media (max-width: 560px) {
    .nav__link {
        font-size: 11px;
        letter-spacing: 2px;
    }

    .hero__titulo {
        letter-spacing: 1px;
    }

    .hero__topo {
        letter-spacing: 4px;
        font-size: 11px;
    }

    .galeria__grid {
        grid-template-columns: 1fr;
    }
}

/* =========================================================
   PORTFÓLIO EDITORIAL
   Estética minimalista e artística
   ========================================================= */

/* CONFIGURAÇÕES GERAIS */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html,
body {
    width: 100%;
    min-height: 100%;
}

body {
    font-family: 'Montserrat', sans-serif;
    background: #ffffff;
    color: #000000;
    overflow-x: hidden;
}


/* =========================================================
   CAPA PRINCIPAL
   ========================================================= */

.capa-editorial {
    position: relative;
    width: 100%;
    min-height: 100vh;
    height: 100vh;
    background: #ffffff;
    overflow: hidden;
}


/* =========================================================
   FLORES
   ========================================================= */

.capa-flor {
    position: absolute;
    height: auto;
    object-fit: contain;

    /* Transforma a flor vinho em preto e branco */
    filter: grayscale(100%) contrast(1.15);

    opacity: 0.85;
    pointer-events: none;
    z-index: 1;
}

.capa-flor-esquerda {
    width: 36%;
    left: -3%;
    top: 19%;
    transform: rotate(-10deg);
}

.capa-flor-direita {
    width: 25%;
    right: -3%;
    top: 34%;
    transform: rotate(12deg);
}


/* =========================================================
   TEXTO THIS IS MY
   ========================================================= */

.capa-texto-lateral {
    position: absolute;
    left: 35%;
    top: 59%;

    transform: translateY(-50%);

    display: flex;
    flex-direction: column;
    align-items: flex-end;

    font-size: clamp(25px, 3vw, 40px);
    font-weight: 800;
    line-height: 0.88;

    z-index: 3;
}


/* =========================================================
   ÁREA DO CRACHÁ
   ========================================================= */

.capa-area-cracha {
    position: absolute;

    left: 50%;
    top: 50%;

    transform: translate(-50%, -43%);

    width: 205px;
    height: 400px;

    display: flex;
    align-items: center;
    flex-direction: column;

    z-index: 4;
}


/* CORDÃO */

.capa-cordao {
    position: absolute;

    width: 35px;
    height: 300px;

    top: -300px;

    background: repeating-linear-gradient(90deg,
            #e5e2df 0px,
            #e5e2df 2px,
            #fafafa 3px,
            #fafafa 5px);

    z-index: -1;
}


/* ARGOLA */

.capa-argola {
    position: absolute;

    top: -22px;

    width: 28px;
    height: 28px;

    border: 3px solid #aaaaaa;
    border-radius: 50%;

    background: linear-gradient(90deg,
            #aaaaaa,
            #ffffff,
            #888888);

    z-index: 2;
}


/* =========================================================
   CRACHÁ
   ========================================================= */

.capa-cracha {
    position: absolute;
    top: 0;

    width: 205px;
    height: 275px;

    padding: 15px;

    background: #ffffff;

    border: 5px solid #e6e6e6;
    border-radius: 13px;

    box-shadow:
        0 5px 10px rgba(0, 0, 0, 0.12),
        0 12px 20px rgba(0, 0, 0, 0.10);

    text-align: center;
}


/* TÍTULO DO CRACHÁ */

.capa-cracha-titulo {
    font-size: 23px;
    font-weight: 900;

    line-height: 0.9;
    text-align: left;

    margin-bottom: 12px;
}

.capa-cracha-titulo span {
    display: block;

    font-size: 13px;
    font-weight: 600;

    letter-spacing: 3px;
}


/* FOTO */

.capa-foto {
    display: block;

    width: 75px;
    height: 85px;

    margin: 0 auto 10px;

    object-fit: cover;
    object-position: center;

    border: 1px solid #dddddd;
}


/* INFORMAÇÕES */

.capa-informacoes {
    text-align: left;

    font-size: 8px;
    line-height: 2.5;
}

.capa-informacoes p {
    border-bottom: 1px dotted #999999;
}

.capa-informacoes strong {
    font-weight: 700;
}


/* =========================================================
   TÍTULO PORTFOLIO
   ========================================================= */

.capa-titulo {
    position: absolute;

    left: 59%;
    top: 50%;

    transform: translateY(-50%);

    font-size: clamp(65px, 9.5vw, 125px);

    font-weight: 900;
    line-height: 0.75;

    letter-spacing: -8px;

    color: #000000;

    z-index: 2;
}


/* =========================================================
   RODAPÉ
   ========================================================= */

.capa-rodape {
    position: absolute;

    left: 3%;
    right: 3%;
    bottom: 25px;

    display: flex;
    justify-content: space-between;
    align-items: flex-end;

    font-size: 10px;

    z-index: 5;
}

.capa-rodape p {
    text-align: center;

    font-size: 10px;
    line-height: 1.3;
}

.capa-ano {
    font-weight: 500;
}


/* =========================================================
   RESPONSIVIDADE
   ========================================================= */

@media (max-width: 768px) {

    .capa-editorial {
        min-height: 750px;
        height: 100svh;
    }

    .capa-flor-esquerda {
        width: 60%;
        left: -20%;
        top: 10%;
    }

    .capa-flor-direita {
        width: 45%;
        right: -18%;
        top: 60%;
    }

    .capa-area-cracha {
        left: 36%;
        top: 43%;

        transform: translate(-50%, -50%) scale(0.78);
    }

    .capa-texto-lateral {
        left: 8%;
        top: 47%;

        font-size: 25px;
    }

    .capa-titulo {
        left: 57%;
        top: 47%;

        font-size: clamp(55px, 13vw, 85px);
        letter-spacing: -5px;
    }

    .capa-rodape {
        bottom: 20px;
        font-size: 8px;
    }

    .capa-rodape p {
        display: none;
    }
}


/* CELULARES PEQUENOS */

@media (max-width: 380px) {

    .capa-titulo {
        font-size: 53px;
    }

    .capa-area-cracha {
        left: 34%;

        transform: translate(-50%, -50%) scale(0.68);
    }

    .capa-texto-lateral {
        font-size: 20px;
    }

}
@media (max-width: 760px) {
    .nav { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; padding: 18px 14px; }
    .nav__esquerda, .nav__direita { flex-wrap: wrap; justify-content: center; gap: 8px 16px; }
    .nav a, .nav button { font-size: 11px; letter-spacing: 1px; }
    .hero__conteudo { padding: 40px 20px 70px; }
    .hero__titulo { font-size: clamp(3.7rem, 17vw, 7rem); }
    .hero__subtitulo { font-size: 14px; }
    .galeria__grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 480px) {
    .galeria__grid { grid-template-columns: 1fr; }
    .hero__botao { max-width: 100%; white-space: normal; }
}
</style>
