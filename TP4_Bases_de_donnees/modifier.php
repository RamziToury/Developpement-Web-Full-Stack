<?php
// UPDATE : modification d'un étudiant

require "connexion.php";
require "validation.php";

// L'identifiant est transmis dans l'URL : modifier.php?id=1
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

$requete = $pdo->prepare("SELECT * FROM etudiants WHERE id = :id");
$requete->execute(["id" => $id]);

$etudiant = $requete->fetch();

if (!$etudiant) {
    http_response_code(404);
    die("Etudiant introuvable. <a href=\"index.php\">Retour a la liste</a>");
}

$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    foreach (["nom", "prenom", "email", "age", "specialite"] as $champ) {
        $etudiant[$champ] = isset($_POST[$champ]) ? trim($_POST[$champ]) : "";
    }

    $erreurs = validerEtudiant($etudiant, $specialites);

    if (empty($erreurs)) {

        try {

            $requete = $pdo->prepare(
                "UPDATE etudiants
                 SET nom = :nom, prenom = :prenom, email = :email,
                     age = :age, specialite = :specialite
                 WHERE id = :id"
            );

            $requete->execute([
                "nom" => $etudiant["nom"],
                "prenom" => $etudiant["prenom"],
                "email" => $etudiant["email"],
                "age" => $etudiant["age"],
                "specialite" => $etudiant["specialite"],
                "id" => $id
            ]);

            header("Location: index.php?msg=modif");
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() == 23000) {
                $erreurs[] = "Cet email est deja utilise";
            } else {
                $erreurs[] = "Erreur lors de la modification";
            }

        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un étudiant</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Modifier l'étudiant n° <?php echo $id; ?></h2>

    <form class="fiche" action="modifier.php?id=<?php echo $id; ?>" method="post">

        <?php require "formulaire.php"; ?>

        <button type="submit">Mettre à jour</button>
        <a class="bouton" href="index.php">Annuler</a>

    </form>

</body>
</html>
