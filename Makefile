.PHONY: up down build artisan migrate seed test shell logs restart ps

COMPOSE = docker compose
APP = $(COMPOSE) exec app

up:
	$(COMPOSE) up -d

down:
	$(COMPOSE) down

build:
	$(COMPOSE) build --no-cache

restart:
	$(COMPOSE) restart

ps:
	$(COMPOSE) ps

artisan:
	$(APP) php artisan $(filter-out artisan,$(MAKECMDGOALS))

migrate:
	$(APP) php artisan migrate --force

seed:
	$(APP) php artisan db:seed --force

test:
	$(APP) php artisan test

shell:
	$(APP) bash

logs:
	$(COMPOSE) logs -f

%:
	@:
