# Documentation Technique - Fleet Management System

## Table des matières

1. [Vue d'ensemble](#vue-densemble)
2. [Architecture](#architecture)
3. [Structure du projet](#structure-du-projet)
4. [Domaine métier](#domaine-métier)
5. [Couche Application](#couche-application)
6. [Couche Infrastructure](#couche-infrastructure)
7. [Installation et configuration](#installation-et-configuration)
8. [Utilisation](#utilisation)
9. [Tests](#tests)
10. [Qualité du code](#qualité-du-code)

---

## Vue d'ensemble

Le Fleet Management System est une application de gestion de flottes de véhicules permettant de :
- Créer des flottes de véhicules pour différents utilisateurs
- Enregistrer des véhicules dans une flotte
- Localiser des véhicules à des emplacements géographiques spécifiques

Ce projet implémente les principes **DDD (Domain-Driven Design)** et **CQRS (Command Query Responsibility Segregation)** sans utiliser de framework lourd, en privilégiant une approche clean et minimaliste.

## Architecture

### Principes DDD & CQRS

Le projet suit une architecture en couches basée sur les patterns DDD et CQRS :

```
┌─────────────────────────────────────┐
│     CLI / Interface utilisateur     │
├─────────────────────────────────────┤
│   Application Layer (Commands)     │
│  - Command Objects                  │
│  - Command Handlers                 │
├─────────────────────────────────────┤
│       Domain Layer                  │
│  - Entities (Fleet, Vehicle)        │
│  - Value Objects (Location)         │
│  - Domain Exceptions                │
│  - Repository Interfaces            │
├─────────────────────────────────────┤
│    Infrastructure Layer             │
│  - Repository Implementations       │
│  - Persistence (In-Memory, SQL)     │
└─────────────────────────────────────┘
```

### Avantages de cette architecture

- **Séparation des responsabilités** : Chaque couche a un rôle bien défini
- **Testabilité** : Les dépendances sont inversées via des interfaces
- **Maintenabilité** : Le code métier est isolé des détails techniques
- **Évolutivité** : Facile d'ajouter de nouveaux cas d'usage ou de changer d'infrastructure

## Structure du projet

```
.
├── features/                          # Tests BDD (Behat)
│   ├── bootstrap/
│   │   └── FleetContext.php          # Contexte Behat pour les tests
│   ├── register_vehicle.feature      # Scénarios d'enregistrement
│   ├── park_vehicle.feature          # Scénarios de localisation
│   └── location_validation.feature   # Validation des coordonnées
│
├── src/
│   ├── Application/                  # Couche application (CQRS)
│   │   └── Command/
│   │       ├── RegisterVehicleCommand.php
│   │       ├── RegisterVehicleCommandHandler.php
│   │       ├── ParkVehicleCommand.php
│   │       └── ParkVehicleCommandHandler.php
│   │
│   ├── Domain/                       # Couche domaine métier
│   │   ├── Entity/
│   │   │   ├── Fleet.php            # Agrégat racine
│   │   │   └── Vehicle.php          # Entité
│   │   ├── ValueObject/
│   │   │   ├── ValueObjectInterface.php
│   │   │   └── Location.php         # Coordonnées GPS
│   │   ├── Repository/
│   │   │   └── FleetRepositoryInterface.php
│   │   └── Exception/
│   │       ├── VehicleAlreadyRegisteredException.php
│   │       ├── VehicleAlreadyParkedAtLocationException.php
│   │       └── InvalidLocationException.php
│   │
│   └── Infra/                        # Couche infrastructure
│       └── Persistence/
│           └── InMemoryFleetRepository.php
│
├── tests/                            # Tests unitaires PHPUnit
├── behat.yml                         # Configuration Behat
├── phpstan.neon                      # Configuration PHPStan
├── phpunit.xml                       # Configuration PHPUnit
├── docker-compose.yml                # Configuration Docker
├── Dockerfile                        # Image Docker PHP
├── Makefile                          # Commandes Make
└── fleet                             # CLI executable
```

## Domaine métier

### Entités

#### Fleet (Flotte)
**Fichier** : `src/Domain/Entity/Fleet.php`

Agrégat racine qui représente une flotte de véhicules appartenant à un utilisateur.

**Propriétés** :
- `userId` : Identifiant de l'utilisateur propriétaire
- `vehicles` : Collection de véhicules enregistrés

**Méthodes** :
- `registerVehicle(Vehicle $vehicle)` : Enregistre un véhicule dans la flotte
- `parkVehicle(string $plateNumber, Location $location)` : Localise un véhicule
- `isVehicleRegistered(string $plateNumber)` : Vérifie si un véhicule est enregistré

**Règles métier** :
- Un véhicule ne peut pas être enregistré deux fois dans la même flotte
- Un véhicule peut appartenir à plusieurs flottes différentes

#### Vehicle (Véhicule)
**Fichier** : `src/Domain/Entity/Vehicle.php`

Entité représentant un véhicule identifié par sa plaque d'immatriculation.

**Propriétés** :
- `plateNumber` : Numéro de plaque d'immatriculation (unique)
- `location` : Dernière position connue (nullable)

**Méthodes** :
- `parkAt(Location $location)` : Enregistre la position du véhicule
- `isParkedAt(Location $location)` : Vérifie si le véhicule est déjà à cette position

**Règles métier** :
- Un véhicule ne peut pas être localisé deux fois de suite au même endroit

### Value Objects

#### Location (Localisation)
**Fichier** : `src/Domain/ValueObject/Location.php`

Représente une position géographique avec coordonnées GPS.

**Propriétés** :
- `latitude` : Latitude (-90 à +90)
- `longitude` : Longitude (-180 à +180)
- `altitude` : Altitude en mètres (optionnelle)

**Validations** :
- Latitude : entre -90 et 90 degrés
- Longitude : entre -180 et 180 degrés
- Les valeurs doivent être des nombres valides

**Immuabilité** : Une fois créé, un objet Location ne peut pas être modifié.

### Exceptions métier

**Fichier** : `src/Domain/Exception/`

- `VehicleAlreadyRegisteredException` : Levée lors de la tentative d'enregistrement d'un véhicule déjà présent dans la flotte
- `VehicleAlreadyParkedAtLocationException` : Levée lorsqu'on tente de localiser un véhicule à sa position actuelle
- `InvalidLocationException` : Levée pour des coordonnées GPS invalides

## Couche Application

### Pattern CQRS

Le projet utilise le pattern CQRS avec des **Commands** pour les opérations d'écriture.

### Commands

#### RegisterVehicleCommand
**Fichier** : `src/Application/Command/RegisterVehicleCommand.php`

Représente l'intention d'enregistrer un véhicule dans une flotte.

```php
$command = new RegisterVehicleCommand($userId, $plateNumber);
```

#### ParkVehicleCommand
**Fichier** : `src/Application/Command/ParkVehicleCommand.php`

Représente l'intention de localiser un véhicule.

```php
$command = new ParkVehicleCommand($userId, $plateNumber, $latitude, $longitude, $altitude);
```

### Command Handlers

#### RegisterVehicleCommandHandler
**Fichier** : `src/Application/Command/RegisterVehicleCommandHandler.php`

Traite l'enregistrement d'un véhicule :
1. Récupère ou crée la flotte de l'utilisateur
2. Crée l'entité Vehicle
3. Enregistre le véhicule dans la flotte
4. Persiste la flotte via le repository

#### ParkVehicleCommandHandler
**Fichier** : `src/Application/Command/ParkVehicleCommandHandler.php`

Traite la localisation d'un véhicule :
1. Récupère la flotte de l'utilisateur
2. Valide et crée l'objet Location
3. Localise le véhicule
4. Persiste la flotte mise à jour

## Couche Infrastructure

### Repositories

#### InMemoryFleetRepository
**Fichier** : `src/Infra/Persistence/InMemoryFleetRepository.php`

Implémentation en mémoire du repository pour les tests et le développement.

**Méthodes** :
- `save(Fleet $fleet)` : Sauvegarde une flotte
- `findByUserId(string $userId)` : Récupère une flotte par ID utilisateur

**Note** : Pour la production, une implémentation SQL (PostgreSQL) peut être créée en implémentant la même interface.

## Installation et configuration

### Prérequis

- Docker et Docker Compose
- Make (optionnel, pour les commandes simplifiées)

### Installation

1. Cloner le repository
```bash
git clone <repository-url>
cd [DDD-CQRS]
```

2. Installer les dépendances
```bash
make setup
```

Ou manuellement :
```bash
docker compose build
docker compose run --rm php composer install
```

## Tests

Le projet utilise deux frameworks de tests complémentaires :

### Tests BDD avec Behat

**Localisation** : `features/`

Les tests BDD décrivent le comportement attendu du système en langage naturel (Gherkin).

```bash
# Tous les tests
make test

# Tests critiques uniquement
make test-critical

# Mode verbose
make test-verbose
```

**Scénarios disponibles** :
- Enregistrement de véhicules
- Parking de véhicules
- Validation des coordonnées GPS
- Gestion des erreurs métier

### Tests unitaires avec PHPUnit

**Localisation** : `tests/`

Tests unitaires des composants individuels.

```bash
# Tous les tests
make phpunit

# Avec couverture de code
make phpunit-coverage

# Mode verbose
make phpunit-verbose
```

### Lancer tous les tests

```bash
make qa
```

Cette commande exécute :
1. Tests Behat
2. Tests PHPUnit
3. Analyse statique PHPStan

## Qualité du code

### Analyse statique avec PHPStan

PHPStan analyse le code PHP pour détecter les erreurs potentielles avant l'exécution.

```bash
# Analyse complète (niveau max)
make phpstan

# Générer un baseline
make phpstan-baseline
```

**Configuration** : `phpstan.neon`

**Niveau d'analyse** : max (le plus strict)

### Bonnes pratiques implémentées

1. **Types stricts** : Déclaration stricte des types (`declare(strict_types=1)`)
2. **Immutabilité** : Value Objects immuables
3. **Encapsulation** : Propriétés privées avec getters
4. **Injection de dépendances** : Via les constructeurs
5. **Interface Segregation** : Interfaces fines et ciblées
6. **Single Responsibility** : Une classe = une responsabilité

### Pipeline CI/CD suggéré

```yaml
# Exemple pour GitLab CI / GitHub Actions
stages:
  - build
  - test
  - quality

build:
  - make build

tests:
  - make test
  - make phpunit

quality:
  - make phpstan
  - php-cs-fixer fix --dry-run
  - phpcs
```
