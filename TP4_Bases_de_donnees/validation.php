<?php
// Vérifie les données d'un étudiant reçues par un formulaire
// Retourne un tableau d'erreurs (vide si tout est correct)

function validerEtudiant($donnees, $specialites)
{
    $erreurs = [];

    if (empty(trim($donnees["nom"] ?? ""))) {
        $erreurs[] = "Le nom est obligatoire";
    }

    if (empty(trim($donnees["prenom"] ?? ""))) {
        $erreurs[] = "Le prenom est obligatoire";
    }

    if (empty($donnees["email"])) {
        $erreurs[] = "L'email est obligatoire";
    } elseif (!filter_var($donnees["email"], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'email n'est pas valide";
    }

    if (empty($donnees["age"])) {
        $erreurs[] = "L'age est obligatoire";
    } elseif (!ctype_digit((string) $donnees["age"]) || $donnees["age"] < 1 || $donnees["age"] > 120) {
        $erreurs[] = "L'age doit etre un entier entre 1 et 120";
    }

    if (empty($donnees["specialite"]) || !isset($specialites[$donnees["specialite"]])) {
        $erreurs[] = "La specialite est obligatoire";
    }

    return $erreurs;
}
?>
