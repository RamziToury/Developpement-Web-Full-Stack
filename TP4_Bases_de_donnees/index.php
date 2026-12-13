<?php
// READ : liste des étudiants + recherche par nom ou prénom

require "connexion.php";

$recherche = isset($_GET["q"]) ? trim($_GET["q"]) : "";

if ($recherche != "") {

    // Requête préparée : la valeur n'est jamais concaténée dans le SQL
    $requete = $pdo->prepare(
        "SELECT * FROM etudiants
         WHERE nom LIKE :mot OR prenom LIKE :mot2
         ORDER BY id"
    );

    $requete->execute([
        "mot"  => "%" . $recherche . "%",
        "mot2" => "%" . $recherche . "%"
    ]);

} else {

    $requete = $pdo->query("SELECT * FROM etudiants ORDER BY id");

}

$etudiants = $requete->fetchAll();

$total = $pdo->query("SELECT COUNT(*) FROM etudiants")->fetchColumn();

// Message de confirmation transmis dans l'URL après une opération
$messages = [
    "ajout"       => "Etudiant ajoute avec succes",
    "modif"       => "Etudiant modifie avec succes",
    "suppression" => "Etudiant supprime avec succes"
];

$message = "";

if (isset($_GET["msg"]) && isset($messages[$_GET["msg"]])) {
    $message = $messages[$_GET["msg"]];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des étudiants</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Gestion des étudiants</h2>

    <?php if ($message != "") { ?>
        <div class="succes"><?php echo $message; ?></div>
    <?php } ?>

    <p>Nombre total d'étudiants : <?php echo $total; ?></p>

    <form action="index.php" method="get">
        <input type="text" name="q" placeholder="Nom ou prénom" value="<?php echo htmlspecialchars($recherche); ?>">
        <button type="submit">Rechercher</button>
        <a class="bouton" href="ajouter.php">Ajouter un étudiant</a>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Âge</th>
            <th>Spécialité</th>
            <th>Actions</th>
        </tr>

        <?php if (count($etudiants) == 0) { ?>

            <tr>
                <td colspan="7">Aucun étudiant trouvé</td>
            </tr>

        <?php } ?>

        <?php foreach ($etudiants as $etudiant) { ?>

            <tr>
                <td><?php echo $etudiant["id"]; ?></td>
                <td><?php echo htmlspecialchars($etudiant["nom"]); ?></td>
                <td><?php echo htmlspecialchars($etudiant["prenom"]); ?></td>
                <td><?php echo htmlspecialchars($etudiant["email"]); ?></td>
                <td><?php echo $etudiant["age"]; ?> ans</td>
                <td><?php echo htmlspecialchars($etudiant["specialite"]); ?></td>
                <td>
                    <a href="modifier.php?id=<?php echo $etudiant["id"]; ?>">Modifier</a>

                    <form class="inline" action="supprimer.php" method="post"
                          onsubmit="return confirm('Supprimer cet étudiant ?');">
                        <input type="hidden" name="id" value="<?php echo $etudiant["id"]; ?>">
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>

        <?php } ?>
    </table>

</body>
</html>
