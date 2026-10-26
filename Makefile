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

db:
	$(RUN) php bin/console doctrine:database:drop --force --if-exists
	$(RUN) php bin/console doctrine:database:create
	$(RUN) php bin/console doctrine:migrations:migrate -n
	$(RUN) php bin/console doctrine:fixtures:load -n

test:
	$(RUN) php bin/phpunit

.PHONY: up down sh console db test
