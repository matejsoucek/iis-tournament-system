EVA     = eva
APP_DIR = iis-app
WWW_DIR = WWW/IIS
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

sql:
	$(RUN) sh -c 'mariadb-dump -h db -u iis -piis --skip-ssl --no-tablespaces --skip-comments iis | grep -v "enable the sandbox mode" > sql/init.sql'

deploy:
	rsync -az --delete --exclude-from=.deployignore ./ $(EVA):$(APP_DIR)/
	ssh $(EVA) 'cd $(APP_DIR) && APP_ENV=prod composer install --no-dev -o -n -q \
		&& composer dump-env prod \
		&& php bin/console doctrine:migrations:migrate -n --allow-no-migration \
		&& php bin/console asset-map:compile -q && php bin/console cache:clear \
		&& mkdir -p ~/$(WWW_DIR) && rsync -a --delete public/ ~/$(WWW_DIR)/ \
		&& chmod 700 ~/$(APP_DIR) && chmod -R o=rX,g= ~/WWW && chmod o=x ~'

deploy-db:
	rsync -az sql/init.sql $(EVA):$(APP_DIR)/sql/
	ssh $(EVA) 'mariadb < $(APP_DIR)/sql/init.sql'

submit:
	rm -f xbondao00.zip
	zip -rq xbondao00.zip . -x 'vendor/*' 'var/*' 'public/assets/*' '.env.local*' '*.zip' '.DS_Store' 'zadani*'
	@ls -lh xbondao00.zip

.PHONY: up down sh console db test sql deploy deploy-db dist
