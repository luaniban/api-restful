# API RESTful de Usuários

API REST em Laravel com o recurso de usuários.

## Rotas

| Método | Rota | O que faz |
| --- | --- | --- |
| GET | `/api/users` | Lista os usuários |
| POST | `/api/users` | Cria um usuário |
| GET | `/api/users/{id}` | Mostra um usuário |

As rotas de editar e excluir existem (`apiResource`), mas ainda não têm lógica.

## Tecnologias

- Laravel 12
- MySQL

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
# crie o banco `api_restful` no MySQL e confira os dados de acesso no .env
php artisan migrate
php artisan serve
```
