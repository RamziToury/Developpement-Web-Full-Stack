# Atelier 2 Laravel : Gestion des produits – CRUD

Application Laravel 13 de gestion d'un catalogue de produits (Eloquent ORM, SQLite, Blade, Bootstrap).

## Installation

```
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

`php artisan db:seed` est facultatif : il ajoute quelques produits de démonstration.
Ouvrir ensuite http://127.0.0.1:8000

## Fonctionnalités

- CRUD complet des produits (ajout, liste, détails, modification, suppression)
- Validation des formulaires et messages de confirmation
- Activité 1 : recherche d'un produit par son nom
- Activité 2 : état du stock (Rupture de stock / Stock faible / Disponible)
- Activité 3 : statistiques (nombre de produits, quantité totale, valeur du stock)
