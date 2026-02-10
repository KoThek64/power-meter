# Power Meter

API de gestion de compteurs et relevés, en PHP pur avec PostgreSQL.

## Stack

- PHP 8.4
- PostgreSQL 18
- PDO (requêtes préparées)
- Composer (autoloading PSR-4)

## Endpoints

| Méthode | URL | Description |
|---------|-----|-------------|
| GET | `/meters` | Liste des compteurs (HTML) |
| GET | `/readings` | Liste des relevés (HTML) |
| GET | `/api/readings?meter=1` | Relevés d'un compteur (JSON) |

## Installation

```bash
composer install
cp .env.example .env  # configurer les accès DB
php -S localhost:8000 -t public/
```
