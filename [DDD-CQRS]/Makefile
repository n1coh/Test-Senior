# Executables (local)
DOCKER_COMP = docker compose

# Setup commands
setup: build composer-install ## Installation complète du projet

# Docker commands
build: ## Build les images Docker
	@$(DOCKER_COMP) build

# Composer commands
composer-install: ## Installe les dépendances Composer
	@$(DOCKER_COMP) run --rm php composer install

composer-update: ## Met à jour les dépendances Composer
	@$(DOCKER_COMP) run php composer update
