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

# Fleet CLI commands
fleet-create: ## Crée une nouvelle flotte (usage: make fleet-create USER_ID=<userId>)
	@if [ -z "$(USER_ID)" ]; then \
		echo "$(YELLOW)Usage: make fleet-create USER_ID=<userId>$(NC)"; \
		exit 1; \
	fi
	@$(DOCKER_COMP) run --rm php ./fleet create $(USER_ID)

fleet-register: ## Enregistre un véhicule (usage: make fleet-register FLEET_ID=<fleetId> PLATE=<plateNumber>)
	@if [ -z "$(FLEET_ID)" ] || [ -z "$(PLATE)" ]; then \
		echo "$(YELLOW)Usage: make fleet-register FLEET_ID=<fleetId> PLATE=<plateNumber>$(NC)"; \
		exit 1; \
	fi
	@$(DOCKER_COMP) run --rm php ./fleet register-vehicle $(FLEET_ID) $(PLATE)

fleet-localize: ## Localise un véhicule (usage: make fleet-localize FLEET_ID=<fleetId> PLATE=<plate> LAT=<lat> LNG=<lng> [ALT=<alt>])
	@if [ -z "$(FLEET_ID)" ] || [ -z "$(PLATE)" ] || [ -z "$(LAT)" ] || [ -z "$(LNG)" ]; then \
		echo "$(YELLOW)Usage: make fleet-localize FLEET_ID=<fleetId> PLATE=<plate> LAT=<lat> LNG=<lng> [ALT=<alt>]$(NC)"; \
		exit 1; \
	fi
	@$(DOCKER_COMP) run --rm php ./fleet localize-vehicle $(FLEET_ID) $(PLATE) $(LAT) $(LNG) $(if $(ALT),$(ALT),)
