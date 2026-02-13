.PHONY: help build up down restart logs shell test migrate fresh cache-clear

help: ## Show this help message
	@echo 'Usage: make [target]'
	@echo ''
	@echo 'Available targets:'
	@awk 'BEGIN {FS = ":.*?## "} /^[a-zA-Z_-]+:.*?## / {printf "  \033[36m%-15s\033[0m %s\n", $$1, $$2}' $(MAKEFILE_LIST)

build: ## Build Docker containers
	docker-compose build

up: ## Start all containers
	docker-compose up -d
	@echo "Application running at http://localhost:8000"

down: ## Stop all containers
	docker-compose down

restart: ## Restart all containers
	docker-compose restart

logs: ## Show container logs
	docker-compose logs -f

logs-app: ## Show app container logs
	docker-compose logs -f app

shell: ## Access app container shell
	docker-compose exec app bash

shell-db: ## Access PostgreSQL shell
	docker-compose exec postgres psql -U postgres -d product_inventory

shell-redis: ## Access Redis CLI
	docker-compose exec redis redis-cli

test: ## Run tests
	docker-compose exec app php artisan test

test-coverage: ## Run tests with coverage
	docker-compose exec app php artisan test --coverage

migrate: ## Run database migrations
	docker-compose exec app php artisan migrate

migrate-fresh: ## Fresh migration (drops all tables)
	docker-compose exec app php artisan migrate:fresh

seed: ## Run database seeders
	docker-compose exec app php artisan db:seed

fresh: ## Fresh migration with seeding
	docker-compose exec app php artisan migrate:fresh --seed

cache-clear: ## Clear all caches
	docker-compose exec app php artisan cache:clear
	docker-compose exec app php artisan config:clear
	docker-compose exec app php artisan route:clear
	docker-compose exec app php artisan view:clear

cache: ## Cache config and routes
	docker-compose exec app php artisan config:cache
	docker-compose exec app php artisan route:cache

setup: ## Initial setup (run once)
	@if [ ! -f .env ]; then cp .env.docker .env; fi
	docker-compose up -d --build
	@echo "Waiting for services..."
	@sleep 10
	docker-compose exec app php artisan key:generate
	docker-compose exec app php artisan migrate --force
	docker-compose exec app php artisan storage:link
	docker-compose exec app php artisan config:cache
	@echo "Setup complete! Visit http://localhost:8000"

clean: ## Remove all containers, volumes, and images
	docker-compose down -v --rmi all
	@echo "Everything cleaned!"
