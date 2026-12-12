.PHONY: setup up down test lint format seed shell logs

# Run this once after cloning.
setup:
	docker compose build
	docker compose run --rm app composer setup
	docker compose up -d

up:
	docker compose up -d

down:
	docker compose down

test:
	docker compose exec app composer test

lint:
	docker compose exec app composer lint

format:
	docker compose exec app composer format

# Wipes the development database and fills it with demo data.
seed:
	docker compose exec app php artisan migrate:fresh --seed

shell:
	docker compose exec app sh

logs:
	docker compose logs -f
