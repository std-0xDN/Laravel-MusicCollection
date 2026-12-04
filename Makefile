export PATH := /usr/local/php/current/bin:$(PATH)
SAIL = ./vendor/bin/sail
PORT ?= 80

init:
	@if [ ! -f .env ]; then cd app && cp .env.example .env; fi
	@if [ -n "$$CODESPACE_NAME" ]; then \
		DOMAIN="$${GITHUB_CODESPACES_PORT_FORWARDING_DOMAIN:-app.github.dev}"; \
		URL="https://$${CODESPACE_NAME}-$(PORT).$${DOMAIN}"; \
	else \
		URL="http://localhost:$(PORT)"; \
	fi; \
	sed -i -E "s|^APP_URL=.*|APP_URL=$$URL|" app/.env;
	cd app && composer install && composer require laravel/sail --dev && php artisan sail:install --with=pgsql --no-interaction
	cd app && $(SAIL) up -d
	@for i in $$(seq 1 30); do \
		docker compose -f app/compose.yml exec -T pgsql pg_isready -U sail > /dev/null 2>&1 && break; \
		sleep 2; \
	done
	cd app && $(SAIL) artisan key:generate
	cd app && $(SAIL) artisan storage:link || true
	cd app && $(SAIL) artisan migrate:fresh --seed --force
	cd app && $(SAIL) npm install
	cd app && $(SAIL) npm run build
	@echo "URL:  http://localhost:80"
	@echo "Admin creds: admin@localhost.local / password"
	@echo "User creds:  user@localhost.local / password"

up:
	cd app && $(SAIL) up -d

down:
	cd app && $(SAIL) down

restart:
	cd app && $(SAIL) restart

fresh: 
	cd app && $(SAIL) artisan migrate:fresh --seed

seed:
	cd app && $(SAIL) artisan db:seed

queue:
	cd app && $(SAIL) artisan queue:work

build:
	cd app && $(SAIL) npm run build
