# Projeto SENAI Lente Viva  02/12
## Integrantes: Yasmin e Sofia Cristina 

### Para as fotos:
Nós usamos o aplicativo pexels que é um site gratuito para utilização de imagens `https://www.pexels.com/pt-br/` e o Pinterest também, Nós realisamos uma pequena pastinha vou deixar o link aqui para conferir `https://pin.it/5IPepuRN4`

Outro site muito legal que achamos foi o `https://prismic.io/blog/css-animation-examples`


## 1. Cenário

A **Lente Viva Estúdio** é um estúdio fotográfico que atende ensaios corporativos,
gestante, book, casamento, aniversário e newborn. O sistema gerencia os três
pilares do negócio:

1. **Clientes** (entidade principal) — cadastro com dados de contato, CPF, data de
   nascimento, tipo de ensaio preferido e observações.
2. **Produtos e Serviços** — catálogo com itens do tipo `produto` (com estoque) e
   `servico` (com duração), categoria, preço e status ativo/inativo.
3. **Agendamentos** — reserva de cenário/sala/fotógrafo por data e horário, com
   itens do catálogo, cálculo automático do valor total e controle de status.

Identidade visual: **preto e branco com detalhes em vermelho** (`public/css/app.css`),
nome **Lente Viva**, com exibição clara do valor do pacote (itens somados e desconto
subtraído) em todas as telas de agendamento.

## 2. Regras de negócio

| # | Regra |
|---|-------|
| 1 | E-mail e CPF são **únicos** (validação de unicidade nos Form Requests). |
| 2 | Telefone é mascarado automaticamente (`(11) 98765-4321`) antes da validação. |
| 3 | `servico` exige **duração em minutos**; `produto` exige **estoque** — validação cruzada por tipo. |
| 4 | Preço é decimal **positivo** (`gt:0`), exibido em formato `R$`. |
| 5 | **Não é permitido agendar em data retroativa** (hoje ou futura). |
| 6 | **Bloqueio de conflito de horário por recurso**: se o intervalo `[início, fim)` de um novo agendamento sobrepor o de outro agendamento ativo do mesmo recurso na mesma data, a criação/edição é recusada com mensagem indicando o agendamento conflitante. |
| 7 | O **horário final é calculado automaticamente** pela soma das durações dos itens serviço do agendamento. |
| 8 | **Valor total = soma dos itens (quantidade × preço unitário) − desconto**, recalculado no servidor a cada gravação (nunca confia no valor enviado pelo cliente). |
| 9 | O **preço unitário é congelado** na tabela pivô `agendamento_produto` no momento do agendamento. |
| 10 | Status: `pendente` → `confirmado` → `concluido`, podendo ir para `cancelado`. |
| 11 | **Cancelamento não exclui o registro**: apenas altera o status para `cancelado` (histórico preservado). |
| 12 | Cliente com agendamentos **não pode ser excluído** (verificação antes do delete). |
| 13 | Estoque é descontado/bloqueado na validação dos itens (produto sem estoque suficiente é recusado). |
| 14 | Itens duplicados no mesmo agendamento são recusados. |

## 3. Instalação (passo a passo)

### Pré-requisitos
- PHP 8.5+ com as extensões `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`
- Composer 2
- PostgreSQL 14+ (serviço rodando em `127.0.0.1:5432`)
- Git

### Passos

```bash
# 1. Clonar o repositório
git clone <url-do-repositorio>
cd Backend/LenteViva/BackEnd

# 2. Instalar dependências PHP
composer install

# 3. Configurar o ambiente (copiar o exemplo e ajustar credenciais locais)
copy .env.example .env      # Windows
# cp .env.example .env      # Linux/Mac

# 4. Gerar a chave da aplicação
php artisan key:generate

# 5. Criar o banco de dados (uma única vez)
psql -U postgres -c "CREATE DATABASE lente_viva;"

# 6. Ajustar no .env, se necessário:
#    DB_CONNECTION=pgsql
#    DB_HOST=127.0.0.1
#    DB_PORT=5432
#    DB_DATABASE=lente_viva
#    DB_USERNAME=postgres
#    DB_PASSWORD=***

# 7. Rodar migrations + seeders (dados de demonstração)
php artisan migrate:fresh --seed

# 8. Iniciar o servidor web
php artisan serve        # http://127.0.0.1:8000
```

### Credenciais de demonstração

| Acesso | Valor |
|--------|-------|
| **Painel web** (http://127.0.0.1:8000/login) | `admin@lenteviva.com` / `password` |
| **API** (POST /api/login) | `admin@lenteviva.com` / `password` |

> O seed cria 1 usuário admin, 25 clientes, 18 produtos/serviços, 6 recursos
> (cenários, salas e fotógrafos) e 40 agendamentos sem conflito de horário.

### Rodando os testes

```bash
php artisan test        # 42 testes (Feature: web + API + regras de negócio)
```

Os testes usam SQLite em memória (`phpunit.xml`) e não afetam o banco PostgreSQL.

## 4. Estrutura

```
BackEnd/
├── app/
│   ├── Http/
│   │   ├── Controllers/          # Web (Blade) + Api/
│   │   └── Requests/             # Form Requests (Store/Update) com mensagens pt-BR
│   ├── Models/                   # Cliente, Produto, Recurso, Agendamento, User
│   ├── Resources/                # API Resources
│   └── Services/
│       └── AgendamentoService.php  # duração, horário fim, conflito, total
├── database/
│   ├── migrations/               # 5 migrations (foreignId()->constrained())
│   ├── factories/
│   └── seeders/DatabaseSeeder.php
├── resources/views/
│   ├── layouts/app.blade.php     # Layout mestre (@extends/@yield)
│   ├── partials/                 # navbar, alerts, paginacao
│   ├── clientes/ produtos/ agendamentos/ auth/
├── public/css/app.css            # Tema preto/branco/vermelho
├── routes/web.php | api.php
└── tests/Feature/                # Autenticacao, Cliente, Produto, Agendamento, Api
```

## 5. API RESTful — endpoints

Base: `http://127.0.0.1:8000/api` — autenticação por **Bearer Token (Sanctum)**.
Todas as rotas de dados exigem o header `Authorization: Bearer <token>`.

### Autenticação

| Método | Rota | Descrição | Status |
|--------|------|-----------|--------|
| POST | `/api/login` | Gera o token (`access_token`) | 200 / 401 / 422 |
| POST | `/api/logout` | Revoga o token utilizado | 200 |
| GET | `/api/user` | Usuário autenticado | 200 / 401 |

### Clientes

| Método | Rota | Descrição | Status |
|--------|------|-----------|--------|
| GET | `/api/clientes` | Lista paginada (`?busca=&page=&per_page=`) | 200 / 401 |
| GET | `/api/clientes/{id}` | Detalhes | 200 / 401 / 404 |
| POST | `/api/clientes` | Cria cliente | **201** / 401 / **422** |
| PUT | `/api/clientes/{id}` | Atualiza cliente | 200 / 401 / 404 / 422 |
| DELETE | `/api/clientes/{id}` | Exclui (bloqueado se houver agendamentos) | 200 / 404 / 422 |

### Produtos e Serviços

| Método | Rota | Descrição | Status |
|--------|------|-----------|--------|
| GET | `/api/produtos` | Lista com filtros `?tipo=&categoria=&status=&ordenar=preco_asc\|preco_desc\|nome` | 200 / 401 |
| GET | `/api/produtos/{id}` | Detalhes | 200 / 401 / 404 |
| POST | `/api/produtos` | Cria item | **201** / 401 / **422** |
| PUT | `/api/produtos/{id}` | Atualiza item | 200 / 401 / 404 / 422 |
| DELETE | `/api/produtos/{id}` | Exclui item | 200 / 404 |

### Agendamentos

| Método | Rota | Descrição | Status |
|--------|------|-----------|--------|
| GET | `/api/agendamentos` | Lista com eager loading e filtros `?status=&data=&cliente_id=` | 200 / 401 |
| GET | `/api/agendamentos/{id}` | Detalhes (itens, subtotal, desconto, total) | 200 / 401 / 404 |
| POST | `/api/agendamentos` | Cria (calcula total e horário fim; valida conflito e data) | **201** / 401 / **422** |
| PUT | `/api/agendamentos/{id}` | Atualiza (revalida conflito e total) | 200 / 401 / 404 / 422 |
| DELETE | `/api/agendamentos/{id}` | **Cancela** (status → `cancelado`, sem exclusão física) | 200 / 401 / 404 |
| PATCH | `/api/agendamentos/{id}/status` | Altera o status | 200 / 401 / 404 / 422 |

### Exemplo de payload — criar agendamento

```json
POST /api/agendamentos
{
  "cliente_id": 2,
  "recurso_id": 6,
  "data": "2027-05-20",
  "horario_inicio": "08:00",
  "status": "confirmado",
  "valor_desconto": 50,
  "itens": [
    { "produto_id": 1, "quantidade": 1 },
    { "produto_id": 5, "quantidade": 2 }
  ]
}
```

Resposta **201** (resumo de valores):

```json
{
  "valor_subtotal": 810,
  "valor_desconto": 50,
  "valor_total": 760,
  "valor_total_formatado": "R$ 760,00",
  "horario_fim": "09:00"
}
```

### Códigos de status usados

- `200` OK · `201` Criado · `401` Não autenticado · `404` Não encontrado ·
  `422` Validação de negócio/regras · `500` Erro interno

## 6. Coleção Postman

Importe o arquivo [`postman/LenteViva.postman_collection.json`](postman/LenteViva.postman_collection.json)
no Postman ou Insomnia. A coleção contém:

1. **Login** — `POST /api/login` e armazenamento automático do `access_token`
   na variável de coleção `{{base_url}}` / `{{token}}`;
2. **CRUD de Clientes**, **Produtos** e **Agendamentos** autenticados;
3. Exemplos de casos de erro (422 com dados inválidos, conflito de horário,
   data retroativa) e o fluxo de cancelamento/alteração de status.

## 7. Segurança

- Senhas armazenadas **hasheadas** (Hash::make / bcrypt);
- CSRF em todos os formulários Blade (`@csrf`);
- XSS evitado com escape padrão do Blade (`{{ }}`);
- SQL Injection evitado via Eloquent/Query Builder (parâmetros vinculados);
- Middleware `auth` nas rotas web e `auth:sanctum` na API;
- Validação centralizada em Form Requests com mensagens em pt-BR;
- `.env` fora do versionamento (existe apenas o `.env.example`).

### Em relação á parte do FrontEnd do nosso projeto.
Com o objetivo de tornar o acesso ao nosso website mais intuitivo e contextualizado, criamos um perfil institucional no Instagram, onde o link da página foi disponibilizado na biografia da marca.