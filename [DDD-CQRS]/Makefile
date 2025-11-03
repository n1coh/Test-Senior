# Executables (local)
DOCKER_COMP = docker compose

.DEFAULT_GOAL := help

# Help command
help: ## Show this help message
	@echo 'Usage: make [target]'
	@echo ''
	@echo 'Available targets:'
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-15s\033[0m %s\n", $$1, $$2}'
# Setup commands
setup: build composer-install ## Installation complète du projet

# Docker commands
build: ## Build les images Docker
	@$(DOCKER_COMP) build

# Composer commands
composer-install: ## Installe les dépendances Composer
	@$(DOCKER_COMP) run --rm php composer install

composer-update: ## Met à jour les dépendances Composer
	@$(DOCKER_COMP) run --rm php composer update

# Testing commands
test: ## Exécute tous les tests Behat
	@$(DOCKER_COMP) run --rm php vendor/bin/behat

test-critical: ## Exécute uniquement les tests critiques
	@$(DOCKER_COMP) run --rm php vendor/bin/behat --tags=@critical

test-verbose: ## Exécute les tests en mode verbose
	@$(DOCKER_COMP) run --rm php vendor/bin/behat -v

# PHPUnit commands
phpunit: ## Exécute tous les tests PHPUnit
	@$(DOCKER_COMP) run --rm php vendor/bin/phpunit

phpunit-coverage: ## Exécute PHPUnit avec couverture de code
	@$(DOCKER_COMP) run --rm php vendor/bin/phpunit --coverage-html coverage

phpunit-verbose: ## Exécute PHPUnit en mode verbose
	@$(DOCKER_COMP) run --rm php vendor/bin/phpunit --verbose

# Code Quality commands
phpstan: ## Lance l'analyse PHPStan (niveau max)
	@$(DOCKER_COMP) run --rm php vendor/bin/phpstan analyse

phpstan-baseline: ## Génère un baseline PHPStan
	@$(DOCKER_COMP) run --rm php vendor/bin/phpstan analyse --generate-baseline

qa: test phpunit phpstan ## Lance tous les tests de qualité (Behat + PHPUnit + PHPStan)
