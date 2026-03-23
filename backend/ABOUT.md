# Backend — стек и зависимости

## Платформа и рантайм

- **PHP** `^8.3` (образ Docker: `php:8.3-fpm-bookworm`)
- **Composer** 2
- **База данных:** PostgreSQL 16 (в Docker Compose)

## Фреймворк и архитектура

- **Laravel** — веб-фреймворк и HTTP/API слой
- **Laravel Sanctum** — API-токены (Bearer) для аутентификации
- В коде используются слои **Domain / Application / Infrastructure** (use case’ы, репозитории поверх Eloquent)

## Основные пакеты (production)

Версии ниже — из `composer.lock` на момент фиксации зависимостей; после `composer update` могут отличаться.

| Пакет | Версия (lock) |
|--------|----------------|
| laravel/framework | v11.50.0 |
| laravel/sanctum | v4.3.1 |
| laravel/tinker | ^2.9 (см. lock после установки) |
| brick/math | 0.14.8 (транзитивно, для точных денежных расчётов) |

Полный список: `composer show` в каталоге `backend/`.
