# Balance — монорепозиторий

Backend на Laravel, frontend на Nuxt 3. Локально всё поднимается через Docker Compose: можно использовать ваш хост ваш хост например `balance.io`, порт **80**.
Для локальной разработки используется localhost
## Требования

- [Docker](https://docs.docker.com/get-docker/) и Docker Compose (v2)

## Подготовка hosts

Добавьте строку (на macOS/Linux обычно файл `/etc/hosts`):


## Развёртывание (Docker)

Из **корня репозитория**:

```bash
docker compose up --build
```

При первом запуске контейнер `backend` сам скопирует `.env` из примера (если нужно), выполнит `composer install` и сгенерирует `APP_KEY`.

Поднимаются сервисы:

- **postgres** — PostgreSQL 16 (порт `5432` на хосте)
- **backend** — PHP-FPM (Laravel)
- **frontend** — Node 22, `npm ci` и `nuxt dev` на порту 3000 внутри сети
- **gateway** — Nginx на порту **80** (прокси на API и фронт)

### Миграции

После того как контейнеры стартовали и база готова, выполните миграции **внутри контейнера backend**:

```bash
docker compose exec backend php artisan migrate --force
```

## Посев данных (seed)

Демо-данные и пользователь для входа создаются сидером `DatabaseSeeder` (вызывает `LayeredDemoSeeder`):

```bash
docker compose exec backend php artisan db:seed --force
```

Чтобы запустить только конкретный сидер:

```bash
docker compose exec backend php artisan db:seed --class=Database\\Seeders\\LayeredDemoSeeder --force
```

После посева для входа используются учётные данные из `LayeredDemoSeeder`: **admin@app.com** / **admin** (если не меняли константы в сидере).

### Полный сброс БД с миграциями и посевом

```bash
docker compose exec backend php artisan migrate:fresh --seed --force
```

**Внимание:** `migrate:fresh` удалит все таблицы и пересоздаст схему.

## Полезные проверки

- Здоровье API: `GET http://localhost/api/health`
- Логин: `POST http://localhost/api/auth/login` (или форма на фронте)

## Документация по стеку

- [backend/about.md](backend/ABOUT.md) — backend: PHP, Laravel, пакеты
- [frontend/about.md](frontend/ABOUT.md) — frontend: Nuxt, Vue, пакеты
