<?php
// Exercice 1 : récupérer un paramètre GET
// Test : http://localhost:8000/bonjour.php?nom=Ahmed

if (isset($_GET["nom"])) {

    $nom = htmlspecialchars($_GET["nom"]);

    echo "Bonjour " . $nom;

} else {

    echo "Le parametre nom est absent";

}
?>
