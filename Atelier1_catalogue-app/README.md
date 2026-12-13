# Atelier 1 Laravel : Routes, Contrôleurs et Vues Blade

Application Laravel 13 de consultation d'un catalogue de produits informatiques.
Les produits sont stockés dans un tableau PHP (pas de base de données).

## Installation

```
composer install
copy .env.example .env
php artisan key:generate
php artisan serve
```

Ouvrir ensuite http://127.0.0.1:8000

## Pages

| URL | Page |
|---|---|
| `/` | Accueil |
| `/produits` | Liste des produits |
| `/produits/{id}` | Détail d'un produit (404 si l'identifiant est inconnu) |
| `/apropos` | À propos |
| `/bonjour`, `/formation` | Routes simples du début de l'atelier |
