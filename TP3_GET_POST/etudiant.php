<?php
// Transmission de plusieurs paramètres avec GET
// Test : http://localhost:8000/etudiant.php?nom=Ahmed&age=22

if (isset($_GET["nom"]) && isset($_GET["age"])) {

    $nom = htmlspecialchars($_GET["nom"]);
    $age = htmlspecialchars($_GET["age"]);

    echo "Nom : " . $nom;
    echo "<br>";
    echo "Age : " . $age . " ans";

} else {

    echo "Les parametres nom et age sont obligatoires";

}
?>
