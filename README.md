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
