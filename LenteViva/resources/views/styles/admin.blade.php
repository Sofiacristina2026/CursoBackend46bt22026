<style>/* =========================================================
   LENTE VIVA ESTÚDIO - preto, branco, cinza e vinho
   ========================================================= */

:root {
    --preto: #151518;
    --branco: #ffffff;
    --vermelho: #6b2031;
    --vermelho-escuro: #4a1422;
    --cinza-claro: #f2f1f2;
    --cinza: #d4d2d4;
    --cinza-texto: #555459;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    background-color: var(--cinza-claro);
    color: var(--preto);
    font-size: 15px;
    line-height: 1.5;
}

a {
    color: var(--preto);
    text-decoration: none;
}

a:hover {
    color: var(--vermelho);
}

/* ---------- Layout ---------- */
.container {
    max-width: 1180px;
    margin: 0 auto;
    padding: 24px 16px 48px;
}

.pagina-titulo {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.pagina-titulo h1 {
    margin: 0;
    font-size: 26px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.pagina-titulo h1 span {
    color: var(--vermelho);
}

.subtitulo {
    color: var(--cinza-texto);
    margin: 4px 0 0;
}

/* ---------- Navbar ---------- */
.navbar {
    background-color: var(--preto);
    color: var(--branco);
    border-bottom: 4px solid var(--vermelho);
}

.navbar .container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding-top: 12px;
    padding-bottom: 12px;
    flex-wrap: wrap;
}

.marca {
    font-size: 22px;
    font-weight: 800;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: var(--branco);
}

.marca span {
    color: var(--vermelho);
}

.navbar nav {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.navbar nav a {
    color: var(--branco);
    padding: 8px 12px;
    border-radius: 4px;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: .5px;
}

.navbar nav a:hover,
.navbar nav a.ativo {
    background-color: var(--vermelho);
    color: var(--branco);
}

.navbar form {
    margin: 0;
}

/* ---------- Botões ---------- */
.btn {
    display: inline-block;
    padding: 9px 16px;
    border: 2px solid var(--preto);
    background-color: var(--preto);
    color: var(--branco);
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .5px;
    cursor: pointer;
    transition: .15s;
}

.btn:hover {
    background-color: var(--vermelho);
    border-color: var(--vermelho);
    color: var(--branco);
}

.btn-destaque {
    background-color: var(--vermelho);
    border-color: var(--vermelho);
}

.btn-destaque:hover {
    background-color: var(--vermelho-escuro);
    border-color: var(--vermelho-escuro);
}

.btn-outline {
    background-color: var(--branco);
    color: var(--preto);
}

.btn-outline:hover {
    background-color: var(--preto);
    color: var(--branco);
}

.btn-pequeno {
    padding: 5px 10px;
    font-size: 12px;
}

.btn-perigo {
    background-color: var(--branco);
    border-color: var(--vermelho);
    color: var(--vermelho);
}

.btn-perigo:hover {
    background-color: var(--vermelho);
    color: var(--branco);
}

/* ---------- Alertas ---------- */
.alerta {
    padding: 12px 16px;
    border-radius: 4px;
    margin-bottom: 18px;
    font-weight: 600;
    border-left: 6px solid var(--preto);
    background-color: var(--branco);
    border: 1px solid var(--cinza);
    border-left: 6px solid var(--preto);
}

.alerta-sucesso {
    background-color: var(--preto);
    color: var(--branco);
    border-color: var(--preto);
}

.alerta-erro {
    background-color: var(--vermelho);
    color: var(--branco);
    border-color: var(--vermelho);
}

.alerta ul {
    margin: 6px 0 0;
    padding-left: 18px;
    font-weight: 400;
}

/* ---------- Cards ---------- */
.cartao {
    background-color: var(--branco);
    border: 1px solid var(--cinza);
    border-top: 4px solid var(--preto);
    border-radius: 6px;
    padding: 18px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, .06);
}

.cartao h2,
.cartao h3 {
    margin-top: 0;
    text-transform: uppercase;
    font-size: 16px;
    letter-spacing: 1px;
    border-bottom: 2px solid var(--vermelho);
    padding-bottom: 8px;
}

.grade {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
    gap: 16px;
}

.indicadores {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}

.indicador {
    background-color: var(--preto);
    color: var(--branco);
    border-radius: 6px;
    padding: 18px;
    border-left: 6px solid var(--vermelho);
}

.indicador .numero {
    font-size: 32px;
    font-weight: 800;
    color: var(--branco);
}

.indicador .rotulo {
    text-transform: uppercase;
    font-size: 12px;
    letter-spacing: 1px;
    color: var(--cinza);
}

/* ---------- Tabelas ---------- */
.tabela {
    width: 100%;
    border-collapse: collapse;
    background-color: var(--branco);
    border: 1px solid var(--cinza);
}

.tabela th {
    background-color: var(--preto);
    color: var(--branco);
    text-align: left;
    padding: 10px 12px;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.tabela td {
    padding: 10px 12px;
    border-bottom: 1px solid var(--cinza);
    vertical-align: middle;
}

.tabela tbody tr:nth-child(even) {
    background-color: var(--cinza-claro);
}

.tabela tbody tr:hover {
    background-color: #f1e7ea;
}

.tabela .acoes {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}

/* ---------- Formulários ---------- */
.campo {
    margin-bottom: 16px;
}

.campo label {
    display: block;
    font-weight: 700;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: .5px;
    margin-bottom: 5px;
}

.campo .obrigatorio {
    color: var(--vermelho);
}

input[type="text"],
input[type="email"],
input[type="password"],
input[type="date"],
input[type="time"],
input[type="number"],
select,
textarea {
    width: 100%;
    padding: 9px 10px;
    border: 1px solid #b9b9b9;
    border-radius: 4px;
    background-color: var(--branco);
    font-size: 15px;
    font-family: inherit;
}

input:focus,
select:focus,
textarea:focus {
    outline: none;
    border-color: var(--vermelho);
    box-shadow: 0 0 0 3px rgba(107, 32, 49, .16);
}

textarea {
    min-height: 90px;
    resize: vertical;
}

.erro-campo {
    color: var(--vermelho);
    font-size: 13px;
    font-weight: 600;
    margin-top: 4px;
}

.form-linha {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 0 16px;
}

.form-acoes {
    display: flex;
    gap: 10px;
    margin-top: 18px;
    flex-wrap: wrap;
}

.filtros {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    align-items: flex-end;
    background-color: var(--branco);
    border: 1px solid var(--cinza);
    border-left: 6px solid var(--vermelho);
    padding: 14px;
    border-radius: 4px;
    margin-bottom: 18px;
}

.filtros .campo {
    margin-bottom: 0;
    min-width: 170px;
    flex: 1;
}

/* ---------- Badges / status ---------- */
.badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
    border: 2px solid var(--preto);
    background-color: var(--branco);
    color: var(--preto);
    white-space: nowrap;
}

.badge-pendente {
    background-color: var(--branco);
    color: var(--preto);
    border-style: dashed;
}

.badge-confirmado {
    background-color: var(--preto);
    color: var(--branco);
}

.badge-concluido {
    background-color: var(--vermelho);
    color: var(--branco);
    border-color: var(--vermelho);
}

.badge-cancelado {
    background-color: var(--branco);
    color: var(--vermelho);
    border-color: var(--vermelho);
    text-decoration: line-through;
}

.badge-produto {
    background-color: var(--preto);
    color: var(--branco);
}

.badge-servico {
    background-color: var(--vermelho);
    color: var(--branco);
    border-color: var(--vermelho);
}

.badge-inativo {
    background-color: var(--cinza);
    color: var(--preto);
    border-color: var(--cinza);
}

/* ---------- Catálogo ---------- */
.card-produto {
    background-color: var(--branco);
    border: 1px solid var(--cinza);
    border-radius: 6px;
    padding: 16px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    transition: .15s;
}

.card-produto:hover {
    border-color: var(--preto);
    box-shadow: 0 4px 12px rgba(0, 0, 0, .12);
    transform: translateY(-2px);
}

.card-produto h3 {
    margin: 0;
    font-size: 17px;
    text-transform: none;
    letter-spacing: 0;
    border: none;
    padding: 0;
}

.card-produto .descricao {
    color: var(--cinza-texto);
    font-size: 14px;
    flex-grow: 1;
}

.card-produto .preco {
    font-size: 24px;
    font-weight: 800;
    color: var(--vermelho);
}

.card-produto .meta {
    font-size: 13px;
    color: var(--cinza-texto);
}

.card-produto .rodape-card {
    display: flex;
    gap: 8px;
    align-items: center;
    justify-content: space-between;
    border-top: 1px solid var(--cinza);
    padding-top: 10px;
    flex-wrap: wrap;
}

/* ---------- Resumo do pacote ---------- */
.resumo {
    background-color: var(--preto);
    color: var(--branco);
    border-radius: 6px;
    padding: 18px;
    position: sticky;
    top: 16px;
}

.resumo h3 {
    color: var(--branco);
    border-bottom: 2px solid var(--vermelho);
    margin-top: 0;
    text-transform: uppercase;
    font-size: 15px;
}

.resumo .linha {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
    border-bottom: 1px dashed #4a4a4a;
    font-size: 14px;
}

.resumo .linha.total {
    border-bottom: none;
    font-size: 22px;
    font-weight: 800;
    color: var(--vermelho);
    margin-top: 8px;
    padding-top: 12px;
    border-top: 2px solid var(--vermelho);
}

.grade-pacote {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
    align-items: start;
}

@media (max-width: 900px) {
    .grade-pacote {
        grid-template-columns: 1fr;
    }
}

.lista-itens {
    list-style: none;
    margin: 0;
    padding: 0;
}

.lista-itens li {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 10px;
    border: 1px solid var(--cinza);
    border-radius: 4px;
    margin-bottom: 8px;
    background-color: var(--branco);
}

.lista-itens li:hover {
    border-color: var(--preto);
}

.lista-itens .info {
    flex-grow: 1;
}

.lista-itens .nome-item {
    font-weight: 700;
}

.lista-itens .detalhe {
    font-size: 13px;
    color: var(--cinza-texto);
}

.lista-itens input[type="number"] {
    width: 76px;
}

/* ---------- Detalhes ---------- */
.dados-lista {
    margin: 0;
}

.dados-lista div {
    display: flex;
    gap: 10px;
    padding: 8px 0;
    border-bottom: 1px solid var(--cinza);
}

.dados-lista dt {
    font-weight: 700;
    text-transform: uppercase;
    font-size: 12px;
    letter-spacing: .5px;
    min-width: 190px;
    color: var(--cinza-texto);
}

.dados-lista dd {
    margin: 0;
}

.valor {
    color: var(--vermelho);
    font-weight: 800;
}

/* ---------- Paginação ---------- */
.paginacao {
    display: flex;
    gap: 6px;
    margin-top: 18px;
    flex-wrap: wrap;
    align-items: center;
}

.paginacao a,
.paginacao span {
    padding: 7px 12px;
    border: 1px solid var(--preto);
    border-radius: 4px;
    background-color: var(--branco);
    font-size: 14px;
}

.paginacao a:hover {
    background-color: var(--preto);
    color: var(--branco);
}

.paginacao .atual {
    background-color: var(--vermelho);
    border-color: var(--vermelho);
    color: var(--branco);
    font-weight: 700;
}

.paginacao .desativado {
    color: var(--cinza-texto);
    border-color: var(--cinza);
}

.paginacao .info {
    border: none;
    background: none;
    color: var(--cinza-texto);
    font-size: 13px;
}

/* ---------- Login ---------- */
.tela-login {
    min-height: calc(100vh - 160px);
    display: flex;
    align-items: center;
    justify-content: center;
}

.caixa-login {
    width: 100%;
    max-width: 400px;
    background-color: var(--branco);
    border: 1px solid var(--cinza);
    border-top: 6px solid var(--vermelho);
    border-radius: 6px;
    padding: 30px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, .12);
}

.caixa-login h1 {
    margin: 0 0 4px;
    font-size: 26px;
    text-transform: uppercase;
    letter-spacing: 3px;
}

.caixa-login h1 span {
    color: var(--vermelho);
}

.caixa-login .subtitulo {
    margin-bottom: 22px;
}

/* ---------- Rodapé ---------- */
footer {
    background-color: var(--preto);
    color: var(--cinza);
    text-align: center;
    padding: 18px 12px;
    font-size: 13px;
    border-top: 4px solid var(--vermelho);
}

footer strong {
    color: var(--branco);
    letter-spacing: 2px;
}

/* ---------- Utilitários ---------- */
.texto-centro {
    text-align: center;
}

.muted {
    color: var(--cinza-texto);
    font-size: 13px;
}

.mt-0 {
    margin-top: 0;
}

.mb-0 {
    margin-bottom: 0;
}

.vazio {
    background-color: var(--branco);
    border: 1px dashed var(--cinza);
    padding: 28px;
    text-align: center;
    color: var(--cinza-texto);
    border-radius: 4px;
}
@media (max-width: 760px) {
    .navbar .container { flex-wrap: wrap; justify-content: center; gap: 12px; }
    .navbar nav { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px 14px; }
    .navbar nav a { white-space: nowrap; font-size: 12px; }
    .container { padding: 18px 12px 36px; overflow-x: auto; }
    .cartao { overflow-x: auto; }
    .tabela { min-width: 620px; }
    .pagina-titulo { align-items: flex-start; }
}
</style>
