SHELL := /bin/bash

COMPOSE ?= docker compose

-include .env

APP_UID := $(shell id -u)
APP_GID := $(shell id -g)
APP_PORT ?= 8000
ADMIN_USERNAME ?= admin

export APP_UID APP_GID APP_PORT

.DEFAULT_GOAL := help

.PHONY: help env build up down stop restart ps logs logs-php logs-db sh exec \
        install update composer yii db-init db-shell db-reset admin config \
        adminer init

help: ## Показать список команд
	@echo "Printbar CMS — Docker-окружение"
	@echo ""
	@awk 'BEGIN {FS = ":.*## "}; /^[a-zA-Z_-]+:.*## / {printf "  \033[36m%-14s\033[0m %s\n", $$1, $$2}' $(MAKEFILE_LIST)

env: ## Создать .env из .env.example (если его нет)
	@test -f .env || (cp .env.example .env && echo "Создан .env")
	@test -f .env && echo ".env готов"

build: ## Собрать образы
	$(COMPOSE) build

up: ## Собрать и запустить контейнеры
	$(COMPOSE) up -d --build
	@echo ""
	@echo "Сайт: http://localhost:$(APP_PORT)/"
	@echo "CMS:  http://localhost:$(APP_PORT)/cms/"

down: ## Остановить контейнеры, включая Adminer (данные БД сохраняются)
	$(COMPOSE) --profile tools down

stop: ## Остановить контейнеры без удаления, включая Adminer
	$(COMPOSE) --profile tools stop

restart: ## Перезапустить PHP и Nginx
	$(COMPOSE) restart php nginx

ps: ## Статус контейнеров
	$(COMPOSE) ps

logs: ## Логи всех сервисов
	$(COMPOSE) logs -f --tail=200

logs-php: ## Логи PHP
	$(COMPOSE) logs -f --tail=200 php

logs-db: ## Логи MySQL
	$(COMPOSE) logs -f --tail=200 db

sh: ## Shell в PHP-контейнере
	$(COMPOSE) exec php bash

exec: ## Выполнить команду в PHP-контейнере: make exec CMD="php -v"
	$(COMPOSE) exec php bash -lc "$(CMD)"

install: ## Установить зависимости Composer
	$(COMPOSE) exec php composer install --no-interaction --prefer-dist

update: ## Обновить зависимости Composer
	$(COMPOSE) exec php composer update --no-interaction --prefer-dist

composer: ## Произвольная команда Composer: make composer CMD="require ..."
	$(COMPOSE) exec php composer $(CMD)

yii: ## Команда Yii: make yii CMD="help"
	$(COMPOSE) exec php php yii $(CMD)

db-init: ## Создать таблицы из migrations/migrate_db.php
	$(COMPOSE) exec -T php php docker/php/init-db.php

db-shell: ## MySQL-консоль приложения
	$(COMPOSE) exec db sh -lc 'mysql -u"$$MYSQL_USER" -p"$$MYSQL_PASSWORD" "$$MYSQL_DATABASE"'

db-reset: ## Удалить БД и создать её заново (все данные будут потеряны!)
	@read -r -p "Удалить базу данных и все данные? [y/N] " answer; \
	if [ "$$answer" != "y" ] && [ "$$answer" != "Y" ]; then echo "Отменено."; exit 1; fi
	$(COMPOSE) --profile tools down -v
	$(COMPOSE) up -d --build
	$(COMPOSE) exec -T php php docker/php/init-db.php

admin: ## Создать администратора CMS: make admin PASSWORD="секрет"
	@if [ -z "$(PASSWORD)" ]; then \
		echo 'Укажите пароль: make admin PASSWORD="секрет" [ADMIN_USERNAME=admin]'; \
		exit 1; \
	fi
	$(COMPOSE) exec -T \
		-e ADMIN_USERNAME="$(ADMIN_USERNAME)" \
		-e ADMIN_PASSWORD="$(PASSWORD)" \
		php php docker/php/init-db.php

adminer: ## Запустить Adminer на http://localhost:8080
	$(COMPOSE) --profile tools up -d adminer

config: ## Проверить и вывести итоговый docker-compose.yml
	$(COMPOSE) config

init: env up install db-init ## Первичная установка: .env, образы, Composer, БД
	@echo ""
	@echo "Готово. Если нужен администратор CMS: make admin PASSWORD=\"секрет\""
