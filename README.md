# Synergy Travel

Дневник путешествий: пользователи ведут записи о поездках (место на карте, стоимость, оценки) и смотрят путешествия других участников.

## Стек

- **Backend:** Laravel 13, PHP 8.4, Eloquent, session-аутентификация
- **Frontend:** Blade + Bootstrap 5 + TypeScript (сборка через Vite)
- **БД:** PostgreSQL 17
- **Окружение:** Docker (ничего ставить локально не нужно)

## Запуск через Docker

```bash
cp .env.example .env

docker compose -f docker/compose.yml build

docker compose -f docker/compose.yml run --rm app composer install
docker compose -f docker/compose.yml run --rm vite npm install

docker compose -f docker/compose.yml run --rm app php artisan key:generate
docker compose -f docker/compose.yml run --rm app php artisan migrate --seed

docker compose -f docker/compose.yml up
```

- Приложение: <http://localhost:8000>
- Vite dev-сервер (HMR): <http://localhost:5173>

## Демо-аккаунты (после сида)

| Пользователь | Email | Пароль |
|---|---|---|
| maria_wander | `maria@travel.local` | `maria-password` |
| oleg_paths | `oleg@travel.local` | `oleg-password` |

## Полезные команды

```bash
docker compose -f docker/compose.yml run --rm app php artisan <cmd>
docker compose -f docker/compose.yml run --rm vite npm run type-check
docker compose -f docker/compose.yml down
```
