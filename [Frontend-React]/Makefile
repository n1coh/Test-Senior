.PHONY: help init up down logs restart clean test lint exec

# Variables
PROJECT_NAME = github-user-search

help: ## Show this help message
	@echo 'Usage: make [target]'
	@echo ''
	@echo 'Available targets:'
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-15s\033[0m %s\n", $$1, $$2}'

init: ## Initialize a new Vite project with React and TypeScript
	docker compose run --rm app sh -c "npm create vite@latest . -- --template react-ts && npm install"

up: ## Start application with Docker Compose
	docker compose up -d

down: ## Stop Docker Compose services
	docker compose down

logs: ## Show Docker logs
	docker compose logs -f

restart: ## Restart Docker services
	docker compose restart

build: ## Build Docker image
	docker compose build

test: ## Run tests in Docker
	docker compose exec app npm run test

test-watch: ## Run tests in watch mode in Docker
	docker compose exec app npm run test -- --watch

test-coverage: ## Run tests with coverage in Docker
	docker compose exec app npm run test -- --coverage

lint: ## Lint code in Docker
	docker compose exec app npm run lint

exec: ## Open shell in Docker container
	docker compose exec app sh

clean: ## Clean Docker containers, images and volumes
	docker compose down -v --rmi all
	rm -rf node_modules .vite