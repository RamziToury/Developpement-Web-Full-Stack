# TP 4 : Accès aux bases de données

Application PHP de gestion des étudiants (CRUD) avec PDO et MySQL.

## Mise en place

1. Démarrer MySQL (XAMPP).
2. Importer `database.sql` dans phpMyAdmin (ou `mysql -u root < database.sql`).
3. Adapter si besoin les paramètres de `connexion.php` (par défaut : `root` sans mot de passe).
4. Lancer `php -S localhost:8000` dans ce dossier puis ouvrir http://localhost:8000

## Fichiers

| Fichier | Rôle |
|---|---|
| `database.sql` | Création de la base `tp4_etudiants` et de la table `etudiants` |
| `connexion.php` | Connexion PDO |
| `index.php` | Liste des étudiants et recherche (SELECT) |
| `ajouter.php` | Ajout (INSERT) |
| `modifier.php` | Modification (UPDATE) |
| `supprimer.php` | Suppression (DELETE) |
| `validation.php`, `formulaire.php` | Validation et champs communs aux formulaires |

Toutes les requêtes avec des données saisies sont des requêtes préparées, et les valeurs
affichées passent par `htmlspecialchars()`.
