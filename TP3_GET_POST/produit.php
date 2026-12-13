<?php
// Exercice 2 : afficher les informations d'un produit
// Test : http://localhost:8000/produit.php?id=10&nom=Clavier&prix=250

if (isset($_GET["id"]) && isset($_GET["nom"]) && isset($_GET["prix"])) {

    $id   = htmlspecialchars($_GET["id"]);
    $nom  = htmlspecialchars($_GET["nom"]);
    $prix = htmlspecialchars($_GET["prix"]);

    echo "ID : " . $id;
    echo "<br>";
    echo "Produit : " . $nom;
    echo "<br>";
    echo "Prix : " . $prix . " DH";

} else {

    echo "Parametres manquants. Exemple : produit.php?id=10&nom=Clavier&prix=250";

}
?>
