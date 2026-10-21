RUN     = docker compose exec app

up:
	docker compose up -d --build
	$(RUN) composer install

down:
	docker compose down

sh:
	$(RUN) bash

console:
	$(RUN) php bin/console $(c)

.PHONY: up down sh console
