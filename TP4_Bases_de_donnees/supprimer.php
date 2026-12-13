<?php
// DELETE : suppression d'un étudiant
// La suppression se fait en POST pour qu'un simple lien ne puisse pas supprimer une donnée

require "connexion.php";

if ($_SERVER["REQUEST_METHOD"] != "POST" || empty($_POST["id"])) {
    header("Location: index.php");
    exit;
}

$requete = $pdo->prepare("DELETE FROM etudiants WHERE id = :id");
$requete->execute(["id" => (int) $_POST["id"]]);

header("Location: index.php?msg=suppression");
exit;
?>
