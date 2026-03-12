# Finance Control (PHP)

Sistema de controle financeiro refatorado com arquitetura em camadas, autenticação segura e dashboard com gráficos.

## Arquitetura aplicada

- `app/Core`: bootstrap, conexão, sessão, CSRF, validação, helpers
- `app/Repositories`: acesso a dados (Repository Pattern)
- `app/Services`: regras de negócio (Service Layer)
- `app/Middleware`: autenticação
- `public`: camada de entrada (UI/endpoints)
- `config`: configurações centralizadas
- `database`: scripts SQL

## Padrões e práticas

- Repository Pattern
- Service Layer
- Separation of Concerns
- Prepared Statements (PDO)
- Hash de senha com `PASSWORD_ARGON2ID`
- Proteção CSRF em operações críticas
- Escopo por usuário autenticado

## Setup rápido

1. Crie o banco `finance_db`.
2. Execute:
   - Projeto novo: `database/schema.sql`
   - Projeto legado: `database/migrate_legacy.sql`
3. Ajuste credenciais em `config/app.php`.
4. Inicie Apache/MySQL no XAMPP.
5. Acesse: `http://localhost/finance/public/`

## Funcionalidades atuais

- Cadastro de usuário
- Login e logout
- Registro/edição/exclusão de receitas e despesas
- Categorias automáticas por tipo
- Extrato com busca
- Dashboard com:
  - resumo mensal
  - saldo total
  - gráfico de movimentação mensal
  - gráfico de despesas por categoria

## Próximos passos recomendados

- Criar roteador front-controller (`public/index.php` + `/routes`)
- Introduzir testes automatizados (PHPUnit)
- Adicionar paginação no extrato
- Implementar controle de papéis (admin/user)
- Criar API JSON para futura camada Vue/React
