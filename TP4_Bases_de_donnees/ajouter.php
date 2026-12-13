<?php
// CREATE : ajout d'un étudiant

require "connexion.php";
require "validation.php";

$erreurs = [];

$etudiant = [
    "nom" => "",
    "prenom" => "",
    "email" => "",
    "age" => "",
    "specialite" => ""
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // On garde les valeurs saisies pour réafficher le formulaire en cas d'erreur
    foreach ($etudiant as $champ => $valeur) {
        $etudiant[$champ] = isset($_POST[$champ]) ? trim($_POST[$champ]) : "";
    }

    $erreurs = validerEtudiant($etudiant, $specialites);

    if (empty($erreurs)) {

        try {

            $requete = $pdo->prepare(
                "INSERT INTO etudiants (nom, prenom, email, age, specialite)
                 VALUES (:nom, :prenom, :email, :age, :specialite)"
            );

            $requete->execute($etudiant);

            header("Location: index.php?msg=ajout");
            exit;

        } catch (PDOException $e) {

            // Code 23000 : violation de contrainte (email déjà utilisé)
            if ($e->getCode() == 23000) {
                $erreurs[] = "Cet email est deja utilise";
            } else {
                $erreurs[] = "Erreur lors de l'ajout";
            }

        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un étudiant</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Ajouter un étudiant</h2>

    <form class="fiche" action="ajouter.php" method="post">

        <?php require "formulaire.php"; ?>

        <button type="submit">Enregistrer</button>
        <a class="bouton" href="index.php">Annuler</a>

    </form>

</body>
</html>
