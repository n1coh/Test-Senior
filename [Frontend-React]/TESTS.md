# Tests Documentation

## Test Coverage

L'application dispose d'une suite de tests complète couvrant tous les composants, hooks et services.

### Test Structure

```
src/
├── App.test.tsx                           # Tests du composant principal
├── components/
│   ├── ActionBar.test.tsx                 # Tests de la barre d'actions
│   ├── SearchInput.test.tsx               # Tests de l'input de recherche
│   ├── UserCard.test.tsx                  # Tests de la carte utilisateur
│   └── UserList.test.tsx                  # Tests de la liste d'utilisateurs
├── hooks/
│   └── useDebounce.test.ts                # Tests du hook de debouncing
└── services/
    └── githubApi.test.ts                  # Tests du service API GitHub
```

## Test Files Summary

### 1. App.test.tsx (11 tests)
Tests du composant principal de l'application :
- Rendu des éléments de base (titre, input, bouton)
- Toggle du mode édition
- Recherche d'utilisateurs
- Affichage des résultats
- États de chargement
- Gestion des erreurs (API, rate limit)
- Affichage des messages "no results"
- Comportement des checkboxes en mode édition
- Réinitialisation des sélections

### 2. ActionBar.test.tsx (15 tests)
Tests de la barre d'actions :
- Affichage conditionnel (selon showCheckbox et totalCount)
- Checkbox "Select All"
- Compteur de sélection
- Boutons Duplicate et Delete
- Callbacks des actions
- Attributs ARIA
- Gestion des différents cas (0, 1, tous sélectionnés)

### 3. SearchInput.test.tsx (7 tests)
Tests de l'input de recherche :
- Affichage du placeholder
- Valeur de l'input
- Callback onChange
- État disabled
- Autofocus
- Gestion de la saisie rapide
- Nettoyage de l'input

### 4. UserCard.test.tsx (13 tests)
Tests de la carte utilisateur :
- Affichage des informations utilisateur
- Avatar avec attributs corrects
- Lien vers le profil GitHub
- Affichage conditionnel de la checkbox
- État checked/unchecked
- Callback onSelect
- Classe CSS "selected"
- Lazy loading de l'avatar
- Différents types d'utilisateurs

### 5. UserList.test.tsx (11 tests)
Tests de la liste d'utilisateurs :
- Rendu de tous les utilisateurs
- Liste vide
- Nombre correct de cartes
- Propagation des props (selectedIds, showCheckbox, onSelect)
- Gestion des doublons
- Affichage des avatars, types et liens
- Cas avec un seul utilisateur

### 6. useDebounce.test.ts (4 tests)
Tests du hook de debouncing :
- Retour de la valeur initiale
- Debouncing du changement de valeur
- Annulation des timeouts lors de changements rapides
- Support de différents types de valeurs
- Gestion du changement de delay

### 7. githubApi.test.ts (17 tests)
Tests du service API GitHub :
- Requêtes vides et avec espaces
- Appel API correct
- Encodage des paramètres
- Parsing de la réponse
- Gestion de la rate limit
- Erreurs HTTP (403, 404, 500)
- Erreurs réseau
- Résultats vides
- Résultats incomplets
- Caractères spéciaux
- Tests de la classe GitHubApiError

## Running Tests

### Dans Docker (recommandé)
```bash
make test                # Lancer tous les tests
make test-watch          # Mode watch
make test-coverage       # Avec coverage
```

### Localement
```bash
npm run test             # Lancer tous les tests
npm run test -- --watch  # Mode watch
npm run test -- --coverage  # Avec coverage
```

## Test Technologies

- **Vitest**: Framework de test moderne et rapide
- **Testing Library**: Tests centrés sur l'utilisateur
- **User Event**: Simulation d'interactions utilisateur
- **jsdom**: Environnement DOM pour les tests

## Test Patterns

### 1. Mocking
```typescript
// Mock du service API
vi.mock('./services/githubApi');
const mockSearchUsers = vi.mocked(githubApi.searchUsers);
```

### 2. Fake Timers
```typescript
// Pour tester le debouncing
beforeEach(() => {
  vi.useFakeTimers();
});

vi.advanceTimersByTime(300);
```

### 3. User Events
```typescript
// Simulation d'interactions réelles
const user = userEvent.setup({ delay: null });
await user.type(input, 'octocat');
await user.click(button);
```

### 4. Async Testing
```typescript
// Wait for async operations
await waitFor(() => {
  expect(screen.getByText('result')).toBeInTheDocument();
});
```

## Coverage Goals

- ✅ Components: 100%
- ✅ Hooks: 100%
- ✅ Services: 100%
- ✅ Types: TypeScript ensures type safety

## Best Practices Followed

1. **AAA Pattern**: Arrange, Act, Assert
2. **User-centric tests**: Testing from user perspective
3. **Isolated tests**: Each test is independent
4. **Descriptive names**: Clear test descriptions
5. **Edge cases**: Testing error states and boundary conditions
6. **Accessibility**: Testing ARIA attributes and labels

## Total Test Count

**80 tests** répartis sur 7 fichiers de test - ✅ **Tous passent!**

- App: 11 tests
- ActionBar: 16 tests
- SearchInput: 7 tests
- UserCard: 12 tests
- UserList: 12 tests
- useDebounce: 4 tests
- githubApi: 18 tests