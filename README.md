# CMS Yii2

CMS для каталога товаров и принтов с оформлением заказов, админ-панелью и SEO-настройками.
Написан на Yii 2, запускается в Docker (PHP-FPM + Nginx + MySQL).

## Возможности

- Каталог: коллекции, типы, размеры, товары и принты.
- Разделы каталога: мужчины, женщины, дети, мальчики, девочки.
- Корзина, оформление и управление заказами.
- Управление ценами.
- Статические страницы и документы.
- SEO: мета-теги, индексация, sitemap.
- Редактирование CSS/JS и шаблонов.
- Центр обновлений.
- Админ-панель: `/cms/`.

## Стек

| Компонент | Версия |
|---|---|
| PHP | 7.4 (Docker), 7.2–7.4 по lock-файлу |
| Yii | 2.0.35 |
| MySQL | 8.0 |
| Nginx | 1.27 |
| Docker Compose | v2 |

## Быстрый старт

Нужны Docker, Docker Compose v2 и `make`.

```bash
git clone git@github.com:kubatovshamil/cms-yii2.git
cd cms-yii2
make init
make admin PASSWORD="ваш-пароль"
```

`make init` создаёт `.env`, собирает образы, устанавливает Composer-зависимости и создаёт таблицы БД.

- Сайт: http://localhost:8000/
- CMS: http://localhost:8000/cms/

Остановить: `make down` (данные БД сохраняются).

## Команды

| Команда | Описание |
|---|---|
| `make help` | Список команд |
| `make up` / `make down` | Запустить / остановить контейнеры |
| `make logs` | Логи сервисов |
| `make sh` | Shell в PHP-контейнере |
| `make db-init` | Применить схему из `migrations/migrate_db.php` |
| `make db-shell` | MySQL-консоль |
| `make db-reset` | Пересоздать БД (с подтверждением) |
| `make admin PASSWORD="..."` | Создать администратора CMS |
| `make adminer` | Adminer на http://localhost:8080 |
| `make yii CMD="help"` | Команда Yii |
| `make composer CMD="..."` | Команда Composer |

## Конфигурация

Основные настройки — в `.env` (шаблон: `.env.example`):

- `APP_PORT` — порт сайта (по умолчанию `8000`);
- `DB_NAME`, `DB_USER`, `DB_PASSWORD` — доступы к БД;
- `DB_HOST_PORT` — порт MySQL на хосте (по умолчанию `3307`);
- `ADMIN_USERNAME`, `ADMIN_PASSWORD` — администратор CMS.

Параметры приложения: `config/web.php`, `config/params.php`.
Подключение к БД: `config/db.php` (читает переменные окружения, локально использует `localhost / test_db / root`).

## Структура

```text
assets/        ресурсы приложения
commands/      консольные команды
components/    вспомогательные компоненты и интеграции
config/        конфигурация приложения
controllers/   контроллеры сайта
docker/        Dockerfile, Nginx и инициализация БД
mail/          шаблоны писем
migrations/    SQL-схема БД
models/        модели
modules/cms/   админ-панель
runtime/       кэш и логи (не коммитится)
views/         шаблоны сайта
web/           точка входа и публичные ресурсы
```

## Документация

- [Yii 2 Guide](https://www.yiiframework.com/doc/guide/2.0/ru)

## Лицензия

BSD-3-Clause — см. [LICENSE.md](LICENSE.md).
