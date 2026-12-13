# TP 3 : Transmission de données avec GET et POST en PHP

## Lancer le TP

```
php -S localhost:8000
```

Puis ouvrir http://localhost:8000 (la page `index.html` liste tous les exercices).

## Réponses aux questions

**Exercice 1 – Que remarquez-vous lorsque la valeur du paramètre `nom` change dans l'URL ?**

Le message affiché change avec la valeur de l'URL : `?nom=Ahmed` affiche « Bonjour Ahmed » et
`?nom=Sara` affiche « Bonjour Sara ». La page est donc dynamique : le même fichier PHP produit un
résultat différent selon les données transmises dans l'URL, récupérées avec `$_GET["nom"]`.

**GET avec un lien HTML – Pourquoi la méthode GET est-elle bien adaptée à ce type de navigation ?**

Parce qu'un lien HTML envoie toujours une requête GET et que le paramètre (`id`) est placé dans
l'URL. Chaque profil possède ainsi sa propre adresse (`profil.php?id=2`), que l'on peut mettre en
favori, partager ou retrouver avec le bouton « Précédent ». De plus, on ne fait que consulter une
information (aucune donnée sensible et aucune modification), ce qui correspond au rôle de GET.

**Exercice 3 – Observation de l'URL après l'envoi en POST**

Après l'envoi, l'URL reste `traitement.php` sans aucun paramètre : les données sont transmises dans
le corps de la requête HTTP et non dans l'adresse. Elles ne sont pas pour autant chiffrées : il faut
HTTPS pour cela.

## Fichiers

| Partie | Fichiers |
|---|---|
| Exercice 1 | `bonjour.php` |
| Plusieurs paramètres | `etudiant.php` |
| Exercice 2 | `produit.php` |
| GET avec lien | `index.html`, `profil.php` |
| GET avec formulaire | `recherche.html`, `recherche.php` |
| Exercices 3 et 4 | `inscription.html`, `traitement.php` |
| Exercice 5 | `calculatrice.html`, `calcul.php` |
| Exercice 6 | `formulaire_etudiant.html`, `traitement_etudiant.php` |
| Exercice 7 | `competences.html`, `competences.php` |
| Mini-projet | `candidature.html`, `candidature.php` |
