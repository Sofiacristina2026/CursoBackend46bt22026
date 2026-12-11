# Lente Viva Estúdio

Aplicação Laravel 13 com Blade, Eloquent, PostgreSQL e API autenticada com Sanctum. O projeto inteiro está na raiz. As páginas públicas, o catálogo e o painel usam views Blade. Os estilos ficam nas views em `resources/views/styles`; não há arquivos HTML, CSS ou JavaScript separados.

## Requisitos

- PHP 8.3 ou superior
- Composer
- PostgreSQL 16 ou superior

## Iniciar

1. Execute `composer install`.
2. Copie `.env.example` para `.env`.
3. Configure `DB_*`, `ADMIN_EMAIL` e `ADMIN_PASSWORD` no `.env`.
4. Execute `php artisan key:generate`.
5. Execute `php artisan migrate:fresh --seed`.
6. Execute `php artisan serve --host=127.0.0.1 --port=8000`.

Acesse `http://127.0.0.1:8000`. A primeira tela solicita a criação de uma conta. Clientes entram no site após o cadastro e podem voltar por `/login`. O painel da equipe fica em `/painel`. O seeder cria o administrador somente quando `ADMIN_EMAIL` e `ADMIN_PASSWORD` estão definidos.

## Módulos

- Clientes: cadastro com CPF opcional, busca, paginação e validação por Form Request.
- Catálogo: ensaios, locação, álbuns e fotos extras, com preços, estoque, filtros e ordenação.
- Carrinho: seleção de itens, quantidades, total calculado no servidor e solicitação de sessão por cliente autenticado.
- Agenda: horários exclusivos por recurso, bloqueio de datas passadas, itens opcionais, valor total e status.
- Administração: usuários com perfis administrador e equipe; administradores podem criar, editar, excluir usuários e consultar o histórico de entradas.
- Desenvolvedoras: página com fichas no estilo da referência `image.png` e espaço reservado para fotos. Para inserir fotos e contatos, edite `config/desenvolvedoras.php` e coloque as imagens em `public/fotos`.
- API: `/api/login` emite token Sanctum. Envie `Authorization: Bearer TOKEN` aos endpoints de clientes, produtos e agendamentos.

## Testes

Execute `php artisan test`. Os testes usam SQLite em memória conforme `phpunit.xml`; a extensão `pdo_sqlite` precisa estar habilitada.
