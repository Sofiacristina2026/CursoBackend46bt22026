# Projeto SENAI Lente Viva  02/12
## Integrantes: Yasmin e Sofia Cristina 

### Para as fotos:
Nós usamos o aplicativo pexels que é um site gratuito para utilização de imagens `https://www.pexels.com/pt-br/` e o Pinterest também, Nós realisamos uma pequena pastinha vou deixar o link aqui para conferir `https://pin.it/5IPepuRN4`

Outro site muito legal que achamos foi o `https://prismic.io/blog/css-animation-examples`

### Em relação á parte do FrontEnd do nosso projeto.
Com o objetivo de tornar o acesso ao nosso website mais intuitivo e contextualizado, criamos um perfil institucional no Instagram, onde o link da página foi disponibilizado na biografia da marca.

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


## . Segurança

- Senhas armazenadas **hasheadas** (Hash::make / bcrypt);
- CSRF em todos os formulários Blade (`@csrf`);
- XSS evitado com escape padrão do Blade (`{{ }}`);
- SQL Injection evitado via Eloquent/Query Builder (parâmetros vinculados);
- Middleware `auth` nas rotas web e `auth:sanctum` na API;
- Validação centralizada em Form Requests com mensagens em pt-BR;
- `.env` fora do versionamento (existe apenas o `.env.example`).


