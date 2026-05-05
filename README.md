# BankingKata-MVC-Symfony
Projet Symfony implémentant un système de comptes bancaires avec architecture MVC en couches, sans base de données (stockage en mémoire), exposant une API JSON.

## Features Implémentées
### Feature 1 : Compte bancaire de base
- Numéro de compte unique
- Gestion de solde
- Fonctionnalités de dépôt et retrait
- Règle métier : impossible de retirer plus que le solde disponible

### Feature 2 : Découvert autorisé
- Possibilité d'attribuer une limite de découvert aux comptes courants
- Règle métier : un retrait est autorisé si le solde final est supérieur ou égal à `-overdraftLimit`

### Feature 3 : Livret d'épargne
- Compte type livret avec plafond de dépôt
- Règle métier : dépôt impossible si le solde + montant dépasse le plafond, aucun découvert autorisé

### Feature 4 : Relevé de compte mensuel
- Relevé sur mois glissant (30 jours)
- Affiche le type de compte, le solde actuel, la liste des opérations triées par date antéchronologique

## Architecture
Architecture MVC en couches classique :
- `Controller/` : Endpoints API REST JSON
- `Entity/` : Objets domaine (BankAccount, CurrentAccount, SavingsAccount, Operation)
- `Repository/` : Stockage en mémoire (tableaux PHP)
- `Service/` : Logique métier
- `DTO/` : Data Transfer Objects (requêtes et réponses API)
- `Mapper/` : Conversion Entity ↔ DTO
- `Helper/` : Utilitaires (gestion des dates)

## Prérequis
- PHP 8.1+
- Composer

## Installation
```bash
composer install
```

## Endpoints API
| Méthode | Chemin | Description |
|---------|--------|-------------|
| POST | `/api/accounts/current` | Créer un compte courant (body: `{"accountNumber": "ACC001", "overdraftLimit": 100}`) |
| POST | `/api/accounts/savings` | Créer un livret d'épargne (body: `{"accountNumber": "ACC002", "depositCap": 22950}`) |
| POST | `/api/accounts/{accountNumber}/deposit` | Dépôt sur un compte (body: `{"amount": 1000}`) |
| POST | `/api/accounts/{accountNumber}/withdraw` | Retrait sur un compte (body: `{"amount": 500}`) |
| GET | `/api/accounts/{accountNumber}/statement` | Obtenir le relevé mensuel du compte |

## Documentation API (Swagger/OpenAPI)
L'API est documentée au format OpenAPI 3.0.0.

### Installation du générateur
```bash
composer require zircote/swagger-php:^3.0 doctrine/annotations:^1.14 --dev
```

### Génération de la spécification
```bash
./vendor/bin/openapi --format json --output ./swagger/swagger.json src
```

### Utilisation
Importer le fichier `swagger/swagger.json` dans Swagger Editor, Postman ou Swagger UI.

## Tests
### Test via commande Symfony
```bash
php bin/console app:test-bank
```
### Test via script PHP
```bash
php test_api.php
```
