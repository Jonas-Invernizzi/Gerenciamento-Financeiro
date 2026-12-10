# Gerenciamento Financeiro

Backend e Frontend:
- Derick Sonda
- Artur Muller
- Theo Michielin

Testadores:
- Alessandra Windy
- Jonas Invernizzi

Analistas:
- Pedro Testa Gabardo (Documentação)
- Lucas Bortolotto Sangali (Git Hub) 

## Telas

- **Página principal** (`/`): apresentação do Norte, com os botões de entrar e criar conta.
- **Login e criação de conta** (`/login` e `/register`): entrada no sistema e cadastro com nome, e-mail e senha.
- **Visão geral** (`/visao-geral`): saldo e resumo do mês, com as movimentações recentes.
- **Movimentações** (`/movimentacoes`): cadastro, edição e exclusão de entradas e saídas, com filtro por tipo.
- **Contas a pagar** (`/contas`): cadastro das contas com vencimento, aviso das vencidas e botão de marcar como paga, que lança a saída nas movimentações.
- **Planejamento** (`/planejamento`): metas de economia com o quanto já foi guardado.
- **Perfil** (`/perfil`): dados pessoais (nome, e-mail, telefone, CPF) e troca de senha.

## Como rodar

Precisa de PHP 8.2 ou mais novo, Composer e Node.

```
cd laravel
composer install
npm install
copy .env.example .env
php artisan key:generate
type nul > database\database.sqlite
php artisan migrate
npm run build
php artisan serve
```

Depois é só abrir http://127.0.0.1:8000 no navegador.

No Linux ou no Mac, troque `copy` por `cp` e `type nul >` por `touch`.

## Testes

```
cd laravel
php artisan test
```
