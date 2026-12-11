# Lente Viva Estúdio

Aplicação Laravel 13 com Blade, Eloquent, PostgreSQL e API autenticada com Sanctum. O projeto inteiro está na raiz. As páginas públicas, o catálogo e o painel usam views Blade. Os estilos ficam nas views em `resources/views/styles`.

## Requisitos

- PHP 8.3 ou superior
- Composer
- PostgreSQL 16 ou superior
- Node.js e npm (somente se o projeto passar a utilizar dependências de frontend)

## Como instalar e rodar o projeto

### 1. Instale as dependências do PHP

Na raiz do projeto, execute:

```bash
composer install
```

Esse comando instala as dependências do Laravel e gera a pasta `vendor`.

### 2. Instale as dependências do frontend

Quando existir um arquivo `package.json` na raiz, execute:

```bash
npm install
```

Atualmente, este projeto não possui `package.json` nem um pipeline de frontend separado. Por isso, o `npm install` não é necessário para executar a versão atual; as páginas utilizam Blade e os estilos definidos no próprio projeto.

Se futuramente forem adicionadas dependências JavaScript, depois do `npm install` use:

```bash
npm run dev
```

Para gerar os arquivos otimizados para produção, use `npm run build`.

### 3. Configure as variáveis de ambiente

Copie o arquivo de exemplo:

```bash
cp .env.example .env
```

No Windows PowerShell, o equivalente é:

```powershell
Copy-Item .env.example .env
```

Edite o `.env` e configure pelo menos:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=lente_viva
DB_USERNAME=postgres
DB_PASSWORD=sua_senha
ADMIN_EMAIL=admin@exemplo.com
ADMIN_PASSWORD=uma_senha_segura
```

Antes de continuar, crie o banco de dados `lente_viva` no PostgreSQL e confirme que o serviço do PostgreSQL está em execução.

### 4. Gere a chave da aplicação

```bash
php artisan key:generate
```

### 5. Execute as migrações e os seeders

Para criar as tabelas e popular os dados iniciais:

```bash
php artisan migrate:fresh --seed
```

> Atenção: `migrate:fresh` apaga e recria todas as tabelas do banco configurado. Use esse comando apenas em desenvolvimento ou quando puder perder os dados existentes.

O administrador inicial só será criado se `ADMIN_EMAIL` e `ADMIN_PASSWORD` estiverem preenchidos no `.env`.

### 6. Inicie o servidor

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Acesse [http://127.0.0.1:8000](http://127.0.0.1:8000).

Também é possível iniciar o servidor usando o script do Composer:

```bash
composer run dev
```

## Acessos principais

- Página inicial: `http://127.0.0.1:8000`
- Login: `http://127.0.0.1:8000/login`
- Painel da equipe: `http://127.0.0.1:8000/painel`
- Login da API: `POST /api/login`

A primeira tela solicita a criação de uma conta. Clientes podem acessar o site após o cadastro e retornar pelo login. Para a API, envie o token Sanctum no cabeçalho `Authorization: Bearer TOKEN`.

## Testes

Execute a suíte de testes com:

```bash
php artisan test
```

Os testes usam SQLite em memória conforme o `phpunit.xml`; a extensão `pdo_sqlite` precisa estar habilitada no PHP.

## Módulos

- Clientes: cadastro com CPF opcional, busca, paginação e validação por Form Request.
- Catálogo: ensaios, locação, álbuns e fotos extras, com preços, estoque, filtros e ordenação.
- Carrinho: seleção de itens, quantidades, total calculado no servidor e solicitação de sessão por cliente autenticado.
- Agenda: horários exclusivos por recurso, bloqueio de datas passadas, itens opcionais, valor total e status.
- Administração: usuários com perfis administrador e equipe, gerenciamento de usuários e histórico de entradas.
- Desenvolvedoras: página com fichas no estilo da referência `image.png`; para inserir fotos e contatos, edite `config/desenvolvedoras.php` e coloque as imagens em `public/fotos`.
- API: endpoints de clientes, produtos e agendamentos protegidos por token Sanctum.
