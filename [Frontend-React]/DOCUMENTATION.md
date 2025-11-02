# GitHub User Search - Documentation

Une application React + TypeScript pour rechercher des utilisateurs GitHub avec gestion de sélection multiple, duplication et suppression.

## Fonctionnalités implémentées

### Fonctionnalités de base
- ✅ Recherche en temps réel d'utilisateurs GitHub (sans bouton submit)
- ✅ Debouncing de la recherche (300ms) pour éviter trop de requêtes
- ✅ Affichage des résultats sous forme de cartes
- ✅ Design responsive (mobile, tablette, desktop)
- ✅ TypeScript strict pour la sécurité des types
- ✅ Aucune dépendance externe (sauf bibliothèques de test)

### Gestion des cas limites
- ✅ Affichage d'un message quand aucun résultat n'est trouvé
- ✅ Gestion de la limite de taux de l'API GitHub avec message informatif
- ✅ Gestion du retour arrière rapide de l'utilisateur (debouncing)
- ✅ Gestion des erreurs réseau

### Fonctionnalités avancées
- ✅ Checkbox sur chaque carte utilisateur
- ✅ Checkbox "Tout sélectionner" avec compteur
- ✅ Actions Dupliquer et Supprimer sur les éléments sélectionnés
- ✅ Réinitialisation des sélections lors d'une nouvelle recherche

### Bonus
- ✅ Mode édition (Edit Mode)
  - Quand activé : affiche les checkboxes et actions
  - Quand désactivé : masque les checkboxes et actions
  - Bouton toggle dans le header

## Architecture du projet

```
src/
├── components/          # Composants React
│   ├── SearchInput.tsx   # Input de recherche
│   ├── UserCard.tsx      # Carte d'un utilisateur
│   ├── UserList.tsx      # Liste des utilisateurs
│   └── ActionBar.tsx     # Barre d'actions (select all, duplicate, delete)
├── hooks/               # Custom hooks
│   └── useDebounce.ts   # Hook de debouncing
├── services/            # Services API
│   └── githubApi.ts     # Service d'appel à l'API GitHub
├── types/               # Types TypeScript
│   └── github.ts        # Types pour GitHub
├── test/                # Configuration des tests
│   └── setup.ts
├── App.tsx              # Composant principal
├── main.tsx             # Point d'entrée
└── index.css            # Styles globaux
```

## Technologies utilisées

- **React 18.3** - UI framework
- **TypeScript 5.6** - Typage statique
- **Vite 5.4** - Build tool et dev server
- **Vitest** - Framework de test
- **Testing Library** - Tests React
- **ESLint** - Linter
- **Docker** - Containerisation

## Utilisation avec Docker (recommandé)

### Démarrage
```bash
make up         # Démarre l'application
make logs       # Voir les logs
```

L'application sera accessible sur http://localhost:5173

### Autres commandes
```bash
make down       # Arrêter l'application
make restart    # Redémarrer
make build      # Rebuild l'image Docker
make test       # Lancer les tests
make lint       # Linter le code
make exec       # Ouvrir un shell dans le conteneur
make clean      # Tout nettoyer
make help       # Voir toutes les commandes
```

## API GitHub utilisée

- **Endpoint**: `GET https://api.github.com/search/users?q={USER}`
- **Rate limit**: 10 requêtes/minute pour les utilisateurs non authentifiés
- **Documentation**: https://docs.github.com/en/rest/search

## Bonnes pratiques appliquées

### Code
- Utilisation de TypeScript strict
- Composants fonctionnels avec hooks
- Séparation des responsabilités (components, services, hooks, types)
- Code modulaire et réutilisable
- Gestion des erreurs robuste

### Performance
- Debouncing de la recherche (évite les appels inutiles)
- Lazy loading des images
- CSS optimisé avec animations fluides

### Accessibilité
- Labels ARIA sur les éléments interactifs
- Attributs aria-label et aria-pressed
- Focus keyboard
- Messages d'erreur clairs

### UX
- Feedback visuel immédiat (loading, errors)
- Messages d'erreur informatifs
- Design responsive
- Mode édition pour éviter les actions accidentelles

## Tests

Des tests basiques sont inclus :
- Tests de rendu du composant App
- Tests du hook useDebounce
- Configuration Vitest avec jsdom

```bash
make test              # Lancer les tests
make test-watch        # Mode watch
make test-coverage     # Avec coverage
```

## Améliorations possibles

- Ajout de tests e2e avec Playwright
- Pagination des résultats
- Persistance des sélections dans localStorage
- Thème sombre
- Authentification GitHub pour augmenter la rate limit
- Filtres avancés (type, localisation, etc.)
- Export des résultats (CSV, JSON)